<?php
require_once __DIR__ . '/../includes/user_data.php';
session_start();
$userId = $_SESSION['user_id'] ?? null;
if (!is_string($userId)) {
    header('Location: ../index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['theme'])) {
    $theme = $_POST['theme'];
    if (in_array($theme, ['light', 'dark'], true)) {
        $userData = loadUserData($userId);
        $userData['theme'] = $theme;
        saveUserData($userId, $userData);
    }
    header('Location: settings.php');
    exit;
}

$userData = loadUserData($userId);
$theme = $userData['theme'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudySync - Settings</title>
    <link rel="stylesheet" href="../stylings.css">
    <link rel="stylesheet" href="../formatting.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Comic+Neue:ital,wght@0,400;0,700;1,400;1,700&display=swap"
        rel="stylesheet">
</head>

<body class="app-layout" data-theme="<?php echo htmlspecialchars($theme, ENT_QUOTES, 'UTF-8'); ?>">
    <header class="sidebar">
        <div class="sidebar-top">
            <h1 class="font-ibold">StudySync</h1>
        </div>

        <nav class="sidebar-nav">
            <a href="home.php" class="nav-item font-reg">
                <span class="nav-icon">🏠</span>
                <span>Home</span>
            </a>
            <a href="tasks.php" class="nav-item font-reg">
                <span class="nav-icon">📋</span>
                <span>My Tasks</span>
            </a>
            <a href="settings.php" class="nav-item active font-reg">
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
            <section class="settings-container">
                <h1 class="font-bold">Settings</h1>
                <div class="settings-card">
                    <div>
                        <h2 class="font-bold">Appearance</h2>
                        <p>Current theme: <span id="themeStatus"><?php echo htmlspecialchars(ucfirst($theme), ENT_QUOTES, 'UTF-8'); ?></span></p>
                    </div>
                    <form method="post" action="settings.php">
                        <button class="settings-btn" id="themeToggle" type="submit" name="theme"
                            value="<?php echo $theme === 'dark' ? 'light' : 'dark'; ?>"
                            aria-checked="<?php echo $theme === 'dark' ? 'true' : 'false'; ?>">
                            Switch to <?php echo $theme === 'dark' ? 'light' : 'dark'; ?> theme
                        </button>
                    </form>
                </div>
            </section>
        </main>
        <footer>
            <p class="font-reg">StudySync &copy;<?php echo date('Y'); ?></p>
        </footer>
    </div>
</body>

</html>
