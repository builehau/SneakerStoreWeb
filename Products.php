 <?php
    session_start();
    require_once 'connect.php';
    $sql = "SELECT p.*, pc.ten_loai, m.ten_nsx
        FROM products p
        JOIN product_categories pc ON p.loai_sp = pc.id
        JOIN manufacturers m ON p.ma_nsx = m.id
        WHERE 1=1";

    /* ========================
    LẤY THÔNG TIN ĐỂ ACTIVE MENU
    ======================== */
    // Kiểm tra xem có đang lọc theo category đơn lẻ nào không
    $active_cat = 0;
    if (!empty($_GET['category']) && count($_GET['category']) == 1) {
        $active_cat = intval($_GET['category'][0]);
    }

    /* ========================
   LỌC THEO LOẠI (MULTI)
======================== */
    if (!empty($_GET['category'])) {
        $categories = array_map('intval', $_GET['category']);
        $categoryList = implode(',', $categories);
        $sql .= " AND p.loai_sp IN ($categoryList)";
    }

    /* ========================
   LỌC THEO BRAND (MULTI)
======================== */
    if (!empty($_GET['brand'])) {
        $brands = array_map('intval', $_GET['brand']);
        $brandList = implode(',', $brands);
        $sql .= " AND p.ma_nsx IN ($brandList)";
    }

    /* ========================
   LỌC THEO MÀU (MULTI)
======================== */
    if (!empty($_GET['color'])) {
        $colors = array_map([$conn, 'real_escape_string'], $_GET['color']);
        $colorList = "'" . implode("','", $colors) . "'";
        $sql .= " AND p.mau_sac IN ($colorList)";
    }

    /* ========================
   TÌM KIẾM
======================== */
    if (!empty($_GET['search'])) {
        $search = $conn->real_escape_string($_GET['search']);
        $sql .= " AND (p.ten_sp LIKE '%$search%' 
                   OR m.ten_nsx LIKE '%$search%')";
    }

    /* ========================
   SẮP XẾP
======================== */
    if (isset($_GET['sort']) && $_GET['sort'] == 'low') {
        $sql .= " ORDER BY p.gia_ban ASC";
    } elseif (isset($_GET['sort']) && $_GET['sort'] == 'high') {
        $sql .= " ORDER BY p.gia_ban DESC";
   } else {
    $sql .= " ORDER BY p.id ASC";
}

/* ========================
   THỰC THI QUERY
======================== */
$result = $conn->query($sql);

