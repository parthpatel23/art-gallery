<?php
    require_once __DIR__ . '/includes/functions.php';
    require_admin();

    if ($_SERVER["REQUEST_METHOD"] !== "POST")
    {
        header("Location: upload.php");
        exit();
    }

    // A file bigger than post_max_size empties $_POST, so check for that first
    if (empty($_POST) && empty($_FILES))
    {
        flash("That file is too large. The limit is 5 MB.", "error");
        header("Location: upload.php");
        exit();
    }

    check_csrf();

    $file = $_FILES["image"] ?? null;

    if (!$file || !is_int($file["error"]) || $file["error"] !== UPLOAD_ERR_OK)
    {
        $tooBig = $file && in_array($file["error"], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true);
        flash($tooBig ? "That file is too large. The limit is 5 MB." : "Upload failed. Please choose an image and try again.", "error");
    }
    elseif ($file["size"] > MAX_UPLOAD_BYTES)
    {
        flash("That file is too large. The limit is 5 MB.", "error");
    }
    else
    {
        // Check the real file type from its contents, not the name or what the browser says
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file["tmp_name"]);

        if (!isset(ALLOWED_TYPES[$mime]) || @getimagesize($file["tmp_name"]) === false)
        {
            flash("Unsupported file type. Please upload a JPEG, PNG, GIF or WebP image.", "error");
        }
        else
        {
            // Never trust the uploaded name: give the file a new random name
            $newName = bin2hex(random_bytes(8)) . "." . ALLOWED_TYPES[$mime];

            if (move_uploaded_file($file["tmp_name"], UPLOAD_DIR . $newName))
            {
                flash("Artwork uploaded successfully.");
            }
            else
            {
                flash("Upload failed. Please try again.", "error");
            }
        }
    }

    header("Location: upload.php");
    exit();
