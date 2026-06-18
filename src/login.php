<?php
    declare(strict_types=1);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="assets/css/ims.css">
    <title>Inventory Management System</title>
</head>
<body>
    <div class="container">
        <div class="login-header">
            <h1>IMS</h1>
            <p>Inventory Management System</p>
        </div>
        <div class="login-body">
            <form action="login.php" method="POST">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input placeholder="Username" type="text" name="username" id="username" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input placeholder="Password" type="password" name="password" id="password" required>
                </div>
                <div class="login-button-container">
                    <button type="submit">Login</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>