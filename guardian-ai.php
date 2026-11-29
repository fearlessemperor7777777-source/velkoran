
<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#274245">
<title>Guardian AI | VELKORAN</title>
<link rel="stylesheet" href="style.css">

<style>
:root {
    --ga-dark:#274245;
    --ga-deep:#1b3032;
    --ga-cream:#DFD6AE;
    --ga-glass:rgba(255,255,255,.07);
    --ga-border:rgba(223,214,174,.2);
}
body {background:var(--ga-dark);color:var(--ga-cream)}
.ga-page {width:min(1100px,93%);margin:auto;padding:45px 0 75px}
.ga-heading {margin-bottom:25px}
.ga-heading h1 {font-size:clamp(2rem,5vw,3.4rem);margin:8px 0}
.ga-heading p {max-width:700px;line-height:1.7;opacity:.8}
.ga-layout {display:grid;grid-template-columns:300px 1fr;gap:20px}
.ga-panel {
    border:1px solid var(--ga-border);
    background:var(--ga-glass);
    border-radius:20px;padding:20px;
    backdrop-filter:blur(18px);
}
.ga-panel h2 {font-size:1.1rem;margin:0 0 15px}
.ga-quick {display:flex;flex-direction:column;gap:10px}
.ga-quick button,.ga-action {
    border:1px solid var(--ga-border);
    border-radius:12px;padding:12px;
    color:var(--ga-cream);
    background:rgba(255,255,255,.06);
    cursor:pointer;text-align:left;
    font:inherit;transition:.2s;
}
.ga-quick button:hover,.ga-action:hover {
    background:var(--ga-cream);color:var(--ga-deep)
}
.ga-chat {
    height:480px;overflow-y:auto;
    display:flex;flex-direction:column;gap:14px;
    padding:8px 4px 20px;
}
.ga-message {
    max-width:88%;padding:13px 15px;
    border-radius:15px;line-height:1.6;
    white-space:pre-wrap;overflow-wrap:anywhere;
}
.ga-bot {
    align-self:flex-start;
    background:rgba(255,255,255,.1);
    border:1px solid var(--ga-border);
}
.ga-user {
    align-self:flex-end;
    background:var(--ga-cream);color:var(--ga-deep);
}
.ga-compose {
    display:flex;gap:10px;align-items:center;
    border-top:1px solid var(--ga-border);padding-top:15px;
}
.ga-compose textarea {
    flex:1;min-width:0;resize:vertical;min-height:48px;max-height:130px;
    padding:13px;border-radius:12px;
    border:1px solid var(--ga-border);
    background:rgba(255,255,255,.07);
    color:var(--ga-cream);font:inherit;
}
.ga-compose textarea::placeholder {color:rgba(223,214,174,.55)}
.ga-action {text-align:center;font-weight:650}
.ga-send {background:var(--ga-cream);color:var(--ga-deep)}
.ga-note {font-size:.83rem;opacity:.7;line-height:1.7;margin-top:15px}
.ga-emergency {
    border:1px solid rgba(255,120,100,.5);
    background:rgba(160,40,35,.12);
    border-radius:15px;padding:16px;margin-bottom:18px;
}
.ga-emergency a {color:var(--ga-cream);font-weight:700}
.ga-status {font-size:.83rem;opacity:.8;margin-top:10px}
@media(max-width:750px) {
    .ga-layout {grid-template-columns:1fr}
    .ga-quick {display:grid;grid-template-columns:1fr 1fr}
    .ga-chat {height:400px}
    .ga-compose {flex-wrap:wrap}
    .ga-compose textarea {flex-basis:100%}
}
</style>
</head>

<body>

<header class="site-header">
    <div class="container">
        <a href="index.php" class="logo">VELKORAN</a>
        <nav>
            <a href="index.php">Home</a>
            <a href="sos.php">SOS</a>
            <a href="nearby-safety.php">Nearby Safety</a>
            <a href="guardian-ai.php" aria-current="page">Guardian AI</a>
        </nav>
    </div>
</header>

<main class="ga-page">

<section class="ga-heading">
    <p>VELKORAN INTELLIGENT SAFETY ASSISTANT</p>
    <h1>Meet <span>Guardian AI</span></h1>
    <p>
        Your digital safety companion for practical safety guidance,
        emergency preparation and helpful recommendations.
    </p>
