-- ============================================================
--  WATCHSTORE DATABASE
--  Run this in phpMyAdmin or: mysql -u root -p < database.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS watchstore CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE watchstore;

-- ─────────────────────────────────────────
--  USERS
-- ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS users (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    name     VARCHAR(100)  NOT NULL,
    email    VARCHAR(150)  NOT NULL UNIQUE,
    password VARCHAR(255)  NOT NULL,
    role     ENUM('user','admin') NOT NULL DEFAULT 'user',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ─────────────────────────────────────────
--  PRODUCTS
-- ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS products (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(150)   NOT NULL,
    description TEXT,
    price       DECIMAL(10,2)  NOT NULL,
    image       VARCHAR(255)   DEFAULT 'placeholder.jpg',
    stock       INT            NOT NULL DEFAULT 0,
    created_at  DATETIME       DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ─────────────────────────────────────────
--  CART
-- ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS cart (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL,
    product_id INT NOT NULL,
    quantity   INT NOT NULL DEFAULT 1,
    FOREIGN KEY (user_id)    REFERENCES users(id)    ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY uq_user_product (user_id, product_id)
) ENGINE=InnoDB;

-- ─────────────────────────────────────────
--  ORDERS
-- ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS orders (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT            NOT NULL,
    total      DECIMAL(10,2)  NOT NULL,
    status     ENUM('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
    order_date DATETIME       DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ─────────────────────────────────────────
--  ORDER ITEMS
-- ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS order_items (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    order_id   INT            NOT NULL,
    product_id INT            NOT NULL,
    quantity   INT            NOT NULL,
    price      DECIMAL(10,2)  NOT NULL,
    FOREIGN KEY (order_id)   REFERENCES orders(id)   ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ─────────────────────────────────────────
--  SEED DATA
-- ─────────────────────────────────────────

-- Admin user (password: admin123)
INSERT INTO users (name, email, password, role) VALUES
('Administrator', 'admin@watchstore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Regular user (password: user123)
INSERT INTO users (name, email, password, role) VALUES
('John Smith', 'john@example.com', '$2y$10$TKh8H1.PfQ0A32/1zcqMuOTn6JNZcuBLvR4L4zBT0kk4RMWmxYzpK', 'user');

-- Products (images fetched via Unsplash URL stored as external URL)
INSERT INTO products (name, description, price, image, stock) VALUES
('Chrono Elite Pro',    'Swiss-made automatic chronograph with sapphire crystal and 48h power reserve. Water resistant to 100m.', 1299.00, 'https://images.unsplash.com/photo-1523170335258-f5ed11844a49?w=600&q=80', 15),
('Meridian Diver',      'Professional dive watch, 300m water resistance, ceramic bezel, helium escape valve, luminous indices.',  899.00, 'https://images.unsplash.com/photo-1434056886845-dac89ffe9b56?w=600&q=80', 22),
('Noir Tourbillon',     'Ultra-thin dress watch with hand-wound tourbillon movement. Black DLC titanium case, alligator strap.',  4500.00,'https://images.unsplash.com/photo-1547996160-81dfa63595aa?w=600&q=80', 5),
('Aviator GMT',         'Pilot GMT watch with bidirectional rotating bezel, dual timezone, anti-magnetic movement.',             750.00, 'https://images.unsplash.com/photo-1548171916-c8fd5d3f1a30?w=600&q=80', 30),
('Luminary Moonphase',  'Elegant moonphase complication, mother-of-pearl dial, rose gold case, genuine leather strap.',         2100.00,'https://images.unsplash.com/photo-1585386959984-a4155224a1ad?w=600&q=80', 8),
('Stealth Chronograph', 'Military-grade matte black chronograph. 60-min totalizer, antimagnetic case, NATO strap included.',    620.00, 'https://images.unsplash.com/photo-1612817288484-6f916006741a?w=600&q=80', 18),
('Aqua Diver 500',      'Professional saturation diver watch rated to 500m. Grade 5 titanium, unidirectional ceramic bezel.',   1450.00,'https://images.unsplash.com/photo-1509048191080-d2984bad6ae5?w=600&q=80', 12),
('Heritage Automatic',  'Vintage-inspired automatic with domed sapphire crystal, aged patina dial, open case-back.',            980.00, 'https://images.unsplash.com/photo-1542496658-e33a6d0d5f5f?w=600&q=80', 25);
