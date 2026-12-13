<?php
// Start a session to store user login state across pages
session_start();

// Check if the form was submitted via GET
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Basic validation & placeholder authentication check
    // Replace this block with your actual database lookup
    if ($username === '30271234' && $password === 'password') {
        $_SESSION['user_id'] = $username;
        header("Location: pages/home.php"); // Redirect to your TODO list page
        exit;
    } else {
        $error = "Invalid ID or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudySync</title>
    <link rel="stylesheet" href="stylings.css">
    <link rel="stylesheet" href="formatting.css">
    <!-- Custom Fonts Start -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Comic+Neue:ital,wght@0,400;0,700;1,400;1,700&display=swap"
        rel="stylesheet">
    <!-- Custom Fonts End -->
</head>
<body>
    <header>
        <h1 class="font-bold">StudySync</h1>
        <h2 class="font-ibold">a bespoke TODO list app</h2>
    </header>
    <main>
        <!-- Added method="POST" so credentials aren't exposed in the URL -->
        <form action="" method="POST" id="loginForm">
            <div id="loginPrompt" class="login-box">
                <?php if (!empty($error)): ?>
                    <p class="font-bold" style="color: red;"><?php echo htmlspecialchars($error); ?></p>
                <?php endif; ?>

                <label for="username" class="font-bold">ID:</label>
                <input type="text" name="username" id="username" pattern="\d+" required class="font-bold" placeholder="30271234" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                
                <label for="password" class="font-bold">Password:</label>
                <input type="password" name="password" id="password" required class="font-bold">
                
                <input type="submit" name="submit" id="submit" value="Login" class="font-bold">
                
                <!-- Note: Remove or update this JS file if it intercepts form submission -->
                <script src="assets/scripts/userLoginExample.js"></script>
            </div>
        </form>
    </main>
    <footer>
        <!-- Dynamically updates the year -->
        <p class="font-reg">StudySync &copy;<?php echo date("Y"); ?></p>
    </footer>
</body>
</html>
