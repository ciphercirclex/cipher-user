<?php
// createandloginstyle.php
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@300;400;700&display=swap');

/* Define CSS custom properties for light and dark themes */
:root {
    --background: #000000;
    --text-color: #d9d9d9;
    --form-background: rgba(30, 30, 30, 0.9);
    --border-color: #555555;
    --focus-border-color: #00ccff;
    --focus-box-shadow: 0 0 8px #00ccff;
    --button-background: #00ccff;
    --button-text-color: #d9d9d9;
    --button-hover-background: #00aeffff;
    --button-box-shadow: 0 0 8px rgba(85, 85, 85, 0.5);
    --button-hover-box-shadow: 0 0 10px rgba(138, 43, 226, 0.7);
    --link-color: #d9d9d9;
    --link-hover-color: #00ccff;
    --link-hover-text-shadow: 0 0 8px #00ccff;
    --alert-background: rgba(30, 30, 30, 0.9);
    --alert-border-color: #555555;
    --alert-box-shadow: 0 0 8px rgba(85, 85, 85, 0.5);
    --text-shadow: 0 0 3px rgba(85, 85, 85, 0.3);
    --title-text-shadow: 0 0 6px rgba(85, 85, 85, 0.3);
    --checkbox-accent-color: #555555;
    --input-background: rgba(20, 20, 20, 0.7);
    --input-focus-background: rgba(20, 20, 20, 0.9);
    --logo-color: #00ccff;
    --logo-glow: 0 0 10px #00ccff;
    --tagline-color: #d9d9d9;
}

:root[data-theme="light"] {
    --background: #ffffff;
    --text-color: #000000;
    --form-background: rgba(255, 255, 255, 0.95);
    --border-color: #b0c4de;
    --focus-border-color: #4682b4;
    --focus-box-shadow: 0 0 12px rgba(70, 130, 180, 0.7);
    --button-background: #b0c4de;
    --button-text-color: #000000;
    --button-hover-background: #4682b4;
    --button-box-shadow: 0 0 12px rgba(176, 196, 222, 0.7);
    --button-hover-box-shadow: 0 0 15px rgba(70, 130, 180, 0.9);
    --link-color: #b0c4de;
    --link-hover-color: #4682b4;
    --link-hover-text-shadow: 0 0 10px rgba(70, 130, 180, 0.7);
    --alert-background: rgba(255, 255, 255, 0.95);
    --alert-border-color: #b0c4de;
    --alert-box-shadow: 0 0 12px rgba(176, 196, 222, 0.7);
    --text-shadow: 0 0 5px rgba(176, 196, 222, 0.3);
    --title-text-shadow: 0 0 8px rgba(176, 196, 222, 0.5);
    --checkbox-accent-color: #b0c4de;
    --input-background: rgba(255, 255, 255, 0.1);
    --input-focus-background: rgba(255, 255, 255, 0.2);
    --logo-color: #00ccff;
    --logo-glow: 0 0 10px #00ccff;
    --tagline-color: #333333;
}

* {
    font-family: 'Roboto Mono', monospace;
    box-sizing: border-box;
}

html, body {
    margin: 0;
    padding: 0;
    height: 100%;
    width: 100%;
    background: var(--background);
    color: var(--text-color);
    display: flex;
    justify-content: center;
    align-items: center;
    position: relative;
    touch-action: manipulation;
    overflow: hidden;
}

/* Starfield and galaxy animation for dark mode */
:root[data-theme="dark"] body {
    background: linear-gradient(
        135deg,
        #000000 60%,
        rgba(0, 204, 255, 0.1) 85%,
        rgba(0, 204, 255, 0.05) 100%
    );
    position: relative;
    overflow: hidden;
}

:root[data-theme="dark"] body::before,
:root[data-theme="dark"] body::after,
:root[data-theme="dark"] body > .galaxy-layer {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    width: 200%;
    height: 100vh;
    pointer-events: none;
    z-index: -1;
}

