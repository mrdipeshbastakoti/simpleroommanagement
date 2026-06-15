<?php
session_start();
require_once "includes/db.php";
require_once "includes/functions.php";

$status = $_GET["status"] ?? "";
$city = trim($_GET["city"] ?? "");

$sql = "SELECT * FROM rooms WHERE 1";
$params = [];

if ($status !== "") {
    $sql .= " AND status = ?";
    $params[] = $status;
}

if ($city !== "") {
    $sql .= " AND city LIKE ?";
    $params[] = "%" . $city . "%";
}

$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rooms = $stmt->fetchAll();

include "includes/header.php";
?>

<section class="hero">
    <h1>Available Rooms</h1>
    <p>This is the public page. Visitors can view rooms, but only admin can add, edit, or delete.</p>
</section>

<form method="GET" class="filter-box">
    <input type="text" name="city" placeholder="Search city" value="<?php echo e($city); ?>">
    <select name="status">
        <option value="">All Status</option>
        <option value="Available" <?php echo $status === "Available" ? "selected" : ""; ?>>Available</option>
        <option value="Unavailable" <?php echo $status === "Unavailable" ? "selected" : ""; ?>>Unavailable</option>
        <option value="Rented" <?php echo $status === "Rented" ? "selected" : ""; ?>>Rented</option>
    </select>
    <button type="submit">Search</button>
</form>

<?php if (count($rooms) === 0): ?>
    <p class="empty">No rooms found.</p>
<?php else: ?>
    <div class="grid">
        <?php foreach ($rooms as $room): ?>
            <article class="card">
                <?php if (!empty($room["thumb_path"])): ?>
                    <img src="<?php echo e($room["thumb_path"]); ?>" alt="Room image">
                <?php else: ?>
                    <div class="no-image">No Image</div>
                <?php endif; ?>
                <div class="card-body">
                    <span class="badge <?php echo strtolower(e($room["status"])); ?>"><?php echo e($room["status"]); ?></span>
                    <h2><?php echo e($room["title"]); ?></h2>
                    <p><strong>Room:</strong> <?php echo e($room["room_number"]); ?></p>
                    <p><strong>City:</strong> <?php echo e($room["city"]); ?></p>
                    <p><strong>Type:</strong> <?php echo e($room["room_type"]); ?></p>
                    <p><strong>Price:</strong> ₩<?php echo number_format((float)$room["price"]); ?></p>
                    <p><?php echo nl2br(e($room["description"])); ?></p>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include "includes/footer.php"; ?>
