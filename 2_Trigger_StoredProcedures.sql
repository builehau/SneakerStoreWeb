USE sneaker_store_db;

DELIMITER $$

CREATE TRIGGER update_customer_sequence
AFTER INSERT ON customers
FOR EACH ROW
BEGIN
    -- Tăng giá trị current_number thêm 1
    UPDATE customer_sequence
    SET current_number = current_number + 1;
END$$

DELIMITER ;

DELIMITER $$

CREATE TRIGGER update_invoice_sequence
AFTER INSERT ON invoices
FOR EACH ROW
BEGIN
    -- Tăng giá trị current_number thêm 1
    UPDATE invoice_sequence
    SET current_number = current_number + 1;
END$$

DELIMITER ;

DELIMITER $$

CREATE TRIGGER after_cart_details_insert
AFTER INSERT ON cart_details
FOR EACH ROW
BEGIN
    -- Cập nhật tổng tiền trong bảng carts
    UPDATE carts
    SET tong_tien = (
        SELECT SUM(cd.so_luong * cd.gia_ban)
        FROM cart_details cd
        WHERE cd.ma_gh = NEW.ma_gh
    )
    WHERE id = NEW.ma_gh;
END$$

DELIMITER ;

DELIMITER $$

CREATE TRIGGER after_cart_details_update
AFTER UPDATE ON cart_details
FOR EACH ROW
BEGIN
    -- Cập nhật tổng tiền trong bảng carts
    UPDATE carts
    SET tong_tien = (
        SELECT SUM(cd.so_luong * cd.gia_ban)
        FROM cart_details cd
        WHERE cd.ma_gh = NEW.ma_gh
    )
    WHERE id = NEW.ma_gh;
END$$

DELIMITER ;

DELIMITER $$

CREATE TRIGGER after_cart_details_delete
AFTER DELETE ON cart_details
FOR EACH ROW
BEGIN
    -- Cập nhật tổng tiền trong bảng carts sau khi xóa
    UPDATE carts
    SET tong_tien = (
        SELECT IFNULL(SUM(cd.so_luong * cd.gia_ban), 0) -- Nếu không còn sản phẩm, set tong_tien = 0
        FROM cart_details cd
        WHERE cd.ma_gh = OLD.ma_gh
    )
    WHERE id = OLD.ma_gh;
END$$

DELIMITER ;

DELIMITER $$

CREATE TRIGGER after_invoice_update
AFTER UPDATE ON invoices
FOR EACH ROW
BEGIN
    -- Kiểm tra nếu trạng thái hóa đơn chuyển từ "Chờ thanh toán" sang "Đã thanh toán"
    IF OLD.trang_thai = 'Chờ thanh toán' AND NEW.trang_thai = 'Đã thanh toán' THEN
        -- Cập nhật trạng thái giỏ hàng tương ứng thành "Đã thanh toán"
        UPDATE carts
        SET trang_thai = 'Đã thanh toán'
        WHERE id = NEW.ma_gh AND trang_thai = 'Đang xử lý';
    END IF;
END$$

DELIMITER ;


DELIMITER $$

CREATE TRIGGER after_invoice_insert_cart_details
AFTER INSERT ON invoices
FOR EACH ROW
BEGIN
    INSERT INTO invoice_details (ma_hd, ma_sp, so_luong, gia_ban)
    SELECT NEW.id, cd.ma_sp, cd.so_luong, cd.gia_ban
    FROM cart_details cd
    WHERE cd.ma_gh = NEW.ma_gh;
END$$

DELIMITER $$

CREATE TRIGGER after_cart_details_insert_to_invoice
AFTER INSERT ON cart_details
FOR EACH ROW
BEGIN
    DECLARE invoice_id INT;

    -- Kiểm tra nếu có hóa đơn tương ứng với giỏ hàng
    SELECT id INTO invoice_id
    FROM invoices
    WHERE ma_gh = NEW.ma_gh;

    -- Nếu hóa đơn tồn tại, thêm dòng vào invoice_details
    IF invoice_id IS NOT NULL THEN
        INSERT INTO invoice_details (ma_hd, ma_sp, so_luong, gia_ban)
        VALUES (invoice_id, NEW.ma_sp, NEW.so_luong, NEW.gia_ban);
    END IF;
END$$

DELIMITER ;

DELIMITER $$

CREATE TRIGGER after_cart_details_delete_to_invoice
AFTER DELETE ON cart_details
FOR EACH ROW
BEGIN
    DECLARE invoice_id INT;

    -- Kiểm tra nếu có hóa đơn tương ứng với giỏ hàng
    SELECT id INTO invoice_id
    FROM invoices
    WHERE ma_gh = OLD.ma_gh;

    -- Nếu hóa đơn tồn tại, xóa dòng trong invoice_details
    IF invoice_id IS NOT NULL THEN
        DELETE FROM invoice_details
        WHERE ma_hd = invoice_id AND ma_sp = OLD.ma_sp;
    END IF;
END$$

DELIMITER ;

DELIMITER $$

CREATE TRIGGER after_cart_details_update_to_invoice
AFTER UPDATE ON cart_details
FOR EACH ROW
BEGIN
    DECLARE invoice_id INT;

    -- Kiểm tra nếu có hóa đơn tương ứng với giỏ hàng
    SELECT id INTO invoice_id
    FROM invoices
    WHERE ma_gh = NEW.ma_gh;

    -- Nếu hóa đơn tồn tại, cập nhật invoice_details
    IF invoice_id IS NOT NULL THEN
        UPDATE invoice_details
        SET so_luong = NEW.so_luong, gia_ban = NEW.gia_ban
        WHERE ma_hd = invoice_id AND ma_sp = NEW.ma_sp;
    END IF;
END$$

DELIMITER ;

-- Tạo stored procedure để cập nhật tổng tiền của invoice
DELIMITER $$

CREATE PROCEDURE update_invoice_total(IN invoice_id INT)
BEGIN
    UPDATE invoices
    SET tong_tien = (
        SELECT IFNULL(SUM(so_luong * gia_ban), 0)
        FROM invoice_details
        WHERE ma_hd = invoice_id
    )
    WHERE id = invoice_id;
END$$

DELIMITER ;

-- Trigger giảm số lượng sản phẩm trong products
DELIMITER $$

CREATE TRIGGER after_invoice_update_reduce_product_quantity
AFTER UPDATE ON invoices
FOR EACH ROW
BEGIN
    -- Kiểm tra nếu trạng thái hóa đơn chuyển từ "Chờ thanh toán" sang "Đã thanh toán"
    IF OLD.trang_thai = 'Chờ thanh toán' AND NEW.trang_thai = 'Đã thanh toán' THEN
        -- Giảm số lượng sản phẩm trong bảng products dựa trên invoice_details
        UPDATE products p
        JOIN invoice_details id ON p.id = id.ma_sp
        SET p.so_luong = p.so_luong - id.so_luong
        WHERE id.ma_hd = NEW.id;
    END IF;
END$$

DELIMITER ;

