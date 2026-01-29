<?php
require_once '../config/database.php';
require_once '../auth/auth_check.php';
checkRole('admin');

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $category = trim($_POST['category']);
    
    if (empty($name) || empty($description) || $price <= 0 || $stock < 0 || empty($category)) {
        $error = 'Semua field harus diisi dengan benar';
    } else {
        $conn = getDBConnection();
        $stmt = $conn->prepare("INSERT INTO products (name, description, price, stock, category) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdis", $name, $description, $price, $stock, $category);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = 'Produk berhasil ditambahkan';
            header('Location: products.php');
            exit();
        } else {
            $error = 'Gagal menambahkan produk';
        }
        
        $stmt->close();
        $conn->close();
    }
}

$categories = ['Kulkas', 'Lemari', 'Kabinet', 'Kompor'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Admin</title>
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

    <!-- Add Product Form -->
    <div class="form-container">
        <h2 style="text-align: center; margin-bottom: 2rem; color: #667eea;">Tambah Produk Baru</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="name">Nama Produk *</label>
                <input type="text" id="name" name="name" required placeholder="Contoh: Kulkas 2 Pintu Samsung" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="category">Kategori *</label>
                <select id="category" name="category" required>
                    <option value="">Pilih Kategori</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat; ?>" <?php echo (isset($_POST['category']) && $_POST['category'] === $cat) ? 'selected' : ''; ?>>
                            <?php echo $cat; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="description">Deskripsi *</label>
                <textarea id="description" name="description" required placeholder="Deskripsi produk..."><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="price">Harga (Rp) *</label>
                <input type="number" id="price" name="price" required min="0" step="1000" placeholder="Contoh: 5500000" value="<?php echo isset($_POST['price']) ? $_POST['price'] : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="stock">Stok *</label>
                <input type="number" id="stock" name="stock" required min="0" placeholder="Contoh: 15" value="<?php echo isset($_POST['stock']) ? $_POST['stock'] : ''; ?>">
            </div>
            
            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-success" style="flex: 1;">Tambah Produk</button>
                <a href="products.php" class="btn" style="flex: 1; text-align: center;">Batal</a>
            </div>
        </form>
    </div>

    <script src="../assets/js/main.js"></script>
</body>
</html>
