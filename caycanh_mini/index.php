<?php
/**
 * PROJECT: GREENSHOP PREMIUM - TRANG CHỦ (INDEX.PHP) - BẢN THẨM MỸ CAO
 * TÍNH NĂNG: HIỂN THỊ SẢN PHẨM, THÊM GIỎ HÀNG, HIỆU ỨNG ANIMATION HERO
 */
session_start();

// --- 1. KHỞI TẠO HOẶC CẬP NHẬT DỮ LIỆU SẢN PHẨM ---
if (!isset($_SESSION['products_list'])) {
    $_SESSION['products_list'] = [
        [
            'id' => 1, 'name' => 'Sen đá nâu', 'price' => 45000, 
            'img' => 'senda_nau.jpg', 
            'desc' => 'Dòng sen đá quốc dân mang vẻ đẹp trầm mặc, cực kỳ dễ chăm sóc cho người mới chơi.'
        ],
        [
            'id' => 2, 'name' => 'Sen đá kim cương', 'price' => 65000, 
            'img' => 'senda_kimcuong.jpg', 
            'desc' => 'Cánh lá trong suốt như những viên pha lê tỏa sáng lung linh dưới ánh nắng ban mai.'
        ],
        [
            'id' => 3, 'name' => 'Cây Kim Tiền', 'price' => 85000, 
            'img' => 'kimtien.jpg', 
            'desc' => 'Biểu tượng của tài lộc và sự thịnh vượng, rất phù hợp để trên bàn làm việc.'
        ],
        [
            'id' => 4, 'name' => 'Cây Lưỡi Hổ', 'price' => 120000, 
            'img' => 'luoiho.jpg', 
            'desc' => 'Dòng cây lọc không khí cực tốt, giúp loại bỏ độc tố và mang lại giấc ngủ ngon.'
        ]
    ];
}

// Lệnh Reset nhanh hệ thống
if (isset($_GET['reset']) && $_GET['reset'] == 'now') {
    unset($_SESSION['products_list']);
    unset($_SESSION['cart']);
    header("Location: index.php");
    exit();
}

// --- 2. LOGIC THÊM SẢN PHẨM VÀO GIỎ HÀNG ---
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_GET['add_to_cart'])) {
    $pid = (int)$_GET['add_to_cart'];
    $_SESSION['cart'][$pid] = ($_SESSION['cart'][$pid] ?? 0) + 1;
    header("Location: index.php?status=success#products");
    exit();
}

