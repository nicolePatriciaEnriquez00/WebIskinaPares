<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="css/index.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="header">

            <?php if (isset($_SESSION['user'])): ?>
                <a href="logout.php" class="login-link">Logout</a>
            <?php else: ?>
                <a href="login.php" class="login-link">Login</a>
            <?php endif; ?>
        </div>
        
        <div class="content">
            <div class="logo">
                <img src="IMAGES/IskinaParesLogo.jpg" alt="Iskina Pares Logo">
            </div>
            <div class="text">
                <h1>ISKINA PARES</h1>
            </div>
        </div>

        <div class="footer">
            <p>&copy; <?php echo date("Y"); ?> </p>
        </div>
    </div>
</body>
</html>