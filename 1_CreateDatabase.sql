-- Xóa database nếu tồn tại
DROP DATABASE IF EXISTS sneaker_store_db;

-- Tạo lại database
CREATE DATABASE sneaker_store_db;

-- Sử dụng database vừa tạo
USE sneaker_store_db;


-- 1. Bảng Loại sản phẩm
CREATE TABLE product_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_loai VARCHAR(50) NOT NULL,
    ten_loai VARCHAR(255) NOT NULL
);

-- 2. Bảng Nhà sản xuất
CREATE TABLE manufacturers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_nsx VARCHAR(50) NOT NULL,
    ten_nsx VARCHAR(255) NOT NULL,
    quoc_gia VARCHAR(100),
    lien_he VARCHAR(255)
);

-- 3. Bảng Khách hàng
CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_kh VARCHAR(50) NOT NULL,
    ten_kh VARCHAR(255) NOT NULL,
    sdt VARCHAR(15),
    email VARCHAR(100),
    password VARCHAR(255) NOT NULL,
    dia_chi VARCHAR(255),
    loai_kh ENUM('VIP', 'Thường') NOT NULL,
    diem_tich_luy INT DEFAULT 0
);


CREATE TABLE customer_sequence (
    current_number INT NOT NULL
);

INSERT INTO customer_sequence (current_number) VALUES (0);


-- Bảng Phân quyền
CREATE TABLE permissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    chuc_vu ENUM('Quản lý', 'NV xác nhận đơn', 'NV Kho') NOT NULL,
    quyen VARCHAR(255) NOT NULL
);
ALTER TABLE permissions ADD INDEX (chuc_vu);

-- BẢNG NHÂN SỰ
CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_nv VARCHAR(50) NOT NULL,
    ten_nv VARCHAR(255) NOT NULL,
    ma_chuc_vu INT NOT NULL,
    sdt VARCHAR(15),
    email VARCHAR(100),
    FOREIGN KEY (ma_chuc_vu) REFERENCES permissions(id)
);
ALTER TABLE employees ADD INDEX (ma_nv);

-- 5. Bảng Sản phẩm
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_sp VARCHAR(50) NOT NULL,
    hinh_anh VARCHAR(255) ,
    ten_sp VARCHAR(255) NOT NULL,
    loai_sp INT NOT NULL,
    mau_sac VARCHAR(50),
    size INT,
    gia_ban INT NOT NULL,
    so_luong INT NOT NULL,
    ma_vach VARCHAR(100),
    mo_ta TEXT,
    ma_nsx INT NOT NULL,
    FOREIGN KEY (loai_sp) REFERENCES product_categories(id),
    FOREIGN KEY (ma_nsx) REFERENCES manufacturers(id)
);

-- 6. Bảng Kho hàng
CREATE TABLE warehouses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_kho VARCHAR(50) NOT NULL,
    vi_tri_kho VARCHAR(255),
    ma_sp INT NOT NULL,
    so_luong_ton INT NOT NULL,
    FOREIGN KEY (ma_sp) REFERENCES products(id)
);

-- 7. Bảng Lịch sử giá
CREATE TABLE price_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_sp INT NOT NULL,
    gia_ban INT NOT NULL,
    ngay_cap_nhat DATETIME NOT NULL,
    FOREIGN KEY (ma_sp) REFERENCES products(id) ON DELETE CASCADE
);

ALTER TABLE price_history DROP FOREIGN KEY price_history_ibfk_1;

ALTER TABLE price_history
ADD CONSTRAINT price_history_ibfk_1 FOREIGN KEY (ma_sp) REFERENCES products (id) ON DELETE CASCADE;

-- 9. Bảng Giỏ hàng
CREATE TABLE carts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_kh INT NOT NULL,
    tong_tien INT NOT NULL,
    trang_thai ENUM('Đang xử lý', 'Đã thanh toán') NOT NULL,
    FOREIGN KEY (ma_kh) REFERENCES customers(id)
);

-- 10. Bảng Chi tiết giỏ hàng
CREATE TABLE cart_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_gh INT NOT NULL,
    ma_sp INT NOT NULL,
    so_luong INT NOT NULL,
    gia_ban INT NOT NULL,
    FOREIGN KEY (ma_gh) REFERENCES carts(id),
    FOREIGN KEY (ma_sp) REFERENCES products(id) ON DELETE CASCADE
);

-- 11. Bảng Hóa đơn
CREATE TABLE invoices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_hd VARCHAR(50) NOT NULL UNIQUE,
    ngay_lap TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL,
    ma_kh INT NOT NULL,
    ma_gh INT NOT NULL,
    tong_tien INT NOT NULL,
    trang_thai ENUM('Đã thanh toán', 'Chờ thanh toán') NOT NULL,
    phuong_thuc_tt ENUM('COD', 'Chuyển khoản') NOT NULL,
    loai_hoa_don ENUM('Ship COD', 'Bank') NOT NULL,
    ma_nv INT NOT NULL,
    FOREIGN KEY (ma_kh) REFERENCES customers(id),
    FOREIGN KEY (ma_gh) REFERENCES carts(id),
    FOREIGN KEY (ma_nv) REFERENCES employees(id)
);

CREATE TABLE invoice_sequence (
    current_number INT NOT NULL
);

INSERT INTO invoice_sequence (current_number) VALUES (0);


-- BẢNG CHI TIẾT HÓA ĐƠN
CREATE TABLE invoice_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_hd INT NOT NULL,
    ma_sp INT NOT NULL,
    so_luong INT NOT NULL,
    gia_ban INT NOT NULL,
    FOREIGN KEY (ma_hd) REFERENCES invoices(id),
    FOREIGN KEY (ma_sp) REFERENCES products(id)
);

-- Bảng thông tin đăng nhập của nhân viên
CREATE TABLE employee_login (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_nv INT NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    FOREIGN KEY (id_nv) REFERENCES employees(id) ON DELETE CASCADE
);

ALTER TABLE cart_details ADD size INT NOT NULL;
ALTER TABLE invoice_details ADD size INT NOT NULL;
CREATE TABLE favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_kh INT NOT NULL,
    ma_sp INT NOT NULL,
    ngay_them TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (ma_kh) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (ma_sp) REFERENCES products(id) ON DELETE CASCADE
);
ALTER TABLE favorites ADD UNIQUE(ma_kh, ma_sp);