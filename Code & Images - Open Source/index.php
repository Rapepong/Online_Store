<?php
session_start();

require_once 'db_connect.php'; // Connect DB & Start session

// Check if user is logged in, if not redirect to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: without_login.html");
    exit();
}

// --- Fetch Categories ---
$categories_sql = "SELECT id, name FROM categories ORDER BY name ASC";
$categories_result = $conn->query($categories_sql);
$categories = [];
if ($categories_result && $categories_result->num_rows > 0) {
    while ($row = $categories_result->fetch_assoc()) {
        $categories[] = $row;
    }
}

// --- Fetch Products (with Category filtering) ---
$selected_category_id = isset($_GET['category']) ? (int)$_GET['category'] : null;

$products_sql = "SELECT p.id, p.name, p.description, p.price, p.image_url, c.name AS category_name
                 FROM products p
                 LEFT JOIN categories c ON p.category_id = c.id";

// Add WHERE clause if a category is selected
if ($selected_category_id) {
    $products_sql .= " WHERE p.category_id = ?";
    $stmt = $conn->prepare($products_sql);
    $stmt->bind_param("i", $selected_category_id);
} else {
     $products_sql .= " ORDER BY p.name ASC"; // Order by name if showing all
    $stmt = $conn->prepare($products_sql);
}

if ($stmt === false) {
    die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
}

$stmt->execute();
$result = $stmt->get_result();

$products = []; // start products array
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}
$stmt->close();
$conn->close();

