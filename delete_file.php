<?php
    require_once __DIR__ . '/includes/functions.php';
    require_admin();

    if ($_SERVER["REQUEST_METHOD"] === "POST")
    {
        check_csrf();
        $name = safe_filename($_POST["filename"] ?? null);
        $path = $name ? realpath(UPLOAD_DIR . $name) : false;

        // Only delete images that really are inside the uploads folder
        if ($path && dirname($path) === realpath(UPLOAD_DIR) && is_file($path))
        {
            unlink($path);
            flash("Artwork deleted.");
        }
        else
        {
            flash("That artwork could not be found.", "error");
        }
    }

    header("Location: gallery.php");
    exit();
