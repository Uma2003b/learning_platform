<?php
function get_db() {
    $host = 'localhost';
    $username = 'root';
    $password = '';  // Default XAMPP MySQL password is empty
    $database = 'ruralithub_learning';
    
    $mysqli = new mysqli($host, $username, $password, $database);
    
    if ($mysqli->connect_error) {
        error_log("Database connection failed: " . $mysqli->connect_error);
        return false;
    }
    
    $mysqli->set_charset("utf8");
    return $mysqli;
}
?>