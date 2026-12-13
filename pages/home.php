<?php
session_start();
// Placeholder tasks grouped by status (replace with a database query later)
$tasks = [
    ['id' => 1, 'title' => 'Set up MySQL database', 'status' => 'not-started'],
    ['id' => 2, 'title' => 'Convert HTML files to PHP', 'status' => 'in-progress'],
    ['id' => 3, 'title' => 'Design StudySync UI', 'status' => 'completed'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudySync - Home</title>
    <link rel="stylesheet" href="../stylings.css">
    <link rel="stylesheet" href="../formatting.css">
    <!-- Custom Fonts Start -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Comic+Neue:ital,wght@0,400;0,700;1,400;1,700&display=swap"
        rel="stylesheet">
    <!-- Custom Fonts End -->
    <!-- Note: Remove or update this JS file once PHP handles rendering tasks -->
    <script src="../assets/scripts/userDisplayTasksExample.js"></script>
</head>

<body class="app-layout">
    <header class="sidebar">
        <div class="sidebar-top">
            <h1 class="font-ibold">StudySync</h1>
        </div>

        <nav class="sidebar-nav">
            <!-- Updated links to .php and moved 'active' class to Home -->
            <a href="pages/home.php" class="nav-item active font-reg">
                <span class="nav-icon">🏠</span>
                <span>Home</span>
            </a>
            <a href="pages/tasks.php" class="nav-item font-reg">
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
            <div class="columns-list">
                <div id="not-started">
                    <h1 class="font-bold">Not Started</h1>
                    <?php foreach ($tasks as $task): ?>
                        <?php if ($task['status'] === 'not-started'): ?>
                            <div class="task-card font-reg">
                                <?php echo htmlspecialchars($task['title']); ?>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>

                <div id="in-progress">
                    <h1 class="font-bold">In Progress</h1>
                    <?php foreach ($tasks as $task): ?>
                        <?php if ($task['status'] === 'in-progress'): ?>
                            <div class="task-card font-reg">
                                <?php echo htmlspecialchars($task['title']); ?>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>

                <div id="completed">
                    <h1 class="font-bold">Completed</h1>
                    <?php foreach ($tasks as $task): ?>
                        <?php if ($task['status'] === 'completed'): ?>
                            <div class="task-card font-reg">
                                <?php echo htmlspecialchars($task['title']); ?>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </main>
        <footer>
            <p class="font-reg">StudySync &copy;<?php echo date("Y"); ?></p>
        </footer>
    </div>
</body>
</html>
