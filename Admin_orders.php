<?php
session_start();
require_once 'connect.php';

/* chưa đăng nhập */
if(!isset($_SESSION['user_id'])){
    header("Location: Login.php");
    exit();
}

/* nhân viên xác nhận đơn KHÔNG được vào */
if($_SESSION['role'] == "warehouse"){
    echo "Bạn không có quyền truy cập trang này";
    exit();
}

/* ======================
   THỐNG KÊ (GIỮ NGUYÊN)
======================*/
$paid_total = $conn->query("SELECT SUM(tong_tien) as total FROM invoices WHERE trang_thai='Đã thanh toán'")->fetch_assoc()['total'];
$unpaid_total = $conn->query("SELECT SUM(tong_tien) as total FROM invoices WHERE trang_thai='Chờ thanh toán'")->fetch_assoc()['total'];
$all_total = $conn->query("SELECT SUM(tong_tien) as total FROM invoices")->fetch_assoc()['total'];
$paid_count = $conn->query("SELECT COUNT(*) as total FROM invoices WHERE trang_thai='Đã thanh toán'")->fetch_assoc()['total'];
$unpaid_count = $conn->query("SELECT COUNT(*) as total FROM invoices WHERE trang_thai='Chờ thanh toán'")->fetch_assoc()['total'];
$all_count = $conn->query("SELECT COUNT(*) as total FROM invoices")->fetch_assoc()['total'];

/* XÁC NHẬN THANH TOÁN (GIỮ NGUYÊN) */
if(isset($_GET['confirm'])){
    $confirm_id = intval($_GET['confirm']);
    $conn->query("UPDATE invoices SET trang_thai='Đã thanh toán' WHERE id=$confirm_id");
    header("Location: admin_orders.php?view=".$confirm_id);
    exit();
}

/* XEM CHI TIẾT (GIỮ NGUYÊN) */
if(isset($_GET['view'])){
    $invoice_id = intval($_GET['view']);
    $sql = "SELECT invoices.*, customers.ten_kh, customers.sdt, customers.dia_chi, employees.ten_nv
            FROM invoices
            JOIN customers ON invoices.ma_kh = customers.id
            JOIN employees ON invoices.ma_nv = employees.id
            WHERE invoices.id = $invoice_id";
    $invoice = $conn->query($sql)->fetch_assoc();
    $details = $conn->query("SELECT invoice_details.*, products.ten_sp FROM invoice_details JOIN products ON invoice_details.ma_sp = products.id WHERE invoice_details.ma_hd = $invoice_id");
}

/* ======================
   LỌC VÀ TÌM KIẾM (ĐÃ SỬA)
======================*/
$where = "WHERE 1=1";

// 1. Tìm kiếm theo mã hoặc tên
if(!empty($_GET['search'])){
    $s = $conn->real_escape_string($_GET['search']);
    $where .= " AND (invoices.ma_hd LIKE '%$s%' OR customers.ten_kh LIKE '%$s%')";
}

// 2. Lọc theo trạng thái
if(!empty($_GET['status'])){
    $st = $conn->real_escape_string($_GET['status']);
    $where .= " AND invoices.trang_thai = '$st'";
}

