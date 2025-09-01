<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@300;400;700&display=swap');

/* Define CSS custom properties for light and dark themes */
:root {
    --body-background: #121212;
    --body-color: #b0c4de;
    --main-container-background: #1e1e1e;
    --main-container-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
    --broker-container-background: #1e1e1e;
    --broker-header-background: #1e1e1e;
    --broker-header-color: #b0c4de;
    --exit-btn-color: #b0c4de;
    --exit-btn-hover-color: #40c4ff;
    --broker-item-background: #263238;
    --broker-item-hover-background: #37474f;
    --broker-icon-background: #37474f;
    --broker-icon-color: #b0c4de;
    --broker-icon-exness-background: #ef5350;
    --broker-icon-assexmarkets-background: #388e3c;
    --broker-name-color: #b0c4de;
    --broker-name-exness-color: #ef5350;
    --broker-name-deriv-color: #d32f2f;
    --broker-name-fundednext-color: #00acc1;
    --broker-type-color: #78909c;
    --broker-itemdot-color: #40c4ff;
    --notesteps-title-color: #b0c4de;
    --notesteps-programmetitle-color: #40c4ff;
    --notesteps-text-color: #78909c;
    --ihavebroker-btn-background: #37474f;
    --ihavebroker-btn-color: #b0c4de;
    --ihavebroker-btn-hover-background: #40c4ff;
    --broker-signin-input-background: #1e1e1e;
    --broker-signin-input-border: #37474f;
    --broker-signin-input-color: #b0c4de;
    --broker-signin-input-focus-border: #40c4ff;
    --broker-signin-input-disabled-background: #455a64;
    --server-suggestions-background: #1e1e1e;
    --server-suggestions-border: #37474f;
    --server-suggestions-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
    --suggestion-item-color: #b0c4de;
    --suggestion-item-hover-background: #37474f;
    --popup-overlay-background: rgba(0, 0, 0, 0.7);
    --popup-content-background: #1e1e1e;
    --popup-title-color: #b0c4de;
    --popup-message-color: #78909c;
    --popup-credentials-background: #263238;
    --popup-credentials-color: #b0c4de;
    --check-btn-background: #455a64;
    --check-btn-color: #b0c4de;
    --check-btn-hover-background: #78909c;
    --submit-btn-background: #37474f;
    --submit-btn-color: #b0c4de;
    --submit-btn-hover-background: #40c4ff;
    --submit-btn-disabled-background: #455a64;
    --alert-background: #ef5350;
    --alert-color: #ffffff;
    --alert-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
    --focus-outline-color: #40c4ff;
}

:root[data-theme="light"] {
    --body-background: #ffffff;
    --body-color: #333333;
    --main-container-background: #ffffff;
    --main-container-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    --broker-container-background: #ffffff;
    --broker-header-background: #007bff;
    --broker-header-color: #ffffff;
    --exit-btn-color: #ffffff;
    --exit-btn-hover-color: #e0e0e0;
    --broker-item-background: #e6f0ff;
    --broker-item-hover-background: #99c2ff;
    --broker-icon-background: #007bff;
    --broker-icon-color: #ffffff;
    --broker-icon-exness-background: #ff6f61;
    --broker-icon-assexmarkets-background: #28a745;
    --broker-name-color: #333333;
    --broker-name-exness-color: #ff6f61;
    --broker-name-deriv-color: #ff4444;
    --broker-name-fundednext-color: #00c4b4;
    --broker-type-color: #666666;
    --broker-itemdot-color: #007bff;
    --notesteps-title-color: #333333;
    --notesteps-programmetitle-color: #007bff;
    --notesteps-text-color: #444444;
    --ihavebroker-btn-background: #007bff;
    --ihavebroker-btn-color: #ffffff;
    --ihavebroker-btn-hover-background: #0056b3;
    --broker-signin-input-background: #ffffff;
    --broker-signin-input-border: #cccccc;
    --broker-signin-input-color: #333333;
    --broker-signin-input-focus-border: #007bff;
    --broker-signin-input-disabled-background: #f0f0f0;
    --server-suggestions-background: #ffffff;
    --server-suggestions-border: #cccccc;
    --server-suggestions-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    --suggestion-item-color: #333333;
    --suggestion-item-hover-background: #e6f0ff;
    --popup-overlay-background: rgba(0, 0, 0, 0.5);
    --popup-content-background: #ffffff;
    --popup-title-color: #333333;
    --popup-message-color: #444444;
    --popup-credentials-background: #f9f9f9;
    --popup-credentials-color: #333333;
    --check-btn-background: #6c757d;
    --check-btn-color: #ffffff;
    --check-btn-hover-background: #5a6268;
    --submit-btn-background: #007bff;
    --submit-btn-color: #ffffff;
    --submit-btn-hover-background: #0056b3;
    --submit-btn-disabled-background: #cccccc;
    --alert-background: #f8d7da;
    --alert-color: #721c24;
    --alert-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    --focus-outline-color: #007bff;
}

