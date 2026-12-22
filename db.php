
<?php
$conn = new mysqli(
    "127.0.0.1",
    "authuser",
    "AuthPass123!",
    "authentication_db",
    3306
);

if ($conn->connect_error) {
    die("Database connection failed!");
}
?>
