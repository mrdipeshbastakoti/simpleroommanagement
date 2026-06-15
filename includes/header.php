<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Management Practice</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
    <div class="brand">Room Management</div>
    <nav>
        <a href="index.php">Public Rooms</a>
        <?php if (isset($_SESSION["user_id"])): ?>
            <a href="admin.php">Dashboard</a>
            <a href="add_room.php">Add Room</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Admin Login</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">
