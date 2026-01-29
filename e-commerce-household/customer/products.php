<?php
require_once '../config/database.php';
require_once '../auth/auth_check.php';
checkRole('customer');

// Get all products
$conn = getDBConnection();
$sql = "SELECT * FROM products ORDER BY created_at DESC";
$result = $conn->query($sql);
$products = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

// Get categories
$categories = ['Kulkas', 'Lemari', 'Kabinet', 'Kompor'];

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk - Toko Rumah Tangga</title>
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
                <li><a href="cart.php">Keranjang <span id="cart-count" style="background: white; color: #667eea; padding: 0.2rem 0.5rem; border-radius: 10px; font-size: 0.8rem;">0</span></a></li>
                <li><a href="orders.php">Pesanan Saya</a></li>
                <li><a href="../auth/logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <!-- Products Section -->
    <section class="products-section">
        <div class="container">
            <h2 class="section-title">Semua Produk</h2>
            
            <!-- Category Filter -->
            <div class="category-filter">
                <button class="active" onclick="filterProducts('all')">Semua</button>
                <?php foreach ($categories as $category): ?>
                    <button onclick="filterProducts('<?php echo $category; ?>')"><?php echo $category; ?></button>
                <?php endforeach; ?>
            </div>
            
            <!-- Products Grid -->
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
                    <div class="product-card" data-category="<?php echo htmlspecialchars($product['category']); ?>">
                        <div class="product-image">
                            <?php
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
                            <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
                            <div class="product-price">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></div>
                            <div class="product-stock">
                                <?php if ($product['stock'] > 0): ?>
                                    Stok: <?php echo $product['stock']; ?> unit
                                <?php else: ?>
                                    <span style="color: red;">Stok Habis</span>
                                <?php endif; ?>
                            </div>
                            <div class="product-actions">
                                <?php if ($product['stock'] > 0): ?>
                                    <button class="btn btn-primary" onclick="addToCart(<?php echo $product['id']; ?>, '<?php echo htmlspecialchars($product['name']); ?>', <?php echo $product['price']; ?>)">
                                        Tambah ke Keranjang
                                    </button>
                                <?php else: ?>
                                    <button class="btn" disabled style="background: #ccc;">Stok Habis</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <?php if (empty($products)): ?>
                <div class="empty-state">
                    <div style="font-size: 4rem; margin-bottom: 1rem;">📦</div>
                    <h3>Belum ada produk</h3>
                    <p>Produk akan segera ditambahkan</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <script src="../assets/js/main.js"></script>
</body>
</html>
