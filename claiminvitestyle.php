<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap');
    @import url('https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@300;400;700&display=swap');

    /* Define CSS custom properties for light and dark themes */
    :root {
        --body-background: #121212;
        --body-color: #b0c4de;
        --main-container-background: #1e1e1e;
        --sidebar-background: #1e1e1e;
        --sidebar-border: #37474f;
        --nav-item-color: #b0c4de;
        --nav-item-hover-background: #263238;
        --nav-icon-color: #b0c4de;
        --nav-icon-hover-color: #40c4ff;
        --container-background: #1e1e1e;
        --container-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
        --header-background: #1e1e1e;
        --header-border: #37474f;
        --header-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
        --back-btn-color: #b0c4de;
        --back-btn-hover-color: #40c4ff;
        --header-title-color: #b0c4de;
        --profile-icon-background: #263238;
        --profile-icon-color: #b0c4de;
        --profile-icon-hover-background: #37474f;
        --profile-icon-hover-color: #40c4ff;
        --programme-div-background: #1e1e1e;
        --programme-div-border: #37474f;
        --programme-div-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
        --programme-div-hover-shadow: 0 0 8px rgba(64, 196, 255, 0.3);
        --program-name-color: #b0c4de;
        --program-button-color: #b0c4de;
        --program-button-hover-color: #40c4ff;
        --programme-stat-color: #78909c;
        --program-icon-color: #b0c4de;
        --program-icon-hover-color: #40c4ff;
        --section-title-color: #b0c4de;
        --section-icon-color: #b0c4de;
        --section-icon-hover-color: #40c4ff;
        --section-text-color: #78909c;
        --disabled-message-color: #ef5350;
        --interested-btn-background: #37474f;
        --interested-btn-hover-background: #40c4ff;
        --link-broker-btn-background: #388e3c;
        --link-broker-btn-hover-background: #4caf50;
        --resubmit-btn-background: #0288d1;
        --resubmit-btn-hover-background: #03a9f4;
        --appeal-btn-background: #5e35b1;
        --appeal-btn-hover-background: #7e57c2;
        --resubmit-credentials-btn-background: #f57c00;
        --resubmit-credentials-btn-hover-background: #ff9800;
        --view-analytics-btn-background: #0097a7;
        --view-analytics-btn-hover-background: #00bcd4;
        --make-deposit-btn-background: #0288d1;
        --make-deposit-btn-hover-background: #03a9f4;
        --btn-disabled-background: #455a64;
        --footer-note-color: #78909c;
        --footer-note-link-color: #40c4ff;
        --footer-note-link-hover-color: #4fc3f7;
        --returns-method-select-background: #1e1e1e;
        --returns-method-select-border: #37474f;
        --returns-method-select-color: #b0c4de;
        --returns-method-select-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
        --returns-method-select-focus-border: #40c4ff;
        --returns-method-select-focus-shadow: 0 0 8px rgba(64, 196, 255, 0.3);
        --returns-method-select-focus-background: #263238;
        --returns-method-select-hover-border: #4fc3f7;
        --returns-method-select-hover-shadow: 0 0 8px rgba(64, 196, 255, 0.3);
        --returns-method-select-disabled-background: #455a64;
        --returns-method-text-background: #263238;
        --returns-method-text-color: #78909c;
        --returns-method-text-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
        --alert-background: #ef5350;
        --alert-color: #ffffff;
        --alert-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
    }

    :root[data-theme="light"] {
        --body-background: #ffffff;
        --body-color: #ffffffff;
        --main-container-background: #ffffff;
        --sidebar-background: #ffffff;
        --sidebar-border: #dddddd;
        --nav-item-color: #333333;
        --nav-item-hover-background: #f5f5f5;
        --nav-icon-color: #333333;
        --nav-icon-hover-color: #007bff;
        --container-background: #ffffff;
        --container-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        --header-background: #ffffff;
        --header-border: #dddddd;
        --header-shadow: 0 0 8px rgba(174, 174, 174, 0.4);
        --back-btn-color: #1c1e21;
        --back-btn-hover-color: #007bff;
        --header-title-color: #1c1e21;
        --profile-icon-background: #dddddd;
        --profile-icon-color: #606770;
        --profile-icon-hover-background: #cccccc;
        --profile-icon-hover-color: #007bff;
        --programme-div-background: #ffffff;
        --programme-div-border: #dfdfdf;
        --programme-div-shadow: 0 0 8px rgba(174, 174, 174, 0.4);
        --programme-div-hover-shadow: 0 0 12px rgba(174, 174, 174, 0.6);
        --program-name-color: #000000;
        --program-button-color: #606770;
        --program-button-hover-color: #007bff;
        --programme-stat-color: #a7a7a7;
        --program-icon-color: #606770;
        --program-icon-hover-color: #007bff;
        --section-title-color: #1c1e21;
        --section-icon-color: #606770;
        --section-icon-hover-color: #007bff;
        --section-text-color: #606770;
        --disabled-message-color: #dc3545;
        --interested-btn-background: #0015ff;
        --interested-btn-hover-background: #1e7ce7;
        --link-broker-btn-background: #28a745;
        --link-broker-btn-hover-background: #218838;
        --resubmit-btn-background: #007bff;
        --resubmit-btn-hover-background: #0056b3;
        --appeal-btn-background: #6f42c1;
        --appeal-btn-hover-background: #5a32a3;
        --resubmit-credentials-btn-background: #fd7e14;
        --resubmit-credentials-btn-hover-background: #e06c12;
        --view-analytics-btn-background: #17a2b8;
        --view-analytics-btn-hover-background: #138496;
        --make-deposit-btn-background: #07acff;
        --make-deposit-btn-hover-background: #0065e0;
        --btn-disabled-background: #cccccc;
        --footer-note-color: #606770;
        --footer-note-link-color: #007bff;
        --footer-note-link-hover-color: #0056b3;
        --returns-method-select-background: linear-gradient(135deg, #ffffff, #f8f9fa);
        --returns-method-select-border: #ced4da;
        --returns-method-select-color: #1c1e21;
        --returns-method-select-shadow: 0 4px 6px rgba(0, 0, 0, 0.1), inset 0 2px 4px rgba(0, 0, 0, 0.05);
        --returns-method-select-focus-border: #007bff;
        --returns-method-select-focus-shadow: 0 0 8px rgba(0, 123, 255, 0.4), inset 0 2px 4px rgba(0, 0, 0, 0.05);
        --returns-method-select-focus-background: #ffffff;
        --returns-method-select-hover-border: #0056b3;
        --returns-method-select-hover-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        --returns-method-select-disabled-background: #e9ecef;
        --returns-method-text-background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        --returns-method-text-color: #495057;
        --returns-method-text-shadow: 0 4px 8px rgba(0, 0, 0, 0.1), inset 0 1px 3px rgba(0, 0, 0, 0.05);
        --alert-background: #f8d7da;
        --alert-color: #721c24;
        --alert-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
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
        background: var(--body-background);
        color: var(--body-color);
        -webkit-text-size-adjust: none;
        text-size-adjust: none;
        user-select: none;
        touch-action: manipulation;
        overscroll-behavior: none;
        overflow: hidden;
    }

    html {
        -webkit-text-size-adjust: none;
        overflow: hidden;
    }

    body:has(.switch-account-container.active) {
        background: varnish(--body-switch-account-background, var(--body-background));
    }

    body::-webkit-scrollbar {
        display: none;
    }

    body::-webkit-scrollbar-thumb {
        background: transparent;
    }

    body {
        -webkit-touch-callout: none;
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
        display: none;
    }

    textarea::-webkit-scrollbar-thumb {
        background: transparent;
    }

    textarea:focus {
        border: none;
    }

    .main-container {
        display: flex;
        width: 100%;
        height: 100vh;
        overflow: hidden;
        background: var(--main-container-background);
        color: var(--body-color);
    }

    .container, .container2 {
        width: 70%;
        padding: 0;
        box-shadow: var(--container-shadow);
        height: calc(100vh - 10px); /* Account for bottom nav height */
        background: var(--container-background);
        overflow-y: auto;
        overflow-x: hidden;
        padding-bottom: 10px; /* Ensure content isn't obscured by bottom nav */
    }

    .container2 {
        display: none;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }

    .container::-webkit-scrollbar,
    .container2::-webkit-scrollbar {
        display: none;
    }

    .sidebar {
        width: 30%;
        background: var(--sidebar-background);
        border-right: 1px solid var(--sidebar-border);
        padding: 20px;
        display: flex;
        flex-direction: column;
    }

    .nav-item {
        display: flex;
        align-items: center;
        font-size: 14px;
        color: var(--nav-item-color);
        text-decoration: none;
        margin-bottom: 20px;
        padding: 10px;
        transition: background 0.3s, transform 0.3s;
        height: 80px;
    }

    .nav-item:hover {
        background: var(--nav-item-hover-background);
        border-radius: 5px;
        transform: scale(1.02);
    }

    .nav-icon {
        font-size: 20px;
        margin-right: 10px;
        color: var(--nav-icon-color);
        transition: color 0.3s;
    }

    .nav-item:hover .nav-icon {
        color: var(--nav-icon-hover-color);
    }

    .header {
        padding: 10px 15px;
        border-bottom: 1px solid var(--header-border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: var(--header-background);
        position: fixed;
        top: 0;
        width: 70%;
        z-index: 1000;
        box-shadow: var(--header-shadow);
    }

    .header .back-btn {
        font-size: 18px;
        color: var(--back-btn-color);
        background: none;
        border: none;
        cursor: pointer;
        transition: color 0.3s, transform 0.3s;
    }

    .header .back-btn:hover {
        color: var(--back-btn-hover-color);
        transform: scale(1.1);
    }

    .back-btn .fa-claim-arrow-left {
        display: none;
    }

    .header .title {
        font-size: 18px;
        font-weight: 700;
        color: var(--header-title-color);
        font-family: 'Roboto Mono', monospace;
    }

    .header .profile-icon {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        background: var(--profile-icon-background);
        color: var(--header-title-color);
        font-size: 16px;
        transition: background 0.3s, color 0.3s;
    }

    .header .profile-icon:hover {
        background: var(--profile-icon-hover-background);
        color: var(--profile-icon-hover-color);
    }

    .programme-container {
        padding: 20px;
        margin-top: 40px; /* Account for fixed header */
        overflow-y: auto;
        max-height: calc(100vh - 140px); /* Adjust for header (60px) and bottom nav (80px) */
        scrollbar-width: none;
        -ms-overflow-style: none;
    }

    .programme-container::-webkit-scrollbar {
        display: none;
    }

    .programme-div {
        width: 100%;
        padding: 10px;
        padding-left: 15px;
        margin: 15px 0;
        border: 1px solid var(--programme-div-border);
        border-radius: 10px;
        background: var(--programme-div-background);
        box-shadow: var(--programme-div-shadow);
        transition: box-shadow 0.3s, transform 0.3s;
    }

    .programme-div:hover {
        box-shadow: var(--programme-div-hover-shadow);
        transform: scale(1.02);
    }

    .program-name-icon {
        display: flex;
        font-size: 20px;
        justify-content: space-between;
        align-items: center;
    }

    .program-name {
        width: 90%;
        font-weight: bold;
        color: var(--program-name-color);
        font-family: 'Roboto Mono', monospace;
    }

    .program-name-icon button {
        background: none;
        border: none;
        cursor: pointer;
        color: var(--program-button-color);
        transition: color 0.3s, transform 0.3s;
    }

    .program-name-icon button:hover {
        color: var(--program-button-hover-color);
        transform: scale(1.1);
    }

    .programme-stat {
        font-size: 11px;
        padding: 5px;
        color: var(--programme-stat-color);
    }

    .program-icon {
        margin-right: 10px;
        font-size: 16px;
        color: var(--program-icon-color);
        transition: color 0.3s;
    }

    .program-name:hover .program-icon {
        color: var(--program-icon-hover-color);
    }

    .content {
        padding: 15px;
        margin-top: 40px; /* Account for fixed header */
    }

    .section {
        margin-bottom: 20px;
    }

    .section h2 {
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 10px;
        color: var(--section-title-color);
        font-family: 'Roboto Mono', monospace;
    }

    .section-item {
        display: flex;
        align-items: flex-start;
        margin-bottom: 15px;
    }

    .section-item i {
        font-size: 18px;
        margin-right: 10px;
        color: var(--section-icon-color);
        margin-top: 2px;
        transition: color 0.3s;
    }

    .section-item:hover i {
        color: var(--section-icon-hover-color);
    }

    .section-item p {
        font-size: 14px;
        color: var(--section-text-color);
        line-height: 1.4;
    }

    .disabled-message {
        padding: 15px;
        text-align: center;
    }

    .disabled-message h2 {
        font-size: 18px;
        font-weight: 700;
        color: var(--disabled-message-color);
        margin-bottom: 10px;
        font-family: 'Roboto Mono', monospace;
    }

    .im-interested-btn {
        display: block;
        width: 100%;
        padding: 10px;
        text-align: center;
        border: none;
        border-radius: 5px;
        font-size: 14px;
        color: #ffffff;
        cursor: pointer;
        margin-bottom: 10px;
        transition: background 0.3s, transform 0.3s;
        font-family: 'Roboto Mono', monospace;
    }

    .im-interested-btn.interested {
        background: var(--interested-btn-background);
    }

    .im-interested-btn.interested:hover:not(:disabled) {
        background: var(--interested-btn-hover-background);
        transform: scale(1.05);
    }

    .im-interested-btn.link-broker {
        background: var(--link-broker-btn-background);
    }

    .im-interested-btn.link-broker:hover:not(:disabled) {
        background: var(--link-broker-btn-hover-background);
        transform: scale(1.05);
    }

    .im-interested-btn.resubmit {
        background: var(--resubmit-btn-background);
    }

    .im-interested-btn.resubmit:hover:not(:disabled) {
        background: var(--resubmit-btn-hover-background);
        transform: scale(1.05);
    }

    .im-interested-btn.appeal {
        background: var(--appeal-btn-background);
    }

    .im-interested-btn.appeal:hover:not(:disabled) {
        background: var(--appeal-btn-hover-background);
        transform: scale(1.05);
    }

    .im-interested-btn.resubmit-credentials {
        background: var(--resubmit-credentials-btn-background);
    }

    .im-interested-btn.resubmit-credentials:hover:not(:disabled) {
        background: var(--resubmit-credentials-btn-hover-background);
        transform: scale(1.05);
    }

    .im-interested-btn.view-analytics {
        background: var(--view-analytics-btn-background);
    }

    .im-interested-btn.view-analytics:hover:not(:disabled) {
        background: var(--view-analytics-btn-hover-background);
        transform: scale(1.05);
    }

    .im-interested-btn.make-deposit {
        background: var(--make-deposit-btn-background);
    }

    .im-interested-btn.make-deposit:hover:not(:disabled) {
        background: var(--make-deposit-btn-hover-background);
        transform: scale(1.05);
    }

    .im-interested-btn.paused {
        background: var(--btn-disabled-background);
        cursor: not-allowed;
    }

    .im-interested-btn:disabled {
        background: var(--btn-disabled-background);
        cursor: not-allowed;
    }

    .footer-note {
        padding: 0 15px 15px;
        font-size: 12px;
        color: var(--footer-note-color);
        text-align: center;
    }

    .footer-note a {
        color: var(--footer-note-link-color);
        text-decoration: none;
        transition: color 0.3s;
    }

    .footer-note a:hover {
        color: var(--footer-note-link-hover-color);
        text-decoration: underline;
    }

    footer {
        display: none;
    }

    .returns-method {
        margin-bottom: 20px;
    }

    .returns-method h2 {
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 10px;
        color: var(--section-title-color);
        font-family: 'Roboto Mono', monospace;
    }

    .returns-method select {
        width: 100%;
        padding: 12px 15px;
        font-size: 14px;
        font-weight: 500;
        color: var(--returns-method-select-color);
        background: var(--returns-method-select-background);
        border: 1px solid var(--returns-method-select-border);
        border-radius: 8px;
        box-shadow: var(--returns-method-select-shadow);
        transition: all 0.3s ease;
        cursor: pointer;
        appearance: none;
        background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24"><path fill="%23b0c4de" d="M7 10l5 5 5-5z"/></svg>');
        background-repeat: no-repeat;
        background-position: right 15px center;
        background-size: 12px;
    }

    .returns-method select:focus {
        outline: none;
        border-color: var(--returns-method-select-focus-border);
        box-shadow: var(--returns-method-select-focus-shadow);
        background: var(--returns-method-select-focus-background);
    }

    .returns-method select:hover:not(:disabled) {
        border-color: var(--returns-method-select-hover-border);
        box-shadow: var(--returns-method-select-hover-shadow);
        transform: translateY(-1px);
    }

    .returns-method select:disabled {
        background:শ: var(--returns-method-select-disabled-background);
        cursor: not-allowed;
        box-shadow: none;
    }

    .returns-method p#returns-method-text {
        margin-top: 12px;
        padding: 15px;
        font-size: 13px;
        font-weight: 400;
        color: var(--returns-method-text-color);
        background: var(--returns-method-text-background);
        border-radius: 8px;
        box-shadow: var(--returns-method-text-shadow);
        line-height: 1.5;
        transition: all 0.3s ease;
    }

    .alert.alert-danger {
        padding: 12px;
        margin: 15px 20px;
        background: var(--alert-background);
        color: var(--alert-color);
        border: none;
        border-radius: 8px;
        box-shadow: var(--alert-shadow);
    }

    @media screen and (max-width: 600px) {
        .main-container {
            display: block;
            height: 100vh;
            overflow: hidden;
            background: var(--main-container-background);
        }

        .container, .container2 {
            width: 100%;
            box-shadow: none;
            height: calc(100vh - 80px); /* Account for bottom nav */
        }

        .sidebar {
            display: none;
        }

        .header {
            width: 100%;
            background: var(--header-background);
            border-bottom: 1px solid var(--header-border);
        }

        .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            font-size: 12px;
            color: var(--nav-item-color);
            text-decoration: none;
        }

        .nav-item:hover {
            background: var(--nav-item-hover-background);
        }

        .back-btn .fa-claim-arrow-left {
            display: block;
        }

        .programme-container {
            margin-top: 40px; /* Account for fixed header */
            max-height: calc(100vh - 100px); /* Adjust for header and bottom nav */
            overflow-y: auto;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .programme-container::-webkit-scrollbar {
            display: none;
        }

        .content {
            margin-top: 40px; /* Account for fixed header */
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