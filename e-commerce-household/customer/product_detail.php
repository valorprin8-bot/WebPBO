<?php
require_once '../config/database.php';
require_once '../auth/auth_check.php';
checkRole('customer');

// Get product ID
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($product_id <= 0) {
    header('Location: products.php');
    exit();
}

$conn = getDBConnection();

// Get product details
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $_SESSION['error'] = 'Produk tidak ditemukan';
    header('Location: products.php');
    exit();
}

$product = $result->fetch_assoc();
$stmt->close();

// Get related products (same category)
$stmt = $conn->prepare("SELECT * FROM products WHERE category = ? AND id != ? LIMIT 4");
$stmt->bind_param("si", $product['category'], $product_id);
$stmt->execute();
$result = $stmt->get_result();
$related_products = [];
while($row = $result->fetch_assoc()) {
    $related_products[] = $row;
}
$stmt->close();

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - Toko Rumah Tangga</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .product-detail-container {
            padding: 3rem 0;
        }
        .product-detail {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 3rem;
        }
        .product-detail-image {
            width: 100%;
            height: 400px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8rem;
            color: white;
        }
        .product-detail-info h1 {
            font-size: 2rem;
            margin-bottom: 1rem;
            color: #333;
        }
        .product-detail-category {
            display: inline-block;
            padding: 0.5rem 1rem;
            background: #667eea;
            color: white;
            border-radius: 20px;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }
        .product-detail-price {
            font-size: 2.5rem;
            color: #667eea;
            font-weight: bold;
            margin: 1rem 0;
        }
        .product-detail-stock {
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
        }
        .product-detail-description {
            line-height: 1.8;
            color: #666;
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: #f8f9fa;
            border-radius: 5px;
        }
        .quantity-selector {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .quantity-selector label {
            font-weight: 600;
        }
        .quantity-selector input {
            width: 80px;
            padding: 0.8rem;
            border: 2px solid #ddd;
            border-radius: 5px;
            text-align: center;
            font-size: 1.1rem;
        }
        .product-actions {
            display: flex;
            gap: 1rem;
        }
        .product-actions button,
        .product-actions a {
            flex: 1;
            padding: 1rem;
            border: none;
            border-radius: 5px;
            font-size: 1.1rem;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
        }
        .related-products {
            margin-top: 3rem;
        }
        @media (max-width: 768px) {
            .product-detail {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
            .product-detail-image {
                height: 300px;
                font-size: 6rem;
            }
            .product-actions {
                flex-direction: column;
            }
        }
    </style>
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

    <!-- Product Detail -->
    <div class="product-detail-container">
        <div class="container">
            <!-- Breadcrumb -->
            <div style="margin-bottom: 2rem; color: #666;">
                <a href="../index.php" style="color: #667eea;">Beranda</a> / 
                <a href="products.php" style="color: #667eea;">Produk</a> / 
                <span><?php echo htmlspecialchars($product['name']); ?></span>
            </div>

            <div class="product-detail">
                <div class="product-detail-image">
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
                
                <div class="product-detail-info">
                    <span class="product-detail-category"><?php echo htmlspecialchars($product['category']); ?></span>
                    <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                    
                    <div class="product-detail-price">
                        Rp <?php echo number_format($product['price'], 0, ',', '.'); ?>
                    </div>
                    
                    <div class="product-detail-stock">
                        <?php if ($product['stock'] > 0): ?>
                            <span style="color: #28a745; font-weight: 600;">✓ Stok Tersedia: <?php echo $product['stock']; ?> unit</span>
                        <?php else: ?>
                            <span style="color: #dc3545; font-weight: 600;">✗ Stok Habis</span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="product-detail-description">
                        <h3 style="margin-bottom: 1rem;">Deskripsi Produk</h3>
                        <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                    </div>
                    
                    <?php if ($product['stock'] > 0): ?>
                        <div class="quantity-selector">
                            <label for="quantity">Jumlah:</label>
                            <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>">
                        </div>
                        
                        <div class="product-actions">
                            <button class="btn btn-primary" onclick="addToCartWithQuantity(<?php echo $product['id']; ?>, '<?php echo htmlspecialchars($product['name']); ?>', <?php echo $product['price']; ?>)">
                                🛒 Tambah ke Keranjang
                            </button>
                            <a href="products.php" class="btn" style="background: #6c757d; color: white;">
                                ← Kembali
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="product-actions">
                            <button class="btn" disabled style="background: #ccc; cursor: not-allowed;">
                                Stok Habis
                            </button>
                            <a href="products.php" class="btn" style="background: #6c757d; color: white;">
                                ← Kembali
                            </a>
                        </div>
                    <?php endif; ?>
                    
                    <div style="margin-top: 2rem; padding: 1rem; background: #f8f9fa; border-radius: 5px;">
                        <h4 style="margin-bottom: 0.5rem;">Informasi Produk</h4>
                        <ul style="list-style: none; padding: 0;">
                            <li style="padding: 0.3rem 0;">📦 Kategori: <?php echo htmlspecialchars($product['category']); ?></li>
                            <li style="padding: 0.3rem 0;">🏷️ SKU: PRD-<?php echo str_pad($product['id'], 5, '0', STR_PAD_LEFT); ?></li>
                            <li style="padding: 0.3rem 0;">📅 Ditambahkan: <?php echo date('d M Y', strtotime($product['created_at'])); ?></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Related Products -->
            <?php if (!empty($related_products)): ?>
                <div class="related-products">
                    <h2 class="section-title">Produk Terkait</h2>
                    <div class="products-grid">
                        <?php foreach ($related_products as $related): ?>
                            <div class="product-card">
                                <div class="product-image">
                                    <?php echo isset($icons[$related['category']]) ? $icons[$related['category']] : '🏠'; ?>
                                </div>
                                <div class="product-info">
                                    <h3 class="product-name"><?php echo htmlspecialchars($related['name']); ?></h3>
                                    <p class="product-description"><?php echo htmlspecialchars(substr($related['description'], 0, 80)) . '...'; ?></p>
                                    <div class="product-price">Rp <?php echo number_format($related['price'], 0, ',', '.'); ?></div>
                                    <div class="product-stock">Stok: <?php echo $related['stock']; ?> unit</div>
                                    <div class="product-actions">
                                        <a href="product_detail.php?id=<?php echo $related['id']; ?>" class="btn btn-primary" style="text-align: center;">
                                            Lihat Detail
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="../assets/js/main.js"></script>
    <script>
        function addToCartWithQuantity(productId, productName, price) {
            const quantity = document.getElementById('quantity').value;
            const maxStock = document.getElementById('quantity').max;
            
            if (quantity < 1) {
                showAlert('error', 'Jumlah minimal 1');
                return;
            }
            
            if (quantity > maxStock) {
                showAlert('error', 'Jumlah melebihi stok tersedia');
                return;
            }
            
            // Add to cart multiple times based on quantity
            let addedCount = 0;
            for (let i = 0; i < quantity; i++) {
                fetch('../api/add_to_cart.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `product_id=${productId}&action=add`
                })
                .then(response => response.json())
                .then(data => {
                    addedCount++;
                    if (addedCount == quantity) {
                        if (data.success) {
                            showAlert('success', `${quantity} ${productName} berhasil ditambahkan ke keranjang!`);
                            updateCartCount();
                        } else {
                            showAlert('error', data.message || 'Gagal menambahkan ke keranjang');
                        }
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('error', 'Terjadi kesalahan');
                });
            }
        }
    </script>
</body>
</html>
