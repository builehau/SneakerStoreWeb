<?php
session_start();
require_once 'connect.php';

// if (!isset($_SESSION['user_id'])) {
//     header("Location: Login.php");
//     exit();
// }

$sql = "
SELECT p.*, pc.ten_loai
FROM products p
JOIN product_categories pc ON p.loai_sp = pc.id
ORDER BY pc.id
";
$result = $conn->query($sql);

$collections = [];
while($row = $result->fetch_assoc()){
    $collections[$row['ten_loai']][] = $row;
}

$brand = isset($_GET['brand']) ? intval($_GET['brand']) : 0;

if($brand > 0){
    $sql = "SELECT p.*, m.ten_nsx 
            FROM products p
            JOIN manufacturers m ON p.ma_nsx = m.id
            WHERE p.ma_nsx = $brand";
}else{
    $sql = "SELECT p.*, m.ten_nsx 
            FROM products p
            JOIN manufacturers m ON p.ma_nsx = m.id";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>BỘ SƯU TẬP</title>
<link rel="stylesheet" href="collections.css">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<style>
    *{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

:root{
    --bg:#F7F8FA;
    --text-primary:#1C1C1C;
    --text-secondary:#6F6F6F;
    --text-light:#A0A0A0;
}

body{
    background:var(--bg);
    font-family:'Inter', sans-serif;
    color:var(--text-primary);
    -webkit-font-smoothing: antialiased;
}

/* Bỏ gạch chân link */
a{
    text-decoration:none;
    color:inherit;
}


/* =============================
   HERO
============================= */
.lookbook-hero{
    height:85vh;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    text-align:center;
    padding:0 20px;
}

.lookbook-hero h1{
    font-family:'Playfair Display', serif;
    font-size:68px;
    font-weight:500;
    letter-spacing:3px;
    margin-bottom:18px;
}

.lookbook-hero p{
    font-size:16px;
    color:var(--text-secondary);
    letter-spacing:1px;
}


/* =============================
   SECTION
============================= */
.lookbook-section{
    display:flex;
    justify-content:space-between;
    padding:140px 12%;
    gap:100px;
}


/* =============================
   LEFT SIDE
============================= */
.section-left{
    flex:1.2;
}

.section-left h2{
    font-family:'Playfair Display', serif;
    font-size:38px;
    font-weight:500;
    margin-bottom:30px;
    letter-spacing:1px;
}

.section-left .desc{
    font-size:15px;
    line-height:1.8;
    color:var(--text-secondary);
    margin-bottom:50px;
    max-width:420px;
}


/* =============================
   MAIN PRODUCT
============================= */
.main-product{
    display:block;
}

.main-product img{
    width:100%;
    height:520px;
    object-fit:cover;
    border-radius:22px;
    transition:0.6s ease;
    box-shadow:0 30px 60px rgba(0,0,0,0.06);
}

.main-product:hover img{
    transform:scale(1.03);
}

.info{
    margin-top:24px;
}

.info h3{
    font-size:18px;
    font-weight:500;
    margin-bottom:6px;
    transition:0.3s;
}

.info span{
    font-size:14px;
    color:var(--text-secondary);
}

.main-product:hover .info h3{
    color:#000;
}


/* =============================
   RIGHT SIDE
============================= */
.section-right{
    flex:1;
    display:flex;
    flex-direction:column;
    gap:50px;
}

.sub-product img{
    width:100%;
    height:230px;
    object-fit:cover;
    border-radius:22px;
    transition:0.5s ease;
    box-shadow:0 20px 45px rgba(0,0,0,0.05);
}

.sub-product:hover img{
    transform:scale(1.04);
}

.mini-info{
    margin-top:14px;
}

.mini-info h4{
    font-size:15px;
    font-weight:500;
    transition:0.3s;
}

.sub-product:hover .mini-info h4{
    color:#000;
}


/* =============================
   RESPONSIVE
============================= */
@media(max-width:1024px){
    .lookbook-section{
        flex-direction:column;
        gap:80px;
        padding:120px 8%;
    }

    .main-product img{
        height:420px;
    }
}

@media(max-width:600px){
    .lookbook-hero h1{
        font-size:42px;
    }

    .section-left h2{
        font-size:28px;
    }

    .main-product img{
        height:350px;
    }

    .sub-product img{
        height:200px;
    }
}

</style>
<body>
 <?php include 'Header.php'; ?>
<div class="lookbook-hero">
    <h1>NEW SEASON</h1>
    <p>Minimal. Clean. Elevated.</p>
</div>

<?php foreach($collections as $name => $products): 

    // Map ID cố định
    $sectionId = "";

    if(stripos($name, "low") !== false){
        $sectionId = "low-top-series";
    }
    elseif(stripos($name, "slip") !== false){
        $sectionId = "slip-on-style";
    }
    elseif(stripos($name, "high") !== false){
        $sectionId = "high-top-legend";
    }
    elseif(stripos($name, "mid") !== false){
        $sectionId = "mid-top-style";
    }
    elseif(stripos($name, "chunky") !== false){
        $sectionId = "chunky-style";
    }
    elseif(stripos($name, "canvas") !== false){
        $sectionId = "canvas-style";
    }
    elseif(stripos($name, "running") !== false){
        $sectionId = "running-style";
    }
    else{
        $sectionId = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $name)));
    }
?>

<section class="lookbook-section" id="<?= $sectionId ?>">

    <div class="section-left">
        <h2><?= strtoupper($name) ?></h2>
        <p class="desc">
            Discover refined silhouettes and performance details crafted for modern movement.
        </p>

       <?php if(isset($products[0])): ?>
<a href="Product-Detail.php?id=<?= $products[0]['id'] ?>" class="main-product">

<img src="<?= !empty($products[0]['hinh_anh']) ? $products[0]['hinh_anh'] : 'images/default.jpg' ?>">

<div class="info">
<h3><?= $products[0]['ten_sp'] ?></h3>
<span><?= number_format($products[0]['gia_ban']) ?> đ</span>
</div>

</a>
<?php endif; ?>
    </div>

    <div class="section-right">
       <?php foreach(array_slice($products,1,3) as $p): ?>

<a href="Product-Detail.php?id=<?= $p['id'] ?>" class="sub-product">

<img src="<?= !empty($p['hinh_anh']) ? $p['hinh_anh'] : 'images/default.jpg' ?>">

<div class="mini-info">
<h4><?= $p['ten_sp'] ?></h4>
</div>

</a>

<?php endforeach; ?>
    </div>

</section>

<?php endforeach; ?>
<script>
window.addEventListener("load", function () {
    if (window.location.hash) {
        const target = document.querySelector(window.location.hash);
        if (target) {
            setTimeout(() => {
                target.scrollIntoView({ behavior: "smooth", block: "start" });
            }, 200);
        }
    }
});
</script>

</script>

</body>
</html>