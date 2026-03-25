
USE sneaker_store_db;

SET SQL_SAFE_UPDATES = 0;

-- 1. Bảng Loại sản phẩm
INSERT INTO product_categories (ma_loai, ten_loai) VALUES
('SP001', 'Giày High-top '),
('SP002', 'Giày Mid-top'),
('SP003', 'Giày Low-top'),
('SP004', 'Giày Slip-on'),
('SP005', 'Giày Chunky Sneaker'),
('SP006', 'Giày Canvas Sneaker'),
('SP007', 'Giày Running/Lifestyle');


-- 2. Bảng Nhà sản xuất
INSERT INTO manufacturers (ma_nsx, ten_nsx, quoc_gia, lien_he) VALUES
-- QUỐC TẾ
('NSX001', 'Nike', 'USA', 'nike_contact@gmail.com'),
('NSX002', 'Adidas', 'Germany', 'adidas_contact@gmail.com'),
('NSX003', 'Puma', 'Germany', 'puma_contact@gmail.com'),
('NSX004', 'Vansn', 'USA', 'vans_contact@gmail.com'),
('NSX005', 'MLB', 'South Korea', 'mlb_contact@gmail.com'),
-- CAO CẤP (Luxury)
('NSX006', 'Gucci', 'Italy', 'gucci_contact@gmail.com'),
('NSX007', 'Louis Vuitton', 'France', 'lv_contact@gmail.com'),
('NSX008', 'Balenciaga', 'Spain', 'balenciaga_contact@gmail.com'),
-- VIỆT NAM
('NSX009', 'Biti''s', 'Vietnam', 'bitis_contact@gmail.com'),
('NSX010', 'Ananas', 'Vietnam', 'ananas_contact@gmail.com'),
('NSX011', 'Shondo', 'Vietnam', 'shondo_contact@gmail.com');
-- 3. Bảng Khách hàng
INSERT INTO customers (ma_kh, ten_kh, sdt, email,password, dia_chi, loai_kh, diem_tich_luy) VALUES
('KH001', 'Nguyễn Văn Minh', '0912345678', 'minhnguyen@gmail.com','minh123', 'Hà Nội', 'VIP', 1000), 
('KH002', 'Trần Thị Huyền', '0987654321', 'huyentran@gmail.com','huyen123', 'TP. Hồ Chí Minh', 'Thường', 200), 
('KH003', 'Lê Văn Hùng', '0934567890', 'hunglv@gmail.com','hung123', 'Đà Nẵng', 'VIP', 1500), 
('KH004', 'Phạm Hoàng Lan', '0976543210', 'lanph@gmail.com','lan123','Hải Phòng', 'Thường', 300), 
('KH005', 'Đặng Thị Hoa', '0901234567', 'hoadt@gmail.com','hoa123', 'Huế', 'VIP', 2000), 
('KH006', 'Ngô Văn Kiên', '0962345678', 'kienngo@gmail.com','kien123', 'Cần Thơ', 'Thường', 100),
('KH007', 'Bùi Quốc Anh', '0911111111', 'quocanh@gmail.com','anh123', 'Hà Nội', 'Thường', 150),
('KH008', 'Phan Thị Mai', '0922222222', 'maiphan@gmail.com','mai123', 'TP. Hồ Chí Minh', 'VIP', 2500),
('KH009', 'Võ Minh Tâm', '0933333333', 'tamvo@gmail.com','tam123', 'Đà Nẵng', 'Thường', 400),
('KH010', 'Đỗ Thanh Tùng', '0944444444', 'tungdo@gmail.com','tung123', 'Nha Trang', 'VIP', 1800),
('KH011', 'Trịnh Gia Bảo', '0955555555', 'baotg@gmail.com','bao123', 'Hải Dương', 'Thường', 120),
('KH012', 'Lý Khánh Linh', '0966666666', 'linhly@gmail.com','linh123', 'Bình Dương', 'VIP', 3000),
('KH013', 'Huỳnh Công Đức', '0977777777', 'duchuynh@gmail.com','duc123', 'Quảng Nam', 'Thường', 250),
('KH014', 'Nguyễn Thảo Vy', '0988888888', 'thaovy@gmail.com','vy123', 'Vũng Tàu', 'VIP', 2200),
('KH015', 'Phạm Quốc Cường', '0999999999', 'cuongpham@gmail.com','cuong123', 'Bắc Ninh', 'Thường', 350),
('KH016', 'Trần Nhật Nam', '0901111222', 'namtran@gmail.com','nam123', 'Cần Thơ', 'VIP', 2700),
('KH017', 'Lê Phương Anh', '0912222333', 'phuonganh@gmail.com','anh456', 'Hà Nội', 'Thường', 180),
('KH018', 'Đinh Tuấn Kiệt', '0923333444', 'kietdinh@gmail.com','kiet123', 'TP. Hồ Chí Minh', 'VIP', 3200),
('KH019', 'Nguyễn Minh Khoa', '0934444555', 'khoamn@gmail.com','khoa123', 'Đồng Nai', 'Thường', 210),
('KH020', 'Vũ Hải Yến', '0945555666', 'yenvu@gmail.com','yen123', 'Huế', 'VIP', 2600);
-- Bảng Phân quyền
INSERT INTO permissions (chuc_vu, quyen) VALUES
('Quản lý', 'Toàn quyền'),
('NV Thu ngân', 'Chỉ xem, Xác nhận hoá đơn'),
('NV Kho', 'Chỉ xem, Chỉ xem sản phẩm và nhà sản xuất');

