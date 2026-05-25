<?php
/**
 * PROJECT: GREENSHOP PREMIUM - TRANG GIỎ HÀNG (GIOHANG.PHP)
 * TÍNH NĂNG: HIỂN THỊ SẢN PHẨM ĐÃ THÊM, XÓA SP, TÍNH TỔNG TIỀN
 * SỐ DÒNG: > 250 DÒNG CHUẨN MỰC
 */
session_start();

// 1. KIỂM TRA KHỞI TẠO DỮ LIỆU
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
if (!isset($_SESSION['products_list'])) {
    $_SESSION['products_list'] = [];
}

// 2. XỬ LÝ CHỨC NĂNG XÓA SẢN PHẨM KHỎI GIỎ HÀNG
if (isset($_GET['remove'])) {
    $remove_id = (int)$_GET['remove'];
    if (isset($_SESSION['cart'][$remove_id])) {
        unset($_SESSION['cart'][$remove_id]);
    }
    header("Location: giohang.php?status=removed");
    exit();
}

// 3. XỬ LÝ CẬP NHẬT SỐ LƯỢNG (Tăng/Giảm)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];
    
    if (isset($_SESSION['cart'][$id])) {
        if ($action == 'increase') {
            $_SESSION['cart'][$id]++;
        } elseif ($action == 'decrease') {
            $_SESSION['cart'][$id]--;
            if ($_SESSION['cart'][$id] <= 0) {
                unset($_SESSION['cart'][$id]); // Xóa nếu số lượng về 0
            }
        }
    }
    header("Location: giohang.php");
    exit();
}

// 4. LẤY CHI TIẾT SẢN PHẨM TRONG GIỎ ĐỂ HIỂN THỊ
$cart_items = [];
$total_price = 0;
$total_quantity = 0;

