-- =============================================
-- DATABASE: BOOKSTORE - Website Thương Mại Sách
-- =============================================

CREATE DATABASE IF NOT EXISTS bookstore CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bookstore;

-- =============================================
-- Bảng: users (Tài khoản người dùng)
-- =============================================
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
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Bảng: categories (Thể loại sách)
-- =============================================
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Bảng: books (Sách)
-- =============================================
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
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
    INDEX idx_category (category_id),
    INDEX idx_slug (slug),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Bảng: orders (Đơn hàng)
-- =============================================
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
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_status (status),
    INDEX idx_order_code (order_code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Bảng: order_details (Chi tiết đơn hàng)
-- =============================================
CREATE TABLE order_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    book_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    INDEX idx_order (order_id),
    INDEX idx_book (book_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Bảng: reviews (Đánh giá sách)
-- =============================================
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT NOT NULL,
    comment TEXT,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_book (book_id),
    INDEX idx_user (user_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Bảng: cart (Giỏ hàng - cho user đã đăng nhập)
-- =============================================
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_book (user_id, book_id),
    INDEX idx_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Bảng: admin_logs (Lịch sử thao tác admin)
-- =============================================
CREATE TABLE admin_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    action VARCHAR(100) NOT NULL,
    description TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_admin (admin_id),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- DỮ LIỆU MẪU
-- =============================================

-- Admin mặc định (password: admin123)
INSERT INTO users (full_name, email, phone, password, role) VALUES
('Admin', 'admin@bookstore.com', '0123456789', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Thể loại sách
INSERT INTO categories (name, slug, description) VALUES
('Văn học', 'van-hoc', 'Sách văn học trong và ngoài nước'),
('Kinh tế', 'kinh-te', 'Sách về kinh tế, kinh doanh, khởi nghiệp'),
('Kỹ năng sống', 'ky-nang-song', 'Sách phát triển bản thân, kỹ năng mềm'),
('Công nghệ', 'cong-nghe', 'Sách lập trình, công nghệ thông tin'),
('Thiếu nhi', 'thieu-nhi', 'Sách dành cho trẻ em'),
('Tâm lý', 'tam-ly', 'Sách tâm lý học, tư vấn tâm lý'),
('Lịch sử', 'lich-su', 'Sách lịch sử Việt Nam và thế giới'),
('Khoa học', 'khoa-hoc', 'Sách khoa học tự nhiên, vũ trụ');

-- Sách mẫu
INSERT INTO books (title, slug, author, category_id, description, price, discount_price, image, pages, publisher, publish_year, stock) VALUES
('Đắc Nhân Tâm', 'dac-nhan-tam', 'Dale Carnegie', 3, 'Cuốn sách kinh điển về nghệ thuật giao tiếp và ứng xử', 86000, 68000, 'dac-nhan-tam.jpg', 320, 'NXB Tổng Hợp', 2020, 100),
('Nhà Giả Kim', 'nha-gia-kim', 'Paulo Coelho', 1, 'Câu chuyện về hành trình tìm kiếm kho báu và ý nghĩa cuộc sống', 79000, 63000, 'nha-gia-kim.jpg', 227, 'NXB Hội Nhà Văn', 2019, 150),
('Sapiens: Lược Sử Loài Người', 'sapiens', 'Yuval Noah Harari', 7, 'Cuốn sách về lịch sử tiến hóa của loài người', 199000, 159000, 'sapiens.jpg', 543, 'NXB Trẻ', 2021, 80),
('Tư Duy Nhanh Và Chậm', 'tu-duy-nhanh-va-cham', 'Daniel Kahneman', 6, 'Khám phá hai hệ thống tư duy của con người', 169000, 135000, 'tu-duy-nhanh-cham.jpg', 599, 'NXB Thế Giới', 2020, 60),
('Clean Code', 'clean-code', 'Robert C. Martin', 4, 'Cẩm nang viết code sạch cho lập trình viên', 250000, 200000, 'clean-code.jpg', 464, 'Prentice Hall', 2018, 45),
('Tuổi Trẻ Đáng Giá Bao Nhiêu', 'tuoi-tre-dang-gia-bao-nhieu', 'Rosie Nguyễn', 3, 'Sách về định hướng và phát triển bản thân cho giới trẻ', 80000, 64000, 'tuoi-tre.jpg', 280, 'NXB Hội Nhà Văn', 2019, 120),
('Kinh Tế Học Vi Mô', 'kinh-te-hoc-vi-mo', 'N. Gregory Mankiw', 2, 'Giáo trình kinh tế học cơ bản', 180000, NULL, 'kinh-te-vi-mo.jpg', 650, 'NXB Thống Kê', 2021, 50),
('Doraemon - Tập 1', 'doraemon-tap-1', 'Fujiko F. Fujio', 5, 'Truyện tranh thiếu nhi nổi tiếng', 20000, 18000, 'doraemon.jpg', 196, 'NXB Kim Đồng', 2022, 200);


-- =============================================
-- Bảng: notifications (Thông báo)
-- =============================================
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_id INT NULL,
    type VARCHAR(50) NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    INDEX idx_user_read (user_id, is_read),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