-- 4. Bảng Nhân sự
INSERT INTO employees (ma_nv, ten_nv, ma_chuc_vu, sdt, email) VALUES
('NV001', 'Nguyễn Thị Mai', 2, '0901234567', 'mai@gmail.com'),
('NV002', 'Bùi Lê Hậu', 1, '0902345678', 'hau@gmail.com'),
('NV003', 'Trần Minh Phong', 3, '0903456789', 'phong@gmail.com'),
('NV004', 'Đặng Quốc Hùng', 2, '0904567890', 'quochung@gmail.com'),
('NV005', 'Lê Thị Nhàn', 2, '0905678901', 'nhan@gmail.com');

-- 5. Bảng Sản phẩm
INSERT INTO products (ma_sp, ten_sp, loai_sp, mau_sac, size, gia_ban, so_luong, ma_vach, mo_ta, ma_nsx) VALUES
('SP001', 'Nike Air Max 270 cổ cao', 1, 'Đen', 42, 3500000, 50, '1234567890123',
 'Sneaker Nike Air Max 270 cổ cao, đệm khí êm ái, phù hợp chạy bộ và streetwear.', 1),

('SP002', 'Adidas Ultraboost 22 cổ cao', 1, 'Trắng', 41, 4200000, 40, '1234567890124',
 'Sneaker Adidas Ultraboost 22 cổ cao, với công nghệ Boost hoàn trả năng lượng.', 2),

('SP003', 'Puma RS-X cổ trung', 2, 'Xám', 40, 2800000, 60, '1234567890125',
 'Sneaker Puma RS-X cổ trung, phong cách chunky cá tính, phù hợp giới trẻ.', 3),

('SP004', 'New Balance 550 cổ trung', 2, 'Trắng', 42, 3200000, 35, '1234567890126',
 'Sneaker New Balance 550 cổ trung,  thiết kế retro, form ôm chân.', 4),

('SP005', 'Converse Chuck 70 cổ thấp', 3, 'Đen', 39, 1900000, 70, '1234567890127',
 'Sneaker Converse Chuck 70 cổ thấp, chất vải canvas bền bỉ.', 5),

('SP006', 'Nike Air Force 1 cổ thấp', 3, 'Trắng', 43, 2900000, 90, '1234567890128',
 'Sneaker Nike Air Force 1 cổ thấp, dễ phối đồ.', 1),