// 3. Lọc theo thời gian (Sửa logic ưu tiên)
if(!empty($_GET['from_day']) && !empty($_GET['to_day'])){
    $where .= " AND DATE(invoices.ngay_lap) BETWEEN '{$_GET['from_day']}' AND '{$_GET['to_day']}'";
} 
if(!empty($_GET['month'])){
    $where .= " AND MONTH(invoices.ngay_lap) = ".intval($_GET['month']);
}
if(!empty($_GET['year'])){
    $where .= " AND YEAR(invoices.ngay_lap) = ".intval($_GET['year']);
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Quản lý đơn hàng</title>
<style>
/* CSS giữ nguyên như cũ, chỉ thêm một chút cho ô tìm kiếm */
:root { --gold: #D4AF37; --black: #111111; --white: #FFFFFF; --smoke: #F4F5F7; --gray: #666666; --transition: all 0.5s cubic-bezier(0.2, 1, 0.3, 1); --sidebar-width: 70px; }
body{ font-family: 'Plus Jakarta Sans', sans-serif; background: var(--smoke); margin:0; padding-left: var(--sidebar-width); transition: var(--transition); }
body.expanded-padding { padding-left: 250px; }
.stats{ display:grid; grid-template-columns: repeat(3, 1fr); gap:20px; margin:20px 0; }
.stat{ background:white; padding:20px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.08); text-align:center; }
.stat h2{ margin:0; color:var(--gold); font-size:26px; }
.stat p{ margin-top:5px; color:var(--gray); }
.container{ max-width: 1200px; width: 95%; margin:auto; padding: 20px 0; }
h1{ background:var(--black); color:var(--gold); padding:20px; margin-top: 0; }
table{ width:100%; border-collapse:collapse; background:white; }
th{ background:var(--gray); color:var(--gold); padding:12px; }
td{ padding:10px; border-bottom:1px solid #eee; }
tr:hover{ background:#fafafa; }
.btn{ padding:6px 12px; text-decoration:none; background:var(--gold); color:black; border-radius:5px; transition:var(--transition); display: inline-block; cursor:pointer; border:none;}
.btn:hover{ background:black; color:white; }
.invoice-box{ background:white; padding:30px; margin-top:20px; }
.total{ font-size:20px; font-weight:bold; text-align:right; margin-top:20px; }
</style>
</head>
<body>

    <?php include 'Aside.php'; ?>

    <div class="container">
        
        <div class="stats">
            <div class="stat"><h2><?php echo $paid_count; ?></h2><p>Hóa đơn đã thanh toán</p></div>
            <div class="stat"><h2><?php echo $unpaid_count; ?></h2><p>Hóa đơn chưa thanh toán</p></div>
            <div class="stat"><h2><?php echo $all_count; ?></h2><p>Tổng số hóa đơn</p></div>
            <div class="stat"><h2><?php echo number_format($paid_total); ?> VNĐ</h2><p>Tổng đã thanh toán</p></div>
            <div class="stat"><h2><?php echo number_format($unpaid_total); ?> VNĐ</h2><p>Tổng chưa thanh toán</p></div>
            <div class="stat"><h2><?php echo number_format($all_total); ?> VNĐ</h2><p>Tổng tiền tất cả</p></div>
        </div>

<?php if(isset($_GET['view']) && $invoice): ?>
    <div class='back'><a class='btn' href='admin_orders.php'>← Quay lại</a></div>
    <div class='invoice-box'>
        <h2>Hóa đơn: <?php echo $invoice['ma_hd']; ?></h2>
        <div class='invoice-info'>
            Khách hàng: <?php echo $invoice['ten_kh']; ?> <br>
            SĐT: <?php echo $invoice['sdt']; ?> <br>
            Địa chỉ: <?php echo $invoice['dia_chi']; ?> <br>
            Ngày lập: <?php echo $invoice['ngay_lap']; ?> <br>
            Trạng thái: <?php echo $invoice['trang_thai']; ?>
        </div>
        <?php if($invoice['trang_thai'] == 'Chờ thanh toán'): ?>
            <a class='btn' style="background:green; color:white;" href='?confirm=<?php echo $invoice['id']; ?>'>Xác nhận thanh toán</a><br><br>
        <?php endif; ?>
        <table>
            <tr><th>Sản phẩm</th><th>Size</th><th>Số lượng</th><th>Giá</th><th>Thành tiền</th></tr>
            <?php while($row = $details->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['ten_sp']; ?></td>
                    <td><?php echo $row['size']; ?></td>
                    <td><?php echo $row['so_luong']; ?></td>
                    <td><?php echo number_format($row['gia_ban']); ?></td>
                    <td><?php echo number_format($row['so_luong'] * $row['gia_ban']); ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
        <div class='total'>Tổng tiền: <?php echo number_format($invoice['tong_tien']); ?> VNĐ</div>
    </div>

<?php else: ?>
    <form method="GET" style="margin-bottom:20px;display:flex;gap:10px;flex-wrap:wrap; background: white; padding: 20px; border-radius: 10px; align-items: flex-end;">
        
        <div style="display: flex; flex-direction: column;">
            <label style="font-size: 12px; font-weight: bold;">Tìm kiếm</label>
            <input type="text" name="search" placeholder="Mã HĐ hoặc Tên khách..." value="<?php echo $_GET['search'] ?? ''; ?>" style="padding: 5px; width: 200px; border: 1px solid #ddd; border-radius: 4px;">
        </div>

        <div style="display: flex; flex-direction: column;">
            <label style="font-size: 12px; font-weight: bold;">Từ ngày</label>
            <input type="date" name="from_day" value="<?php echo $_GET['from_day'] ?? ''; ?>">
        </div>

        <div style="display: flex; flex-direction: column;">
            <label style="font-size: 12px; font-weight: bold;">Đến ngày</label>
            <input type="date" name="to_day" value="<?php echo $_GET['to_day'] ?? ''; ?>">
        </div>

        <div style="display: flex; flex-direction: column;">
            <label style="font-size: 12px; font-weight: bold;">Tháng</label>
            <select name="month">
                <option value="">--Tháng--</option>
                <?php for($i=1;$i<=12;$i++): ?>
                    <option value="<?php echo $i; ?>" <?php echo (isset($_GET['month']) && $_GET['month'] == $i) ? 'selected' : ''; ?>>Tháng <?php echo $i; ?></option>
                <?php endfor; ?>
            </select>
        </div>

        <div style="display: flex; flex-direction: column;">
            <label style="font-size: 12px; font-weight: bold;">Năm</label>
            <input type="number" name="year" placeholder="2026" value="<?php echo $_GET['year'] ?? ''; ?>" style="width:70px">
        </div>

        <div style="display: flex; flex-direction: column;">
            <label style="font-size: 12px; font-weight: bold;">Trạng thái</label>
            <select name="status">
                <option value="">Tất cả</option>
                <option value="Đã thanh toán" <?php echo (isset($_GET['status']) && $_GET['status'] == 'Đã thanh toán') ? 'selected' : ''; ?>>Đã thanh toán</option>
                <option value="Chờ thanh toán" <?php echo (isset($_GET['status']) && $_GET['status'] == 'Chờ thanh toán') ? 'selected' : ''; ?>>Chờ thanh toán</option>
            </select>
        </div>

        <button type="submit" class="btn">Tìm & Lọc</button>
        <a class="btn" href="admin_orders.php" style="background: #666; color: white;">Reset</a>
    </form>

    <table>
        <tr>
            <th>Mã hóa đơn</th>
            <th>Khách hàng</th>
            <th>Ngày</th>
            <th>Tổng tiền</th>
            <th>Trạng thái</th>
            <th>Chi tiết</th>
        </tr>
        <?php
        $result = $conn->query("SELECT invoices.*, customers.ten_kh 
                                FROM invoices 
                                JOIN customers ON invoices.ma_kh = customers.id 
                                $where 
                                ORDER BY invoices.ngay_lap DESC");
        if($result && $result->num_rows > 0):
            while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['ma_hd']; ?></td>
                <td><?php echo $row['ten_kh']; ?></td>
                <td><?php echo date('d/m/Y H:i', strtotime($row['ngay_lap'])); ?></td>
                <td><?php echo number_format($row['tong_tien']); ?> VNĐ</td>
                <td>
                    <span style="color: <?php echo ($row['trang_thai'] == 'Đã thanh toán' ? 'green' : 'red'); ?>; font-weight: bold;">
                        <?php echo $row['trang_thai']; ?>
                    </span>
                </td>
                <td><a class="btn" href="?view=<?php echo $row['id']; ?>">Xem</a></td>
            </tr>
        <?php endwhile; 
        else: echo "<tr><td colspan='6' style='text-align:center;'>Không có dữ liệu phù hợp.</td></tr>";
        endif; ?>
    </table>
<?php endif; ?>
    </div>
</body>
</html>