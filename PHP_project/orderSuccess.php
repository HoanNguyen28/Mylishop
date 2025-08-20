<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Fashion MyLiShop - Chi tiết đơn hàng</title>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>
<?php
include 'model/header.php';
require_once 'model/connect.php';

if (!isset($_GET['idOrderDetail'])) {
    echo "<p>Không tìm thấy đơn hàng.</p>";
    exit();
}

$idOrder = intval($_GET['idOrderDetail']);

// Lấy thông tin đơn hàng và người nhận
$sqlOrder = "SELECT o.id AS order_id, o.total, o.date_order, u.fullname, u.email, u.phone, u.address
             FROM orders o
             LEFT JOIN users u ON o.user_id = u.id
             WHERE o.id = $idOrder LIMIT 1";
$resOrder = mysqli_query($conn, $sqlOrder);
if (!$resOrder || mysqli_num_rows($resOrder) == 0) {
    echo "<p>Đơn hàng không tồn tại.</p>";
    exit();
}

$order = mysqli_fetch_assoc($resOrder);
?>

<div class="container">
    <h2>Chi tiết đơn hàng</h2>
    <div class="alert alert-success">Chúc mừng bạn đã đặt hàng thành công!</div>

    <h3>Thông tin người nhận</h3>
    <table class="table table-bordered">
        <tr><th>Tên khách hàng</th><td><?= htmlspecialchars($order['fullname']) ?></td></tr>
        <tr><th>Email</th><td><?= htmlspecialchars($order['email']) ?></td></tr>
        <tr><th>Số điện thoại</th><td><?= htmlspecialchars($order['phone']) ?></td></tr>
        <tr><th>Địa chỉ</th><td><?= htmlspecialchars($order['address']) ?></td></tr>
        <tr><th>Ngày đặt hàng</th><td><?= $order['date_order'] ?></td></tr>
    </table>

    <h3>Chi tiết sản phẩm</h3>
    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>Sản phẩm</th>
                <th>Giá</th>
                <th>Giảm giá (%)</th>
                <th>Số lượng</th>
                <th>Tổng cộng</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $sqlProducts = "SELECT p.name AS nameProduct, p.price, p.saleprice, po.quantity
                        FROM product_order po
                        LEFT JOIN products p ON po.product_id = p.id
                        WHERE po.order_id = $idOrder";
        $resProducts = mysqli_query($conn, $sqlProducts);

        $total = 0;
        $totalDiscount = 0;
        $totalPay = 0;

        while ($prod = mysqli_fetch_assoc($resProducts)) {
            $saleAmount = $prod['price'] * $prod['saleprice'] / 100;
            $totalDiscountItem = $saleAmount * $prod['quantity'];
            $totalItem = $prod['price'] * $prod['quantity'] - $totalDiscountItem;

            $total += $prod['price'] * $prod['quantity'];
            $totalDiscount += $totalDiscountItem;
            $totalPay += $totalItem;
        ?>
            <tr>
                <td><?= htmlspecialchars($prod['nameProduct']) ?></td>
                <td><?= number_format($prod['price']) ?></td>
                <td><?= $prod['saleprice'] ?>%</td>
                <td><?= $prod['quantity'] ?></td>
                <td><?= number_format($totalItem) ?></td>
            </tr>
        <?php } ?>
            <tr>
                <td colspan="4" style="text-align:right"><strong>Tổng chưa giảm:</strong></td>
                <td><?= number_format($total) ?></td>
            </tr>
            <tr>
                <td colspan="4" style="text-align:right"><strong>Tổng giảm:</strong></td>
                <td><?= number_format($totalDiscount) ?></td>
            </tr>
            <tr>
                <td colspan="4" style="text-align:right"><strong>Tổng thanh toán:</strong></td>
                <td><?= number_format($totalPay) ?></td>
            </tr>
        </tbody>
    </table>

    <p><a href="index.php" class="btn btn-success">Trở về trang chủ</a></p>
</div>
</body>
</html>
