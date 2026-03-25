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
/* =========================
   XỬ LÝ THÊM / SỬA / XÓA
========================= */
// ===== XÓA =====
if (isset($_POST['delete_id'])) {
    $id = $_POST['delete_id'];
    $stmt = $conn->prepare("SELECT hinh_anh FROM products WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if($row && $row['hinh_anh']){
        $file = __DIR__ . "/" . $row['hinh_anh'];
        if(file_exists($file)){
            unlink($file);
        }
    }

    $stmt = $conn->prepare("DELETE FROM products WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();

    header("Location: Admin_products.php");
    exit();
}

if (isset($_POST['save_product'])) {
    $id        = $_POST['id'] ?? '';
    $ma_sp     = $_POST['ma_sp'];
    $ten_sp    = $_POST['ten_sp'];
    $loai_sp   = $_POST['loai_sp'];
    $mau_sac   = $_POST['mau_sac'];
    $size      = $_POST['size'];
    $gia_ban   = $_POST['gia_ban'];
    $so_luong  = $_POST['so_luong'];
    $ma_vach   = $_POST['ma_vach'];
    $mo_ta     = $_POST['mo_ta'];
    $ma_nsx    = $_POST['ma_nsx'];
    $current_img = $_POST['current_img'] ?? "";
    $hinh_anh_path = $current_img;

    if(isset($_FILES['hinh_anh']) && $_FILES['hinh_anh']['name'] != ""){
        $upload_dir = __DIR__ . "/img_products/";
        if(!is_dir($upload_dir)){
            mkdir($upload_dir,0777,true);
        }
        $ext = strtolower(pathinfo($_FILES["hinh_anh"]["name"], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];

        if(in_array($ext,$allowed)){
            $new_name = time() . "_" . rand(1000,9999) . "." . $ext;
            $target_file = $upload_dir . $new_name;
            if(move_uploaded_file($_FILES["hinh_anh"]["tmp_name"], $target_file)){
                if($current_img && file_exists(__DIR__ . "/" . $current_img)){
                    unlink(__DIR__ . "/" . $current_img);
                }
                $hinh_anh_path = "img_products/" . $new_name;
            }
        }
    }

    if($id == ""){
        $check = $conn->prepare("SELECT id FROM products WHERE ma_sp=?");
        $check->bind_param("s", $ma_sp);
    } else {
        $check = $conn->prepare("SELECT id FROM products WHERE ma_sp=? AND id!=?");
        $check->bind_param("si", $ma_sp, $id);
    }
    $check->execute();
    $check->store_result();

    if($check->num_rows > 0){
        echo "<script>alert('Mã sản phẩm đã tồn tại!');history.back();</script>";
        exit();
    }

    if($id == ""){
        $stmt = $conn->prepare("INSERT INTO products (ma_sp,hinh_anh,ten_sp,loai_sp,mau_sac,size,gia_ban,so_luong,ma_vach,mo_ta,ma_nsx) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param("sssissiiisi", $ma_sp, $hinh_anh_path, $ten_sp, $loai_sp, $mau_sac, $size, $gia_ban, $so_luong, $ma_vach, $mo_ta, $ma_nsx);
    } else {
        if($hinh_anh_path == $current_img && (!isset($_FILES['hinh_anh']) || $_FILES['hinh_anh']['name'] == "")){
            $stmt = $conn->prepare("UPDATE products SET ma_sp=?,ten_sp=?,loai_sp=?,mau_sac=?,size=?, gia_ban=?,so_luong=?,ma_vach=?,mo_ta=?,ma_nsx=? WHERE id=?");
            $stmt->bind_param("ssissiiisii", $ma_sp,$ten_sp,$loai_sp,$mau_sac,$size, $gia_ban,$so_luong,$ma_vach,$mo_ta,$ma_nsx,$id);
        } else {
            $stmt = $conn->prepare("UPDATE products SET ma_sp=?,hinh_anh=?,ten_sp=?,loai_sp=?,mau_sac=?,size=?, gia_ban=?,so_luong=?,ma_vach=?,mo_ta=?,ma_nsx=? WHERE id=?");
            $stmt->bind_param("sssissiiisii", $ma_sp,$hinh_anh_path,$ten_sp,$loai_sp,$mau_sac,$size, $gia_ban,$so_luong,$ma_vach,$mo_ta,$ma_nsx,$id);
        }
    }
    $stmt->execute();
    header("Location: Admin_products.php");
    exit();
}

/* =========================
   SEARCH + FILTER
========================= */
$search = $_GET['search'] ?? "";
$sort   = $_GET['sort'] ?? "";

$sql = "SELECT p.*, c.ten_loai, m.ten_nsx FROM products p
        JOIN product_categories c ON p.loai_sp = c.id
        JOIN manufacturers m ON p.ma_nsx = m.id WHERE 1";

if($search != ""){
    $safe_search = "%$search%";
    $sql .= " AND (p.ma_sp LIKE '$safe_search' OR p.ten_sp LIKE '$safe_search' OR p.mau_sac LIKE '$safe_search' OR p.size LIKE '$safe_search' OR p.ma_vach LIKE '$safe_search' OR c.ten_loai LIKE '$safe_search' OR m.ten_nsx LIKE '$safe_search')";
}

switch($sort){
    case "ma_sp_asc": $sql .= " ORDER BY p.ma_sp ASC"; break;
    case "ma_sp_desc": $sql .= " ORDER BY p.ma_sp DESC"; break;
    case "price_asc": $sql .= " ORDER BY p.gia_ban ASC"; break;
    case "price_desc": $sql .= " ORDER BY p.gia_ban DESC"; break;
    default: $sql .= " ORDER BY p.id DESC";
}

$result = $conn->query($sql);
$nsx_result = $conn->query("SELECT id, ten_nsx FROM manufacturers");
$loai_result = $conn->query("SELECT id, ten_loai FROM product_categories");
$next_id_result = $conn->query("SELECT AUTO_INCREMENT FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products'");
$next_id = $next_id_result->fetch_assoc()['AUTO_INCREMENT'];

/* TỒN KHO */
$low_stock_result = $conn->query("SELECT p.*, c.ten_loai FROM products p JOIN product_categories c ON p.loai_sp = c.id WHERE p.so_luong < 10 ORDER BY p.so_luong ASC");
$low_stock_count = $low_stock_result->num_rows;

$high_stock_result = $conn->query("SELECT p.*, c.ten_loai FROM products p JOIN product_categories c ON p.loai_sp = c.id WHERE p.so_luong > 100 ORDER BY p.so_luong DESC");
$high_stock_count = $high_stock_result->num_rows;
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sản phẩm</title>
    <style>
        :root {
            --gold: #D4AF37; --black: #111111; --white: #FFFFFF; --smoke: #F4F5F7; --gray: #666666;
            --transition: all 0.4s cubic-bezier(0.2, 1, 0.3, 1);
            --sidebar-width: 70px;
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f5f6fa; margin: 0; padding-left: var(--sidebar-width); transition: var(--transition); }
        body.expanded-padding { padding-left: 250px; }
        #main-wrapper { padding: 30px; }
        .table-container { background: var(--white); border-radius: 15px; padding: 30px; box-shadow: 0 5px 20px rgba(0,0,0,0.03); margin-bottom: 25px; }
        .table-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        h3 { font-size: 25px; margin: 0; }
        table { width: 100%; border-collapse: collapse; }
        th { padding: 12px; text-align: left; font-size: 11px; text-transform: uppercase; color: var(--gray); border-bottom: 2px solid #eee; }
        td { padding: 12px; border-bottom: 1px solid #f1f1f1; font-size: 13px; }
        tr:hover { background: #fafafa; }
        .prod-img { width: 50px; height: 50px; border-radius: 8px; object-fit: cover; background: var(--smoke); }
        .btn { padding: 7px 16px; border-radius: 6px; border: none; font-size: 13px; font-weight: 600; cursor: pointer; transition: 0.25s; }
        .btn-filter { background: #111; color: #fff; }
        .btn-reset { background: none; color: #888; text-decoration: none; font-size: 13px; }
        .btn-add { background: linear-gradient(135deg,#D4AF37,#b8962e); color: #fff; }
        .btn-edit { background: #3498db; color: #fff; }
        .btn-delete { background: #e74c3c; color: #fff; }
        .modal { display: none; position: fixed; z-index: 1001; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); justify-content: center; align-items: center; }
        .modal-content { background: #fff; padding: 35px; width: 750px; border-radius: 15px; animation: slideUp 0.3s ease; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        input, select, textarea { padding: 10px; border: 1px solid #ddd; border-radius: 8px; width: 100%; box-sizing: border-box; }
        @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .close { font-size: 22px; cursor: pointer; color: #999; }
    </style>
</head>
<body>

    <?php include 'Aside.php'; ?>

    <div id="main-wrapper">
        <div class="table-container">
            <div style="background:#d1ecf1; border-left:5px solid #3498db; padding:15px; border-radius:8px; display:flex; justify-content:space-between; align-items:center;">
                <div><strong>📦 Tồn kho cao</strong><br>Có <b><?= $high_stock_count ?></b> sản phẩm tồn trên 100</div>
                <button onclick="toggleHighStock()" class="btn" style="background:#3498db; color:white;">Xem danh sách</button>
            </div>
            <div id="highStockTable" style="display:none; margin-top:15px;">
                <table>
                    <thead><tr><th>Mã SP</th><th>Ảnh</th><th>Tên</th><th>Loại</th><th>Số lượng</th></tr></thead>
                    <tbody>
                        <?php $high_stock_result->data_seek(0); while($row = $high_stock_result->fetch_assoc()): ?>
                        <tr><td><?= $row['ma_sp'] ?></td><td><img src="<?= $row['hinh_anh'] ?>" class="prod-img"></td><td><?= $row['ten_sp'] ?></td><td><?= $row['ten_loai'] ?></td><td style="color:#3498db; font-weight:bold;"><?= $row['so_luong'] ?></td></tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="table-container">
            <div style="background:#fff3cd; border-left:5px solid #D4AF37; padding:15px; border-radius:8px; display:flex; justify-content:space-between; align-items:center;">
                <div><strong>⚠ Cảnh báo tồn kho thấp dưới 10</strong><br>Có <b><?= $low_stock_count ?></b> sản phẩm sắp hết hàng</div>
                <button onclick="toggleLowStock()" class="btn" style="background:var(--gold); color:white;">Xem danh sách</button>
            </div>
            <div id="lowStockTable" style="display:none; margin-top:15px;">
                <table>
                    <thead><tr><th>Mã SP</th><th>Ảnh</th><th>Tên</th><th>Loại</th><th>Số lượng</th></tr></thead>
                    <tbody>
                        <?php $low_stock_result->data_seek(0); while($row = $low_stock_result->fetch_assoc()): ?>
                        <tr><td><?= $row['ma_sp'] ?></td><td><img src="<?= $row['hinh_anh'] ?>" class="prod-img"></td><td><?= $row['ten_sp'] ?></td><td><?= $row['ten_loai'] ?></td><td style="color:red; font-weight:bold;"><?= $row['so_luong'] ?></td></tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="table-container">
            <div class="table-header">
                <h3>Danh sách sản phẩm</h3>
                <form method="GET" style="display:flex; gap:10px; align-items:center;">
                    <input type="text" name="search" placeholder="🔎 Tìm mã, tên, giá, size..." value="<?= htmlspecialchars($search) ?>" style="width:260px;">
                    <select name="sort" style="width:160px;">
                        <option value="">-- Sắp xếp --</option>
                        <option value="ma_sp_asc" <?= $sort=='ma_sp_asc'?'selected':'' ?>>Mã SP A → Z</option>
                        <option value="ma_sp_desc" <?= $sort=='ma_sp_desc'?'selected':'' ?>>Mã SP Z → A</option>
                        <option value="price_asc" <?= $sort=='price_asc'?'selected':'' ?>>Giá thấp → cao</option>
                        <option value="price_desc" <?= $sort=='price_desc'?'selected':'' ?>>Giá cao → thấp</option>
                    </select>
                    <button class="btn btn-filter">Lọc</button>
                    <a href="Admin_products.php" class="btn-reset">Reset</a>
                </form>
                <button class="btn btn-add" onclick="openModal()">+ Thêm sản phẩm</button>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Mã SP</th><th>Ảnh</th><th>Tên</th><th>Loại</th><th>Màu</th><th>Size</th><th>Giá</th><th>Số lượng</th><th>Barcode</th><th>Nhà SX</th><th>Mô tả</th><th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['ma_sp'] ?></td>
                        <td><img src="<?= $row['hinh_anh']?$row['hinh_anh']:'img/no-img.png' ?>" class="prod-img"></td>
                        <td><?= $row['ten_sp'] ?></td>
                        <td><?= $row['ten_loai'] ?></td>
                        <td><?= $row['mau_sac'] ?></td>
                        <td><?= $row['size'] ?></td>
                        <td><?= number_format($row['gia_ban']) ?>₫</td>
                        <td><?= $row['so_luong'] ?></td>
                        <td><?= $row['ma_vach'] ?></td>
                        <td><?= $row['ten_nsx'] ?></td>
                        <td><?= $row['mo_ta'] ?></td>
                        <td>
                            <button class="btn btn-edit" onclick='editProduct(<?= json_encode($row, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>Sửa</button>
                            <form method="POST" style="display:inline;" onsubmit="return confirm('Xóa sản phẩm này?')">
                                <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                                <button class="btn btn-delete">Xóa</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="productModal" class="modal">
        <div class="modal-content">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                <h3 id="modalTitle">Thêm sản phẩm</h3>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" id="id">
                <div class="form-grid">
                    <input id="show_id" placeholder="ID" disabled>
                    <input name="ma_sp" id="ma_sp" placeholder="Mã SP" required>
                    <input name="ten_sp" id="ten_sp" placeholder="Tên SP" required>
                    <select name="loai_sp" id="loai_sp" required>
                        <option value="">-- Loại sản phẩm --</option>
                        <?php $loai_result->data_seek(0); while($loai = $loai_result->fetch_assoc()): ?>
                        <option value="<?= $loai['id'] ?>"><?= $loai['ten_loai'] ?></option>
                        <?php endwhile; ?>
                    </select>
                    <select name="ma_nsx" id="ma_nsx">
                        <option value="">-- Nhà sản xuất --</option>
                        <?php $nsx_result->data_seek(0); while($nsx = $nsx_result->fetch_assoc()): ?>
                        <option value="<?= $nsx['id'] ?>"><?= $nsx['ten_nsx'] ?></option>
                        <?php endwhile; ?>
                    </select>
                    <input name="mau_sac" id="mau_sac" placeholder="Màu">
                    <input name="size" id="size" placeholder="Size">
                    <input name="gia_ban" id="gia_ban" placeholder="Giá">
                    <input name="so_luong" id="so_luong" placeholder="Số lượng">
                    <input name="ma_vach" id="ma_vach" placeholder="Barcode">
                    <input type="file" name="hinh_anh" id="hinh_anh">
                    <div style="grid-column: span 2; display:flex; align-items:center; gap:10px;">
                        <img id="preview_img" style="width:60px; height:60px; border-radius:6px; display:none; object-fit:cover;">
                        <input name="current_img" id="current_img" placeholder="Link ảnh hiện tại" readonly>
                    </div>
                </div>
                <textarea name="mo_ta" id="mo_ta" placeholder="Mô tả" style="margin-top:15px; height:80px;"></textarea>
                <button type="submit" name="save_product" class="btn-save btn" style="width:100%; margin-top:20px; background:var(--gold); color:white;">Lưu sản phẩm</button>
            </form>
        </div>
    </div>

    <script>
        function toggleLowStock() { var t = document.getElementById("lowStockTable"); t.style.display = t.style.display === "none" ? "block" : "none"; }
        function toggleHighStock() { var t = document.getElementById("highStockTable"); t.style.display = t.style.display === "none" ? "block" : "none"; }
        function openModal() {
            document.getElementById("modalTitle").innerText = "Thêm sản phẩm";
            document.querySelector("#productModal form").reset();
            document.getElementById("id").value = "";
            document.getElementById("show_id").value = "<?= $next_id ?>";
            document.getElementById("preview_img").style.display = "none";
            document.getElementById("productModal").style.display = "flex";
        }
        function closeModal() { document.getElementById("productModal").style.display = "none"; }
        function editProduct(data) {
            document.getElementById("modalTitle").innerText = "Sửa sản phẩm";
            document.getElementById("id").value = data.id;
            document.getElementById("show_id").value = data.id;
            document.getElementById("ma_sp").value = data.ma_sp;
            document.getElementById("ten_sp").value = data.ten_sp;
            document.getElementById("loai_sp").value = data.loai_sp;
            document.getElementById("mau_sac").value = data.mau_sac;
            document.getElementById("size").value = data.size;
            document.getElementById("gia_ban").value = data.gia_ban;
            document.getElementById("so_luong").value = data.so_luong;
            document.getElementById("ma_vach").value = data.ma_vach;
            document.getElementById("mo_ta").value = data.mo_ta;
            document.getElementById("ma_nsx").value = data.ma_nsx;
            if(data.hinh_anh) {
                let img = document.getElementById("preview_img");
                img.src = data.hinh_anh; img.style.display = "block";
                document.getElementById("current_img").value = data.hinh_anh;
            } else {
                document.getElementById("preview_img").style.display = "none";
                document.getElementById("current_img").value = "";
            }
            document.getElementById("productModal").style.display = "flex";
        }
    </script>
</body>
</html>