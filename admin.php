<?php
require_once "includes/auth.php";
require_once "includes/db.php";
require_once "includes/functions.php";

$stmt = $pdo->query("SELECT * FROM rooms ORDER BY created_at DESC");
$rooms = $stmt->fetchAll();

include "includes/header.php";
?>

<div class="page-head">
    <div>
        <h1>Admin Dashboard</h1>
        <p>Welcome, <?php echo e($_SESSION["email"]); ?></p>
    </div>
    <a class="btn" href="add_room.php">Add New Room</a>
</div>

<table class="data-table">
    <tr>
        <th>Image</th>
        <th>Room No.</th>
        <th>Title</th>
        <th>City</th>
        <th>Type</th>
        <th>Price</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    <?php foreach ($rooms as $room): ?>
        <tr>
            <td>
                <?php if (!empty($room["thumb_path"])): ?>
                    <img class="table-img" src="<?php echo e($room["thumb_path"]); ?>" alt="Room">
                <?php else: ?>
                    No image
                <?php endif; ?>
            </td>
            <td><?php echo e($room["room_number"]); ?></td>
            <td><?php echo e($room["title"]); ?></td>
            <td><?php echo e($room["city"]); ?></td>
            <td><?php echo e($room["room_type"]); ?></td>
            <td>₩<?php echo number_format((float)$room["price"]); ?></td>
            <td><?php echo e($room["status"]); ?></td>
            <td>
                <a href="edit_room.php?id=<?php echo $room["id"]; ?>">Edit</a>
                <a class="danger" href="delete_room.php?id=<?php echo $room["id"]; ?>" onclick="return confirm('Delete this room?')">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php include "includes/footer.php"; ?>