/* General Reset and Base Styles */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    color: var(--body-color);
    line-height: 1.6;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    padding: 10px;
    background: var(--body-background);
    overflow: hidden;
}

body::-webkit-scrollbar {
    display: none;
}

body {
    -webkit-touch-callout: none;
}

html {
    -webkit-text-size-adjust: none;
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
    width: 0px;
    background: transparent;
}

textarea::-webkit-scrollbar-thumb {
    background: transparent;
}

textarea:focus {
    border: none;
}

/* Main Container */
.main-container {
    max-width: 600px;
    width: 100%;
    margin: 0 auto;
    background: var(--main-container-background);
    border-radius: 12px;
    box-shadow: var(--main-container-shadow);
    overflow: hidden;
}

/* Broker Container */
.broker-container {
    padding: 20px;
    background: var(--broker-container-background);
    max-height: calc(100vh - 20px);
    overflow-y: auto;
    padding-top: 60px;
    padding-bottom: 90px;
}

.broker-container::-webkit-scrollbar {
    display: none;
}

.broker-container {
    -ms-overflow-style: none;
    scrollbar-width: none;
}

/* Broker Header */
.broker-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 15px 20px;
    background: var(--broker-header-background);
    color: var(--broker-header-color);
    border-radius: 8px 8px 0 0;
}

.broker-header h2 {
    font-size: 1.5rem;
    font-weight: 600;
    font-family: 'Roboto Mono', monospace;
}

.exit-btn, .back-button {
    cursor: pointer;
    font-size: 1.2rem;
    transition: color 0.3s ease;
    color: var(--exit-btn-color);
}

.exit-btn:hover, .back-button:hover {
    color: var(--exit-btn-hover-color);
}

/* Broker Item */
.broker-item {
    display: flex;
    align-items: center;
    padding: 20px 15px;
    margin: 10px 0;
    background: var(--broker-item-background);
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.3s ease, transform 0.2s ease;
}

.broker-item:hover {
    background: var(--broker-item-hover-background);
    transform: translateY(-2px);
}

.broker-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: var(--broker-icon-background);
    color: var(--broker-icon-color);
    font-size: 1.2rem;
   foot-weight: bold;
    margin-right: 15px;
}

.broker-icon.exness {
    background: var(--broker-icon-exness-background);
}

.broker-icon .assexmarkets-a,
.broker-icon .assexmarkets-m {
    font-size: 1rem;
    background: var(--broker-icon-assexmarkets-background);
    color: var(--broker-icon-color);
    padding: 2px 5px;
    border-radius: 4px;
}

.broker-itemname {
    flex-grow: 1;
}

.broker-name {
    font-size: 1.1rem;
    font-weight: 600;
    font-family: 'Roboto Mono', monospace;
    color: var(--broker-name-color);
}

.exness .broker-name {
    color: var(--broker-name-exness-color);
}

.broker-item .broker-name.deriv {
    color: var(--broker-name-deriv-color);
}

.broker-item .broker-name.fundednext {
    color: var(--broker-name-fundednext-color);
}

.broker-type {
    font-size: 0.9rem;
    color: var(--broker-type-color);
}

