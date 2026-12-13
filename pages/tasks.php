<?php
session_start();

// Placeholder tasks array (replace this with a database query later)
$tasks = [
    ['id' => 1, 'title' => 'Complete PHP conversion', 'completed' => false],
    ['id' => 2, 'title' => 'Review lecture notes', 'completed' => true],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudySync - My Tasks</title>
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
            <a href="pages/tasks.php" class="nav-item active font-reg">
                <span class="nav-icon">📋</span>
                <span>My Tasks</span>
            </a>
            <a href="pages/settings.php" class="nav-item font-reg">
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
            <h1 class="font-bold">My Tasks</h1>
            <p class="font-reg">Logged in as ID: <?php echo htmlspecialchars($_SESSION['user_id']); ?></p>

            <!-- Example dynamic task loop -->
            <ul class="task-list">
                <?php foreach ($tasks as $task): ?>
                    <li class="font-reg">
                        <?php echo htmlspecialchars($task['title']); ?>
                        <?php if ($task['completed']) echo "✔️"; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </main>
        <footer>
            <p class="font-reg">StudySync &copy;<?php echo date("Y"); ?></p>
        </footer>
    </div>
</body>
</html>
