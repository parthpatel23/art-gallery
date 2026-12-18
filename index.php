<?php
require_once __DIR__ . '/includes/functions.php';
header('Location: ' . (is_admin() ? 'gallery.php' : 'login.php'));
exit();
