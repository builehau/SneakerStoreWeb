<?php
session_start();
require_once 'connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: Login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* =============================
   LẤY GIỎ HÀNG
============================= */

$cart = $conn->query("SELECT * FROM carts 
                      WHERE ma_kh=$user_id 
                      AND trang_thai='Đang xử lý'");

if ($cart->num_rows == 0) {
    die("Không có sản phẩm");
}

$cartData = $cart->fetch_assoc();
$cart_id = $cartData['id'];
$total_price = $cartData['tong_tien'];

/* =============================
   THÔNG TIN KHÁCH HÀNG
============================= */

$customer = $conn->query("SELECT * FROM customers 
                          WHERE id=$user_id")->fetch_assoc();

/* =============================
   CHI TIẾT GIỎ HÀNG
============================= */

$details = $conn->query("SELECT cd.*, p.ten_sp, p.hinh_anh
                         FROM cart_details cd
                         JOIN products p ON cd.ma_sp=p.id
                         WHERE cd.ma_gh=$cart_id");


/* =============================
   TẠO HÓA ĐƠN
============================= */

if(isset($_POST['pay'])){

    $method = $_POST['method'];

    /* tạo mã hóa đơn */
    $seq = $conn->query("SELECT current_number FROM invoice_sequence")->fetch_assoc();
    $new = $seq['current_number'] + 1;

    $conn->query("UPDATE invoice_sequence SET current_number=$new");

    $ma_hd = "HD".str_pad($new,4,"0",STR_PAD_LEFT);


    /* =============================
       THANH TOÁN COD
    ============================= */

    if($method == "Tiền mặt"){

        $conn->query("INSERT INTO invoices
        (ma_hd,ma_kh,ma_gh,tong_tien,trang_thai,phuong_thuc_tt,loai_hoa_don,ma_nv)
        VALUES
        ('$ma_hd',$user_id,$cart_id,$total_price,'Chờ thanh toán','COD','Ship COD',1)");

        $invoice_id = $conn->insert_id;

        $items = $conn->query("SELECT * FROM cart_details WHERE ma_gh=$cart_id");

        while($i = $items->fetch_assoc()){

            /* kiểm tra tồn kho */
            $check = $conn->query("SELECT so_luong FROM products WHERE id={$i['ma_sp']}")->fetch_assoc();

            if($check['so_luong'] < $i['so_luong']){
                die("Sản phẩm không đủ hàng");
            }

            /* lưu chi tiết hóa đơn */
            $conn->query("INSERT INTO invoice_details(ma_hd,ma_sp,so_luong,gia_ban,size)
            VALUES($invoice_id,{$i['ma_sp']},{$i['so_luong']},{$i['gia_ban']},{$i['size']})");

            /* trừ kho */
            $conn->query("UPDATE products 
                          SET so_luong = so_luong - {$i['so_luong']} 
                          WHERE id = {$i['ma_sp']}");
        }

        /* cập nhật giỏ hàng */
        $conn->query("UPDATE carts SET trang_thai='Đã thanh toán' WHERE id=$cart_id");

        echo "<script>
        alert('Đặt hàng thành công! Hãy thanh toán khi nhận hàng.');
        window.location='Products.php';
        </script>";
        exit();
    }


    /* =============================
       CHUYỂN KHOẢN
    ============================= */

    if($method == "Chuyển khoản"){

        $_SESSION['bank_cart'] = $cart_id;
        $_SESSION['bank_address'] = $_POST['address'];

        header("Location: Checkout.php?bank=1");
        exit();
    }

}


/* =============================
   KHÁCH XÁC NHẬN ĐÃ CHUYỂN
============================= */

if(isset($_POST['confirm_bank'])){

    /* tạo mã hóa đơn */

    $seq = $conn->query("SELECT current_number FROM invoice_sequence")->fetch_assoc();
    $new = $seq['current_number'] + 1;

    $conn->query("UPDATE invoice_sequence SET current_number=$new");

    $ma_hd = "HD".str_pad($new,4,"0",STR_PAD_LEFT);

    $conn->query("INSERT INTO invoices
    (ma_hd,ma_kh,ma_gh,tong_tien,trang_thai,phuong_thuc_tt,loai_hoa_don,ma_nv)
    VALUES
    ('$ma_hd',$user_id,$cart_id,$total_price,'Đã thanh toán','Chuyển khoản','Bank',1)");

    $invoice_id = $conn->insert_id;

    $items = $conn->query("SELECT * FROM cart_details WHERE ma_gh=$cart_id");

    while($i = $items->fetch_assoc()){

        /* kiểm tra tồn kho */
        $check = $conn->query("SELECT so_luong FROM products WHERE id={$i['ma_sp']}")->fetch_assoc();

        if($check['so_luong'] < $i['so_luong']){
            die("Sản phẩm không đủ hàng");
        }

        /* lưu chi tiết hóa đơn */
        $conn->query("INSERT INTO invoice_details(ma_hd,ma_sp,so_luong,gia_ban,size)
        VALUES($invoice_id,{$i['ma_sp']},{$i['so_luong']},{$i['gia_ban']},{$i['size']})");

        /* trừ kho */
        $conn->query("UPDATE products
        SET so_luong = so_luong - {$i['so_luong']}
        WHERE id = {$i['ma_sp']}");
    }

    /* cập nhật giỏ hàng */
    $conn->query("UPDATE carts SET trang_thai='Đã thanh toán' WHERE id=$cart_id");

    echo "<script>
    alert('Thanh toán thành công! Cảm ơn quý khách');
    window.location='Products.php';
    </script>";
    exit();
}
?>
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Thanh toán</title>

<style>
:root{
    --gold:#D4AF37;
    --dark:#111;
    --white:#fff;
    --smoke:#F7F8FA;
    --border:#EAEAEA;
    --radius:16px;
}
body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    color: var(--black);
    overflow-x: hidden;
}
/* PAGE */
.checkout-page{
    padding:90px 0;
    background:var(--smoke);
}

.checkout-layout{
    display:grid;
    grid-template-columns:1.6fr 1fr;
    gap:60px;
    max-width:1100px;
    margin:0 auto;
}

/* LEFT FORM */
.checkout-form{
    background:var(--white);
    padding:50px;
    border-radius:var(--radius);
    box-shadow:0 20px 50px rgba(0,0,0,.06);
}

.page-title{
    font-size:28px;
    font-weight:700;
    margin-bottom:35px;
}

.customer-box{
    background:#fafafa;
    padding:25px;
    border-radius:12px;
    margin-bottom:40px;
    border:1px solid var(--border);
}

.customer-box h3{
    color:#D4AF37;
    font-size:14px;
    text-transform:uppercase;
    letter-spacing:1px;
    margin-bottom:10px;
    color:#777;
}

.checkout-input{
    width:100%;
    padding:14px 16px;
    border-radius:10px;
    border:1px solid var(--border);
    margin-bottom:25px;
    font-size:15px;
    transition:.2s;
}

.checkout-input:focus{
    border-color:var(--gold);
    box-shadow:0 0 0 3px rgba(212,175,55,.15);
    outline:none;
}

/* PAYMENT */
.payment-options{
    margin-top:10px;
}

.radio-option{
    display:flex;
    align-items:center;
    gap:12px;
    padding:16px 18px;
    border:1px solid var(--border);
    border-radius:12px;
    margin-bottom:15px;
    cursor:pointer;
    transition:.2s;
    font-size:15px;
}

.radio-option:hover{
    border-color:var(--gold);
    background:#fffdf7;
}

.radio-option input{
    accent-color:var(--gold);
}

/* RIGHT SUMMARY */
.checkout-summary{
    background:var(--white);
    padding:40px;
    border-radius:var(--radius);
    box-shadow:0 20px 50px rgba(0,0,0,.06);
    position:sticky;
    top:120px;
}

.checkout-summary h3{
    font-size:18px;
    margin-bottom:25px;
    text-transform:uppercase;
    letter-spacing:1px;
}

.checkout-item{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:18px 0;
    border-bottom:1px solid var(--border);
    font-size:14px;
}

.checkout-item img{
    width:55px;
    border-radius:8px;
}

.checkout-item .left{
    display:flex;
    align-items:center;
    gap:10px;
}

.checkout-total{
    font-size:20px;
    font-weight:700;
    margin-top:25px;
    text-align:right;
}

.checkout-total span{
    color:var(--gold);
}

/* BUTTON */
.btn-gold{
    display:flex;
    justify-content:center;
    align-items:center;
    width:100%;
    padding:16px;
    margin-top:25px;
    background:var(--gold);
    color:#000;
    border:none;
    border-radius:12px;
    font-weight:700;
    letter-spacing:1px;
    cursor:pointer;
    transition:.3s;
}

.btn-gold:hover{
    background:#000;
    color:var(--gold);
}

@media(max-width:992px){
    .checkout-layout{
        grid-template-columns:1fr;
    }
    .checkout-summary{
        position:relative;
        top:0;
    }
}

/* =========================
CUSTOMER GRID
========================= */

.customer-grid{
display:grid;
grid-template-columns:repeat(3,1fr);
gap:20px;
margin-top:10px;
}

.customer-item{
text-align: center;
background:white;
border:1px solid var(--border);
padding:16px;
border-radius:10px;
}
.customer-item span{
display:block;
font-size:12px;
color:#777;
margin-bottom:4px;
}
/* =========================
BANK PAYMENT
========================= */

.bank-wrapper{
max-width:700px;
margin:auto;
background:white;
padding:40px;
border-radius:16px;
box-shadow:0 20px 50px rgba(0,0,0,0.08);
}
/* =========================
BANK PAYMENT PAGE MODERN
========================= */


/* QR section */

.bank-qr{
text-align:center;
}

.bank-qr img{
width:240px;
margin:15px auto;
display:block;
}

.bank-money{
font-size:20px;
font-weight:700;
color:var(--gold);
margin-top:10px;
}

.bank-note{
font-size:14px;
color:var(--dark);
margin-top:6px;
}

.bank-note b{
    color: green;
}

/* product list */

.bank-product{
display:flex;
justify-content:space-between;
padding:10px 0;
font-size:14px;
border-bottom:1px dashed #eee;
}

.bank-product:last-child{
border-bottom:none;
}

/* customer info */

.bank-user{
display:grid;
grid-template-columns:1fr 1fr;
gap:14px 30px;
font-size:14px;
}

.bank-user div{
display:flex;
flex-direction:column;
}

.bank-user span{
color:#777;
font-size:12px;
margin-bottom:3px;
}
.bank-user p{
    color:#777;
}

/* button */

.btn-confirm{
width:100%;
padding:18px;
border:none;
border-radius:12px;
font-size:16px;
font-weight:700;
background:linear-gradient(135deg,#D4AF37,#f1d26b);
cursor:pointer;
transition:all .3s;
}

.btn-confirm:hover{
transform:translateY(-2px);
box-shadow:0 10px 25px rgba(0,0,0,0.15);
}

.btn-confirm:active{
transform:scale(.97);
}

.bank-product-item span{
    color:#777;
}
</style>
</head>
<body>

<?php include 'Header.php'; ?>

<div class="container checkout-page">

<?php if(!isset($_GET['bank'])){ ?>

<!-- ============================= -->
<!-- TRANG CHỌN PHƯƠNG THỨC THANH TOÁN -->
<!-- ============================= -->

<div class="checkout-layout">

<div class="checkout-form">

<h1 class="page-title">Thanh toán đơn hàng</h1>

<div class="customer-box">

<h3>Thông tin khách hàng</h3>

<div class="customer-grid">

<div class="customer-item">
<span>Họ tên</span>
<strong><?= $customer['ten_kh'] ?></strong>
</div>

<div class="customer-item">
<span>Email</span>
<strong><?= $customer['email'] ?></strong>
</div>

<div class="customer-item">
<span>Số điện thoại</span>
<strong><?= $customer['sdt'] ?></strong>
</div>

</div>

</div>
<form method="POST">

<h3>Địa chỉ giao hàng</h3>
<input type="text" name="address" required class="checkout-input">

<h3>Phương thức thanh toán</h3>

<div class="payment-options">

<label class="radio-option">
<input type="radio" name="method" value="Tiền mặt" checked>
Thanh toán khi nhận hàng (COD)
</label>

<label class="radio-option">
<input type="radio" name="method" value="Chuyển khoản">
Chuyển khoản ngân hàng
</label>

</div>

<button name="pay" class="btn-gold">
Xác nhận thanh toán
</button>

</form>

</div>


<div class="checkout-summary">

<h3>Đơn hàng</h3>

<?php while($row = $details->fetch_assoc()): ?>

<div class="checkout-item">

<div class="left">
<img src="<?= $row['hinh_anh'] ?>">
<div>
<?= $row['ten_sp'] ?><br>
Size <?= $row['size'] ?> × <?= $row['so_luong'] ?>
</div>
</div>

<div>
<?= number_format($row['so_luong']*$row['gia_ban']) ?>₫
</div>

</div>

<?php endwhile; ?>

<div class="checkout-total">
<span>Tổng thanh toán:
<?= number_format($total_price) ?>₫</span>
</div>

</div>

</div>

<?php } else { ?>

<!-- ============================= -->
<!-- TRANG THANH TOÁN QR -->
<!-- ============================= -->

<div class="bank-wrapper">

<div class="bank-qr">

<p>Quét mã QR để thanh toán</p>

<img src="https://api.vietqr.io/image/970436-123456789-compact.png?amount=<?= $total_price ?>&addInfo=ThanhToanDonHang">

<div class="bank-money">
<strong>Số tiền thanh toán là: </strong> <?= number_format($total_price) ?>₫
</div>

<div class="bank-note">
<b>Nội dung chuyển khoản: ThanhToanDonHang-QuaChuyenKhoan</b>
</div>

</div>

<div class="bank-section">

<h3>Sản phẩm trong đơn</h3>

<?php
$details2 = $conn->query("SELECT cd.*, p.ten_sp
FROM cart_details cd
JOIN products p ON cd.ma_sp=p.id
WHERE cd.ma_gh=$cart_id");

while($row = $details2->fetch_assoc()):
?>

<div class="bank-product-item">
<span><?= $row['ten_sp'] ?></span>
<span>Size <?= $row['size'] ?> x SL: <?= $row['so_luong'] ?></span>
</div>

<?php endwhile; ?>

</div>

<div class="bank-section">

<h3>Thông tin người mua</h3>

<div class="bank-user">

<p><strong>Khách hàng:</strong> <?= $customer['ten_kh'] ?></p>
<p><strong>Email:</strong> <?= $customer['email'] ?></p>
<p><strong>SĐT:</strong> <?= $customer['sdt'] ?></p>
<p><strong>Địa chỉ:</strong> <?= $_SESSION['bank_address'] ?? 'Chưa nhập' ?></p>

</div>

</div>

<form method="POST">

<button name="confirm_bank" class="btn-confirm">
Tôi đã chuyển khoản
</button>

</form>

</div>
<?php } ?>

</div>

<?php include 'footer.php'; ?>

</body>
</html>