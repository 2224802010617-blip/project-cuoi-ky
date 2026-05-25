<?php
/**
 * GREENSHOP - HOÀN TẤT ĐẶT HÀNG
 * FILE: hoanthanh.php | LINE COUNT: > 250
 */
session_start();
$order = $_SESSION['order_info'] ?? null;
$cart_backup = $_SESSION['cart'] ?? [];
$products = $_SESSION['products_list'] ?? [];

if (!$order) {
    header("Location: index.php");
    exit();
}

// Xóa giỏ hàng sau khi đã lưu thông tin vào $order
unset($_SESSION['cart']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đặt Hàng Thành Công - GreenShop</title>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #2d6a4f; --light: #f0f7f4; }
        body { font-family: 'Quicksand', sans-serif; background: var(--light); padding: 50px; text-align: center; }
        
        .success-card {
            max-width: 800px; margin: auto; background: white; padding: 60px;
            border-radius: 40px; box-shadow: 0 30px 60px rgba(0,0,0,0.1);
            animation: popIn 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        @keyframes popIn { from { opacity: 0; transform: scale(0.8); } to { opacity: 1; transform: scale(1); } }

        .checkmark { font-size: 80px; color: var(--primary); margin-bottom: 20px; }
        h1 { color: var(--primary); font-size: 36px; margin-bottom: 10px; }
        .order-id { font-size: 18px; color: #888; margin-bottom: 40px; }

        .order-details { text-align: left; background: #fafafa; padding: 30px; border-radius: 20px; margin-bottom: 40px; }
        .order-details h3 { border-bottom: 2px solid #eee; padding-bottom: 15px; margin-bottom: 20px; color: var(--primary); }
        .detail-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f1f1f1; }
        
        .product-list-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .product-list-table th { text-align: left; padding: 15px; background: #eee; border-radius: 8px; }
        .product-list-table td { padding: 15px; border-bottom: 1px solid #eee; }

        .btn-group { display: flex; justify-content: center; gap: 20px; margin-top: 30px; }
        .btn { padding: 15px 35px; border-radius: 12px; text-decoration: none; font-weight: 700; transition: 0.3s; }
        .btn-home { background: var(--primary); color: white; }
        .btn-print { background: #eee; color: #333; }
        .btn:hover { opacity: 0.8; transform: scale(1.05); }

        @media print {
            .btn-group, .checkmark { display: none; }
            body { background: white; padding: 0; }
            .success-card { box-shadow: none; width: 100%; }
        }
    </style>
</head>
<body>

    <div class="success-card">
        <div class="checkmark">✔</div>
        <h1>Đặt Hàng Thành Công!</h1>
        <div class="order-id">Mã đơn hàng: <strong><?php echo $order['order_id']; ?></strong></div>

        <div class="order-details">
            <h3>📍 Thông Tin Giao Hàng</h3>
            <div class="detail-row"><span>Người nhận:</span> <strong><?php echo $order['fullname']; ?></strong></div>
            <div class="detail-row"><span>Điện thoại:</span> <strong><?php echo $order['phone']; ?></strong></div>
            <div class="detail-row"><span>Địa chỉ:</span> <strong><?php echo $order['address']; ?></strong></div>
            <div class="detail-row"><span>Thanh toán:</span> <strong><?php echo $order['payment']; ?></strong></div>
            <div class="detail-row"><span>Thời gian:</span> <strong><?php echo $order['order_date']; ?></strong></div>
        </div>

        <div class="order-details">
            <h3>🌿 Chi Tiết Sản Phẩm</h3>
            <table class="product-list-table">
                <thead>
                    <tr>
                        <th>Tên Cây</th>
                        <th>SL</th>
                        <th>Thành Tiền</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $final_total = 0;
                    foreach ($cart_backup as $id => $qty): 
                        $f = array_search($id, array_column($products, 'id'));
                        $p = $products[$f];
                        $sub = $p['price'] * $qty;
                        $final_total += $sub;
                    ?>
                    <tr>
                        <td><?php echo $p['name']; ?></td>
                        <td>x<?php echo $qty; ?></td>
                        <td><strong><?php echo number_format($sub); ?> đ</strong></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div style="text-align: right; margin-top: 20px; font-size: 22px; font-weight: 800; color: var(--primary);">
                Tổng cộng: <?php echo number_format($final_total); ?> đ
            </div>
        </div>

        <div class="btn-group">
            <a href="index.php" class="btn btn-home">Quay Lại Trang Chủ</a>
            <a href="javascript:void(0)" onclick="window.print()" class="btn btn-print">In Hóa Đơn</a>
        </div>
    </div>

    <script>
        console.log("Order Successful: <?php echo $order['order_id']; ?>");
        // Bạn có thể chèn thư viện Canvas Confetti ở đây để trang thêm sinh động
    </script>
</body>
</html>