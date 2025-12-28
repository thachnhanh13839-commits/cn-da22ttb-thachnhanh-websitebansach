-- Thêm đơn hàng mẫu để test
USE bookstore;

-- Thêm user mẫu
INSERT INTO users (full_name, email, phone, password, role) VALUES
('Thạch Nhanh', 'nhanh@example.com', '0123456789', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

SET @user_id = LAST_INSERT_ID();

-- Đơn hàng chờ xác nhận
INSERT INTO orders (user_id, order_code, full_name, phone, address, total_amount, payment_method, status, created_at) VALUES
(@user_id, 'ORD1763874798582', 'Thạch Nhanh', '0123456789', '123 Đường ABC, Quận 1, TP.HCM', 357000, 'cod', 'pending', '2025-11-24 16:17:00');

SET @order_id = LAST_INSERT_ID();
INSERT INTO order_details (order_id, book_id, quantity, price) VALUES
(@order_id, 1, 2, 68000),
(@order_id, 2, 1, 63000),
(@order_id, 6, 2, 64000),
(@order_id, 8, 5, 18000);

-- Đơn hàng đang xử lý
INSERT INTO orders (user_id, order_code, full_name, phone, address, total_amount, payment_method, status, created_at) VALUES
(@user_id, 'ORD1763974051504', 'Thạch Nhanh', '0123456789', '123 Đường ABC, Quận 1, TP.HCM', 126000, 'cod', 'processing', '2025-11-24 15:36:00');

SET @order_id = LAST_INSERT_ID();
INSERT INTO order_details (order_id, book_id, quantity, price) VALUES
(@order_id, 1, 1, 68000),
(@order_id, 6, 1, 64000);

-- Đơn hàng đang giao
INSERT INTO orders (user_id, order_code, full_name, phone, address, total_amount, payment_method, status, created_at) VALUES
(@user_id, 'ORD1763874500000', 'Thạch Nhanh', '0123456789', '123 Đường ABC, Quận 1, TP.HCM', 200000, 'cod', 'shipping', '2025-11-23 10:00:00');

SET @order_id = LAST_INSERT_ID();
INSERT INTO order_details (order_id, book_id, quantity, price) VALUES
(@order_id, 5, 1, 200000);

-- Đơn hàng hoàn thành
INSERT INTO orders (user_id, order_code, full_name, phone, address, total_amount, payment_method, status, created_at) VALUES
(@user_id, 'ORD1763774500000', 'Thạch Nhanh', '0123456789', '123 Đường ABC, Quận 1, TP.HCM', 483000, 'cod', 'completed', '2025-11-22 14:30:00');

SET @order_id = LAST_INSERT_ID();
INSERT INTO order_details (order_id, book_id, quantity, price) VALUES
(@order_id, 1, 1, 68000),
(@order_id, 2, 1, 63000),
(@order_id, 3, 1, 159000),
(@order_id, 4, 1, 135000),
(@order_id, 6, 1, 64000);

-- Đơn hàng đã hủy
INSERT INTO orders (user_id, order_code, full_name, phone, address, total_amount, payment_method, status, created_at) VALUES
(@user_id, 'ORD1763674500000', 'Thạch Nhanh', '0123456789', '123 Đường ABC, Quận 1, TP.HCM', 131000, 'cod', 'cancelled', '2025-11-21 09:15:00');

SET @order_id = LAST_INSERT_ID();
INSERT INTO order_details (order_id, book_id, quantity, price) VALUES
(@order_id, 1, 1, 68000),
(@order_id, 2, 1, 63000);

-- Thêm một số đánh giá mẫu
INSERT INTO reviews (book_id, user_id, rating, comment, status, created_at) VALUES
(1, @user_id, 5, 'Sách hay, nội dung bổ ích', 'approved', '2025-11-24 17:00:00'),
(2, @user_id, 4, 'Câu chuyện cảm động', 'approved', '2025-11-24 16:37:00');
