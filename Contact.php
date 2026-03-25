
<?php
session_start();
require_once 'connect.php';

// if(!isset($_SESSION['user_id'])){
//     die("Bạn chưa đăng nhập");
// }

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chính Sách & Điều Khoản | H-Sneaker</title>

    <link rel="stylesheet" href="style.css"> 
    
</head>
<body>

    <?php include 'Header.php'; ?>



<main class="contact-wrapper">
    <section class="contact-form-section">
        <h1 class="contact-title">Liên Hệ Với Chúng Tôi</h1>
        <p class="contact-subtitle">H-Sneaker luôn sẵn sàng lắng nghe ý kiến đóng góp và giải đáp mọi thắc mắc của bạn về sản phẩm và dịch vụ.</p>
        
        <form id="contactForm" class="contact-form">
            <div class="form-group">
                <label>HỌ VÀ TÊN</label>
                <input type="text" id="contact_name" placeholder="Nhập tên của bạn...">
                <span class="error-msg" id="err-name">Vui lòng nhập họ tên</span>
            </div>

            <div class="form-group">
                <label>EMAIL</label>
                <input type="email" id="contact_email" placeholder="example@gmail.com">
                <span class="error-msg" id="err-email">Vui lòng nhập email hợp lệ</span>
            </div>

            <div class="form-group">
                <label>NỘI DUNG PHẢN HỒI</label>
                <textarea id="contact_message" rows="5" placeholder="Bạn muốn nói gì với H-Sneaker?"></textarea>
                <span class="error-msg" id="err-msg">Vui lòng nhập nội dung tin nhắn</span>
            </div>

            <button type="button" class="btn-send-contact" onclick="validateContact()">GỬI YÊU CẦU NGAY</button>
        </form>
    </section>

    <aside class="contact-info-section">
        <div class="info-item">
            <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
            <div class="info-text">
                <h4>Địa chỉ Showroom</h4>
                <p>Số 123, Đường Lê Lợi, Quận 1, TP. Hồ Chí Minh</p>
            </div>
        </div>

        <div class="info-item">
            <div class="info-icon"><i class="fas fa-phone-alt"></i></div>
            <div class="info-text">
                <h4>Hotline hỗ trợ</h4>
                <p>1900 123 456 (8:00 - 22:00)</p>
            </div>
        </div>

        <div class="info-item">
            <div class="info-icon"><i class="fas fa-envelope"></i></div>
            <div class="info-text">
                <h4>Email phản hồi</h4>
                <p>support@h-sneaker.com</p>
            </div>
        </div>

        <div class="map-placeholder">
            <i class="fas fa-map-marked-alt" style="margin-right: 10px;"></i> Google Maps Loading...
        </div>
    </aside>
</main>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function validateContact() {
        let isValid = true;
        const name = $('#contact_name').val().trim();
        const email = $('#contact_email').val().trim();
        const message = $('#contact_message').val().trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        // 1. Kiểm tra không để trống
        if (name === "") {
            $('#err-name').fadeIn();
            isValid = false;
        } else {
            $('#err-name').fadeOut();
        }

        // 2. Kiểm tra email hợp lệ
        if (!emailRegex.test(email)) {
            $('#err-email').fadeIn();
            isValid = false;
        } else {
            $('#err-email').fadeOut();
        }

        if (message === "") {
            $('#err-msg').fadeIn();
            isValid = false;
        } else {
            $('#err-msg').fadeOut();
        }

        if (isValid) {
            // Thông báo gửi thành công
            alert("H-Sneaker thông báo: Tin nhắn của bạn đã được gửi thành công. Chúng tôi sẽ phản hồi sớm nhất qua email!");
            $('#contactForm')[0].reset();
        }
    }
</script>

<?php include 'Footer.php'; ?>
</body>
</html>