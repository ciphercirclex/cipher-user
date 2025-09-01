<!-- HTML for Shared Overlay -->
<div id="switchOverlay" class="switch-overlay">
    <p id="switchProfile" class="profile-p"></p>
    <p id="switchNote" class="switch-note"></p>
</div>

<!-- CSS for Shared Overlay -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap');
    @import url('https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@300;400;700&display=css');

    :root {
        --switch-overlay-background: #121212;
        --profile-p-background: #40c4ff;
        --profile-p-color: #ffffff;
        --profile-p-border: #40c4ff;
        --switch-note-color: #b0c4de;
    }

    :root[data-theme="light"] {
        --switch-overlay-background: #ffffff;
        --profile-p-background: #4b6cb7;
        --profile-p-color: #ffffff;
        --profile-p-border: #4b6cb7;
        --switch-note-color: #333333;
    }

    .switch-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: var(--switch-overlay-background);
        z-index: 2000;
        justify-content: center;
        align-items: center;
        flex-direction: column;
    }

    .switch-overlay .profile-p {
        margin: 0 0 15px 0;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 20px;
        font-weight: 700;
        color: var(--profile-p-color);
        background: var(--profile-p-background);
        position: relative;
        font-family: 'Roboto Mono', monospace;
        line-height: 1;
        text-align: center;
    }

    .switch-overlay .profile-p::before {
        content: '';
        position: absolute;
        top: -5px;
        left: -5px;
        width: 60px;
        height: 60px;
        border: 2px solid var(--profile-p-border);
        border-top-color: transparent;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    .switch-overlay .switch-note {
        margin: 0;
        color: var(--switch-note-color);
        font-size: 12px;
        font-weight: 500;
        text-align: center;
        font-family: 'Poppins', sans-serif;
        line-height: 1.2;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    @media screen and (max-width: 600px) {
        .switch-overlay .profile-p {
            width: 40px;
            height: 40px;
            font-size: 16px;
            line-height: 1;
            margin-bottom: 10px;
        }

        .switch-overlay .profile-p::before {
            top: -4px;
            left: -4px;
            width: 48px;
            height: 48px;
        }

        .switch-overlay .switch-note {
            font-size: 10px;
            line-height: 1.2;
        }
    }
</style>