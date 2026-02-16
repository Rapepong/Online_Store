<?php
require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check if cart is empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php?error=empty_cart");
    exit();
}

$user_id = $_SESSION['user_id'];
$cart = $_SESSION['cart'];
$total_amount = 0;

// Fetch product prices and calculate total amount
$product_ids = array_keys($cart);
$placeholders = implode(',', array_fill(0, count($product_ids), '?'));
$types = str_repeat('i', count($product_ids));

$sql = "SELECT id, price FROM products WHERE id IN ($placeholders)";
$stmt = $conn->prepare($sql);
if (!$stmt) {
     error_log("Prepare failed: " . $conn->error);
     header("Location: cart.php?error=db_error"); // generic error
     exit();
}

$stmt->bind_param($types, ...$product_ids);
$stmt->execute();
$result = $stmt->get_result();

$productPrices = [];
while ($row = $result->fetch_assoc()) {
    $productPrices[$row['id']] = $row['price'];
}
$stmt->close();

// Begin transaction
$conn->begin_transaction();

try {
    // Calculate total and insert order
    foreach ($cart as $product_id => $quantity) {
         if (!isset($productPrices[$product_id])) {
             throw new Exception("Product ID $product_id not found in productPrices");
         }
        $price_per_item = $productPrices[$product_id];
        $total_amount += $price_per_item * $quantity;
    }

    $sql = "INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, 'In Progress')";
    $stmt = $conn->prepare($sql);
    if (!$stmt) throw new Exception("Prepare failed (order insert): " . $conn->error);
    $stmt->bind_param("id", $user_id, $total_amount);
    $stmt->execute();
    $order_id = $conn->insert_id; // Get the newly inserted order ID
    $stmt->close();

    // Insert order items
    $sql = "INSERT INTO order_items (order_id, product_id, quantity, price_per_item) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) throw new Exception("Prepare failed (order item insert): " . $conn->error);

    foreach ($cart as $product_id => $quantity) {
         if (!isset($productPrices[$product_id])) {
             throw new Exception("Product ID $product_id not found in productPrices when inserting order items");
         }
         $price_per_item = $productPrices[$product_id];
         $stmt->bind_param("iiid", $order_id, $product_id, $quantity, $price_per_item);
         $stmt->execute();
    }
    $stmt->close();

        // --- จุดที่ต้องเพิ่ม --- ลบข้อมูลก่อนสั่งซื้อใน database ด้วย ไม่งั้นมันจะเพิ่มแบบจำนวนสั่งซื้อ+1
    // ลบข้อมูลตะกร้าถาวรในฐานข้อมูลของผู้ใช้นี้ หลังจากสั่งซื้อสำเร็จ
    $sql_clear_db_cart = "DELETE FROM user_carts WHERE user_id = ?";
    $stmt_clear_db_cart = $conn->prepare($sql_clear_db_cart);
    if (!$stmt_clear_db_cart) {
        // ถ้า prepare ล้มเหลว ให้โยน exception เพื่อ rollback
        throw new Exception("Prepare failed (clear db cart): " . $conn->error);
    }
    // ใช้ $user_id ที่ได้มาจาก $_SESSION['user_id'] ด้านบนของไฟล์ process_order.php
    $stmt_clear_db_cart->bind_param("i", $user_id);
    $stmt_clear_db_cart->execute();
    $stmt_clear_db_cart->close();
    // --- สิ้นสุดจุดที่ต้องเพิ่ม ---

    // Clear cart and commit transaction
    $_SESSION['cart'] = [];
    $conn->commit();

    // Redirect to confirmation page
    header("Location: order_confirmation.php?order_id=" . $order_id);
    exit();

} catch (Exception $e) {
    $conn->rollback();
    error_log("Order processing error: " . $e->getMessage() . " SQL: " . $sql);
    header("Location: cart.php?error=order_failed"); // Generic error
    exit();
}

$conn->close();
?>