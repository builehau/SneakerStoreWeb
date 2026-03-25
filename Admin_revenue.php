<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require_once 'connect.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] == "customer"){
    header("Location: Login.php");
    exit();
}

if($_SESSION['role'] != "admin"){
    echo "Bạn không có quyền truy cập trang này";
    exit();
}

/* =========================
   TRA CỨU THEO NGÀY
=========================*/

$where = "WHERE trang_thai='Đã thanh toán'";

/* 1. Tra cứu theo ngày */
if(!empty($_GET['date'])){
    $date = $_GET['date'];
    $where .= " AND DATE(ngay_lap) = '$date'";
}

/* 2. Tra cứu theo tháng + năm */
elseif(!empty($_GET['month']) && !empty($_GET['year'])){
    $month = $_GET['month'];
    $year = $_GET['year'];
    $where .= " AND MONTH(ngay_lap) = '$month' 
                AND YEAR(ngay_lap) = '$year'";
}

/* 3. Tra cứu theo tháng */
elseif(!empty($_GET['month'])){
    $month = $_GET['month'];
    $where .= " AND MONTH(ngay_lap) = '$month'";
}

/* 4. Tra cứu theo năm */
elseif(!empty($_GET['year'])){
    $year = $_GET['year'];
    $where .= " AND YEAR(ngay_lap) = '$year'";
}

/* 4. Tra cứu theo khoảng thời gian */
elseif(!empty($_GET['from_date']) && !empty($_GET['to_date'])){
    $from = $_GET['from_date'];
    $to = $_GET['to_date'];
    $where .= " AND DATE(ngay_lap) BETWEEN '$from' AND '$to'";
}

/* =========================
   BIỂU ĐỒ THEO KHOẢNG NGÀY
=========================*/

$range_days=[];
$range_revenue=[];

if(!empty($_GET['from_date']) && !empty($_GET['to_date'])){

$from = $_GET['from_date'];
$to = $_GET['to_date'];

$sql_range="
SELECT DATE(ngay_lap) as ngay,
SUM(tong_tien) as doanh_thu
FROM invoices
WHERE trang_thai='Đã thanh toán'
AND DATE(ngay_lap) BETWEEN '$from' AND '$to'
GROUP BY DATE(ngay_lap)
ORDER BY ngay_lap
";

$result_range=$conn->query($sql_range);

while($row=$result_range->fetch_assoc()){
$range_days[]=$row['ngay'];
$range_revenue[]=$row['doanh_thu'];
}

}
/* =========================
   DOANH THU THEO NGÀY
=========================*/

$sql_day="
SELECT DATE(ngay_lap) as ngay,
SUM(tong_tien) as doanh_thu
FROM invoices
WHERE trang_thai='Đã thanh toán'
GROUP BY DATE(ngay_lap)
";

$result_day=$conn->query($sql_day);

$days=[];
$revenue_day=[];

while($row=$result_day->fetch_assoc()){
$days[]=$row['ngay'];
$revenue_day[]=$row['doanh_thu'];
}


/* =========================
   DOANH THU THEO THÁNG
=========================*/

$sql_month="
SELECT MONTH(ngay_lap) as thang,
SUM(tong_tien) as doanh_thu
FROM invoices
WHERE trang_thai='Đã thanh toán'
GROUP BY MONTH(ngay_lap)
";

$result_month=$conn->query($sql_month);

$months=[];
$revenue_month=[];

while($row=$result_month->fetch_assoc()){
$months[]="Tháng ".$row['thang'];
$revenue_month[]=$row['doanh_thu'];
}


/* =========================
   DOANH THU THEO NĂM
=========================*/

$sql_year="
SELECT YEAR(ngay_lap) as nam,
SUM(tong_tien) as doanh_thu
FROM invoices
WHERE trang_thai='Đã thanh toán'
GROUP BY YEAR(ngay_lap)
";

$result_year=$conn->query($sql_year);

$years=[];
$revenue_year=[];

