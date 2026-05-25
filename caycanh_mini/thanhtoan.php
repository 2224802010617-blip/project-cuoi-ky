<?php
/**
 * PROJECT: GREENSHOP PREMIUM - TRANG THANH TOÁN (THANHTOAN.PHP)
 * TÍNH NĂNG: NHẬP THÔNG TIN, XÁC NHẬN ĐƠN HÀNG, XÓA GIỎ HÀNG SAU KHI ĐẶT
 * TRẠNG THÁI: ĐÃ FIX LỖI LINK QUAY LẠI TRANG CHỦ
 */
session_start();

// 1. KIỂM TRA GIỎ HÀNG & DỮ LIỆU TỒN TẠI
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
if (!isset($_SESSION['products_list'])) {
    $_SESSION['products_list'] = [];
}

// 2. XỬ LÝ KHI NGƯỜI DÙNG BẤM "XÁC NHẬN ĐẶT HÀNG"
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] == 'checkout') {
    $customer_name = htmlspecialchars($_POST['fullname']);
    
    // Xóa giỏ hàng sau khi đặt thành công
    unset($_SESSION['cart']);
    
    // Chuyển hướng sang trang báo thành công
    header("Location: thanhtoan.php?status=success&name=" . urlencode($customer_name));
    exit();
}

// 3. TÍNH TOÁN LẠI ĐƠN HÀNG ĐỂ HIỂN THỊ
$cart_items = [];
$total_price = 0;
$total_quantity = 0;

foreach ($_SESSION['cart'] as $pid => $quantity) {
    foreach ($_SESSION['products_list'] as $product) {
        if ($product['id'] == $pid) {
            $item_total = $product['price'] * $quantity;
            $total_price += $item_total;
            $total_quantity += $quantity;
            
            $cart_items[] = [
                'name' => $product['name'],
                'price' => $product['price'],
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
    <title>Thanh Toán - GreenShop Premium</title>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* CSS GIAO DIỆN THANH TOÁN CHUẨN */
        :root { 
            --primary: #10b981; --primary-dark: #047857;
            --bg-light: #ecfdf5; --text-dark: #1f2937; 
            --text-gray: #6b7280; --white: #ffffff; --border: #e5e7eb;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Quicksand', sans-serif; }
        body { background-color: #f9fafb; color: var(--text-dark); line-height: 1.7; }

        header {
            display: flex; justify-content: space-between; align-items: center;
            padding: 20px 8%; background: var(--white); position: sticky; top: 0; z-index: 1000;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        }
        .logo { font-size: 32px; font-weight: 800; color: var(--primary-dark); text-decoration: none; }
        .logo span { color: var(--primary); }
        .back-link { text-decoration: none; color: var(--text-dark); font-weight: 700; transition: 0.3s; font-size: 16px; }
        .back-link:hover { color: var(--primary); }

        .checkout-container { max-width: 1100px; margin: 40px auto; padding: 0 20px; }
        .page-title { font-size: 32px; color: var(--primary-dark); margin-bottom: 30px; font-weight: 800; }
        
        .checkout-grid { display: grid; grid-template-columns: 3fr 2fr; gap: 40px; align-items: start; }
        .checkout-form-section { background: var(--white); padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); }
        .section-heading { font-size: 20px; color: var(--primary-dark); margin-bottom: 25px; padding-bottom: 15px; border-bottom: 2px solid var(--border); }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 700; color: #374151; margin-bottom: 8px; font-size: 15px; }
        .form-control { width: 100%; padding: 15px; border: 1px solid var(--border); border-radius: 10px; font-family: inherit; font-size: 15px; transition: 0.3s; background: #f9fafb; }
        
        .btn-submit { background: var(--primary); color: white; border: none; padding: 20px; width: 100%; border-radius: 12px; font-size: 18px; font-weight: 800; cursor: pointer; transition: 0.3s; }
        .btn-submit:hover { background: var(--primary-dark); transform: translateY(-3px); }

        .order-summary { background: #f3f4f6; padding: 40px; border-radius: 20px; border: 1px solid var(--border); position: sticky; top: 100px;}
        .summary-item { display: flex; justify-content: space-between; margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid var(--border); }
        .total-row { display: flex; justify-content: space-between; margin-top: 20px; padding-top: 20px; border-top: 2px dashed #d1d5db; font-size: 24px; font-weight: 800; color: var(--primary-dark); }

        .success-screen { text-align: center; padding: 80px 20px; background: var(--white); border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); max-width: 600px; margin: 50px auto; }
        .btn-home { background: var(--primary-dark); color: white; padding: 15px 30px; border-radius: 10px; text-decoration: none; font-weight: 700; display: inline-block; }
    </style>
</head>
<body>

    <header>
        <a href="index.php" class="logo">🌿 Green<span>Shop</span></a>
        <a href="giohang.php" class="back-link">← Quay lại giỏ hàng</a>
    </header>

    <div class="checkout-container">
        
        <?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
            <div class="success-screen">
                <div style="font-size: 60px;">🎉</div>
                <h1>Đặt Hàng Thành Công!</h1>
                <p>Cảm ơn <strong><?php echo htmlspecialchars($_GET['name']); ?></strong>. Đơn hàng đã được ghi nhận.</p>
                <br>
                <a href="index.php" class="btn-home">Về Trang Chủ Tiếp Tục Mua</a>
            </div>

        <?php elseif(empty($cart_items)): ?>
            <div class="success-screen" style="padding: 40px;">
                <h2>Giỏ hàng của bạn đang trống!</h2>
                <p>Bạn không thể thanh toán khi chưa chọn cây nào.</p>
                <br>
                <a href="index.php" class="btn-home">Đi chọn cây ngay</a>
            </div>

        <?php else: ?>
            <h1 class="page-title">Hoàn Tất Đơn Hàng</h1>
            <div class="checkout-grid">
                <div class="checkout-form-section">
                    <form action="thanhtoan.php" method="POST">
                        <input type="hidden" name="action" value="checkout">
                        <h2 class="section-heading">1. Thông tin giao hàng</h2>
                        <div class="form-group">
                            <label>Họ và Tên</label>
                            <input type="text" name="fullname" class="form-control" required placeholder="Nhập tên của bạn...">
                        </div>
                        <div class="form-group">
                            <label>Số điện thoại</label>
                            <input type="tel" name="phone" class="form-control" required placeholder="09xxxxxxx">
                        </div>
                        <div class="form-group">
                            <label>Địa chỉ</label>
                            <input type="text" name="address" class="form-control" required placeholder="Địa chỉ nhận hàng...">
                        </div>
                        <button type="submit" class="btn-submit">XÁC NHẬN ĐẶT HÀNG</button>
                    </form>
                </div>

                <div class="order-summary">
                    <h2 class="section-heading">Tóm tắt đơn hàng</h2>
                    <?php foreach($cart_items as $item): ?>
                    <div class="summary-item">
                        <div>
                            <div style="font-weight:700;"><?php echo $item['name']; ?></div>
                            <div style="color:gray;">SL: <?php echo $item['quantity']; ?></div>
                        </div>
                        <div style="font-weight:700;"><?php echo number_format($item['item_total']); ?> đ</div>
                    </div>
                    <?php endforeach; ?>
                    <div class="total-row">
                        <span>Tổng Tiền:</span>
                        <span style="color:#10b981;"><?php echo number_format($total_price); ?> đ</span>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>