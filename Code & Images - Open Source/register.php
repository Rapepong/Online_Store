<?php
require_once 'db_connect.php';
$message = '';
$message_type = 'error'; // 'error' or 'success'

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($username) || empty($password) || empty($confirm_password)) {
        $message = "Please fill the information.";
    } elseif ($password !== $confirm_password) {
        $message = "Password confirmation does not match.";
    } elseif (strlen($password) < 6) { // Example: Minimum password length
         $message = "Password At least 6 characters";
    } else {
        $stmt_check = $conn->prepare("SELECT id FROM users WHERE username = ?");
        if ($stmt_check) {
            $stmt_check->bind_param("s", $username);
            $stmt_check->execute();
            $stmt_check->store_result();

            if ($stmt_check->num_rows > 0) {
                $message = "This username already exists.";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt_insert = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
                if ($stmt_insert) {
                    $stmt_insert->bind_param("ss", $username, $hashed_password);
                    if ($stmt_insert->execute()) {
                        $message = "Registration Successful!  <a href='login.php'>LOGIN</a>";
                        $message_type = 'success';
                    } else {
                        $message = "Error signing up: " . $stmt_insert->error;
                    }
                    $stmt_insert->close();
                } else {
                     $message = "Prepare statement failed (insert): " . $conn->error;
                }
            }
            $stmt_check->close();
        } else {
            $message = "Prepare statement failed (check): " . $conn->error;
        }
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - IDHANY</title>
    <link rel="stylesheet" href="style_auth.css">
</head>
<body>
    <div class="auth-container">
        <h2>Register</h2>
        <?php if (!empty($message)): ?>
            <p class="message <?php echo $message_type; ?>"><?php echo $message; ?></p>
        <?php endif; ?>
        <form action="register.php" method="post" novalidate> <!-- post method -->
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
            </div>
            <div class="form-group">
                <label for="password">Password: (At least 6 characters):</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirm Password:</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>
            <button type="submit">Register</button>
        </form>
        <p>Does an account exist ? <a href="login.php">Login</a></p>
        <div class="back">
            <p><a href="Home.php"> << Back to Home</a></p>
        </div>
    </div>
</body>
</html>