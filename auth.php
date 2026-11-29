
<?php
declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| VELKORAN - AUTHENTICATION AND AUTHORIZATION
|--------------------------------------------------------------------------
| Authentication is verified using Supabase Auth.
| No PHP file-based sessions are used.
|
| Required:
| - config.php
| - PHP cURL extension
|
| Roles must be stored in trusted Supabase app_metadata.
| Never trust user_metadata or browser-supplied roles.
*/

require_once __DIR__ . '/config.php';

/**
 * Read the Authorization bearer token.
 */
function auth_bearer_token(): ?string
{
    $header = '';

    if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
        $header = trim($_SERVER['HTTP_AUTHORIZATION']);
    } elseif (function_exists('getallheaders')) {
        $headers = getallheaders();

        foreach ($headers as $name => $value) {
            if (strtolower($name) === 'authorization') {
                $header = trim($value);
                break;
            }
        }
    }

    if (!preg_match('/^Bearer\s+([A-Za-z0-9._~+\/=-]+)$/i', $header, $matches)) {
        return null;
    }

    return $matches[1];
}

/**
 * Verify the access token with Supabase Auth.
 *
 * Returns the verified user record or null.
 */
function auth_current_user(): ?array
{
    static $checked = false;
    static $cachedUser = null;

    if ($checked) {
        return $cachedUser;
    }

    $checked = true;

    if (!supabase_configured()) {
        error_log('VELKORAN: Supabase Auth configuration is missing.');
        return null;
    }

    if (!extension_loaded('curl')) {
        error_log('VELKORAN: PHP cURL extension is unavailable.');
        return null;
    }

    $token = auth_bearer_token();

    if ($token === null) {
        return null;
    }

    $url = SUPABASE_URL . '/auth/v1/user';

    $curl = curl_init($url);

    if ($curl === false) {
        return null;
    }

    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPGET => true,
        CURLOPT_HTTPHEADER => [
            'apikey: ' . SUPABASE_PUBLISHABLE_KEY,
            'Authorization: Bearer ' . $token,
            'Accept: application/json'
        ],
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2
    ]);

    $response = curl_exec($curl);
    $statusCode = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);

    if ($response === false) {
        error_log('VELKORAN: Supabase Auth request failed.');
        curl_close($curl);
        return null;
    }

    curl_close($curl);

    if ($statusCode !== 200) {
        return null;
    }

    $user = json_decode($response, true);

    if (
        !is_array($user) ||
        empty($user['id']) ||
        !filter_var($user['id'], FILTER_VALIDATE_REGEXP, [
            'options' => [
                'regexp' => '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i'
            ]
        ])
    ) {
        return null;
    }

    $cachedUser = $user;

    return $cachedUser;
}

/**
 * Return the authenticated user's ID.
 */
function auth_user_id(): ?string
{
    $user = auth_current_user();

    return $user['id'] ?? null;
}

/**
 * Return a trusted server-managed application role.
 *
 * Expected examples:
 * user, admin, police
 */
function auth_user_role(): string
{
    $user = auth_current_user();

    if (!$user) {
        return 'guest';
    }

    $role = $user['app_metadata']['role'] ?? 'user';

    if (!is_string($role)) {
        return 'user';
    }

    $role = strtolower(trim($role));

    $allowedRoles = [
        'user',
        'admin',
        'police'
    ];

    return in_array($role, $allowedRoles, true)
        ? $role
        : 'user';
}

/**
 * Require a verified login.
 */
function auth_require_user(): array
{
    $user = auth_current_user();

    if (!$user) {
        app_json_response(
            app_response(false, 'Authentication required.'),
            401
        );
    }

    return $user;
}

/**
 * Require one of the specified trusted roles.
 */
function auth_require_role(array $allowedRoles): array
{
    $user = auth_require_user();

    $role = auth_user_role();

    $allowedRoles = array_map(
        static fn($item) => strtolower((string) $item),
        $allowedRoles
    );

    if (!in_array($role, $allowedRoles, true)) {
        app_json_response(
            app_response(false, 'You are not authorized to access this resource.'),
            403
        );
    }

    return $user;
}

/**
 * Require administrator access.
 */
function auth_require_admin(): array
{
    return auth_require_role(['admin']);
}

/**
 * Require police access.
 */
function auth_require_police(): array
{
    return auth_require_role(['police']);
}

/**
 * Require administrator or police access.
 */
function auth_require_authorized_responder(): array
{
    return auth_require_role(['admin', 'police']);
}
