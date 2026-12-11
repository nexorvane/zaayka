-- ==========================================
-- ZAAYKA DESI KITCHEN - Database
-- Import this file in phpMyAdmin (Import tab).
-- ==========================================
CREATE DATABASE IF NOT EXISTS zaayka_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE zaayka_db;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS order_items, orders, menu_items, categories, users, admins,
    reservations, catering_inquiries, branches, contact_messages, reviews, gallery, blogs;
SET FOREIGN_KEY_CHECKS = 1;

-- Customers who create accounts
CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    address VARCHAR(255) NULL,
    location_note VARCHAR(255) NULL,
    latitude DECIMAL(10,7) NULL,
    longitude DECIMAL(10,7) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Staff who log in to the admin dashboard
CREATE TABLE admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('super_admin','manager') NOT NULL DEFAULT 'manager',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Menu groups such as BBQ, Chicken, Karahi
CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    slug VARCHAR(80) NOT NULL UNIQUE,
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Dishes shown on the menu
CREATE TABLE menu_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NOT NULL,
    name VARCHAR(120) NOT NULL,
    description VARCHAR(500) NULL,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255) NULL,
    is_available TINYINT(1) NOT NULL DEFAULT 1,
    is_signature TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_menu_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT,
    INDEX idx_menu_category (category_id),
    INDEX idx_menu_signature (is_signature)
) ENGINE=InnoDB;

-- One row per customer order
CREATE TABLE orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(30) NOT NULL UNIQUE,
    user_id INT UNSIGNED NULL,
    customer_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(150) NOT NULL,
    address VARCHAR(255) NOT NULL,
    location_note VARCHAR(255) NULL,
    latitude DECIMAL(10,7) NULL,
    longitude DECIMAL(10,7) NULL,
    payment_method ENUM('cod','jazzcash','easypaisa') NOT NULL,
    payment_status VARCHAR(60) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    delivery_charge DECIMAL(10,2) NOT NULL DEFAULT 0,
    total DECIMAL(10,2) NOT NULL,
    status ENUM('Pending','Confirmed','Preparing','Out for Delivery','Delivered','Cancelled') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_orders_status (status),
    INDEX idx_orders_user (user_id)
) ENGINE=InnoDB;

-- The dishes inside each order (price is saved at purchase time)
CREATE TABLE order_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    menu_item_id INT UNSIGNED NULL,
    item_name VARCHAR(120) NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    line_total DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_items_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    CONSTRAINT fk_items_menu FOREIGN KEY (menu_item_id) REFERENCES menu_items(id) ON DELETE SET NULL,
    INDEX idx_items_order (order_id)
) ENGINE=InnoDB;

-- Table booking requests
CREATE TABLE reservations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    guests INT UNSIGNED NOT NULL,
    reservation_date DATE NOT NULL,
    reservation_time TIME NOT NULL,
    special_requests VARCHAR(500) NULL,
    status ENUM('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_res_status (status),
    INDEX idx_res_date (reservation_date)
) ENGINE=InnoDB;

