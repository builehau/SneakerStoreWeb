<?php
session_start();
require_once 'connect.php';


/* kiểm tra đăng nhập */
if(!isset($_SESSION['user_id'])){
    session_destroy();

    echo "<script>
            alert('Bạn chưa đăng nhập!');
            window.location.href='Login.php';
          </script>";
    exit();

}

$ma_kh = intval($_SESSION['user_id']);
/* =============================
   THÊM VÀO GIỎ HÀNG
============================= */
if(isset($_GET['addcart'])){

    $ma_sp = intval($_GET['addcart']);

    /* tìm cart đang xử lý */
    $cart = $conn->query("SELECT * FROM carts 
                          WHERE ma_kh=$ma_kh 
                          AND trang_thai='Đang xử lý'");

    if($cart->num_rows == 0){

        /* tạo cart mới */
        $conn->query("INSERT INTO carts(ma_kh,tong_tien,trang_thai)
                      VALUES($ma_kh,0,'Đang xử lý')");

        $cart_id = $conn->insert_id;

    } else {
        $cartData = $cart->fetch_assoc();
        $cart_id = $cartData['id'];
    }

    /* kiểm tra sản phẩm đã có trong giỏ chưa */
    $check = $conn->query("SELECT * FROM cart_details 
                           WHERE ma_gh=$cart_id 
                           AND ma_sp=$ma_sp");

    if($check->num_rows > 0){

        $conn->query("UPDATE cart_details 
                      SET so_luong = so_luong + 1
                      WHERE ma_gh=$cart_id 
                      AND ma_sp=$ma_sp");

    } else {

        /* lấy giá */
        $p = $conn->query("SELECT gia_ban FROM products WHERE id=$ma_sp")->fetch_assoc();
        $gia = $p['gia_ban'];

        $conn->query("INSERT INTO cart_details(ma_gh,ma_sp,so_luong,gia_ban,size)
                      VALUES($cart_id,$ma_sp,1,$gia,40)");
    }

    header("Location: Cart.php");
    exit();
}

/* =============================
   XÓA SẢN PHẨM KHỎI YÊU THÍCH
============================= */
if(isset($_GET['remove'])){

    $ma_sp = intval($_GET['remove']);

    $sql_delete = "DELETE FROM favorites 
                   WHERE ma_kh = $ma_kh 
                   AND ma_sp = $ma_sp";

    mysqli_query($conn, $sql_delete);

    header("Location: Favo.php");
    exit();
}

/* =============================
   LẤY DANH SÁCH YÊU THÍCH
============================= */

$sql = "SELECT p.*
        FROM favorites f
        JOIN products p ON f.ma_sp = p.id
        WHERE f.ma_kh = $ma_kh
        ORDER BY p.id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Danh sách yêu thích</title>
<link rel="stylesheet" href="style.css">

<style>
    :root {
    --gold: #D4AF37;
    --black: #111111;
    --white: #FFFFFF;
    --smoke: #F4F5F7;
    --gray: #666666;
    --transition: all 0.5s cubic-bezier(0.2, 1, 0.3, 1);
}
body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    background-color: var(--smoke);
    color: var(--black);
    overflow-x: hidden;
}


.favo-wrapper{
max-width:1200px;
margin:auto;
padding:40px 20px;
}

.favo-wrapper h1{
font-size:32px;
margin-bottom:30px;
text-align:center;
}

.favo-container{
display:grid;
grid-template-columns:repeat(auto-fill,minmax(250px,1fr));
gap:25px;
}

.favo-item{
background:#fff;
border-radius:12px;
padding:20px;
text-align:center;
box-shadow:0 4px 12px rgba(0,0,0,0.08);
transition:0.3s;
}

.favo-item:hover{
transform:translateY(-5px);
box-shadow:0 8px 20px rgba(0,0,0,0.15);
}

.favo-item img{
width:100%;
height:200px;
object-fit:cover;
margin-bottom:15px;
}

.favo-item h3{
font-size:18px;
margin-bottom:10px;
}

.favo-item p{
font-size:16px;
font-weight:bold;
color:#d4af37;
margin-bottom:15px;
}

.btn-add{
display:inline-block;
padding:12px 18px;
background:#D4AF37;
color:#111;
border-radius:8px;
text-decoration:none;
font-weight:600;
margin-right:6px;
transition:0.3s;
}

.btn-add:hover{
background:#111;
color:#D4AF37;
transform:translateY(-2px);
}

.btn-remove{
display:inline-block;
padding:12px 18px;
background:#ff4d4d;
color:#fff;
border-radius:8px;
text-decoration:none;
font-weight:600;
transition:0.3s;
}

.btn-remove:hover{
background:#c0392b;
transform:translateY(-2px);
}

.empty-box{
text-align:center;
padding:80px 20px;
}

.empty-box h2{
margin-bottom:20px;
}

.btn-shop{
display:inline-block;
padding:14px 25px;
background:#111;
color:#fff;
border-radius:8px;
text-decoration:none;
font-size:16px;
transition:0.3s;
}

.btn-shop:hover{
background:#d4af37;
}

</style>
</head>

<body>

<?php include "Header.php"; ?>

<main class="favo-wrapper">

<?php if(mysqli_num_rows($result) > 0){ ?>

<div class="favo-container">

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<div class="favo-item">
  <img src="<?php echo $row['hinh_anh']; ?>" 
     alt="<?php echo $row['ten_sp']; ?>">

<h3><?php echo $row['ten_sp']; ?></h3>

<p><?php echo number_format($row['gia_ban']); ?> VNĐ</p>

<a href="?addcart=<?php echo $row['id']; ?>" class="btn-add">
🛒 Thêm vào giỏ
</a>

<a href="?remove=<?php echo $row['id']; ?>" class="btn-remove">
Bỏ yêu thích
</a>

</div>

<?php } ?>

</div>

<?php } else { ?>

<div class="empty-box">

<h2>Bạn chưa có sản phẩm yêu thích nào 💔</h2>

<p>Hãy khám phá và thêm những đôi sneaker bạn thích.</p>

<br>

<a href="Products.php" class="btn-shop">
Xem sản phẩm
</a>

</div>

<?php } ?>

</main>

<?php include "Footer.php"; ?>

</body>
</html>