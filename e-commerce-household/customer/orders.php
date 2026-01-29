<?php
require_once '../config/database.php';
require_once '../auth/auth_check.php';
checkRole('customer');

$user_id = $_SESSION['user_id'];

// Get user orders
$conn = getDBConnection();
$sql = "SELECT o.*, COUNT(oi.id) as item_count 
        FROM orders o 
        LEFT JOIN order_items oi ON o.id = oi.order_id 
        WHERE o.user_id = ? 
        GROUP BY o.id 
        ORDER BY o.created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$orders = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
}
$stmt->close();

$success = isset($_SESSION['success']) ? $_SESSION['success'] : '';
$error = isset($_SESSION['error']) ? $_SESSION['error'] : '';
unset($_SESSION['success'], $_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - Toko Rumah Tangga</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div class="container">
            <div class="logo">🏠 Toko Rumah Tangga</div>
            <ul>
                <li><a href="../index.php">Beranda</a></li>
                <li><a href="products.php">Produk</a></li>
                <li><a href="cart.php">Keranjang</a></li>
                <li><a href="orders.php">Pesanan Saya</a></li>
                <li><a href="../auth/logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <!-- Orders Section -->
    <div class="dashboard">
        <div class="container">
            <h2 class="section-title">Pesanan Saya</h2>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if (empty($orders)): ?>
                <div class="empty-state">
                    <div style="font-size: 4rem; margin-bottom: 1rem;">📦</div>
                    <h3>Belum Ada Pesanan</h3>
                    <p>Anda belum memiliki pesanan</p>
                    <a href="products.php" class="btn btn-primary" style="margin-top: 1rem;">Mulai Belanja</a>
                </div>
            <?php else: ?>
                <?php foreach ($orders as $order): ?>
                    <?php
                    // Get order items
                    $stmt = $conn->prepare("SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
                    $stmt->bind_param("i", $order['id']);
                    $stmt->execute();
                    $items_result = $stmt->get_result();
                    $items = [];
                    while($item = $items_result->fetch_assoc()) {
                        $items[] = $item;
                    }
                    $stmt->close();
                    ?>
                    
                    <div class="order-card">
                        <div class="order-header">
                            <div>
                                <div class="order-id">Pesanan #<?php echo $order['id']; ?></div>
                                <div style="color: #666; font-size: 0.9rem; margin-top: 0.3rem;">
                                    <?php echo date('d M Y H:i', strtotime($order['created_at'])); ?>
                                </div>
                            </div>
                            <div class="order-status status-<?php echo $order['status']; ?>">
                                <?php
                                $status_text = [
                                    'pending' => 'Menunggu',
                                    'processing' => 'Diproses',
                                    'shipped' => 'Dikirim',
                                    'delivered' => 'Selesai',
                                    'cancelled' => 'Dibatalkan'
                                ];
                                echo $status_text[$order['status']];
                                ?>
                            </div>
                        </div>
                        
                        <div class="order-items">
                            <h4 style="margin-bottom: 1rem;">Item Pesanan:</h4>
                            <?php foreach ($items as $item): ?>
                                <div class="order-item">
                                    <div>
                                        <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                                        <span style="color: #666;"> x<?php echo $item['quantity']; ?></span>
                                    </div>
                                    <div>Rp <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="order-total">
                            <span>Total:</span>
                            <span style="color: #667eea;">Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <?php $conn->close(); ?>
    <script src="../assets/js/main.js"></script>
</body>
</html>
