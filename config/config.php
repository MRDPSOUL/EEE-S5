<?php
// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Site settings
define("SITE_NAME", "EEE Association GPTC Kasaragod");
define("BASE_URL", "http://localhost/eee-association/public/");
define("ADMIN_URL", "http://localhost/eee-association/admin/");

// File upload paths
define("UPLOADS_PATH", __DIR__ . "/../assets/uploads/");
define("SLIDER_PATH", UPLOADS_PATH . "slider/");
define("GALLERY_PATH", UPLOADS_PATH . "gallery/");
define("EVENT_PATH", UPLOADS_PATH . "events/");

// Security settings
define("MAX_UPLOAD_SIZE", 5 * 1024 * 1024); // 5MB
?>
