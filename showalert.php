<?php
// showalert.php
// No direct access
defined('SHOWALERT_ACCESS') ;
?>

<!-- Alert HTML -->
<div id="alertBox" class="alert"></div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap');
    :root {
        --alert-bg: #ffffff;
        --alert-text: #000000;
        --alert-border: rgb(223, 223, 223);
    }
    @media (prefers-color-scheme: dark) {
        :root {
            --alert-bg: #1a1a1a;
            --alert-text: #ffffff;
            --alert-border: rgb(60, 60, 60);
        }
    }
    * {
        font-family: 'Poppins', sans-serif;
    }
    /* Alert styles */
    .alert {
        position: fixed;
        top: -100px;
        left: 50%;
        transform: translateX(-50%);
        background: var(--alert-bg);
        color: var(--alert-text);
        padding: 10px;
        border-radius: 3px;
        border: 1px solid var(--alert-border);
        z-index: 1500;
        transition: top 0.3s ease-in-out;
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        font-weight: 400;
    }
    .alert.show {
        top: 20px;
    }
    @media screen and (max-width: 600px) {
        .alert {
            box-shadow: none;
            width: fit-content;
            max-width: calc(100% - 20px);
            left: 50%;
            transform: translateX(-50%);
            font-size: 11px;
            padding: 8px 15px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            line-height: 1.2;
        }
    }
</style>

<script>
// Utility function to select elements
const $ = (selector) => document.querySelector(selector);

// Show alert function
function showAlert(message) {
    console.log('Showing alert:', message);
    const alertBox = $('#alertBox');
    alertBox.textContent = message;
    alertBox.className = 'alert';
    alertBox.classList.add('show');
    setTimeout(() => {
        alertBox.classList.remove('show');
    }, 3000);
}
</script>