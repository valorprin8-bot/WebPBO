<?php
require_once '../config/database.php';
require_once '../auth/auth_check.php';
checkRole('admin');

$conn = getDBConnection();

// Get statistics
$stats = [];

// Total products
$result = $conn->query("SELECT COUNT(*) as count FROM products");
$stats['total_products'] = $result->fetch_assoc()['count'];

// Total orders
$result = $conn->query("SELECT COUNT(*) as count FROM orders");
$stats['total_orders'] = $result->fetch_assoc()['count'];

// Total customers
$result = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'customer'");
$stats['total_customers'] = $result->fetch_assoc()['count'];

// Total revenue
$result = $conn->query("SELECT SUM(total_amount) as total FROM orders WHERE status != 'cancelled'");
$row = $result->fetch_assoc();
$stats['total_revenue'] = $row['total'] ? $row['total'] : 0;

// Recent orders
$sql = "SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5";
$result = $conn->query($sql);
$recent_orders = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $recent_orders[] = $row;
    }
}

// Low stock products
$sql = "SELECT * FROM products WHERE stock < 10 ORDER BY stock ASC LIMIT 5";
$result = $conn->query($sql);
$low_stock = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $low_stock[] = $row;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Toko Rumah Tangga</title>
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

    <!-- Dashboard -->
    <div class="dashboard">
        <div class="container">
            <div class="dashboard-header">
                <h1>Dashboard Admin</h1>
                <p>Selamat datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
            </div>

            <!-- Statistics -->
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Produk</h3>
                    <div class="stat-value"><?php echo $stats['total_products']; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Total Pesanan</h3>
                    <div class="stat-value"><?php echo $stats['total_orders']; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Total Pelanggan</h3>
                    <div class="stat-value"><?php echo $stats['total_customers']; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Total Pendapatan</h3>
                    <div class="stat-value" style="font-size: 1.5rem;">Rp <?php echo number_format($stats['total_revenue'], 0, ',', '.'); ?></div>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="table-container">
                <h3 style="margin-bottom: 1.5rem;">Pesanan Terbaru</h3>
                <?php if (empty($recent_orders)): ?>
                    <p style="text-align: center; color: #666;">Belum ada pesanan</p>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>ID Pesanan</th>
                                <th>Pelanggan</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_orders as $order): ?>
                                <tr>
                                    <td>#<?php echo $order['id']; ?></td>
                                    <td><?php echo htmlspecialchars($order['username']); ?></td>
                                    <td>Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></td>
                                    <td>
                                        <span class="order-status status-<?php echo $order['status']; ?>">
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
                                        </span>
                                    </td>
                                    <td><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                                    <td>
                                        <a href="orders.php" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.9rem;">Detail</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>

            <!-- Low Stock Alert -->
            <?php if (!empty($low_stock)): ?>
                <div class="table-container" style="margin-top: 2rem;">
                    <h3 style="margin-bottom: 1.5rem; color: #dc3545;">⚠️ Produk Stok Rendah</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($low_stock as $product): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                                    <td><?php echo htmlspecialchars($product['category']); ?></td>
                                    <td style="color: #dc3545; font-weight: bold;"><?php echo $product['stock']; ?> unit</td>
                                    <td>
                                        <a href="products.php" class="btn btn-warning" style="padding: 0.5rem 1rem; font-size: 0.9rem;">Update Stok</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="../assets/js/main.js"></script>
</body>
</html>
