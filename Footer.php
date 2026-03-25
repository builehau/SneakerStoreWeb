<style>
    /* --- FOOTER GENERAL STYLE --- */
    footer {
        background-color: var(--white);
        border-top: 1px solid var(--smoke);
        padding-top: 80px;
        margin-top: 50px; /* Tạo khoảng cách với nội dung phía trên */
    }

    .footer-top {
        display: grid;
        grid-template-columns: repeat(4, 1fr); /* 4 cột chuẩn */
        gap: 40px;
        margin-bottom: 60px;
    }

    .footer-col h4 {
        font-family: 'Playfair Display', serif;
        font-size: 18px;
        margin-bottom: 25px;
        letter-spacing: 1px;
        color: var(--black);
        text-transform: uppercase;
    }

    /* 1. CỘT THƯƠNG HIỆU */
    .footer-logo img {
        height: 50px;
        margin-bottom: 20px;
        transition: 0.3s;
    }
    .footer-logo:hover img {
        filter: brightness(1.2) sepia(1) hue-rotate(-15deg) saturate(3); /* Hiệu ứng đổi màu gold nhẹ */
    }
    .shop-name { font-weight: 800; font-size: 20px; }
    .shop-name span { color: var(--gold); }
    .footer-desc {
        color: var(--gray);
        font-size: 14px;
        line-height: 1.8;
        margin-top: 15px;
    }

    /* 2 & 3. LIÊN KẾT & HỖ TRỢ */
    .footer-list { list-style: none; }
    .footer-list li { margin-bottom: 12px; }
    .footer-list a {
        text-decoration: none;
        color: var(--black);
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: 0.3s ease; /* Transition mượt */
    }
    .footer-list a i { color: var(--gray); font-size: 12px; transition: 0.3s; }
    .footer-list a:hover {
        color: var(--gold);
        transform: translateX(8px); /* Trượt nhẹ sang phải */
    }
    .footer-list a:hover i { color: var(--gold); }

    /* 4. LIÊN HỆ & MẠNG XÃ HỘI */
    .contact-info-footer { font-size: 14px; color: var(--gray); line-height: 1.6; }
    .contact-info-footer div { display: flex; align-items: center; gap: 15px; margin-bottom: 15px; }
    .social-icons { display: flex; gap: 15px; margin-top: 25px; }
    .social-btn {
        width: 40px;
        height: 40px;
        background: var(--smoke); /* Nền xám nhạt */
        border-radius: 50%; /* Hình tròn */
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--black);
        text-decoration: none;
        transition: 0.4s;
    }
    .social-btn:hover {
        background: var(--gold); /* Nền gold */
        color: var(--white); /* Icon trắng */
        transform: translateY(-5px);
    }

    /* FOOTER BOTTOM */
    .footer-bottom {
        background: #f9f9f9; /* Xám rất nhạt */
        border-top: 1px solid var(--gold); /* Viền gold mảnh */
        padding: 30px 0;
        text-align: center;
    }
    .footer-bottom p {
        color: var(--gray); /* Xám đậm */
        font-size: 13px;
        letter-spacing: 0.5px;
    }

    /* RESPONSIVE */
    @media (max-width: 1024px) {
        .footer-top { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 600px) {
        .footer-top { grid-template-columns: 1fr; text-align: center; }
        .footer-list a { justify-content: center; }
        .social-icons { justify-content: center; }
    }
</style>

<footer>
    <div class="container footer-top">
        <div class="footer-col">
            <div class="footer-logo">
                <img src="img/logo.png" alt="Luxury Shoes">
            </div>
            <p class="shop-name">LUXURY <span>SHOES</span></p>
            <p style="font-style: italic; color: var(--gold); margin-top: 5px; font-size: 12px;">“Luxury Shoes – Define Your Class”</p>
            <p class="footer-desc">Mang đến trải nghiệm mua sắm giày cao cấp với dịch vụ chăm sóc tận tâm và chất lượng hàng đầu thế giới.</p>
        </div>

        <div class="footer-col">
            <h4>Liên Kết Nhanh</h4>
            <ul class="footer-list">
                <li><a href="Home.php"><i class="fas fa-chevron-right"></i> Trang chủ</a></li>
                <li><a href="Products.php"><i class="fas fa-chevron-right"></i> Sản phẩm</a></li>
                <li><a href="Cart.php"><i class="fas fa-chevron-right"></i> Giỏ hàng</a></li>
                <li><a href="Contact.php"><i class="fas fa-chevron-right"></i> Liên hệ</a></li>
                <li><a href="Login.php"><i class="fas fa-chevron-right"></i> Đăng nhập</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Hỗ Trợ Khách Hàng</h4>
            <ul class="footer-list">
                <li><a href="Policy.php#return-policy"><i class="fas fa-sync-alt"></i> Chính sách đổi trả</a></li>
                <li><a href="#"><i class="fas fa-shopping-cart"></i> Hướng dẫn mua hàng</a></li>
                <li><a href="Checkout.php"><i class="fas fa-credit-card"></i> Thanh toán</a></li>
                <li><a href="#"><i class="fas fa-shield-alt"></i> Bảo hành sản phẩm</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Thông Tin Liên Hệ</h4>
            <div class="contact-info-footer">
                <div><i class="fas fa-map-marker-alt" style="color: var(--gold);"></i> 123 Lê Lợi, Quận 1, TP.HCM</div>
                <div><i class="fas fa-phone-alt" style="color: var(--gold);"></i> 1900 123 456</div>
                <div><i class="fas fa-envelope" style="color: var(--gold);"></i> support@luxuryshoes.com</div>
            </div>
            <div class="social-icons">
                <a href="#" class="social-btn"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="social-btn"><i class="fab fa-instagram"></i></a>
                <a href="#" class="social-btn"><i class="fab fa-twitter"></i></a>
                <a href="#" class="social-btn"><i class="fab fa-youtube"></i></a>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container">
            <p>© 2026 Luxury Shoes. All rights reserved.</p>
            <p style="margin-top: 10px; font-size: 11px;">Thiết kế bởi sinh viên – Đồ án môn Lập trình PHP</p>
        </div>
    </div>
</footer>

<script>
    // Hiệu ứng Fade-in khi cuộn tới footer
    window.addEventListener('scroll', function() {
        const footer = document.querySelector('footer');
        const scrollPos = window.scrollY + window.innerHeight;
        if (scrollPos > footer.offsetTop + 100) {
            footer.style.opacity = '1';
            footer.style.transform = 'translateY(0)';
        }
    });
</script>