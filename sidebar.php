<!-- sidebar.php -->
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@300;400;700&display=swap');

/* Define CSS custom properties for light and dark themes */
:root {
    --sidebar-background: #1e1e1e;
    --sidebar-border-color: #37474f;
    --nav-item-color: #b0c4de;
    --nav-item-hover-background: #263238;
    --nav-item-hover-color: #40c4ff;
    --nav-icon-color: #b0c4de;
    --nav-icon-hover-color: #40c4ff;
}

:root[data-theme="light"] {
    --sidebar-background: #ffffff;
    --sidebar-border-color: #dddddd;
    --nav-item-color: #333333;
    --nav-item-hover-background: #f5f5f5;
    --nav-item-hover-color: #333333;
    --nav-icon-color: #333333;
    --nav-icon-hover-color: #333333;
}

* {
    font-family: 'Poppins', sans-serif;
}

.sidebar {
    width: 30%;
    background: var(--sidebar-background);
    border-right: 1px solid var(--sidebar-border-color);
    padding: 10px;
    display: flex;
    flex-direction: column;
    max-height: 100vh;
    overflow-y: auto;
    overflow-x: hidden;
    -ms-overflow-style: none;
    scrollbar-width: none;
}

.sidebar::-webkit-scrollbar {
    display: none;
}

.nav-item {
    display: flex;
    align-items: center;
    font-size: 14px;
    color: var(--nav-item-color);
    text-decoration: none;
    margin-bottom: 20px;
    padding: 10px;
    transition: background 0.2s, color 0.3s, transform 0.3s;
    height: 100px;
    overflow-wrap: break-word;
    word-wrap: break-word;
    max-width: 100%;
    font-family: 'Roboto Mono', monospace;
}

.nav-item:hover {
    background: var(--nav-item-hover-background);
    border-radius: 5px;
    color: var(--nav-item-hover-color);
    transform: scale(1.02);
}

.nav-icon {
    font-size: 20px;
    margin-right: 10px;
    flex-shrink: 0;
    color: var(--nav-icon-color);
    transition: color 0.3s;
    display: none;
}

.nav-item:hover .nav-icon {
    color: var(--nav-icon-hover-color);
}

button.nav-item {
    background: none;
    border: none;
    cursor: pointer;
    padding: 10px;
    font-family: 'Roboto Mono', monospace;
    color: var(--nav-item-color);
    text-decoration: none;
    display: flex;
    align-items: center;
    font-size: 14px;
    margin-bottom: 20px;
    transition: background 0.2s, color 0.3s, transform 0.3s;
    height: 100px;
    overflow-wrap: break-word;
    word-wrap: break-word;
    max-width: 100%;
}

@media screen and (max-width: 600px) {
    .sidebar {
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
});
</script>

<div class="sidebar">
    <button onclick="location.href='index.php'" class="nav-item">Home</button>
    <button onclick="location.href='#'" class="nav-item">History</button>
    <button onclick="location.href='#'" class="nav-item"><i class="nav-icon bi bi-bar-chart"></i> Analytics</button>
    <button onclick="location.href='activities.php'" class="nav-item"> Activities</button>
    <button onclick="toggleNotification()" class="nav-item">Notifications</button>
    <button onclick="location.href='menu.php'" class="nav-item">Menu</button>
</div>