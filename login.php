<?php
session_start();
require_once "includes/db.php";
require_once "includes/functions.php";

if (isset($_SESSION["user_id"])) {
    header("Location: admin.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["email"] = $user["email"];
        header("Location: admin.php");
        exit;
    } else {
        $error = "Invalid email or password";
    }
}

include "includes/header.php";
?>

<div class="form-box narrow">
    <h1>Admin Login</h1>
    <p class="hint">Email: admin@room.com | Password: admin123</p>

    <?php if ($error): ?>
        <p class="error"><?php echo e($error); ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>
</div>

<?php include "includes/footer.php"; ?>
