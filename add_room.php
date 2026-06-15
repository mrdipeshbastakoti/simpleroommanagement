<?php
require_once "includes/auth.php";
require_once "includes/db.php";
require_once "includes/functions.php";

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
        $upload = uploadRoomImage("image");

        if ($upload["error"] !== null) {
            $error = $upload["error"];
        } else {
            try {
                $stmt = $pdo->prepare(
                    "INSERT INTO rooms (room_number, title, city, room_type, price, status, description, image_path, thumb_path)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
                );
                $stmt->execute([
                    $roomNumber,
                    $title,
                    $city,
                    $roomType,
                    $price,
                    $status,
                    $description,
                    $upload["image"],
                    $upload["thumb"]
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
    <h1>Add Room</h1>

    <?php if ($error): ?>
        <p class="error"><?php echo e($error); ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <label>Room Number</label>
        <input type="text" name="room_number" value="<?php echo old('room_number'); ?>" required>

        <label>Room Title</label>
        <input type="text" name="title" value="<?php echo old('title'); ?>" required>

        <label>City</label>
        <input type="text" name="city" value="<?php echo old('city'); ?>" required>

        <label>Room Type</label>
        <select name="room_type" required>
            <option value="Single">Single</option>
            <option value="Shared">Shared</option>
            <option value="Studio">Studio</option>
            <option value="Deluxe">Deluxe</option>
        </select>

        <label>Monthly Price</label>
        <input type="number" name="price" step="0.01" value="<?php echo old('price'); ?>" required>

        <label>Status</label>
        <select name="status">
            <option value="Available">Available</option>
            <option value="Unavailable">Unavailable</option>
            <option value="Rented">Rented</option>
        </select>

        <label>Description</label>
        <textarea name="description" rows="5"><?php echo old('description'); ?></textarea>

        <label>Room Image</label>
        <input type="file" name="image" accept="image/*">

        <button type="submit">Save Room</button>
    </form>
</div>

<?php include "includes/footer.php"; ?>
