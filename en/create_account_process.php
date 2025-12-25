<?php
require_once "db_connection.php";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $pswd = $_POST['pswd'] ?? '';
    $conn = connect_to_db();
    $hashed_pswd = password_hash($pswd, PASSWORD_DEFAULT);
    $stmt = $conn->prepare ("INSERT INTO client (username, email, pswd) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $hashed_pswd);
    if ($stmt->execute()) {
        header("location:login.php");
    } else {
        echo "Error creating account: " . $stmt->error;
    }
    $stmt->close();
    $conn->close();
}
?>