<?php
session_start();
require_once 'connect.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>
         alert('Bạn chưa đăng nhập!');
                    window.location.href='Login.php';
          </script>";
    exit();
}

$user_id = $_SESSION['user_id'];

/* ===== LẤY CART ===== */
$cart = $conn->query("SELECT * FROM carts 
                      WHERE ma_kh = $user_id 
                      AND trang_thai='Đang xử lý'");

if ($cart->num_rows == 0) {
    $cart_empty = true;
} else {
    $cartData = $cart->fetch_assoc();
    $cart_id = $cartData['id'];

    $checkDetail = $conn->query("SELECT id FROM cart_details WHERE ma_gh=$cart_id");
    $cart_empty = ($checkDetail->num_rows == 0);
}

/* ===== AJAX UPDATE ===== */
if(isset($_POST['update_qty'])){
    $detail_id = intval($_POST['detail_id']);
    $qty = intval($_POST['qty']);

    if($qty > 0){
        $conn->query("UPDATE cart_details 
                      SET so_luong=$qty 
                      WHERE id=$detail_id");
    }

    echo "ok";
    exit();
}

/* ===== DELETE ===== */
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM cart_details WHERE id=$id");
    header("Location: Cart.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GIỎ HÀNG</title>

<style>
    body {
    padding-top: 50px;
}

:root {
    --gold: #D4AF37;
    --black: #111;
    --white: #fff;
    --smoke: #F4F5F7;
    --gray: #666;
    --transition: all .3s ease;
}

.cart-page {
    padding: 80px 0;
    background: var(--smoke);
}

.page-title {
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 30px;
}

.cart-products {
    background: var(--white);
    padding: 40px;
    border-radius: 14px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.05);
    max-width: 900px;        /* khung nhỏ lại */
    margin: 0 auto;          /* căn giữa */
}

.cart-item {
    display: grid;
    grid-template-columns: 120px 1fr 120px;
    gap: 20px;
    padding: 25px 0;
    border-bottom: 1px solid #eee;
    align-items: center;
}

.cart-item:last-child {
    border-bottom: none;
}

.cart-item img {
    width: 100px;
    border-radius: 8px;
}

.item-info h3 {
    margin-bottom: 5px;
    font-size: 16px;
}

.item-info p {
    font-size: 14px;
    color: var(--gray);
}

.price {
    font-weight: 600;
    margin-top: 5px;
}

.qty-input {
    width: 70px;
    padding: 8px;
    margin-top: 8px;
    border-radius: 6px;
    border: 1px solid #ddd;
    text-align: center;
}

.qty-input:focus {
    outline: none;
    border-color: var(--gold);
}

.remove-link {
    display: inline-block;
    margin-top: 8px;
    font-size: 13px;
    color: var(--gray);
    text-decoration: none;
}

.remove-link:hover {
    color: red;
}

.item-total {
    text-align: right;
    font-weight: 600;
}

.cart-summary {
    margin-top: 40px;
    padding-top: 25px;
    border-top: 2px solid #eee;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 12px;
    font-size: 15px;
}

.summary-row.total {
    font-size: 18px;
    font-weight: 700;
    margin-top: 15px;
}

.btn-gold {
    display: flex;
    align-items: center;
    justify-content: center;   /* căn giữa ngang */
    text-align: center;        /* căn giữa chữ */
    background: var(--gold);
    color: var(--black);
    padding: 14px 25px;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    transition: var(--transition);
}

.btn-gold:hover {
    background: var(--black);
    color: var(--gold);
}

.full-btn {
    width: 100%;
    margin-top: 20px;
}

.cart-empty {
    text-align: center;
    background: var(--white);
    padding: 60px 40px;
    border-radius: 14px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.05);
}

.cart-empty h2 {
    margin-bottom: 15px;
}

.cart-empty p {
    color: var(--gray);
    margin-bottom: 25px;
}
</style>
</head>
<body>

<?php include 'Header.php'; ?>

<div class="container cart-page">

<?php if($cart_empty): ?>

    <div class="cart-empty">
        <h2>🛒 Giỏ hàng của bạn đang trống</h2>
        <p>Hãy tiếp tục mua sắm để thêm sản phẩm vào giỏ hàng.</p>
        <a href="Products.php" class="btn-gold">
            ← Quay lại mua hàng
        </a>
    </div>

<?php else: ?>

<?php
$details = $conn->query("SELECT cd.*, p.ten_sp, p.hinh_anh 
                         FROM cart_details cd
                         JOIN products p ON cd.ma_sp = p.id
                         WHERE cd.ma_gh=$cart_id");

$total_price = 0;
$total_qty = 0;
?>

<div class="cart-products">

<h1 class="page-title">GIỎ HÀNG CỦA BẠN</h1>

<?php while($row = $details->fetch_assoc()):
    $sub = $row['so_luong'] * $row['gia_ban'];
    $total_price += $sub;
    $total_qty += $row['so_luong'];
?>

<div class="cart-item">
    <img src="<?= $row['hinh_anh'] ?>">

    <div class="item-info">
        <h3><?= $row['ten_sp'] ?></h3>
        <p>Size: <?= $row['size'] ?></p>
        <p class="price"><?= number_format($row['gia_ban']) ?>₫</p>

        <input type="number"
               class="qty-input"
               data-id="<?= $row['id'] ?>"
               value="<?= $row['so_luong'] ?>"
               min="1">

        <br>
        <a href="?delete=<?= $row['id'] ?>" class="remove-link">
            Xóa sản phẩm
        </a>
    </div>

    <div class="item-total">
        <?= number_format($sub) ?>₫
    </div>
</div>

<?php endwhile; ?>

<!-- SUMMARY -->
<div class="cart-summary">
    <h3>Tóm tắt đơn hàng</h3>

    <div class="summary-row">
        <span>Tổng số lượng</span>
        <span><?= $total_qty ?></span>
    </div>

    <div class="summary-row total">
        <span>Tổng tiền</span>
        <span><?= number_format($total_price) ?>₫</span>
    </div>

    <a href="Checkout.php" class="btn-gold full-btn">
        Thanh Toán
    </a>
</div>

</div>

<?php endif; ?>

</div>

<?php include 'footer.php'; ?>

<script>
document.querySelectorAll('.qty-input').forEach(input=>{
    input.addEventListener('change', function(){

        const detailId = this.dataset.id;
        const qty = this.value;

        fetch("Cart.php",{
            method:"POST",
            headers:{"Content-Type":"application/x-www-form-urlencoded"},
            body:`update_qty=1&detail_id=${detailId}&qty=${qty}`
        }).then(res=>res.text())
        .then(()=>{
            location.reload();
        });

    });
});
</script>

</body>
</html>