# 🎨 Art Gallery Admin Panel

A secure PHP image gallery where an admin can **upload, view and delete artworks**, with real file-type validation and a full-size image preview.

![Gallery](screenshots/gallery.png)

## Features

- **Admin login** with a hashed password (`password_hash` / `password_verify`)
- **Upload artworks** with an instant preview before uploading
- **Gallery grid**, newest first, with an artwork count
- **Full-size preview**: click any artwork to open it (click or press Esc to close)
- **Delete artworks** with a confirmation prompt
- **Responsive** layout for desktop and mobile

## Screenshots

| Login | Upload with preview |
| --- | --- |
| ![Login](screenshots/login.png) | ![Upload](screenshots/upload.png) |

| Full-size preview | Mobile |
| --- | --- |
| ![Preview](screenshots/preview.png) | <img src="screenshots/mobile.png" width="260" alt="Mobile gallery"> |

## Security

- **Real file-type check**: the file's contents are inspected (`finfo` + `getimagesize`), not its name or the type the browser claims. Only JPEG, PNG, GIF and WebP up to 5 MB are accepted.
- **Random file names**: every upload is saved as a new random name, so a crafted file name can never be used.
- **No scripts in uploads**: the uploads folder has its own `.htaccess` that blocks running PHP or other scripts.
- **Safe deletes**: only image files that really sit inside the uploads folder can be deleted (no `../` tricks).
- **CSRF tokens** on every form, **escaped output**, and a new session id after login.
- Internal files (`includes/`, config) are not reachable from the browser.

## Tech Stack

- **Backend:** PHP 8
- **Frontend:** HTML, CSS, JavaScript
- **Storage:** images are stored as files in `assets/uploads` (no database needed)
- **Dev setup:** Docker (or XAMPP)

## Getting Started

### Option 1 — Docker

```bash
git clone https://github.com/parthpatel23/art-gallery.git
cd art-gallery
docker compose up -d --build
```

Open **http://localhost:8081** and log in:

- **Admin Name:** `admin`
- **Password:** `GalleryDemo123`

### Option 2 — XAMPP

1. Copy the folder to `C:\xampp\htdocs\art-gallery`.
2. Start **Apache** in the XAMPP Control Panel.
3. Open **http://localhost/art-gallery** and log in with the account above.

### Changing the login

The admin name and password hash live in [`includes/config.php`](includes/config.php). Create a new hash with:

```bash
php -r "echo password_hash('your-new-password', PASSWORD_DEFAULT);"
```

and paste it there, or set the `ADMIN_USER` and `ADMIN_PASSWORD_HASH` environment variables.

## Project Structure

```
art-gallery/
├── index.php          # Redirects to the gallery or login
├── login.php          # Admin login
├── upload.php         # Upload form with preview
├── upload_file.php    # Validates and saves an upload
├── gallery.php        # Gallery grid + full-size preview
├── delete_file.php    # Safely deletes an artwork
├── logout.php
├── includes/          # config.php, functions.php
├── assets/uploads/    # Artworks (+ .htaccess that blocks scripts)
├── style.css
├── Dockerfile
└── docker-compose.yml
```

The sample artworks are original abstract pieces made for this project.

## Author

**Parth Patel** — Full-Stack Developer
Portfolio: https://parthpatel23.github.io · GitHub: [@parthpatel23](https://github.com/parthpatel23)
