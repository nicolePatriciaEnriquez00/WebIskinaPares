<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <!-- Header Section -->
    <div class="header">
        <?php if (isset($_SESSION['user'])): ?>
            <a href="logout.php" class="index-link">Logout</a>
        <?php else: ?>
            <a href="index.php" class="index-link">Home</a> 
        <?php endif; ?>
    </div>

    <!-- Main Content Section -->
    <div class="container">
        <div class="left-section">
            <img src="IMAGES/IskinaParesLogo.jpg" alt="Pares Logo" class="logo">
        </div>
        <div class="right-section">
            <form action="login.php" method="POST">
                <h2>Login</h2>
                <?php
                if (isset($error_message)) {
                    echo "<p style='color: red;'>$error_message</p>";
                }
                ?>
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" class="btn">Login</button>
                <a href="forgot_password.php" class="forgot-password">Forgot Password?</a>
            </form>
        </div>
    </div>
</body>
</html>
