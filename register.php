<link rel="stylesheet" href="style.css">
<?php
require_once "config.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $pass = $_POST["password"] ?? "";

    if (!empty($full_name) && !empty($email) && !empty($pass)) {
        $hashedPassword = password_hash($pass, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (full_name, email, password) VALUES (:name, :email, :pass)");
        try {
            $stmt->execute([
                ":name" => $full_name,
                ":email" => $email,
                ":pass" => $hashedPassword
            ]);
            $message = "Account created successfully. You can now log in.";
        } catch (PDOException $e) {
            $message = "Email is already registered or an error occurred.";
        }
    } else {
        $message = "Please fill in all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Food Ordering System</title>
</head>
<body>
    <h2>Create Account</h2>
    <?php if ($message): ?><p><?= htmlspecialchars($message) ?></p><?php endif; ?>
    <form method="POST">
        <label>Full Name:</label><br>
        <input type="text" name="full_name" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Register</button>
    </form>
    <p>Already have an account? <a href="login.php">Login here</a></p>
</body>
</html>