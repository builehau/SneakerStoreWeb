<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> H-Sneaker | Premium Footwear Experience</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<style>
    :root {
    --gold: #D4AF37;
    --black: #111111;
    --white: #FFFFFF;
    --smoke: #F4F5F7;
    --gray: #666666;
    --transition: all 0.5s cubic-bezier(0.2, 1, 0.3, 1);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    color: var(--black);
    overflow-x: hidden;
}

.container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 40px;
}

#main-header {
    height: 90px;
    display: flex;
    align-items: center;
    background: var(--white);
    border-bottom: 1px solid #f0f0f0;
    position: sticky;
    top: 0;
    z-index: 1000;
}

.hero-swiper {
    height: 90vh;
}

.hero-slide {
    background-size: cover;
    background-position: center;
    display: flex;
    align-items: center;
    position: relative;
}

.hero-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.35);
}

.hero-container {
    z-index: 10;
    width: 100%;
}

.hero-content {
    max-width: 700px;
    color: white;
}

.hero-content h4 {
    letter-spacing: 5px;
    font-weight: 300;
    margin-bottom: 20px;
}

.hero-content h1 {
    font-family: 'Playfair Display', serif;
    font-size: 72px;
    line-height: 1.1;
    margin-bottom: 30px;
}

.text-gold {
    color: var(--gold);
}

.btn-gold {
    display: inline-block;
    padding: 20px 45px;
    background: var(--gold);
    color: white;
    text-decoration: none;
    font-weight: bold;
    transition: var(--transition);
    border: 1px solid var(--gold);
}

.btn-gold:hover {
    background: transparent;
    color: white;
    border-color: white;
}

.section {
    padding: 100px 0;
}

.flex-header-center {
    text-align: center;
    margin-bottom: 50px;
}

.section-title-center {
    font-size: 38px;
    margin-bottom: 15px;
    text-align: center;
}

.view-all {
    color: var(--gold);
    text-decoration: none;
    font-weight: bold;
    border-bottom: 1px solid;
    display: inline-block;
}

.product-card {
    background: white;
    transition: var(--transition);
}

.product-img {
    position: relative;
    height: 400px;
    overflow: hidden;
    background: var(--smoke);
}

.product-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: var(--transition);
}

.badge {
    position: absolute;
    top: 15px;
    left: 15px;
    background: var(--black);
    color: var(--gold);
    padding: 5px 12px;
    font-size: 10px;
    font-weight: bold;
    z-index: 2;
}

.product-hover {
    position: absolute;
    bottom: -60px;
    left: 0;
    width: 100%;
    transition: var(--transition);
}

.btn-view {
    width: 100%;
    padding: 20px;
    background: var(--black);
    color: white;
    border: none;
    cursor: pointer;
    font-weight: bold;
}

.product-card:hover .product-img img {
    transform: scale(1.1);
}

.product-card:hover .product-hover {
    bottom: 0;
}

.product-info {
    padding: 20px 0;
    text-align: center;
}

.price .old {
    text-decoration: line-through;
    color: var(--gray);
    font-size: 14px;
}

.price .new {
    color: var(--gold);
    font-weight: bold;
    margin-left: 10px;
}

.story-block {
    display: flex;
    height: 80vh;
    overflow: hidden;
}

.story-block.reverse {
    flex-direction: row-reverse;
}

.story-image {
    width: 60%;
    height: 100%;
}

.story-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.story-content {
    width: 40%;
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 0 100px;
    background: var(--white);
}

.content-right {
    text-align: right;
    align-items: flex-end;
}

.content-left {
    text-align: left;
    align-items: flex-start;
}

.story-content span {
    color: var(--gold);
    letter-spacing: 5px;
    font-size: 12px;
    font-weight: bold;
}

.story-content h2 {
    font-family: 'Playfair Display', serif;
    font-size: 50px;
    margin: 25px 0;
}

.story-content p {
    color: var(--gray);
    font-size: 16px;
    margin-bottom: 40px;
    line-height: 1.8;
}

.btn-outline-dark {
    padding: 15px 40px;
    border: 1px solid var(--black);
    color: var(--black);
    text-decoration: none;
    font-weight: bold;
    width: fit-content;
    transition: var(--transition);
}

.btn-outline-dark:hover {
    background: var(--black);
    color: white;
}

.brand-logos {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 40px;
    font-weight: 800;
    color: #bbb;
    font-size: 22px;
}