</section>

<div class="ga-emergency">
    <strong>Emergency?</strong>
    <p>
        If you are in immediate danger, call India's emergency number
        <strong>112</strong> or use the SOS feature.
    </p>
    <a href="sos.php">Open VELKORAN SOS →</a>
</div>

<div class="ga-layout">

    <aside class="ga-panel">
        <h2>Quick Safety Topics</h2>

        <div class="ga-quick">
            <button type="button" data-prompt="What should I do if I feel someone is following me?">
                👀 Being followed
            </button>
            <button type="button" data-prompt="Give me a checklist for travelling safely.">
                🚕 Travel safety
            </button>
            <button type="button" data-prompt="What should I do if I feel unsafe in a public place?">
                🏙️ Public safety
            </button>
            <button type="button" data-prompt="How can I prepare for an emergency?">
                🚨 Emergency preparation
            </button>
            <button type="button" data-prompt="Give me digital and online safety tips.">
                🔐 Digital safety
            </button>
            <button type="button" data-prompt="How can I share my journey safely with a trusted contact?">
                📍 Journey sharing
            </button>
        </div>

        <div style="margin-top:22px">
            <h2>Useful Pages</h2>
            <div class="ga-quick">
                <a class="ga-action" href="nearby-safety.php" style="text-decoration:none">
                    Nearby Safety Finder →
                </a>
                <a class="ga-action" href="safe-ride.php" style="text-decoration:none">
                    Safe Ride →
                </a>
                <a class="ga-action" href="live-map.php" style="text-decoration:none">
                    Live Map →
                </a>
            </div>
        </div>

        <p class="ga-note">
            Guardian AI is a guidance interface. It does not independently
            contact emergency services or monitor your surroundings.
        </p>
    </aside>

    <section class="ga-panel">
        <h2>Guardian AI Chat</h2>

        <div class="ga-chat" id="chat" aria-live="polite">
            <div class="ga-message ga-bot">
                Hello! I'm Guardian AI from VELKORAN. 👋

                I can help you with safety tips, travel preparation,
                emergency checklists and practical guidance.

                What would you like help with today?
            </div>
        </div>

        <form class="ga-compose" id="chatForm">
            <textarea id="messageInput"
                placeholder="Ask Guardian AI something..."
                aria-label="Message Guardian AI"
                required></textarea>

            <button class="ga-action" id="voiceBtn" type="button"
                title="Voice input">🎙️</button>

            <button class="ga-action ga-send" type="submit">
                Send ➤
            </button>
        </form>

        <div class="ga-status" id="voiceStatus" role="status" aria-live="polite">
            Voice input availability depends on your browser.
        </div>

        <p class="ga-note">
            This version uses a built-in safety-guidance response system.
            It is not connected to a live AI model. Do not enter passwords,
            private credentials or sensitive personal information.
        </p>
    </section>

</div>
</main>

