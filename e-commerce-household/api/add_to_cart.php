<?php
require_once '../config/database.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Silakan login terlebih dahulu']);
    exit();
}

// Initialize cart in session if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$action = isset($_POST['action']) ? $_POST['action'] : (isset($_GET['action']) ? $_GET['action'] : '');

// Get cart count
if ($action === 'count') {
    $count = 0;
    foreach ($_SESSION['cart'] as $item) {
        $count += $item['quantity'];
    }
    echo json_encode(['success' => true, 'count' => $count]);
    exit();
}

// Add to cart
if ($action === 'add') {
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    
    if ($product_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'ID produk tidak valid']);
        exit();
    }
    
    // Check if product exists and has stock
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT id, name, price, stock FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Produk tidak ditemukan']);
        exit();
    }
    
    $product = $result->fetch_assoc();
    
    if ($product['stock'] <= 0) {
        echo json_encode(['success' => false, 'message' => 'Stok produk habis']);
        exit();
    }
    
    // Check if product already in cart
    if (isset($_SESSION['cart'][$product_id])) {
        // Check if adding one more exceeds stock
        if ($_SESSION['cart'][$product_id]['quantity'] + 1 > $product['stock']) {
            echo json_encode(['success' => false, 'message' => 'Jumlah melebihi stok tersedia']);
            exit();
        }
        $_SESSION['cart'][$product_id]['quantity']++;
    } else {
        $_SESSION['cart'][$product_id] = [
            'id' => $product['id'],
            'name' => $product['name'],
            'price' => $product['price'],
            'quantity' => 1,
            'stock' => $product['stock']
        ];
    }
    
    $stmt->close();
    $conn->close();
    
    echo json_encode(['success' => true, 'message' => 'Produk berhasil ditambahkan ke keranjang']);
    exit();
}

// Update cart quantity
if ($action === 'update') {
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 0;
    
    if ($product_id <= 0 || $quantity < 0) {
        echo json_encode(['success' => false, 'message' => 'Data tidak valid']);
        exit();
    }
    
    if ($quantity === 0) {
        unset($_SESSION['cart'][$product_id]);
        echo json_encode(['success' => true, 'message' => 'Produk dihapus dari keranjang']);
        exit();
    }
    
    // Check stock
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT stock FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Produk tidak ditemukan']);
        exit();
    }
    
    $product = $result->fetch_assoc();
    
    if ($quantity > $product['stock']) {
        echo json_encode(['success' => false, 'message' => 'Jumlah melebihi stok tersedia']);
        exit();
    }
    
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity'] = $quantity;
    }
    
    $stmt->close();
    $conn->close();
    
    echo json_encode(['success' => true, 'message' => 'Keranjang berhasil diupdate']);
    exit();
}

// Remove from cart
if ($action === 'remove') {
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    
    if ($product_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'ID produk tidak valid']);
        exit();
    }
    
    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
        echo json_encode(['success' => true, 'message' => 'Produk berhasil dihapus dari keranjang']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Produk tidak ada di keranjang']);
    }
    exit();
}

// Clear cart
if ($action === 'clear') {
    $_SESSION['cart'] = [];
    echo json_encode(['success' => true, 'message' => 'Keranjang berhasil dikosongkan']);
    exit();
}

echo json_encode(['success' => false, 'message' => 'Aksi tidak valid']);
?>