.brand-logos span:hover {
    color: var(--gold);
    cursor: pointer;
    transform: scale(1.1);
    transition: 0.3s;
}

.brand-group {
    margin-bottom: 50px;
    text-align: center;
}

.brand-category {

    letter-spacing: 4px;
    color: var(--gray);
    margin-bottom: 25px;
    font-size: 15px;
    font-weight: 700;
}

.gold-text span {
    color: var(--gold);
}

.purpose-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
    margin-top: 40px;
}

.purpose-card {
    background: var(--white);
    transition: var(--transition);
    overflow: hidden;
}

.card-image {
    position: relative;
    height: 300px;
    overflow: hidden;
}

.card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.8s ease;
}

.card-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: 0.3s ease;
}

.btn-card {
    padding: 12px 25px;
    background: var(--gold);
    color: white;
    text-decoration: none;
    font-weight: bold;
    font-size: 13px;
    transform: translateY(20px);
    transition: 0.4s ease;
}

/* FEATURED GRID */
.featured-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 40px;
    margin-top: 50px;
}

.product-card {
    transition: 0.4s ease;
}

.product-card:hover {
    transform: translateY(-8px);
}

.product-img {
    height: 380px;
}

/* Custom Swiper Buttons Màu trắng cho nổi trên nền ảnh */
.swiper-button-next, .swiper-button-prev {
    color: white !important;
}
.swiper-pagination-bullet-active {
    background: var(--gold) !important;
}

@media (max-width: 1200px) {
    .featured-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 768px) {
    .featured-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 500px) {
    .featured-grid {
        grid-template-columns: 1fr;
    }
}

.purpose-card:hover .card-image img {
    transform: scale(1.1);
}

.purpose-card:hover .card-overlay {
    opacity: 1;
}

.purpose-card:hover .btn-card {
    transform: translateY(0);
}

.card-info {
    padding: 20px 0;
}

.card-info span {
    color: var(--gold);
    font-size: 11px;
    letter-spacing: 2px;
    font-weight: 700;
}

.card-info h3 {
    font-family: 'Playfair Display', serif;
    font-size: 22px;
    margin: 10px 0;
}

.card-info p {
    font-size: 14px;
    color: var(--gray);
    line-height: 1.5;
}

.section-subtitle {
    color: var(--gray);
    font-size: 16px;
    margin-top: 10px;
}

@media (max-width: 1024px) {
    .purpose-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 600px) {
    .purpose-grid {
        grid-template-columns: 1fr;
    }
}

footer {
    padding: 80px 0;
    background: var(--smoke);
    border-top: 1px solid #ddd;
}

.footer-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
}

.footer-social h4 {
    margin-bottom: 20px;
    letter-spacing: 2px;
}

.footer-social i {
    font-size: 24px;
    margin-right: 30px;
    cursor: pointer;
    transition: 0.3s;
}

.footer-social i:hover {
    color: var(--gold);
}

.fade-up {
    animation: fadeUp 1s ease forwards;
    opacity: 0;
}

