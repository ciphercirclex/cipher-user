<?php
// cipher_animation.php
// No session_start() here, as usersdb.php in session.php handles session
?>
<div class="cipher-overlay" id="cipherOverlay">
    <div class="cipher-text" id="cipherText">
        <span>C</span><span>I</span><span>P</span><span>H</span><span>E</span><span>R</span>
    </div>
</div>

<style>
/* Define CSS custom properties for themes */
:root {
    /* Dark theme */
    --cipher-background: #0a0a0a;
    --cipher-text-color: #00ccffff;
    --cipher-text-shadow: 0 0 10px #00ccffff;
}

:root[data-theme="light"] {
    /* Light theme */
    --cipher-background: #ffffff;
    --cipher-text-color: #00ccffff;
}

.cipher-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: var(--cipher-background);
    display: none; /* Hidden by default */
    justify-content: center;
    align-items: center;
    z-index: 1000;
    transition: background 0.3s;
    overflow: hidden;
}

.cipher-overlay.no-network {
    background: rgba(10, 10, 10, 0.7); /* Semi-transparent background for no network */
}

.cipher-text {
    font-size: 25px;
    color: var(--cipher-text-color);
    font-family: 'Roboto Mono', monospace;
    font-weight: 700;
    letter-spacing: 2px;
    white-space: nowrap;
    text-shadow: var(--cipher-text-shadow);
    animation: var(--cipher-animation, none);
    position: relative;
}

@keyframes pulseCipherWhite {
    0% { text-shadow: 0 0 10px rgba(176, 196, 222, 0.7); }
    50% { text-shadow: 0 0 15px rgba(176, 196, 222, 1); }
    100% { text-shadow: 0 0 10px rgba(176, 196, 222, 0.7); }
}

.cipher-text span {
    opacity: 0;
    animation: fadeInLetter 0.2s ease-in forwards;
}

.cipher-text span:nth-child(1) { animation-delay: 0s; }
.cipher-text span:nth-child(2) { animation-delay: 0.1s; }
.cipher-text span:nth-child(3) { animation-delay: 0.2s; }
.cipher-text span:nth-child(4) { animation-delay: 0.3s; }
.cipher-text span:nth-child(5) { animation-delay: 0.4s; }
.cipher-text span:nth-child(6) { animation-delay: 0.5s; }

@keyframes fadeInLetter {
    to { opacity: 1; }
}

.cipher-overlay.fade-out {
    animation: fadeOut 0.3s forwards;
}

@keyframes fadeOut {
    0% { opacity: 1; }
    100% { opacity: 0; }
}

/* No-network sequential fade animation */
.cipher-text.no-network span {
    animation: sequentialFade 1.2s infinite ease-in-out;
}

.cipher-text.no-network span:nth-child(1) { animation-delay: 0s; }
.cipher-text.no-network span:nth-child(2) { animation-delay: 0.2s; }
.cipher-text.no-network span:nth-child(3) { animation-delay: 0.4s; }
.cipher-text.no-network span:nth-child(4) { animation-delay: 0.6s; }
.cipher-text.no-network span:nth-child(5) { animation-delay: 0.8s; }
.cipher-text.no-network span:nth-child(6) { animation-delay: 1.0s; }

