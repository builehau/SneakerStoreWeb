
   
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">
<style>
    /* BỔ SUNG: Thiết lập Header cố định và hiệu ứng trượt */
    #main-header {
        position: fixed; 
        top: 0;
        left: 0;
        width: 100%;
        z-index: 1000;
        background: white; 
        transition: transform 0.4s ease-in-out; 
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    
    * { font-family: 'Playfair Display', serif; margin: 0; padding: 0; box-sizing: border-box; }

    .header-hidden {
        transform: translateY(-100%); 
    }

    /* --- GIỮ NGUYÊN STYLE CỦA BẠN --- */
    .header-content { display: flex; justify-content: space-between; align-items: center; width: 100%; padding: 0 5%; height: 90px; }
    
    .logo { display: flex; align-items: center; min-width: 200px; }
    .logo img { height: 50px; width: auto; display: block; transition: 0.3s; object-fit: contain; }
    .logo a { text-decoration: none; display: flex; align-items: center; }
    .logo:hover img { transform: scale(1.05); filter: brightness(1.1); }

    .desktop-nav { flex: 1; display: flex; justify-content: center; }
    .nav-links { display: flex; list-style: none; }
    .nav-links li { margin: 0 20px; }
    .nav-links a { 
        text-decoration: none; color: black; font-size: 13px; font-weight: 600; 
        letter-spacing: 1px; display: inline-block; transition: 0.3s;
    }
    .nav-links a:hover { color: #D4AF37; transform: translateY(-4px); }

    /* SỬA LỖI: CSS Đảm bảo các icon trong thẻ <a> vẫn nhận màu */
    .header-icons { display: flex; align-items: center; gap: 25px; min-width: 150px; justify-content: flex-end; }
    .header-icons i, .header-icons a i { font-size: 20px; color: gray; transition: 0.3s; cursor: pointer; text-decoration: none; }
    .header-icons i:hover, .header-icons a:hover i { color: #D4AF37; }
    .header-icons a { text-decoration: none; display: flex; align-items: center; }

    /* SIDE MENU */
    .side-menu { position: fixed; inset: 0; z-index: 2000; visibility: hidden; }
    .side-menu.active { visibility: visible; }
    .side-menu-overlay { position: absolute; inset: 0; background: rgba(0,0,0,0.5); backdrop-filter: blur(4px); opacity: 0; transition: 0.4s; }
    .side-menu.active .side-menu-overlay { opacity: 1; }
    .side-menu-content { 
        position: absolute; right: -50%; top: 0; width: 50%; height: 100%; 
        background: white; padding: 60px 40px; transition: 0.5s cubic-bezier(0.2, 1, 0.3, 1); 
        box-shadow: -10px 0 30px rgba(0,0,0,0.1); 
    }
    .side-menu.active .side-menu-content { right: 0; }
    .side-menu-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 60px; border-bottom: 1px solid #eee; padding-bottom: 20px; }
    .side-menu-header h3 { font-family: 'Playfair Display', serif; letter-spacing: 2px; }
    .side-menu-links { list-style: none; }
    .side-menu-links li { margin-bottom: 30px; }
    .side-menu-links a { text-decoration: none; color: black; font-size: 24px; font-family: 'Playfair Display', serif; font-weight: bold; transition: 0.3s; }
    .side-menu-links a:hover { color: #D4AF37; padding-left: 15px; }
</style>

    <header id="main-header">
        <div class="header-content">
            <div class="logo">
                <a href="Home.php"><img src="img/logo.png" alt="H-Sneaker"></a>
            </div>
            <nav class="desktop-nav">
                <ul class="nav-links">
                    <li><a href="Products.php">SẢN PHẨM</a></li>
                    <li><a href="Collections.php">BỘ SƯU TẬP</a></li>
                    <li><a href="Policy.php">CHÍNH SÁCH</a></li>
                    <li><a href="Contact.php">LIÊN HỆ</a></li>
                </ul>
            </nav>
            <div class="header-icons">
            
                <a href="Profile.php"><i class="fa-regular fa-user"></i></a> 
                <a href="Cart.php"><i class="fa-solid fa-bag-shopping"></i></a>
<a href="Logout.php?redirect=Home.php">
<i class="fa-solid fa-right-from-bracket"></i>
</a>
                <i class="fa-solid fa-bars" onclick="toggleMenu()"></i> 
            </div>
        </div>

        <div id="side-menu" class="side-menu">
            <div class="side-menu-overlay" onclick="toggleMenu()"></div>
            <div class="side-menu-content">
                <div class="side-menu-header">
                    <h3>DANH MỤC</h3>
                    <i class="fa-solid fa-xmark" onclick="toggleMenu()"></i>
                </div>
                <ul class="side-menu-links">
                    <li><a href="Favo.php">Sản phẩm yêu thích</a></li>
                    <li><a href="404.php">Bán chạy nhất</a></li>
                    <li><a href="404.php">Sản phẩm mới</a></li>
                    <li><a href="404.php">Giày Nữ</a></li>
                    <li><a href="404.php">Giày Nam</a></li>
                    <li><a href="Contact.php">Liên hệ hỗ trợ</a></li>
                </ul>
            </div>
        </div>
    </header>

    <script>
        // JS 1: Xử lý đóng mở Side Menu
        function toggleMenu() {
            document.getElementById('side-menu').classList.toggle('active');
        }

        // JS 2: Xử lý ẩn hiện Header khi cuộn trang
        let lastScrollTop = 0;
        const mainHeader = document.getElementById('main-header');

        window.addEventListener('scroll', function() {
            let scrollTop = window.pageYOffset || document.documentElement.scrollTop;

            if (scrollTop > lastScrollTop && scrollTop > 100) {
                mainHeader.classList.add('header-hidden');
            } else {
                mainHeader.classList.remove('header-hidden');
            }
            lastScrollTop = scrollTop <= 0 ? 0 : scrollTop; 
        });
    </script>
