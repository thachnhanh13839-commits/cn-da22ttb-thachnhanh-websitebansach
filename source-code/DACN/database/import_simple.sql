-- =============================================
-- IMPORT ĐƠN GIẢN - Chạy từng phần nếu gặp lỗi
-- =============================================

-- BƯỚC 1: Xóa và tạo lại database
DROP DATABASE IF EXISTS bookstore;
CREATE DATABASE bookstore CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bookstore;

-- Tắt foreign key check tạm thời
SET FOREIGN_KEY_CHECKS = 0;

-- BƯỚC 2: Tạo bảng users
DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    avatar VARCHAR(255) NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    status ENUM('active', 'blocked') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- BƯỚC 3: Tạo bảng categories
DROP TABLE IF EXISTS categories;
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- BƯỚC 4: Tạo bảng books
DROP TABLE IF EXISTS books;
CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    author VARCHAR(100) NOT NULL,
    category_id INT NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    discount_price DECIMAL(10,2) DEFAULT NULL,
    image VARCHAR(255),
    pages INT,
    publisher VARCHAR(100),
    publish_year INT,
    stock INT DEFAULT 0,
    views INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- BƯỚC 5: Tạo bảng orders
DROP TABLE IF EXISTS orders;
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_code VARCHAR(50) UNIQUE NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    note TEXT,
    total_amount DECIMAL(10,2) NOT NULL,
    payment_method ENUM('cod', 'online') DEFAULT 'cod',
    status ENUM('pending', 'processing', 'shipping', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- BƯỚC 6: Tạo bảng order_details
DROP TABLE IF EXISTS order_details;
CREATE TABLE order_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    book_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- BƯỚC 7: Tạo bảng reviews
DROP TABLE IF EXISTS reviews;
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT NOT NULL,
    comment TEXT,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- BƯỚC 8: Tạo bảng cart
DROP TABLE IF EXISTS cart;
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_book (user_id, book_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- BƯỚC 9: Tạo bảng admin_logs
DROP TABLE IF EXISTS admin_logs;
CREATE TABLE admin_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    action VARCHAR(100) NOT NULL,
    description TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- BƯỚC 10: Insert dữ liệu mẫu
-- Admin (email: admin@bookstore.com, password: admin123)
INSERT INTO users (full_name, email, phone, password, role) VALUES
('Admin', 'admin@bookstore.com', '0123456789', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Thể loại
INSERT INTO categories (name, slug, description) VALUES
('Văn học', 'van-hoc', 'Sách văn học trong và ngoài nước'),
('Kinh tế', 'kinh-te', 'Sách về kinh tế, kinh doanh, khởi nghiệp'),
('Kỹ năng sống', 'ky-nang-song', 'Sách phát triển bản thân, kỹ năng mềm'),
('Công nghệ', 'cong-nghe', 'Sách lập trình, công nghệ thông tin'),
('Thiếu nhi', 'thieu-nhi', 'Sách dành cho trẻ em'),
('Tâm lý', 'tam-ly', 'Sách tâm lý học, tư vấn tâm lý'),
('Lịch sử', 'lich-su', 'Sách lịch sử Việt Nam và thế giới'),
('Khoa học', 'khoa-hoc', 'Sách khoa học tự nhiên, vũ trụ'),
('Triết học', 'triet-hoc', 'Sách triết học phương Đông và phương Tây'),
('Nghệ thuật', 'nghe-thuat', 'Sách về hội họa, âm nhạc, điện ảnh'),
('Du lịch', 'du-lich', 'Sách hướng dẫn du lịch, khám phá'),
('Nấu ăn', 'nau-an', 'Sách dạy nấu ăn, công thức món ngon'),
('Sức khỏe', 'suc-khoe', 'Sách về sức khỏe, dinh dưỡng, thể dục'),
('Tôn giáo', 'ton-giao', 'Sách về tôn giáo, tâm linh'),
('Tiểu sử', 'tieu-su', 'Sách tiểu sử, hồi ký nhân vật nổi tiếng'),
('Truyện tranh', 'truyen-tranh', 'Manga, comic, truyện tranh Việt Nam');

-- Sách mẫu
INSERT INTO books (title, slug, author, category_id, description, price, discount_price, image, pages, publisher, publish_year, stock) VALUES
('Đắc Nhân Tâm', 'dac-nhan-tam', 'Dale Carnegie', 3, 'Cuốn sách kinh điển về nghệ thuật giao tiếp và ứng xử', 86000, 68000, 'books/dac-nhan-tam.jpg', 320, 'NXB Tổng Hợp', 2020, 100),
('Nhà Giả Kim', 'nha-gia-kim', 'Paulo Coelho', 1, 'Câu chuyện về hành trình tìm kiếm kho báu và ý nghĩa cuộc sống', 79000, 63000, 'books/nha-gia-kim.jpg', 227, 'NXB Hội Nhà Văn', 2019, 150),
('Sapiens: Lược Sử Loài Người', 'sapiens', 'Yuval Noah Harari', 7, 'Cuốn sách về lịch sử tiến hóa của loài người', 199000, 159000, 'books/sapiens.jpg', 543, 'NXB Trẻ', 2021, 80),
('Tư Duy Nhanh Và Chậm', 'tu-duy-nhanh-va-cham', 'Daniel Kahneman', 6, 'Khám phá hai hệ thống tư duy của con người', 169000, 135000, 'books/tu-duy-nhanh-cham.jpg', 599, 'NXB Thế Giới', 2020, 60),
('Clean Code', 'clean-code', 'Robert C. Martin', 4, 'Cẩm nang viết code sạch cho lập trình viên', 250000, 200000, 'books/clean-code.jpg', 464, 'Prentice Hall', 2018, 45),
('Tuổi Trẻ Đáng Giá Bao Nhiêu', 'tuoi-tre-dang-gia-bao-nhieu', 'Rosie Nguyễn', 3, 'Sách về định hướng và phát triển bản thân cho giới trẻ', 80000, 64000, 'books/tuoi-tre.jpg', 280, 'NXB Hội Nhà Văn', 2019, 120),
('Kinh Tế Học Vi Mô', 'kinh-te-hoc-vi-mo', 'N. Gregory Mankiw', 2, 'Giáo trình kinh tế học cơ bản', 180000, NULL, 'books/kinh-te-vi-mo.jpg', 650, 'NXB Thống Kê', 2021, 50),
('Doraemon - Tập 1', 'doraemon-tap-1', 'Fujiko F. Fujio', 5, 'Truyện tranh thiếu nhi nổi tiếng', 20000, 18000, 'books/doraemon.jpg', 196, 'NXB Kim Đồng', 2022, 200);

-- Bật lại foreign key check
SET FOREIGN_KEY_CHECKS = 1;
