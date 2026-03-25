<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require_once 'connect.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] == "customer"){
    header("Location: Login.php");
    exit();
}

if($_SESSION['role'] != "admin"){
    echo "Bạn không có quyền truy cập trang này";
    exit();
}

/* =========================================
   XỬ LÝ CẬP NHẬT NHÂN VIÊN (UPDATE DB)
============================================ */
if (isset($_POST['btn_update_employee'])) {
    $id = intval($_POST['id']);
    $ma_nv = $conn->real_escape_string($_POST['ma_nv']);
    $ten_nv = $conn->real_escape_string($_POST['ten_nv']);
    $sdt = $conn->real_escape_string($_POST['sdt']);
    $email = $conn->real_escape_string($_POST['email']);
    $ma_chuc_vu = intval($_POST['ma_chuc_vu']);

    $sql_update = "UPDATE employees SET 
                    ma_nv = '$ma_nv', 
                    ten_nv = '$ten_nv', 
                    sdt = '$sdt', 
                    email = '$email', 
                    ma_chuc_vu = $ma_chuc_vu 
                   WHERE id = $id";

    if ($conn->query($sql_update)) {
        header("Location: Admin_employees.php?msg=success");
        exit();
    } else {
        echo "<script>alert('Lỗi cập nhật: " . $conn->error . "');</script>";
    }
}

/* =========================================
   TRUY VẤN DỮ LIỆU DANH SÁCH
============================================ */
$search = $_GET['search'] ?? '';
$role   = $_GET['role'] ?? '';

$sql = "SELECT e.*, p.chuc_vu, p.id as role_id
        FROM employees e
        JOIN permissions p ON e.ma_chuc_vu = p.id
        WHERE 1=1";

if($search != ''){
    $search = $conn->real_escape_string($search);
    $sql .= " AND (e.ten_nv LIKE '%$search%' 
              OR e.email LIKE '%$search%' 
              OR e.ma_nv LIKE '%$search%')";
}

if($role != ''){
    $role = $conn->real_escape_string($role);
    $sql .= " AND p.chuc_vu = '$role'";
}

$sql .= " ORDER BY e.id ASC";
$result = $conn->query($sql);

// Lấy danh sách chức vụ cho form sửa
$roles_res = $conn->query("SELECT * FROM permissions");
$roles_list = [];
while($r = $roles_res->fetch_assoc()) $roles_list[] = $r;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Quản lý nhân viên</title>

<style>
:root{
    --gold:#D4AF37;
    --black:#111;
    --white:#fff;
    --gray:#777;
    --transition: all 0.4s cubic-bezier(0.2, 1, 0.3, 1);
    --sidebar-width: 70px;
}

body{
    font-family:'Plus Jakarta Sans',sans-serif;
    background:#f7f7f7;
    margin:0;
    padding-left: var(--sidebar-width);
    transition: var(--transition);
}

/* Tương thích với Aside.php */
body.expanded-padding { padding-left: 250px; }

.employee-page{
    max-width:1300px;
    margin:auto;
    padding:60px 40px;
}

.header h1{ font-size:32px; margin-bottom:30px; }

/* ===== FORM LỌC ===== */
.filter-form{ display:flex; gap:20px; margin-bottom:40px; }
.filter-form input, .filter-form select{
    padding:12px 15px; border-radius:30px; border:1px solid #ddd; width:250px;
}
.filter-form button{
    padding:12px 25px; border:none; border-radius:30px;
    background:var(--gold); color:white; cursor:pointer; transition:0.3s;
}
.filter-form button:hover{ opacity:0.8; }