@keyframes fadeUp {
    from {
        opacity: 0;
        transform: translateY(40px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@media (max-width: 1024px) {
    .story-block,
    .story-block.reverse {
        flex-direction: column;
        height: auto;
    }

    .story-image,
    .story-content {
        width: 100%;
    }

    .story-content {
        padding: 60px 40px;
        text-align: center;
        align-items: center;
    }

    .hero-content h1 {
        font-size: 40px;
    }

    .side-menu-content {
        width: 85%;
    }
}

</style>
<body>

    <?php include 'Header.php'; ?>
    <div class="swiper hero-swiper">
        <div class="swiper-wrapper">
            <div class="swiper-slide hero-slide" style="background-image: url('https://images.unsplash.com/photo-1552346154-21d32810aba3?auto=format&fit=crop&w=1600&q=80');">
                <div class="hero-overlay"></div>
                <div class="container hero-container">
                    <div class="hero-content">
                        <h4 class="fade-up">NEW ARRIVALS 2026</h4>
                        <h1 class="fade-up">CHỌN GIÀY CHUẨN <br><span class="text-gold">PHONG CÁCH</span></h1>
                        <a href="Collections.php" class="btn-gold fade-up">KHÁM PHÁ NGAY</a>
                    </div>
                </div>
            </div>
            <div class="swiper-slide hero-slide" style="background-image: url('https://images.unsplash.com/photo-1491553895911-0055eca6402d?auto=format&fit=crop&w=1600&q=80');">
                <div class="hero-overlay"></div>
                <div class="container hero-container">
                    <div class="hero-content">
                        <h4 class="fade-up">LIMITED EDITION</h4>
                        <h1 class="fade-up">BƯỚC ĐI CỦA <br><span class="text-gold">SỰ TỰ TIN</span></h1>
                        <a href="Collections.php" class="btn-gold fade-up">MUA BỘ SƯU TẬP</a>
                    </div>
                </div>
            </div>
            <div class="swiper-slide hero-slide" style="background-image: url('https://images.unsplash.com/photo-1549298916-b41d501d3772?auto=format&fit=crop&w=1600&q=80');">
                <div class="hero-overlay"></div>
                <div class="container hero-container">
                    <div class="hero-content">
                        <h4 class="fade-up">STREETWEAR CLASS</h4>
                        <h1 class="fade-up">ĐỊNH NGHĨA <br><span class="text-gold">ĐẲNG CẤP</span></h1>
                        <a href="Products.php" class="btn-gold fade-up">XEM CHI TIẾT</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>

    <section class="section container">
        <div class="flex-header-center"> 
            <h2 class="section-title-center">SẢN PHẨM NỔI BẬT</h2>
            <a href="Products.php" class="view-all">Xem tất cả <i class="fa-solid fa-arrow-right"></i></a>
        </div>
<div class="featured-grid">
    <?php for($i=1; $i<=4; $i++): ?>
    <div class="product-card">
        <div class="product-img">
            <span class="badge">LIMITED</span>
            <img src="https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=600" alt="Shoe">
            <div class="product-hover">
                <a href="ProductDetail.php?id=<?php echo $i; ?>" class="btn-view">
                    XEM CHI TIẾT
                </a>
            </div>
        </div>
        <div class="product-info">
            <h3>Premium Sneaker V<?php echo $i; ?></h3>
            <p class="price">
                <span class="old">6.000.000đ</span>
                <span class="new">4.500.000đ</span>
            </p>
        </div>
    </div>
    <?php endfor; ?>
</div>
    </section>

<section class="ankle-story">
        <div class="story-block">
            <div class="story-image"><img src="https://images.unsplash.com/photo-1579338559194-a162d19bf842?w=1000" alt="Low Top"></div>
            <div class="story-content content-right">
                <span>COLLECTION 2026</span>
                <h2>LOW-TOP SERIES</h2>
                <p>Gọn nhẹ, tối giản và cực kỳ linh hoạt. Dòng cổ thấp là lựa chọn hoàn hảo cho phong cách sống năng động nhưng vẫn giữ được nét tinh tế.</p>
                <a href="Collections.php#low-top-series" class="btn-outline-dark">
    KHÁM PHÁ THIẾT KẾ
</a>
            </div>
        </div>

        <div class="story-block reverse">
            <div class="story-image"><img src="https://media.gq.com/photos/58d96d95e6d6671ac09f3e40/16:9/w_2560%2Cc_limit/slip-ons-best-stuff-3x2.jpg" alt="Slip-on"></div>
            <div class="story-content content-left">
                <span>CONVENIENCE</span>
                <h2>SLIP-ON STYLE</h2>
                <p>Không có dây buộc, dễ mang và cực kỳ tiện lợi cho việc đi lại nhanh chóng. Sự lựa chọn hàng đầu cho những quý ông bận rộn yêu thích sự tối giản.</p>
               <a href="Collections.php#slip-on-style" class="btn-outline-dark">
    KHÁM PHÁ THIẾT KẾ
</a>
            </div>
        </div>

         <div class="story-block">
            <div class="story-image"><img src="https://www.gearpatrol.com/wp-content/uploads/sites/2/2023/03/best-high-top-sneakers-lead-6406540fe195d-jpg.webp" alt="High Top"></div>
            <div class="story-content content-right">
                <span>LEGENDARY</span>
                <h2>HIGH-TOP LEGEND</h2>
                <p>Biểu tượng của sức mạnh. Thiết kế cổ cao mang đậm chất Heritage, bảo vệ tối đa và khẳng định cái tôi mạnh mẽ của chủ nhân.</p>
                <a href="Collections.php#high-top-legend" class="btn-outline-dark">
    KHÁM PHÁ THIẾT KẾ
</a>
            </div>
        </div>

        <div class="story-block reverse">
            <div class="story-image"><img src="https://images.unsplash.com/photo-1556906781-9a412961c28c?w=1000" alt="Mid Top"></div>
            <div class="story-content content-left">
                <span>PERFORMANCE</span>
                <h2>MID-TOP STYLE</h2>
                <p>Sự cân bằng tuyệt vời giữa phong cách thời trang và sự bảo vệ mắt cá chân. Đưa cá tính của bạn lên một tầm cao mới.</p>
              <a href="Collections.php#mid-top-style" class="btn-outline-dark">
    KHÁM PHÁ THIẾT KẾ
</a>
            </div>
        </div>

       
    </section>

    <section class="section container">
        <h2 class="section-title-center">THƯƠNG HIỆU ĐỐI TÁC</h2>
        <div class="brand-container">
            <div class="brand-group">
                <h5 class="brand-category">QUỐC TẾ</h5>
                <div class="brand-logos">
                    <span>NIKE</span> 
                    <span>ADIDAS</span> 
                    <span>PUMA</span>
                     <span>VANS</span> 
                     <span>MLB</span>
                </div>
            </div>
            <div class="brand-group">
                <h5 class="brand-category">CAO CẤP</h5>
                <div class="brand-logos">
                    <span>GUCCI</span> <span>LV</span> <span>BALENCIAGA</span>
                </div>
            </div>
            <div class="brand-group">
                <h5 class="brand-category">VIỆT NAM</h5>
                <div class="brand-logos">
                    <span>BITI'S</span> <span>ANANAS</span> <span>SHONDO</span>
                </div>
            </div>
        </div>
    </section>

    <section class="section container">
    <div class="flex-header-center">
        <h2 class="section-title-center">KIỂU DÁNG & MỤC ĐÍCH</h2>
        <div class="gold-line"></div>
        <p class="section-subtitle">Định hình phong cách riêng qua từng dòng thiết kế đặc trưng</p>
    </div>

    <div class="purpose-grid">
        <div class="purpose-card">
            <div class="card-image">
                <img src="https://product.hstatic.net/200000642007/product/50ivs_3ashwd15n_1_2cc426a628f3403ab58c04d17a5fb87d_f59135ee58b649929afcad15b3ee69b6.jpg" alt="Chunky">
                <div class="card-overlay">
                    <a href="Collections.php#chunky-style" class="btn-card">KHÁM PHÁ</a>
                </div>
            </div>
            <div class="card-info">
                <span>BOLD STYLE</span>
                <h3>Chunky Sneaker</h3>
                <p>Đế dày, hầm hố, phong cách nổi bật (Ví dụ: MLB BigBall Chunky).</p>
            </div>
        </div>

        <div class="purpose-card">
            <div class="card-image">
                <img src="https://cdn.hstatic.net/products/1000230642/hsw010700trg__7__e38a834ab8c2462ca4f561746af8f674_large.jpg" alt="Running">
                <div class="card-overlay">
                    <a href="Collections.php#running-style" class="btn-card">KHÁM PHÁ</a>
                </div>
            </div>
            <div class="card-info">
                <span>PERFORMANCE</span>
                <h3>Running/Lifestyle</h3>
                <p>Đế êm ái, nhẹ, thoáng khí, tối ưu cho chạy bộ (Nike Air Max, Adidas Ultraboost).</p>
            </div>
        </div>

        <div class="purpose-card">
            <div class="card-image">
                <img src="https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?w=800" alt="Classic">
                <div class="card-overlay">
                    <a href="Collections.php#canvas-style" class="btn-card">KHÁM PHÁ</a>
                </div>
            </div>
            <div class="card-info">
                <span>TIMELESS</span>
                <h3>Canvas Sneaker</h3>
                <p>Thiết kế cơ bản, đa dụng (Converse Chuck Taylor, Vans Old Skool, AF1).</p>
            </div>
        </div>
    </div>
</section>

   <?php include 'Footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        // Khởi tạo Swiper cho Hero Section
        const swiper = new Swiper('.hero-swiper', {
            loop: true,
            speed: 1000,
            autoplay: {
                delay: 1500, // Ảnh tự động thay đổi sau 1.5 giây
                disableOnInteraction: false, // Tiếp tục chạy tự động sau khi user click
            },
            // Điều hướng nút bấm trái/phải
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            // Phân trang chấm tròn
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            // Hiệu ứng chuyển cảnh (tùy chọn fade cho sang trọng)
            effect: 'fade',
            fadeEffect: {
                crossFade: true
            }
        });
    </script>
</body>
</html>