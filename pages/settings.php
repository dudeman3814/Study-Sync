<?php
session_start();

// Handle logout request if submitted
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header("Location: pages/home.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudySync - Settings</title>
    <link rel="stylesheet" href="../stylings.css">
    <link rel="stylesheet" href="../formatting.css">
    <!-- Custom Fonts Start -->
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com"
        rel="stylesheet">
    <!-- Custom Fonts End -->
</head>

<body class="app-layout">
    <header class="sidebar">
        <div class="sidebar-top">
            <h1 class="font-ibold">StudySync</h1>
        </div>

        <nav class="sidebar-nav">
            <!-- Updated links from .html to .php -->
            <a href="pages/home.php" class="nav-item font-reg">
                <span class="nav-icon">🏠</span>
                <span>Home</span>
            </a>
            <a href="pages/tasks.php" class="nav-item font-reg">
                <span class="nav-icon">📋</span>
                <span>My Tasks</span>
            </a>
            <a href="pages/settings.php" class="nav-item active font-reg">
                <span class="nav-icon">⚙️</span>
                <span>Settings</span>
            </a>
        </nav>

        <div class="sidebar-bottom">
            <span class="grad-icon">🎓</span>
        </div>
    </header>

    <div class="page-wrapper">
        <main>
            <h1 class="font-bold">Settings</h1>
        </main>

        <script>
            document.addEventListener("DOMContentLoaded", () => {
                const themeToggle = document.getElementById("themeToggle");
                const themeStatus = document.getElementById("themeStatus");
                const modal = document.getElementById("passwordModal");

                function applyTheme(theme) {
                    const isDark = theme === "dark";
                    document.documentElement.setAttribute("data-theme", theme);
                    themeToggle.setAttribute("aria-checked", isDark);
                    themeStatus.textContent = isDark ? "Dark" : "Light";
                }

                const initialTheme = document.documentElement.getAttribute("data-theme") || "light";
                applyTheme(initialTheme);

                themeToggle.addEventListener("click", () => {
                    const isCurrentlyDark = themeToggle.getAttribute("aria-checked") === "true";
                    const newTheme = isCurrentlyDark ? "light" : "dark";
                    applyTheme(newTheme);
                });

                document.getElementById("openPasswordModal").addEventListener("click", () => modal.showModal());
                document.getElementById("closePasswordModal").addEventListener("click", () => modal.close());
            });
        </script>
        <footer>
            <p class="font-reg">StudySync &copy;<?php echo date("Y"); ?></p>
        </footer>
    </div>
</body>

</html>
