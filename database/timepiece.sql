-- CREATE DATABASE IF NOT EXISTS timepiece;
-- USE timepiece;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO admin (username, email, password) VALUES
('admin', 'admin@timepiece.com', MD5('admin123'));

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO categories (name, description) VALUES
('Analog', 'Classic analog watches with timeless design'),
('Digital', 'Modern digital watches with advanced features'),
('Chronograph', 'Sporty chronograph watches with stopwatch functionality'),
('Smart', 'Smart watches with connectivity features'),
('Luxury', 'Premium luxury watches for special occasions'),
('Casual', 'Everyday casual watches for relaxed styling');

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255) DEFAULT 'default.svg',
    featured TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

INSERT INTO products (category_id, name, description, price, image, featured) VALUES
(1, 'Classic Leather Analog', 'Premium leather strap analog watch with stainless steel case', 129.99, 'watch1.jpg', 1),
(1, 'Silver Elegance', 'Elegant silver analog watch with minimalist dial', 149.99, 'watch2.jpg', 1),
(2, 'Sport Digital Pro', 'Water-resistant digital watch with backlight and stopwatch', 89.99, 'watch3.jpg', 1),
(2, 'Digital Slim', 'Ultra-slim digital watch with date display', 59.99, 'watch4.jpg', 0),
(3, 'Racer Chronograph', 'Racing-inspired chronograph with tachymeter bezel', 199.99, 'watch5.jpg', 1),
(3, 'Diver Chronograph 300M', 'Professional dive chronograph water-resistant to 300m', 249.99, 'watch6.jpg', 0),
(4, 'Smart Connect X1', 'Advanced smartwatch with health monitoring and GPS', 299.99, 'watch7.jpg', 1),
(4, 'Fitness Tracker Pro', 'Lightweight fitness tracker with heart rate monitor', 149.99, 'watch8.jpg', 0),
(5, 'Diamond Apex', '18K gold-plated watch with diamond accents', 1299.99, 'watch9.jpg', 1),
(5, 'Executive Platinum', 'Platinum limited edition with sapphire crystal', 2499.99, 'watch10.jpg', 0),
(6, 'Canvas Strap Casual', 'Lightweight canvas strap watch for everyday wear', 49.99, 'watch11.jpg', 1),
(6, 'Nylon Military', 'Rugged military-style watch with nylon strap', 69.99, 'watch12.jpg', 0);

CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'confirmed', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    payment_method VARCHAR(50) DEFAULT 'cod',
    shipping_address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
