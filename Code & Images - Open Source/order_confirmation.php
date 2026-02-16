<?php
require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['order_id']) || !is_numeric($_GET['order_id'])) {
    header("Location: index.php?error=invalid_order_id");
    exit();
}

$order_id = (int)$_GET['order_id'];
$user_id = $_SESSION['user_id'];

$sql = "SELECT id, order_date, total_amount, status FROM orders WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) die("Prepare failed: " . $conn->error);

$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header("Location: index.php?error=order_not_found");
    exit();
}
$order = $result->fetch_assoc();
$stmt->close();

// Fetch order items
$sql = "SELECT p.name, oi.quantity, oi.price_per_item FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) die("Prepare failed (order items): " . $conn->error);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$orderItemsResult = $stmt->get_result();

$order_items = [];
while ($row = $orderItemsResult->fetch_assoc()) {
     $order_items[] = $row;
}
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation - IDHANY</title>
    <link rel="stylesheet" href="style_order.css">
</head>
<body>
    <header>
        <h1>Confirmation</h1>
        <nav>
            <a href="index.php">STORE</a>
            <a href="logout.php">LOGOUT</a>
        </nav>
    </header>

    <main class="order-confirmation-container">
        <div class="TY">
            <img src="images/JD.jpg" alt="Order confirmation graphic">
            <p>ขอบคุณที่สั่งซื้อสินค้ากับเรา!!</p>
        </div>
        <h2>Order Number: <?php echo htmlspecialchars($order['id']); ?></h2>
        <p>Order Date: <?php echo htmlspecialchars($order['order_date']); ?></p>
        <p>Status: <?php echo htmlspecialchars($order['status']); ?></p>
        <h1>Order List</h1>
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Price/item</th>
                    <th>Sum</th>
                </tr>
            </thead>
            <tbody>
                 <?php
                 $subtotal=0;
                 foreach ($order_items as $item): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                        <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                        <td><?php echo number_format($item['price_per_item'], 2); ?> BAHT</td>
                        <td><?php echo number_format($item['price_per_item'] * $item['quantity'],2) ?> BAHT</td>
                         <?php $subtotal += ($item['price_per_item'] * $item['quantity']);?>
                    </tr>
                <?php endforeach; ?>
            </tbody><br>
            
                <tr>
                    <td colspan="3" style="text-align:right; font-weight:bold">TOTAL </td>
                    <td style="font-weight:bold; white-space: nowrap;"><?php echo number_format($subtotal,2) ?>  BAHT</td>
                </tr>
            
        </table>
        <p class="total-amount">TOTAL: <?php echo number_format($order['total_amount'], 2); ?> BAHT</p>

        <div class="thank-you-footer">
            <span class="thank-you-text">Thank you for ordering the product with us !</span>
            <span class="additional-text"><a href="index.php"><< Back to store</a></span>
        </div>       
    </main>

    <footer>
        <p>© <?php echo date("Y"); ?> My Shop</p>
    </footer>
</body>
</html>