:root[data-theme="dark"] body::before {
    background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="1000" height="1000"><circle cx="50" cy="100" r="1" fill="rgba(255,255,255,0.3)"/><circle cx="100" cy="200" r="1.2" fill="rgba(255,255,255,0.4)"/><circle cx="150" cy="300" r="0.8" fill="rgba(255,255,255,0.3)"/><circle cx="200" cy="400" r="1" fill="rgba(255,255,255,0.35)"/><circle cx="250" cy="500" r="0.9" fill="rgba(255,255,255,0.3)"/><circle cx="300" cy="600" r="1.1" fill="rgba(255,255,255,0.4)"/><circle cx="350" cy="700" r="1" fill="rgba(255,255,255,0.35)"/><circle cx="400" cy="800" r="0.8" fill="rgba(255,255,255,0.3)"/><circle cx="450" cy="150" r="1.2" fill="rgba(255,255,255,0.4)"/><circle cx="500" cy="250" r="0.9" fill="rgba(255,255,255,0.3)"/><circle cx="550" cy="350" r="1" fill="rgba(255,255,255,0.3)"/><circle cx="600" cy="450" r="1.2" fill="rgba(255,255,255,0.4)"/><circle cx="650" cy="550" r="0.8" fill="rgba(255,255,255,0.3)"/><circle cx="700" cy="650" r="1" fill="rgba(255,255,255,0.35)"/><circle cx="750" cy="750" r="0.9" fill="rgba(255,255,255,0.3)"/><circle cx="800" cy="200" r="1.1" fill="rgba(255,255,255,0.4)"/><circle cx="850" cy="300" r="1" fill="rgba(255,255,255,0.35)"/><circle cx="900" cy="400" r="0.8" fill="rgba(255,255,255,0.3)"/><circle cx="950" cy="500" r="1.2" fill="rgba(255,255,255,0.4)"/><circle cx="975" cy="600" r="0.9" fill="rgba(255,255,255,0.3)"/></svg>') repeat;
    background-size: 600px 600px;
    animation: starfield1 60s linear infinite;
    opacity: 0.8;
}

:root[data-theme="dark"] body::after {
    background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="1000" height="1000"><circle cx="75" cy="125" r="1.5" fill="rgba(255,255,255,0.4)"/><circle cx="125" cy="225" r="1.3" fill="rgba(255,255,255,0.45)"/><circle cx="175" cy="325" r="1.1" fill="rgba(255,255,255,0.4)"/><circle cx="225" cy="425" r="1.4" fill="rgba(255,255,255,0.4)"/><circle cx="275" cy="525" r="1.2" fill="rgba(255,255,255,0.4)"/><circle cx="325" cy="625" r="1.3" fill="rgba(255,255,255,0.45)"/><circle cx="375" cy="725" r="1.1" fill="rgba(255,255,255,0.4)"/><circle cx="425" cy="825" r="1.4" fill="rgba(255,255,255,0.4)"/><circle cx="475" cy="175" r="1.2" fill="rgba(255,255,255,0.4)"/><circle cx="525" cy="275" r="1.3" fill="rgba(255,255,255,0.45)"/><circle cx="575" cy="375" r="1.1" fill="rgba(255,255,255,0.4)"/><circle cx="625" cy="475" r="1.4" fill="rgba(255,255,255,0.4)"/><circle cx="675" cy="575" r="1.2" fill="rgba(255,255,255,0.4)"/><circle cx="725" cy="675" r="1.3" fill="rgba(255,255,255,0.45)"/><circle cx="775" cy="775" r="1.1" fill="rgba(255,255,255,0.4)"/><circle cx="825" cy="225" r="1.4" fill="rgba(255,255,255,0.4)"/><circle cx="875" cy="325" r="1.2" fill="rgba(255,255,255,0.4)"/><circle cx="925" cy="425" r="1.3" fill="rgba(255,255,255,0.45)"/><circle cx="975" cy="525" r="1.1" fill="rgba(255,255,255,0.4)"/><circle cx="950" cy="625" r="1.4" fill="rgba(255,255,255,0.4)"/></svg>') repeat;
    background-size: 600px 600px;
    animation: starfield2 80s linear infinite;
    opacity: 0.6;
}

