<?php
session_start();
require_once 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if ($password != $confirm) {
        $error = "Mật khẩu không khớp!";
    } else {

        // Kiểm tra email đã tồn tại
        $check = $conn->query("SELECT id FROM customers WHERE email='$email'");
        if ($check->num_rows > 0) {
            $error = "Email đã tồn tại!";
        } else {

            // Tạo mã khách hàng
            $result = $conn->query("SELECT current_number FROM customer_sequence");
            $row = $result->fetch_assoc();
            $new_number = $row['current_number'] + 1;
            $ma_kh = "KH" . str_pad($new_number, 3, "0", STR_PAD_LEFT);

            $conn->query("INSERT INTO customers 
                (ma_kh, ten_kh, email, password, loai_kh) 
                VALUES ('$ma_kh', '$fullname', '$email', '$password', 'Thường')");

            header("Location: login.php?success=1");
            exit();
        }
    }
}
?>
<style>
    .register-page {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 80vh;
        background-color: #F4F5F7; /* Màu nền trắng tàn */
        padding: 50px 0;
    }

    .register-container {
        background: #FFFFFF;
        width: 100%;
        max-width: 450px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        border: 1px solid #eee;
    }

    .register-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .register-header h1 {
        font-family: 'Playfair Display', serif; /* Font luxury */
        font-size: 28px;
        letter-spacing: 2px;
        color: #111111;
    }

    .alert {
        padding: 15px;
        margin-bottom: 20px;
        font-size: 14px;
        text-align: center;
    }
    .alert-error { background: #f8d7da; color: #721c24; }
    .alert-success { background: #d4edda; color: #155724; }

    .form-group { margin-bottom: 20px; }

    .form-group label {
        display: block;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 8px;
    }

    .form-group input {
        width: 100%;
        padding: 12px 0;
        border: none;
        border-bottom: 1px solid #ddd;
        outline: none;
        transition: 0.3s;
    }

    .form-group input:focus {
        border-bottom-color: #D4AF37; /* Màu vàng Gold điểm nhấn */
    }

    .btn-register {
        width: 100%;
        padding: 15px;
        background: #111111;
        color: #FFFFFF;
        border: none;
        font-weight: bold;
        letter-spacing: 2px;
        cursor: pointer;
        transition: 0.3s;
        margin-top: 20px;
    }

    .btn-register:hover {
        background: #D4AF37;
        color: #111111;
    }

    .register-footer {
        text-align: center;
        margin-top: 25px;
        font-size: 14px;
    }

    .register-footer a {
        color: #D4AF37;
        text-decoration: none;
        font-weight: 600;
    }
</style>

<main class="register-page">
    <div class="register-container">
        <div class="register-header">
            <h1>TẠO TÀI KHOẢN</h1>
        </div>

        <?php if(isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if(isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label>Họ và tên</label>
                <input type="text" name="fullname" placeholder="Vd: Nguyễn Văn A" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="email@example.com" required>
            </div>

            <div class="form-group">
                <label>Mật khẩu</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>

            <div class="form-group">
                <label>Xác nhận mật khẩu</label>
                <input type="password" name="confirm_password" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-register">ĐĂNG KÝ NGAY</button>
        </form>

        <div class="register-footer">
            <p>Đã có tài khoản? <a href="login.php">Đăng nhập</a></p>
        </div>
    </div>
</main>
