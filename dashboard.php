
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Welcome!</h2>

    <h3>
        <?php echo htmlspecialchars($_SESSION['name']); ?>
    </h3>

    <p>You have successfully logged in.</p>

    <a href="logout.php">
        <button>Logout</button>
    </a>
</div>

</body>
</html>
