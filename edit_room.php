<?php
require_once "includes/auth.php";
require_once "includes/db.php";
require_once "includes/functions.php";

$id = $_GET["id"] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM rooms WHERE id = ?");
$stmt->execute([$id]);
$room = $stmt->fetch();

if (!$room) {
    die("Room not found");
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $roomNumber = trim($_POST["room_number"] ?? "");
    $title = trim($_POST["title"] ?? "");
    $city = trim($_POST["city"] ?? "");
    $roomType = trim($_POST["room_type"] ?? "");
    $price = trim($_POST["price"] ?? "");
    $status = $_POST["status"] ?? "Available";
    $description = trim($_POST["description"] ?? "");

    if ($roomNumber === "" || $title === "" || $city === "" || $roomType === "" || $price === "") {
        $error = "Please fill all required fields";
    } elseif (!is_numeric($price) || $price <= 0) {
        $error = "Price must be a positive number";
    } else {
        $imagePath = $room["image_path"];
        $thumbPath = $room["thumb_path"];
        $upload = uploadRoomImage("image");

        if ($upload["error"] !== null) {
            $error = $upload["error"];
        } else {
            if ($upload["image"] !== null) {
                $imagePath = $upload["image"];
                $thumbPath = $upload["thumb"];
            }

            try {
                $stmt = $pdo->prepare(
                    "UPDATE rooms
                     SET room_number = ?, title = ?, city = ?, room_type = ?, price = ?, status = ?, description = ?, image_path = ?, thumb_path = ?
                     WHERE id = ?"
                );
                $stmt->execute([
                    $roomNumber,
                    $title,
                    $city,
                    $roomType,
                    $price,
                    $status,
                    $description,
                    $imagePath,
                    $thumbPath,
                    $id
                ]);

                header("Location: admin.php");
                exit;
            } catch (PDOException $e) {
                $error = "Room number already exists or database error";
            }
        }
    }
}

include "includes/header.php";
?>

<div class="form-box">
    <h1>Edit Room</h1>

    <?php if ($error): ?>
        <p class="error"><?php echo e($error); ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <label>Room Number</label>
        <input type="text" name="room_number" value="<?php echo old('room_number', $room['room_number']); ?>" required>

        <label>Room Title</label>
        <input type="text" name="title" value="<?php echo old('title', $room['title']); ?>" required>

        <label>City</label>
        <input type="text" name="city" value="<?php echo old('city', $room['city']); ?>" required>

        <label>Room Type</label>
        <select name="room_type" required>
            <?php foreach (["Single", "Shared", "Studio", "Deluxe"] as $type): ?>
                <option value="<?php echo e($type); ?>" <?php echo $room["room_type"] === $type ? "selected" : ""; ?>><?php echo e($type); ?></option>
            <?php endforeach; ?>
        </select>

        <label>Monthly Price</label>
        <input type="number" name="price" step="0.01" value="<?php echo old('price', $room['price']); ?>" required>

        <label>Status</label>
        <select name="status">
            <?php foreach (["Available", "Unavailable", "Rented"] as $status): ?>
                <option value="<?php echo e($status); ?>" <?php echo $room["status"] === $status ? "selected" : ""; ?>><?php echo e($status); ?></option>
            <?php endforeach; ?>
        </select>

        <label>Description</label>
        <textarea name="description" rows="5"><?php echo old('description', $room['description']); ?></textarea>

        <?php if (!empty($room["thumb_path"])): ?>
            <p>Current Image:</p>
            <img class="preview" src="<?php echo e($room["thumb_path"]); ?>" alt="Room image">
        <?php endif; ?>

        <label>Change Room Image</label>
        <input type="file" name="image" accept="image/*">

        <button type="submit">Update Room</button>
    </form>
</div>

<?php include "includes/footer.php"; ?>
