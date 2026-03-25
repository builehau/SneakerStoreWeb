<?php
// 1. Khởi tạo session để có thể xử lý
session_start();

// 2. Xóa tất cả các biến session hiện có
$_SESSION = array();

// 3. Xóa cookie session phía trình duyệt để đảm bảo định danh phiên làm việc bị hủy hoàn toàn
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4. Hủy bỏ hoàn toàn session trên máy chủ
session_destroy();

// 5. NGĂN CHẶN QUAY LẠI TRANG TRƯỚC (Anti-back button)
// Các tiêu đề này yêu cầu trình duyệt không lưu lại bản sao của trang vào bộ nhớ đệm (cache).
// Khi người dùng bấm nút "Back", trình duyệt sẽ buộc phải tải lại trang, 
// và vì session đã bị hủy, hệ thống (thông qua auth.php) sẽ đẩy họ ra ngoài.
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1
header("Pragma: no-cache"); // HTTP 1.0
header("Expires: 0"); // Proxies

// 6. KIỂM TRA ĐIỀU HƯỚNG
// Nếu có yêu cầu chuyển hướng cụ thể (ví dụ: Logout.php?redirect=Home.php)
if (isset($_GET['redirect'])) {
    $target = $_GET['redirect'];
    header("Location: " . $target);
} else {
    // Mặc định về trang Login.php nếu không có tham số redirect
    header("Location: Login.php");
}
exit();
?>