('SP007', 'Adidas Forum Slip', 4, 'Xanh', 41, 2500000, 55, '1234567890130',
 'Sneaker Adidas Forum Low phong cách bóng rổ cổ điển.', 2),

('SP008', 'Vans Old Skool ', 4, 'Đen', 40, 1700000, 80, '1234567890131',
 'Sneaker Vans Old Skool thiết kế vạch sọc đặc trưng.', 6),

('SP009', 'MLB Chunky Liner', 5, 'Be', 38, 2600000, 45, '1234567890132',
 'Sneaker MLB Chunky phong cách Hàn Quốc, đế cao thời trang.', 7),

('SP010', 'Jordan 1 Chunky', 5, 'Đỏ', 42, 4500000, 30, '1234567890133',
 'Sneaker Jordan 1 Chunky lấy cảm hứng từ bóng rổ NBA.', 1),

('SP011', 'Nike Dunk Canvas', 6, 'Xanh lá', 41, 4000000, 65, '1234567890134',
 'Sneaker Nike Dunk Canvas phối màu trẻ trung, hot trend.', 1),

('SP012', 'Adidas Samba OG', 6, 'Trắng', 40, 3000000, 75, '1234567890135',
 'Sneaker Adidas Samba OG phong cách cổ điển châu Âu.', 2),

('SP013', 'Puma Suede Classic', 7, 'Nâu', 39, 2200000, 50, '1234567890136',
 'Sneaker Puma Suede Classic chất liệu da lộn cao cấp.', 3),

('SP014', 'New Balance 327', 7, 'Cam', 44, 3100000, 55, '1234567890137',
 'Sneaker New Balance 327 thiết kế thể thao năng động.', 4),

('SP015', 'Nike React Infinity Run', 1, 'Xám', 43, 3900000, 40, '1234567890138',
 'Sneaker Nike React Infinity Run hỗ trợ chạy bộ đường dài.', 1),

('SP016', 'Adidas NMD R1', 2, 'Đen', 42, 3600000, 60, '1234567890139',
 'Sneaker Adidas NMD R1 phong cách hiện đại, đế Boost êm ái.', 2),

('SP017', 'Asics Gel-Kayano 29', 3, 'Xanh dương', 42, 4100000, 45, '1234567890140',
 'Sneaker Asics Gel-Kayano 29 chuyên chạy bộ, hỗ trợ ổn định bàn chân.', 8),

-- HIGH-TOP
('SP018', 'Gucci High Sneaker', 1, 'Trắng', 41, 18000000, 15, '1234567890141',
 'Sneaker Gucci cổ cao phong cách luxury, chất liệu da cao cấp.', 6),

('SP019', 'Balenciaga Defender High', 1, 'Đen', 42, 21000000, 10, '1234567890142',
 'Sneaker Balenciaga cổ cao thiết kế hầm hố, đậm chất streetwear.', 8),

-- MID-TOP
('SP020', 'Biti''s Hunter Mid', 2, 'Xanh navy', 40, 1200000, 120, '1234567890143',
 'Biti''s Hunter cổ trung, nhẹ và phù hợp di chuyển hằng ngày.', 9),

('SP021', 'Ananas Urbas Mid', 2, 'Be', 39, 950000, 85, '1234567890144',
 'Ananas Urbas cổ trung, thiết kế trẻ trung, giá hợp lý.', 10),

-- LOW-TOP
('SP022', 'Shondo Low Basic', 3, 'Trắng', 41, 850000, 100, '1234567890145',
 'Shondo Low Basic phong cách tối giản, dễ phối đồ.', 11),

('SP023', 'Louis Vuitton Trainer Low', 3, 'Xám', 42, 25000000, 8, '1234567890146',
 'LV Trainer Low thiết kế sang trọng, biểu tượng thời trang cao cấp.', 7),