while($row=$result_year->fetch_assoc()){
$years[]=$row['nam'];
$revenue_year[]=$row['doanh_thu'];
}


/* =========================
   DOANH THU THEO NHÂN VIÊN
=========================*/

$sql_nv="
SELECT employees.ten_nv,
SUM(invoices.tong_tien) as doanh_thu
FROM invoices
JOIN employees ON invoices.ma_nv=employees.id
WHERE invoices.trang_thai='Đã thanh toán'
GROUP BY employees.ten_nv
";

$result_nv=$conn->query($sql_nv);

$nv=[];
$revenue_nv=[];

while($row=$result_nv->fetch_assoc()){
$nv[]=$row['ten_nv'];
$revenue_nv[]=$row['doanh_thu'];
}


/* =========================
   DANH SÁCH HÓA ĐƠN
=========================*/

$sql_invoice="
SELECT ma_hd,ngay_lap,tong_tien
FROM invoices
$where
ORDER BY ngay_lap DESC
";

$list_invoice=$conn->query($sql_invoice);

?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title>Thống kê doanh thu</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
:root{
--gold:#D4AF37;
--black:#111111;
--white:#FFFFFF;
--smoke:#F4F5F7;
--gray:#666666;
--transition:all 0.5s cubic-bezier(0.2,1,0.3,1);
/* Đồng bộ biến sidebar từ Admin.php */
--sidebar-width: 70px; 
}

body{
font-family:'Plus Jakarta Sans', sans-serif;
background:var(--smoke);
margin:0;
/* Padding mặc định cho sidebar thu nhỏ */
padding-left: var(--sidebar-width);
transition: var(--transition);
}

/* Khi sidebar mở rộng */
body.expanded-padding {
    padding-left: 250px;
}

.container{
width: 95%;
margin: auto;
padding: 30px 0;
}

h1{
color:var(--black);
margin-bottom: 30px;
}

.card{
background:white;
padding:25px;
margin:20px 0;
border-radius:16px;
box-shadow:0 10px 30px rgba(0,0,0,0.08);
transition: var(--transition);
}

.card:hover{
transform:translateY(-4px);
box-shadow:0 14px 35px rgba(0,0,0,0.12);
}

.search{
display:flex;
gap:10px;
margin:20px 0;
flex-wrap: wrap;
}

.search input, .search select {
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 8px;
    outline: none;
}

button{
background:var(--gold);
color:white;
border:none;
padding:10px 20px;
border-radius: 8px;
cursor:pointer;
font-weight: 600;
transition: 0.3s;
}

button:hover {
    background: var(--black);
}

table{
width:100%;
border-collapse:collapse;
margin-top: 15px;
}

table th{
background:var(--black);
color:var(--gold);
padding:15px;
text-align: left;
}

table td{
padding:15px;
border-bottom:1px solid #eee;
}

canvas{ 
    max-height:400px; 
    width: 100% !important;
}

</style>
</head>

