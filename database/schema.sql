-- ============================================================
-- LOMAM-MOT Agro Inputs and Financial Management System
-- MySQL Database Schema
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = 'STRICT_TRANS_TABLES,NO_ZERO_DATE,NO_ZERO_IN_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

-- ------------------------------------------------------------
-- Table: `users`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `full_name` VARCHAR(150) NOT NULL,
  `role` ENUM('admin','attendant') NOT NULL DEFAULT 'attendant',
  `employee_number` VARCHAR(50) NULL DEFAULT NULL,
  `phone` VARCHAR(20) NULL DEFAULT NULL,
  `avatar` VARCHAR(255) NULL DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `failed_attempts` INT NOT NULL DEFAULT 0,
  `locked_until` DATETIME NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_users_username` (`username`),
  UNIQUE KEY `uk_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: `categories`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT NULL DEFAULT NULL,
  `parent_id` INT UNSIGNED NULL DEFAULT NULL,
  `icon` VARCHAR(100) NULL DEFAULT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_categories_parent_id` (`parent_id`),
  CONSTRAINT `fk_categories_parent` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: `suppliers`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `suppliers`;
CREATE TABLE `suppliers` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `email` VARCHAR(100) NULL DEFAULT NULL,
  `address` TEXT NULL DEFAULT NULL,
  `contact_person` VARCHAR(100) NULL DEFAULT NULL,
  `products_supplied` TEXT NULL DEFAULT NULL,
  `outstanding_balance` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: `products`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `category_id` INT UNSIGNED NOT NULL,
  `unit` VARCHAR(50) NOT NULL DEFAULT 'piece',
  `quantity_in_stock` INT NOT NULL DEFAULT 0,
  `minimum_stock` INT NOT NULL DEFAULT 10,
  `buying_price` DECIMAL(12,2) NOT NULL,
  `selling_price` DECIMAL(12,2) NOT NULL,
  `supplier_id` INT UNSIGNED NULL DEFAULT NULL,
  `expiry_date` DATE NULL DEFAULT NULL,
  `description` TEXT NULL DEFAULT NULL,
  `image` VARCHAR(255) NULL DEFAULT NULL,
  `sku` VARCHAR(50) NULL DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_products_category_id` (`category_id`),
  KEY `idx_products_supplier_id` (`supplier_id`),
  KEY `idx_products_name` (`name`),
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_products_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: `customers`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `customers`;
CREATE TABLE `customers` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `email` VARCHAR(100) NULL DEFAULT NULL,
  `address` TEXT NULL DEFAULT NULL,
  `outstanding_balance` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: `inventory`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `inventory`;