// Get current cart counts for header
$cart_count = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) { // ถ้ามี session cart และเป็น array
    $cart_count = array_sum($_SESSION['cart']); // array sum is function to sum all values in the array
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IDHANY Store</title>
    <link rel="stylesheet" href="style_shop.css">
</head>
<body>
    <header>
        <h1>Welcome to Our Store, <span class="username"><?php echo htmlspecialchars($_SESSION['username']) ; ?></span> !!</h1>
        <nav>
            <a href="Home.php">HOME</a>
            <a href="order_history.php" class="his">HISTORY</a>
            <a href="cart.php" class="cart-link">CART <?php if ($cart_count > 0) echo '(' . $cart_count . ')'; ?></a>
            <a href="logout.php" class="out">LOGOUT</a>
        </nav>
    </header>

    <div class="shop-container">
        <aside class="sidebar">
            <h2>Category</h2>
            <ul>
                <li <?php if (!$selected_category_id) echo 'class="active"'; ?>>
                    <a href="index.php">All Products</a>
                </li>
                <?php foreach ($categories as $category): ?>
                    <li <?php if ($selected_category_id == $category['id']) echo 'class="active"'; ?>>
                        <a href="index.php?category=<?php echo $category['id']; ?>">
                            <?php echo htmlspecialchars($category['name']); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </aside>

        <main class="product-grid">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): // ทำแต่ละ card แบบ loop ลูปผ่านอาเรย์ $products ซึ่งเก็บข้อมูลสินค้าทั้งหมด?> 
                    <?php
                        // หาจำนวนสินค้าชิ้นนี้ในตะกร้า
                        $product_id_in_cart = $product['id']; // หาค่า id ของสินค้าชิ้นนี้
                        $quantity_in_cart = isset($_SESSION['cart'][$product_id_in_cart]) ? $_SESSION['cart'][$product_id_in_cart] : 0; // หาว่าใน $_SESSION['cart'] มีสินค้าชิ้นนี้ ($product['id']) หรือไม่ ถ้ามีดึงจำนวนออกมา ถ้าไม่มีให้ใส่เป็น 0
                    ?>
                    <div class="product-card"> <!-- เริ่ม card สินค้า -->
                        <div class="product-image-container"> <!-- for image -->
                            <?php if (!empty($product['image_url']) && file_exists($product['image_url'])): ?>
                                <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <?php else: ?>
                                <img src="images/placeholder.png" alt="No image available">
                            <?php endif; ?>
                        </div>
                        <div class="product-info">
                             <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                             <p class="price"><?php echo number_format($product['price'], 0); ?> BAHT</p>
                             <p class="category">Categories: <?php echo htmlspecialchars($product['category_name'] ?? 'ไม่ระบุ'); ?></p>
                             <div class="quantity-controls">
                                <form action="update_cart.php" method="post" class="qty-form"> <!-- decrement -->
                                     <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                     <input type="hidden" name="action" value="decrement">
                                     <button type="submit" class="qty-btn minus-btn" <?php if ($quantity_in_cart <= 0) echo 'disabled'; ?>>-</button> <!--ใช้เทคนิค AJAX (Asynchronous JavaScript and XML) เพื่อส่งข้อมูลไปยัง Server และรับข้อมูลกลับมาอัปเดตเฉพาะส่วนของหน้าเว็บที่ต้องการ โดยไม่ต้องโหลดหน้าใหม่ทั้งหมด -->
                                 </form>
                                <span class="quantity-display"><?php echo $quantity_in_cart; ?></span> <!-- count quantity -->
                                <form action="update_cart.php" method="post" class="qty-form"> <!-- increment -->
                                     <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                     <input type="hidden" name="action" value="increment">
                                     <button type="submit" class="qty-btn plus-btn">+</button> <!-- เพิ่ม script ข้างล่างนี้ ใช้เทคนิค AJAX (Asynchronous JavaScript and XML) เพื่อส่งข้อมูลไปยัง Server และรับข้อมูลกลับมาอัปเดตเฉพาะส่วนของหน้าเว็บที่ต้องการ โดยไม่ต้องโหลดหน้าใหม่ทั้งหมด -->
                                 </form>
                            </div>
                        </div>
                    </div> <!-- จบ card สินค้า -->
                <?php endforeach; ?>
            <?php else: ?>
                <p class="no-products">No products found in this category.</p>
            <?php endif; ?>
        </main>
    </div>

    <footer>
        <p>© <?php echo date("Y"); ?> IDHANY Shop</p>
    </footer>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const productGrid = document.querySelector('.product-grid');

    if (productGrid) {
        productGrid.addEventListener('submit', function(event) {
            if (event.target.classList.contains('qty-form')) {
                event.preventDefault();

                const form = event.target;
                const formData = new FormData(form);
                const quantityControls = form.closest('.quantity-controls');
                const quantityDisplay = quantityControls.querySelector('.quantity-display');
                const minusButton = quantityControls.querySelector('.minus-btn');
                const plusButton = quantityControls.querySelector('.plus-btn');

                // Disable buttons during request
                if (minusButton) minusButton.disabled = true;
                if (plusButton) plusButton.disabled = true;

                // --- แก้ไขตรงนี้ ---
                fetch('update_cart.php', {
                    method: 'POST',
                    headers: { // <-- เพิ่มบรรทัดนี้
                        'X-Requested-With': 'XMLHttpRequest' // <-- และบรรทัดนี้
                    },          // <-- เพิ่มจุลภาค (comma) ตรงนี้ด้วย
                    body: formData
                })
                // --- สิ้นสุดการแก้ไข ---
                .then(response => {
                    // Optional: เพิ่มการจัดการ error ที่ละเอียดขึ้น (แนะนำ)
                    if (!response.ok) {
                         // ลองตรวจสอบสถานะ 302 โดยเฉพาะ
                         if (response.status === 302) {
                             console.error('Server responded with a redirect (302). Check if X-Requested-With header is correct and handled in PHP.');
                             throw new Error(`Server redirected (${response.status}). Expected JSON.`);
                         }
                         // จัดการ HTTP errors อื่นๆ
                         return response.json().then(errorData => {
                            // พยายามดึงข้อความ error จาก JSON response
                            throw new Error(errorData.error || `HTTP error! Status: ${response.status}`);
                         }).catch((parseError) => {
                            // ถ้า response ไม่ใช่ JSON (เช่น HTML error page)
                            console.error("Response was not valid JSON.", parseError);
                            // ลองอ่าน response เป็น text เพื่อดูว่ามันคืออะไร (สำหรับ Debug)
                            // response.text().then(text => console.error("Raw Server Response:", text));
                            throw new Error(`HTTP error! Status: ${response.status}. Response not JSON.`);
                         });
                    }
                    return response.json(); // Parse JSON ถ้า response ปกติ (status 2xx)
                })
                .then(data => {
                    if (data.success) {
                        // Update quantity display for the specific product
                        if (quantityDisplay) {
                            quantityDisplay.textContent = data.quantity;
                        }

                        // Update overall cart count in the header
                        const cartLink = document.querySelector('.cart-link');
                        if (cartLink) {
                            cartLink.textContent = data.cart_count > 0
                                ? `CART (${data.cart_count})` // Update text as needed
                                : 'CART';
                        }

                        // Re-enable/disable the minus button based on the new quantity
                        if (minusButton) {
                            minusButton.disabled = data.quantity <= 0;
                        }

                    } else {
                        // Handle application-level errors reported by the server
                        alert('เกิดข้อผิดพลาด: ' + (data.error || 'ไม่สามารถอัปเดตตะกร้าได้'));
                        console.error('Cart update error:', data.error || data); // Log the error detail
                    }
                })
                .catch(error => {
                    // Handle network errors or exceptions during fetch/processing
                    console.error('Fetch Error:', error);
                     // แสดงข้อความ error ที่ละเอียดขึ้น
                    alert('เกิดข้อผิดพลาดในการเชื่อมต่อ: ' + error.message);
                 })
                 .finally(() => {
                    // Always re-enable plus button
                    if (plusButton) plusButton.disabled = false;
                    // Re-check and enable/disable minus button based on the final displayed quantity
                    if (minusButton && quantityDisplay) {
                         // Make sure to parse the text content as an integer
                         const currentQty = parseInt(quantityDisplay.textContent, 10);
                         // ตรวจสอบว่าเป็นตัวเลขที่ถูกต้องก่อนเปรียบเทียบ
                         if (!isNaN(currentQty)) {
                            minusButton.disabled = currentQty <= 0;
                         } else {
                            // ถ้าอ่านค่าไม่ได้ อาจจะ disable ไว้ก่อนเพื่อความปลอดภัย
                            minusButton.disabled = true;
                            console.warn("Could not parse quantity display for minus button state.");
                         }
                    } else if (minusButton) {
                         // Fallback if display not found, re-enable cautiously (อาจไม่ปลอดภัย)
                         // minusButton.disabled = false;
                         // หรือ disable ไปเลยถ้าหาไม่เจอ
                         minusButton.disabled = true;
                    }
                 });
            }
        });
    } else {
        console.error("Element with class 'product-grid' not found for event delegation.");
    }
});
</script>
</body>
</html>