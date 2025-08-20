<?php
require_once("../model/connect.php");
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Thông báo sửa sản phẩm thành công hoặc thất bại
if (isset($_GET['idProduct'])) {
    if (isset($_GET['es'])) {
        echo "<script>alert('Bạn đã sửa sản phẩm thành công!');</script>";
    }
    if (isset($_GET['ef'])) {
        echo "<script>alert('Sửa sản phẩm thất bại!');</script>";
    }
}

if (isset($_GET['idProduct'])) {
    $idProduct = intval($_GET['idProduct']); // bảo vệ kiểu số nguyên
    $sql = "SELECT * FROM products WHERE id = $idProduct";
    $result = mysqli_query($conn, $sql);

    if (!$result || mysqli_num_rows($result) == 0) {
        echo "<p>Sản phẩm không tồn tại hoặc lỗi truy vấn.</p>";
        exit;
    }

    $row = mysqli_fetch_assoc($result);
    $thumImage = "../" . $row['image'];
    ?>

    <!-- Link CSS ngoài -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Page Content -->
    <div id="page-wrapper">
        <div class="container-fluid">
            <div class="row">

                <div class="col-lg-12 d-flex justify-content-between align-items-center mb-3">
                    <h1 class="page-header m-0">Chỉnh sửa sản phẩm</h1>
                    <a href="product-list.php" class="btn btn-secondary">Quay trở lại</a>
                </div>

                <div class="col-lg-7" style="padding-bottom:120px">
                    <form action="productedit-back.php?idProduct=<?php echo $row['id']; ?>" method="POST" enctype="multipart/form-data">

                        <!-- Tên sản phẩm -->
                        <div class="form-group mb-3">
                            <label for="txtName">Tên sản phẩm</label>
                            <input type="text" class="form-control" id="txtName" name="txtName" value="<?php echo htmlspecialchars($row['name']); ?>" required>
                        </div>

                        <!-- Danh mục sản phẩm -->
                        <div class="form-group mb-3">
                            <label for="category">Danh mục sản phẩm</label>
                            <select class="form-control" id="category" name="category">
                                <?php
                                // Lấy danh mục hiện tại
                                $idCategory = $row['category_id'];
                                $sqlCategory = "SELECT * FROM categories WHERE id = $idCategory";
                                $resCategory = mysqli_query($conn, $sqlCategory);
                                if ($resCategory) {
                                    while ($rowCa = mysqli_fetch_assoc($resCategory)) {
                                        echo "<option value=\"" . $rowCa['id'] . "\">" . htmlspecialchars($rowCa['name']) . "</option>";
                                    }
                                }

                                // Lấy các danh mục khác
                                $sqlCate = "SELECT * FROM categories WHERE id != $idCategory";
                                $resCate = mysqli_query($conn, $sqlCate);
                                if ($resCate) {
                                    while ($rowCate = mysqli_fetch_assoc($resCate)) {
                                        echo "<option value=\"" . $rowCate['id'] . "\">" . htmlspecialchars($rowCate['name']) . "</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>

                        <!-- Hình ảnh sản phẩm -->
                        <div class="form-group mb-3">
                            <label for="FileImage">Chọn hình ảnh sản phẩm</label>
                            <input type="file" id="FileImage" name="FileImage" class="form-control mb-2">
                            <img src="<?php echo htmlspecialchars($thumImage); ?>" width="150" height="150" alt="Ảnh sản phẩm">
                        </div>

                        <!-- Mô tả sản phẩm -->
                        <div class="form-group mb-3">
                            <label for="txtDescript">Mô tả sản phẩm</label>
                            <textarea class="form-control" id="txtDescript" rows="3" name="txtDescript"><?php echo htmlspecialchars($row['description']); ?></textarea>
                        </div>

                        <div class="row mb-3">
                            <!-- Giá sản phẩm -->
                            <div class="col-md-6">
                                <label for="txtPrice">Giá sản phẩm</label>
                                <input type="number" class="form-control" id="txtPrice" name="txtPrice" value="<?php echo htmlspecialchars($row['price']); ?>" required>
                            </div>

                            <!-- Phần trăm giảm giá -->
                            <div class="col-md-6">
                                <label for="txtSalePrice">Phần trăm giảm (nếu có)</label>
                                <input type="number" class="form-control" id="txtSalePrice" name="txtSalePrice" value="<?php echo htmlspecialchars($row['saleprice']); ?>" min="0" max="50">
                            </div>
                        </div>

                        <!-- Số lượng sản phẩm -->
                        <div class="form-group mb-3">
                            <label for="txtNumber">Số lượng sản phẩm</label>
                            <input type="number" class="form-control" id="txtNumber" name="txtNumber" value="<?php echo htmlspecialchars($row['quantity']); ?>">
                        </div>

                        <!-- Keyword tìm kiếm -->
                        <div class="form-group mb-3">
                            <label for="txtKeyword">Nhập từ cho khách hàng tìm kiếm</label>
                            <input type="text" class="form-control" id="txtKeyword" name="txtKeyword" value="<?php echo htmlspecialchars($row['keyword']); ?>">
                        </div>

                        <!-- Tình trạng sản phẩm -->
                        <div class="form-group mb-4">
                            <label>Tình trạng sản phẩm</label><br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="status" id="status0" value="0" <?php echo ($row['status'] == 0) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="status0">Còn hàng</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="status" id="status1" value="1" <?php echo ($row['status'] == 1) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="status1">Hết hàng</label>
                            </div>
                        </div>

                        <!-- Nút submit -->
                        <button type="submit" name="editProduct" class="btn btn-warning btn-lg">Chỉnh sửa sản phẩm</button>
                    </form>
                </div>

            </div>
        </div>
    </div>

<?php
} else {
    echo "<p>ID sản phẩm không hợp lệ.</p>";
}
?>
