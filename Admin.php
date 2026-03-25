<?php
session_start();
require_once 'connect.php'; // Đảm bảo file này tồn tại để kết nối database

if(!isset($_SESSION['user_id']) || $_SESSION['role'] == "customer"){
    header("Location: Login.php");
    exit();
}

if($_SESSION['role'] == "customer"){
    echo "Bạn không có quyền truy cập trang này";
    exit();
}

/* Giữ nguyên toàn bộ logic truy vấn dữ liệu bên dưới */
$status = [];
$q1 = $conn->query("SELECT trang_thai, COUNT(*) as total FROM invoices GROUP BY trang_thai");
while($row = $q1->fetch_assoc()){
    $status[] = $row;
}

$payment = [];
$q2 = $conn->query("SELECT phuong_thuc_tt, COUNT(*) as total FROM invoices GROUP BY phuong_thuc_tt");
while($row = $q2->fetch_assoc()){
    $payment[] = $row;
}

$products = [];
$q3 = $conn->query("
SELECT p.ten_sp, SUM(idt.so_luong) as total
FROM invoice_details idt
JOIN products p ON idt.ma_sp = p.id
GROUP BY p.ten_sp
ORDER BY total DESC
LIMIT 5
");

while($row = $q3->fetch_assoc()){
    $products[] = $row;
}

$employees = [];
$q4 = $conn->query("
SELECT e.ten_nv, COUNT(i.id) as total
FROM invoices i
JOIN employees e ON i.ma_nv = e.id
GROUP BY e.ten_nv
ORDER BY total DESC
LIMIT 5
");

while($row = $q4->fetch_assoc()){
    $employees[] = $row;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
:root{
--gold:#D4AF37;
--black:#111111;
--white:#FFFFFF;
--smoke:#F4F5F7;
--gray:#666666;
--transition:all .4s ease;
/* Biến để quản lý độ rộng menu */
--sidebar-width: 70px; 
}

body{
margin:0;
font-family:'Plus Jakarta Sans', sans-serif;
background:var(--smoke);
/* Quan trọng: Padding để nội dung không bị Menu che mất */
padding-left: var(--sidebar-width);
transition: var(--transition);
}

/* Class này sẽ được kích hoạt khi menu mở rộng thông qua JavaScript trong Aside.php */
body.expanded-padding {
    padding-left: 250px;
}

.dashboard{
padding:30px;
display:grid;
grid-template-columns:repeat(12,1fr);
gap:25px;
}

.card{
background:white;
border-radius:16px;
padding:25px;
box-shadow:0 10px 30px rgba(0,0,0,.08);
transition:var(--transition);
}

.card:hover{
transform:translateY(-4px);
box-shadow:0 14px 35px rgba(0,0,0,.12);
}

.card h3{
margin:0 0 20px 0;
font-size:18px;
border-left:5px solid var(--gold);
padding-left:10px;
}

.big{ grid-column:span 8; }
.small{ grid-column:span 4; }
.full{ grid-column:span 12; }

canvas{ max-height:350px; }

.stats{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
gap:20px;
}

.stat{
background:linear-gradient(135deg,#fff,#f9f9f9);
padding:20px;
border-radius:12px;
border:1px solid #eee;
text-align:center;
}

.stat h2{ margin:0; color:var(--gold); }
.stat p{ margin:5px 0 0; color:var(--gray); }
</style>
</head>

<body>
    
    <?php include 'Aside.php'?>

    <main>
        <div class="dashboard">

        <div class="card full">
        <div class="stats">
        <?php
        $totalOrders = $conn->query("SELECT COUNT(*) as t FROM invoices")->fetch_assoc()['t'];
        $totalRevenue = $conn->query("SELECT SUM(tong_tien) as t FROM invoices")->fetch_assoc()['t'];
        $totalProducts = $conn->query("SELECT COUNT(*) as t FROM products")->fetch_assoc()['t'];
        $totalCustomers = $conn->query("SELECT COUNT(*) as t FROM customers")->fetch_assoc()['t'];
        $lowStock = $conn->query("SELECT COUNT(*) as t FROM products WHERE so_luong < 10")->fetch_assoc()['t'];
        $highStock = $conn->query("SELECT COUNT(*) as t FROM products WHERE so_luong > 100")->fetch_assoc()['t'];
        ?>
        <div class="stat"><h2><?=number_format($totalOrders)?></h2><p>Tổng đơn hàng</p></div>
        <div class="stat"><h2><?=number_format($totalRevenue)?>₫</h2><p>Doanh thu</p></div>
        <div class="stat"><h2><?=$totalProducts?></h2><p>Sản phẩm</p></div>
        <div class="stat"><h2><?=$totalCustomers?></h2><p>Khách hàng</p></div>
        <div class="stat"><h2 style="color:#e74c3c"><?=$lowStock?></h2><p>Tồn kho dưới 10</p></div>
        <div class="stat"><h2 style="color:#3498db"><?=$highStock?></h2><p>Tồn kho trên 100</p></div>
        </div>
        </div>

        <div class="card small"><h3>Trạng thái đơn hàng</h3><canvas id="statusChart"></canvas></div>
        <div class="card small"><h3>Phương thức thanh toán</h3><canvas id="paymentChart"></canvas></div>
        <div class="card big"><h3>Top sản phẩm bán chạy</h3><canvas id="productChart"></canvas></div>
        <div class="card full"><h3>Nhân viên bán chạy</h3><canvas id="employeeChart"></canvas></div>

        </div>
    </main>

<script>
/* Toàn bộ phần Script xử lý Chart giữ nguyên hoàn toàn */
new Chart(document.getElementById('statusChart'),{
type:'doughnut',
data:{
labels:[<?php foreach($status as $s) echo "'".$s['trang_thai']."',"; ?>],
datasets:[{
data:[<?php foreach($status as $s) echo $s['total'].","; ?>],
backgroundColor:["#D4AF37","#2ecc71","#e74c3c"]
}]
},
options:{ plugins:{legend:{position:'bottom'}} }
});

new Chart(document.getElementById('paymentChart'),{
type:'pie',
data:{
labels:[<?php foreach($payment as $p) echo "'".$p['phuong_thuc_tt']."',"; ?>],
datasets:[{
data:[<?php foreach($payment as $p) echo $p['total'].","; ?>],
backgroundColor:["#D4AF37","#3498db"]
}]
}
});

new Chart(document.getElementById('productChart'),{
type:'bar',
data:{
labels:[<?php foreach($products as $p) echo "'".$p['ten_sp']."',"; ?>],
datasets:[{
label:'Số lượng bán',
data:[<?php foreach($products as $p) echo $p['total'].","; ?>],
backgroundColor:"#D4AF37"
}]
},
options:{ plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true}} }
});

new Chart(document.getElementById('employeeChart'),{
type:'line',
data:{
labels:[<?php foreach($employees as $e) echo "'".$e['ten_nv']."',"; ?>],
datasets:[{
label:'Số hóa đơn',
data:[<?php foreach($employees as $e) echo $e['total'].","; ?>],
borderColor:"#D4AF37",
backgroundColor:"rgba(212,175,55,.2)",
tension:.4,
fill:true
}]
}
});
</script>

</body>
</html>