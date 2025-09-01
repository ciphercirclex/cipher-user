<!-- portraitnav.php -->
<div class="portraitnav">
    <style>
        .portraitnav {
            display: none;
        }
        /* Responsive Design */
        @media (max-width: 600px) {
            .portraitnav {
                display: block;
            }
            /* CSS for Bottom Navigation Bar */
            :root {
                --bg-color: #ffffff; /* Light theme background */
                --text-color: #333333; /* Light theme text */
                --active-color: #007bff; /* Active/hover color */
                --active-bg: #f0faff; /* Active/hover background */
                --shadow-color: rgba(0, 0, 0, 0.1); /* Shadow for light theme */
            }

            /* Dark theme */
            [data-theme="dark"] {
                --bg-color: #1a1a1a; /* Dark theme background */
                --text-color: #e0e0e0; /* Dark theme text */
                --active-bg: #2a3f5f; /* Dark theme active/hover background */
                --shadow-color: rgba(0, 0, 0, 0.5); /* Shadow for dark theme */
            }

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            /* Bottom Navigation Bar */
            .bottom-nav {
                position: fixed;
                bottom: 0;
                left: 0;
                width: 100%;
                background-color: var(--bg-color);
                display: flex;
                justify-content: space-around;
                align-items: center;
                padding: 20px 0;
                box-shadow: 0 -2px 5px var(--shadow-color);
                z-index: 1000;
            }

            .bottom-nav a {
                text-decoration: none;
                color: var(--text-color);
                text-align: center;
                display: inline-block; /* Wrap tightly around content */
            }

            .bottom-nav a i {
                display: block;
                font-size: 24px;
                margin-bottom: 5px;
                transition: color 0.3s ease; /* Transition for icon color */
            }

            .bottom-nav a span {
                font-size: 12px;
                display: block;
                transition: color 0.3s ease; /* Transition for span color */
            }

            /* Hover effects for i and span when a is hovered */
            .bottom-nav a:hover i,
            .bottom-nav a:hover span {
                color: var(--active-color);
            }

            /* Active state for the entire link */
            .bottom-nav a.active {
                color: var(--active-color);
                background-color: var(--active-bg);
            }

            .bottom-nav a i {
                font-size: 20px;
            }

            .bottom-nav a span {
                font-size: 10px;
            }
        }
    </style>

    <!-- Bottom Navigation Bar -->
    <nav class="bottom-nav">
        <a href="index.php">
            <i class="fas fa-home"></i>
            <span>Home</span>
        </a>
        <a href="#">
            <i class="fa-solid fa-history"></i>
            <span>History</span>
        </a>
        <a href="#">
            <i class="fas fa-chart-bar"></i>
            <span>Analytics</span>
        </a>
        <a href="activities.php">
            <i class="fas fa-tasks"></i>
            <span>Activities</span>
        </a>
        <a href="menu.php">
            <i class="fas fa-bars"></i>
            <span>Menu</span>
        </a>
    </nav>

    <!-- JavaScript to toggle theme (optional) -->
    <script>
        // Function to toggle between light and dark themes
        function toggleTheme() {
            const html = document.documentElement;
            const currentTheme = html.getAttribute('data-theme');
            if (currentTheme === 'dark') {
                html.removeAttribute('data-theme');
            } else {
                html.setAttribute('data-theme', 'dark');
            }
        }
    </script>
</div>