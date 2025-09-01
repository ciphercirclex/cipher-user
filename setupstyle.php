<?php
// setupstyle.php
?>

<style>
/* Import fonts */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@300;400;700&display=swap');

/* Theme variables */
:root {
    --background: #121212;
    --text-color: #b0c4de;
    --container-background: #1e1e1e;
    --border-color: #37474f;
    --button-background: #37474f;
    --button-text-color: #b0c4de;
    --button-hover-background: #40c4ff;
    --button-box-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
    --button-hover-box-shadow: 0 0 8px rgba(64, 196, 255, 0.3);
    --icon-color: #b0c4de;
    --icon-hover-color: #40c4ff;
    --programme-background: #1e1e1e;
    --programme-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
    --programme-hover-shadow: 0 0 8px rgba(64, 196, 255, 0.3);
    --header-background: none;
    --checkbox-background: #37474f;
    --checkbox-checked-background: #40c4ff;
    --disabled-checkbox-background: #2a2a2a;
    --disabled-text-color: #6c757d;
}

:root[data-theme="light"] {
    --background: #ffffff;
    --text-color: #1c1e21;
    --container-background: #ffffff;
    --border-color: #cfcfcf;
    --button-background: #1da1f2;
    --button-text-color: #ffffff;
    --button-hover-background: #0c85d0;
    --button-box-shadow: 0 0 8px rgba(174, 174, 174, 0.4);
    --button-hover-box-shadow: 0 0 12px rgba(174, 174, 174, 0.6);
    --icon-color: #1c1e21;
    --icon-hover-color: #4682b4;
    --programme-background: #ffffff;
    --programme-shadow: 0 0 8px rgba(174, 174, 174, 0.4);
    --programme-hover-shadow: 0 0 12px rgba(174, 174, 174, 0.6);
    --header-background: #ffffff;
    --checkbox-background: #cfcfcf;
    --checkbox-checked-background: #0c85d0;
    --disabled-checkbox-background: #e9ecef;
    --disabled-text-color: #6c757d;
}

/* Base styles */
* {
    font-family: 'Poppins', sans-serif;
    padding: 0;
    margin: 0;
    box-sizing: border-box;
}

body {
    display: flex;
    height: 100vh;
    margin: 0;
    -webkit-text-size-adjust: none;
    text-size-adjust: none;
    user-select: none;
    touch-action: manipulation;
    overscroll-behavior: none;
    overflow: hidden;
    background: var(--background);
    color: var(--text-color);
}

body::-webkit-scrollbar {
    display: none;
}

html {
    -webkit-text-size-adjust: none;
    overflow: hidden;
}

.main-container {
    display: flex;
    width: 100%;
    height: 100vh;
    overflow: hidden;
    background: var(--background);
    color: var(--text-color);
}

.container {
    width: 100%;
    height: calc(100vh - 60px);
    overflow-y: auto;
    overflow-x: hidden;
    -ms-overflow-style: none;
    scrollbar-width: none;
    padding: 0 20px;
    margin-top: 60px;
    padding-bottom: 100px;
}

.container::-webkit-scrollbar {
    display: none;
}

.header {
    padding: 10px 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: fixed;
    top: 0;
    width: 80%;
    z-index: 1000;
    background: var(--header-background);
}

.header h1 {
    font-size: 20px;
    font-weight: 600;
    color: var(--text-color);
    font-family: 'Roboto Mono', monospace;
    text-align: center;
    flex-grow: 1;
}

.header-placeholder {
    width: 40px;
}

.exit-btn {
    background: none;
    border: none;
    font-size: 16px;
    color: var(--icon-color);
    cursor: pointer;
    transition: color 0.3s, transform 0.3s;
}

.exit-btn:hover {
    color: var(--icon-hover-color);
    transform: scale(1.1);
}

.alert-danger {
    background: #f8d7da;
    color: #721c24;
    padding: 10px;
    border-radius: 5px;
    margin: 20px 0;
    text-align: center;
    font-family: 'Roboto Mono', monospace;
}

.setup-container {
    display: flex;
    flex-direction: column;
    gap: 20px;
    margin-bottom: 60px;
}

.option-group {
    border: 1px solid var(--border-color);
    border-radius: 10px;
    padding: 20px;
    background: var(--programme-background);
    box-shadow: var(--programme-shadow);
    transition: box-shadow 0.3s, transform 0.3s;
}

.option-group:hover {
    box-shadow: var(--programme-hover-shadow);
    transform: scale(1.02);
}

.option-group h2 {
    font-size: 18px;
    font-weight: 600;
    color: var(--text-color);
    margin-bottom: 12px;
    font-family: 'Roboto Mono', monospace;
}