.broker-itemdot {
    font-size: 1rem;
    color: var(--broker-itemdot-color);
}

/* Broker Notes and Steps */
.broker-notesteps-title {
    font-size: 1.2rem;
    font-weight: 600;
    margin: 20px 0 10px;
    color: var(--notesteps-title-color);
    font-family: 'Roboto Mono', monospace;
}

.broker-notesteps-title #programmetitle {
    color: var(--notesteps-programmetitle-color);
}
.broker-notesteps{
    margin-bottom: 65px;
}

.broker-notesteps p {
    font-size: 0.95rem;
    color: var(--notesteps-text-color);
    margin: 8px 0;
    line-height: 1.5;
}

/* I Have Broker Button */
.ihavebrokerbutton {
    position: fixed;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    text-align: center;
    width: 100%;
    max-width: 600px;
    z-index: 1000;
}

.ihavebrokerbutton button {
    background: var(--ihavebroker-btn-background);
    color: var(--ihavebroker-btn-color);
    border: none;
    padding: 12px 24px;
    border-radius: 8px;
    font-size: 1rem;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.3s ease, transform 0.2s ease;
    max-width: 300px; /* Limit button width */
}

.ihavebrokerbutton button:hover {
    background: var(--ihavebroker-btn-hover-background);
    transform: translateY(-2px);
}

.ihavebrokerbutton button:active {
    transform: translateY(0);
}

/*submit broker button*/
.submitbrokerbutton {
    text-align: center;
    margin-top: 30px;
}

.submitbrokerbutton button {
    background: var(--ihavebroker-btn-background);
    color: var(--ihavebroker-btn-color);
    border: none;
    padding: 12px 24px;
    border-radius: 8px;
    font-size: 1rem;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.3s ease, transform 0.2s ease;
}

.submitbrokerbutton button:hover {
    background: var(--ihavebroker-btn-hover-background);
    transform: translateY(-2px);
}

.submitbrokerbutton button:active {
    transform: translateY(0);
}

/* Broker Sign-in Form */
.broker-signin {
    padding: 10px;
}

.broker-select,
.broker-signin div {
    margin-bottom: 15px;
}

.broker-signin label {
    display: block;
    font-size: 0.9rem;
    font-weight: 500;
    margin-bottom: 5px;
    color: var(--broker-name-color);
}

.broker-signin select,
.broker-signin input {
    width: 100%;
    padding: 10px;
    border: 1px solid var(--broker-signin-input-border);
    border-radius: 6px;
    font-size: 0.95rem;
    background: var(--broker-signin-input-background);
    color: var(--broker-signin-input-color);
    transition: border-color 0.3s ease;
}

.broker-signin select:focus,
.broker-signin input:focus {
    border-color: var(--broker-signin-input-focus-border);
    outline: none;
}

.broker-signin select:disabled,
.broker-signin input:disabled {
    background: var(--broker-signin-input-disabled-background);
    cursor: not-allowed;
}

/* Server Input Container and Suggestions */
.server-input-container {
    position: relative;
}

.server-suggestions {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: var(--server-suggestions-background);
    border: 1px solid var(--server-suggestions-border);
    border-radius: 6px;
    max-height: 150px;
    overflow-y: auto;
    z-index: 1000;
    box-shadow: var(--server-suggestions-shadow);
}

.server-suggestions::-webkit-scrollbar {
    display: none;
}

.suggestion-item {
    padding: 10px;
    font-size: 0.95rem;
    color: var(--suggestion-item-color);
    cursor: pointer;
    transition: background 0.2s ease;
}

.suggestion-item:hover {
    background: var(--suggestion-item-hover-background);
}

/* Popup Overlay */
.popup-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: var(--popup-overlay-background);
    justify-content: center;
    align-items: center;
    z-index: 1000;
}

.popup-content {
    background: var(--popup-content-background);
    padding: 20px;
    border-radius: 10px;
    max-width: 400px;
    width: 90%;
    text-align: center;
    transform: scale(0.7);
    opacity: 0;
    transition: transform 0.3s ease, opacity 0.3s ease;
}