-- Catering enquiries from the catering page
CREATE TABLE catering_inquiries (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(150) NOT NULL,
    event_type VARCHAR(60) NOT NULL,
    event_date DATE NOT NULL,
    guests INT UNSIGNED NOT NULL,
    event_location VARCHAR(255) NOT NULL,
    requirements VARCHAR(1000) NULL,
    status ENUM('New','Contacted','Closed') NOT NULL DEFAULT 'New',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Restaurant branches shown on the Locations page
CREATE TABLE branches (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    city VARCHAR(80) NOT NULL,
    address VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    opening_hours VARCHAR(120) NOT NULL,
    map_url VARCHAR(500) NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Messages from the Contact page
CREATE TABLE contact_messages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Customer reviews shown on the homepage
CREATE TABLE reviews (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    rating TINYINT UNSIGNED NOT NULL,
    review_text VARCHAR(500) NOT NULL,
    is_approved TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT chk_rating CHECK (rating BETWEEN 1 AND 5)
) ENGINE=InnoDB;

-- Gallery photos grouped by category
CREATE TABLE gallery (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(40) NOT NULL,
    title VARCHAR(120) NOT NULL,
    image VARCHAR(255) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_gallery_category (category)
) ENGINE=InnoDB;

-- Blog posts
CREATE TABLE blogs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    slug VARCHAR(160) NOT NULL UNIQUE,
    excerpt VARCHAR(300) NOT NULL,
    content TEXT NOT NULL,
    image VARCHAR(255) NULL,
    published_at DATETIME NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ==========================================
-- SAMPLE DATA (replace with real content later)
-- ==========================================

-- Admin login: username = admin, password = password
-- (Change this after setup, see the setup guide.)
INSERT INTO admins (username, password_hash, full_name, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Restaurant Admin', 'super_admin');

INSERT INTO categories (name, slug, sort_order) VALUES
('BBQ', 'bbq', 1),
('Chicken', 'chicken', 2),
('Mutton', 'mutton', 3),
('Handi', 'handi', 4),
('Karahi', 'karahi', 5),
('Rice & Biryani', 'rice-biryani', 6),
('Appetizers', 'appetizers', 7),
('Drinks', 'drinks', 8),
('Desserts', 'desserts', 9);

INSERT INTO menu_items (category_id, name, description, price, is_available, is_signature) VALUES
(1, 'Seekh Kabab', 'Minced beef skewers seasoned with fresh herbs and grilled over charcoal.', 550, 1, 1),
(1, 'Reshmi Kabab', 'Tender, creamy chicken kababs with a soft, silky texture.', 600, 1, 1),
(1, 'BBQ Platter (for 2)', 'Mixed kababs, tikka and naan for two. Our most-ordered sharing plate.', 2400, 1, 1),
(2, 'Chicken Tikka', 'Boneless chicken marinated in yogurt and spices, grilled to smoky perfection.', 650, 1, 1),
(2, 'Chicken Malai Boti', 'Mild, creamy chicken boti with cardamom and cheese.', 700, 1, 0),
(3, 'Mutton Chops', 'Juicy mutton chops marinated overnight with ginger and garlic.', 950, 1, 0),
(3, 'Mutton Boti', 'Bite-sized mutton pieces roasted with whole spices.', 1000, 1, 0),
(4, 'Chicken Handi', 'Classic chicken simmered in a rich tomato and ginger gravy.', 1000, 1, 1),
(4, 'Mutton Handi', 'Slow-cooked mutton in a bold, aromatic handi masala.', 1800, 1, 0),
(5, 'Chicken Karahi (Half)', 'Fresh tomatoes, green chilies and ginger cooked in a traditional karahi.', 1100, 1, 1),
(5, 'Mutton Karahi (Half)', 'Tender mutton karahi finished with fresh coriander and ginger.', 1900, 1, 1),
(6, 'Chicken Biryani', 'Fragrant basmati rice layered with spiced chicken and saffron.', 450, 1, 1),
(6, 'Mutton Biryani', 'Long-grain rice and tender mutton, dum-cooked with whole spices.', 650, 1, 0),
(6, 'Plain Pulao', 'Light, fragrant rice cooked with whole spices.', 350, 1, 0),
(7, 'Chicken Samosa (2 pcs)', 'Crispy pastry filled with spiced minced chicken.', 200, 1, 0),
(7, 'Dahi Baray', 'Soft lentil dumplings soaked in yogurt with tangy chutney.', 250, 1, 0),
(8, 'Sweet Lassi', 'Chilled yogurt drink with cardamom and a hint of rose.', 200, 1, 0),
(8, 'Mint Lemonade', 'Fresh lemon, mint and a touch of black salt.', 220, 1, 0),
(9, 'Gulab Jamun (2 pcs)', 'Soft milk dumplings in warm cardamom syrup.', 180, 1, 0),
(9, 'Zarda (Sweet Rice)', 'Saffron rice with dry fruits and sugar.', 300, 1, 0),
(9, 'Kheer', 'Slow-simmered rice pudding with pistachios.', 200, 1, 0);

INSERT INTO branches (name, city, address, phone, opening_hours, map_url) VALUES
('Gulberg Branch (SAMPLE)', 'Lahore', 'Sample address: Main Boulevard, Gulberg III, Lahore', '0300-0000001', '12:00 PM - 11:00 PM', 'https://www.google.com/maps/search/?api=1&query=Gulberg+III+Lahore'),
('DHA Branch (SAMPLE)', 'Lahore', 'Sample address: Phase 6, DHA, Lahore', '0300-0000002', '12:00 PM - 11:30 PM', 'https://www.google.com/maps/search/?api=1&query=DHA+Phase+6+Lahore'),
('Model Town Branch (SAMPLE)', 'Lahore', 'Sample address: Model Town, Lahore', '0300-0000003', '1:00 PM - 10:30 PM', 'https://www.google.com/maps/search/?api=1&query=Model+Town+Lahore');

INSERT INTO reviews (customer_name, rating, review_text) VALUES
('Ayesha K.', 5, 'The chicken karahi tastes exactly like home. Warm, fresh and generously portioned.'),
('Usman R.', 5, 'Ordered the BBQ platter for a family dinner. Everyone asked for seconds.'),
('Sara M.', 4, 'Lovely ambience and friendly staff. The reshmi kabab was excellent.');

INSERT INTO gallery (category, title) VALUES
('interior', 'Warm dining hall'),
('food', 'Fresh karahi, served hot'),
('bbq', 'Charcoal grill station'),
('events', 'Family celebration evening'),
('catering', 'Wedding buffet setup'),
('food', 'Biryani and raita');

INSERT INTO blogs (title, slug, excerpt, content, published_at) VALUES
('The Secret Behind a Perfect Karahi', 'secret-perfect-karahi',
 'Why fresh tomatoes, patience and the right heat make all the difference.',
 'A great karahi is a lesson in patience. Our chefs start with fresh tomatoes and ginger, cook the masala slowly until the oil separates, and finish with fresh coriander and green chilies. Simple ingredients, cooked with care.',
 '2026-10-15 10:00:00'),
('Hosting a Desi Dinner at Home', 'hosting-desi-dinner-at-home',
 'Our tips for planning a memorable family dinner with traditional dishes.',
 'Plan a balance of flavors: one rich curry, one grilled dish, a fragrant rice and something cool to finish. Start the cooking early, keep chutneys fresh, and serve everything hot.',
 '2026-11-02 10:00:00');

-- Images: link the illustrated pictures to menu items and gallery
UPDATE menu_items SET image = 'assets/images/food/seekh-kabab.svg' WHERE name = 'Seekh Kabab';
UPDATE menu_items SET image = 'assets/images/food/reshmi-kabab.svg' WHERE name = 'Reshmi Kabab';
UPDATE menu_items SET image = 'assets/images/food/bbq-platter.svg' WHERE name = 'BBQ Platter (for 2)';
UPDATE menu_items SET image = 'assets/images/food/chicken-tikka.svg' WHERE name = 'Chicken Tikka';
UPDATE menu_items SET image = 'assets/images/food/chicken-malai-boti.svg' WHERE name = 'Chicken Malai Boti';
UPDATE menu_items SET image = 'assets/images/food/mutton-chops.svg' WHERE name = 'Mutton Chops';
UPDATE menu_items SET image = 'assets/images/food/mutton-boti.svg' WHERE name = 'Mutton Boti';
UPDATE menu_items SET image = 'assets/images/food/chicken-handi.svg' WHERE name = 'Chicken Handi';
UPDATE menu_items SET image = 'assets/images/food/mutton-handi.svg' WHERE name = 'Mutton Handi';
UPDATE menu_items SET image = 'assets/images/food/chicken-karahi.svg' WHERE name = 'Chicken Karahi (Half)';
UPDATE menu_items SET image = 'assets/images/food/mutton-karahi.svg' WHERE name = 'Mutton Karahi (Half)';
UPDATE menu_items SET image = 'assets/images/food/chicken-biryani.svg' WHERE name = 'Chicken Biryani';
UPDATE menu_items SET image = 'assets/images/food/mutton-biryani.svg' WHERE name = 'Mutton Biryani';
UPDATE menu_items SET image = 'assets/images/food/plain-pulao.svg' WHERE name = 'Plain Pulao';
UPDATE menu_items SET image = 'assets/images/food/chicken-samosa.svg' WHERE name = 'Chicken Samosa (2 pcs)';
UPDATE menu_items SET image = 'assets/images/food/dahi-baray.svg' WHERE name = 'Dahi Baray';
UPDATE menu_items SET image = 'assets/images/food/sweet-lassi.svg' WHERE name = 'Sweet Lassi';
UPDATE menu_items SET image = 'assets/images/food/mint-lemonade.svg' WHERE name = 'Mint Lemonade';
UPDATE menu_items SET image = 'assets/images/food/gulab-jamun.svg' WHERE name = 'Gulab Jamun (2 pcs)';
UPDATE menu_items SET image = 'assets/images/food/zarda.svg' WHERE name = 'Zarda (Sweet Rice)';
UPDATE menu_items SET image = 'assets/images/food/kheer.svg' WHERE name = 'Kheer';
UPDATE gallery SET image = 'assets/images/gallery/gallery-1.svg' WHERE id = 1;
UPDATE gallery SET image = 'assets/images/gallery/gallery-2.svg' WHERE id = 2;
UPDATE gallery SET image = 'assets/images/gallery/gallery-3.svg' WHERE id = 3;
UPDATE gallery SET image = 'assets/images/gallery/gallery-4.svg' WHERE id = 4;
UPDATE gallery SET image = 'assets/images/gallery/gallery-5.svg' WHERE id = 5;
UPDATE gallery SET image = 'assets/images/gallery/gallery-6.svg' WHERE id = 6;
