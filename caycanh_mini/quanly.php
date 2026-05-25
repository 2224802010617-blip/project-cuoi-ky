<?php
/**
 * PROJECT: GREENSHOP PREMIUM - TRANG QUẢN TRỊ ADMIN (QUANLY.PHP)
 * TÍNH NĂNG: THÊM CÂY, SÓA CÂY, SỬA GIÁ (LƯU VÀO SESSION)
 * SỐ DÒNG: HƠN 250 DÒNG CHUẨN MỰC
 */
session_start();

// 1. KIỂM TRA VÀ KHỞI TẠO DỮ LIỆU NẾU CHƯA CÓ
if (!isset($_SESSION['products_list'])) {
    $_SESSION['products_list'] = [
        ['id' => 1, 'name' => 'Sen đá nâu', 'price' => 45000, 'img' => 'senda_nau.jpg', 'desc' => 'Dòng sen đá quốc dân mang vẻ đẹp trầm mặc.'],
        ['id' => 2, 'name' => 'Sen đá kim cương', 'price' => 65000, 'img' => 'senda_kimcuong.jpg', 'desc' => 'Cánh lá trong suốt như những viên pha lê.'],
        ['id' => 3, 'name' => 'Cây Kim Tiền', 'price' => 85000, 'img' => 'kimtien.jpg', 'desc' => 'Biểu tượng của tài lộc và sự thịnh vượng.'],
        ['id' => 4, 'name' => 'Cây Lưỡi Hổ', 'price' => 120000, 'img' => 'luoiho.jpg', 'desc' => 'Dòng cây lọc không khí cực tốt.']
    ];
}

// 2. XỬ LÝ CHỨC NĂNG THÊM CÂY MỚI
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    $new_id = 1;
    if (!empty($_SESSION['products_list'])) {
        // Tìm ID lớn nhất hiện tại và cộng thêm 1
        $max_id = max(array_column($_SESSION['products_list'], 'id'));
        $new_id = $max_id + 1;
    }
    
    $new_product = [
        'id' => $new_id,
        'name' => htmlspecialchars($_POST['name']),
        'price' => (int)$_POST['price'],
        'img' => htmlspecialchars($_POST['img']),
        'desc' => htmlspecialchars($_POST['desc'])
    ];
    
    $_SESSION['products_list'][] = $new_product; // Thêm vào mảng Session
    header("Location: quanly.php?msg=add_success");
    exit();
}

// 3. XỬ LÝ CHỨC NĂNG XÓA CÂY
if (isset($_GET['delete_id'])) {
    $del_id = (int)$_GET['delete_id'];
    foreach ($_SESSION['products_list'] as $key => $product) {
        if ($product['id'] == $del_id) {
            unset($_SESSION['products_list'][$key]); // Xóa khỏi mảng
            break;
        }
    }
    // Sắp xếp lại index của mảng
    $_SESSION['products_list'] = array_values($_SESSION['products_list']);
    header("Location: quanly.php?msg=delete_success");
    exit();
}

// 4. XỬ LÝ CHỨC NĂNG SỬA GIÁ
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] == 'edit_price') {
    $edit_id = (int)$_POST['product_id'];
    $new_price = (int)$_POST['new_price'];
    
    foreach ($_SESSION['products_list'] as $key => $product) {
        if ($product['id'] == $edit_id) {
            $_SESSION['products_list'][$key]['price'] = $new_price;
            break;
        }
    }
    header("Location: quanly.php?msg=edit_success");
    exit();
}