.popup-content.show {
    transform: scale(1);
    opacity: 1;
}

.popup-content.hide {
    transform: scale(0.7);
    opacity: 0;
}

.popup-content .title {
    font-size: 1.3rem;
    font-weight: 600;
    margin-bottom: 10px;
    color: var(--popup-title-color);
    font-family: 'Roboto Mono', monospace;
}

.popup-content .message {
    font-size: 0.95rem;
    color: var(--popup-message-color);
    margin-bottom: 15px;
}

.popup-content .credentials {
    font-size: 0.9rem;
    text-align: left;
    margin-bottom: 20px;
    padding: 10px;
    background: var(--popup-credentials-background);
    border-radius: 6px;
    color: var(--popup-credentials-color);
}

.popup-buttons {
    display: flex;
    justify-content: space-between;
    gap: 10px;
}

.popup-buttons button {
    flex: 1;
    padding: 10px;
    border: none;
    border-radius: 6px;
    font-size: 0.95rem;
    cursor: pointer;
    transition: background 0.3s ease;
}

.check-btn {
    background: var(--check-btn-background);
    color: var(--check-btn-color);
}

.check-btn:hover {
    background: var(--check-btn-hover-background);
}

.submit-btn {
    background: var(--submit-btn-background);
    color: var(--submit-btn-color);
}

.submit-btn:hover {
    background: var(--submit-btn-hover-background);
}

.submit-btn:disabled {
    background: var(--submit-btn-disabled-background);
    cursor: not-allowed;
}

/* Alert Box */
.alert-box {
    position: fixed;
    top: 20px;
    right: 20px;
    background: var(--alert-background);
    color: var(--alert-color);
    padding: 12px 20px;
    border-radius: 6px;
    box-shadow: var(--alert-shadow);
    opacity: 0;
    transition: opacity 0.3s ease;
    z-index: 1000;
}

.alert-box.show {
    opacity: 1;
}

/* Responsive Design */
@media (max-width: 600px) {
    .main-container {
        width: 100%;
        margin: 0 auto;
        background: var(--main-container-background);
        border-radius: 12px;
        box-shadow: none;
        overflow: hidden;
    }

    .broker-header h2 {
        font-size: 1.3rem;
    }

    .broker-item {
        padding: 10px;
    }

    .broker-icon {
        width: 35px;
        height: 35px;
        font-size: 1rem;
    }

    .broker-name {
        font-size: 1rem;
    }

    .broker-type {
        font-size: 0.85rem;
    }

    .ihavebrokerbutton {
        bottom: 10px;
        width: 100%;
    }

    .ihavebrokerbutton button {
        padding: 10px 20px;
        font-size: 0.9rem;
        width: calc(100% - 20px); /* Adjust for smaller screens */
        max-width: 280px;
    }

    .popup-content {
        width: 95%;
        padding: 15px;
    }

    .popup-buttons {
        flex-direction: column;
        gap: 10px;
    }

    .popup-buttons button {
        width: 100%;
    }

    .server-suggestions {
        max-height: 120px;
    }
}

/* Accessibility Enhancements */
button:focus,
select:focus,
input:focus {
    outline: 2px solid var(--focus-outline-color);
    outline-offset: 2px;
}

.broker-item:focus {
    outline: 2px solid var(--focus-outline-color);
    outline-offset: 2px;
}

.suggestion-item:focus {
    outline: 2px solid var(--focus-outline-color);
    outline-offset: 2px;
}

/* Custom Broker Styling */
.exness .broker-name {
    color: var(--broker-name-exness-color);
}

.assexmarkets-a, .assexmarkets-m {
    color: var(--broker-icon-color);
    background: var(--broker-icon-assexmarkets-background);
    padding: 2px 5px;
    border-radius: 4px;
}

/* Animation for Smooth Transitions */
.broker-container {
    animation: fadeIn 0.5s ease-in;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const setTheme = () => {
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        document.documentElement.setAttribute('data-theme', prefersDark ? 'dark' : 'light');
    };

    setTheme();
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', setTheme);
});
</script>