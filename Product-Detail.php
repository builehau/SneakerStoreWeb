<?php
session_start();
require_once 'connect.php';


if(isset($_GET['favorite'])){

    $ma_sp = $_GET['favorite'];
    $ma_kh = $_SESSION['user_id']; // id khách hàng sau khi login

    $sql = "INSERT IGNORE INTO favorites(ma_kh, ma_sp)
            VALUES('$ma_kh','$ma_sp')";

    mysqli_query($conn,$sql);
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_SESSION['user_id'])) {
        echo "<script>
            alert('Vui lòng đăng nhập để mua hàng!');
            window.location.href='Login.php';
          </script>";
    exit();
    }

    $customer_id = $_SESSION['user_id'];
    $product_id = intval($_POST['product_id']);
    $price = intval($_POST['product_price']);
    $size = intval($_POST['selected_size']);

    // Tìm cart đang xử lý
    $cart = $conn->query("SELECT * FROM carts 
                          WHERE ma_kh = $customer_id 
                          AND trang_thai = 'Đang xử lý'");

    if ($cart->num_rows > 0) {
        $cartData = $cart->fetch_assoc();
        $cart_id = $cartData['id'];
    } else {
        $conn->query("INSERT INTO carts(ma_kh, tong_tien, trang_thai)
                      VALUES($customer_id,0,'Đang xử lý')");
        $cart_id = $conn->insert_id;
    }

    // Kiểm tra đã có sản phẩm + size chưa
    $check = $conn->query("SELECT * FROM cart_details 
                           WHERE ma_gh=$cart_id 
                           AND ma_sp=$product_id 
                           AND size=$size");

    if ($check->num_rows > 0) {
        $conn->query("UPDATE cart_details 
                      SET so_luong = so_luong + 1 
                      WHERE ma_gh=$cart_id 
                      AND ma_sp=$product_id 
                      AND size=$size");
    } else {
        $conn->query("INSERT INTO cart_details(ma_gh, ma_sp, so_luong, gia_ban, size)
                      VALUES($cart_id,$product_id,1,$price,$size)");
    }

    // Cập nhật tổng tiền cart
    $conn->query("UPDATE carts 
                  SET tong_tien = (SELECT SUM(so_luong * gia_ban) 
                                   FROM cart_details 
                                   WHERE ma_gh=$cart_id)
                  WHERE id=$cart_id");

    if (isset($_POST['buy_now'])) {
        header("Location: Checkout.php");
        exit();
    }

    header("Location: Cart.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("Sản phẩm không tồn tại");
}

$id = intval($_GET['id']);

$sql = "SELECT p.*, pc.ten_loai, m.ten_nsx
        FROM products p
        JOIN product_categories pc ON p.loai_sp = pc.id
        JOIN manufacturers m ON p.ma_nsx = m.id
        WHERE p.id = $id";

$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Không tìm thấy sản phẩm");
}

$product = $result->fetch_assoc();

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products | H-Sneaker</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body class="bg-smoke">

    <?php include 'Header.php'; ?>


<main class="container p-detail-wrapper">
    <div class="p-gallery">
    <div class="p-thumbnails" id="thumb-list">
        <img src="<?php echo $product['hinh_anh']; ?>" 
             class="active-thumb"
             onclick="updateImg(this.src, 0)">
              
            <img src="https://static.nike.com/a/images/t_web_pdp_535_v2/f_auto,u_9ddf04c7-2a9a-4d76-add1-d15af8f0263d,c_scale,fl_relative,w_1.0,h_1.0,fl_layer_apply/7b8a3934-de64-442d-8965-7063a188f784/NIKE+P-6000.png" onclick="updateImg(this.src, 1)">
            <img src="https://static.nike.com/a/images/t_web_pdp_535_v2/f_auto,u_9ddf04c7-2a9a-4d76-add1-d15af8f0263d,c_scale,fl_relative,w_1.0,h_1.0,fl_layer_apply/31ec0bd4-18ca-4e2e-8cc5-f05c18e2d0d8/NIKE+P-6000.png" onclick="updateImg(this.src, 2)">
            <img src="https://static.nike.com/a/images/t_web_pdp_535_v2/f_auto,u_9ddf04c7-2a9a-4d76-add1-d15af8f0263d,c_scale,fl_relative,w_1.0,h_1.0,fl_layer_apply/4743559f-faee-409d-8565-b2e0ec948c6a/NIKE+P-6000.png" onclick="updateImg(this.src, 3)">
            <img src="https://static.nike.com/a/images/t_web_pdp_535_v2/f_auto,u_9ddf04c7-2a9a-4d76-add1-d15af8f0263d,c_scale,fl_relative,w_1.0,h_1.0,fl_layer_apply/3480cf1c-be61-4386-b4e5-ecf80f27b336/NIKE+P-6000.png" onclick="updateImg(this.src, 4)">
            <img src="https://static.nike.com/a/images/t_web_pdp_535_v2/f_auto,u_9ddf04c7-2a9a-4d76-add1-d15af8f0263d,c_scale,fl_relative,w_1.0,h_1.0,fl_layer_apply/09bbf518-ea5b-4160-a818-f0d777f427c8/NIKE+P-6000.png" onclick="updateImg(this.src, 5)">
            <img src="https://static.nike.com/a/images/t_web_pdp_535_v2/f_auto,u_9ddf04c7-2a9a-4d76-add1-d15af8f0263d,c_scale,fl_relative,w_1.0,h_1.0,fl_layer_apply/faa72b8d-9ef4-489c-98b1-acb33e383e21/NIKE+P-6000.png" onclick="updateImg(this.src, 6)">
            <img src="https://static.nike.com/a/images/t_web_pdp_535_v2/f_auto,u_9ddf04c7-2a9a-4d76-add1-d15af8f0263d,c_scale,fl_relative,w_1.0,h_1.0,fl_layer_apply/94755c67-ec5f-4519-8379-9a560ace8b73/NIKE+P-6000.png" onclick="updateImg(this.src, 7)">
        </div>
        <div class="p-main-view">
            <img id="main-frame" 
             src="<?php echo $product['hinh_anh']; ?>">
            <div class="p-nav-btn">
                <button onclick="slide(-1)"><i class="fa-solid fa-chevron-left"></i></button>
                <button onclick="slide(1)"><i class="fa-solid fa-chevron-right"></i></button>
            </div>
        </div>
    </div>
</div>

    <div class="p-info-sticky">
<h1 class="p-name"><?php echo $product['ten_sp']; ?></h1>
       <p class="p-sub"><?php echo $product['ten_loai']; ?></p>
        <p class="p-price"><?php echo number_format($product['gia_ban']); ?>₫</p>



        <div style="display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 13px;">
            <span style="font-weight: 600;">Select Size</span>
            <span style="color: #808080; cursor: pointer;">Size Guide</span>
        </div>

        <div class="size-grid">
             <div class="size-item selected">35</div>
            <div class="size-item">36</div>
            <div class="size-item">37</div>
            <div class="size-item">38</div>
            <div class="size-item">39</div>
            <div class="size-item">40</div>
            <div class="size-item">41</div>
            <div class="size-item">42</div>
            <div class="size-item">43</div>
            <div class="size-item">45</div>
            <div class="size-item">46</div>
            <div class="size-item">47</div>
        
        </div>

     <p class="p-desc-short">
    <?php echo $product['mo_ta']; ?>
</p>
        <form method="POST">
<div class="p-actions">
    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
<input type="hidden" name="product_price" value="<?php echo $product['gia_ban']; ?>">
<input type="hidden" name="selected_size" id="selected_size" value="35">
           <button class="btn-gold" name="buy_now">Mua Ngay</button>
<button class="btn-black" name="add_to_cart">Thêm vào giỏ</button>
<a href="Product-detail.php?id=<?php echo $product['id']; ?>&favorite=<?php echo $product['id']; ?>" class="btn-fav">
    Yêu thích <i class="fa-regular fa-heart"></i>
</a>
        </div>

    </div>
</main>

<div id="toast-msg">Hành động thành công!</div>

<?php include 'footer.php'; ?>

<script>
    // Mảng chứa danh sách ảnh lấy từ thumbnails
    const thumbs = document.querySelectorAll('#thumb-list img');
    const mainFrame = document.getElementById('main-frame');
    let currentIndex = 0;

    // Cập nhật ảnh chính và highlight thumbnail
    function updateImg(src, index) {
        currentIndex = index;
        mainFrame.src = src;
        
        // Loại bỏ class active cũ và thêm vào thumbnail mới
        thumbs.forEach(img => img.classList.remove('active-thumb'));
        thumbs[currentIndex].classList.add('active-thumb');
    }

    // Xử lý nút bấm Trái/Phải
    function slide(direction) {
        currentIndex += direction;
        
        // Vòng lặp nếu đi quá số lượng ảnh
        if (currentIndex < 0) currentIndex = thumbs.length - 1;
        if (currentIndex >= thumbs.length) currentIndex = 0;
        
        // Cập nhật ảnh chính
        updateImg(thumbs[currentIndex].src, currentIndex);
    }

    // Thông báo Toast
    function toast(msg) {
        const t = document.getElementById('toast-msg');
        t.innerText = msg + " thành công!";
        t.classList.add('show');
        setTimeout(() => t.classList.remove('show'), 3000);
    }

    // JS chọn size
  document.querySelectorAll('.size-item').forEach(item => {
    item.addEventListener('click', function() {
        document.querySelector('.size-item.selected').classList.remove('selected');
        this.classList.add('selected');
        document.getElementById('selected_size').value = this.innerText;
    });
});
</script>