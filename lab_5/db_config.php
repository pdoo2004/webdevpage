<?php
// Database connection settings.
// Update these to match the MySQL instance on the grading/dev server.
define('DB_HOST', 'localhost');
define('DB_USER', 'mystery_app');
define('DB_PASS', 'MysteryC0rner!2026');
define('DB_NAME', 'mystery_corner');

function get_db_connection(): mysqli {
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if (!$conn) {
        http_response_code(500);
        die('Database connection failed: ' . mysqli_connect_error());
    }
    return $conn;
}
