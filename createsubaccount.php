<?php
// createsubaccount.php
// No PHP logic required for the front-end component
?>

<!-- HTML for create-subaccount Window -->
<div style="display: none;" id="createsubaccountoverlay">
    <div class="create-subaccount-container">
        <div class="create-subaccount-list">
            <div class="create-subaccount-header">
                <div class="exit-btn">
                    <span><i class="fa-solid fa-xmark"></i></span>
                </div>
                <span class="create-subaccount-title">Create Sub Account</span>
                <div></div>
            </div>
            <div class="create-subaccount-wraps">
                <form id="create-subaccount-form" action="subaccount_processing.php" method="POST">
                    <div class="form-group">
                        <label for="account_name">Account Name or Nickname</label>
                        <input type="text" id="account_name" name="account_name" required placeholder="Enter account name">
                    </div>
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" required placeholder="Enter username">
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required placeholder="Enter password">
                    </div>
                    <button type="submit" class="submit-btn">Create Sub Account</button>
                </form>
            </div>
        </div>
    </div>
    <div class="create-subaccount-backdrop"></div>
</div>

<?php
    // Check if cipher_animation.php is included successfully
    if (include_once 'cipher_animation.php') {
        // If successful, include switchoverlay.php
        include_once 'switchoverlay.php';
    } else {
        // Handle the case where cipher_animation.php fails to include
        echo "Failed to include cipher_animation.php";
    }
?>

