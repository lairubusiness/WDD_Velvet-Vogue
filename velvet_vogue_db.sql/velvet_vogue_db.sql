-- ===============================================
-- Database Export: velvet_vogue_db
-- Author: Lochana Yasantha Dharmawardhana
-- Purpose: E-commerce Website Database for Velvet Vogue
-- ===============================================

DROP DATABASE IF EXISTS velvet_vogue_db;
CREATE DATABASE velvet_vogue_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE velvet_vogue_db;

-- USERS TABLE
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    role ENUM('customer','admin') DEFAULT 'customer',
    active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- CATEGORIES TABLE
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- PRODUCTS TABLE
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock_quantity INT DEFAULT 0,
    size VARCHAR(10),
    color VARCHAR(30),
    image VARCHAR(255),
    active TINYINT(1) DEFAULT 1,
    featured TINYINT(1) DEFAULT 0,
    rating DECIMAL(2,1) DEFAULT 4.0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- CART TABLE
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    product_id INT,
    quantity INT DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ORDERS TABLE
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('Pending','Processing','Shipped','Delivered','Cancelled') DEFAULT 'Pending',
    payment_method ENUM('COD','CreditCard','PayPal') DEFAULT 'COD',
    shipping_address TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

-- ORDER ITEMS TABLE
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- INQUIRIES TABLE
CREATE TABLE inquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200),
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('New','Read','Replied') DEFAULT 'New'
) ENGINE=InnoDB;

-- REVIEWS TABLE
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    product_id INT,
    rating INT CHECK (rating BETWEEN 1 AND 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB;

-- ADMIN LOGS TABLE
CREATE TABLE admin_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT,
    action VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES users(id)
) ENGINE=InnoDB;

-- SAMPLE DATA INSERTION
INSERT INTO users (first_name, last_name, email, password, role) VALUES ('Admin', 'User', 'admin@velvetvogue.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
INSERT INTO users (first_name, last_name, email, password, phone, role) VALUES ('Jane', 'Doe', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0712345678', 'customer');

INSERT INTO categories (name, description) VALUES 
('Men', 'Men clothing collection'),
('Women', 'Women clothing collection'),
('Accessories', 'Fashion accessories');

INSERT INTO products (category_id, name, description, price, stock_quantity, size, color, image, active, featured, rating) VALUES
(1, 'Classic Denim Jacket', 'Stylish denim jacket for men', 59.99, 20, 'L', 'Blue', 'Men\'s Collection Banner.jpg', 1, 1, 4.5),
(2, 'Floral Summer Dress', 'Lightweight floral dress for women', 45.50, 15, 'M', 'Red', 'Women\'s Collection Banner.jpeg', 1, 1, 4.2),
(3, 'Leather Belt', 'High-quality leather belt', 25.00, 30, 'Free', 'Brown', 'Accessories Section.webp', 1, 0, 4.0),
(1, 'Cotton T-Shirt', 'Comfortable cotton t-shirt', 19.99, 50, 'M', 'White', 'Product Grid Catalog.webp', 1, 0, 4.3),
(2, 'High Heels', 'Elegant high heel shoes', 79.99, 12, '7', 'Black', 'Footwear Section.jpg', 1, 1, 4.1);

INSERT INTO inquiries (name, email, subject, message) VALUES ('John Smith', 'johnsmith@example.com', 'Order Delay', 'When will my order be delivered?');
INSERT INTO reviews (user_id, product_id, rating, comment) VALUES (2, 1, 5, 'Great quality jacket!');
