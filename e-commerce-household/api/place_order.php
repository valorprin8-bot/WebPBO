<?php
require_once '../config/database.php';
require_once '../auth/auth_check.php';
checkRole('customer');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../customer/cart.php');
    exit();
}

// Check if cart is empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    $_SESSION['error'] = 'Keranjang Anda kosong';
    header('Location: ../customer/cart.php');
    exit();
}

$conn = getDBConnection();
$conn->begin_transaction();

try {
    $user_id = $_SESSION['user_id'];
    $total_amount = 0;
    
    // Validate stock and calculate total
    foreach ($_SESSION['cart'] as $product_id => $item) {
        $stmt = $conn->prepare("SELECT stock, price FROM products WHERE id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            throw new Exception("Produk tidak ditemukan");
        }
        
        $product = $result->fetch_assoc();
        
        if ($product['stock'] < $item['quantity']) {
            throw new Exception("Stok tidak mencukupi untuk " . $item['name']);
        }
        
        $total_amount += $product['price'] * $item['quantity'];
        $stmt->close();
    }
    
    // Create order
    $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, 'pending')");
    $stmt->bind_param("id", $user_id, $total_amount);
    $stmt->execute();
    $order_id = $conn->insert_id;
    $stmt->close();
    
    // Insert order items and update stock
    foreach ($_SESSION['cart'] as $product_id => $item) {
        // Insert order item
        $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiid", $order_id, $product_id, $item['quantity'], $item['price']);
        $stmt->execute();
        $stmt->close();
        
        // Update product stock
        $stmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
        $stmt->bind_param("ii", $item['quantity'], $product_id);
        $stmt->execute();
        $stmt->close();
    }
    
    // Commit transaction
    $conn->commit();
    
    // Clear cart
    $_SESSION['cart'] = [];
    
    $_SESSION['success'] = 'Pesanan berhasil dibuat! ID Pesanan: #' . $order_id;
    header('Location: ../customer/orders.php');
    
} catch (Exception $e) {
    $conn->rollback();
    $_SESSION['error'] = 'Gagal membuat pesanan: ' . $e->getMessage();
    header('Location: ../customer/cart.php');
}

$conn->close();
exit();
?>