<script>
(() => {
    "use strict";

    const chat = document.getElementById("chat");
    const form = document.getElementById("chatForm");
    const input = document.getElementById("messageInput");
    const voiceBtn = document.getElementById("voiceBtn");
    const voiceStatus = document.getElementById("voiceStatus");

    function addMessage(message, sender) {
        const bubble = document.createElement("div");
        bubble.className = "ga-message " +
            (sender === "user" ? "ga-user" : "ga-bot");
        bubble.textContent = message;
        chat.appendChild(bubble);
        chat.scrollTop = chat.scrollHeight;
    }

    function getSafetyResponse(message) {
        const text = message.toLowerCase();

        if (
            text.includes("following") ||
            text.includes("stalking") ||
            text.includes("chasing")
        ) {
            return "If you think someone is following you:\n\n" +
                "1. Move towards a busy, well-lit public place.\n" +
                "2. Avoid going directly home if you think you are being followed.\n" +
                "3. Contact someone you trust and share your location.\n" +
                "4. If you are in immediate danger in India, call 112.\n" +
                "5. Do not confront the person if it could increase the danger.";
        }

        if (
            text.includes("travel") ||
            text.includes("ride") ||
            text.includes("journey") ||
            text.includes("taxi")
        ) {
            return "Travel safety checklist:\n\n" +
                "1. Plan your destination and route.\n" +
                "2. Use a trusted transport provider.\n" +
                "3. Verify the vehicle and driver details.\n" +
                "4. Share your journey with a trusted contact.\n" +
                "5. Keep your phone charged.\n" +
                "6. Use VELKORAN Safe Ride to view your journey while the page is open.";
        }

        if (
            text.includes("public place") ||
            text.includes("unsafe") ||
            text.includes("crowd")
        ) {
            return "If you feel unsafe in a public place:\n\n" +
                "1. Move towards a staffed, well-lit location.\n" +
                "2. Approach security personnel or trusted staff.\n" +
                "3. Contact a trusted person.\n" +
                "4. Avoid isolated areas.\n" +
                "5. Call 112 in India if you face immediate danger.";
        }

        if (
            text.includes("emergency") ||
            text.includes("danger") ||
            text.includes("help")
        ) {
            return "Emergency preparation:\n\n" +
                "1. Save emergency contacts on your phone.\n" +
                "2. Keep your phone charged.\n" +
                "3. Know your current location.\n" +
                "4. Move to a safer public place if possible.\n" +
                "5. Contact emergency services directly.\n\n" +
                "In India, call 112 for emergency assistance. If you are in immediate danger, do not wait for this chat.";
        }

        if (
            text.includes("online") ||
            text.includes("digital") ||
            text.includes("password") ||
            text.includes("privacy")
        ) {
            return "Digital safety tips:\n\n" +
                "1. Use unique, strong passwords.\n" +
                "2. Enable two-factor authentication.\n" +
                "3. Avoid sharing OTPs or passwords.\n" +
                "4. Check location-sharing permissions.\n" +
                "5. Avoid unknown links and suspicious downloads.\n" +
                "6. Report online threats through appropriate official channels.";
        }

        if (
            text.includes("location") ||
            text.includes("guardian") ||
            text.includes("share")
        ) {
            return "Safe location sharing:\n\n" +
                "1. Choose a trusted contact.\n" +
                "2. Tell them your destination and expected arrival time.\n" +
                "3. Share your location using a trusted map or messaging app.\n" +
                "4. Confirm when you arrive.\n" +
                "5. Review who can access your location and stop sharing when no longer needed.\n\n" +
                "VELKORAN's current Safe Ride page shares a location snapshot; it does not provide continuous guardian tracking.";
        }

        return "I can help with general safety guidance. Try asking about:\n\n" +
            "• What to do if someone follows you\n" +
            "• Safe travel and ride preparation\n" +
            "• Emergency preparation\n" +
            "• Public-place safety\n" +
            "• Digital privacy and online safety\n" +
            "• Sharing your journey with a trusted person\n\n" +
            "For immediate danger, contact emergency services directly. In India, call 112.";
    }

    function sendMessage(message) {
        const clean = message.trim();
        if (!clean) return;

        addMessage(clean, "user");
        input.value = "";

        const reply = getSafetyResponse(clean);

        window.setTimeout(() => {
            addMessage(reply, "bot");
        }, 350);
    }

    form.addEventListener("submit", event => {
        event.preventDefault();
        sendMessage(input.value);
    });

    document.querySelectorAll("[data-prompt]").forEach(button => {
        button.addEventListener("click", () => {
            sendMessage(button.dataset.prompt);
        });
    });

    const SpeechRecognition =
        window.SpeechRecognition || window.webkitSpeechRecognition;

    if (SpeechRecognition) {
        const recognition = new SpeechRecognition();
        recognition.lang = "en-IN";
        recognition.interimResults = false;
        recognition.maxAlternatives = 1;

        voiceBtn.addEventListener("click", () => {
            voiceStatus.textContent = "Listening... Speak now.";
            recognition.start();
        });

        recognition.addEventListener("result", event => {
            const transcript = event.results[0][0].transcript;
            input.value = transcript;
            voiceStatus.textContent = "Voice input received. Press Send to submit.";
        });

        recognition.addEventListener("error", event => {
            voiceStatus.textContent =
                "Voice input error: " + event.error +
                ". You can type your message instead.";
        });

        recognition.addEventListener("end", () => {
            if (voiceStatus.textContent === "Listening... Speak now.") {
                voiceStatus.textContent = "Voice input ended.";
            }
        });
    } else {
        voiceBtn.disabled = true;
        voiceStatus.textContent =
            "Voice recognition is not supported in this browser. You can type your message.";
    }
})();
</script>

</body>
</html>
