<?php
// switchaccount.php
require_once 'session.php'; 

// Log initial state
error_log("switchaccount.php: Starting - user_id: " . ($_SESSION['user_id'] ?? 'unset') . 
          ", email: " . ($_SESSION['email'] ?? 'unset') . 
          ", username: " . ($_SESSION['username'] ?? 'unset') . 
          ", subaccount_id: " . ($_SESSION['subaccount_id'] ?? 'unset'));

// Verify user session and timeout
try {
    error_log("switchaccount.php: Checking session timeout");
    checkSessionTimeout();
    error_log("switchaccount.php: Verifying user session");
    if (!verifyUserSession()) {
        error_log("switchaccount.php: Session verification failed");
        $_SESSION['error'] = 'Invalid session. Please log in again.';
        echo "<script>showAlert('Invalid session. Please log in again.'); location.href='errorlog.php';</script>";
        exit;
    }
} catch (Exception $e) {
    error_log("switchaccount.php: Session error: " . $e->getMessage());
    $_SESSION['error'] = 'Session error: ' . $e->getMessage();
    echo "<script>showAlert('Session error: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "'); location.href='errorlog.php';</script>";
    exit;
}

// Initialize PDO connection
try {
    $pdo = connectToDatabase();
    error_log("switchaccount.php: Database connection successful");
} catch (PDOException $e) {
    error_log("switchaccount.php: Database connection error: " . $e->getMessage());
    echo "<script>showAlert('Database connection error. Please try again.');</script>";
    exit;
}

