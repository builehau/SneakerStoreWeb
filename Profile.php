<?php
session_start();
require_once "connect.php";

// CHỈNH SỬA: Kiểm tra đăng nhập và hiển thị thông báo
if(!isset($_SESSION['user_id'])){
    echo "<script>
        var result = confirm('Bạn chưa đăng nhập tài khoản! Vui lòng đăng nhập để vào trang hồ sơ.');
        if (result) {
            window.location.href = 'Login.php';
        } else {
            window.location.href = 'Home.php';
        }
    </script>";
    exit(); // Dừng thực thi code phía dưới để bảo mật dữ liệu
}

/* nếu bấm đăng xuất */
if(isset($_GET['logout'])){
    session_unset();   // xoá dữ liệu session
    session_destroy(); // huỷ session

    header("Location: Login.php");
    exit();
}
$user_id = $_SESSION['user_id'];

/* =========================
   LẤY THÔNG TIN KHÁCH HÀNG
=========================*/
$customer_query = $conn->query("SELECT * FROM customers WHERE id = $user_id");
$customer = $customer_query->fetch_assoc();

/* =========================
   LẤY DANH SÁCH HÓA ĐƠN
=========================*/
$invoices = $conn->query("SELECT * FROM invoices WHERE ma_kh = $user_id ORDER BY id DESC");