<body>
    <?php include 'Aside.php'; ?>

    <main class="container">
        <h1>📊 Thống kê doanh thu</h1>

        <div class="card">
            <h3>Danh sách hóa đơn</h3>
            <form class="search" method="GET">
                <input type="date" name="date" title="Tra theo ngày" value="<?= $_GET['date'] ?? '' ?>">
                <select name="month">
                    <option value="">Tháng</option>
                    <?php for($i=1; $i<=12; $i++): ?>
                        <option value="<?= $i ?>" <?= (isset($_GET['month']) && $_GET['month'] == $i) ? 'selected' : '' ?>>Tháng <?= $i ?></option>
                    <?php endfor; ?>
                </select>
                <input type="number" name="year" placeholder="Năm" value="<?= $_GET['year'] ?? '' ?>" style="width: 100px;">
                <button type="submit">Tra cứu</button>
            </form>

            <form class="search" method="GET">
                <input type="date" name="from_date" title="Từ ngày" value="<?= $_GET['from_date'] ?? '' ?>">
                <input type="date" name="to_date" title="Đến ngày" value="<?= $_GET['to_date'] ?? '' ?>">
                <button type="submit">Lọc theo khoảng</button>
                <a href="Admin_revenue.php" style="text-decoration:none; color:var(--gray); padding-top:10px;">Reset</a>
            </form>
        <?php if(!empty($_GET['from_date']) && !empty($_GET['to_date'])): ?>
        <div class="card">
            <h3>Biểu đồ doanh thu từ <?= $from ?> đến <?= $to ?></h3>
            <canvas id="chart_range"></canvas>
        </div>
        <?php endif; ?>
            <table>
                <tr>
                    <th>Mã hóa đơn</th>
                    <th>Ngày lập</th>
                    <th>Tổng tiền</th>
                </tr>
                <?php if($list_invoice->num_rows > 0): ?>
                    <?php while($row=$list_invoice->fetch_assoc()): ?>
                    <tr>
                        <td><b><?= $row['ma_hd'] ?></b></td>
                        <td><?= date('d/m/Y H:i', strtotime($row['ngay_lap'])) ?></td>
                        <td><?= number_format($row['tong_tien']) ?> VNĐ</td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="3" style="text-align:center;">Không có dữ liệu hóa đơn</td></tr>
                <?php endif; ?>
            </table>
        </div>

        <div class="card">
            <h3>Doanh thu theo ngày</h3>
            <canvas id="chart_day"></canvas>
        </div>

        <div class="card">
            <h3>Doanh thu theo tháng</h3>
            <canvas id="chart_month"></canvas>
        </div>

        <div class="card">
            <h3>Doanh thu theo năm</h3>
            <canvas id="chart_year"></canvas>
        </div>

        <div class="card">
            <h3>Doanh thu theo nhân viên</h3>
            <canvas id="chart_nv"></canvas>
        </div>
    </main>

<script>
// Logic vẽ biểu đồ giữ nguyên dữ liệu gốc của bạn
new Chart(document.getElementById("chart_day"),{
    type:"line",
    data:{
        labels:<?php echo json_encode($days) ?>,
        datasets:[{
            label:"Doanh thu",
            data:<?php echo json_encode($revenue_day) ?>,
            borderColor:"#D4AF37",
            backgroundColor:"rgba(212,175,55,0.2)",
            fill: true,
            tension: 0.4
        }]
    }
});

new Chart(document.getElementById("chart_month"),{
    type:"bar",
    data:{
        labels:<?php echo json_encode($months) ?>,
        datasets:[{
            label:"Doanh thu",
            data:<?php echo json_encode($revenue_month) ?>,
            backgroundColor:"#D4AF37"
        }]
    }
});

new Chart(document.getElementById("chart_year"),{
    type:"bar",
    data:{
        labels:<?php echo json_encode($years) ?>,
        datasets:[{
            label:"Doanh thu",
            data:<?php echo json_encode($revenue_year) ?>,
            backgroundColor:"#111111"
        }]
    }
});

new Chart(document.getElementById("chart_nv"),{
    type:"pie",
    data:{
        labels:<?php echo json_encode($nv) ?>,
        datasets:[{
            data:<?php echo json_encode($revenue_nv) ?>,
            backgroundColor:["#D4AF37","#111111","#3498db","#2ecc71","#e74c3c"]
        }]
    }
});

<?php if(!empty($_GET['from_date']) && !empty($_GET['to_date'])){ ?>
new Chart(document.getElementById("chart_range"),{
    type:"line",
    data:{
        labels:<?php echo json_encode($range_days) ?>,
        datasets:[{
            label:"Doanh thu",
            data:<?php echo json_encode($range_revenue) ?>,
            borderColor:"#D4AF37",
            backgroundColor:"rgba(212,175,55,0.2)",
            fill:true,
            tension:0.4
        }]
    }
});
<?php } ?>
</script>

</body>
</html>