-- SLIP-ON
('SP024', 'Vans Classic Slip-On', 4, 'Carô', 40, 1600000, 70, '1234567890147',
 'Vans Slip-On họa tiết caro đặc trưng, phong cách trẻ trung.', 4),

('SP025', 'MLB Slip Chunky', 4, 'Hồng', 38, 2400000, 50, '1234567890148',
 'MLB Slip-on đế cao phong cách Hàn Quốc.', 5),

-- CHUNKY
('SP026', 'Balenciaga Triple S', 5, 'Trắng', 43, 23000000, 12, '1234567890149',
 'Balenciaga Triple S biểu tượng chunky sneaker cao cấp.', 8),

('SP027', 'Nike ZoomX Chunky', 5, 'Xanh lá', 42, 4700000, 35, '1234567890150',
 'Nike ZoomX phong cách chunky, đệm êm ái.', 1),

-- CANVAS
('SP028', 'Converse Chuck Taylor All Star', 6, 'Đỏ', 40, 1700000, 90, '1234567890151',
 'Converse Chuck Taylor All Star cổ điển, chất liệu canvas bền bỉ.', 5),

('SP029', 'Ananas Basas Canvas', 6, 'Vàng', 39, 790000, 110, '1234567890152',
 'Ananas Basas Canvas phong cách đơn giản, trẻ trung.', 10),

-- RUNNING / LIFESTYLE
('SP030', 'Nike Pegasus 40', 7, 'Xanh dương', 42, 1700000, 60, '1237890153',
 'Nike Pegasus 40 chuyên chạy bộ, nhẹ và linh hoạt.', 1),

('SP031', 'Adidas Boston 12', 7, 'Trắng', 41, 4500000, 40, '1234567890154',
 'Adidas Adizero Boston 12 tối ưu cho chạy tốc độ.', 2),

('SP032', 'Asics Gel-Nimbus 26', 7, 'Đen', 43, 4200000, 35, '1234567890155',
 'Asics Gel-Nimbus 26 hỗ trợ tối đa cho runner đường dài.', 8),

-- HIGH-TOP
('SP033', 'Nike Air Jordan 1 High OG', 1, 'Đỏ đen', 42, 5200000, 25, '1234567890156',
 'Jordan 1 High OG thiết kế huyền thoại lấy cảm hứng từ bóng rổ NBA.', 1),

('SP034', 'Adidas Rivalry High', 1, 'Trắng xanh', 41, 3100000, 40, '1234567890157',
 'Adidas Rivalry High phong cách retro basketball.', 2),

-- MID-TOP
('SP035', 'Puma Rebound Mid', 2, 'Đen trắng', 42, 2400000, 55, '1234567890158',
 'Puma Rebound Mid phong cách thể thao năng động.', 3),

('SP036', 'Biti''s Hunter Street Mid', 2, 'Xám', 41, 1350000, 95, '1234567890159',
 'Hunter Street Mid nhẹ, phù hợp học sinh sinh viên.', 9),

-- LOW-TOP
('SP037', 'Nike Court Vision Low', 3, 'Trắng', 43, 2600000, 70, '1234567890160',
 'Nike Court Vision Low cảm hứng từ bóng rổ cổ điển.', 1),

('SP038', 'Adidas Stan Smith', 3, 'Trắng xanh lá', 42, 3000000, 65, '1234567890161',
 'Stan Smith biểu tượng sneaker tối giản vượt thời gian.', 2),

('SP039', 'Gucci Ace Low', 3, 'Trắng', 41, 16500000, 12, '1234567890162',
 'Gucci Ace Low sang trọng, logo thêu đặc trưng.', 6),

-- SLIP-ON
('SP040', 'Vans Slip-On Checkerboard', 4, 'Carô đen trắng', 40, 1750000, 80, '1234567890163',
 'Vans Checkerboard kinh điển, dễ phối đồ.', 4),

