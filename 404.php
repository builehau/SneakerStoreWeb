
<style>
    /* --- 404 ERROR LAYOUT --- */
    .error-404-wrapper {
        height: 100vh;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        padding: 0 5%;
        background-color: var(--white);
    }

    /* Hiệu ứng số 404 lớn */
    .error-code {
        font-family: 'Playfair Display', serif;
        font-size: clamp(120px, 20vw, 200px); /* Tự động co giãn theo màn hình */
        font-weight: 900;
        line-height: 1;
        color: var(--smoke);
        position: relative;
        margin-bottom: 20px;
        letter-spacing: -5px;
    }

    /* Chữ Error đè lên số 404 */
    .error-text-overlay {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 24px;
        color: var(--black);
        width: 100%;
        letter-spacing: 5px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .error-title {
        font-family: 'Playfair Display', serif;
        font-size: 32px;
        margin-bottom: 15px;
        color: var(--black);
    }

    .error-desc {
        color: var(--gray);
        max-width: 500px;
        margin-bottom: 40px;
        line-height: 1.6;
        font-size: 16px;
    }

    /* Nút quay về trang chủ: Gold -> Xám tro */
    .btn-back-home {
        display: inline-block;
        padding: 18px 45px;
        background: var(--gold);
        color: white;
        text-decoration: none;
        font-weight: 700;
        letter-spacing: 2px;
        border-radius: 35px;
        transition: 0.4s cubic-bezier(0.2, 1, 0.3, 1);
        border: 1px solid var(--gold);
    }

    .btn-back-home:hover {
        background: #4A4A4A; /* Xám tro khi hover */
        border-color: #4A4A4A;
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }

    /* Animation nhẹ khi vào trang */
    .fade-in-content {
        animation: fadeIn 1s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<main class="error-404-wrapper fade-in-content">
    <div class="error-code">
        404
        <div class="error-text-overlay">LOST IN STYLE</div>
    </div>

    <h1 class="error-title">Oops! Trang không tồn tại</h1>
    
    <p class="error-desc">
        Đường dẫn bạn đang truy cập có thể đã bị thay đổi hoặc không còn tồn tại. 
        Hãy để H-Sneaker đưa bạn quay lại hành trình tìm kiếm những đôi giày đẳng cấp.
    </p>

    <a href="Home.php" class="btn-back-home">QUAY VỀ TRANG CHỦ</a>
</main>
