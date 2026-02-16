<?php
session_start();

require_once 'db_connect.php';
$message = '';

if (isset($_SESSION['user_id'])) {
    header("Location: Home.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $message = "กรุณากรอกชื่อผู้ใช้และรหัสผ่าน";
    } else {
        $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
        if ($stmt) {
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();
                if (password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];

                    // ----- Load Cart from DB to Session -----
                    $_SESSION['cart'] = []; // Clear session cart first
                    $user_id = $user['id'];
                    $cart_stmt = $conn->prepare("SELECT product_id, quantity FROM user_carts WHERE user_id = ?");
                    if ($cart_stmt) {
                        $cart_stmt->bind_param("i", $user_id);
                        $cart_stmt->execute();
                        $cart_result = $cart_stmt->get_result();
                        while ($cart_item = $cart_result->fetch_assoc()) {
                            $_SESSION['cart'][$cart_item['product_id']] = $cart_item['quantity'];
                        }
                        $cart_stmt->close();
                    } else {
                        error_log("Failed to prepare statement for loading cart: " . $conn->error);
                        $message = "เกิดข้อผิดพลาดในการโหลดข้อมูลตะกร้า"; // Show generic error to user
                    }
                    // ----- End Load Cart -----

                    if (empty($message)) { // Only redirect if no cart loading error occurred
                         header("Location: Home.php");
                         exit();
                    }

                } else {
                    $message = "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง";
                }
            } else {
                $message = "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง";
            }
            $stmt->close();
        } else {
             $message = "Prepare statement failed: " . $conn->error;
        }
    }
}
// Close connection only if not redirected
if (!headers_sent()) {
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - IDHANY</title>
    <link rel="stylesheet" href="style_auth.css">
</head>
<body>
    <div class="auth-container">
        <h2>Login</h2>
        <?php if (!empty($message)): ?>
            <p class="message error"><?php echo $message; ?></p>
        <?php endif; ?>
        <form action="login.php" method="post">
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Login</button>
        </form>
        <p>Don't have an account ? <a href="register.php">Register</a></p>
        <div class="back">
            <p><a href="Home.php"> << Back to Home</a></p>
        </div>
    </div>
</body>
</html>