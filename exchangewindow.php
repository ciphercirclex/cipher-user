<?php
// exchangewindow.php
require_once 'session.php'; 

// Log initial state
error_log("exchangewindow.php: Starting - user_id: " . ($_SESSION['user_id'] ?? 'unset') . 
          ", email: " . ($_SESSION['email'] ?? 'unset') . 
          ", username: " . ($_SESSION['username'] ?? 'unset') . 
          ", subaccount_id: " . ($_SESSION['subaccount_id'] ?? 'unset'));

// Verify user session and timeout
try {
    error_log("exchangewindow.php: Checking session timeout");
    checkSessionTimeout();
    error_log("exchangewindow.php: Verifying user session");
    if (!verifyUserSession()) {
        error_log("exchangewindow.php: Session verification failed");
        $_SESSION['error'] = 'Invalid session. Please log in again.';
        echo "<script>showAlert('Invalid session. Please log in again.'); location.href='errorlog.php';</script>";
        exit;
    }
} catch (Exception $e) {
    error_log("exchangewindow.php: Session error: " . $e->getMessage());
    $_SESSION['error'] = 'Session error: ' . $e->getMessage();
    echo "<script>showAlert('Session error: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "'); location.href='errorlog.php';</script>";
    exit;
}
?>

<!-- HTML for Exchange Window -->
<div id="exchangewindow" style="display: none;">
    <div class="exchange-container">
        <div class="exchange-list">
            <div class="exchange-header">
                <div class="exit-btn">
                    <span><i class="fa-solid fa-xmark"></i></span>
                </div>
                <h2>EXCHANGES</h2>
                <div></div>
            </div>
            <div class="exchange-item" data-exchange-type="forex">
                <span class="exchange-icon">💱</span>
                <div class="exchange-itemname">
                    <span class="exchange-name">Foreign exchange</span>
                    <div class="exchange-type">Investing in forex markets</div>
                </div>
                <div class="exchange-itemdot active"><i class="fa-solid fa-circle-check"></i></div>
            </div>
            <div class="exchange-item" data-exchange-type="crypto">
                <span class="exchange-icon">₿</span>
                <div class="exchange-itemname">
                    <span class="exchange-name">Crypto exchange</span>
                    <div class="exchange-type">Invest in crypto markets</div>
                </div>
                <div class="exchange-itemdot"><i class="fa-regular fa-circle"></i></div>
            </div>
        </div>
    </div>
    <div class="exchange-backdrop"></div>
</div>

