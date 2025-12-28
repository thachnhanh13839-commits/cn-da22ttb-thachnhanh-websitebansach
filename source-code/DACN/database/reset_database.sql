-- =============================================
-- XÓA VÀ TẠO LẠI DATABASE
-- Chạy file này nếu muốn reset toàn bộ
-- =============================================

-- Xóa database cũ (nếu có)
DROP DATABASE IF EXISTS bookstore;

-- Tạo database mới
CREATE DATABASE bookstore CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Thông báo
SELECT 'Database đã được reset thành công!' AS message;
