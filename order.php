<link rel="stylesheet" href="style.css">
<?php
session_start();
require_once "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$statusMsg = "";

// تنفيذ طلب جديد
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["meal_id"])) {
    $meal_id = (int) $_POST["meal_id"];
    $quantity = max(1, (int) ($_POST["quantity"] ?? 1));
    $user_id = (int) $_SESSION["user_id"];

    $stmt = $conn->prepare("SELECT price FROM meals WHERE id = :id");
    $stmt->execute([":id" => $meal_id]);
    $meal = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($meal) {
        $total_price = $meal["price"] * $quantity;
        $insert = $conn->prepare("INSERT INTO orders (user_id, meal_id, quantity, total_price) VALUES (:uid, :mid, :qty, :total)");
        $insert->execute([
            ":uid" => $user_id,
            ":mid" => $meal_id,
            ":qty" => $quantity,
            ":total" => $total_price
        ]);
        $statusMsg = "Order placed successfully! Total: $" . number_format($total_price, 2);
    }
}

// جلب قائمة الوجبات
$meals = $conn->query("SELECT * FROM meals")->fetchAll(PDO::FETCH_ASSOC);

// جلب طلبات المستخدم الحالي
$myOrdersStmt = $conn->prepare("
    SELECT o.id, m.name AS meal_name, o.quantity, o.total_price, o.order_date
    FROM orders o
    JOIN meals m ON o.meal_id = m.id
    WHERE o.user_id = :uid
    ORDER BY o.order_date DESC
");
$myOrdersStmt->execute([":uid" => $_SESSION["user_id"]]);
$myOrders = $myOrdersStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Menu & Order - Food Ordering System</title>
</head>
<body>
    <h2>Welcome, <?= htmlspecialchars($_SESSION["user_name"]) ?></h2>
    <a href="logout.php">Logout</a>
    <hr>

    <?php if ($statusMsg): ?><p style="color:green;"><strong><?= htmlspecialchars($statusMsg) ?></strong></p><?php endif; ?>

    <h3>Available Meals</h3>
    <table border="1" cellpadding="8">
        <tr>
            <th>Meal</th>
            <th>Description</th>
            <th>Price</th>
            <th>Order</th>
        </tr>
        <?php foreach ($meals as $meal): ?>
        <tr>
            <td><?= htmlspecialchars($meal["name"]) ?></td>
            <td><?= htmlspecialchars($meal["description"]) ?></td>
            <td>$<?= number_format($meal["price"], 2) ?></td>
            <td>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="meal_id" value="<?= $meal["id"] ?>">
                    <input type="number" name="quantity" value="1" min="1" style="width:50px;">
                    <button type="submit">Place Order</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h3>My Orders</h3>
    <table border="1" cellpadding="8">
        <tr>
            <th>Order #</th>
            <th>Meal</th>
            <th>Quantity</th>
            <th>Total</th>
            <th>Date</th>
        </tr>
        <?php foreach ($myOrders as $order): ?>
        <tr>
            <td><?= $order["id"] ?></td>
            <td><?= htmlspecialchars($order["meal_name"]) ?></td>
            <td><?= $order["quantity"] ?></td>
            <td>$<?= number_format($order["total_price"], 2) ?></td>
            <td><?= $order["order_date"] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>