<!-- CSS for Exchange Window -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap');
    @import url('https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@300;400;700&display=swap');

    /* Define CSS custom properties for light, dark, and apple themes */
    :root {
        --exchange-container-background: #1e1e1e;
        --exchange-container-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
        --exchange-header-border: #37474f;
        --exchange-header-color: #b0c4de;
        --exchange-item-border: #37474f;
        --exchange-item-shadow: 0 0 8px rgba(64, 196, 255, 0.3);
        --exchange-item-hover-shadow: 0 0 12px rgba(64, 196, 255, 0.3);
        --exchange-itemdot-color: #40c4ff;
        --exchange-name-color: #b0c4de;
        --exchange-type-color: #78909c;
        --exchange-icon-color: #b0c4de;
        --exchange-backdrop-background: rgba(0, 0, 0, 0.7);
        --exit-btn-color: #b0c4de;
        --exit-btn-hover-color: #40c4ff;
    }

    :root[data-theme="light"] {
        --exchange-container-background: #ffffff;
        --exchange-container-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        --exchange-header-border: rgba(0, 0, 0, 0.1);
        --exchange-header-color: #1e40af;
        --exchange-item-border: #d4d4d4;
        --exchange-item-shadow: 0 0 12px rgba(174, 174, 174, 0.6);
        --exchange-item-hover-shadow: 0 0 12px rgba(174, 174, 174, 0.6);
        --exchange-itemdot-color: #0000ff;
        --exchange-name-color: #1e40af;
        --exchange-type-color: #666666;
        --exchange-icon-color: #333333;
        --exchange-backdrop-background: rgba(0, 0, 0, 0.5);
        --exit-btn-color: #333333;
        --exit-btn-hover-color: #4682b4;
    }

    :root[data-theme="apple"] {
        --exchange-container-background: rgba(255, 255, 255, 0.9);
        --exchange-container-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        --exchange-header-border: rgba(0, 0, 0, 0.1);
        --exchange-header-color: #1d1d1f;
        --exchange-item-border: rgba(0, 0, 0, 0.1);
        --exchange-item-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        --exchange-item-hover-shadow: 0 2px 12px rgba(0, 0, 0, 0.12);
        --exchange-itemdot-color: #007aff;
        --exchange-name-color: #1d1d1f;
        --exchange-type-color: #6e6e73;
        --exchange-icon-color: #007aff;
        --exchange-backdrop-background: rgba(0, 0, 0, 0.5);
        --exit-btn-color: #1d1d1f;
        --exit-btn-hover-color: #007aff;
    }

    .exchange-container {
        width: 100%;
        max-width: 500px;
        height: calc(100vh - 100px);
        display: flex;
        flex-direction: column;
        position: fixed;
        bottom: 0;
        left: 50%;
        transform: translate(-50%, 100%);
        visibility: hidden;
        transition: transform 0.3s ease-in-out, visibility 0s linear 0.3s;
        z-index: 1001;
        overflow: hidden;
    }

    .exchange-container.active {
        transform: translate(-50%, 40px);
        visibility: visible;
        transition: transform 0.3s ease-in-out, visibility 0s linear;
    }

    .exchange-list {
        background-color: var(--exchange-container-background);
        padding: 10px;
        border-radius: 8px;
        box-shadow: var(--exchange-container-shadow);
        border-top-left-radius: 10px;
        border-top-right-radius: 10px;
        height: 100%;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        margin-bottom: 20px;
    }

    .exchange-list::-webkit-scrollbar {
        display: none;
    }

    .exchange-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px;
        border-bottom: 1px solid var(--exchange-header-border);
        touch-action: none;
        color: var(--exchange-header-color);
        font-family: 'Roboto Mono', monospace;
    }

    .exchange-item {
        display: flex;
        align-items: center;
        padding: 25px 10px;
        border: 1px solid var(--exchange-item-border);
        border-radius: 10px;
        margin-top: 10px;
        margin-bottom: 10px;
        transition: transform 0.3s, box-shadow 0.3s;
        cursor: pointer;
    }

    .exchange-item:hover {
        box-shadow: var(--exchange-item-hover-shadow);
        transform: scale(1.02);
    }

    .exchange-itemname {
        margin: 0 10px;
        flex-grow: 1;
    }

    .exchange-itemdot {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        width: 30px;
    }

    .exchange-itemdot .fa-circle-check,
    .exchange-itemdot .fa-circle {
        color: var(--exchange-itemdot-color);
        font-size: 15px;
    }

    .exchange-name {
        font-weight: bold;
        color: var(--exchange-name-color);
        font-family: 'Roboto Mono', monospace;
    }

    .exchange-type {
        color: var(--exchange-type-color);
        font-size: 12px;
    }

    .exchange-icon {
        font-size: 24px;
        margin-right: 10px;
        color: var(--exchange-icon-color);
    }

    .exchange-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100vh;
        background: var(--exchange-backdrop-background);
        z-index: 1000;
        visibility: hidden;
        opacity: 0;
        transition: opacity 0.3s ease-in-out, visibility 0s linear 0.3s;
    }

    .exchange-backdrop.active {
        visibility: visible;
        opacity: 1;
        transition: opacity 0.3s ease-in-out, visibility 0s linear;
    }

    .exit-btn {
        display: block;
        color: var(--exit-btn-color);
        transition: color 0.3s, transform 0.3s;
        cursor: pointer;
    }

    .exit-btn:hover {
        color: var(--exit-btn-hover-color);
        transform: scale(1.1);
    }

    @media screen and (max-width: 600px) {
        .exchange-container {
            width: 100%;
            max-width: none;
            height: calc(100vh - 80px);
            left: 0;
            transform: translateY(100%);
            transition: transform 0.3s ease-in-out, visibility 0s linear 0.3s;
            margin: 0;
            z-index: 1001;
            visibility: hidden;
        }

        .exchange-container.active {
            transform: translateY(40px);
            visibility: visible;
            transition: transform 0.3s ease-in-out, visibility 0s linear;
        }

        .exchange-header {
            display: flex;
            justify-content: center;
            align-items: center;
            touch-action: none;
        }

        .exit-btn {
            display: none;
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

        // Prevent re-initialization if script runs multiple times
        if (window.exchangeWindowInitialized) {
            console.log('exchangewindow.php: Script already initialized, skipping');
            return;
        }
        window.exchangeWindowInitialized = true;

        // Log to confirm script execution
        console.log('exchangewindow.php: Script loaded');

        // Select DOM elements
        const exchangeOverlay = document.getElementById("exchangewindow");
        const exchangeBtn = document.querySelector('.exchangeicon-div button[onclick="openExchangeWindow()"]');
        const exchangeWindow = document.querySelector('.exchange-container');
        const exchangeBackdrop = document.querySelector('.exchange-backdrop');
        const exitBtn = document.querySelector('.exchange-container .exit-btn');
        const mainContainer = document.querySelector('.main-container');

        // Ensure exchange overlay is hidden on load
        exchangeOverlay.style.display = 'none';
        exchangeWindow.classList.remove('active');
        exchangeBackdrop.classList.remove('active');

        // Log found elements for debugging
        console.log('exchangewindow.php: Elements found:', {
            exchangeBtn: !!exchangeBtn,
            exchangeWindow: !!exchangeWindow,
            exchangeBackdrop: !!exchangeBackdrop,
            exitBtn: !!exitBtn,
            mainContainer: !!mainContainer
        });

        // Check if all required elements exist
        if (!exchangeBtn || !exchangeWindow || !exchangeBackdrop || !exitBtn || !mainContainer) {
            console.error('One or more elements not found:', {
                exchangeBtn,
                exchangeWindow,
                exchangeBackdrop,
                exitBtn,
                mainContainer
            });
            showAlert('Error: Missing required elements');
            return;
        }

        // Initialize state variables
        let startY = 0;
        let currentY = 0;
        let isDragging = false;
        let isAnimating = false;

        // Clone button to prevent duplicate event listeners
        const newExchangeBtn = exchangeBtn.cloneNode(true);
        exchangeBtn.parentNode.replaceChild(newExchangeBtn, exchangeBtn);

        // Function to open the exchange window
        window.openExchangeWindow = function () {
            console.log('exchangewindow.php: openExchangeWindow called');
            exchangeOverlay.style.display = 'block';
            setTimeout(() => {
                if (isAnimating || exchangeWindow.classList.contains('active')) return;
                console.log('Opening exchange window');
                isAnimating = true;

                // Reset styles to ensure clean state
                exchangeWindow.style.transform = window.innerWidth <= 600 ? `translateY(100%)` : `translate(-50%, 100%)`;
                exchangeWindow.style.visibility = 'hidden';
                exchangeBackdrop.style.opacity = '0';
                exchangeBackdrop.style.visibility = 'hidden';

                // Apply new styles
                exchangeWindow.classList.add('active');
                exchangeBackdrop.classList.add('active');
                exchangeWindow.style.transition = 'transform 0.3s ease-in-out, visibility 0s linear';
                exchangeWindow.style.transform = window.innerWidth <= 600 ? `translateY(40px)` : `translate(-50%, 40px)`;
                exchangeWindow.style.visibility = 'visible';
                exchangeBackdrop.style.transition = 'opacity 0.3s ease-in-out, visibility 0s linear';
                exchangeBackdrop.style.opacity = '1';
                exchangeBackdrop.style.visibility = 'visible';

                setTimeout(() => {
                    isAnimating = false;
                    console.log('exchangewindow.php: openExchangeWindow animation complete');
                }, 300);
            }, 100);
        };

        // Function to close the exchange window
        window.closeExchangeWindow = function () {
            if (isAnimating || !exchangeWindow.classList.contains('active')) return;
            console.log('Closing exchange window');
            isAnimating = true;

            exchangeWindow.style.transition = 'transform 0.3s ease-in-out, visibility 0s linear 0.3s';
            exchangeWindow.style.transform = window.innerWidth <= 600 ? `translateY(100%)` : `translate(-50%, 100%)`;
            exchangeBackdrop.style.transition = 'opacity 0.3s ease-in-out, visibility 0s linear 0.3s';
            exchangeBackdrop.style.opacity = '0';

            setTimeout(() => {
                exchangeWindow.classList.remove('active');
                exchangeBackdrop.classList.remove('active');
                exchangeWindow.style.visibility = 'hidden';
                exchangeBackdrop.style.visibility = 'hidden';
                // Clear inline styles to prevent accumulation
                exchangeWindow.style.transform = '';
                exchangeWindow.style.transition = '';
                exchangeBackdrop.style.opacity = '';
                exchangeBackdrop.style.visibility = '';
                exchangeOverlay.style.display = 'none';
                isAnimating = false;
                console.log('exchangewindow.php: closeExchangeWindow animation complete');
            }, 300);
        };

        // Attach event listener to the cloned button
        newExchangeBtn.addEventListener('click', () => {
            console.log('exchangewindow.php: Exchange button clicked');
            if (exchangeWindow.classList.contains('active')) {
                window.closeExchangeWindow();
            } else {
                window.openExchangeWindow();
            }
        });

        // Exit Button
        exitBtn.addEventListener('click', () => {
            window.closeExchangeWindow();
        });

        // Close on Backdrop Click
        exchangeBackdrop.addEventListener('click', () => {
            window.closeExchangeWindow();
        });

        // Handle exchange item clicks
        const exchangeItems = document.querySelectorAll('.exchange-item');
        exchangeItems.forEach(item => {
            item.addEventListener('click', () => {
                const exchangeType = item.dataset.exchangeType;
                console.log('exchangewindow.php: Exchange item clicked:', exchangeType);

                // Update active state
                exchangeItems.forEach(i => {
                    i.querySelector('.exchange-itemdot').classList.remove('active');
                    i.querySelector('.exchange-itemdot i').classList.replace('fa-circle-check', 'fa-circle');
                });
                item.querySelector('.exchange-itemdot').classList.add('active');
                item.querySelector('.exchange-itemdot i').classList.replace('fa-circle', 'fa-circle-check');

                // Navigate to exchange page (placeholder URLs)
                let url;
                if (exchangeType === 'forex') {
                    url = '#';
                } else if (exchangeType === 'crypto') {
                    url = '#';
                }

                if (url) {
                    window.closeExchangeWindow();
                    setTimeout(() => {
                        console.log('exchangewindow.php: Navigating to', url);
                        window.location.href = url;
                    }, 300);
                } else {
                    showAlert('Exchange type not configured');
                }
            });
        });

        // Touch Events for Interactive Scrolling
        exchangeWindow.addEventListener('touchstart', (e) => {
            if (isAnimating) return;
            startY = e.touches[0].clientY;
            currentY = startY;
            isDragging = true;
            exchangeWindow.style.transition = 'none';
            const currentTranslate = parseFloat(exchangeWindow.style.transform.match(/translate\(-50%,\s*([0-9.-]+)px\)/)?.[1] || exchangeWindow.style.transform.match(/translateY\(([0-9.-]+)px\)/)?.[1]) || 40;
            startY = currentY - (currentTranslate - 40);
            console.log('Touch start, startY:', startY, 'currentTranslate:', currentTranslate);
        });

        exchangeWindow.addEventListener('touchmove', (e) => {
            if (!isDragging || !exchangeWindow.classList.contains('active')) return;
            e.preventDefault();
            currentY = e.touches[0].clientY;
            const deltaY = currentY - startY;
            const translateY = Math.max(40, deltaY + 40);
            const progress = (translateY - 40) / (window.innerHeight - 40);
            exchangeBackdrop.style.opacity = Math.max(0, 1 - progress);
            exchangeWindow.style.transform = window.innerWidth <= 600 ? `translateY(${translateY}px)` : `translate(-50%, ${translateY}px)`;
            console.log('Touch move, translateY:', translateY);
        });

        exchangeWindow.addEventListener('touchend', () => {
            if (!isDragging || isAnimating) return;
            isDragging = false;
            const currentTranslate = parseFloat(exchangeWindow.style.transform.match(/translate\(-50%,\s*([0-9.-]+)px\)/)?.[1] || exchangeWindow.style.transform.match(/translateY\(([0-9.-]+)px\)/)?.[1]) || 40;
            exchangeWindow.style.transition = 'transform 0.3s ease-in-out, visibility 0s linear';

            if (currentTranslate >= (window.innerHeight - 10)) {
                window.closeExchangeWindow();
            } else {
                exchangeWindow.style.transform = window.innerWidth <= 600 ? `translateY(40px)` : `translate(-50%, 40px)`;
                exchangeWindow.style.visibility = 'visible';
                exchangeBackdrop.style.transition = 'opacity 0.3s ease-in-out';
                exchangeBackdrop.style.opacity = '1';
                exchangeBackdrop.style.visibility = 'visible';
                setTimeout(() => {
                    isAnimating = false;
                    console.log('exchangewindow.php: Touch end animation complete');
                }, 300);
            }
        });
    });
</script>