.option-group select {
    width: 100%;
    padding: 10px;
    font-size: 14px;
    border: 1px solid var(--border-color);
    border-radius: 8px;
    background: var(--container-background);
    color: var(--text-color);
    cursor: pointer;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
    font-family: 'Roboto Mono', monospace;
}

.option-group select:focus {
    outline: none;
    border-color: var(--button-hover-background);
    box-shadow: var(--button-hover-box-shadow);
}

.option-content {
    margin-top: 15px;
}

.option-content h3 {
    font-size: 16px;
    font-weight: 600;
    color: var(--text-color);
    margin-bottom: 10px;
    font-family: 'Roboto Mono', monospace;
}

.option-content p {
    font-size: 14px;
    color: var(--text-color);
    line-height: 1.6;
    padding-left: 20px;
    font-family: 'Poppins', sans-serif;
}

.markets-container {
    border: 1px solid var(--border-color);
    border-radius: 10px;
    padding: 20px;
    background: var(--programme-background);
    box-shadow: var(--programme-shadow);
    transition: box-shadow 0.3s, transform 0.3s;
}

.markets-container:hover {
    box-shadow: var(--programme-hover-shadow);
    transform: scale(1.02);
}

.markets-container h2 {
    font-size: 18px;
    font-weight: 600;
    color: var(--text-color);
    margin-bottom: 12px;
    font-family: 'Roboto Mono', monospace;
}

.markets-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
    max-height: 200px;
    overflow-y: auto;
    -ms-overflow-style: none; /* Hide scrollbar for IE/Edge */
    scrollbar-width: none; /* Hide scrollbar for Firefox */
}

.markets-list::-webkit-scrollbar {
    display: none; /* Hide scrollbar for Chrome, Safari, etc. */
}

.market-option {
    display: flex;
    align-items: center;
    gap: 10px;
}

.market-option input[type="checkbox"] {
    appearance: none;
    width: 18px;
    height: 18px;
    border: 1px solid var(--border-color);
    border-radius: 4px;
    background: var(--checkbox-background);
    cursor: pointer;
    transition: background 0.3s ease, border-color 0.3s ease;
}

.market-option input[type="checkbox"]:checked {
    background: var(--checkbox-checked-background);
    border-color: var(--button-hover-background);
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23ffffff' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='20 6 9 17 4 12'%3E%3C/polyline%3E%3C/svg%3E");
    background-size: 14px;
    background-position: center;
    background-repeat: no-repeat;
}

.market-option input[type="checkbox"]:disabled {
    background: var(--disabled-checkbox-background);
    cursor: not-allowed;
}

.market-option label {
    font-size: 14px;
    color: var(--text-color);
    cursor: pointer;
    font-family: 'Poppins', sans-serif;
}

.market-option input[type="checkbox"]:disabled + label {
    color: var(--disabled-text-color);
    cursor: not-allowed;
}

.timeframe-container, .returns-method-container, .leverage-container {
    border: 1px solid var(--border-color);
    border-radius: 10px;
    padding: 20px;
    background: var(--programme-background);
    box-shadow: var(--programme-shadow);
    transition: box-shadow 0.3s, transform 0.3s;
}

.timeframe-container:hover, .returns-method-container:hover, .leverage-container:hover {
    box-shadow: var(--programme-hover-shadow);
    transform: scale(1.02);
}

.timeframe-container h2, .returns-method-container h2, .leverage-container h2 {
    font-size: 18px;
    font-weight: 600;
    color: var(--text-color);
    margin-bottom: 12px;
    font-family: 'Roboto Mono', monospace;
}

.timeframe-container select, .returns-method-container select, .leverage-container select {
    width: 100%;
    padding: 10px;
    font-size: 14px;
    border: 1px solid var(--border-color);
    border-radius: 8px;
    background: var(--container-background);
    color: var(--text-color);
    cursor: pointer;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
    font-family: 'Roboto Mono', monospace;
}

.timeframe-container select:focus, .returns-method-container select:focus, .leverage-container select:focus {
    outline: none;
    border-color: var(--button-hover-background);
    box-shadow: var(--button-hover-box-shadow);
}

.finish-btn {
    position: fixed;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    display: none;
    background: var(--button-background);
    color: var(--button-text-color);
    border: none;
    border-radius: 20px;
    padding: 12px 0;
    font-size: 16px;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.3s, transform 0.3s, box-shadow 0.3s;
    box-shadow: var(--button-box-shadow);
    z-index: 1000;
    width: calc(100% - 40px);
    max-width: 560px;
    font-family: 'Roboto Mono', monospace;
}

.finish-btn:hover {
    background: var(--button-hover-background);
    box-shadow: var(--button-hover-box-shadow);
}

