<?php
require_once __DIR__ . '/../includes/user_data.php';
session_start();
$userId = $_SESSION['user_id'] ?? null;
if (!is_string($userId)) {
    header('Location: ../index.php');
    exit;
}
$userData = loadUserData($userId);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudySync - My Tasks</title>
    <link rel="stylesheet" href="../stylings.css">
    <link rel="stylesheet" href="../formatting.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Comic+Neue:ital,wght@0,400;0,700;1,400;1,700&display=swap"
        rel="stylesheet">
</head>

<body class="app-layout" data-theme="<?php echo htmlspecialchars($userData['theme'], ENT_QUOTES, 'UTF-8'); ?>">
    <header class="sidebar">
        <div class="sidebar-top">
            <h1 class="font-ibold">StudySync</h1>
        </div>

        <nav class="sidebar-nav">
            <a href="home.php" class="nav-item font-reg">
                <span class="nav-icon">🏠</span>
                <span>Home</span>
            </a>
            <a href="tasks.php" class="nav-item active font-reg">
                <span class="nav-icon">📋</span>
                <span>My Tasks</span>
            </a>
            <a href="settings.php" class="nav-item font-reg">
                <span class="nav-icon">⚙️</span>
                <span>Settings</span>
            </a>
        </nav>

        <div class="sidebar-bottom">
            <span class="grad-icon">🎓</span>
            <form action="../logout.php" method="post">
                <button class="settings-btn" type="submit">Log out</button>
            </form>
        </div>
    </header>

    <div class="page-wrapper">
        <main>
            <section class="task-page-content">
                <h1 class="font-bold">My Tasks</h1>
                <div id="task-list" class="task-list" data-view="list" aria-label="Your tasks"></div>
                <p id="task-load-error" class="login-error" role="alert"></p>
            </section>
        </main>
        <footer>
            <p class="font-reg">StudySync &copy;<?php echo date('Y'); ?></p>
        </footer>
    </div>
    <script src="../assets/scripts/userDisplayTasksExample.js" defer></script>
</body>
</html>
