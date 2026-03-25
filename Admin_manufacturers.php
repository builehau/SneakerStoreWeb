<?php
session_start();
require_once 'connect.php';

/* chưa đăng nhập */
if(!isset($_SESSION['user_id'])){
    header("Location: Login.php");
    exit();
}

/* nhân viên xác nhận đơn KHÔNG được vào */
if($_SESSION['role'] == "cashier"){
    echo "Bạn không có quyền truy cập trang này";
    exit();
}
/* ==============================
   SEARCH (Giữ nguyên logic gốc)
============================== */
$search = $_GET['search'] ?? '';

$sql = "SELECT * FROM manufacturers WHERE 1=1";

if ($search != '') {
    $search = $conn->real_escape_string($search);
    $sql .= " AND (ma_nsx LIKE '%$search%' 
              OR ten_nsx LIKE '%$search%' 
              OR quoc_gia LIKE '%$search%')";
}

$sql .= " ORDER BY id ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Danh sách Nhà Sản Xuất</title>

<style>
:root{
    --gold:#D4AF37;
    --black:#111;
    --white:#fff;
    --smoke:#F4F5F7;
    --transition: all 0.5s cubic-bezier(0.2, 1, 0.3, 1);
    --sidebar-width: 70px; 
}

body{
    font-family:'Plus Jakarta Sans',sans-serif;
    background:#f7f7f7;
    margin:0;
    /* Thiết lập padding để nhường chỗ cho Menu */
    padding-left: var(--sidebar-width);
    transition: var(--transition);
}

/* Class được kích hoạt khi Menu mở rộng (Aside.php điều khiển) */
body.expanded-padding {
    padding-left: 250px;
}

/* ===== PAGE ===== */

.page{
    max-width:1300px;
    margin:auto;
    padding:60px 40px;
}

.page h1{
    font-size:32px;
    margin-bottom:30px;
    margin-top: 0;
}

/* ===== SEARCH ===== */

.search-form{
    display:flex;
    gap:20px;
    margin-bottom:40px;
}

.search-form input{
    padding:12px 15px;
    border-radius:30px;
    border:1px solid #ddd;
    width:300px;
    outline: none;
}

.search-form button{
    padding:12px 30px;
    border:none;
    border-radius:30px;
    background:var(--gold);
    color:white;
    cursor:pointer;
    transition:0.3s;
    font-weight: 600;
}

.search-form button:hover{
    background: var(--black);
    transform: translateY(-2px);
}

/* ===== TABLE ===== */

.table-wrapper{
    background:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,0.05);
}

table{
    width:100%;
    border-collapse:collapse;
}

thead{
    background:var(--black);
    color:white;
}

th, td{
    padding:18px 15px;
    text-align:left;
}

th {
    color: var(--gold);
    text-transform: uppercase;
    font-size: 13px;
    letter-spacing: 1px;
}

tbody tr{
    border-bottom:1px solid #eee;
    transition:0.3s;
}

tbody tr:hover{
    background:#fafafa;
}

/* ===== BADGE QUỐC GIA ===== */

.badge{
    padding:6px 15px;
    border-radius:20px;
    font-size:13px;
    font-weight:600;
    background:#fff8e1;
    color:var(--gold);
    display: inline-block;
}
</style>
</head>

<body>

<?php include 'Aside.php'; ?>

<div class="page">

    <form method="GET" class="search-form">
        <input type="text" name="search"
               placeholder="Tìm theo mã, tên, quốc gia..."
               value="<?= htmlspecialchars($search) ?>">
        <button type="submit">Tìm kiếm</button>
        <?php if($search != ''): ?>
            <a href="Admin_manufacturers.php" style="line-height: 45px; color: var(--gray); text-decoration: none; font-size: 14px;">Xóa lọc</a>
        <?php endif; ?>
    </form>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Mã NSX</th>
                    <th>Tên nhà sản xuất</th>
                    <th>Quốc gia</th>
                    <th>Liên hệ</th>
                </tr>
            </thead>
            <tbody>

            <?php if($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><b><?= $row['ma_nsx'] ?></b></td>
                    <td><?= $row['ten_nsx'] ?></td>
                    <td>
                        <span class="badge">
                            <?= $row['quoc_gia'] ?>
                        </span>
                    </td>
                    <td><?= $row['lien_he'] ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align: center; padding: 40px; color: var(--gray);">Không tìm thấy dữ liệu nhà sản xuất nào phù hợp.</td>
                </tr>
            <?php endif; ?>

            </tbody>
        </table>
    </div>

</div>

</body>
</html>