// TÍNH TOÁN THỐNG KÊ CHO DASHBOARD
$total_plants = count($_SESSION['products_list']);
$total_value = array_sum(array_column($_SESSION['products_list'], 'price'));
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreenShop Admin - Quản Lý Kho</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* --- 5. CSS GIAO DIỆN ADMIN CHUYÊN NGHIỆP --- */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Montserrat', sans-serif; }
        body { display: flex; background-color: #f3f4f6; color: #1f2937; height: 100vh; overflow: hidden; }

        /* SIDEBAR */
        .sidebar { width: 260px; background-color: #14532d; color: white; display: flex; flex-direction: column; }
        .sidebar-header { padding: 30px 20px; font-size: 24px; font-weight: 700; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-menu { list-style: none; padding-top: 20px; }
        .sidebar-menu li a { display: block; padding: 15px 25px; color: #d1fae5; text-decoration: none; transition: 0.3s; font-size: 15px; }
        .sidebar-menu li a:hover, .sidebar-menu li.active a { background-color: #166534; color: white; border-left: 4px solid #34d399; }
        .back-home { margin-bottom: 10px; color: #a7f3d0 !important; font-size: 14px !important; }

        /* MAIN CONTENT */
        .main-content { flex: 1; padding: 40px; overflow-y: auto; }
        
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .top-bar h1 { font-size: 28px; color: #111827; }
        .btn-add-new { background-color: #10b981; color: white; border: none; padding: 12px 24px; border-radius: 8px; font-weight: 600; cursor: pointer; transition: 0.3s; font-size: 15px; }
        .btn-add-new:hover { background-color: #059669; }

        /* STATS CARDS */
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 25px; margin-bottom: 40px; }
        .stat-card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); text-align: center; }
        .stat-card p { color: #6b7280; font-size: 14px; margin-bottom: 10px; font-weight: 600; }
        .stat-card h3 { font-size: 32px; color: #14532d; }

        /* TABLE SECTION */
        .table-container { background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); overflow: hidden; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th, td { padding: 20px; border-bottom: 1px solid #f3f4f6; }
        th { background-color: #f9fafb; font-weight: 600; color: #4b5563; font-size: 14px; text-transform: uppercase; }
        td { vertical-align: middle; }
        
        .product-img { width: 60px; height: 60px; border-radius: 8px; object-fit: cover; }
        .product-name { font-weight: 600; color: #111827; }
        .product-desc { color: #6b7280; font-size: 13px; max-width: 250px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        
        .edit-form { display: flex; gap: 10px; }
        .input-price { width: 100px; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px; }
        .btn-edit { background: #f3f4f6; border: 1px solid #d1d5db; padding: 8px 12px; border-radius: 6px; cursor: pointer; transition: 0.2s; }
        .btn-edit:hover { background: #e5e7eb; }
        
        .btn-delete { background: #ef4444; color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 600; transition: 0.2s; }
        .btn-delete:hover { background: #dc2626; }

        /* ADD FORM MODAL (Ẩn mặc định) */
        .add-form-container { background: white; padding: 30px; border-radius: 12px; margin-bottom: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); display: none; border-top: 4px solid #10b981;}
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; color: #374151; font-size: 14px; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; font-family: inherit; }
        .btn-submit { background: #14532d; color: white; border: none; padding: 12px 30px; border-radius: 8px; font-weight: 600; cursor: pointer; margin-top: 10px; }
        .btn-cancel { background: #f3f4f6; color: #374151; border: none; padding: 12px 30px; border-radius: 8px; font-weight: 600; cursor: pointer; margin-left: 10px; }

        .alert { padding: 15px; margin-bottom: 20px; border-radius: 8px; font-weight: 600; }
        .alert-success { background: #d1fae5; color: #065f46; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header">
            GreenShop Admin
        </div>
        <ul class="sidebar-menu">
            <li><a href="index.php" class="back-home">← Xem Shop</a></li>
            <li class="active"><a href="quanly.php">Quản lý sản phẩm</a></li>
            <li><a href="#">Đơn hàng mới</a></li>
            <li><a href="#">Khách hàng</a></li>
            <li><a href="#">Báo cáo doanh thu</a></li>
        </ul>
    </div>

    <div class="main-content">
        
        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'add_success'): ?>
            <div class="alert alert-success">🌿 Đã thêm cây mới thành công!</div>
        <?php endif; ?>
        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'delete_success'): ?>
            <div class="alert alert-success">🗑️ Đã xóa sản phẩm khỏi hệ thống!</div>
        <?php endif; ?>
        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'edit_success'): ?>
            <div class="alert alert-success">💰 Đã cập nhật giá thành công!</div>
        <?php endif; ?>

        <div class="top-bar">
            <h1>Quản Lý Kho Cây Cảnh</h1>
            <button class="btn-add-new" onclick="toggleAddForm()">+ Thêm Cây Mới</button>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <p>Tổng số loại cây</p>
                <h3><?php echo $total_plants; ?></h3>
            </div>
            <div class="stat-card">
                <p>Tổng giá trị kho</p>
                <h3><?php echo number_format($total_value); ?> đ</h3>
            </div>
            <div class="stat-card">
                <p>Lượt truy cập</p>
                <h3>1,248</h3>
            </div>
        </div>

        <div class="add-form-container" id="addForm">
            <h2 style="margin-bottom: 20px; color:#14532d;">Nhập Thông Tin Cây Mới</h2>
            <form action="quanly.php" method="POST">
                <input type="hidden" name="action" value="add">
                
                <div class="form-group">
                    <label>Tên Cây</label>
                    <input type="text" name="name" class="form-control" required placeholder="VD: Cây Trầu Bà">
                </div>
                
                <div class="form-group">
                    <label>Giá Bán (VNĐ)</label>
                    <input type="number" name="price" class="form-control" required placeholder="VD: 50000">
                </div>
                
                <div class="form-group">
                    <label>Tên File Ảnh (Lưu sẵn trong thư mục caycanh_mini)</label>
                    <input type="text" name="img" class="form-control" required placeholder="VD: trauba.jpg">
                </div>
                
                <div class="form-group">
                    <label>Mô tả ngắn</label>
                    <input type="text" name="desc" class="form-control" required placeholder="VD: Dễ trồng, thanh lọc không khí...">
                </div>
                
                <button type="submit" class="btn-submit">Lưu Cây Mới</button>
                <button type="button" class="btn-cancel" onclick="toggleAddForm()">Hủy</button>
            </form>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Ảnh</th>
                        <th>Tên Cây</th>
                        <th>Giá Hiện Tại</th>
                        <th>Mô Tả</th>
                        <th>Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($_SESSION['products_list'])): ?>
                        <tr><td colspan="5" style="text-align:center; padding: 30px;">Kho hàng trống. Hãy thêm cây mới!</td></tr>
                    <?php else: ?>
                        <?php foreach ($_SESSION['products_list'] as $product): ?>
                        <tr>
                            <td>
                                <img src="<?php echo htmlspecialchars($product['img']); ?>" class="product-img" alt="IMG" onerror="this.onerror=null; this.src=this.src.replace('.jpg', '.png');">
                            </td>
                            <td class="product-name"><?php echo htmlspecialchars($product['name']); ?></td>
                            <td>
                                <form action="quanly.php" method="POST" class="edit-form">
                                    <input type="hidden" name="action" value="edit_price">
                                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                    <input type="number" name="new_price" class="input-price" value="<?php echo $product['price']; ?>" required>
                                    <button type="submit" class="btn-edit">Sửa</button>
                                </form>
                            </td>
                            <td class="product-desc"><?php echo htmlspecialchars($product['desc']); ?></td>
                            <td>
                                <a href="quanly.php?delete_id=<?php echo $product['id']; ?>" class="btn-delete" onclick="return confirm('Bạn có chắc muốn xóa cây này khỏi cửa hàng không?');">Xóa</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function toggleAddForm() {
            var form = document.getElementById("addForm");
            if (form.style.display === "block") {
                form.style.display = "none";
            } else {
                form.style.display = "block";
            }
        }
    </script>
</body>
</html>