@keyframes sequentialFade {
    0% {
        opacity: 0;
        transform: scale(1);
    }
    25% {
        opacity: 1;
        transform: scale(1.2);
    }
    50% {
        opacity: 0.5;
        transform: scale(1.1);
    }
    100% {
        opacity: 0;
        transform: scale(1);
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    console.log('Initializing cipher animation...');

    // Set theme based on system preference
    const setTheme = () => {
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        document.documentElement.setAttribute('data-theme', prefersDark ? 'dark' : 'light');
        const cipherText = document.getElementById('cipherText');
        if (cipherText && !cipherText.classList.contains('no-network')) {
            cipherText.style.animation = prefersDark ? 'none' : 'pulseCipherWhite 2s infinite';
        } else if (!cipherText) {
            console.error('Cipher text element not found');
        }
    };

    // Set initial theme
    setTheme();

    // Listen for system theme changes
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', setTheme);

    // Handle cipher overlay fade-out for good network and inactivity
    const handleGoodNetworkAndInactive = () => {
        const cipherOverlay = document.getElementById('cipherOverlay');
        const cipherText = document.getElementById('cipherText');
        if (cipherOverlay && cipherText) {
            cipherText.classList.remove('no-network');
            cipherOverlay.classList.remove('no-network');
            cipherOverlay.style.display = 'flex';
            setTimeout(() => {
                cipherOverlay.classList.add('fade-out');
                setTimeout(() => {
                    cipherOverlay.style.display = 'none';
                }, 300);
            }, 1800);
        } else {
            console.error('Cipher overlay or text element not found');
        }
    };

    // Handle no network animation
    const handleNoNetwork = () => {
        const cipherOverlay = document.getElementById('cipherOverlay');
        const cipherText = document.getElementById('cipherText');
        if (cipherOverlay && cipherText) {
            cipherOverlay.classList.add('no-network');
            cipherText.classList.add('no-network');
            cipherOverlay.style.display = 'flex';
            cipherText.style.animation = 'none';
        } else {
            console.error('Cipher overlay or text element not found');
        }
    };

    // Check session status for signed-in users
    async function checkSessionStatus() {
        // Skip session check on createaccount.php
        if (window.location.pathname.includes('createaccount.php')) {
            console.log('Skipping session check on create account page');
            return { isSignedIn: false, isTimedOut: true };
        }
        try {
            const response = await fetch('check_session_timeout.php', {
                method: 'GET',
                headers: { 'Content-Type': 'application/json' },
                credentials: 'same-origin'
            });
            if (!response.ok) {
                console.log('Session check returned non-OK status:', response.status);
                return { isSignedIn: false, isTimedOut: true };
            }
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                console.log('Session check returned non-JSON response');
                return { isSignedIn: false, isTimedOut: true };
            }
            const data = await response.json();
            return { isSignedIn: true, isTimedOut: data.timeout };
        } catch (error) {
            console.error('Error checking session status:', error);
            return { isSignedIn: false, isTimedOut: true };
        }
    }

    // Check inactivity for non-signed-in users using local storage
    const checkLocalStorageInactivity = () => {
        const lastActivity = localStorage.getItem('lastActivity');
        const currentTime = Date.now() / 1000;
        const timeoutDuration = 1800;
        if (!lastActivity || (currentTime - parseInt(lastActivity)) > timeoutDuration) {
            localStorage.setItem('lastActivity', Math.floor(currentTime));
            return true;
        }
        localStorage.setItem('lastActivity', Math.floor(currentTime));
        return false;
    };

    // Network and activity check
    const checkNetworkAndActivity = async () => {
        try {
            const xhr = new XMLHttpRequest();
            xhr.open("GET", "https://jsonplaceholder.typicode.com/posts", true);
            xhr.onload = async () => {
                if (xhr.status >= 200 && xhr.status < 300) {
                    console.log('Network is good, checking activity...');
                    const sessionStatus = await checkSessionStatus();
                    let isInactive = false;

                    if (sessionStatus.isSignedIn) {
                        isInactive = sessionStatus.isTimedOut;
                        console.log('Signed-in user, session timeout:', isInactive);
                    } else {
                        isInactive = checkLocalStorageInactivity();
                        console.log('Non-signed-in user, inactive:', isInactive);
                    }

                    if (isInactive) {
                        console.log('User inactive for over 30 minutes, showing cipher animation');
                        handleGoodNetworkAndInactive();
                    } else {
                        console.log('User active, hiding cipher animation');
                        const cipherOverlay = document.getElementById('cipherOverlay');
                        if (cipherOverlay) {
                            cipherOverlay.style.display = 'none';
                        } else {
                            console.error('Cipher overlay element not found');
                        }
                    }
                } else {
                    console.log('Network is down, showing sequential fade animation');
                    handleNoNetwork();
                }
            };
            xhr.onerror = () => {
                console.log('Network error, showing sequential fade animation');
                handleNoNetwork();
            };
            xhr.send();
        } catch (error) {
            console.error('Network check error:', error);
            handleNoNetwork();
        }
    };

    // Run the network and activity check immediately and then every 100ms
    window.onload = () => {
        checkNetworkAndActivity();
        setInterval(checkNetworkAndActivity, 100);
    };
});
</script>