// Check if subaccounts table exists
$subaccounts = [];
try {
    $stmt = $pdo->query("SHOW TABLES LIKE 'subaccounts'");
    if ($stmt->rowCount() > 0) {
        // Fetch subaccounts for the user
        $stmt = $pdo->prepare("SELECT subaccount_id, username, account_name FROM subaccounts WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $subaccounts = $stmt->fetchAll(PDO::FETCH_ASSOC);
        error_log("switchaccount.php: Fetched " . count($subaccounts) . " subaccounts for user_id: {$_SESSION['user_id']}");
    } else {
        error_log("switchaccount.php: subaccounts table does not exist");
        echo "<script>showAlert('Server error: Subaccounts table not found.');</script>";
        exit;
    }
} catch (PDOException $e) {
    error_log("switchaccount.php: Error checking subaccounts table: " . $e->getMessage());
    echo "<script>showAlert('Database error: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "');</script>";
    exit;
}

// Get user initials for main account
$initials = strtoupper(substr($_SESSION['username'], 0, 2));
?>

<!-- HTML for switch-account Window -->
<div style="display: none;" id="menuswitchaccountoverlay">
    <div class="switch-account-container">
        <div class="switch-account-list">
            <div class="switch-account-header">
                <div class="exit-btn">
                    <span><i class="fa-solid fa-xmark"></i></span>
                </div>
                <i class="fa-solid fa-minus"></i>
                <div></div>
            </div>
            <div class="switch-account-wraps">
                <!-- Main account -->
                <div class="switch-account-item <?php echo !isset($_SESSION['subaccount_id']) ? 'active' : ''; ?>" data-subaccount-id="0" data-account-name="<?php echo htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?>" data-initials="<?php echo htmlspecialchars($initials, ENT_QUOTES, 'UTF-8'); ?>">
                    <p class="profile-p"><?php echo htmlspecialchars($initials, ENT_QUOTES, 'UTF-8'); ?></p>
                    <div class="switch-account-itemname">
                        <span class="menu-text"><?php echo htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                    <div class="switch-account-itemdot <?php echo !isset($_SESSION['subaccount_id']) ? 'active' : ''; ?>">
                        <i class="<?php echo !isset($_SESSION['subaccount_id']) ? 'fa-solid fa-circle-check' : 'fa-regular fa-circle'; ?>"></i>
                    </div>
                </div>
                <!-- Subaccounts -->
                <?php if (!empty($subaccounts)): ?>
                    <?php foreach ($subaccounts as $subaccount): ?>
                        <div class="switch-account-item <?php echo isset($_SESSION['subaccount_id']) && $_SESSION['subaccount_id'] == $subaccount['subaccount_id'] ? 'active' : ''; ?>" data-subaccount-id="<?php echo htmlspecialchars($subaccount['subaccount_id'], ENT_QUOTES, 'UTF-8'); ?>" data-account-name="<?php echo htmlspecialchars($subaccount['account_name'], ENT_QUOTES, 'UTF-8'); ?>" data-initials="<?php echo htmlspecialchars(strtoupper(substr($subaccount['account_name'], 0, 2)), ENT_QUOTES, 'UTF-8'); ?>">
                            <p class="profile-p"><?php echo strtoupper(substr($subaccount['account_name'], 0, 2)); ?></p>
                            <div class="switch-account-itemname">
                                <span class="menu-text"><?php echo htmlspecialchars($subaccount['account_name'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <div class="switch-account-type"><?php echo htmlspecialchars($subaccount['username'], ENT_QUOTES, 'UTF-8'); ?></div>
                            </div>
                            <div class="switch-account-itemdot <?php echo isset($_SESSION['subaccount_id']) && $_SESSION['subaccount_id'] == $subaccount['subaccount_id'] ? 'active' : ''; ?>">
                                <i class="<?php echo isset($_SESSION['subaccount_id']) && $_SESSION['subaccount_id'] == $subaccount['subaccount_id'] ? 'fa-solid fa-circle-check' : 'fa-regular fa-circle'; ?>"></i>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                <div class="switch-account-item create-sub-account">
                    <p class="switch-account-icon"><i class="fa-solid fa-plus"></i></p>
                    <div class="switch-account-itemname">
                        <span class="switch-account-name">Create sub account</span>
                        <div class="switch-account-type">Create up to 10 sub accounts</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="switch-account-backdrop"></div>
</div>

<?php include_once 'switchoverlay.php';?>

<!-- CSS for switch-account Window -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap');
    @import url('https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@300;400;700&display=swap');

    :root {
        --switch-account-container-background: #1e1e1e;
        --switch-account-list-background: #1e1e1e;
        --switch-account-list-border: #37474f;
        --switch-account-list-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
        --switch-account-header-border: #37474f;
        --switch-account-header-icon-color: #b0c4de;
        --switch-account-item-background: #263238;
        --switch-account-item-color: #b0c4de;
        --switch-account-item-border: #37474f;
        --switch-account-item-hover-background: #37474f;
        --switch-account-itemdot-icon-color: #40c4ff;
        --switch-account-name-color: #4fc3f7;
        --switch-account-type-color: #78909c;
        --switch-account-icon-background: rgba(64, 196, 255, 0.2);
        --switch-account-icon-color: #40c4ff;
        --switch-account-backdrop-background: rgba(0, 0, 0, 0.7);
        --exit-btn-color: #b0c4de;
        --profile-p-background: #40c4ff;
        --profile-p-color: #ffffff;
        --menu-text-color: #b0c4de;
    }

    :root[data-theme="light"] {
        --switch-account-container-background: #ffffff;
        --switch-account-list-background: #ffffff;
        --switch-account-list-border: #d4d4d4;
        --switch-account-list-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        --switch-account-header-border: rgba(0, 0, 0, 0.1);
        --switch-account-header-icon-color: #333333;
        --switch-account-item-background: #ffffff;
        --switch-account-item-color: #333333;
        --switch-account-item-border: #d4d4d4;
        --switch-account-item-hover-background: #d6e4ff;
        --switch-account-itemdot-icon-color: #2a5298;
        --switch-account-name-color: #1e40af;
        --switch-account-type-color: #666666;
        --switch-account-icon-background: rgba(0, 81, 255, 0.1);
        --switch-account-icon-color: #2a5298;
        --switch-account-backdrop-background: rgba(0, 0, 0, 0.5);
        --exit-btn-color: #333333;
        --profile-p-background: #4b6cb7;
        --profile-p-color: #ffffff;
        --menu-text-color: #333333;
    }

    * {
        font-family: 'Poppins', sans-serif;
        padding: 0;
        margin: 0;
        box-sizing: border-box;
    }

    .switch-account-container {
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
        z-index: 1001;
        visibility: hidden;
        overflow: hidden; 
    }

    .switch-account-container.active {
        transform: translate(-50%, 40px);
        visibility: visible;
        transition: transform 0.3s ease-in-out, visibility 0s linear;
    }

    .switch-account-wraps {
        border: 1px solid var(--switch-account-list-border);
        border-radius: 10px;
        padding: 0px 10px;
        overflow-y: auto;
        flex-grow: 1;
        max-height: calc(100% - 60px);
        scrollbar-width: none;
        -ms-overflow-style: none;
        background: var(--switch-account-list-background);
        overflow-y: auto; 
        overflow-x: hidden; 
    }

    .switch-account-wraps::-webkit-scrollbar {
        display: none;
    }

    .switch-account-list {
        background: var(--switch-account-list-background);
        padding: 10px;
        border-radius: 8px;
        box-shadow: var(--switch-account-list-shadow);
        border-top-left-radius: 10px;
        border-top-right-radius: 10px;
        height: 100%;
        display: flex;
        flex-direction: column;
        border: 1px solid var(--switch-account-list-border);
    }

    .switch-account-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px;
        border-bottom: 1px solid var(--switch-account-header-border);
        touch-action: none;
    }

    .switch-account-header i.fa-minus {
        font-size: 24px;
        color: var(--switch-account-header-icon-color);
        transform: scaleX(2);
        display: inline-block;
    }

    .switch-account-item {
        display: flex;
        align-items: center;
        padding: 25px 10px;
        border-bottom: 1px solid var(--switch-account-item-border);
        margin-top: 10px;
        margin-bottom: 10px;
        transition: background 0.3s ease, transform 0.2s ease;
        cursor: pointer;
        background: var(--switch-account-item-background);
        color: var(--switch-account-item-color);
    }

    .switch-account-item:hover {
        background: var(--switch-account-item-hover-background);
        transform: translateX(5px);
    }

    .switch-account-item:active {
        transform: scale(0.98);
    }

    .switch-account-item.create-sub-account {
        cursor: pointer;
    }

    .switch-account-item.create-sub-account:hover {
        background: var(--switch-account-item-hover-background);
        transform: translateX(5px);
    }

    .switch-account-item.create-sub-account:active {
        transform: scale(0.98);
    }

    .switch-account-itemname {
        margin: 0 10px;
        flex-grow: 1;
    }

    .switch-account-itemdot {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        width: 30px;
    }

    .switch-account-itemdot .fa-circle-check,
    .switch-account-itemdot .fa-circle {
        color: var(--switch-account-itemdot-icon-color);
        font-size: 15px;
    }

    .switch-account-name {
        font-weight: bold;
        color: var(--switch-account-name-color);
    }

    .switch-account-type {
        color: var(--switch-account-type-color);
        font-size: 12px;
    }

    .switch-account-icon {
        font-size: 24px;
        margin-right: 10px;
        width: 30px;
        height: 30px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 50%;
        background: var(--switch-account-icon-background);
        color: var(--switch-account-icon-color);
    }

    .switch-account-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100vh;
        background: var(--switch-account-backdrop-background);
        z-index: 1000;
        visibility: hidden;
        opacity: 0;
        transition: opacity 0.3s ease-in-out, visibility 0s linear 0.3s;
    }

    .switch-account-backdrop.active {
        visibility: visible;
        opacity: 1;
        transition: opacity 0.3s ease-in-out, visibility 0s linear;
    }

    .exit-btn {
        display: none;
        color: var(--exit-btn-color);
    }

    .exit-btn i {
        font-size: 18px;
    }

    .profile-p {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        margin-right: 15px;
        font-size: 20px;
        font-weight: 700;
        color: var(--profile-p-color);
        background: var(--profile-p-background);
        position: relative;
        font-family: 'Roboto Mono', monospace;
    }

    .menu-text {
        color: var(--menu-text-color);
        font-weight: 600;
    }

    @media screen and (max-width: 600px) {
        .switch-account-container {
            width: 100%;
            max-width: none;
            height: calc(100vh - 80px);
            left: 0;
            transform: translateY(100%);
            transition: transform 0.3s ease-in-out, visibility 0s linear 0.3s;
            margin: 0;
            z-index: 1001;
            overflow: hidden; 
        }

        .switch-account-wraps {
            background: var(--switch-account-list-background);
            border: 1px solid var(--switch-account-list-border);
            overflow-y: auto; /* Enable vertical scrolling */
            overflow-x: hidden; 
        }

        .switch-account-header {
            display: flex;
            justify-content: center;
            align-items: center;
            touch-action: none;
            border-bottom: 1px solid var(--switch-account-header-border);
        }

        .switch-account-list {
            background: var(--switch-account-list-background);
            border: 1px solid var(--switch-account-list-border);
            box-shadow: var(--switch-account-list-shadow);
        }

        .switch-account-item {
            background: var(--switch-account-item-background);
            color: var(--switch-account-item-color);
            border-bottom: 1px solid var(--switch-account-item-border);
        }

        .switch-account-item:hover {
            background: var(--switch-account-item-hover-background);
        }

        .switch-account-itemdot .fa-circle-check,
        .switch-account-itemdot .fa-circle {
            color: var(--switch-account-itemdot-icon-color);
        }

        .switch-account-name {
            color: var(--switch-account-name-color);
        }

        .switch-account-type {
            color: var(--switch-account-type-color);
        }

        .switch-account-icon {
            background: var(--switch-account-icon-background);
            color: var(--switch-account-icon-color);
        }

        .exit-btn {
            display: none;
        }

        .switch-account-container.active {
            transform: translateY(40px);
            visibility: visible;
            transition: transform 0.3s ease-in-out, visibility 0s linear;
        }

        .switch-account-backdrop {
            background: var(--switch-account-backdrop-background);
        }

        .profile-p {
            width: 40px;
            height: 40px;
            font-size: 16px;
            background: var(--profile-p-background);
        }

        .menu-text {
            color: var(--menu-text-color);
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
        if (window.switchAccountInitialized) {
            console.log('switchaccount.php: Script already initialized, skipping');
            return;
        }
        window.switchAccountInitialized = true;

        // Log to confirm script execution
        console.log('switchaccount.php: Script loaded');

        // Select DOM elements
        const menuSwitchOverlay = document.getElementById("menuswitchaccountoverlay");
        const switchAccountBtn = document.querySelector('.switch-account-div button[onclick="openSwitchAccountWindow()"]');
        const switchAccountWindow = document.querySelector('.switch-account-container');
        const switchAccountBackdrop = document.querySelector('.switch-account-backdrop');
        const exitBtn = document.querySelector('.exit-btn');
        const mainContainer = document.querySelector('.main-container');
        const createSubAccountItem = document.querySelector('.switch-account-item.create-sub-account');

        // Ensure switch account overlay is hidden on load
        menuSwitchOverlay.style.display = 'none';
        switchAccountWindow.classList.remove('active');
        switchAccountBackdrop.classList.remove('active');

        // Log found elements for debugging
        console.log('switchaccount.php: Elements found:', {
            switchAccountBtn: !!switchAccountBtn,
            switchAccountWindow: !!switchAccountWindow,
            switchAccountBackdrop: !!switchAccountBackdrop,
            exitBtn: !!exitBtn,
            mainContainer: !!mainContainer,
            createSubAccountItem: !!createSubAccountItem
        });

        // Check if all required elements exist
        if (!switchAccountBtn || !switchAccountWindow || !switchAccountBackdrop || !exitBtn || !mainContainer || !createSubAccountItem) {
            console.error('One or more elements not found:', {
                switchAccountBtn,
                switchAccountWindow,
                switchAccountBackdrop,
                exitBtn,
                mainContainer,
                createSubAccountItem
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
        const newSwitchAccountBtn = switchAccountBtn.cloneNode(true);
        switchAccountBtn.parentNode.replaceChild(newSwitchAccountBtn, switchAccountBtn);

        // Function to open the switch-account window
        window.openSwitchAccountWindow = function () {
            console.log('switchaccount.php: openSwitchAccountWindow called');
            menuSwitchOverlay.style.display = 'block';
            setTimeout(() => {
                if (isAnimating || switchAccountWindow.classList.contains('active')) return;
                console.log('Opening switch-account window');
                isAnimating = true;

                // Reset styles to ensure clean state
                switchAccountWindow.style.transform = window.innerWidth <= 600 ? `translateY(100%)` : `translate(-50%, 100%)`;
                switchAccountWindow.style.visibility = 'hidden';
                switchAccountBackdrop.style.opacity = '0';
                switchAccountBackdrop.style.visibility = 'hidden';

                // Apply new styles
                switchAccountWindow.classList.add('active');
                switchAccountBackdrop.classList.add('active');
                switchAccountWindow.style.transition = 'transform 0.3s ease-in-out, visibility 0s linear';
                switchAccountWindow.style.transform = window.innerWidth <= 600 ? `translateY(40px)` : `translate(-50%, 40px)`;
                switchAccountWindow.style.visibility = 'visible';
                switchAccountBackdrop.style.transition = 'opacity 0.3s ease-in-out, visibility 0s linear';
                switchAccountBackdrop.style.opacity = '1';
                switchAccountBackdrop.style.visibility = 'visible';

                setTimeout(() => {
                    isAnimating = false;
                    console.log('switchaccount.php: openSwitchAccountWindow animation complete');
                }, 300);
            }, 100);
        };

        // Function to close the switch-account window
        window.closeSwitchAccountWindow = function () {
            if (isAnimating || !switchAccountWindow.classList.contains('active')) return;
            console.log('Closing switch-account window');
            isAnimating = true;

            switchAccountWindow.style.transition = 'transform 0.3s ease-in-out, visibility 0s linear 0.3s';
            switchAccountWindow.style.transform = window.innerWidth <= 600 ? `translateY(100%)` : `translate(-50%, 100%)`;
            switchAccountBackdrop.style.transition = 'opacity 0.3s ease-in-out, visibility 0s linear 0.3s';
            switchAccountBackdrop.style.opacity = '0';

            setTimeout(() => {
                switchAccountWindow.classList.remove('active');
                switchAccountBackdrop.classList.remove('active');
                switchAccountWindow.style.visibility = 'hidden';
                switchAccountBackdrop.style.visibility = 'hidden';
                // Clear inline styles to prevent accumulation
                switchAccountWindow.style.transform = '';
                switchAccountWindow.style.transition = '';
                switchAccountBackdrop.style.opacity = '';
                switchAccountBackdrop.style.visibility = '';
                menuSwitchOverlay.style.display = 'none';
                isAnimating = false;
                console.log('switchaccount.php: closeSwitchAccountWindow animation complete');
            }, 300);
        };

        // Attach event listener to the cloned button
        newSwitchAccountBtn.addEventListener('click', () => {
            console.log('switchaccount.php: Chevron down button clicked');
            if (switchAccountWindow.classList.contains('active')) {
                window.closeSwitchAccountWindow();
            } else {
                window.openSwitchAccountWindow();
            }
        });

        // Exit Button
        exitBtn.addEventListener('click', () => {
            window.closeSwitchAccountWindow();
        });

        // Close on Backdrop Click
        switchAccountBackdrop.addEventListener('click', () => {
            window.closeSwitchAccountWindow();
        });

        // Handle click on "Create sub account" item
        createSubAccountItem.addEventListener('click', () => {
            console.log('Create sub account clicked');
            window.closeSwitchAccountWindow();
            window.openCreateSubaccountWindow();
        });

        // Handle subaccount switching
        const switchAccountItems = document.querySelectorAll('.switch-account-item:not(.create-sub-account)');
        switchAccountItems.forEach(item => {
            item.addEventListener('click', () => {
                const subaccountId = item.dataset.subaccountId;
                const accountName = item.dataset.accountName;
                const initials = item.dataset.initials;
                switchAccount(subaccountId, accountName, initials);
            });
        });

        // Function to handle account switching with overlay
        function switchAccount(subaccountId, accountName, initials) {
            const overlay = document.getElementById('switchOverlay');
            const switchProfile = document.getElementById('switchProfile');
            const switchNote = document.getElementById('switchNote');

            if (!overlay || !switchProfile || !switchNote) {
                console.error('switchaccount.php: Missing overlay elements', { overlay, switchProfile, switchNote });
                showAlert('Error: Overlay elements not found');
                return;
            }

            switchProfile.textContent = initials;
            switchNote.textContent = `Switching to ${accountName}`;
            overlay.style.display = 'flex';

            fetch('switch_subaccount.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `subaccount_id=${subaccountId}`
            })
            .then(response => response.json())
            .then(data => {
                setTimeout(() => {
                    overlay.style.display = 'none';
                    if (data.success) {
                        console.log('switchaccount.php: Redirecting to index.php after 3 seconds');
                        location.href = 'index.php';
                    } else {
                        console.error('switchaccount.php: Error switching account:', data.error);
                        showAlert(data.error || 'Error switching account');
                    }
                }, 2000);
            })
            .catch(error => {
                console.error('switchaccount.php: Fetch error:', error);
                setTimeout(() => {
                    overlay.style.display = 'none';
                    showAlert('Error switching account');
                }, 2000);
            });
        }

        // Touch Events for Interactive Scrolling
        switchAccountWindow.addEventListener('touchstart', (e) => {
            if (isAnimating) return;
            startY = e.touches[0].clientY;
            currentY = startY;
            lastTouchY = startY;
            lastTouchTime = Date.now();
            isDragging = true;
            switchAccountWindow.style.transition = 'none';
            const currentTranslate = parseFloat(switchAccountWindow.style.transform.match(/translate\(-50%,\s*([0-9.-]+)px\)/)?.[1] || switchAccountWindow.style.transform.match(/translateY\(([0-9.-]+)px\)/)?.[1]) || 40;
            startY = currentY - (currentTranslate - 40);
            console.log('Touch start, startY:', startY, 'currentTranslate:', currentTranslate);
        });

        switchAccountWindow.addEventListener('touchmove', (e) => {
            if (!isDragging || !switchAccountWindow.classList.contains('active')) return;
            e.preventDefault();
            currentY = e.touches[0].clientY;
            const deltaY = currentY - startY;
            const windowHeight = switchAccountWindow.offsetHeight;
            const maxTranslate = window.innerHeight;
            const translateY = Math.max(40, deltaY + 40);

            const progress = (translateY - 40) / (maxTranslate - 40);
            switchAccountBackdrop.style.opacity = Math.max(0, 1 - progress);
            switchAccountWindow.style.transform = window.innerWidth <= 600 ? `translateY(${translateY}px)` : `translate(-50%, ${translateY}px)`;
            console.log('Touch move, translateY:', translateY);

            const currentTime = Date.now();
            const timeDelta = currentTime - lastTouchTime;
            if (timeDelta > 0) {
                const velocity = (currentY - lastTouchY) / timeDelta;
                lastTouchY = currentY;
                lastTouchTime = currentTime;
                switchAccountWindow.dataset.velocity = velocity;
            }
        });

        switchAccountWindow.addEventListener('touchend', () => {
            if (!isDragging || isAnimating) return;
            isDragging = false;
            const velocity = parseFloat(switchAccountWindow.dataset.velocity) || 0;
            const currentTranslate = parseFloat(switchAccountWindow.style.transform.match(/translate\(-50%,\s*([0-9.-]+)px\)/)?.[1] || switchAccountWindow.style.transform.match(/translateY\(([0-9.-]+)px\)/)?.[1]) || 40;
            const windowHeight = switchAccountWindow.offsetHeight;
            const maxTranslate = window.innerHeight;
            switchAccountWindow.style.transition = 'transform 0.3s ease-in-out, visibility 0s linear';

            const bottomThreshold = maxTranslate - 10;
            const velocityThreshold = 0.5;

            if (currentTranslate >= bottomThreshold || velocity > velocityThreshold) {
                window.closeSwitchAccountWindow();
            } else {
                switchAccountWindow.style.transform = window.innerWidth <= 600 ? `translateY(40px)` : `translate(-50%, 40px)`;
                switchAccountWindow.style.visibility = 'visible';
                switchAccountBackdrop.style.transition = 'opacity 0.3s ease-in-out';
                switchAccountBackdrop.style.opacity = '1';
                switchAccountBackdrop.style.visibility = 'visible';
                setTimeout(() => {
                    isAnimating = false;
                    console.log('switchaccount.php: Touch end animation complete');
                }, 300);
                console.log('Touch end, resetting to active position');
            }
        });
    });
</script>