<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'connect.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){

$email = $_POST['email'];
$password = $_POST['password'];


// ==========================
// 1. KIỂM TRA KHÁCH HÀNG
// ==========================

$sql_customer = "SELECT * FROM customers 
                 WHERE email='$email' AND password='$password'";

$result_customer = $conn->query($sql_customer);

if($result_customer->num_rows > 0){

$row = $result_customer->fetch_assoc();

$_SESSION['user_id'] = $row['id'];
$_SESSION['name'] = $row['ten_kh'];
$_SESSION['role'] = "customer";

header("Location: Home.php");
exit();

}


// ==========================
// 2. KIỂM TRA NHÂN VIÊN
// ==========================

$sql_employee = "SELECT employees.*, permissions.chuc_vu
FROM employee_login
JOIN employees ON employee_login.id_nv = employees.id
JOIN permissions ON employees.ma_chuc_vu = permissions.id
WHERE employee_login.email='$email' 
AND employee_login.password='$password'";

$result_employee = $conn->query($sql_employee);

if($result_employee->num_rows > 0){

$row = $result_employee->fetch_assoc();

$_SESSION['user_id'] = $row['id'];
$_SESSION['name'] = $row['ten_nv'];


// PHÂN QUYỀN
if($row['chuc_vu'] == "Quản lý"){
    $_SESSION['role'] = "admin";
}
else if($row['chuc_vu'] == "NV Thu ngân"){
    $_SESSION['role'] = "cashier";
}
else{
    $_SESSION['role'] = "warehouse";
}

header("Location: Admin.php");
exit();

}


$error = "Sai email hoặc mật khẩu";

}
?>
<style>
    /* Sử dụng lại hệ màu và font từ trang chủ và đăng ký */
    .login-page {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 80vh;
        background-color: #F4F5F7; /* Màu trắng tàn (Smoke) */
        padding: 50px 0;
    }

    .login-container {
        background: #FFFFFF;
        width: 100%;
        max-width: 400px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        border: 1px solid #eee;
    }

    .login-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .login-header h1 {
        font-family: 'Playfair Display', serif; /* Font luxury */
        font-size: 28px;
        letter-spacing: 2px;
        color: #111111;
        text-transform: uppercase;
    }

    /* Thông báo lỗi/thành công */
    .alert {
        padding: 12px;
        margin-bottom: 20px;
        font-size: 13px;
        text-align: center;
    }
    .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }

    .form-group { margin-bottom: 25px; }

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
        font-family: inherit;
    }

    .form-group input:focus {
        border-bottom-color: #D4AF37; /* Điểm nhấn màu vàng Gold */
    }

    .login-options {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13px;
        margin-bottom: 25px;
    }

    .login-options a {
        color: #666;
        text-decoration: none;
        transition: 0.3s;
    }

    .login-options a:hover { color: #D4AF37; }

    .btn-login {
        width: 100%;
        padding: 15px;
        background: #111111;
        color: #FFFFFF;
        border: none;
        font-weight: bold;
        letter-spacing: 2px;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-login:hover {
        background: #D4AF37;
        color: #111111;
    }

    .login-footer {
        text-align: center;
        margin-top: 30px;
        font-size: 14px;
        color: #666;
    }

    .login-footer a {
        color: #D4AF37;
        text-decoration: none;
        font-weight: 600;
    }
</style>

<main class="login-page">
    <div class="login-container">
        <div class="login-header">
            <h1>Đăng Nhập</h1>
        </div>

        <?php if(isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if(isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="example@mail.com" required>
            </div>

            <div class="form-group">
                <label>Mật khẩu</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>

            <div class="login-options">
                <label style="display: flex; align-items: center; gap: 5px; cursor: pointer;">
                    <input type="checkbox" style="accent-color: #D4AF37;"> Ghi nhớ
                </label>
                <a href="404.php">Quên mật khẩu?</a>
            </div>

            <button type="submit" class="btn-login">ĐĂNG NHẬP</button>
        </form>

        <div class="login-footer">
            <p>Chưa có tài khoản? <a href="Register.php">Đăng ký ngay</a></p>
        </div>
    </div>
</main>
