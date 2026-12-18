<?php
    require_once __DIR__ . '/includes/functions.php';
    require_admin();
    $files = gallery_files();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gallery - Admin Panel</title>
    <link rel="icon" href="assets/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="topbar">
        <h3>Gallery <span class="count"><?= count($files) ?> artwork<?= count($files) === 1 ? "" : "s" ?></span></h3>
        <div class="nav-buttons">
            <a href="upload.php">Upload More</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <?= show_flash() ?>

    <div class="gallery">
        <?php if (count($files) == 0): ?>
            <p class="empty">No artworks uploaded yet. <a href="upload.php">Upload your first one</a>.</p>
        <?php endif; ?>

        <?php foreach ($files as $filename): ?>
            <div class="art-item">
                <img src="<?= e(UPLOAD_URL . $filename) ?>" alt="Artwork" loading="lazy">
                <form method="POST" action="delete_file.php" onsubmit="return confirm('Delete this artwork?');">
                    <?= csrf_field() ?>
                    <input type="hidden" name="filename" value="<?= e($filename) ?>">
                    <button type="submit">Delete</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Modal to preview full image -->
    <div id="imageModal" class="modal" onclick="this.style.display='none'">
        <span class="close">&times;</span>
        <img class="modal-content" id="modalImage" alt="Full-size artwork">
    </div>

    <script>
        const modal = document.getElementById("imageModal");
        const modalImg = document.getElementById("modalImage");

        document.querySelectorAll(".art-item img").forEach(img => {
            img.addEventListener("click", function ()
            {
                modal.style.display = "block";
                modalImg.src = this.src;
            });
        });

        document.addEventListener("keydown", function (event)
        {
            if (event.key === "Escape") modal.style.display = "none";
        });
    </script>
</body>
</html>