/* =========================
   LẤY SẢN PHẨM YÊU THÍCH
=========================*/
$favorites = $conn->query("
    SELECT products.*
    FROM favorites
    JOIN products ON favorites.ma_sp = products.id
    WHERE favorites.ma_kh = $user_id
    ORDER BY favorites.ngay_them DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Hồ sơ khách hàng</title>
<style>
   /* CSS GIỮ NGUYÊN NHƯ CŨ CỦA BẠN */
   body{ padding-top:70px !important; }
   :root{ --gold:#D4AF37; --black:#111111; --white:#FFFFFF; --smoke:#F4F5F7; --gray:#666666; --transition:all 0.35s ease; }
   *{ margin:0; padding:0; box-sizing:border-box; }
   body{ font-family:'Plus Jakarta Sans',sans-serif; background:var(--smoke); color:var(--black); }
   .container{ width:1300px; margin:auto; display:flex; gap:40px; padding:40px 0; }
   .sidebar{ position:fixed; bottom:40px; left:calc((100% - 1300px)/2); width:260px; height:calc(100vh - 70px); background:linear-gradient(180deg,#000,#1b1b1b); display:flex; flex-direction:column; align-items:center; color:white; border-radius:0 20px 20px 0; box-shadow:0 15px 40px rgba(0,0,0,0.35); }
   .avatar{ width:80px; height:80px; border-radius:50%; background:linear-gradient(135deg,#444,#111); margin-bottom:15px; border:3px solid var(--gold); }
   .sidebar h3{ font-size:18px; margin-bottom:30px; font-weight:600; }
   .sidebar a{ width:100%; display:flex; align-items:center; gap:10px; padding:12px 15px; margin-bottom:12px; text-decoration:none; color:#ddd; border-radius:10px; font-size:15px; transition:var(--transition); }
   .sidebar a:hover{ background:rgba(212,175,55,0.15); color:var(--gold); transform:translateX(5px); }
   .sidebar .logout{ margin-top:auto; background:rgba(255,255,255,0.05); }
   .sidebar .logout:hover{ background:#ff4d4d; color:white; }
   .content{ flex:1; margin-left:300px; }
   .card{ background:white; padding:30px; border-radius:18px; box-shadow:0 12px 35px rgba(0,0,0,0.08); margin-bottom:30px; transition:var(--transition); }
   .card:hover{ transform:translateY(-4px); box-shadow:0 18px 50px rgba(0,0,0,0.12); }
   .card h2{ margin-bottom:20px; font-size:22px; font-weight:700; }
   .info-grid{ display:grid; grid-template-columns:repeat(2,1fr); gap:15px; }
   .info-box{ background:var(--smoke); padding:15px; border-radius:10px; }
   .info-box b{ display:block; font-size:13px; color:var(--gray); margin-bottom:4px; }
   table{ width:100%; border-collapse:collapse; }
   th{ background:var(--black); color:white; padding:14px; font-weight:500; }
   td{ padding:14px; border-bottom:1px solid #eee; }
   tr:hover{ background:#fafafa; }
   .badge{ padding:5px 10px; border-radius:6px; font-size:12px; font-weight:600; }
   .paid{ background:#e8f8ef; color:#1c9c5f; }
   .unpaid{ background:#fff1f1; color:#e53935; }
   .favorites-grid{ display:grid; grid-template-columns:repeat(3,1fr); gap:20px; }
   .product{ background:white; border-radius:14px; overflow:hidden; box-shadow:0 10px 25px rgba(0,0,0,0.08); transition:var(--transition); }
   .product:hover{ transform:translateY(-8px); box-shadow:0 20px 40px rgba(0,0,0,0.15); }
   .product img{ width:100%; height:160px; object-fit:cover; }
   .product-info{ padding:15px; }
   .product-info b{ display:block; margin-bottom:6px; }
   .price{ color:var(--gold); font-weight:700; }
</style>
</head>

<body>
<?php include'Header.php'?>
<div class="container">

<div class="sidebar">
    <div class="avatar"></div>
    <h3><?php echo htmlspecialchars($customer['ten_kh']); ?></h3>
    <a href="#info">Thông tin cá nhân</a>
    <a href="#orders">Đơn hàng của tôi</a>
    <a href="#favorites">Sản phẩm yêu thích</a>
    <a href="?logout=1" class="logout" onclick="return confirm('Bạn có chắc chắn muốn đăng xuất?')">Đăng xuất</a>
</div>

<div class="content">
    <div class="card" id="info">
        <h2>Thông tin cá nhân</h2>
        <div class="info-grid">
            <div class="info-box"><b>Mã khách</b> <?php echo $customer['ma_kh']; ?></div>
            <div class="info-box"><b>Tên</b> <?php echo $customer['ten_kh']; ?></div>
            <div class="info-box"><b>Email</b> <?php echo $customer['email']; ?></div>
            <div class="info-box"><b>SĐT</b> <?php echo $customer['sdt']; ?></div>
            <div class="info-box"><b>Địa chỉ</b> <?php echo $customer['dia_chi']; ?></div>
            <div class="info-box"><b>Điểm tích lũy</b> <?php echo $customer['diem_tich_luy']; ?></div>
        </div>
    </div>

    <div class="card" id="orders">
        <h2>Đơn hàng của tôi</h2>
        <table>
            <tr>
                <th>Mã hóa đơn</th>
                <th>Ngày</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
            </tr>
            <?php while($row = $invoices->fetch_assoc()){ ?>
            <tr>
                <td><?php echo $row['ma_hd']; ?></td>
                <td><?php echo date('d/m/Y', strtotime($row['ngay_lap'])); ?></td>
                <td><?php echo number_format($row['tong_tien']); ?> VNĐ</td>
                <td>
                    <?php
                    if($row['trang_thai']=="Đã thanh toán"){
                        echo "<span class='badge paid'>Đã thanh toán</span>";
                    }else{
                        echo "<span class='badge unpaid'>Chờ thanh toán</span>";
                    }
                    ?>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>

    <div class="card" id="favorites">
        <h2>Sản phẩm yêu thích</h2>
        <div class="favorites-grid">
            <?php if($favorites->num_rows > 0): ?>
                <?php while($p = $favorites->fetch_assoc()){ ?>
                <div class="product">
                    <img src="<?php echo $p['hinh_anh']; ?>" alt="<?php echo $p['ten_sp']; ?>">
                    <div class="product-info">
                        <b><?php echo $p['ten_sp']; ?></b>
                        <div class="price"><?php echo number_format($p['gia_ban']); ?> VNĐ</div>
                    </div>
                </div>
                <?php } ?>
            <?php else: ?>
                <p style="color:var(--gray); grid-column: span 3; text-align: center; padding: 20px;">Bạn chưa có sản phẩm yêu thích nào.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

</div>
</body>
</html>