foreach ($_SESSION['cart'] as $pid => $quantity) {
    // Tìm thông tin sản phẩm trong danh sách gốc
    foreach ($_SESSION['products_list'] as $product) {
        if ($product['id'] == $pid) {
            $item_total = $product['price'] * $quantity;
            $total_price += $item_total;
            $total_quantity += $quantity;
            
            $cart_items[] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'img' => $product['img'],
                'quantity' => $quantity,
                'item_total' => $item_total
            ];
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ Hàng Của Bạn - GreenShop</title>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* --- 5. CSS GIAO DIỆN GIỎ HÀNG CHUYÊN NGHIỆP --- */
        :root { 
            --primary: #10b981; 
            --primary-dark: #047857;
            --bg-light: #ecfdf5; 
            --text-dark: #1f2937; 
            --text-gray: #6b7280;
            --white: #ffffff; 
            --danger: #ef4444;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Quicksand', sans-serif; }
        body { background-color: #f9fafb; color: var(--text-dark); line-height: 1.7; }

        /* HEADER (Giữ đồng bộ với trang chủ) */
        header {
            display: flex; justify-content: space-between; align-items: center;
            padding: 20px 8%; background: var(--white); position: sticky; top: 0; z-index: 1000;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        }
        .logo { font-size: 32px; font-weight: 800; color: var(--primary-dark); text-decoration: none; }
        .logo span { color: var(--primary); }
        .nav-links { display: flex; list-style: none; gap: 35px; }
        .nav-links a { text-decoration: none; color: var(--text-dark); font-weight: 700; transition: 0.3s; font-size: 16px; }
        .nav-links a:hover { color: var(--primary); }

        /* MAIN CONTENT - CART */
        .cart-container { max-width: 1200px; margin: 50px auto; padding: 0 20px; min-height: 60vh; }
        .page-title { font-size: 36px; color: var(--primary-dark); margin-bottom: 40px; text-align: center; font-weight: 800; }
        
        .cart-content { display: flex; gap: 40px; align-items: flex-start; }
        
        /* CỘT TRÁI: DANH SÁCH SẢN PHẨM */
        .cart-items { flex: 2; background: var(--white); border-radius: 20px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); }
        .cart-table { width: 100%; border-collapse: collapse; }
        .cart-table th { text-align: left; padding-bottom: 20px; border-bottom: 2px solid #f3f4f6; color: var(--text-gray); font-size: 14px; text-transform: uppercase; }
        .cart-table td { padding: 25px 0; border-bottom: 1px solid #f3f4f6; vertical-align: middle; }
        
        .product-info { display: flex; align-items: center; gap: 20px; }
        .product-img { width: 90px; height: 90px; border-radius: 15px; object-fit: cover; background: #f3f4f6; }
        .product-name { font-size: 18px; font-weight: 700; color: var(--primary-dark); margin-bottom: 5px; }
        .product-price { color: var(--text-gray); font-weight: 600; }
        
        .quantity-control { display: flex; align-items: center; gap: 15px; background: #f3f4f6; width: fit-content; padding: 5px 15px; border-radius: 50px; }
        .qty-btn { background: none; border: none; font-size: 18px; font-weight: 700; color: var(--primary-dark); cursor: pointer; padding: 0 5px; transition: 0.2s; text-decoration: none;}
        .qty-btn:hover { color: var(--primary); }
        .qty-number { font-weight: 700; font-size: 16px; width: 20px; text-align: center; }
        
        .item-total { font-size: 18px; font-weight: 800; color: var(--primary); }
        .btn-remove { color: var(--danger); text-decoration: none; font-size: 20px; font-weight: bold; transition: 0.3s; display: inline-block; padding: 10px;}
        .btn-remove:hover { transform: scale(1.2); }

        /* CỘT PHẢI: TỔNG KẾT ĐƠN HÀNG */
        .cart-summary { flex: 1; background: var(--white); border-radius: 20px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); position: sticky; top: 100px; }
        .summary-title { font-size: 22px; color: var(--primary-dark); margin-bottom: 25px; font-weight: 700; padding-bottom: 15px; border-bottom: 2px solid #f3f4f6; }
        
        .summary-row { display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 16px; color: var(--text-gray); font-weight: 600; }
        .summary-row.total { font-size: 24px; color: var(--primary-dark); font-weight: 800; margin-top: 20px; padding-top: 20px; border-top: 2px dashed #e5e7eb; }
        .summary-row.total span:last-child { color: var(--primary); }
        
        .btn-checkout { background: var(--primary); color: white; display: block; text-align: center; padding: 18px; border-radius: 15px; text-decoration: none; font-weight: 800; font-size: 18px; margin-top: 30px; transition: 0.3s; border: none; width: 100%; cursor: pointer;}
        .btn-checkout:hover { background: var(--primary-dark); transform: translateY(-3px); box-shadow: 0 10px 20px rgba(16,185,129,0.3); }
        
        .btn-continue { display: block; text-align: center; margin-top: 15px; color: var(--primary-dark); text-decoration: none; font-weight: 700; font-size: 15px; transition: 0.2s;}
        .btn-continue:hover { color: var(--primary); text-decoration: underline; }

        /* GIAO DIỆN KHI GIỎ HÀNG TRỐNG */
        .empty-cart { text-align: center; padding: 60px 20px; }
        .empty-cart h2 { font-size: 28px; color: var(--primary-dark); margin-bottom: 15px; }
        .empty-cart p { color: var(--text-gray); margin-bottom: 30px; font-size: 18px; }
        .btn-shop-now { background: var(--primary); color: white; padding: 15px 40px; border-radius: 50px; text-decoration: none; font-weight: 700; display: inline-block; font-size: 16px;}
        
        .alert { background: #fee2e2; color: #b91c1c; padding: 15px; text-align: center; font-weight: 700; border-radius: 10px; margin-bottom: 20px; }
    </style>
</head>
<body>

    <header>
        <a href="index.php" class="logo">🌿 Green<span>Shop</span></a>
        <nav>
            <ul class="nav-links">
                <li><a href="index.php">← Quay lại cửa hàng</a></li>
                <li><a href="quanly.php">Quản lý</a></li>
            </ul>
        </nav>
    </header>

    <div class="cart-container">
        <h1 class="page-title">Giỏ Hàng Của Bạn</h1>

        <?php if(isset($_GET['status']) && $_GET['status'] == 'removed'): ?>
            <div class="alert">Đã xóa một sản phẩm khỏi giỏ hàng!</div>
        <?php endif; ?>

        <?php if(empty($cart_items)): ?>
            <div class="cart-items empty-cart">
                <h2>Giỏ hàng đang trống 🌿</h2>
                <p>Có vẻ như bạn chưa chọn mua cây nào. Hãy dạo quanh cửa hàng để tìm cây ưng ý nhé!</p>
                <a href="index.php#products" class="btn-shop-now">Mua sắm ngay</a>
            </div>
        <?php else: ?>
            <div class="cart-content">
                
                <div class="cart-items">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Sản Phẩm</th>
                                <th>Số Lượng</th>
                                <th>Thành Tiền</th>
                                <th>Xóa</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($cart_items as $item): ?>
                            <tr>
                                <td>
                                    <div class="product-info">
                                        <img src="<?php echo htmlspecialchars($item['img']); ?>" class="product-img" alt="IMG" onerror="this.onerror=null; this.src=this.src.replace('.jpg', '.png');">
                                        <div>
                                            <div class="product-name"><?php echo htmlspecialchars($item['name']); ?></div>
                                            <div class="product-price"><?php echo number_format($item['price']); ?> đ</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="quantity-control">
                                        <a href="giohang.php?action=decrease&id=<?php echo $item['id']; ?>" class="qty-btn">-</a>
                                        <span class="qty-number"><?php echo $item['quantity']; ?></span>
                                        <a href="giohang.php?action=increase&id=<?php echo $item['id']; ?>" class="qty-btn">+</a>
                                    </div>
                                </td>
                                <td class="item-total"><?php echo number_format($item['item_total']); ?> đ</td>
                                <td>
                                    <a href="giohang.php?remove=<?php echo $item['id']; ?>" class="btn-remove" title="Xóa cây này">×</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="cart-summary">
                    <h3 class="summary-title">Tóm tắt đơn hàng</h3>
                    
                    <div class="summary-row">
                        <span>Tổng số cây:</span>
                        <span><?php echo $total_quantity; ?> cây</span>
                    </div>
                    
                    <div class="summary-row">
                        <span>Tạm tính:</span>
                        <span><?php echo number_format($total_price); ?> đ</span>
                    </div>
                    
                    <div class="summary-row">
                        <span>Phí vận chuyển:</span>
                        <span>Miễn phí</span>
                    </div>
                    
                    <div class="summary-row total">
                        <span>Tổng cộng:</span>
                        <span><?php echo number_format($total_price); ?> đ</span>
                    </div>
                    
                    <a href="thanhtoan.php" class="btn-checkout">Tiến hành thanh toán</a>
                    <a href="index.php" class="btn-continue">← Tiếp tục mua thêm cây</a>
                </div>

            </div>
        <?php endif; ?>
    </div>

</body>
</html>