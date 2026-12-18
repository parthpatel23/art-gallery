<?php
/*
 * Admin login.
 * Default demo login: admin / GalleryDemo123
 * To change it, set ADMIN_USER and ADMIN_PASSWORD_HASH (from password_hash())
 * as environment variables, or edit the values below.
 */
define('ADMIN_USER', getenv('ADMIN_USER') ?: 'admin');
define('ADMIN_PASSWORD_HASH', getenv('ADMIN_PASSWORD_HASH') ?: '$2y$10$ph5f8EkxqFULzXVfz8MUPOBoMjxxjMs9sSq6nnv0BY0.0s0163Y86');

define('UPLOAD_DIR', __DIR__ . '/../assets/uploads/');
define('UPLOAD_URL', 'assets/uploads/');
define('MAX_UPLOAD_BYTES', 5 * 1024 * 1024); // 5 MB

// Real image types allowed (checked from the file contents, not the browser)
const ALLOWED_TYPES = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/gif'  => 'gif',
    'image/webp' => 'webp',
];
