<?php
// indexstyle.php
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@300;400;700&display=swap');

/* Define CSS custom properties for light and dark themes */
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
    --portfolio-text-color: #b0c4de;
    --portfolio-tracker-color: #78909c;
    --total-returns-background: #263238;
    --claim-program-background: #1e1e1e;
    --claim-program-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
    --claim-program-hover-shadow: 0 0 8px rgba(64, 196, 255, 0.3);
    --warning-background: #1e1e1e;
    --warning-border-color: #37474f;
    --warning-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
    --warning-hover-shadow: 0 0 8px rgba(64, 196, 255, 0.3);
    --warning-text-secondary: #78909c;
    --warning-button-background: #37474f;
    --warning-button-hover-background: #40c4ff;
    --programme-background: #1e1e1e;
    --programme-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
    --programme-hover-shadow: 0 0 8px rgba(64, 196, 255, 0.3);
    --programme-stat-background: #263238;
    --chevron-color: #b0c4de;
    --chevron-hover-color: #40c4ff;
    --header-background: none;
    --exchange-background: #212121ff;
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
    --portfolio-text-color: rgb(64, 64, 64);
    --portfolio-tracker-color: rgb(105, 105, 105);
    --total-returns-background: rgb(140, 140, 140);
    --claim-program-background: #ffffff;
    --claim-program-shadow: 0 0 8px rgba(174, 174, 174, 0.4);
    --claim-program-hover-shadow: 0 0 12px rgba(174, 174, 174, 0.6);
    --warning-background: #ffffff;
    --warning-border-color: #cfcfcf;
    --warning-shadow: 0 0 8px rgba(174, 174, 174, 0.4);
    --warning-hover-shadow: 0 0 12px rgba(174, 174, 174, 0.6);
    --warning-text-secondary: #666666;
    --warning-button-background: #1da1f2;
    --warning-button-hover-background: #0c85d0;
    --programme-background: #ffffff;
    --programme-shadow: 0 0 8px rgba(174, 174, 174, 0.4);
    --programme-hover-shadow: 0 0 12px rgba(174, 174, 174, 0.6);
    --programme-stat-background: rgba(0, 81, 255, 0.08);
    --chevron-color: rgb(74, 74, 74);
    --chevron-hover-color: #4682b4;
    --header-background: #ffffff;
    --exchange-background: #eaeaeaff;
}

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
    overflow: hidden; /* Disable body scroll */
    background: var(--background);
    color: var(--text-color);
}

body::-webkit-scrollbar {
    display: none;
}

html {
    -webkit-text-size-adjust: none;
    overflow: hidden; /* Disable html scroll */
}

input[type=number]::-webkit-inner-spin-button,
input[type=number]::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

