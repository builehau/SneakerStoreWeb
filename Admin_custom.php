<?php
session_start();
require_once 'connect.php';

/* chưa đăng nhập */
if(!isset($_SESSION['user_id'])){
    header("Location: Login.php");
    exit();
}

/* nhân viên xác nhận đơn KHÔNG được vào */
if($_SESSION['role'] == "warehouse"){
    echo "Bạn không có quyền truy cập trang này";
    exit();
}


$search = $_GET['search'] ?? '';
$type   = $_GET['type'] ?? '';

$sql = "SELECT * FROM customers WHERE 1=1";

if($search != ''){
    $search = $conn->real_escape_string($search);
    $sql .= " AND (ten_kh LIKE '%$search%' 
              OR email LIKE '%$search%' 
              OR ma_kh LIKE '%$search%')";
}

if($type != ''){
    $type = $conn->real_escape_string($type);
    $sql .= " AND loai_kh = '$type'";
}

$sql .= " ORDER BY id DESC";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Quản lý khách hàng</title>
<style>
    :root{
    --gold:#D4AF37;
    --black:#111;
    --white:#fff;
    --gray:#777;
    --transition: all 0.5s cubic-bezier(0.2, 1, 0.3, 1);
    --sidebar-width: 70px; /* Độ rộng menu khi thu gọn */
}

body{
    font-family:'Plus Jakarta Sans',sans-serif;
    background:#f7f7f7;
    margin:0;
    /* Tạo khoảng trống bên trái cho Menu */
    padding-left: var(--sidebar-width);
    transition: var(--transition);
}

/* Khi Menu mở rộng (Class được Aside.php thêm vào body) */
body.expanded-padding {
    padding-left: 250px;
}

.customer-page{
    max-width:1300px;
    margin:auto;
    padding:60px 40px;
}

.header h1{
    font-size:32px;
    margin-bottom:30px;
    margin-top: 0;
}

/* ===== FORM ===== */

.filter-form{
    display:flex;
    gap:20px;
    margin-bottom:40px;
}

.filter-form input,
.filter-form select{
    padding:12px 15px;
    border-radius:30px;
    border:1px solid #ddd;
    width:250px;
    outline: none;
}

.filter-form button{
    padding:12px 25px;
    border:none;
    border-radius:30px;
    background:var(--gold);
    color:white;
    cursor:pointer;
    transition:0.3s;
    font-weight: 600;
}

.filter-form button:hover{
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

/* ===== BADGE ===== */

.badge{
    padding:6px 15px;
    border-radius:20px;
    font-size:13px;
    font-weight:600;
}

.vip{
    background:#fff8e1;
    color:var(--gold);
}

.normal{
    background:#eee;
    color:#555;
}
</style>
</head>
<body>

<?php include 'Aside.php'; ?>

<div class="customer-page">

    <div class="header">
        <h1>Quản lý khách hàng</h1>
    </div>

    <form method="GET" class="filter-form">
        <input type="text" name="search" placeholder="Tìm theo tên, email, mã KH..."
               value="<?= htmlspecialchars($search) ?>">

        <select name="type">
            <option value="">-- Tất cả loại khách hàng --</option>
            <option value="VIP" <?= $type=='VIP'?'selected':'' ?>>Hội viên VIP</option>
            <option value="Thường" <?= $type=='Thường'?'selected':'' ?>>Khách hàng thường</option>
        </select>

        <button type="submit">Tìm kiếm</button>
        <?php if($search != '' || $type != ''): ?>
            <a href="Admin_custom.php" style="line-height: 45px; color: var(--gray); text-decoration: none; font-size: 14px; margin-left: 10px;">Xóa lọc</a>
        <?php endif; ?>
    </form>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Mã KH</th>
                    <th>Tên khách hàng</th>
                    <th>SĐT</th>
                    <th>Email</th>
                    <th>Địa chỉ</th>
                    <th>Phân loại</th>
                    <th>Điểm tích lũy</th>
                </tr>
            </thead>
            <tbody>
                <?php if($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><b><?= $row['ma_kh'] ?></b></td>
                        <td><?= $row['ten_kh'] ?></td>
                        <td><?= $row['sdt'] ?></td>
                        <td><?= $row['email'] ?></td>
                        <td><?= $row['dia_chi'] ?></td>
                        <td>
                            <span class="badge <?= $row['loai_kh']=='VIP'?'vip':'normal' ?>">
                                <?= $row['loai_kh'] ?>
                            </span>
                        </td>
                        <td><?= number_format($row['diem_tich_luy']) ?> điểm</td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px; color: var(--gray);">Không tìm thấy khách hàng nào.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>