if (!$result) {
    die("Lỗi SQL: " . $conn->error);
}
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

    <main class="container product-main-layout">
        <aside class="sidebar-filter">
            <form method="GET" id="filterForm">
                <h1 class="sidebar-title">Shoes</h1>

                <div class="filter-section">
                    <h4>TÌM KIẾM</h4>
                    <input type="text" name="search"
                        value="<?php echo $_GET['search'] ?? ''; ?>"
                        placeholder="Nhập tên sản phẩm...">

                    <button type="submit">Tìm</button>
                </div>

                <div class="filter-section">
                    <h4>MỨC GIÁ</h4>
                    <select name="sort" onchange="document.getElementById('filterForm').submit()">
                        <option value="">Mặc định</option>
                        <option value="low" <?php if (($_GET['sort'] ?? '') == 'low') echo 'selected'; ?>>
                            Giá thấp đến cao
                        </option>
                        <option value="high" <?php if (($_GET['sort'] ?? '') == 'high') echo 'selected'; ?>>
                            Giá cao đến thấp
                        </option>
                    </select>
                </div>
                <div class="filter-section">
                    <ul class="category-list">
                        <li><a href="Products.php" class="<?php echo ($active_cat == 0) ? 'active' : ''; ?>">Tất cả sản phẩm</a></li>
                        <li><a href="Products.php?category[]=5" class="<?php echo ($active_cat == 5) ? 'active' : ''; ?>">Giày Chunky Sneaker</a></li>
                        <li><a href="Products.php?category[]=6" class="<?php echo ($active_cat == 6) ? 'active' : ''; ?>">Giày Canvas Sneaker</a></li>
                        <li><a href="Products.php?category[]=7" class="<?php echo ($active_cat == 7) ? 'active' : ''; ?>">Giày Running/Lifestyle</a></li>
                    </ul>
                </div>

                <div class="filter-section">
                    <h4>CHIỀU CAO CỔ</h4>
                    <div class="checkbox-group">

                        <label>
                            <input type="checkbox" name="category[]" value="1"
                                onchange="document.getElementById('filterForm').submit()"
                                <?php if (!empty($_GET['category']) && in_array(1, $_GET['category'])) echo 'checked'; ?>>
                            High-Top
                        </label>

                        <label>
                            <input type="checkbox" name="category[]" value="2"
                                onchange="document.getElementById('filterForm').submit()"
                                <?php if (!empty($_GET['category']) && in_array(2, $_GET['category'])) echo 'checked'; ?>>
                            Mid-Top
                        </label>

                        <label>
                            <input type="checkbox" name="category[]" value="3"
                                onchange="document.getElementById('filterForm').submit()"
                                <?php if (!empty($_GET['category']) && in_array(3, $_GET['category'])) echo 'checked'; ?>>
                            Low-Top
                        </label>

                        <label>
                            <input type="checkbox" name="category[]" value="4"
                                onchange="document.getElementById('filterForm').submit()"
                                <?php if (!empty($_GET['category']) && in_array(4, $_GET['category'])) echo 'checked'; ?>>
                            Slip-on
                        </label>
                    </div>
                </div>


                <div class="filter-section">
                    <h4>THƯƠNG HIỆU</h4>
                    <div class="checkbox-group">
                        <label>
                            <input type="checkbox" name="brand[]" value="1"
                                onchange="document.getElementById('filterForm').submit()"
                                <?php if (!empty($_GET['brand']) && in_array(1, $_GET['brand'])) echo 'checked'; ?>>
                            Nike
                        </label>

                        <label>
                            <input type="checkbox" name="brand[]" value="2"
                                onchange="document.getElementById('filterForm').submit()"
                                <?php if (!empty($_GET['brand']) && in_array(2, $_GET['brand'])) echo 'checked'; ?>>
                            Adidas
                        </label>

                        <label>
                            <input type="checkbox" name="brand[]" value="3"
                                onchange="document.getElementById('filterForm').submit()"
                                <?php if (!empty($_GET['brand']) && in_array(3, $_GET['brand'])) echo 'checked'; ?>>
                            Puma
                        </label>

                        <label>
                            <input type="checkbox" name="brand[]" value="4"
                                onchange="document.getElementById('filterForm').submit()"
                                <?php if (!empty($_GET['brand']) && in_array(4, $_GET['brand'])) echo 'checked'; ?>>
                            Vans
                        </label>

                        <label>
                            <input type="checkbox" name="brand[]" value="5"
                                onchange="document.getElementById('filterForm').submit()"
                                <?php if (!empty($_GET['brand']) && in_array(5, $_GET['brand'])) echo 'checked'; ?>>
                            MLB
                        </label>

                        <label>
                            <input type="checkbox" name="brand[]" value="6"
                                onchange="document.getElementById('filterForm').submit()"
                                <?php if (!empty($_GET['brand']) && in_array(6, $_GET['brand'])) echo 'checked'; ?>>
                            Gucci
                        </label>

                        <label>
                            <input type="checkbox" name="brand[]" value="7"
                                onchange="document.getElementById('filterForm').submit()"
                                <?php if (!empty($_GET['brand']) && in_array(7, $_GET['brand'])) echo 'checked'; ?>>
                            Louis Vuitton
                        </label>

                        <label>
                            <input type="checkbox" name="brand[]" value="8"
                                onchange="document.getElementById('filterForm').submit()"
                                <?php if (!empty($_GET['brand']) && in_array(8, $_GET['brand'])) echo 'checked'; ?>>
                            Balenciaga
                        </label>

                        <label>
                            <input type="checkbox" name="brand[]" value="9"
                                onchange="document.getElementById('filterForm').submit()"
                                <?php if (!empty($_GET['brand']) && in_array(9, $_GET['brand'])) echo 'checked'; ?>>
                            Biti's
                        </label>

                        <label>
                            <input type="checkbox" name="brand[]" value="10"
                                onchange="document.getElementById('filterForm').submit()"
                                <?php if (!empty($_GET['brand']) && in_array(10, $_GET['brand'])) echo 'checked'; ?>>
                            Ananas
                        </label>

                        <label>
                            <input type="checkbox" name="brand[]" value="11"
                                onchange="document.getElementById('filterForm').submit()"
                                <?php if (!empty($_GET['brand']) && in_array(11, $_GET['brand'])) echo 'checked'; ?>>
                            Shondo
                        </label>
                    </div>
                </div>



                <div class="filter-section">
                    <h4>BẢNG MÀU</h4>
                    <div class="color-grid">
                        <label>
                            <input type="checkbox" name="color[]" value="Trắng"
                                onchange="document.getElementById('filterForm').submit()"
                                <?php if (!empty($_GET['color']) && in_array('Trắng', $_GET['color'])) echo 'checked'; ?>>
                            Trắng
                        </label>

                        <label>
                            <input type="checkbox" name="color[]" value="Xám"
                                onchange="document.getElementById('filterForm').submit()"
                                <?php if (!empty($_GET['color']) && in_array('Xám', $_GET['color'])) echo 'checked'; ?>>
                            Xám
                        </label>
                        <label>
                            <input type="checkbox" name="color[]" value="Đen"
                                onchange="document.getElementById('filterForm').submit()"
                                <?php if (!empty($_GET['color']) && in_array('Đen', $_GET['color'])) echo 'checked'; ?>>
                            Đen
                        </label>
                    </div>
                </div>
            </form>
        </aside>

        <section class="product-content">
            <div id="product-grid" class="product-grid-main">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="product-card">
                        <div class="product-img">
                           <img src="<?php echo $row['hinh_anh']; ?>" 
     alt="<?php echo $row['ten_sp']; ?>">
                            <div class="product-hover">
                                <a href="Product-Detail.php?id=<?php echo $row['id']; ?>" class="btn-view-link">
                                    <button class="btn-view">XEM CHI TIẾT</button>
                                </a>
                            </div>
                        </div>

                        <div class="product-info">
                            <a href="Product-Detail.php?id=<?php echo $row['id']; ?>" style="text-decoration: none; color: inherit;">
                                <h3><?php echo $row['ten_sp']; ?></h3>
                            </a>
                            <p class="price"><?php echo number_format($row['gia_ban']); ?>đ</p>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </section>
    </main>

    <?php include 'footer.php'; ?>

</body>

</html>