input, select, textarea {
    font-size: 16px;
    -webkit-text-size-adjust: none;
    -moz-text-size-adjust: none;
    -ms-text-size-adjust: none;
    text-size-adjust: none;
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

textarea::-webkit-scrollbar-thumb {
    background: transparent;
}

textarea:focus {
    border: none;
}

/* Change body background when exchange window is active */
body:has(.exchange-container.active) {
    background: var(--exchange-background);
}

.main-container {
    display: flex;
    width: 100%;
    height: 100vh;
    overflow: hidden; /* Prevent main-container scrolling */
    background: var(--background);
    color: var(--text-color);
}

.container {
    width: 100%;
    height: calc(100vh - 60px); /* Adjust for header height */
    overflow-y: auto; /* Enable vertical scrolling */
    overflow-x: hidden; /* Prevent horizontal scrolling */
    -ms-overflow-style: none;
    scrollbar-width: none;
    padding: 0;
    margin-top: 60px; /* Offset for fixed header */
    padding-bottom: 200px; /* Space for portraitnav on mobile */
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
    width: 77%; /* Original width preserved */
    z-index: 1000;
}

.profileicon-div button,
.notificationicon-div button {
    font-size: 13px;
    color: var(--icon-color);
    background: none;
    border: none;
    cursor: pointer;
    transition: color 0.3s, transform 0.3s;
}

.profileicon-div button:hover,
.notificationicon-div button:hover {
    color: var(--icon-hover-color);
    transform: scale(1.1);
}

.exchangeicon-div {
    font-size: 18px;
    font-weight: 700;
    color: var(--icon-color);
    display: flex;
    align-items: center;
}

.exchangeicon-div button {
    background: none;
    border: none;
    display: flex;
    align-items: center;
    font-size: 18px;
    font-weight: 700;
    color: var(--icon-color);
    transition: color 0.3s, transform 0.3s;
}

.exchangeicon-div button:hover {
    color: var(--icon-hover-color);
    transform: scale(1.05);
}

.exchange-text {
    font-size: 18px;
    font-weight: 700;
    color: var(--icon-color);
}

.exchange-chevron {
    color: var(--chevron-color);
    margin-left: 5px;
    font-size: 16px;
}

.portfolio-div {
    width: 100%;
    margin-bottom: 30px;
    font-size: 17px;
    color: var(--portfolio-text-color);
    font-weight: bold;
}

.portfoliotracker-div {
    display: flex;
    justify-content: center;
    color: var(--portfolio-tracker-color);
    font-family: 'Roboto Mono', monospace;
}

.totalreturn-div {
    display: flex;
    justify-content: center;
    margin: 10px 0;
}

.totalreturnsbalance {
    font-size: 30px;
    font-weight: bold;
    color: var(--portfolio-text-color);
}

.totalreturns-text {
    font-size: 10px;
    color: var(--text-color);
    background: var(--total-returns-background);
    display: flex;
    justify-content: center;
    border-radius: 5px;
    padding: 5px;
    font-family: 'Roboto Mono', monospace;
}

.claim-programme-div {
    box-shadow: var(--claim-program-shadow);
    width: 100%;
    display: flex;
    border-radius: 10px;
    cursor: pointer;
    padding: 10px 0;
    padding-left: 15px;
    background: var(--claim-program-background);
    transition: box-shadow 0.3s, transform 0.3s;
}

.claim-programme-div:hover {
    box-shadow: var(--claim-program-hover-shadow);
    transform: scale(1.02);
}

.claim-program-icon-text {
    width: 96%;
    display: flex;
}

.claim-programicon-div {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 50px;
    color: var(--icon-color);
}

.claim-programarrow-div {
    display: flex;
    align-items: center;
    justify-content: flex-end;
}

.claim-programarrow-div button {
    background: none;
    border: none;
    font-size: 20px;
    color: var(--chevron-color);
    transition: color 0.3s, transform 0.3s;
}

.claim-programarrow-div button:hover {
    color: var(--icon-hover-color);
    transform: scale(1.1);
}

.claim-programtext-div {
    font-size: 13px;
    padding: 5px;
    font-weight: bold;
    color: var(--icon-color);
}

.claim-programtext-join {
    font-size: 12px;
    padding: 5px 0;
}

.claim-programtext-claim {
    font-size: 14px;
}

.yourprogrammes {
    font-weight: bold;
    font-family: 'Roboto Mono', monospace;
    color: var(--text-color);
}

/* Warning */
.warning-notification-container {
    position: relative;
}

.warning-notification {
    display: flex;
    align-items: center;
    background: var(--warning-background);
    border-radius: 10px;
    border: 1px solid var(--warning-border-color);
    padding: 15px;
    width: 100%;
    margin-top: 20px;
    box-shadow: var(--warning-shadow);
    transition: box-shadow 0.3s, transform 0.3s;
}

.warning-notification:hover {
    box-shadow: var(--warning-hover-shadow);
    transform: scale(1.02);
}

.warning-icon {
    display: flex;
    align-items: center;
    justify-content: center;
}

.warning-warning {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 14px;
    color: #fff;
}

.warning-warning.disabled {
    background: #ef5350;
}

.warning-warning.suspended,
.warning-warning.paused {
    background: #ffca28;
}

.warning-warning.other {
    background: #4caf50;
}

.warning-content {
    flex-grow: 1;
    margin-left: 10px;
}

.warning-content h2 {
    margin: 0;
    font-size: 16px;
    color: var(--text-color);
    font-family: 'Roboto Mono', monospace;
}

.warning-content p {
    margin: 5px 0 0;
    font-size: 12px;
    color: var(--warning-text-secondary);
}

.warning-view-btn {
    background: var(--warning-button-background);
    color: var(--button-text-color);
    border: none;
    border-radius: 20px;
    padding: 8px 15px;
    font-size: 14px;
    cursor: pointer;
    transition: background 0.3s, transform 0.3s;
    font-family: 'Roboto Mono', monospace;
}

.warning-view-btn:hover {
    background: var(--warning-button-hover-background);
    transform: scale(1.05);
}

.warning-navigation {
    display: flex;
    justify-content: center;
    margin-top: 10px;
    gap: 20px;
}

.warning-nav-btn {
    background: none;
    border: none;
    font-size: 18px;
    color: var(--button-background);
    cursor: pointer;
    transition: color 0.3s, transform 0.3s;
}

.warning-nav-btn:hover {
    color: var(--button-hover-background);
    transform: scale(1.1);
}

.warning-nav-btn:disabled {
    color: var(--warning-text-secondary);
    cursor: not-allowed;
}

/* Programme Container */
.programme-container {
    padding: 20px;
}

.programme-div {
    width: 100%;
    border: 1px solid var(--border-color);
    border-radius: 10px;
    padding: 10px 0;
    padding-left: 10px;
    margin: 15px 0;
    background: var(--programme-background);
    box-shadow: var(--programme-shadow);
    transition: box-shadow 0.3s, transform 0.3s;
}

.programme-div:hover {
    box-shadow: var(--programme-hover-shadow);
    transform: scale(1.02);
}

.program-name-icon {
    display: flex;
    font-size: 20px;
    align-items: center;
}

.program-name {
    width: 90%;
    font-weight: bold;
    color: var(--text-color);
    font-family: 'Roboto Mono', monospace;
}

.program-name-icon button {
    background: none;
    border: none;
    color: var(--chevron-color);
    transition: color 0.3s, transform 0.3s;
}

.program-name-icon button:hover {
    color: var(--icon-hover-color);
    transform: scale(1.1);
}

.programme-stat {
    display: flex;
    width: 100%;
    margin-top: 10px;
    justify-content: center;
    gap: 10%;
}

.programme-total-pnl,
.roi {
    padding: 8px 5px;
    background: var(--programme-stat-background);
    border-radius: 5px;
    font-size: 13px;
    width: 40%;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: 'Roboto Mono', monospace;
    color: var(--text-color);
}

.setup-btn {
    background: var(--button-background);
    color: var(--button-text-color);
    border: none;
    border-radius: 5px;
    padding: 8px 15px;
    font-size: 13px;
    cursor: pointer;
    transition: background 0.3, transform 0.3s;
    width: 100%;
    text-align: center;
    font-family: 'Roboto Mono', monospace;
}

.setup-btn:hover {
    background: var(--button-hover-background);
    transform: scale(1.05);
}

.pnl {
    font-weight: bold;
}

.portfolio-claim-div {
    margin: 20px;
}

button.nav-item {
    background: none;
    border: none;
    cursor: pointer;
    padding: 0;
    font-family: 'Poppins', sans-serif;
    color: var(--text-color);
    text-decoration: none;
}

.fa-chevron-right {
    cursor: pointer;
    color: var(--chevron-color);
    transition: color 0.3s, transform 0.3s;
}

.fa-chevron-right:hover {
    color: var(--chevron-hover-color);
    transform: scale(1.1);
}

@media screen and (max-width: 600px) {
    .main-container {
        display: block;
        height: 100vh;
        overflow: hidden; /* Prevent main-container scrolling */
    }

    .container {
        width: 100%;
        margin-left: 0;
        height: calc(100vh - 60px); /* Adjust for header height */
        overflow-y: auto; /* Enable vertical scrolling */
        overflow-x: hidden; /* Prevent horizontal scrolling */
        -ms-overflow-style: none;
        scrollbar-width: none;
    }

    .container::-webkit-scrollbar {
        display: none;
    }

    .header {
        padding: 10px 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: var(--header-background);
        position: fixed;
        top: 0;
        width: 100%;
        z-index: 1000;
    }

    .claim-program-icon-text {
        width: 90%;
        display: flex;
    }
}
</style>

<script>
// Apply theme synchronously before page render
(function() {
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    document.documentElement.setAttribute('data-theme', prefersDark ? 'dark' : 'light');
})();

// Monitor for theme changes after page load
document.addEventListener('DOMContentLoaded', () => {
    const setTheme = () => {
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        document.documentElement.setAttribute('data-theme', prefersDark ? 'dark' : 'light');
    };

    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', setTheme);
});
</script>