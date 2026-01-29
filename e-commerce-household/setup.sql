-- Database setup for E-commerce Household Items
CREATE DATABASE IF NOT EXISTS ecommerce_household;
USE ecommerce_household;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('customer', 'admin') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    stock INT DEFAULT 0,
    category VARCHAR(50),
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Order items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Insert default admin user (password: admin123)
INSERT INTO users (username, email, password, role) VALUES 
('admin', 'admin@ecommerce.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert sample products
INSERT INTO products (name, description, price, stock, category, image) VALUES
('Kulkas 2 Pintu Samsung', 'Kulkas modern dengan teknologi inverter, kapasitas 500L', 5500000, 15, 'Kulkas', 'kulkas-samsung.jpg'),
('Lemari Pakaian Kayu Jati', 'Lemari 3 pintu dari kayu jati solid, finishing natural', 3500000, 8, 'Lemari', 'lemari-jati.jpg'),
('Kabinet Dapur Minimalis', 'Kabinet dapur dengan desain minimalis modern', 2800000, 12, 'Kabinet', 'kabinet-dapur.jpg'),
('Kompor Gas 2 Tungku Rinnai', 'Kompor gas berkualitas dengan api biru', 850000, 25, 'Kompor', 'kompor-rinnai.jpg'),
('Kulkas 1 Pintu LG', 'Kulkas hemat energi kapasitas 200L', 2500000, 20, 'Kulkas', 'kulkas-lg.jpg'),
('Lemari Hias Minimalis', 'Lemari hias dengan kaca display', 1800000, 10, 'Lemari', 'lemari-hias.jpg'),
('Kabinet TV Modern', 'Kabinet TV dengan rak penyimpanan', 2200000, 15, 'Kabinet', 'kabinet-tv.jpg'),
('Kompor Tanam 4 Tungku', 'Kompor tanam premium untuk dapur modern', 3500000, 8, 'Kompor', 'kompor-tanam.jpg');
