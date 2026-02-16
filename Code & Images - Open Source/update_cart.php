<?php
require_once 'db_connect.php'; // Connect DB & Start session

// --- Function to send JSON response and exit ---
function sendJsonResponse($data) {
    header('Content-Type: application/json');
    echo json_encode($data);
    exit();
}

// --- Function to redirect and exit ---
function redirect($url) {
    header("Location: " . $url);
    exit();
}

// --- Check user login ---
if (!isset($_SESSION['user_id'])) {
    // Check if it's an AJAX request
    $is_ajax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
    if ($is_ajax) {
         http_response_code(403); // Forbidden
         sendJsonResponse(['success' => false, 'error' => 'กรุณาเข้าสู่ระบบก่อน']);
    } else {
        // For regular form submissions, redirect to login
        redirect('login.php');
    }
}

$user_id = $_SESSION['user_id'];

// --- Process POST requests ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $product_id = isset($_POST['product_id']) ? filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT) : null;

    // Check if the current request is AJAX
    $is_ajax_request = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

    // ==============================================
    // Handle actions: increment / decrement
    // (Can be called via AJAX from index.php or Form from cart.php for decrement)
    // ==============================================
    if ($action === 'increment' || $action === 'decrement') {
        // Product ID is required for these actions
        if (!$product_id) {
            if ($is_ajax_request) {
                sendJsonResponse(['success' => false, 'error' => 'Product ID ไม่ถูกต้อง', 'action' => $action]);
            } else {
                $_SESSION['cart_error'] = 'Product ID ไม่ถูกต้อง';
                redirect('cart.php'); // Redirect if it's a form post
            }
        }

        $conn->begin_transaction();
        try {
            // Lock the row for update to prevent race conditions (optional but recommended for high traffic)
            // $stmt_check = $conn->prepare("SELECT quantity FROM user_carts WHERE user_id = ? AND product_id = ? FOR UPDATE");
            // If not using FOR UPDATE, the logic below is generally sufficient for moderate traffic
             $stmt_check = $conn->prepare("SELECT quantity FROM user_carts WHERE user_id = ? AND product_id = ?");

            if (!$stmt_check) throw new Exception("Prepare failed (check): " . $conn->error);
            $stmt_check->bind_param("ii", $user_id, $product_id);
            $stmt_check->execute();
            $result_check = $stmt_check->get_result();
            $current_db_quantity = ($row = $result_check->fetch_assoc()) ? (int)$row['quantity'] : 0;
            $stmt_check->close();

            $new_quantity = $current_db_quantity; // Start with current quantity
            $db_updated = false;

            if ($action === 'increment') {
                $new_quantity = $current_db_quantity + 1;
                // Optional: Check product stock limit here if necessary before proceeding

                $stmt_update = $conn->prepare("INSERT INTO user_carts (user_id, product_id, quantity) VALUES (?, ?, 1) ON DUPLICATE KEY UPDATE quantity = quantity + 1");
                // Using quantity = quantity + 1 is safer against race conditions than setting absolute value
                if (!$stmt_update) throw new Exception("Prepare failed (insert/update inc): " . $conn->error);
                $stmt_update->bind_param("ii", $user_id, $product_id);
                if (!$stmt_update->execute()) throw new Exception("Database update failed (inc): " . $stmt_update->error);
                $db_updated = $stmt_update->affected_rows > 0; // Check if update happened
                $stmt_update->close();
                // Re-fetch the quantity if needed after ON DUPLICATE KEY UPDATE if $new_quantity is critical for response
                 // $new_quantity = $current_db_quantity + 1; // Or fetch again for absolute certainty


            } elseif ($action === 'decrement') {
                if ($current_db_quantity > 0) {
                    $new_quantity = $current_db_quantity - 1;

                    if ($new_quantity > 0) {
                        // Update quantity if it's still > 0
                        $stmt_update = $conn->prepare("UPDATE user_carts SET quantity = ? WHERE user_id = ? AND product_id = ? AND quantity > 0"); // Added quantity > 0 check
                        if (!$stmt_update) throw new Exception("Prepare failed (update dec): " . $conn->error);
                        $stmt_update->bind_param("iii", $new_quantity, $user_id, $product_id);
                        if (!$stmt_update->execute()) throw new Exception("Database update failed (dec): " . $stmt_update->error);
                        $db_updated = $stmt_update->affected_rows > 0;
                        $stmt_update->close();
                    } else {
                        // Quantity becomes 0, delete the row
                        $stmt_delete = $conn->prepare("DELETE FROM user_carts WHERE user_id = ? AND product_id = ?");
                        if (!$stmt_delete) throw new Exception("Prepare failed (delete dec): " . $conn->error);
                        $stmt_delete->bind_param("ii", $user_id, $product_id);
                        if (!$stmt_delete->execute()) throw new Exception("Database delete failed (dec): " . $stmt_delete->error);
                        $db_updated = $stmt_delete->affected_rows > 0;
                        $stmt_delete->close();
                    }
                } else {
                    // Current quantity is already 0 or item doesn't exist
                    $new_quantity = 0;
                    $db_updated = true; // Indicate success as no change needed
                }
            }

            // Commit transaction
            $conn->commit();

            // Update Session Cart AFTER successful commit
            // Ensure session cart is initialized
             if (!isset($_SESSION['cart'])) {
                 $_SESSION['cart'] = [];
             }

            if ($new_quantity > 0) {
                $_SESSION['cart'][$product_id] = $new_quantity;
            } else {
                unset($_SESSION['cart'][$product_id]);
                if (empty($_SESSION['cart'])) { // If cart becomes empty after removal
                    unset($_SESSION['cart']); // Completely remove empty cart array
                }
            }

            // --- Respond based on request type ---
            if ($is_ajax_request) {
                sendJsonResponse([
                    'success' => true,
                    'quantity' => $new_quantity, // Send the final calculated quantity
                    'product_id' => $product_id,
                    'cart_count' => array_sum($_SESSION['cart'] ?? []) // Calculate current total count
                ]);
            } else {
                // It was a form submission (likely from cart.php's decrement button)
                redirect('cart.php'); // Redirect back to the cart page
            }


        } catch (Exception $e) {
            $conn->rollback();
            error_log("Cart update error ($action) for user $user_id, product $product_id: " . $e->getMessage());

            // --- Respond based on request type ---
            if ($is_ajax_request) {
                 http_response_code(500); // Internal Server Error
                 sendJsonResponse(['success' => false, 'error' => 'เกิดข้อผิดพลาดในการอัปเดตตะกร้าสินค้า', 'product_id' => $product_id]);
            } else {
                 $_SESSION['cart_error'] = 'เกิดข้อผิดพลาดในการอัปเดตตะกร้าสินค้า';
                 redirect('cart.php'); // Redirect back to the cart page with error flash message
            }
        }

    // ==============================================
    // Handle Form action: clear_cart (Only from cart.php form)
    // ==============================================
    } elseif ($action === 'clear_cart') {
        // This action should only come from a non-AJAX form submission
        $conn->begin_transaction();
        try {
            // Delete all items for the user from the database cart
            $stmt_clear = $conn->prepare("DELETE FROM user_carts WHERE user_id = ?");
             if (!$stmt_clear) throw new Exception("Prepare failed (clear): " . $conn->error);
            $stmt_clear->bind_param("i", $user_id);
            if (!$stmt_clear->execute()) {
                 throw new Exception("Database clear failed: " . $stmt_clear->error);
            }
            $stmt_clear->close();

            // Commit transaction
            $conn->commit();

            // Clear the session cart
            unset($_SESSION['cart']);

            // Optional: Set a success message
            // $_SESSION['cart_message'] = 'ล้างตะกร้าสินค้าเรียบร้อยแล้ว';

            // Redirect back to the cart page
            redirect('cart.php');

        } catch (Exception $e) {
            $conn->rollback();
            error_log("Cart update error (clear_cart) for user $user_id: " . $e->getMessage());
            // Optional: Set an error message
             $_SESSION['cart_error'] = 'เกิดข้อผิดพลาดในการล้างตะกร้า';
            redirect('cart.php');
        }

    // ==============================================
    // Handle Unknown Action
    // ==============================================
    } else {
        // Unknown action
        error_log("Unknown cart action '$action' for user $user_id");
        if ($is_ajax_request) {
            sendJsonResponse(['success' => false, 'error' => 'การดำเนินการไม่รู้จัก']);
        } else {
            $_SESSION['cart_error'] = 'การดำเนินการไม่ถูกต้อง';
            redirect('cart.php'); // Or redirect('index.php');
        }
    }

} else {
    // Invalid request method or missing action parameter
    error_log("Invalid request to update_cart.php (Method: {$_SERVER['REQUEST_METHOD']}, Action: ".(isset($_POST['action']) ? $_POST['action'] : 'Not Set').")");
    $is_ajax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
    if ($is_ajax) {
        http_response_code(400); // Bad Request
        sendJsonResponse(['success' => false, 'error' => 'คำขอไม่ถูกต้อง']);
    } else {
        // Redirect for non-AJAX requests
        redirect('cart.php'); // Or redirect('index.php');
    }
}

// Close connection if open (though exit() usually handles this)
if (isset($conn) && $conn instanceof mysqli && $conn->thread_id) {
     $conn->close();
}
?>