:root[data-theme="dark"] body > .galaxy-layer {
    background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="1000" height="1000"><circle cx="100" cy="150" r="2" fill="rgba(0,204,255,0.15)"/><circle cx="150" cy="250" r="2.5" fill="rgba(0,204,255,0.2)"/><circle cx="200" cy="350" r="2" fill="rgba(0,204,255,0.15)"/><circle cx="250" cy="450" r="2.2" fill="rgba(0,204,255,0.18)"/><circle cx="300" cy="550" r="2.1" fill="rgba(0,204,255,0.15)"/><circle cx="350" cy="650" r="2.3" fill="rgba(0,204,255,0.2)"/><circle cx="400" cy="750" r="2" fill="rgba(0,204,255,0.15)"/><circle cx="450" cy="850" r="2.4" fill="rgba(0,204,255,0.18)"/><circle cx="500" cy="200" r="2.2" fill="rgba(0,204,255,0.15)"/><circle cx="550" cy="300" r="2.3" fill="rgba(0,204,255,0.2)"/><circle cx="600" cy="400" r="2" fill="rgba(0,204,255,0.15)"/><circle cx="650" cy="500" r="2.5" fill="rgba(0,204,255,0.2)"/><circle cx="700" cy="600" r="2.1" fill="rgba(0,204,255,0.15)"/><circle cx="750" cy="700" r="2.2" fill="rgba(0,204,255,0.18)"/><circle cx="800" cy="800" r="2" fill="rgba(0,204,255,0.15)"/><circle cx="850" cy="250" r="2.4" fill="rgba(0,204,255,0.18)"/><circle cx="900" cy="350" r="2.2" fill="rgba(0,204,255,0.15)"/><circle cx="950" cy="450" r="2.3" fill="rgba(0,204,255,0.2)"/><circle cx="975" cy="550" r="2" fill="rgba(0,204,255,0.15)"/><circle cx="925" cy="650" r="2.5" fill="rgba(0,204,255,0.2)"/></svg>') repeat;
    background-size: 600px 600px;
    animation: starfield3 100s linear infinite;
    opacity: 0.5;
}

/* Nebula-like gradient overlay */
:root[data-theme="dark"] body > .nebula-layer {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100vh;
    background: radial-gradient(
        ellipse at top left,
        rgba(0, 204, 255, 0.1) 0%,
        transparent 70%
    );
    pointer-events: none;
    z-index: -1;
    animation: nebulaGlow 20s ease-in-out infinite;
}

@keyframes starfield1 {
    from { transform: translateX(0); }
    to { transform: translateX(-1000px); }
}

@keyframes starfield2 {
    from { transform: translateX(0); }
    to { transform: translateX(-1000px); }
}

@keyframes starfield3 {
    from { transform: translateX(0); }
    to { transform: translateX(-1000px); }
}

@keyframes nebulaGlow {
    0%, 100% { opacity: 0.3; }
    50% { opacity: 0.5; }
}

/* Twinkle animation for stars */
:root[data-theme="dark"] body {
    animation: twinkle 3s infinite;
}

@keyframes twinkle {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.85; }
}

body {
    -webkit-touch-callout: none;
}

body::-webkit-scrollbar {
    display: none;
}

input[type=number]::-webkit-inner-spin-button,
input[type=number]::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

input, select, textarea {
    font-size: 16px;
    font-weight: 700;
    -webkit-text-size-adjust: none;
    -moz-text-size-adjust: none;
    -ms-text-size-adjust: none;
    text-size-adjust: none;
    touch-action: manipulation;
}

input:focus, select:focus, textarea:focus {
    font-size: 16px !important;
    -webkit-text-size-adjust: none !important;
    text-size-adjust: none !important;
}

textarea {
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    resize: none;
    overflow-y: auto;
}

textarea::-webkit-scrollbar {
    width: 0;
    background: transparent;
}

textarea:focus {
    border: none;
}

.main-container {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    width: 100%;
    max-width: 1200px;
    padding: 1rem;
    flex-wrap: wrap;
    gap: 1rem;
}

.logo-section {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    min-width: 200px;
}

.logo {
    font-size: clamp(2.5rem, 10vw, 4.5rem);
    font-weight: 700;
    color: var(--logo-color);
    letter-spacing: 2px;
    margin: 0;
}

.tagline {
    font-size: clamp(0.7rem, 2.5vw, 0.9rem);
    font-weight: 400;
    color: var(--tagline-color);
    margin-top: 0.5rem;
    text-align: center;
}

.form-container, .form1-container {
    background: var(--form-background);
    padding: 0px 20px;
    padding-top: 5px;
    border-radius: 10px;
    width: 100%;
    max-width: min(90vw, 320px);
    box-shadow: var(--alert-box-shadow);
    flex: 0 1 auto;
    margin: 1rem;
    margin-left: auto;
}

.form1-container {
    position: relative;
    height: 500px;
    overflow: hidden;
}

.form1-container::-webkit-scrollbar {
    display: none;
}

.header-row {
    display: flex;
    align-items: center;
    justify-content: flex-start;
    margin-bottom: 1rem;
    width: 100%;
}

.back-arrow {
    cursor: pointer;
    font-size: 1.1rem;
    color: var(--link-color);
    transition: color 0.3s, text-shadow 0.3s, transform 0.3s;
    margin-right: 0.5rem;
    flex-shrink: 0;
}

