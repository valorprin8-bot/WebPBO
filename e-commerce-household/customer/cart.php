<?php
require_once '../config/database.php';
require_once '../auth/auth_check.php';
checkRole('customer');

// Initialize cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$cart_items = $_SESSION['cart'];
$total = 0;

foreach ($cart_items as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang - Toko Rumah Tangga</title>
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

    <!-- Cart Section -->
    <div class="cart-container">
        <div class="container">
            <h2 class="section-title">Keranjang Belanja</h2>
            
            <?php if (empty($cart_items)): ?>
                <div class="empty-state">
                    <div style="font-size: 4rem; margin-bottom: 1rem;">🛒</div>
                    <h3>Keranjang Anda Kosong</h3>
                    <p>Belum ada produk di keranjang</p>
                    <a href="products.php" class="btn btn-primary" style="margin-top: 1rem;">Mulai Belanja</a>
                </div>
            <?php else: ?>
                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
                    <!-- Cart Items -->
                    <div class="cart-items">
                        <h3 style="margin-bottom: 1.5rem;">Item di Keranjang</h3>
                        <?php foreach ($cart_items as $item): ?>
                            <div class="cart-item">
                                <div class="cart-item-image">
                                    🏠
                                </div>
                                <div class="cart-item-details">
                                    <div class="cart-item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                                    <div class="cart-item-price">Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></div>
                                    <div style="font-size: 0.9rem; color: #666; margin-top: 0.3rem;">
                                        Stok tersedia: <?php echo $item['stock']; ?> unit
                                    </div>
                                </div>
                                <div class="cart-item-quantity">
                                    <button onclick="updateCartQuantity(<?php echo $item['id']; ?>, <?php echo max(1, $item['quantity'] - 1); ?>)">-</button>
                                    <input type="number" value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo $item['stock']; ?>" readonly>
                                    <button onclick="updateCartQuantity(<?php echo $item['id']; ?>, <?php echo min($item['stock'], $item['quantity'] + 1); ?>)">+</button>
                                </div>
                                <div style="font-weight: bold; min-width: 120px; text-align: right;">
                                    Rp <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?>
                                </div>
                                <button class="btn btn-danger" onclick="removeFromCart(<?php echo $item['id']; ?>)" style="margin-left: 1rem;">
                                    Hapus
                                </button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- Cart Summary -->
                    <div class="cart-summary">
                        <h3>Ringkasan Belanja</h3>
                        <div style="margin: 1.5rem 0;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                <span>Subtotal:</span>
                                <span>Rp <?php echo number_format($total, 0, ',', '.'); ?></span>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                <span>Ongkir:</span>
                                <span>Gratis</span>
                            </div>
                        </div>
                        <div class="cart-total">
                            <span>Total:</span>
                            <span style="color: #667eea;">Rp <?php echo number_format($total, 0, ',', '.'); ?></span>
                        </div>
                        <form action="../api/place_order.php" method="POST" style="margin-top: 1.5rem;">
                            <button type="submit" class="btn btn-success" style="width: 100%;">
                                Buat Pesanan
                            </button>
                        </form>
                        <a href="products.php" class="btn" style="width: 100%; margin-top: 1rem; text-align: center; display: block;">
                            Lanjut Belanja
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="../assets/js/main.js"></script>
</body>
</html>
