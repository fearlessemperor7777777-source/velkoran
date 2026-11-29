
<?php
declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| VELKORAN - AUTHENTICATION AND AUTHORIZATION
|--------------------------------------------------------------------------
| Supabase Auth with HttpOnly cookies and bearer-token support.
*/

require_once __DIR__ . '/config.php';

function auth_set_cookie(
    string $name,
    string $value,
    int $expires
): bool {
    return setcookie($name, $value, [
        'expires' => $expires,
        'path' => '/',
        'secure' => true,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
}

function auth_clear_cookies(): void
{
    foreach ([
        'velkoran_access_token',
        'velkoran_refresh_token'
    ] as $name) {
        setcookie($name, '', [
            'expires' => time() - 3600,
            'path' => '/',
            'secure' => true,
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
    }
}

function auth_bearer_token(): ?string
{
    $header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';

    if ($header === '' && function_exists('getallheaders')) {
        foreach (getallheaders() as $name => $value) {
            if (strtolower($name) === 'authorization') {
                $header = trim($value);
                break;
            }
        }
    }

    if (
        preg_match(
            '/^Bearer\s+([A-Za-z0-9._~+\/=-]+)$/i',
            trim($header),
            $matches
        )
    ) {
        return $matches[1];
    }

    return null;
}

function auth_access_token(): ?string
{
    $bearer = auth_bearer_token();

    if ($bearer !== null) {
        return $bearer;
    }

    $cookie = $_COOKIE['velkoran_access_token'] ?? null;

    return is_string($cookie) && $cookie !== ''
        ? $cookie
        : null;
}

/**
 * Make a server-to-Supabase Auth request.
 */
function auth_supabase_request(
    string $endpoint,
    array $payload = [],
    bool $post = false
): array {
    if (
        !supabase_configured() ||
        !extension_loaded('curl')
    ) {
        return [
            'ok' => false,
            'status' => 0,
            'data' => null
        ];
    }

    $curl = curl_init(
        SUPABASE_URL . $endpoint
    );

    if ($curl === false) {
        return [
            'ok' => false,
            'status' => 0,
            'data' => null
        ];
    }

    $options = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            'apikey: ' . SUPABASE_PUBLISHABLE_KEY,
            'Content-Type: application/json',
            'Accept: application/json'
        ],
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2
    ];

    if ($post) {
        $options[CURLOPT_POST] = true;
        $options[CURLOPT_POSTFIELDS] = json_encode(
            $payload,
            JSON_THROW_ON_ERROR
        );
    }

    curl_setopt_array($curl, $options);

    $response = curl_exec($curl);
    $status = (int) curl_getinfo(
        $curl,
        CURLINFO_HTTP_CODE
    );

    curl_close($curl);

    if ($response === false) {
        return [
            'ok' => false,
            'status' => $status,
            'data' => null
        ];
    }

    $data = json_decode($response, true);

    return [
        'ok' => $status >= 200 && $status < 300,
        'status' => $status,
        'data' => is_array($data) ? $data : null
    ];
}

/**
 * Refresh an expired access token using the refresh token.
 */
function auth_refresh_access_token(): ?string
{
    $refreshToken = $_COOKIE['velkoran_refresh_token'] ?? '';

    if (!is_string($refreshToken) || $refreshToken === '') {
        return null;
    }

    $result = auth_supabase_request(
        '/auth/v1/token?grant_type=refresh_token',
        [
            'refresh_token' => $refreshToken
        ],
        true
    );

    $data = $result['data'];

    if (
        !$result['ok'] ||
        !is_array($data) ||
        empty($data['access_token']) ||
        empty($data['refresh_token'])
    ) {
        auth_clear_cookies();
        return null;
    }

    $accessToken = (string) $data['access_token'];
    $newRefreshToken = (string) $data['refresh_token'];

    $expiresIn = max(
        60,
        (int) ($data['expires_in'] ?? 3600)
    );

    auth_set_cookie(
        'velkoran_access_token',
        $accessToken,
        time() + $expiresIn
    );

    auth_set_cookie(
        'velkoran_refresh_token',
        $newRefreshToken,
        time() + (30 * 24 * 60 * 60)
    );

    return $accessToken;
}

/**
 * Verify the current user's access token with Supabase.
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
        error_log('VELKORAN: Auth configuration is unavailable.');
        return null;
    }

    $token = auth_access_token();

    if ($token === null) {
        return null;
    }

    $result = auth_supabase_request(
        '/auth/v1/user',
        [
            'access_token' => $token
        ],
        true
    );

    if (!$result['ok'] && isset($_COOKIE['velkoran_refresh_token'])) {
        $token = auth_refresh_access_token();

        if ($token !== null) {
            $result = auth_supabase_request(
                '/auth/v1/user',
                [
                    'access_token' => $token
                ],
                true
            );
        }
    }

    if (!$result['ok'] || !is_array($result['data'])) {
        return null;
    }

    $user = $result['data'];

    if (
        empty($user['id']) ||
        !is_string($user['id']) ||
        !preg_match(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i',
            $user['id']
        )
    ) {
        return null;
    }

    $cachedUser = $user;

    return $cachedUser;
}

function auth_user_id(): ?string
{
    $user = auth_current_user();

    return $user['id'] ?? null;
}

/**
 * Only trust server-managed app_metadata.
 * Never read roles from user_metadata.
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

    return in_array(
        $role,
        ['user', 'admin', 'police'],
        true
    ) ? $role : 'user';
}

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
            app_response(false, 'Access denied.'),
            403
        );
    }

    return $user;
}

function auth_require_admin(): array
{
    return auth_require_role(['admin']);
}

function auth_require_police(): array
{
    return auth_require_role(['police']);
}

function auth_require_authorized_responder(): array
{
    return auth_require_role(['admin', 'police']);
}

/**
 * Log out by clearing local authentication cookies.
 * Call the Supabase logout endpoint as well when implementing
 * the logout page.
 */
function auth_logout_cookies(): void
{
    auth_clear_cookies();
}