('SP041', 'Ananas Slip Basic', 4, 'Be', 39, 750000, 100, '1234567890164',
 'Ananas Slip Basic phong cách đơn giản, nhẹ nhàng.', 10),

-- CHUNKY
('SP042', 'MLB Big Ball Chunky', 5, 'Trắng kem', 38, 2700000, 45, '1234567890165',
 'MLB Big Ball Chunky phong cách Hàn Quốc cá tính.', 5),

('SP043', 'Balenciaga Track Sneaker', 5, 'Xám đen', 43, 24500000, 9, '1234567890166',
 'Balenciaga Track thiết kế phức tạp, thời trang cao cấp.', 8),

('SP044', 'Nike M2K Tekno', 5, 'Trắng', 42, 3300000, 50, '1234567890167',
 'Nike M2K Tekno chunky sneaker phong cách dad shoes.', 1),

-- CANVAS
('SP045', 'Converse Run Star Hike', 6, 'Đen', 41, 2800000, 60, '1234567890168',
 'Run Star Hike đế răng cưa cá tính.', 5),

('SP046', 'Biti''s Hunter Canvas', 6, 'Vàng', 40, 990000, 85, '1234567890169',
 'Hunter Canvas trẻ trung, bền bỉ.', 9),

-- RUNNING / LIFESTYLE
('SP047', 'Nike Zoom Fly 5', 7, 'Xanh dương', 42, 4800000, 35, '1234567890170',
 'Zoom Fly 5 tối ưu cho chạy đường dài.', 1),

('SP048', 'Adidas Ultraboost Light', 7, 'Đen', 41, 5000000, 30, '1234567890171',
 'Ultraboost Light siêu nhẹ, hoàn trả năng lượng tốt.', 2),

('SP049', 'Puma Deviate Nitro', 7, 'Cam', 42, 3700000, 40, '1234567890172',
 'Deviate Nitro hỗ trợ tốc độ và ổn định.', 3),

('SP050', 'Asics Gel-Cumulus 25', 7, 'Xám', 43, 3900000, 38, '1234567890173',
 'Gel-Cumulus 25 êm ái cho runner hàng ngày.', 8),

-- LUXURY BỔ SUNG
('SP051', 'Louis Vuitton Skate Sneaker', 3, 'Đen', 42, 27000000, 6, '1234567890174',
 'LV Skate Sneaker thiết kế sang trọng, chất liệu cao cấp.', 7),

('SP052', 'Gucci Rhyton Chunky', 5, 'Trắng', 41, 20000000, 10, '1234567890175',
 'Gucci Rhyton phong cách chunky cao cấp.', 6),

-- VIỆT NAM BỔ SUNG
('SP053', 'Shondo Chunky Street', 5, 'Xanh lá', 40, 1100000, 75, '1234567890176',
 'Shondo Chunky Street giá tốt, phong cách năng động.', 11),

('SP054', 'Ananas Track 6', 7, 'Trắng cam', 41, 1050000, 80, '1234567890177',
 'Ananas Track 6 phù hợp luyện tập và đi chơi.', 10),

('SP055', 'Biti''s Hunter X 2025', 7, 'Đỏ', 42, 1500000, 90, '1234567890178',
 'Hunter X 2025 phiên bản mới, cải tiến đế êm ái.', 9);

-- 6. Bảng Kho hàng
INSERT INTO warehouses (ma_kho, vi_tri_kho, ma_sp, so_luong_ton) VALUES
('KHO001', 'Hà Nội', 1, 30),
('KHO002', 'TP. Hồ Chí Minh', 1, 20),
('KHO001', 'Hà Nội', 2, 15),
('KHO002', 'TP. Hồ Chí Minh', 2, 15),
('KHO001', 'Hà Nội', 3, 10),
('KHO002', 'TP. Hồ Chí Minh', 3, 10),
('KHO001', 'Hà Nội', 4, 5),
('KHO002', 'TP. Hồ Chí Minh', 4, 5),
('KHO001', 'Hà Nội', 5, 12),
('KHO002', 'TP. Hồ Chí Minh', 5, 13);