.back-arrow:hover {
    color: var(--link-hover-color);
    text-shadow: var(--link-hover-text-shadow);
    transform: scale(1.1);
}

h2 {
    color: var(--text-color);
    letter-spacing: 2px;
    margin: 0;
    margin-bottom: 10px;
    padding: 10px 0px;
    font-weight: 700;
    font-size: clamp(1.2rem, 5vw, 1.5rem);
    text-align: center;
    text-shadow: var(--title-text-shadow);
    animation: var(--theme-animation, none);
}

@keyframes pulseGlowWhite {
    0% { text-shadow: 0 0 8px rgba(176, 196, 222, 0.5); }
    50% { text-shadow: 0 0 12px rgba(176, 196, 222, 0.8); }
    100% { text-shadow: 0 0 8px rgba(176, 196, 222, 0.5); }
}

.form-title {
    text-align: center;
    flex-grow: 1;
    padding: 5px 0px;
    white-space: normal;
    overflow-wrap: break-word;
    max-width: 100%;
    line-height: 1.2;
}

.form-title.createaccounttitle {
    position: sticky;
    top: 0;
    background: var(--form-background);
    z-index: 10;
    padding: 10px 0;
    margin: 0;
    width: 100%;
    box-sizing: border-box;
}

.form-group {
    margin-bottom: 0.9rem;
    position: relative;
}

label {
    display: block;
    margin-bottom: 0.3rem;
    color: var(--link-color);
    font-size: clamp(0.7rem, 2.5vw, 0.8rem);
    font-weight: 400;
    text-shadow: var(--text-shadow);
}

input, select {
    width: 100%;
    padding: 0.6rem;
    border: 2px solid var(--border-color);
    border-radius: 5px;
    background: var(--input-background);
    color: var(--text-color);
    font-size: clamp(0.7rem, 2.5vw, 0.8rem);
    transition: border-color 0.3s, box-shadow 0.3s, background 0.3s;
}

input:focus, select:focus {
    outline: none;
    border-color: var(--focus-border-color);
    box-shadow: var(--focus-box-shadow);
    background: var(--input-focus-background);
}

.password-match {
    border-color: #00ff00 !important;
    box-shadow: 0 0 10px #00ff00 !important;
}

body[data-theme="light"] .password-match {
    border-color: #008000 !important;
    box-shadow: 0 0 10px rgba(0, 128, 0, 0.7) !important;
}

button {
    width: 100%;
    padding: 0.7rem;
    background: var(--button-background);
    color: var(--button-text-color);
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: clamp(0.8rem, 2.5vw, 0.9rem);
    font-weight: 700;
    text-transform: uppercase;
    transition: background 0.3s, box-shadow 0.3s, transform 0.3s;
    box-shadow: var(--button-box-shadow);
}

button:hover {
    background: var(--button-hover-background);
    box-shadow: var(--button-hover-box-shadow);
    transform: scale(1.05);
}

.link {
    text-align: center;
    margin-top: 0.6rem;
}

a {
    color: var(--link-color);
    text-decoration: none;
    font-size: clamp(0.7rem, 2.5vw, 0.8rem);
    font-weight: 400;
    transition: color 0.3s, text-shadow 0.3s, transform 0.3s;
}

a:hover {
    color: var(--link-hover-color);
    text-shadow: var(--link-hover-text-shadow);
    transform: scale(1.1);
}

.alert {
    position: fixed;
    top: -100px;
    left: 50%;
    transform: translateX(-50%);
    background: var(--alert-background);
    color: var(--text-color);
    padding: 0.6rem 1.2rem;
    border: 2px solid var(--alert-border-color);
    border-radius: 5px;
    box-shadow: var(--alert-box-shadow);
    z-index: 1000;
    transition: top 0.3s ease-in-out;
    font-size: clamp(0.7rem, 2.5vw, 0.8rem);
    font-weight: 400;
    max-width: 90%;
    text-align: center;
}

.alert.show {
    top: 1rem;
}

.terms-field {
    display: flex;
    align-items: center;
    font-size: 10px;
}

.terms-field input[type="checkbox"] {
    margin-right: 0.5rem;
    width: auto;
    accent-color: var(--checkbox-accent-color);
}

.inputs-scrollable {
    height: 260px;
    overflow-y: auto;
    margin-bottom: 10px;
    padding-right: 5px;
    -ms-overflow-style: none;
    scrollbar-width: none;
}

.inputs-scrollable::-webkit-scrollbar {
    display: none;
}

