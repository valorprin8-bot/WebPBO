<?php
require_once '../config/database.php';
require_once '../auth/auth_check.php';

header('Content-Type: application/json');

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$action = isset($_POST['action']) ? $_POST['action'] : '';

// Delete product
if ($action === 'delete') {
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    
    if ($product_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'ID produk tidak valid']);
        exit();
    }
    
    $conn = getDBConnection();
    
    // Check if product exists in any orders
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM order_items WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    if ($row['count'] > 0) {
        echo json_encode(['success' => false, 'message' => 'Produk tidak dapat dihapus karena sudah ada dalam pesanan']);
        $stmt->close();
        $conn->close();
        exit();
    }
    $stmt->close();
    
    // Delete product
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Produk berhasil dihapus']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menghapus produk']);
    }
    
    $stmt->close();
    $conn->close();
    exit();
}

// Update order status
if ($action === 'update_order') {
    $order_id = isset($_POST['order_id']) ? intval($_POST['order_id']) : 0;
    $status = isset($_POST['status']) ? trim($_POST['status']) : '';
    
    $valid_statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
    
    if ($order_id <= 0 || !in_array($status, $valid_statuses)) {
        echo json_encode(['success' => false, 'message' => 'Data tidak valid']);
        exit();
    }
    
    $conn = getDBConnection();
    
    // If cancelling order, restore stock
    if ($status === 'cancelled') {
        // Get current order status
        $stmt = $conn->prepare("SELECT status FROM orders WHERE id = ?");
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            echo json_encode(['success' => false, 'message' => 'Pesanan tidak ditemukan']);
            $stmt->close();
            $conn->close();
            exit();
        }
        
        $order = $result->fetch_assoc();
        $stmt->close();
        
        // Only restore stock if order was not already cancelled
        if ($order['status'] !== 'cancelled') {
            // Get order items
            $stmt = $conn->prepare("SELECT product_id, quantity FROM order_items WHERE order_id = ?");
            $stmt->bind_param("i", $order_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            // Restore stock for each item
            while ($item = $result->fetch_assoc()) {
                $update_stmt = $conn->prepare("UPDATE products SET stock = stock + ? WHERE id = ?");
                $update_stmt->bind_param("ii", $item['quantity'], $item['product_id']);
                $update_stmt->execute();
                $update_stmt->close();
            }
            $stmt->close();
        }
    }
    
    // Update order status
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $order_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Status pesanan berhasil diupdate']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal mengupdate status pesanan']);
    }
    
    $stmt->close();
    $conn->close();
    exit();
}

echo json_encode(['success' => false, 'message' => 'Aksi tidak valid']);
?>