/* ===== BẢNG ===== */
.table-wrapper{
    background:white; border-radius:20px; overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,0.05);
}
table{ width:100%; border-collapse:collapse; }
thead{ background:var(--black); color:white; }
th, td{ padding:18px 15px; text-align:left; }
tbody tr{ border-bottom:1px solid #eee; transition:0.3s; }
tbody tr:hover{ background:#fafafa; }

/* ===== BADGE ===== */
.badge{ padding:6px 15px; border-radius:20px; font-size:13px; font-weight:600; }
.manager{ background:#fff8e1; color:var(--gold); }
.staff{ background:#eee; color:#555; }

/* ===== ACTION ===== */
.action-btn{
    padding:6px 15px; border-radius:20px; font-size:13px;
    text-decoration:none; margin-right:5px; display:inline-block; border:none; cursor:pointer;
}
.edit{ background:#eee; color:#333; }
.delete{ background:#ffe6e6; color:#d00000; }

/* ===== MODAL SỬA ===== */
.modal {
    display: none; position: fixed; z-index: 9999; top: 0; left: 0;
    width: 100%; height: 100%; background: rgba(0,0,0,0.5);
    justify-content: center; align-items: center;
}
.modal-content {
    background: white; padding: 30px; border-radius: 15px;
    width: 500px; box-shadow: 0 5px 30px rgba(0,0,0,0.2);
}
.modal-content h2 { margin-top: 0; border-left: 5px solid var(--gold); padding-left: 10px; }
.form-group { margin-bottom: 15px; }
.form-group label { display: block; margin-bottom: 5px; font-weight: 600; }
.form-group input, .form-group select {
    width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box;
}
.btn-save {
    background: var(--black); color: var(--gold); border: none;
    padding: 12px 20px; border-radius: 8px; cursor: pointer; font-weight: bold; width: 100%;
}
</style>
</head>

<body>

<?php include 'Aside.php'; ?>

<div class="main-content">
    <div class="employee-page">
        <div class="header">
            <h1>Danh sách nhân viên</h1>
        </div>

        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'success'): ?>
            <div style="background:#d4edda; color:#155724; padding:15px; border-radius:10px; margin-bottom:20px;">
                ✅ Cập nhật thông tin nhân viên thành công!
            </div>
        <?php endif; ?>

        <form method="GET" class="filter-form">
            <input type="text" name="search"
                   placeholder="Tìm theo tên, email, mã NV..."
                   value="<?= htmlspecialchars($search) ?>">

            <select name="role">
                <option value="">-- Tất cả chức vụ --</option>
                <option value="Quản lý" <?= $role=='Quản lý'?'selected':'' ?>>Quản lý</option>
                <option value="NV xác nhận đơn" <?= $role=='NV xác nhận đơn'?'selected':'' ?>>NV Xác nhận đơn</option>
                <option value="NV Kho" <?= $role=='NV Kho'?'selected':'' ?>>NV Kho</option>
            </select>

            <button type="submit">Tìm kiếm</button>
        </form>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Mã NV</th>
                        <th>Tên nhân viên</th>
                        <th>SĐT</th>
                        <th>Email</th>
                        <th>Chức vụ</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['ma_nv'] ?></td>
                        <td><?= $row['ten_nv'] ?></td>
                        <td><?= $row['sdt'] ?></td>
                        <td><?= $row['email'] ?></td>
                        <td>
                            <span class="badge <?= $row['chuc_vu']=='Quản lý'?'manager':'staff' ?>">
                                <?= $row['chuc_vu'] ?>
                            </span>
                        </td>
                        <td>
                            <button class="action-btn edit" 
                                    onclick='openEditModal(<?= json_encode($row) ?>)'>Sửa</button>
                            
                            <a href="employee_delete.php?id=<?= $row['id'] ?>"
                               onclick="return confirm('Bạn có chắc muốn xóa?')"
                               class="action-btn delete">Xóa</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="editModal" class="modal">
    <div class="modal-content">
        <h2>Sửa thông tin nhân viên</h2>
        <form method="POST">
            <input type="hidden" name="id" id="edit_id">
            
            <div class="form-group">
                <label>Mã nhân viên</label>
                <input type="text" name="ma_nv" id="edit_ma_nv" required>
            </div>

            <div class="form-group">
                <label>Tên nhân viên</label>
                <input type="text" name="ten_nv" id="edit_ten_nv" required>
            </div>

            <div class="form-group">
                <label>Số điện thoại</label>
                <input type="text" name="sdt" id="edit_sdt">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" id="edit_email" required>
            </div>

            <div class="form-group">
                <label>Chức vụ</label>
                <select name="ma_chuc_vu" id="edit_ma_chuc_vu">
                    <?php foreach($roles_list as $r): ?>
                        <option value="<?= $r['id'] ?>"><?= $r['chuc_vu'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" name="btn_update_employee" class="btn-save">LƯU THAY ĐỔI</button>
            <button type="button" onclick="closeModal()" style="background:none; border:none; color:gray; width:100%; margin-top:10px; cursor:pointer;">Hủy bỏ</button>
        </form>
    </div>
</div>

<script>
// Hàm mở Modal và đổ dữ liệu vào các input
function openEditModal(data) {
    document.getElementById('edit_id').value = data.id;
    document.getElementById('edit_ma_nv').value = data.ma_nv;
    document.getElementById('edit_ten_nv').value = data.ten_nv;
    document.getElementById('edit_sdt').value = data.sdt;
    document.getElementById('edit_email').value = data.email;
    document.getElementById('edit_ma_chuc_vu').value = data.role_id;
    
    document.getElementById('editModal').style.display = 'flex';
}

// Hàm đóng Modal
function closeModal() {
    document.getElementById('editModal').style.display = 'none';
}

// Đóng modal khi click ra ngoài vùng nội dung
window.onclick = function(event) {
    let modal = document.getElementById('editModal');
    if (event.target == modal) {
        closeModal();
    }
}
</script>

</body>
</html>