.popup {
    display: none;
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) scale(0.7);
    background: var(--container-background);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 20px;
    box-shadow: var(--programme-shadow);
    z-index: 2000;
    max-width: 90%;
    width: 400px;
    text-align: center;
    opacity: 0;
    transition: transform 0.3s ease, opacity 0.3s ease;
}

.popup.active {
    transform: translate(-50%, -50%) scale(1);
    opacity: 1;
}

.popup h3 {
    font-size: 16px;
    font-weight: 600;
    color: var(--text-color);
    margin-bottom: 12px;
    font-family: 'Roboto Mono', monospace;
}

.popup p {
    font-size: 14px;
    color: var(--text-color);
    line-height: 1.6;
    margin-bottom: 20px;
    font-family: 'Poppins', sans-serif;
}

.popup-buttons {
    display: flex;
    justify-content: center;
    gap: 20px;
}

.popup-btn {
    padding: 10px 20px;
    font-size: 14px;
    font-weight: 500;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.3s ease, transform 0.3s ease;
    font-family: 'Roboto Mono', monospace;
}

.popup-btn.decide {
    background: var(--border-color);
    color: var(--text-color);
}

.popup-btn.decide:hover {
    background: var(--button-hover-background);
    transform: scale(1.05);
}

.popup-btn.confirm {
    background: var(--button-background);
    color: var(--button-text-color);
}

.popup-btn.confirm:hover {
    background: var(--button-hover-background);
    transform: scale(1.05);
}

.popup-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    z-index: 1500;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.popup-overlay.active {
    display: block;
    opacity: 1;
}

@media screen and (max-width: 600px) {
    .main-container {
        display: block;
        height: 100vh;
        overflow: hidden;
    }

    .container {
        width: 100%;
        margin-left: 0;
        height: calc(100vh - 60px);
        overflow-y: auto;
        overflow-x: hidden;
        -ms-overflow-style: none;
        scrollbar-width: none;
        padding: 0 15px;
        padding-bottom: 90px;
    }

    .container::-webkit-scrollbar {
        display: none;
    }

    .header {
        padding: 10px 15px;
        background: var(--header-background);
        width: 100%;
    }

    .header h1 {
        font-size: 18px;
    }

    .exit-btn {
        font-size: 14px;
        padding: 5px 8px;
    }

    .option-group {
        padding: 15px;
        border-radius: 8px;
    }

    .option-group h2 {
        font-size: 16px;
    }

    .option-group select {
        font-size: 12px;
        padding: 8px;
    }

    .option-content h3 {
        font-size: 14px;
    }

    .option-content p {
        font-size: 12px;
        padding-left: 15px;
    }

    .markets-container {
        padding: 15px;
        border-radius: 8px;
    }

    .markets-container h2 {
        font-size: 16px;
    }

    .markets-list {
        max-height: 200px;
        -ms-overflow-style: none; /* Hide scrollbar for IE/Edge */
        scrollbar-width: none; /* Hide scrollbar for Firefox */
    }

    .markets-list::-webkit-scrollbar {
        display: none; /* Hide scrollbar for Chrome, Safari, etc. */
    }

    .market-option input[type="checkbox"] {
        width: 16px;
        height: 16px;
    }

    .market-option label {
        font-size: 12px;
    }

    .market-option input[type="checkbox"]:disabled + label {
        color: var(--disabled-text-color);
    }

    .timeframe-container, .returns-method-container, .leverage-container {
        padding: 15px;
        border-radius: 8px;
    }

    .timeframe-container h2, .returns-method-container h2, .leverage-container h2 {
        font-size: 16px;
    }

    .timeframe-container select, .returns-method-container select, .leverage-container select {
        font-size: 12px;
        padding: 8px;
    }

    .finish-btn {
        font-size: 14px;
        padding: 10px 0;
        bottom: 15px;
        width: calc(100% - 30px);
        max-width: 540px;
    }

    .popup {
        width: 90%;
        max-width: 300px;
        padding: 15px;
    }

    .popup h3 {
        font-size: 14px;
        margin-bottom: 10px;
    }

    .popup p {
        font-size: 12px;
        margin-bottom: 15px;
    }

    .popup-btn {
        padding: 8px 15px;
        font-size: 12px;
    }
}

@media screen and (orientation: landscape) {
    .timeframe-container, .returns-method-container, .leverage-container, .markets-container {
        display: block;
    }
}
</style>

<script>
(function() {
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    document.documentElement.setAttribute('data-theme', prefersDark ? 'dark' : 'light');
})();

document.addEventListener('DOMContentLoaded', () => {
    const setTheme = () => {
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        document.documentElement.setAttribute('data-theme', prefersDark ? 'dark' : 'light');
    };
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', setTheme);
});
</script>