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
            <p class="font-reg">Account ID: <?php echo htmlspecialchars($_SESSION['user_id']); ?></p>

            <!-- Working Logout Form -->
            <form action="" method="POST">
                <button type="submit" name="logout" class="font-bold">Log Out</button>
            </form>
        </main>
        <footer>
            <p class="font-reg">StudySync &copy;<?php echo date("Y"); ?></p>
        </footer>
    </div>
</body>

</html>