-- 18. Bảng Giỏ hàng
INSERT INTO carts (ma_kh, tong_tien, trang_thai) VALUES
(1, 3500000, 'Đang xử lý'),
(2, 1200000, 'Đang xử lý'),
(3, 1500000, 'Đã thanh toán'),
(4, 1200000, 'Đang xử lý'),
(5, 5000000, 'Đang xử lý'),
(6, 2500000, 'Đã thanh toán'),
(1, 4000000, 'Đang xử lý'),
(2, 1600000, 'Đang xử lý'),
(3, 3000000, 'Đã thanh toán');

-- 19. Bảng Chi tiết giỏ hàng
INSERT INTO cart_details (ma_gh, ma_sp, so_luong, gia_ban) VALUES
(1, 1, 1, 3500000),
(2, 2, 1, 1200000),
(3, 3, 1, 1500000),
(4, 4, 1, 1500000),
(5, 5, 2, 1600000),
(6, 6, 1, 800000),
(1, 7, 1, 3800000),
(2, 8, 1, 2500000),
(3, 9, 1, 1500000),
(4, 10, 1, 5000000),
(5, 11, 1, 2200000),
(6, 12, 1, 2700000),
(1, 13, 1, 3400000);


-- 11. Bảng Hóa đơn

INSERT INTO invoices 
(ma_hd, ngay_lap, ma_kh, ma_gh, tong_tien, trang_thai, phuong_thuc_tt, loai_hoa_don, ma_nv) 
VALUES
('HD001','2024-11-20 10:30:00',1,1,7000000,'Đã thanh toán','COD','Ship COD',1),
('HD002','2024-11-21 14:00:00',2,2,1200000,'Đã thanh toán','Chuyển khoản','Bank',4),
('HD003','2024-11-22 16:00:00',3,3,1500000,'Chờ thanh toán','Chuyển khoản','Bank',1),
('HD004','2024-11-23 12:00:00',4,4,1200000,'Đã thanh toán','Chuyển khoản','Bank',5),
('HD005','2024-11-24 14:30:00',5,5,5000000,'Chờ thanh toán','COD','Ship COD',4),
('HD006','2024-11-25 16:00:00',6,6,2500000,'Đã thanh toán','Chuyển khoản','Bank',1),
('HD007','2024-11-26 10:00:00',1,1,4000000,'Chờ thanh toán','COD','Ship COD',5),
('HD008','2024-11-27 09:30:00',2,2,1600000,'Chờ thanh toán','Chuyển khoản','Bank',4),
('HD009','2024-11-27 15:00:00',3,3,3000000,'Đã thanh toán','Chuyển khoản','Bank',1),
('HD010','2024-12-05 09:15:00',4,4,5000000,'Đã thanh toán','Chuyển khoản','Bank',2),
('HD011','2024-12-20 14:45:00',5,5,6100000,'Đã thanh toán','Chuyển khoản','Bank',3),
('HD012','2025-01-03 11:00:00',2,2,3800000,'Chờ thanh toán','Chuyển khoản','Bank',4),
('HD013','2025-01-18 16:20:00',1,1,7400000,'Đã thanh toán','COD','Ship COD',5),
('HD014','2025-02-02 13:30:00',6,6,2700000,'Đã thanh toán','Chuyển khoản','Bank',1),
('HD015','2025-02-14 18:10:00',3,3,6000000,'Chờ thanh toán','Chuyển khoản','Bank',2),
('HD016','2025-03-01 10:05:00',4,4,4200000,'Đã thanh toán','Chuyển khoản','Bank',3),
('HD017','2025-03-15 15:40:00',2,2,3100000,'Đã thanh toán','COD','Ship COD',4),
('HD018','2025-04-10 09:50:00',5,5,8000000,'Chờ thanh toán','Chuyển khoản','Bank',1),
('HD019','2025-05-22 17:30:00',1,1,2900000,'Đã thanh toán','Chuyển khoản','Bank',5),
('HD020','2025-06-30 20:00:00',6,6,9500000,'Đã thanh toán','Chuyển khoản','Bank',2),
('HD021','2023-01-15 10:00:00',1,1,3500000,'Đã thanh toán','COD','Ship COD',1),
('HD022','2023-03-22 14:30:00',2,2,6400000,'Đã thanh toán','Chuyển khoản','Bank',4),
('HD023','2023-06-10 16:45:00',3,3,4200000,'Đã thanh toán','Chuyển khoản','Bank',2),
('HD024','2023-09-05 11:20:00',4,4,7800000,'Đã thanh toán','Chuyển khoản','Bank',3),
('HD025','2023-12-18 19:10:00',5,5,5000000,'Chờ thanh toán','COD','Ship COD',5),
('HD026','2026-01-08 09:30:00',6,6,2900000,'Đã thanh toán','Chuyển khoản','Bank',1),
('HD027','2026-02-14 15:00:00',1,1,7000000,'Đã thanh toán','Chuyển khoản','Bank',2),
('HD028','2026-04-20 17:40:00',3,3,3800000,'Chờ thanh toán','Chuyển khoản','Bank',4),
('HD029','2026-07-11 12:10:00',2,2,8400000,'Đã thanh toán','COD','Ship COD',5),
('HD030','2026-11-25 18:25:00',4,4,9500000,'Đã thanh toán','Chuyển khoản','Bank',3);
-- 12. Bảng Chi tiết hóa đơn
INSERT INTO invoice_details (ma_hd, ma_sp, so_luong, gia_ban) VALUES
(1, 1, 2, 3500000),
(2, 2, 1, 1200000),
(3, 3, 1, 1500000),
(4, 4, 1, 1500000),
(5, 5, 2, 1600000),
(6, 6, 1, 800000),
(7, 7, 1, 3800000),
(8, 8, 1, 2500000),
(9, 9, 1, 1500000),
-- HD010
(10, 10, 1, 5000000),

