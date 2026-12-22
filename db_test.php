
<?php

$conn = new mysqli(
    "127.0.0.1",
    "authuser",
    "AuthPass123!",
    "authentication_db",
    3306
);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Database connected successfully!";

?>
