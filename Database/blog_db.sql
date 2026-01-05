-- 1. Khởi tạo Database
CREATE DATABASE IF NOT EXISTS food_review_db;
USE food_review_db;

-- ------------------------------------------------------
-- 2. Cấu trúc bảng `admin`
-- ------------------------------------------------------
DROP TABLE IF EXISTS `admin`;
CREATE TABLE `admin` (
  `id` int NOT NULL AUTO_INCREMENT,
  `first_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `last_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `admin` VALUES 
(1,'Admin','Hệ Thống','admin','$2y$10$y1o0ZjfioujeXWNDrtpSiOMYdBMqjLODbcc9X321ymu9Aytjmm.R2'); -- Mật khẩu: admin

-- ------------------------------------------------------
-- 3. Cấu trúc bảng `users`
-- ------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `firstname` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `users` VALUES 
(1,'Nguyễn Văn A','user01','$2y$10$n5/mu5UY8q2lUOU5zEiuVOTCcOzqPiLJ.iGf1MGcCYrimuep8HKya'),
(2,'Trần Thị B','user02','$2y$10$EKuxqlByfWmJRRiZsJWSG.4sADjvRIdxYCTrvyJ6i8w6SAkcRFpkW');

-- ------------------------------------------------------
-- 4. Cấu trúc bảng `category`
-- ------------------------------------------------------
DROP TABLE IF EXISTS `category`;
CREATE TABLE `category` (
  `id` int NOT NULL AUTO_INCREMENT,
  `category` varchar(127) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `category` (`id`, `category`) VALUES 
(1,'Món Việt Nam'),
(2,'Món Á - Âu'),
(3,'Cà phê & Dessert'),
(4,'Ăn vặt & Vỉa hè'),
(5,'Nhà hàng sang trọng'),
(6,'Món chay');

-- ------------------------------------------------------
-- 5. Cấu trúc bảng `post` (Dùng category_id và crated_at)
-- ------------------------------------------------------
DROP TABLE IF EXISTS `post`;
CREATE TABLE `post` (
  `post_id` int NOT NULL AUTO_INCREMENT,
  `post_title` varchar(500) COLLATE utf8mb4_general_ci NOT NULL,
  `post_text` text COLLATE utf8mb4_general_ci NOT NULL,
  `category_id` int NOT NULL,
  `publish` int NOT NULL DEFAULT '1',
  `cover_url` varchar(255) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'default_food.jpg',
  `crated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`post_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `post` (`post_id`, `post_title`, `post_text`, `category_id`, `cover_url`) VALUES 
(1, 'Phở Thìn Lò Đúc - Hương vị phở bò tái lăn trứ danh Hà Nội', '<div><h3>Cảm nhận chung</h3><p>Nước dùng béo ngậy, thịt bò được xào tái lăn thơm mùi tỏi. Đây là địa chỉ không thể bỏ qua khi đến Hà Nội.</p><ul><li>Giá: 90.000đ</li><li>Phục vụ: Khá nhanh</li><li>Không gian: Bình dân</li></ul></div>', 1, 'pho-thin.jpg'),
(2, 'Pizza 4P\'s - Khi ẩm thực Ý kết hợp phong cách Nhật', '<div><h3>Đánh giá</h3><p>Pizza phô mai Burrata huyền thoại vẫn giữ phong độ tốt. Không gian sang trọng, phù hợp hẹn hò.</p><p>Điểm cộng: Nhân viên cực kỳ tinh tế.</p></div>', 2, 'pizza-4ps.jpg'),
(3, 'The Workshop Coffee - Góc cà phê Specialty cho người sành sỏi', '<div><p>Nằm trên một căn chung cư cũ, không gian đậm chất Industrial. Cà phê ở đây được pha chế rất cầu kỳ bằng nhiều phương pháp như V60, Syphon.</p></div>', 3, 'workshop-coffee.jpg'),
(4, 'Bánh Mì Huỳnh Hoa - Ổ bánh mì "đắt xắt ra miếng" tại Sài Gòn', '<div><p>Một ổ bánh mì nặng gần nửa ký với đủ loại chả, bơ và pate cực kỳ thơm béo. Phải xếp hàng khá lâu nhưng rất xứng đáng.</p></div>', 4, 'banh-mi-hh.jpg');

-- ------------------------------------------------------
-- 6. Cấu trúc bảng `comment`
-- ------------------------------------------------------
DROP TABLE IF EXISTS `comment`;
CREATE TABLE `comment` (
  `comment_id` int NOT NULL AUTO_INCREMENT,
  `comment` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `user_id` int NOT NULL,
  `post_id` int NOT NULL,
  `crated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`comment_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `comment` VALUES (1, 'Quán này ngon thật, mình mới ăn hôm qua!', 1, 1, NOW());

-- ------------------------------------------------------
-- 7. Cấu trúc bảng `post_like`
-- ------------------------------------------------------
DROP TABLE IF EXISTS `post_like`;
CREATE TABLE `post_like` (
  `like_id` int NOT NULL AUTO_INCREMENT,
  `liked_by` int NOT NULL,
  `post_id` int NOT NULL,
  `liked_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`like_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `post_like` (liked_by, post_id) VALUES (1, 1), (2, 1), (1, 2);