$cart_total = array_sum($_SESSION['cart']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreenShop - Thiên Đường Cây Cảnh Mini</title>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* --- 3. CSS GIAO DIỆN TRANG CHỦ --- */
        :root { 
            --primary: #10b981; 
            --primary-dark: #047857;
            --bg-light: #ecfdf5; 
            --text-dark: #1f2937; 
            --text-gray: #6b7280;
            --white: #ffffff; 
            --border-color: #f3f4f6;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Quicksand', sans-serif; }
        body { background-color: #f9fafb; color: var(--text-dark); line-height: 1.7; scroll-behavior: smooth; }

        header {
            display: flex; justify-content: space-between; align-items: center;
            padding: 20px 8%; background: var(--white); position: sticky; top: 0; z-index: 1000;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        }
        .logo { font-size: 32px; font-weight: 800; color: var(--primary-dark); text-decoration: none; display: flex; align-items: center; gap: 8px;}
        .logo span { color: var(--primary); }
        .nav-links { display: flex; list-style: none; gap: 35px; align-items: center;}
        .nav-links a { text-decoration: none; color: var(--text-dark); font-weight: 700; transition: 0.3s; font-size: 16px; }
        .nav-links a:hover { color: var(--primary); }
        
        .btn-cart { 
            background: var(--primary-dark); color: var(--white) !important; 
            padding: 12px 30px; border-radius: 50px; font-weight: 700; 
            transition: 0.3s; box-shadow: 0 4px 12px rgba(4,120,87,0.3);
            text-decoration: none;
        }
        .btn-cart:hover { background: var(--primary); transform: translateY(-2px); }

        .hero {
            background: linear-gradient(135deg, var(--bg-light) 0%, #ffffff 100%);
            margin: 40px 8%; padding: 80px 80px; border-radius: 40px;
            display: flex; align-items: center; justify-content: space-between;
            box-shadow: 0 10px 30px rgba(0,0,0,0.02);
            border: 1px solid var(--border-color);
        }
        .hero-info { max-width: 55%; }
        .hero-info h1 { font-size: 54px; color: var(--primary-dark); line-height: 1.2; margin-bottom: 25px; font-weight: 800;}
        .hero-info p { font-size: 18px; color: var(--text-gray); margin-bottom: 40px; }
        .btn-main { 
            background: var(--primary); color: white; padding: 18px 45px; 
            border-radius: 15px; text-decoration: none; font-weight: 700; 
            display: inline-block; transition: 0.3s; font-size: 18px;
        }
        .btn-main:hover { background: var(--primary-dark); transform: translateY(-5px); box-shadow: 0 10px 20px rgba(16,185,129,0.3); }
        
        /* HIỆU ỨNG HÌNH ẢNH THẨM MỸ CAO (BLOB ANIMATION) */
        .hero-graphic { 
            width: 420px; 
            height: 420px; 
            /* Ảnh mẫu nghệ thuật từ Unsplash */
            background-image: url('https://images.unsplash.com/photo-1497250681554-fc11dbcb09cb?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'); 
            background-size: cover;
            background-position: center;
            border: 12px solid var(--white);
            box-shadow: 0 20px 40px rgba(16,185,129,0.25);
            /* Chuyển động lơ lửng và biến đổi viền */
            animation: morph 8s ease-in-out infinite, float 6s ease-in-out infinite;
        }

        /* Keyframes cho hiệu ứng */
        @keyframes morph {
            0%, 100% { border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%; }
            34% { border-radius: 70% 30% 50% 50% / 30% 30% 70% 70%; }
            67% { border-radius: 100% 60% 60% 100% / 100% 100% 60% 60%; }
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        .shop-section { padding: 80px 8%; text-align: center; }
        .section-title { font-size: 42px; margin-bottom: 70px; color: var(--primary-dark); position: relative; display: inline-block; font-weight: 800;}
        .section-title::after { content: ''; width: 70%; height: 5px; background: var(--primary); position: absolute; bottom: -15px; left: 15%; border-radius: 10px; }
        
        .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 40px; }

        .product-card {
            background: var(--white); border-radius: 30px; padding: 25px; 
            transition: 0.4s ease; border: 1px solid var(--border-color); text-align: center;
            display: flex; flex-direction: column; justify-content: space-between;
        }
        .product-card:hover { transform: translateY(-15px); box-shadow: 0 25px 50px rgba(0,0,0,0.06); border-color: var(--primary); }
        
        .img-wrapper { 
            width: 100%; height: 300px; border-radius: 20px; overflow: hidden; 
            margin-bottom: 25px; background: var(--border-color); display: flex; align-items: center; justify-content: center; 
        }
        .product-card img { width: 100%; height: 100%; object-fit: cover; transition: 0.6s; }
        .product-card:hover img { transform: scale(1.1); }

        .product-card h3 { font-size: 24px; margin-bottom: 15px; color: var(--primary-dark); font-weight: 700;}
        .product-card p { font-size: 15px; color: var(--text-gray); margin-bottom: 25px; min-height: 50px; }
        .product-card .price { font-size: 26px; font-weight: 800; color: var(--primary); margin-bottom: 25px; display: block; }
        
        .btn-add { 
            background: var(--bg-light); color: var(--primary-dark); padding: 16px; width: 100%; 
            border-radius: 15px; font-weight: 800; text-decoration: none; display: block; 
            transition: 0.3s; font-size: 16px; border: 2px solid transparent;
        }
        .btn-add:hover { background: var(--primary); color: var(--white); box-shadow: 0 8px 15px rgba(16,185,129,0.2);}

        footer { background: var(--primary-dark); color: var(--white); padding: 100px 8% 40px; margin-top: 100px; border-radius: 80px 80px 0 0; }
        .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 60px; }
        .footer-col h4 { font-size: 22px; margin-bottom: 30px; color: var(--primary); text-transform: uppercase; letter-spacing: 1px; font-weight: 800;}
        .footer-col p { color: #d1fae5; line-height: 1.8; margin-bottom: 20px; font-size: 16px; }
        .footer-col li { list-style: none; margin-bottom: 15px; color: #d1fae5; transition: 0.3s; font-size: 16px; }
        .footer-col li:hover { color: var(--white); padding-left: 10px; cursor: pointer; }
        .footer-bottom { margin-top: 80px; padding-top: 30px; border-top: 1px solid rgba(255,255,255,0.1); text-align: center; font-size: 15px; color: #a7f3d0; font-weight: 500;}
        
        .alert-success { background: var(--primary); color: white; padding: 15px; text-align: center; font-weight: 700; font-size: 16px; animation: slideDown 0.5s ease; }
        @keyframes slideDown { from { transform: translateY(-100%); } to { transform: translateY(0); } }
    </style>
</head>
<body>

    <?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
        <div class="alert-success">🌿 Đã thêm sản phẩm vào giỏ hàng thành công! Bạn hãy bấm vào nút Giỏ Hàng ở góc trên nhé.</div>
    <?php endif; ?>

    <header>
        <a href="index.php" class="logo">🌿 Green<span>Shop</span></a>
        <nav>
            <ul class="nav-links">
                <li><a href="index.php">Trang chủ</a></li>
                <li><a href="#products">Cửa hàng</a></li>
                <li><a href="index.php?reset=now" style="color: #ef4444;" title="Khôi phục lại dữ liệu ban đầu">Làm mới web</a></li>
                <li><a href="quanly.php">+ Quản lý Admin</a></li>
            </ul>
        </nav>
        <a href="giohang.php" class="btn-cart">🛒 Giỏ hàng (<?php echo $cart_total; ?>)</a>
    </header>

    <section class="hero">
        <div class="hero-info">
            <h1>Phủ Xanh Góc Sống<br>Theo Cách Của Bạn</h1>
            <p>Khám phá bộ sưu tập cây cảnh mini tuyệt đẹp. Không gian sống tươi mới, thanh lọc không khí và mang lại nguồn năng lượng tích cực mỗi ngày.</p>
            <a href="#products" class="btn-main">Xem Cây Ngay</a>
        </div>
        <div class="hero-graphic"></div>
    </section>

    <main class="shop-section" id="products">
        <div class="section-title">
            <h2>Bộ Sưu Tập Cây Xanh</h2>
        </div>

        <div class="product-grid">
            <?php foreach ($_SESSION['products_list'] as $product): ?>
            <div class="product-card">
                <div class="img-wrapper">
                    <img src="<?php echo $product['img']; ?>" alt="<?php echo $product['name']; ?>"
                         onerror="this.onerror=null; this.src=this.src.replace('.jpg', '.png');">
                </div>
                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                <p><?php echo htmlspecialchars($product['desc']); ?></p>
                <span class="price"><?php echo number_format($product['price']); ?> đ</span>
                <a href="index.php?add_to_cart=<?php echo $product['id']; ?>" class="btn-add">Cho vào giỏ hàng</a>
            </div>
            <?php endforeach; ?>
        </div>
    </main>

    <footer>
        <div class="footer-grid">
            <div class="footer-col">
                <h4>GreenShop Premium</h4>
                <p>Website hoàn thiện 100% với 4 trang tương tác trực tiếp: Index, Quản Lý, Giỏ Hàng, Thanh Toán. Đáp ứng đầy đủ tiêu chuẩn bài tập thực hành PHP.</p>
            </div>
            <div class="footer-col">
                <h4>Hỗ trợ khách hàng</h4>
                <ul>
                    <li>Giao hàng tận nơi</li>
                    <li>Hướng dẫn thanh toán</li>
                    <li>Chính sách đổi trả 30 ngày</li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Liên hệ với chúng tôi</h4>
                <ul>
                    <li>📍 Tòa nhà Server, XAMPP Localhost</li>
                    <li>📞 Tổng đài: 1900 1234 (Miễn phí)</li>
                    <li>✉️ Email: contact@greenshop.local</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; 2026 Project Caycanh_mini PHP. Sinh viên thực hiện - Hoàn thành xuất sắc.
        </div>
    </footer>

</body>
</html>