-- HD011
(11, 5, 2, 1600000),
(11, 6, 1, 2900000),

-- HD012
(12, 7, 1, 3800000),

-- HD013
(13, 1, 1, 3500000),
(13, 7, 1, 3800000),

-- HD014
(14, 12, 1, 2700000),

-- HD015
(15, 2, 1, 4200000),
(15, 9, 1, 1500000),

-- HD016
(16, 11, 1, 2200000),
(16, 13, 1, 2000000),

-- HD017
(17, 14, 1, 3100000),

-- HD018
(18, 10, 1, 5000000),
(18, 1, 1, 3000000),

-- HD019
(19, 6, 1, 2900000),

-- HD020
(20, 7, 2, 3800000),
(20, 3, 1, 1900000),
-- HD021
(21, 1, 1, 3500000),

-- HD022
(22, 5, 2, 1600000),
(22, 6, 1, 3200000),

-- HD023
(23, 2, 1, 4200000),

-- HD024
(24, 7, 2, 3800000),

-- HD025
(25, 10, 1, 5000000),
-- HD026
(26, 6, 1, 2900000),

-- HD027
(27, 1, 1, 3500000),
(27, 11, 1, 3500000),

-- HD028
(28, 7, 1, 3800000),

-- HD029
(29, 2, 2, 4200000),

-- HD030
(30, 7, 2, 3800000),
(30, 3, 1, 1900000);


-- Thêm thông tin đăng nhập cho nhân viên
INSERT INTO employee_login (id_nv, email, password) VALUES
(1, 'mai@gmail.com', 'mai123'),
(2, 'hau@gmail.com', 'hau456'),
(3, 'phong@gmail.com', 'phong789'),
(4, 'hung@gmail.com', 'hung101'),
(5, 'nhan@gmail.com', 'nhan102');




SET SQL_SAFE_UPDATES = 1;


