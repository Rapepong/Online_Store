<?php
require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch order history
$sql = "SELECT id, order_date, total_amount, status FROM orders WHERE user_id = ? ORDER BY order_date DESC";
$stmt = $conn->prepare($sql);
if (!$stmt) die("Prepare failed: " . $conn->error);

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$orders = [];
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>History - IDHANY</title>
    <link rel="stylesheet" href="style_order.css">
</head>
<body>
    <header>
        <h1>HISTORY</h1>
        <nav>
            <a href="index.php">Store</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <main class="order-history-container">
        <h2>Order History</h2>

        <?php if (empty($orders)): ?>
            <p> - No order history yet.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Order Date</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th></th>  <!-- View Details -->
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($order['id']); ?></td>
                            <td><?php echo htmlspecialchars($order['order_date']); ?></td>
                            <td><?php echo number_format($order['total_amount'], 2); ?> Baht</td>
                            <td><?php echo htmlspecialchars($order['status']); ?></td>
                            <td>
                                <a href="order_confirmation.php?order_id=<?php echo htmlspecialchars($order['id']); ?>">Detail</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>

    <footer>
        <p>© <?php echo date("Y"); ?> My Shop</p>
    </footer>
</body>
</html>