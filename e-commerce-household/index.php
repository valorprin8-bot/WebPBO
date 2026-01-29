<?php
require_once 'config/database.php';

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$userRole = isset($_SESSION['role']) ? $_SESSION['role'] : null;

// Get featured products
$conn = getDBConnection();
$sql = "SELECT * FROM products ORDER BY created_at DESC LIMIT 8";
$result = $conn->query($sql);
$products = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-commerce Barang Rumah Tangga</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div class="container">
            <div class="logo">🏠 Toko Rumah Tangga</div>
            <ul>
                <li><a href="index.php">Beranda</a></li>
                <?php if ($isLoggedIn): ?>
                    <?php if ($userRole === 'admin'): ?>
                        <li><a href="admin/index.php">Dashboard Admin</a></li>
                        <li><a href="admin/products.php">Kelola Produk</a></li>
                        <li><a href="admin/orders.php">Kelola Pesanan</a></li>
                    <?php else: ?>
                        <li><a href="customer/products.php">Produk</a></li>
                        <li><a href="customer/cart.php">Keranjang</a></li>
                        <li><a href="customer/orders.php">Pesanan Saya</a></li>
                    <?php endif; ?>
                    <li><a href="auth/logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="auth/login.php">Login</a></li>
                    <li><a href="auth/register.php">Daftar</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>Selamat Datang di Toko Barang Rumah Tangga</h1>
            <p>Temukan berbagai peralatan rumah tangga berkualitas dengan harga terbaik</p>
            <?php if (!$isLoggedIn): ?>
                <a href="auth/register.php" class="btn">Mulai Belanja Sekarang</a>
            <?php else: ?>
                <a href="<?php echo $userRole === 'admin' ? 'admin/index.php' : 'customer/products.php'; ?>" class="btn">
                    <?php echo $userRole === 'admin' ? 'Dashboard Admin' : 'Lihat Produk'; ?>
                </a>
            <?php endif; ?>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products-section">
        <div class="container">
            <h2 class="section-title">Produk Unggulan</h2>
            
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
                    <div class="product-card" data-category="<?php echo htmlspecialchars($product['category']); ?>">
                        <div class="product-image">
                            <?php
                            // Display icon based on category
                            $icons = [
                                'Kulkas' => '❄️',
                                'Lemari' => '🚪',
                                'Kabinet' => '🗄️',
                                'Kompor' => '🔥'
                            ];
                            echo isset($icons[$product['category']]) ? $icons[$product['category']] : '🏠';
                            ?>
                        </div>
                        <div class="product-info">
                            <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p class="product-description"><?php echo htmlspecialchars(substr($product['description'], 0, 80)) . '...'; ?></p>
                            <div class="product-price">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></div>
                            <div class="product-stock">Stok: <?php echo $product['stock']; ?> unit</div>
                            <?php if ($isLoggedIn && $userRole === 'customer'): ?>
                                <div class="product-actions">
                                    <?php if ($product['stock'] > 0): ?>
                                        <button class="btn btn-primary" onclick="addToCart(<?php echo $product['id']; ?>, '<?php echo htmlspecialchars($product['name']); ?>', <?php echo $product['price']; ?>)">
                                            Tambah ke Keranjang
                                        </button>
                                    <?php else: ?>
                                        <button class="btn" disabled style="background: #ccc;">Stok Habis</button>
                                    <?php endif; ?>
                                </div>
                            <?php elseif (!$isLoggedIn): ?>
                                <div class="product-actions">
                                    <a href="auth/login.php" class="btn btn-primary" style="text-align: center;">Login untuk Membeli</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ($isLoggedIn && $userRole === 'customer'): ?>
                <div style="text-align: center; margin-top: 2rem;">
                    <a href="customer/products.php" class="btn btn-primary">Lihat Semua Produk</a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Features Section -->
    <section style="background: white; padding: 3rem 0; margin-top: 3rem;">
        <div class="container">
            <h2 class="section-title">Mengapa Berbelanja di Toko Kami?</h2>
            <div class="stats-grid">
                <div class="stat-card">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">✅</div>
                    <h3>Produk Berkualitas</h3>
                    <p>Semua produk dijamin original dan berkualitas tinggi</p>
                </div>
                <div class="stat-card">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">🚚</div>
                    <h3>Pengiriman Cepat</h3>
                    <p>Pengiriman ke seluruh Indonesia dengan cepat dan aman</p>
                </div>
                <div class="stat-card">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">💰</div>
                    <h3>Harga Terbaik</h3>
                    <p>Harga kompetitif dengan berbagai promo menarik</p>
                </div>
                <div class="stat-card">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">🛡️</div>
                    <h3>Garansi Resmi</h3>
                    <p>Semua produk dilengkapi dengan garansi resmi</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer style="background: #333; color: white; padding: 2rem 0; margin-top: 3rem; text-align: center;">
        <div class="container">
            <p>&copy; 2024 Toko Barang Rumah Tangga. All rights reserved.</p>
            <p style="margin-top: 0.5rem;">Kulkas • Lemari • Kabinet • Kompor • dan lainnya</p>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>