CREATE TABLE `inventory` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` INT UNSIGNED NOT NULL,
  `quantity_change` INT NOT NULL,
  `type` ENUM('in','out','adjustment') NOT NULL,
  `reference_type` VARCHAR(50) NULL DEFAULT NULL,
  `reference_id` INT NULL DEFAULT NULL,
  `notes` TEXT NULL DEFAULT NULL,
  `performed_by` INT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_inventory_product_id` (`product_id`),
  KEY `idx_inventory_performed_by` (`performed_by`),
  CONSTRAINT `fk_inventory_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_inventory_performed_by` FOREIGN KEY (`performed_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: `sales`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `sales`;
CREATE TABLE `sales` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `sale_number` VARCHAR(30) NOT NULL,
  `customer_id` INT UNSIGNED NULL DEFAULT NULL,
  `subtotal` DECIMAL(12,2) NOT NULL,
  `discount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `tax` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `total` DECIMAL(12,2) NOT NULL,
  `amount_paid` DECIMAL(12,2) NOT NULL,
  `payment_method` ENUM('cash','mobile_money','credit','bank') NOT NULL DEFAULT 'cash',
  `payment_status` ENUM('paid','partial','unpaid') NOT NULL DEFAULT 'paid',
  `notes` TEXT NULL DEFAULT NULL,
  `created_by` INT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_sales_sale_number` (`sale_number`),
  KEY `idx_sales_created_at` (`created_at`),
  KEY `idx_sales_customer_id` (`customer_id`),
  KEY `idx_sales_created_by` (`created_by`),
  CONSTRAINT `fk_sales_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_sales_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: `sale_items`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `sale_items`;
CREATE TABLE `sale_items` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `sale_id` INT UNSIGNED NOT NULL,
  `product_id` INT UNSIGNED NOT NULL,
  `quantity` INT NOT NULL,
  `unit_price` DECIMAL(12,2) NOT NULL,
  `buying_price` DECIMAL(12,2) NOT NULL,
  `total` DECIMAL(12,2) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_sale_items_sale_id` (`sale_id`),
  KEY `idx_sale_items_product_id` (`product_id`),
  CONSTRAINT `fk_sale_items_sale` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_sale_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: `customer_payments`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `customer_payments`;
CREATE TABLE `customer_payments` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `customer_id` INT UNSIGNED NOT NULL,
  `sale_id` INT UNSIGNED NULL DEFAULT NULL,
  `amount` DECIMAL(12,2) NOT NULL,
  `payment_method` ENUM('cash','mobile_money','bank') NOT NULL DEFAULT 'cash',
  `reference_number` VARCHAR(100) NULL DEFAULT NULL,
  `notes` TEXT NULL DEFAULT NULL,
  `received_by` INT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_customer_payments_customer_id` (`customer_id`),
  KEY `idx_customer_payments_sale_id` (`sale_id`),
  KEY `idx_customer_payments_received_by` (`received_by`),
  CONSTRAINT `fk_customer_payments_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_customer_payments_sale` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_customer_payments_received_by` FOREIGN KEY (`received_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: `expense_categories`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `expense_categories`;
CREATE TABLE `expense_categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT NULL DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: `expenses`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `expenses`;
CREATE TABLE `expenses` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `expense_category_id` INT UNSIGNED NOT NULL,
  `amount` DECIMAL(12,2) NOT NULL,
  `expense_date` DATE NOT NULL,
  `description` TEXT NULL DEFAULT NULL,
  `receipt_path` VARCHAR(255) NULL DEFAULT NULL,
  `payment_method` ENUM('cash','mobile_money','bank') NOT NULL DEFAULT 'cash',
  `recorded_by` INT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_expenses_expense_category_id` (`expense_category_id`),
  KEY `idx_expenses_expense_date` (`expense_date`),
  KEY `idx_expenses_recorded_by` (`recorded_by`),
  CONSTRAINT `fk_expenses_category` FOREIGN KEY (`expense_category_id`) REFERENCES `expense_categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_expenses_recorded_by` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: `supplier_payments`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `supplier_payments`;
CREATE TABLE `supplier_payments` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `supplier_id` INT UNSIGNED NOT NULL,
  `amount` DECIMAL(12,2) NOT NULL,
  `payment_method` ENUM('cash','mobile_money','bank') NOT NULL DEFAULT 'cash',
  `reference_number` VARCHAR(100) NULL DEFAULT NULL,
  `notes` TEXT NULL DEFAULT NULL,
  `payment_date` DATE NOT NULL,
  `recorded_by` INT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_supplier_payments_supplier_id` (`supplier_id`),
  KEY `idx_supplier_payments_recorded_by` (`recorded_by`),
  CONSTRAINT `fk_supplier_payments_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_supplier_payments_recorded_by` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: `financial_transactions`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `financial_transactions`;
CREATE TABLE `financial_transactions` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `type` ENUM('income','expense') NOT NULL,
  `category` VARCHAR(50) NOT NULL,
  `reference_type` VARCHAR(50) NULL DEFAULT NULL,
  `reference_id` INT NULL DEFAULT NULL,
  `amount` DECIMAL(12,2) NOT NULL,
  `description` TEXT NOT NULL,
  `balance_after` DECIMAL(12,2) NULL DEFAULT NULL,
  `created_by` INT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_financial_transactions_type` (`type`),
  KEY `idx_financial_transactions_created_at` (`created_at`),
  KEY `idx_financial_transactions_created_by` (`created_by`),
  CONSTRAINT `fk_financial_transactions_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: `notifications`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NULL DEFAULT NULL,
  `type` VARCHAR(50) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `message` TEXT NOT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `link` VARCHAR(255) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_notifications_user_id` (`user_id`),
  KEY `idx_notifications_is_read` (`is_read`),
  CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: `settings`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `setting_key` VARCHAR(100) NOT NULL,
  `setting_value` TEXT NULL DEFAULT NULL,
  `setting_group` VARCHAR(50) NOT NULL DEFAULT 'general',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_settings_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: `activity_logs`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `activity_logs`;
CREATE TABLE `activity_logs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `action` VARCHAR(255) NOT NULL,
  `model` VARCHAR(50) NOT NULL,
  `model_id` INT NULL DEFAULT NULL,
  `old_values` JSON NULL DEFAULT NULL,
  `new_values` JSON NULL DEFAULT NULL,
  `ip_address` VARCHAR(45) NULL DEFAULT NULL,
  `user_agent` VARCHAR(500) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_activity_logs_user_id` (`user_id`),
  KEY `idx_activity_logs_model` (`model`),
  KEY `idx_activity_logs_created_at` (`created_at`),
  CONSTRAINT `fk_activity_logs_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: `backups`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `backups`;
CREATE TABLE `backups` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `filename` VARCHAR(255) NOT NULL,
  `file_path` VARCHAR(500) NOT NULL,
  `file_size` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_by` INT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_backups_created_by` (`created_by`),
  CONSTRAINT `fk_backups_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- SEED DATA
-- ============================================================

-- ------------------------------------------------------------
-- Default admin user
-- Password: admin123
-- NOTE: The password_hash below is a placeholder. In PHP, use:
--   password_hash('admin123', PASSWORD_DEFAULT)
-- to generate a proper bcrypt hash and replace this value.
-- ------------------------------------------------------------
INSERT INTO `users` (`username`, `email`, `password_hash`, `full_name`, `role`, `employee_number`, `phone`, `is_active`)
VALUES ('admin', 'admin@lomam-mot.com', '$2y$10$6n4B1JoDoKz4Fjhm.X7F9OIuBdGCsiWDyU4.oOiqpl//wiqYerAzq', 'System Administrator', 'admin', 'EMP-001', NULL, 1);

-- ------------------------------------------------------------
-- Categories (with subcategories)
-- ------------------------------------------------------------

-- Parent categories
INSERT INTO `categories` (`id`, `name`, `description`, `parent_id`, `icon`, `sort_order`, `is_active`) VALUES
(1,  'Fertilizers',   'Agricultural fertilizers for crop nutrition',   NULL, 'leaf',       1, 1),
(2,  'Pesticides',    'Pesticides for crop protection',                NULL, 'bug',        2, 1),
(3,  'Herbicides',    'Herbicides for weed control',                   NULL, 'spray',      3, 1),
(4,  'Seeds',         'Planting seeds for various crops',              NULL, 'seedling',   4, 1),
(5,  'Tools',         'Farming tools and equipment',                   NULL, 'wrench',     5, 1),
(6,  'Acaricides',    'Acaricides for mite and tick control',          NULL, 'shield',     6, 1),
(7,  'Rodenticides',  'Rodenticides for rodent control',               NULL, 'zap',        7, 1);

-- Fertilizers (parent_id = 1)
INSERT INTO `categories` (`name`, `description`, `parent_id`, `icon`, `sort_order`, `is_active`) VALUES
('DAP',            'Di-Ammonium Phosphate fertilizer',   1, NULL, 1, 1),
('UREA',           'Urea nitrogen fertilizer',            1, NULL, 2, 1),
('SUPER GREEN',    'Super Green fertilizer blend',       1, NULL, 3, 1),
('VEGIMAX',        'Vegimax crop fertilizer',             1, NULL, 4, 1),
('EASYGRO',        'EasyGro all-purpose fertilizer',     1, NULL, 5, 1);

-- Pesticides (parent_id = 2)
INSERT INTO `categories` (`name`, `description`, `parent_id`, `icon`, `sort_order`, `is_active`) VALUES
('Cyperforce',          'Cypermethrin-based insecticide',        2, NULL, 1, 1),
('Dudu Cyper',          'Dudu Cyperthrin insecticide',           2, NULL, 2, 1),
('Striker',             'Striker insecticide',                   2, NULL, 3, 1),
('Rocket',              'Rocket insecticide',                    2, NULL, 4, 1),
('Dudu Acelamectin',    'Dudu Acelamectin insecticide',         2, NULL, 5, 1),
('MD FOS',              'MD FOS insecticide',                    2, NULL, 6, 1);

-- Herbicides > Non-Selective (parent_id = 3)
INSERT INTO `categories` (`name`, `description`, `parent_id`, `icon`, `sort_order`, `is_active`) VALUES
('Non-Selective',  'Non-selective herbicides',     3, NULL, 1, 1),
('Selective',      'Selective herbicides',          3, NULL, 2, 1);

-- Herbicide subcategories
-- Non-Selective (find its ID via subquery; inserted after parent rows)
INSERT INTO `categories` (`name`, `description`, `parent_id`, `icon`, `sort_order`, `is_active`)
SELECT 'Weed Master', 'Weed Master non-selective herbicide', c.id, NULL, 1, 1
FROM `categories` c WHERE c.name = 'Non-Selective' AND c.parent_id IS NOT NULL
AND NOT EXISTS (SELECT 1 FROM `categories` x WHERE x.name = 'Weed Master' AND x.parent_id = c.id)
LIMIT 1;

INSERT INTO `categories` (`name`, `description`, `parent_id`, `icon`, `sort_order`, `is_active`)
SELECT 'Force Up', 'Force Up non-selective herbicide', c.id, NULL, 2, 1
FROM `categories` c WHERE c.name = 'Non-Selective' AND c.parent_id IS NOT NULL
AND NOT EXISTS (SELECT 1 FROM `categories` x WHERE x.name = 'Force Up' AND x.parent_id = c.id)
LIMIT 1;

-- Selective (find its ID via subquery)
INSERT INTO `categories` (`name`, `description`, `parent_id`, `icon`, `sort_order`, `is_active`)
SELECT 'MD Maize Plus', 'MD Maize Plus selective herbicide', c.id, NULL, 1, 1
FROM `categories` c WHERE c.name = 'Selective' AND c.parent_id IS NOT NULL
AND NOT EXISTS (SELECT 1 FROM `categories` x WHERE x.name = 'MD Maize Plus' AND x.parent_id = c.id)
LIMIT 1;

-- Seeds (parent_id = 4)
INSERT INTO `categories` (`name`, `description`, `parent_id`, `icon`, `sort_order`, `is_active`) VALUES
('Carrot Nantes',            'Carrot Nantes seeds',               4, NULL, 1, 1),
('Kale Keeper',              'Kale Keeper seeds',                 4, NULL, 2, 1),
('Cabbage Copenhagen',       'Cabbage Copenhagen seeds',          4, NULL, 3, 1),
('Onion Red Creole',         'Onion Red Creole seeds',            4, NULL, 4, 1),
('Tomatoes Rio Grande VF',   'Tomatoes Rio Grande VF seeds',      4, NULL, 5, 1),
('Spinach Fordhook Giant',   'Spinach Fordhook Giant seeds',      4, NULL, 6, 1),
('Eggplant Long Purple',     'Eggplant Long Purple seeds',        4, NULL, 7, 1),
('Eggplant Black Beauty',    'Eggplant Black Beauty seeds',       4, NULL, 8, 1),
('California Wonder',        'California Wonder pepper seeds',    4, NULL, 9, 1),
('Okra',                     'Okra seeds',                        4, NULL, 10, 1);

-- Tools (parent_id = 5)
INSERT INTO `categories` (`name`, `description`, `parent_id`, `icon`, `sort_order`, `is_active`) VALUES
('Gumboots / Migo',                           'Gumboots and Migo footwear',              5, NULL, 1, 1),
('Pangas / Diamond',                          'Pangas and Diamond brand tools',           5, NULL, 2, 1),
('Watering Cans',                             'Watering cans for irrigation',             5, NULL, 3, 1),
('1 Litre Hand Sprayers',                     '1 litre capacity hand sprayers',           5, NULL, 4, 1),
('2 Litre Hand Sprayers',                     '2 litre capacity hand sprayers',           5, NULL, 5, 1),
('16 Litre Bomba Magoba Sprayers',            '16 litre Bomba Magoba sprayers',           5, NULL, 6, 1),
('20 Litre Bomba Kaliba Sprayers',            '20 litre Bomba Kaliba sprayers',           5, NULL, 7, 1),
('20 Litre Farmete Sprayers',                 '20 litre Farmete sprayers',                5, NULL, 8, 1),
('PIC Bags',                                  'PIC bags for storage and transport',       5, NULL, 9, 1);

-- Acaricides (parent_id = 6)
INSERT INTO `categories` (`name`, `description`, `parent_id`, `icon`, `sort_order`, `is_active`) VALUES
('Dudu Dust',          'Dudu Dust acaricide',       6, NULL, 1, 1),
('Malathion Dust',     'Malathion Dust acaricide',  6, NULL, 2, 1),
('Alphos',             'Alphos acaricide',           6, NULL, 3, 1),
('Green Leaf',         'Green Leaf acaricide',       6, NULL, 4, 1);

-- Rodenticides (parent_id = 7)
INSERT INTO `categories` (`name`, `description`, `parent_id`, `icon`, `sort_order`, `is_active`) VALUES
('Push Out',   'Push Out rodenticide',   7, NULL, 1, 1),
('Fuko Kill',  'Fuko Kill rodenticide',  7, NULL, 2, 1);

-- ------------------------------------------------------------
-- Default expense categories
-- ------------------------------------------------------------
INSERT INTO `expense_categories` (`name`, `description`, `is_active`) VALUES
('Rent',          'Premises rental costs',    1),
('Salaries',      'Staff salaries and wages', 1),
('Transport',     'Transport and logistics',  1),
('Utilities',     'Electricity, water, etc.', 1),
('Internet',      'Internet and connectivity',1),
('Fuel',          'Fuel and petroleum',        1),
('Equipment',     'Equipment purchases',       1),
('Maintenance',   'Repairs and maintenance',   1),
('Taxes',         'Tax payments',              1),
('Miscellaneous', 'Other expenses',            1);

-- ------------------------------------------------------------
-- Default settings
-- ------------------------------------------------------------
INSERT INTO `settings` (`setting_key`, `setting_value`, `setting_group`) VALUES
('business_name',   'LOMAM-MOT General Enterprises',    'general'),
('currency',        'UGX',                               'general'),
('tax_percentage',  '0',                                 'general'),
('receipt_footer',  'Thank you for your purchase!',      'receipt');

SET FOREIGN_KEY_CHECKS = 1;
