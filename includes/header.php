<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'isoftro Sales' ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="pb-24">
    <div class="app-container">
        <header class="sticky-nav">
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <span style="color: var(--primary); font-family: 'Space Grotesk'; font-weight: 900; font-size: 1.5rem; letter-spacing: -0.05em;">isoftro</span>
            </div>
            <nav class="desktop-nav" style="display: flex; gap: 2rem;">
                <a href="dashboard.php" class="font-headline" style="color: var(--text-high); text-decoration: none; font-size: 0.8rem; font-weight: 700;">HOME</a>
                <a href="leads.php" class="font-headline" style="color: var(--surface-container-highest); text-decoration: none; font-size: 0.8rem; font-weight: 700;">LEADS</a>
                <a href="ranks.php" class="font-headline" style="color: var(--surface-container-highest); text-decoration: none; font-size: 0.8rem; font-weight: 700;">RANKS</a>
                <a href="admin.php" class="font-headline" style="color: var(--surface-container-highest); text-decoration: none; font-size: 0.8rem; font-weight: 700;">ADMIN</a>
            </nav>
            
            <div style="display: flex; align-items: center; gap: 1rem;">
                <span id="theme-toggle" class="material-symbols-outlined" style="color: var(--text-variant); cursor: pointer; user-select: none;">light_mode</span>
                <span class="material-symbols-outlined" style="color: var(--primary); cursor: pointer;">notifications</span>
                <div style="width: 2.5rem; height: 2.5rem; border-radius: 50%; background: var(--surface-container-highest); overflow: hidden; border: 1px solid var(--outline-variant);">
                    <img src="https://i.pravatar.cc/100?u=<?= $_SESSION['user_id'] ?? 1 ?>" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
            </div>
        </header>

        <script>
            const themeToggle = document.getElementById('theme-toggle');
            const root = document.documentElement;

            const savedTheme = localStorage.getItem('theme') || 'dark';
            root.setAttribute('data-theme', savedTheme);
            updateIcon(savedTheme);

            themeToggle.addEventListener('click', () => {
                const currentTheme = root.getAttribute('data-theme');
                const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                root.setAttribute('data-theme', newTheme);
                localStorage.setItem('theme', newTheme);
                updateIcon(newTheme);
            });

            function updateIcon(theme) {
                themeToggle.innerText = theme === 'dark' ? 'light_mode' : 'dark_mode';
            }
        </script>