<!-- CSS for create-subaccount Window -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap');
    @import url('https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@300;400;700&display=swap');

    :root {
        --body-background: #121212;
        --create-subaccount-container-background: #1e1e1e;
        --create-subaccount-list-background: #1e1e1e;
        --create-subaccount-list-border: #37474f;
        --create-subaccount-list-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
        --create-subaccount-header-border: #37474f;
        --create-subaccount-title-color: #b0c4de;
        --form-group-label-color: #b0c4de;
        --form-group-input-border: #37474f;
        --form-group-input-background: #263238;
        --form-group-input-color: #b0c4de;
        --form-group-input-focus-border: #40c4ff;
        --form-group-input-focus-shadow: rgba(64, 196, 255, 0.3);
        --submit-btn-background: #40c4ff;
        --submit-btn-color: #ffffff;
        --submit-btn-hover-background: #4fc3f7;
        --create-subaccount-backdrop-background: rgba(0, 0, 0, 0.7);
        --exit-btn-color: #b0c4de;
    }

    :root[data-theme="light"] {
        --body-background: #ffffff;
        --create-subaccount-container-background: #ffffff;
        --create-subaccount-list-background: #ffffff;
        --create-subaccount-list-border: #dddddd;
        --create-subaccount-list-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        --create-subaccount-header-border: rgba(0, 0, 0, 0.1);
        --create-subaccount-title-color: #333333;
        --form-group-label-color: #333333;
        --form-group-input-border: #dddddd;
        --form-group-input-background: #ffffff;
        --form-group-input-color: #333333;
        --form-group-input-focus-border: #2a5298;
        --form-group-input-focus-shadow: rgba(42, 82, 152, 0.2);
        --submit-btn-background: #2a5298;
        --submit-btn-color: #ffffff;
        --submit-btn-hover-background: #1e40af;
        --create-subaccount-backdrop-background: rgba(0, 0, 0, 0.5);
        --exit-btn-color: #333333;
    }

    .create-subaccount-container {
        width: 100%;
        max-width: 500px;
        height: calc(100vh - 100px);
        display: flex;
        flex-direction: column;
        position: fixed;
        bottom: 0;
        left: 50%;
        transform: translate(-50%, 100%);
        transition: transform 0.3s ease-in-out, visibility 0s linear 0.3s;
        z-index: 1002;
        visibility: hidden;
        overflow: hidden; 
    }

    .create-subaccount-container.active {
        transform: translate(-50%, 40px);
        visibility: visible;
        transition: transform 0.3s ease-in-out, visibility 0s linear;
    }

    .create-subaccount-wraps {
        padding: 20px;
        overflow-y: auto; 
        overflow-x: hidden;
    }
    .create-subaccount-wraps::-webkit-scrollbar {
        display: none;
    }

    .create-subaccount-list {
        background: var(--create-subaccount-list-background);
        padding: 10px;
        border-radius: 8px;
        box-shadow: var(--create-subaccount-list-shadow);
        border-top-left-radius: 10px;
        border-top-right-radius: 10px;
        height: 100%;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        border: 1px solid var(--create-subaccount-list-border);
        margin-bottom: 20px;
    }

    .create-subaccount-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px;
        border-bottom: 1px solid var(--create-subaccount-header-border);
        touch-action: none;
    }

    .create-subaccount-title {
        font-size: 18px;
        font-weight: 600;
        color: var(--create-subaccount-title-color);
        font-family: 'Roboto Mono', monospace;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        display: block;
        font-size: 14px;
        font-weight: 500;
        color: var(--form-group-label-color);
        margin-bottom: 5px;
    }

    .form-group input[type="text"],
    .form-group input[type="password"] {
        width: 100%;
        padding: 10px;
        border: 1px solid var(--form-group-input-border);
        border-radius: 5px;
        font-size: 14px;
        color: var(--form-group-input-color);
        background: var(--form-group-input-background);
    }

    .form-group input:focus {
        border-color: var(--form-group-input-focus-border);
        box-shadow: 0 0 5px var(--form-group-input-focus-shadow);
        outline: none;
    }

    .submit-btn {
        width: 100%;
        padding: 10px;
        background: var(--submit-btn-background);
        color: var(--submit-btn-color);
        border: none;
        border-radius: 5px;
        font-size: 16px;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.3s ease, transform 0.2s ease;
    }

    .submit-btn:hover {
        background: var(--submit-btn-hover-background);
        transform: translateY(-2px);
    }

    .submit-btn:active {
        transform: scale(0.98);
    }

    .create-subaccount-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100vh;
        background: var(--create-subaccount-backdrop-background);
        z-index: 1001;
        visibility: hidden;
        opacity: 0;
        transition: opacity 0.3s ease-in-out, visibility 0s linear 0.3s;
    }

    .create-subaccount-backdrop.active {
        visibility: visible;
        opacity: 1;
        transition: opacity 0.3s ease-in-out, visibility 0s linear;
    }

    .exit-btn {
        display: none;
        cursor: pointer;
        color: var(--exit-btn-color);
    }

    .exit-btn i {
        font-size: 18px;
    }

    @media screen and (max-width: 600px) {
        .create-subaccount-container {
            width: 100%;
            max-width: none;
            height: calc(100vh - 80px);
            left: 0;
            transform: translateY(100%);
            transition: transform 0.3s ease-in-out, visibility 0s linear 0.3s;
            margin: 0;
            z-index: 1002;
            visibility: hidden;
            overflow: hidden; 
        }
        .create-subaccount-wraps {
            overflow-y: auto; 
            overflow-x: hidden;
        }

        .create-subaccount-header {
            display: flex;
            justify-content: center;
            align-items: center;
            touch-action: none;
            border-bottom: 1px solid var(--create-subaccount-header-border);
        }

        .create-subaccount-title {
            color: var(--create-subaccount-title-color);
        }

        .exit-btn {
            display: none;
        }

        .create-subaccount-container.active {
            transform: translateY(40px);
            visibility: visible;
            transition: transform 0.3s ease-in-out, visibility 0s linear;
        }

        .create-subaccount-list {
            background: var(--create-subaccount-list-background);
            border: 1px solid var(--create-subaccount-list-border);
            box-shadow: var(--create-subaccount-list-shadow);
        }

        .form-group label {
            color: var(--form-group-label-color);
        }

        .form-group input[type="text"],
        .form-group input[type="password"] {
            border: 1px solid var(--form-group-input-border);
            color: var(--form-group-input-color);
            background: var(--form-group-input-background);
        }

        .submit-btn {
            background: var(--submit-btn-background);
        }

        .submit-btn:hover {
            background: var(--submit-btn-hover-background);
        }

        .create-subaccount-backdrop {
            background: var(--create-subaccount-backdrop-background);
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
        if (window.createSubaccountInitialized) {
            console.log('createsubaccount.php: Script already initialized, skipping');
            return;
        }
        window.createSubaccountInitialized = true;

        // Log to confirm script execution
        console.log('createsubaccount.php: Script loaded');

        // Select DOM elements
        const menuSwitchOverlay = document.getElementById("createsubaccountoverlay");
        const createSubaccountWindow = document.querySelector('.create-subaccount-container');
        const createSubaccountBackdrop = document.querySelector('.create-subaccount-backdrop');
        const exitBtn = document.querySelector('.create-subaccount-container .exit-btn');
        const mainContainer = document.querySelector('.main-container');
        const form = document.querySelector('#create-subaccount-form');
        const createSubaccountOverlay = document.getElementById('switchOverlay');
        const createSubaccountProfile = document.getElementById('switchProfile');
        const createSubaccountNote = document.getElementById('switchNote');
        const createSubaccountBtn = document.querySelector('.switch-account-item.create-sub-account');

        // Ensure create subaccount overlay is hidden on load
        menuSwitchOverlay.style.display = 'none';
        createSubaccountWindow.classList.remove('active');
        createSubaccountBackdrop.classList.remove('active');

        // Log found elements for debugging
        console.log('createsubaccount.php: Elements found:', {
            menuSwitchOverlay: !!menuSwitchOverlay,
            createSubaccountWindow: !!createSubaccountWindow,
            createSubaccountBackdrop: !!createSubaccountBackdrop,
            exitBtn: !!exitBtn,
            mainContainer: !!mainContainer,
            form: !!form,
            createSubaccountOverlay: !!createSubaccountOverlay,
            createSubaccountProfile: !!createSubaccountProfile,
            createSubaccountNote: !!createSubaccountNote,
            createSubaccountBtn: !!createSubaccountBtn
        });

        // Check if all required elements exist
        if (!menuSwitchOverlay || !createSubaccountWindow || !createSubaccountBackdrop || !exitBtn || !mainContainer || !form || !createSubaccountOverlay || !createSubaccountProfile || !createSubaccountNote || !createSubaccountBtn) {
            console.error('One or more elements not found:', {
                menuSwitchOverlay,
                createSubaccountWindow,
                createSubaccountBackdrop,
                exitBtn,
                mainContainer,
                form,
                createSubaccountOverlay,
                createSubaccountProfile,
                createSubaccountNote,
                createSubaccountBtn
            });
            showAlert('Error: Missing required elements');
            return;
        }

        // Initialize state variables
        let startY = 0;
        let currentY = 0;
        let isDragging = false;
        let isAnimating = false;
        let lastTouchTime = 0;
        let lastTouchY = 0;

        // Clone button to prevent duplicate event listeners
        const newCreateSubaccountBtn = createSubaccountBtn.cloneNode(true);
        createSubaccountBtn.parentNode.replaceChild(newCreateSubaccountBtn, createSubaccountBtn);

        // Function to open the create-subaccount window
        window.openCreateSubaccountWindow = function () {
            console.log('createsubaccount.php: openCreateSubaccountWindow called');
            menuSwitchOverlay.style.display = 'block';
            setTimeout(() => {
                if (isAnimating || createSubaccountWindow.classList.contains('active')) return;
                console.log('Opening create-subaccount window');
                isAnimating = true;

                // Reset styles to ensure clean state
                createSubaccountWindow.style.transform = window.innerWidth <= 600 ? `translateY(100%)` : `translate(-50%, 100%)`;
                createSubaccountWindow.style.visibility = 'hidden';
                createSubaccountBackdrop.style.opacity = '0';
                createSubaccountBackdrop.style.visibility = 'hidden';

                // Apply new styles
                createSubaccountWindow.classList.add('active');
                createSubaccountBackdrop.classList.add('active');
                createSubaccountWindow.style.transition = 'transform 0.3s ease-in-out, visibility 0s linear';
                createSubaccountWindow.style.transform = window.innerWidth <= 600 ? `translateY(40px)` : `translate(-50%, 40px)`;
                createSubaccountWindow.style.visibility = 'visible';
                createSubaccountBackdrop.style.transition = 'opacity 0.3s ease-in-out, visibility 0s linear';
                createSubaccountBackdrop.style.opacity = '1';
                createSubaccountBackdrop.style.visibility = 'visible';

                setTimeout(() => {
                    isAnimating = false;
                    console.log('createsubaccount.php: openCreateSubaccountWindow animation complete');
                }, 300);
            }, 100);
        };

        // Function to close the create-subaccount window
        window.closeCreateSubaccountWindow = function () {
            if (isAnimating || !createSubaccountWindow.classList.contains('active')) return;
            console.log('Closing create-subaccount window');
            isAnimating = true;

            createSubaccountWindow.style.transition = 'transform 0.3s ease-in-out, visibility 0s linear 0.3s';
            createSubaccountWindow.style.transform = window.innerWidth <= 600 ? `translateY(100%)` : `translate(-50%, 100%)`;
            createSubaccountBackdrop.style.transition = 'opacity 0.3s ease-in-out, visibility 0s linear 0.3s';
            createSubaccountBackdrop.style.opacity = '0';

            setTimeout(() => {
                createSubaccountWindow.classList.remove('active');
                createSubaccountBackdrop.classList.remove('active');
                createSubaccountWindow.style.visibility = 'hidden';
                createSubaccountBackdrop.style.visibility = 'hidden';
                // Clear inline styles to prevent accumulation
                createSubaccountWindow.style.transform = '';
                createSubaccountWindow.style.transition = '';
                createSubaccountBackdrop.style.opacity = '';
                createSubaccountBackdrop.style.visibility = '';
                menuSwitchOverlay.style.display = 'none';
                isAnimating = false;
                console.log('createsubaccount.php: closeCreateSubaccountWindow animation complete');
            }, 300);
        };

        // Attach event listener to the cloned button
        newCreateSubaccountBtn.addEventListener('click', () => {
            console.log('createsubaccount.php: Create sub account button clicked');
            window.closeSwitchAccountWindow();
            window.openCreateSubaccountWindow();
        });

        // Exit Button
        exitBtn.addEventListener('click', () => {
            window.closeCreateSubaccountWindow();
        });

        // Close on Backdrop Click
        createSubaccountBackdrop.addEventListener('click', () => {
            window.closeCreateSubaccountWindow();
        });

        // Function to switch to the newly created subaccount
        function switchToNewSubaccount(subaccountId, accountName, initials) {
            createSubaccountOverlay.style.display = 'none';
            fetch('switch_subaccount.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `subaccount_id=${subaccountId}`
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    console.log('createsubaccount.php: Redirecting to index.php after successful switch');
                    location.href = 'index.php';
                } else {
                    console.error('createsubaccount.php: Error switching account:', data.error);
                    showAlert(data.error || 'Error switching to new subaccount');
                }
            })
            .catch(error => {
                console.error('createsubaccount.php: Fetch error:', error);
                showAlert('Error switching to new subaccount: ' + error.message);
            });
        }

        // Handle form submission
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(form);
            const accountName = formData.get('account_name');
            const username = formData.get('username');
            const password = formData.get('password');

            // Client-side validation
            if (!accountName || accountName.length < 3 || accountName.length > 100) {
                showAlert('Account name must be 3-100 characters');
                return;
            }
            if (!username || !/^[a-zA-Z0-9_]{3,50}$/.test(username)) {
                showAlert('Username must be 3-50 characters, alphanumeric with underscores only');
                return;
            }
            if (!password || password.length < 8) {
                showAlert('Password must be at least 8 characters');
                return;
            }

            const initials = accountName.length >= 2 ? accountName.substring(0, 2).toUpperCase() : accountName.substring(0, 1).toUpperCase() + accountName.substring(0, 1).toUpperCase();

            fetch('subaccount_processing.php', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    return response.text().then(text => {
                        throw new Error(`HTTP error! Status: ${response.status}, Response: ${text}`);
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    window.closeCreateSubaccountWindow();
                    showAlert(data.message || 'Subaccount created successfully');
                    createSubaccountProfile.textContent = initials;
                    createSubaccountNote.textContent = `Creating ${accountName} account`;
                    createSubaccountOverlay.style.display = 'flex';
                    setTimeout(() => {
                        if (data.subaccount_id) {
                            switchToNewSubaccount(data.subaccount_id, accountName, initials);
                        } else {
                            showAlert('Error: Subaccount ID not returned');
                            setTimeout(() => {
                                location.href = 'index.php';
                            }, 1000);
                        }
                    }, 2000);
                } else {
                    showAlert(data.error || 'Error creating subaccount');
                }
            })
            .catch(error => {
                console.error('createsubaccount.php: Fetch error:', error);
                showAlert('Error creating subaccount: ' + error.message);
            });
        });

        // Touch Events for Interactive Scrolling
        createSubaccountWindow.addEventListener('touchstart', (e) => {
            if (isAnimating) return;
            startY = e.touches[0].clientY;
            currentY = startY;
            lastTouchY = startY;
            lastTouchTime = Date.now();
            isDragging = true;
            createSubaccountWindow.style.transition = 'none';
            const currentTranslate = parseFloat(createSubaccountWindow.style.transform.match(/translate\(-50%,\s*([0-9.-]+)px\)/)?.[1] || createSubaccountWindow.style.transform.match(/translateY\(([0-9.-]+)px\)/)?.[1]) || 40;
            startY = currentY - (currentTranslate - 40);
            console.log('Touch start, startY:', startY, 'currentTranslate:', currentTranslate);
        });

        createSubaccountWindow.addEventListener('touchmove', (e) => {
            if (!isDragging || !createSubaccountWindow.classList.contains('active')) return;
            e.preventDefault();
            currentY = e.touches[0].clientY;
            const deltaY = currentY - startY;
            const windowHeight = createSubaccountWindow.offsetHeight;
            const maxTranslate = window.innerHeight;
            const translateY = Math.max(40, deltaY + 40);

            const progress = (translateY - 40) / (maxTranslate - 40);
            createSubaccountBackdrop.style.opacity = Math.max(0, 1 - progress);
            createSubaccountWindow.style.transform = window.innerWidth <= 600 ? `translateY(${translateY}px)` : `translate(-50%, ${translateY}px)`;
            console.log('Touch move, translateY:', translateY);

            const currentTime = Date.now();
            const timeDelta = currentTime - lastTouchTime;
            if (timeDelta > 0) {
                const velocity = (currentY - lastTouchY) / timeDelta;
                lastTouchY = currentY;
                lastTouchTime = currentTime;
                createSubaccountWindow.dataset.velocity = velocity;
            }
        });

        createSubaccountWindow.addEventListener('touchend', () => {
            if (!isDragging || isAnimating) return;
            isDragging = false;
            const velocity = parseFloat(createSubaccountWindow.dataset.velocity) || 0;
            const currentTranslate = parseFloat(createSubaccountWindow.style.transform.match(/translate\(-50%,\s*([0-9.-]+)px\)/)?.[1] || createSubaccountWindow.style.transform.match(/translateY\(([0-9.-]+)px\)/)?.[1]) || 40;
            const windowHeight = createSubaccountWindow.offsetHeight;
            const maxTranslate = window.innerHeight;
            createSubaccountWindow.style.transition = 'transform 0.3s ease-in-out, visibility 0s linear';

            const bottomThreshold = maxTranslate - 10;
            const velocityThreshold = 0.5;

            if (currentTranslate >= bottomThreshold || velocity > velocityThreshold) {
                window.closeCreateSubaccountWindow();
            } else {
                createSubaccountWindow.style.transform = window.innerWidth <= 600 ? `translateY(40px)` : `translate(-50%, 40px)`;
                createSubaccountWindow.style.visibility = 'visible';
                createSubaccountBackdrop.style.transition = 'opacity 0.3s ease-in-out';
                createSubaccountBackdrop.style.opacity = '1';
                createSubaccountBackdrop.style.visibility = 'visible';
                setTimeout(() => {
                    isAnimating = false;
                    console.log('createsubaccount.php: Touch end animation complete');
                }, 300);
                console.log('Touch end, resetting to active position');
            }
        });
    });
</script>