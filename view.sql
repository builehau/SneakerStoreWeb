CREATE VIEW view_total_revenue AS
SELECT 
    SUM(tong_tien) AS tong_doanh_thu,
    COUNT(*) AS so_don
FROM invoices
WHERE trang_thai = 'Đã thanh toán';

CREATE VIEW view_revenue_by_day AS
SELECT 
    DATE(ngay_lap) AS ngay,
    SUM(tong_tien) AS tong_doanh_thu,
    COUNT(*) AS so_don
FROM invoices
WHERE trang_thai = 'Đã thanh toán'
GROUP BY DATE(ngay_lap);
CREATE VIEW view_revenue_by_month AS
SELECT 
    YEAR(ngay_lap) AS nam,
    MONTH(ngay_lap) AS thang,
    SUM(tong_tien) AS tong_doanh_thu,
    COUNT(*) AS so_don
FROM invoices
WHERE trang_thai = 'Đã thanh toán'
GROUP BY YEAR(ngay_lap), MONTH(ngay_lap);

CREATE VIEW view_revenue_by_year AS
SELECT 
    YEAR(ngay_lap) AS nam,
    SUM(tong_tien) AS tong_doanh_thu,
    COUNT(*) AS so_don
FROM invoices
WHERE trang_thai = 'Đã thanh toán'
GROUP BY YEAR(ngay_lap);
