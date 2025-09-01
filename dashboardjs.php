<script>
    // Warning Navigation Functionality
    const warningNotifications = document.querySelectorAll('.warning-notification');
    const navLeftBtn = document.querySelector('.warning-nav-left');
    const navRightBtn = document.querySelector('.warning-nav-right');
    let currentWarningIndex = 0;

    function updateWarningDisplay() {
        warningNotifications.forEach((warning, index) => {
            warning.style.display = index === currentWarningIndex ? 'flex' : 'none';
        });
        if (navLeftBtn && navRightBtn) {
            navLeftBtn.disabled = currentWarningIndex === 0;
            navRightBtn.disabled = currentWarningIndex === warningNotifications.length - 1;
        }
    }

    if (warningNotifications.length > 0) {
        updateWarningDisplay();
        if (navRightBtn) {
            navRightBtn.addEventListener('click', () => {
                if (currentWarningIndex < warningNotifications.length - 1) {
                    currentWarningIndex++;
                    updateWarningDisplay();
                    console.log('Navigated to next warning:', currentWarningIndex);
                }
            });
        }
        if (navLeftBtn) {
            navLeftBtn.addEventListener('click', () => {
                if (currentWarningIndex > 0) {
                    currentWarningIndex--;
                    updateWarningDisplay();
                    console.log('Navigated to previous warning:', currentWarningIndex);
                }
            });
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        // Success alert
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('success')) {
            console.log('Showing success alert:', urlParams.get('success'));
            showAlert(urlParams.get('success'));
            window.history.replaceState({}, document.title, window.location.pathname);
        }

        // Log setup button parameters
        const setupButtons = document.querySelectorAll('.setup-btn');
        setupButtons.forEach(button => {
            const programme = button.getAttribute('data-programme');
            const subaccountId = button.getAttribute('data-subaccount-id');
            console.log(`Setup Button Programme Parameter: ${programme}, Subaccount ID: ${subaccountId || 'null'}`);
        });
    });
    function fetchAndUpdateTheme() {
    const theme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'white';
    fetch('themefetch.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'browser_theme=' + encodeURIComponent(theme)
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok: ' + response.status);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            console.log('Theme updated to: ' + data.theme_mode);
            // Apply theme to the page
            document.body.classList.remove('dark', 'white');
            document.body.classList.add(data.theme_mode);
        } else {
            console.error('Theme fetch failed: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error fetching theme:', error);
    });
}

// Apply initial theme and set up listeners
document.addEventListener('DOMContentLoaded', () => {
    const initialTheme = '<?php echo isset($_SESSION['theme_mode']) ? $_SESSION['theme_mode'] : 'white'; ?>';
    document.body.classList.add(initialTheme);
    console.log('Initial theme applied: ' + initialTheme);
    // Trigger first theme fetch
    fetchAndUpdateTheme();

    // Listen for system theme changes
    const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
    mediaQuery.addEventListener('change', () => {
        console.log('System theme changed, updating...');
        fetchAndUpdateTheme();
    });

    // Fallback: Check theme every 1 second
    setInterval(fetchAndUpdateTheme, 1000);
});
</script>