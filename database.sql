
-- Paddy Market Database
-- InfinityFree compatible database import

USE `if0_43711866_paddymart`;

-- USERS TABLE
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(190) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('farmer','buyer') NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `location` VARCHAR(160) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `business_name` VARCHAR(160) NULL,
  `business_description` TEXT NULL,
  `profile_image` VARCHAR(255) NULL,
  `is_demo` TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- BUYER PRICES TABLE
CREATE TABLE IF NOT EXISTS `buyer_prices` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `buyer_id` INT NOT NULL,
  `paddy_variety` VARCHAR(80) NOT NULL,
  `price_per_kg` DECIMAL(10,2) NOT NULL,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `buyer_variety` (`buyer_id`,`paddy_variety`),
  CONSTRAINT `fk_price_buyer` FOREIGN KEY (`buyer_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- DEMO BUYERS
INSERT INTO `users`
(`full_name`,`email`,`password_hash`,`role`,`phone`,`location`,`business_name`,`business_description`,`profile_image`,`is_demo`)
VALUES
('Lanka Harvest Traders','demo.buyer01@example.test','$2y$12$Q8rFicBAYZ8Qu1wEHB2tG.mO8Imao8O8kLRAOIY98Nx4tEVNXVBFG','buyer','+94 00 000 0000','Kurunegala','Lanka Harvest Traders','Bulk paddy purchasing and collection service.','images/buyer-1.svg',1),
('Golden Grain Buyers','demo.buyer02@example.test','$2y$12$Q8rFicBAYZ8Qu1wEHB2tG.mO8Imao8O8kLRAOIY98Nx4tEVNXVBFG','buyer','+94 00 000 0000','Anuradhapura','Golden Grain Buyers','Buying quality Nadu and Samba paddy.','images/buyer-2.svg',1),
('Rajarata Paddy Centre','demo.buyer03@example.test','$2y$12$Q8rFicBAYZ8Qu1wEHB2tG.mO8Imao8O8kLRAOIY98Nx4tEVNXVBFG','buyer','+94 00 000 0000','Anuradhapura','Rajarata Paddy Centre','Regional paddy collection and wholesale buyer.','images/buyer-3.svg',1),
('Green Field Agro','demo.buyer04@example.test','$2y$12$Q8rFicBAYZ8Qu1wEHB2tG.mO8Imao8O8kLRAOIY98Nx4tEVNXVBFG','buyer','+94 00 000 0000','Polonnaruwa','Green Field Agro','Supporting farmers with transparent buying offers.','images/buyer-4.svg',1),
('Suwanda Agro Traders','demo.buyer05@example.test','$2y$12$Q8rFicBAYZ8Qu1wEHB2tG.mO8Imao8O8kLRAOIY98Nx4tEVNXVBFG','buyer','+94 00 000 0000','Ampara','Suwanda Agro Traders','Paddy purchasing for local mills and distributors.','images/buyer-5.svg',1),
('Sathosa Grain Hub','demo.buyer06@example.test','$2y$12$Q8rFicBAYZ8Qu1wEHB2tG.mO8Imao8O8kLRAOIY98Nx4tEVNXVBFG','buyer','+94 00 000 0000','Hambantota','Sathosa Grain Hub','Paddy collection and seasonal purchasing.','images/buyer-6.svg',1),
('New Harvest Mills','demo.buyer07@example.test','$2y$12$Q8rFicBAYZ8Qu1wEHB2tG.mO8Imao8O8kLRAOIY98Nx4tEVNXVBFG','buyer','+94 00 000 0000','Mannar','New Harvest Mills','Paddy buyer serving farmers across the district.','images/buyer-7.svg',1),
('Lakderana Agro','demo.buyer08@example.test','$2y$12$Q8rFicBAYZ8Qu1wEHB2tG.mO8Imao8O8kLRAOIY98Nx4tEVNXVBFG','buyer','+94 00 000 0000','Batticaloa','Lakderana Agro','Buying traditional and white paddy varieties.','images/buyer-8.svg',1),
('Neluwa Rice & Grain','demo.buyer09@example.test','$2y$12$Q8rFicBAYZ8Qu1wEHB2tG.mO8Imao8O8kLRAOIY98Nx4tEVNXVBFG','buyer','+94 00 000 0000','Galle','Neluwa Rice & Grain','Small and bulk paddy purchasing.','images/buyer-9.svg',1),
('Mahaweli Grain Traders','demo.buyer10@example.test','$2y$12$Q8rFicBAYZ8Qu1wEHB2tG.mO8Imao8O8kLRAOIY98Nx4tEVNXVBFG','buyer','+94 00 000 0000','Trincomalee','Mahaweli Grain Traders','Paddy collection with clear per-kilogram offers.','images/buyer-10.svg',1)
ON DUPLICATE KEY UPDATE
`business_name`=VALUES(`business_name`),
`business_description`=VALUES(`business_description`),
`profile_image`=VALUES(`profile_image`),
`is_demo`=1;

-- SAMPLE PADDY PRICES
-- Prices are illustrative demo data.

INSERT INTO `buyer_prices` (`buyer_id`,`paddy_variety`,`price_per_kg`)
SELECT id,'Samba',
CASE email
WHEN 'demo.buyer01@example.test' THEN 229
WHEN 'demo.buyer02@example.test' THEN 236
WHEN 'demo.buyer03@example.test' THEN 243
WHEN 'demo.buyer04@example.test' THEN 231
WHEN 'demo.buyer05@example.test' THEN 238
WHEN 'demo.buyer06@example.test' THEN 245
WHEN 'demo.buyer07@example.test' THEN 233
WHEN 'demo.buyer08@example.test' THEN 240
WHEN 'demo.buyer09@example.test' THEN 247
WHEN 'demo.buyer10@example.test' THEN 235
END
FROM users WHERE email LIKE 'demo.buyer%@example.test'
ON DUPLICATE KEY UPDATE price_per_kg=VALUES(price_per_kg);

INSERT INTO `buyer_prices` (`buyer_id`,`paddy_variety`,`price_per_kg`)
SELECT id,'Nadu',
CASE email
WHEN 'demo.buyer01@example.test' THEN 216
WHEN 'demo.buyer02@example.test' THEN 223
WHEN 'demo.buyer03@example.test' THEN 230
WHEN 'demo.buyer04@example.test' THEN 218
WHEN 'demo.buyer05@example.test' THEN 225
WHEN 'demo.buyer06@example.test' THEN 213
WHEN 'demo.buyer07@example.test' THEN 220
WHEN 'demo.buyer08@example.test' THEN 227
WHEN 'demo.buyer09@example.test' THEN 215
WHEN 'demo.buyer10@example.test' THEN 222
END
FROM users WHERE email LIKE 'demo.buyer%@example.test'
ON DUPLICATE KEY UPDATE price_per_kg=VALUES(price_per_kg);

INSERT INTO `buyer_prices` (`buyer_id`,`paddy_variety`,`price_per_kg`)
SELECT id,'Keeri Samba',
CASE email
WHEN 'demo.buyer01@example.test' THEN 262
WHEN 'demo.buyer02@example.test' THEN 269
WHEN 'demo.buyer03@example.test' THEN 257
WHEN 'demo.buyer04@example.test' THEN 264
WHEN 'demo.buyer05@example.test' THEN 271
WHEN 'demo.buyer06@example.test' THEN 259
WHEN 'demo.buyer07@example.test' THEN 266
WHEN 'demo.buyer08@example.test' THEN 273
WHEN 'demo.buyer09@example.test' THEN 261
WHEN 'demo.buyer10@example.test' THEN 268
END
FROM users WHERE email LIKE 'demo.buyer%@example.test'
ON DUPLICATE KEY UPDATE price_per_kg=VALUES(price_per_kg);

INSERT INTO `buyer_prices` (`buyer_id`,`paddy_variety`,`price_per_kg`)
SELECT id,'Red Nadu',
CASE email
WHEN 'demo.buyer01@example.test' THEN 215
WHEN 'demo.buyer02@example.test' THEN 222
WHEN 'demo.buyer03@example.test' THEN 210
WHEN 'demo.buyer04@example.test' THEN 217
WHEN 'demo.buyer05@example.test' THEN 224
WHEN 'demo.buyer06@example.test' THEN 212
WHEN 'demo.buyer07@example.test' THEN 219
WHEN 'demo.buyer08@example.test' THEN 207
WHEN 'demo.buyer09@example.test' THEN 214
WHEN 'demo.buyer10@example.test' THEN 221
END
FROM users WHERE email LIKE 'demo.buyer%@example.test'
ON DUPLICATE KEY UPDATE price_per_kg=VALUES(price_per_kg);

INSERT INTO `buyer_prices` (`buyer_id`,`paddy_variety`,`price_per_kg`)
SELECT id,'White Nadu',
CASE email
WHEN 'demo.buyer01@example.test' THEN 231
WHEN 'demo.buyer02@example.test' THEN 219
WHEN 'demo.buyer03@example.test' THEN 226
WHEN 'demo.buyer04@example.test' THEN 233
WHEN 'demo.buyer05@example.test' THEN 221
WHEN 'demo.buyer06@example.test' THEN 228
WHEN 'demo.buyer07@example.test' THEN 235
WHEN 'demo.buyer08@example.test' THEN 223
WHEN 'demo.buyer09@example.test' THEN 230
WHEN 'demo.buyer10@example.test' THEN 237
END
FROM users WHERE email LIKE 'demo.buyer%@example.test'
ON DUPLICATE KEY UPDATE price_per_kg=VALUES(price_per_kg);

INSERT INTO `buyer_prices` (`buyer_id`,`paddy_variety`,`price_per_kg`)
SELECT id,'Suwandel',
CASE email
WHEN 'demo.buyer01@example.test' THEN 316
WHEN 'demo.buyer02@example.test' THEN 304
WHEN 'demo.buyer03@example.test' THEN 311
WHEN 'demo.buyer04@example.test' THEN 318
WHEN 'demo.buyer05@example.test' THEN 306
WHEN 'demo.buyer06@example.test' THEN 313
WHEN 'demo.buyer07@example.test' THEN 301
WHEN 'demo.buyer08@example.test' THEN 308
WHEN 'demo.buyer09@example.test' THEN 315
WHEN 'demo.buyer10@example.test' THEN 303
END
FROM users WHERE email LIKE 'demo.buyer%@example.test'
ON DUPLICATE KEY UPDATE price_per_kg=VALUES(price_per_kg);

INSERT INTO `buyer_prices` (`buyer_id`,`paddy_variety`,`price_per_kg`)
SELECT id,'Pachchaperumal',
CASE email
WHEN 'demo.buyer01@example.test' THEN 349
WHEN 'demo.buyer02@example.test' THEN 337
WHEN 'demo.buyer03@example.test' THEN 344
WHEN 'demo.buyer04@example.test' THEN 332
WHEN 'demo.buyer05@example.test' THEN 339
WHEN 'demo.buyer06@example.test' THEN 346
WHEN 'demo.buyer07@example.test' THEN 334
WHEN 'demo.buyer08@example.test' THEN 341
WHEN 'demo.buyer09@example.test' THEN 348
WHEN 'demo.buyer10@example.test' THEN 336
END
FROM users WHERE email LIKE 'demo.buyer%@example.test'
ON DUPLICATE KEY UPDATE price_per_kg=VALUES(price_per_kg);
