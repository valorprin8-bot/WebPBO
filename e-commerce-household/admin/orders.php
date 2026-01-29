<?php
require_once '../config/database.php';
require_once '../auth/auth_check.php';
checkRole('admin');

$conn = getDBConnection();

// Get all orders with user information
$sql = "SELECT o.*, u.username, u.email FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC";
$result = $conn->query($sql);
$orders = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
}

$success = isset($_SESSION['success']) ? $_SESSION['success'] : '';
$error = isset($_SESSION['error']) ? $_SESSION['error'] : '';
unset($_SESSION['success'], $_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div class="container">
            <div class="logo">🏠 Admin Panel</div>
            <ul>
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="products.php">Kelola Produk</a></li>
                <li><a href="orders.php">Kelola Pesanan</a></li>
                <li><a href="../index.php">Lihat Website</a></li>
                <li><a href="../auth/logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <!-- Orders Management -->
    <div class="dashboard">
        <div class="container">
            <h2 class="section-title">Kelola Pesanan</h2>
            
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
                    <p>Belum ada pesanan dari pelanggan</p>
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
                                    Pelanggan: <strong><?php echo htmlspecialchars($order['username']); ?></strong> (<?php echo htmlspecialchars($order['email']); ?>)
                                </div>
                                <div style="color: #666; font-size: 0.9rem; margin-top: 0.3rem;">
                                    Tanggal: <?php echo date('d M Y H:i', strtotime($order['created_at'])); ?>
                                </div>
                            </div>
                            <div>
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
                        
                        <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #ddd;">
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Update Status Pesanan:</label>
                            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                                <?php if ($order['status'] === 'pending'): ?>
                                    <button onclick="updateOrderStatus(<?php echo $order['id']; ?>, 'processing')" class="btn btn-primary">Proses Pesanan</button>
                                    <button onclick="updateOrderStatus(<?php echo $order['id']; ?>, 'cancelled')" class="btn btn-danger">Batalkan</button>
                                <?php elseif ($order['status'] === 'processing'): ?>
                                    <button onclick="updateOrderStatus(<?php echo $order['id']; ?>, 'shipped')" class="btn btn-primary">Kirim Pesanan</button>
                                    <button onclick="updateOrderStatus(<?php echo $order['id']; ?>, 'cancelled')" class="btn btn-danger">Batalkan</button>
                                <?php elseif ($order['status'] === 'shipped'): ?>
                                    <button onclick="updateOrderStatus(<?php echo $order['id']; ?>, 'delivered')" class="btn btn-success">Tandai Selesai</button>
                                <?php elseif ($order['status'] === 'delivered'): ?>
                                    <span style="color: #28a745; font-weight: 600;">✓ Pesanan Selesai</span>
                                <?php elseif ($order['status'] === 'cancelled'): ?>
                                    <span style="color: #dc3545; font-weight: 600;">✗ Pesanan Dibatalkan</span>
                                <?php endif; ?>
                            </div>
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
