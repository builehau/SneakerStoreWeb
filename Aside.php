<?php
// Lấy tên file hiện tại để highlight menu active
$current_page = basename($_SERVER['PHP_SELF']);

// Kiểm tra Session
$role = $_SESSION['role'] ?? '';
$user_name = $_SESSION['name'] ?? 'Người dùng';

// Chuyển đổi tên role sang tiếng Việt
$role_display = 'Thành viên';
if($role == 'admin') $role_display = 'Quản trị viên';
if($role == 'warehouse') $role_display = 'Nhân viên Kho';
if($role == 'cashier') $role_display = 'NV Thu ngân';
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<aside id="sidebar" class="sidebar">
    <div class="sidebar-header">
        <div class="toggle-box">
            <button id="toggle-btn" title="Thu gọn/Mở rộng"><i class="fa-solid fa-bars"></i></button>
        </div>
        
        <div class="user-info">
            <div class="user-avatar">
                <i class="fa-solid fa-circle-user"></i>
            </div>
            <div class="user-details">
                <span class="u-name"><?= htmlspecialchars($user_name) ?></span>
                <span class="u-role"><?= $role_display ?></span>
            </div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <ul>
            <li class="<?= $current_page == 'Admin.php' ? 'active' : '' ?>">
                <a href="Admin.php"><i class="fa-solid fa-chart-line"></i> <span>Dashboard</span></a>
            </li>

            <?php if($role == 'admin' || $role == 'warehouse'): ?>
            <li class="<?= $current_page == 'Admin_products.php' ? 'active' : '' ?>">
                <a href="Admin_products.php"><i class="fa-solid fa-shoe-prints"></i> <span>Sản phẩm</span></a>
            </li>
            <li class="<?= $current_page == 'Admin_manufacturers.php' ? 'active' : '' ?>">
                <a href="Admin_manufacturers.php"><i class="fa-solid fa-industry"></i> <span>Nhà sản xuất</span></a>
            </li>
            <?php endif; ?>

            <?php if($role == 'admin' || $role == 'cashier'): ?>
            <li class="<?= $current_page == 'Admin_orders.php' ? 'active' : '' ?>">
                <a href="Admin_orders.php"><i class="fa-solid fa-file-invoice-dollar"></i> <span>Đơn hàng</span></a>
            </li>
            <li class="<?= $current_page == 'Admin_custom.php' ? 'active' : '' ?>">
                <a href="Admin_custom.php"><i class="fa-solid fa-users"></i> <span>Khách hàng</span></a>
            </li>
            <?php endif; ?>

            <?php if($role == 'admin'): ?>
            <li class="<?= $current_page == 'Admin_employees.php' ? 'active' : '' ?>">
                <a href="Admin_employees.php"><i class="fa-solid fa-user-tie"></i> <span>Nhân viên</span></a>
            </li>
            <li class="<?= $current_page == 'Admin_revenue.php' ? 'active' : '' ?>">
                <a href="Admin_revenue.php"><i class="fa-solid fa-coins"></i> <span>Doanh thu</span></a>
            </li>
            <?php endif; ?>

            <li>
                <a href="Logout.php?redirect=Home.php" title="Xem Website công khai">
                    <i class="fa-solid fa-globe"></i> <span>Website</span>
                </a>
            </li>
        </ul>
    </nav>

    <div class="sidebar-footer">
        <a href="javascript:void(0);" onclick="confirmLogout()" class="logout-btn">
            <i class="fa-solid fa-right-from-bracket"></i> <span>Đăng xuất</span>
        </a>
    </div>
</aside>

<style>
/* CSS Giữ nguyên như bản cũ tôi đã gửi cho bạn */
:root {
    --side-bg: #111111;
    --side-hover: #1e1e1e;
    --side-gold: #D4AF37;
    --side-white: #ffffff;
    --side-width-full: 260px;
    --side-width-collapsed: 80px;
    --side-transition: all 0.4s cubic-bezier(0.25, 0.1, 0.25, 1);
}

.sidebar {
    width: var(--side-width-full);
    height: 100vh;
    background: var(--side-bg);
    position: fixed;
    top: 0; left: 0;
    display: flex;
    flex-direction: column;
    transition: var(--side-transition);
    z-index: 1000;
    color: var(--side-white);
    border-right: 1px solid #333;
}

.sidebar.collapsed { width: var(--side-width-collapsed); }

.sidebar-header {
    padding: 15px;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    border-bottom: 1px solid #333;
    gap: 15px;
}

.toggle-box {
    width: 100%;
    display: flex;
    justify-content: flex-end;
}

.sidebar.collapsed .toggle-box {
    justify-content: center;
}

.user-info { 
    display: flex; 
    align-items: center; 
    gap: 12px; 
    overflow: hidden; 
    transition: 0.3s;
}

.sidebar.collapsed .user-info {
    width: 100%;
    justify-content: center;
    padding-bottom: 5px;
}

.sidebar.collapsed .user-details { display: none; }

.user-avatar i { font-size: 32px; color: var(--side-gold); }
.user-details { display: flex; flex-direction: column; }
.u-name { font-weight: bold; font-size: 14px; white-space: nowrap; color: var(--side-white); }
.u-role { font-size: 11px; color: #888; }

#toggle-btn {
    background: none; border: none; color: white;
    cursor: pointer; font-size: 20px; padding: 5px;
}

.sidebar-nav { flex: 1; padding: 10px 0; overflow-y: auto; }
.sidebar-nav ul { list-style: none; padding: 0; margin: 0; }

.sidebar-nav a {
    display: flex;
    align-items: center;
    padding: 14px 25px;
    color: #bbb;
    text-decoration: none;
    transition: 0.3s;
    gap: 15px;
}

.sidebar.collapsed .sidebar-nav span { display: none; }

.sidebar-nav li.active a, .sidebar-nav a:hover {
    color: var(--side-gold);
    background: var(--side-hover);
    border-left: 4px solid var(--side-gold);
}

.sidebar-nav i { font-size: 18px; width: 25px; text-align: center; }

.sidebar-footer { border-top: 1px solid #333; padding: 10px 0; }
.logout-btn {
    display: flex; align-items: center; gap: 15px;
    padding: 15px 25px; color: #e74c3c !important; text-decoration: none;
}
.sidebar.collapsed .logout-btn span { display: none; }
.sidebar.collapsed .logout-btn { justify-content: center; padding: 15px 0; }

body { padding-left: var(--side-width-full); transition: var(--side-transition); }
body.collapsed-padding { padding-left: var(--side-width-collapsed); }
</style>

<script>
const sidebar = document.getElementById('sidebar');
const toggleBtn = document.getElementById('toggle-btn');
const body = document.body;

toggleBtn.addEventListener('click', () => {
    sidebar.classList.toggle('collapsed');
    body.classList.toggle('collapsed-padding');
    localStorage.setItem('sidebarStatus', sidebar.classList.contains('collapsed') ? 'closed' : 'open');
});

if(localStorage.getItem('sidebarStatus') === 'closed'){
    sidebar.classList.add('collapsed');
    body.classList.add('collapsed-padding');
}

function confirmLogout() {
    if (confirm("Bạn có chắc chắn muốn đăng xuất khỏi hệ thống không?")) {
        window.location.href = "Logout.php";
    }
}
</script>