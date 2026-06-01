<?php
// FoodFusion Pro — Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'foodfusion_pro');
define('SITE_NAME', 'FoodFusion Pro');
define('SITE_URL', 'http://localhost/FoodFusion_Pro');
define('CURRENCY', 'PKR');

// Gemini AI API Key
define('GEMINI_API_KEY', 'YOUR_GEMINI_API_KEY_HERE');

// Session start
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
