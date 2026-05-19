-- TechZone E-Commerce Database
-- Drop tables if exist
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS cart;
DROP TABLE IF EXISTS wishlist;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Categories table
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB;

-- Products table
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255) DEFAULT 'default.jpg',
    stock INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Cart table
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Orders table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    status ENUM('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Order Items table
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Wishlist table
CREATE TABLE wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================
-- SAMPLE DATA
-- =====================

-- Admin user (password: admin123)
INSERT INTO users (name, email, password, role) VALUES
('Admin', 'admin@techzone.com', '$2y$10$8K1p/a0dR1xqM8k.bKQz5eYl1j0bYg8xkOLzEaGxNSiY7CQZWG4u6', 'admin'),
('John Doe', 'john@example.com', '$2y$10$8K1p/a0dR1xqM8k.bKQz5eYl1j0bYg8xkOLzEaGxNSiY7CQZWG4u6', 'user'),
('Jane Smith', 'jane@example.com', '$2y$10$8K1p/a0dR1xqM8k.bKQz5eYl1j0bYg8xkOLzEaGxNSiY7CQZWG4u6', 'user');

-- Categories
INSERT INTO categories (name, description, image) VALUES
('Smartphones', 'Latest smartphones from top brands', 'smartphones.jpg'),
('Laptops', 'Powerful laptops for work and gaming', 'laptops.jpg'),
('Accessories', 'Phone cases, chargers, cables and more', 'accessories.jpg'),
('Gadgets', 'Smart watches, earbuds, speakers', 'gadgets.jpg'),
('Tablets', 'iPads and Android tablets', 'tablets.jpg');

-- Products
INSERT INTO products (category_id, name, description, price, image, stock) VALUES
-- Smartphones
(1, 'iPhone 15 Pro Max', 'Apple iPhone 15 Pro Max with A17 Pro chip, 256GB storage, Titanium design, 48MP camera system.', 1199.99, 'iphone15.jpg', 25),
(1, 'Samsung Galaxy S24 Ultra', 'Samsung Galaxy S24 Ultra with Snapdragon 8 Gen 3, 200MP camera, S Pen, 512GB.', 1099.99, 'samsung-s24.jpg', 30),
(1, 'Google Pixel 8 Pro', 'Google Pixel 8 Pro with Tensor G3 chip, best-in-class camera, 7 years of updates.', 899.99, 'pixel8.jpg', 20),
(1, 'OnePlus 12', 'OnePlus 12 with Snapdragon 8 Gen 3, 100W charging, Hasselblad camera.', 699.99, 'oneplus12.jpg', 35),

-- Laptops
(2, 'MacBook Pro 16" M3 Max', 'Apple MacBook Pro 16-inch with M3 Max chip, 36GB RAM, 1TB SSD.', 2499.99, 'macbook-pro.jpg', 15),
(2, 'Dell XPS 15', 'Dell XPS 15 with Intel i9, 32GB RAM, RTX 4060, 1TB SSD, OLED display.', 1899.99, 'dell-xps.jpg', 20),
(2, 'ASUS ROG Strix G16', 'ASUS ROG Strix G16 gaming laptop with RTX 4070, i9-13980HX, 32GB RAM.', 1799.99, 'asus-rog.jpg', 18),
(2, 'HP Spectre x360', 'HP Spectre x360 2-in-1 with Intel i7, 16GB RAM, OLED touchscreen.', 1399.99, 'hp-spectre.jpg', 22),

-- Accessories
(3, 'AirPods Pro 2nd Gen', 'Apple AirPods Pro with USB-C, Active Noise Cancellation, Adaptive Audio.', 249.99, 'airpods-pro.jpg', 50),
(3, 'Samsung 45W Fast Charger', 'Samsung 45W Super Fast Charger with USB-C cable included.', 49.99, 'samsung-charger.jpg', 100),
(3, 'Anker PowerBank 20000mAh', 'Anker 20000mAh portable charger with 65W USB-C fast charging.', 79.99, 'anker-powerbank.jpg', 60),
(3, 'Spigen Phone Case', 'Spigen Tough Armor case, military grade protection, compatible with iPhone 15.', 29.99, 'spigen-case.jpg', 200),

-- Gadgets
(4, 'Apple Watch Ultra 2', 'Apple Watch Ultra 2 with 49mm titanium case, GPS + Cellular, 72hr battery.', 799.99, 'apple-watch.jpg', 20),
(4, 'Sony WH-1000XM5', 'Sony WH-1000XM5 wireless noise cancelling headphones, 30hr battery.', 349.99, 'sony-headphones.jpg', 40),
(4, 'JBL Charge 5', 'JBL Charge 5 portable Bluetooth speaker, IP67 waterproof, 20hr playtime.', 179.99, 'jbl-charge.jpg', 45),
(4, 'DJI Mini 4 Pro', 'DJI Mini 4 Pro drone with 4K HDR video, obstacle sensing, under 249g.', 759.99, 'dji-mini.jpg', 12),

-- Tablets
(5, 'iPad Pro 12.9" M2', 'Apple iPad Pro 12.9-inch with M2 chip, Liquid Retina XDR, 256GB.', 1099.99, 'ipad-pro.jpg', 25),
(5, 'Samsung Galaxy Tab S9 Ultra', 'Samsung Galaxy Tab S9 Ultra with Snapdragon 8 Gen 2, 14.6" AMOLED.', 999.99, 'tab-s9.jpg', 18),
(5, 'iPad Air 5th Gen', 'Apple iPad Air with M1 chip, 10.9" Liquid Retina, 64GB.', 599.99, 'ipad-air.jpg', 30),
(5, 'Lenovo Tab P12 Pro', 'Lenovo Tab P12 Pro with Snapdragon 870, 12.6" AMOLED, 120Hz.', 499.99, 'lenovo-tab.jpg', 25);

-- Sample Orders
INSERT INTO orders (user_id, total, status) VALUES
(2, 1449.98, 'delivered'),
(2, 249.99, 'shipped'),
(3, 2499.99, 'processing'),
(3, 179.99, 'pending');

-- Sample Order Items
INSERT INTO order_items (order_id, product_id, quantity, price) VALUES
(1, 1, 1, 1199.99),
(1, 9, 1, 249.99),
(2, 9, 1, 249.99),
(3, 5, 1, 2499.99),
(4, 15, 1, 179.99);
