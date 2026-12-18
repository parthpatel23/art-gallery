<?php
    require_once __DIR__ . '/includes/functions.php';

    if (is_admin())
    {
        header("Location: upload.php");
        exit();
    }

    $error = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST")
    {
        check_csrf();
        $name = trim($_POST["name"] ?? "");
        $password = $_POST["password"] ?? "";

        if (hash_equals(ADMIN_USER, $name) && password_verify($password, ADMIN_PASSWORD_HASH))
        {
            session_regenerate_id(true);
            $_SESSION["admin"] = $name;
            header("Location: upload.php");
            exit();
        }
        else
        {
            sleep(1); // slow down password guessing
            $error = "Invalid admin credentials!";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Art Gallery Admin Login</title>
    <link rel="icon" href="assets/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-bg">
    <div class="login-box">
        <h2>🎨 Art Gallery Admin Panel</h2>
        <p class="tagline">Login to upload and manage your beautiful artworks</p>
        <form method="POST">
            <?= csrf_field() ?>
            <input type="text" name="name" placeholder="Admin Name" autocomplete="username" required autofocus>
            <input type="password" name="password" placeholder="Password" autocomplete="current-password" required>
            <button type="submit">Login</button>
        </form>
        <?php if ($error): ?>
            <p class="error"><?= e($error) ?></p>
        <?php endif; ?>
    </div>
</body>
</html>
