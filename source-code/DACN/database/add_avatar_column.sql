-- Thêm cột avatar vào bảng users
ALTER TABLE users ADD COLUMN avatar VARCHAR(255) NULL AFTER phone;
