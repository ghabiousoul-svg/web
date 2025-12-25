<?php
// Database connection function
function connect_to_db() {
    $host = "localhost";
    $username = "root";
    $pswd = "";
    $dbname = "web";
    $conn = new mysqli($host, $username, $pswd, $dbname,  );
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    return $conn;
}
?>