.termsbuttonandlinkdiv {
    position: sticky;
    bottom: 0;
    background: var(--form-background);
    z-index: 10;
    padding: 10px 0;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.terms-field, .button-field, .link-field {
    margin-bottom: 0;
}

.createaccountinputs .form-group {
    margin-bottom: 0.9rem;
}

/* Responsive design for all screen sizes and orientations */
@media screen and (max-width: 768px) {
    html, body {
        margin: 0;
        padding: 0;
        height: 100%;
        width: 100%;
        background: var(--background);
        color: var(--text-color);
        display: block;
    }
    .main-container {
        flex-direction: column;
        align-items: center;
        padding: 0.5rem;
        justify-content: center;
    }

    .form-container, .form1-container {
        max-width: min(90vw, 300px);
        margin: 0.5rem auto;
        padding: 1rem;
    }

    .logo-section {
        margin-top: 1rem;
        min-width: 100%;
    }

    .tagline {
        font-size: clamp(0.6rem, 2vw, 0.8rem);
    }

    h2 {
        font-size: clamp(1.1rem, 4vw, 1.3rem);
    }
}

@media screen and (max-width: 480px) {
    .form-container, .form1-container {
        max-width: min(95vw, 280px);
        padding: 0.8rem;
    }

    .alert {
        max-width: 95%;
        font-size: clamp(0.6rem, 2.5vw, 0.7rem);
        padding: 0.5rem 1rem;
    }

    h2 {
        font-size: clamp(1rem, 4vw, 1.2rem);
    }

    .tagline {
        font-size: clamp(0.5rem, 2vw, 0.7rem);
    }
}

@media screen and (max-height: 600px) and (orientation: portrait) {
    html, body {
        height: auto;
        overflow-y: auto;
    }
}

@media screen and (max-height: 500px) and (orientation: landscape) {
    html, body {
        height: auto;
        overflow-y: auto;
    }

    .main-container {
        flex-direction: row;
        align-items: flex-start;
        padding: 0.5rem;
        justify-content: flex-end;
    }

    .form-container, .form1-container {
        max-width: min(45vw, 280px);
        margin: 0.5rem;
        margin-left: auto;
        padding: 0.8rem;
    }

    .logo-section {
        min-width: 150px;
    }

    .tagline {
        font-size: clamp(0.5rem, 1.5vw, 0.7rem);
    }

    h2 {
        font-size: clamp(0.9rem, 3.5vw, 1.1rem);
    }
}

@media screen and (max-width: 354px) {
    .alert {
        max-width: 95%;
        font-size: clamp(0.6rem, 2.5vw, 0.7rem);
        padding: 0.4rem 0.8rem;
    }

    h2 {
        font-size: clamp(0.9rem, 3.5vw, 1rem);
    }

    .tagline {
        font-size: clamp(0.5rem, 2vw, 0.7rem);
    }
}

@media screen and (max-width: 150px) {
    .alert {
        max-width: 95%;
        font-size: clamp(0.5rem, 2vw, 0.6rem);
        padding: 0.3rem 0.6rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const setTheme = () => {
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        document.documentElement.setAttribute('data-theme', prefersDark ? 'dark' : 'light');
        const h2Elements = document.querySelectorAll('h2');
        h2Elements.forEach((el) => {
            el.style.animation = prefersDark ? 'none' : 'pulseGlowWhite 2s infinite';
        });

        const body = document.body;
        const existingGalaxyLayer = document.querySelector('.galaxy-layer');
        const existingNebulaLayer = document.querySelector('.nebula-layer');

        if (prefersDark) {
            if (body) {
                if (!existingGalaxyLayer) {
                    const galaxyLayer = document.createElement('div');
                    galaxyLayer.className = 'galaxy-layer';
                    body.appendChild(galaxyLayer);
                    console.log('Created galaxy-layer');
                }
                if (!existingNebulaLayer) {
                    const nebulaLayer = document.createElement('div');
                    nebulaLayer.className = 'nebula-layer';
                    body.appendChild(nebulaLayer);
                    console.log('Created nebula-layer');
                }
            } else {
                console.error('Cannot add galaxy/nebula layers: document.body is null');
            }
        } else {
            if (existingGalaxyLayer) {
                existingGalaxyLayer.remove();
                console.log('Removed galaxy-layer');
            }
            if (existingNebulaLayer) {
                existingNebulaLayer.remove();
                console.log('Removed nebula-layer');
            }
        }
    };

    // Set initial theme and layers
    setTheme();

    // Listen for system theme changes
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', setTheme);
});
</script>