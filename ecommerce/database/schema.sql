




CREATE DATABASE IF NOT EXISTS ecommerce_db 
    CHARACTER SET utf8mb4 
    COLLATE utf8mb4_unicode_ci;

USE ecommerce_db;




CREATE TABLE IF NOT EXISTS users (
    user_id     INT           NOT NULL AUTO_INCREMENT,
    full_name   VARCHAR(100)  NOT NULL,
    email       VARCHAR(100)  NOT NULL UNIQUE,
    password    VARCHAR(255)  NOT NULL,
    phone       VARCHAR(20)   DEFAULT NULL,
    address     TEXT          DEFAULT NULL,
    role        ENUM('customer','admin') NOT NULL DEFAULT 'customer',
    created_at  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    
    PRIMARY KEY (user_id),
    UNIQUE KEY uk_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;




CREATE TABLE IF NOT EXISTS categories (
    category_id  INT          NOT NULL AUTO_INCREMENT,
    name         VARCHAR(50)  NOT NULL,
    description  TEXT         DEFAULT NULL,
    
    PRIMARY KEY (category_id),
    UNIQUE KEY uk_cat_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;




CREATE TABLE IF NOT EXISTS products (
    product_id      INT             NOT NULL AUTO_INCREMENT,
    name            VARCHAR(150)    NOT NULL,
    description     TEXT            DEFAULT NULL,
    price           DECIMAL(10,2)   NOT NULL,
    stock_quantity  INT             NOT NULL DEFAULT 0,
    image_url       VARCHAR(255)    DEFAULT NULL,
    category_id     INT             DEFAULT NULL,
    created_at      TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    
    PRIMARY KEY (product_id),
    INDEX idx_category (category_id),
    INDEX idx_price (price),
    CONSTRAINT fk_product_category 
        FOREIGN KEY (category_id) 
        REFERENCES categories(category_id) 
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;




CREATE TABLE IF NOT EXISTS cart_items (
    cart_id     INT       NOT NULL AUTO_INCREMENT,
    user_id     INT       NOT NULL,
    product_id  INT       NOT NULL,
    quantity    INT       NOT NULL,
    added_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    
    PRIMARY KEY (cart_id),
    UNIQUE KEY uk_user_product (user_id, product_id),
    INDEX idx_cart_user (user_id),
    
    CONSTRAINT chk_quantity CHECK (quantity > 0),
    
    CONSTRAINT fk_cart_user 
        FOREIGN KEY (user_id) 
        REFERENCES users(user_id) 
        ON DELETE CASCADE,
        
    CONSTRAINT fk_cart_product 
        FOREIGN KEY (product_id) 
        REFERENCES products(product_id) 
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;




CREATE TABLE IF NOT EXISTS orders (
    order_id          INT           NOT NULL AUTO_INCREMENT,
    user_id           INT           NOT NULL,
    order_date        TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    total_amount      DECIMAL(10,2) NOT NULL,
    status            ENUM('pending','paid','shipped','delivered','cancelled') 
                      NOT NULL DEFAULT 'pending',
    shipping_address  TEXT          NOT NULL,
    
    PRIMARY KEY (order_id),
    INDEX idx_order_user (user_id),
    INDEX idx_order_status (status),
    
    CONSTRAINT fk_order_user 
        FOREIGN KEY (user_id) 
        REFERENCES users(user_id) 
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;




CREATE TABLE IF NOT EXISTS order_items (
    order_item_id  INT           NOT NULL AUTO_INCREMENT,
    order_id       INT           NOT NULL,
    product_id     INT           DEFAULT NULL,
    quantity       INT           NOT NULL,
    unit_price     DECIMAL(10,2) NOT NULL,
    
    PRIMARY KEY (order_item_id),
    INDEX idx_order_items_order (order_id),
    
    CONSTRAINT fk_item_order 
        FOREIGN KEY (order_id) 
        REFERENCES orders(order_id) 
        ON DELETE CASCADE,
        
    CONSTRAINT fk_item_product 
        FOREIGN KEY (product_id) 
        REFERENCES products(product_id) 
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;




CREATE TABLE IF NOT EXISTS contacts (
    message_id    INT          NOT NULL AUTO_INCREMENT,
    name          VARCHAR(100) NOT NULL,
    email         VARCHAR(100) NOT NULL,
    subject       VARCHAR(100) DEFAULT NULL,
    message       TEXT         NOT NULL,
    is_read       BOOLEAN      NOT NULL DEFAULT FALSE,
    submitted_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    
    PRIMARY KEY (message_id),
    INDEX idx_contact_read (is_read)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;







INSERT INTO users (full_name, email, password, role) VALUES
('مدير النظام', 'admin@eliteshop.com', 
 '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 
 'admin');


INSERT INTO categories (name, description) VALUES
('إلكترونيات',   'أجهزة إلكترونية ومستلزماتها'),
('حواسيب',       'لابتوبات وأجهزة كمبيوتر'),
('ملحقات',       'ملحقات وإكسسوارات التقنية'),
('صوتيات',       'سماعات وأنظمة صوت');


INSERT INTO products (name, description, price, stock_quantity, image_url, category_id) VALUES
('لابتوب UltraBook Pro',
 'معالج Core i7 الجيل الثالث عشر، 16GB RAM، SSD 512GB، شاشة 15.6 بوصة',
 3999.00, 15,
 'assets/images/products/laptop.jpg', 2),

('ساعة ذكية Sport X',
 'شاشة AMOLED، مقاومة للماء IP68، بطارية 7 أيام، تتبع اللياقة',
 249.00, 30,
 'assets/images/products/smartwatch.jpg', 1),

('سماعة لاسلكية Pro Max',
 'عزل ضوضاء نشط، صوت استوديو، بطارية 40 ساعة، بلوتوث 5.3',
 149.00, 50,
 'assets/images/products/headphones.jpg', 4),

('شاحن سريع 65W',
 'شحن سريع لجميع الأجهزة، منفذ USB-C، تقنية GaN',
 79.00, 100,
 'assets/images/products/charger.jpg', 3),

('كاميرا 4K Ultra',
 'دقة 4K، عدسة واسعة، تثبيت رقمي، واي فاي مدمج',
 899.00, 10,
 'assets/images/products/camera.jpg', 1),

('ماوس لاسلكي Silent',
 'صامت 100%، دقة 1600 DPI، بطارية 18 شهراً، إرغونوميك',
 45.00, 75,
 'assets/images/products/mouse.jpg', 3);