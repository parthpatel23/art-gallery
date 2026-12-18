<?php
    require_once __DIR__ . '/includes/functions.php';
    require_admin();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Upload Artwork - Admin Panel</title>
    <link rel="icon" href="assets/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="topbar">
        <h3>Upload Artwork</h3>
        <div class="nav-buttons">
            <a href="gallery.php">View Gallery</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="dashboard">
        <?= show_flash() ?>
        <form method="POST" action="upload_file.php" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="file" name="image" id="image" accept=".jpg,.jpeg,.jfif,.png,.gif,.webp" required>
            <img id="preview" class="upload-preview" alt="Selected image preview" hidden>
            <button type="submit">Upload</button>
        </form>
        <small>Only JPEG, PNG, GIF and WebP images up to 5 MB are allowed.</small>
    </div>

    <script>
        document.getElementById("image").addEventListener("change", function ()
        {
            const preview = document.getElementById("preview");
            const file = this.files[0];
            if (file && file.type.startsWith("image/"))
            {
                preview.src = URL.createObjectURL(file);
                preview.hidden = false;
            }
            else
            {
                preview.hidden = true;
            }
        });
    </script>
</body>
</html>
