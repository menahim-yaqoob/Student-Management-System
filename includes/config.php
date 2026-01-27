<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'netflix_clone');

// Site configuration
define('SITE_URL', 'http://localhost/netflix-clone/');
define('SITE_TITLE', 'Netflix Clone');
define('SESSION_EXPIRE', 86400); // 24 hours

// File upload paths
define('UPLOAD_PATH', $_SERVER['DOCUMENT_ROOT'] . '/netflix-clone/assets/');
define('THUMBNAIL_PATH', 'assets/thumbnails/');
define('VIDEO_PATH', 'assets/videos/');

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>