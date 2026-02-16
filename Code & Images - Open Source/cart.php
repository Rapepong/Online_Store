<?php
require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$cart_items = [];
$total_price = 0.00;
$product_details = [];

// Use Session cart as the source of truth for display *after* login/update
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $product_ids = array_keys($_SESSION['cart']);

    if (!empty($product_ids)) {
        $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
        $types = str_repeat('i', count($product_ids));

        // Fetch product details for items currently in session cart
        $stmt = $conn->prepare("SELECT id, name, price, image_url FROM products WHERE id IN ($placeholders)");
        if ($stmt === false) {
             die("Prepare failed (fetch products): (" . $conn->errno . ") " . $conn->error);
        }
        $stmt->bind_param($types, ...$product_ids);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $product_details[$row['id']] = $row;
        }
        $stmt->close();

        // Build cart items array based on session quantities and fetched details
        foreach ($_SESSION['cart'] as $product_id => $quantity) {
             if (isset($product_details[$product_id])) {
                $product = $product_details[$product_id];
                $subtotal = $product['price'] * $quantity;
                $cart_items[] = [
                    'id' => $product_id,
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                    'image_url' => $product['image_url'] ?? null
                ];
                $total_price += $subtotal;
             } else {
                 // Product in session but not found in DB (maybe deleted recently)
             }
        }
    } else {
         unset($_SESSION['cart']); // Session cart array exists but is empty
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart - IDHANY</title>
    <link rel="stylesheet" href="style_cart.css">
</head>
<body>
    <header>
        <h1>YOUR CART</h1>
        <nav>
            <a href="index.php">HOME</a>
            <a href="logout.php">LOGOUT</a>
        </nav>
    </header>

    <main class="cart-container">
        <?php if (!empty($cart_items)): ?>
            <table>
                <thead>
                    <tr>
                        <th></th>
                        <th></th>
                        <th>Product</th>
                        <th>Price/Piece</th>
                        <th>Quantity</th>
                        <th>Sum</th>
                        <!--<th></th>--> <!-- Optional: Actions column -->
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart_items as $item): ?>
                        <tr>
                            <td>
                                <!-- Example: Remove button form -->
                                <form action="update_cart.php" method="post" style="display:inline;">
                                     <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                     <input type="hidden" name="action" value="decrement">
                                     <button type="submit" class="remove-btn">Delete (-1)</button>
                                </form>
                                
                            </td>
                            <td class="cart-item-image">
                                <?php $img_path = !empty($item['image_url']) && file_exists($item['image_url']) ? $item['image_url'] : 'images/placeholder.png'; ?>
                                <img src="<?php echo htmlspecialchars($img_path); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                            </td>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td><?php echo number_format($item['price'], 2); ?> BAHT</td>
                            <td>
                                <!-- Display quantity, maybe add +/- buttons here too for consistency -->
                                <?php echo $item['quantity']; ?>
                            </td>
                            <td><?php echo number_format($item['subtotal'], 2); ?> BAHT</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5" class="total-label">Total:</td>
                        <td class="total-price"><?php echo number_format($total_price, 2); ?> BAHT</td>
                        <!--<td></td>-->
                    </tr>
                </tfoot>
            </table>
            <div class="cart-actions">
                <!-- ในส่วน <div class="cart-actions"> -->
                <form action="update_cart.php" method="post" id="clear-cart-form"> <!-- เพิ่ม ID ให้ form -->
                    <input type="hidden" name="action" value="clear_cart">
                    <button type="submit" class="clear-cart-btn" id="clear-cart-btn">Clear cart</button> <!-- เพิ่ม ID ให้ button -->
                </form>
                <form action="process_order.php" method="post">
                    <button type="submit" class="checkout-button">Place Order</button>
                </form>
                 <!-- Clear cart button -->
            </div>
        <?php else: ?>
            <h3 class="empty-cart">Your cart is empty.</h3>
            <p class="empty-cart"><a href="index.php">- Click for back to The shop -</a></p>
        <?php endif; ?>
    </main>

    <footer>
        <p>© <?php echo date("Y"); ?> My Shop</p>
    </footer>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // เลือกปุ่มและฟอร์มด้วย ID ที่เราเพิ่มเข้าไป
    const clearCartBtn = document.getElementById('clear-cart-btn');
    const clearCartForm = document.getElementById('clear-cart-form');
    let confirmTimeout = null; // ตัวแปรสำหรับเก็บ timeout ID

    if (clearCartBtn && clearCartForm) {
        const originalButtonText = clearCartBtn.textContent; // เก็บข้อความเดิมของปุ่ม
        const confirmButtonText = "Sure?"; // ข้อความตอนให้ยืนยัน (เปลี่ยนได้)

        clearCartBtn.addEventListener('click', function(event) {
            // ตรวจสอบสถานะปัจจุบันของปุ่ม (ผ่าน data attribute)
            if (clearCartBtn.dataset.confirmed === 'true') {
                clearTimeout(confirmTimeout); // ล้าง timeout ที่ตั้งไว้ (ถ้ามี)
                return; // ไม่ต้องทำ preventDefault แล้ว ปล่อยให้ submit

            } else {
                // --- คลิกครั้งแรก ---
                event.preventDefault(); // *** สำคัญ: หยุดการ submit ฟอร์มทันที ***

                // เปลี่ยนข้อความปุ่มเป็น "ยืนยัน?"
                clearCartBtn.textContent = confirmButtonText;
                // ตั้งค่าสถานะว่ากำลังรอการยืนยัน
                clearCartBtn.dataset.confirmed = 'true';

                // ตั้งเวลาให้ปุ่มกลับเป็นเหมือนเดิมถ้าไม่กดยืนยันใน X วินาที
                // เคลียร์ timeout เก่าก่อน (ถ้าผู้ใช้คลิกรัวๆ)
                clearTimeout(confirmTimeout);
                confirmTimeout = setTimeout(() => {
                    clearCartBtn.textContent = originalButtonText; // คืนข้อความเดิม
                    clearCartBtn.dataset.confirmed = 'false'; // คืนสถานะเดิม
                }, 3500); // 3500 มิลลิวินาที = 3.5 วินาที (ปรับเวลาได้)
            }
        });

        document.addEventListener('click', function(event) {
            // ถ้าคลิกนอกปุ่ม "ยืนยัน" และปุ่มกำลังรอการยืนยันอยู่
            if (event.target !== clearCartBtn && clearCartBtn.dataset.confirmed === 'true') {
                 clearTimeout(confirmTimeout); // ล้าง timeout
                 clearCartBtn.textContent = originalButtonText; // คืนข้อความเดิม
                 clearCartBtn.dataset.confirmed = 'false'; // คืนสถานะเดิม
            }
        });
    }
});
</script>
</body>
</html>