<?php
session_start();
require_once("model/connect.php");

// Khởi tạo biến
$idOrder = 0;
$infor = $_SESSION["infor"] ?? '';
$total = $_SESSION["total"] ?? 0;

// Hủy giỏ hàng
if (isset($_GET["idCancel"]) && $_GET["idCancel"] == 0) {
    unset($_SESSION["cart"]);
    header("Location: index.php");
    exit();
}

// Xử lý đặt hàng
if (isset($_GET["id"]) && $_GET["id"] == 0) {

    if (isset($_SESSION["username"])) {
        // Khách đã login
        $iduser = $_SESSION["id-user"];
        mysqli_query($conn, "INSERT INTO orders (total, date_order, user_id) VALUES ($total, NOW(), $iduser)");
        $idOrder = mysqli_insert_id($conn);
    } elseif (isset($_POST["checkout_submit"])) {
        // Khách chưa login
        $fullname = $_SESSION["name_cus"] ?? '';
        $email = $_SESSION["email_cus"] ?? '';
        $address = $_SESSION["address"] ?? '';
        $phone = $_SESSION["phone_cus"] ?? '';

        mysqli_query($conn, "INSERT INTO users (username, password, fullname, email, address, phone) 
                             VALUES ('', '', '$fullname', '$email', '$address', '$phone')");
        $user_id = mysqli_insert_id($conn);

        mysqli_query($conn, "INSERT INTO orders (total, date_order, user_id) VALUES ($total, NOW(), $user_id)");
        $idOrder = mysqli_insert_id($conn);
    }

    // Thêm sản phẩm vào product_order
    if (isset($_SESSION["cart"]) && $idOrder > 0) {
        foreach ($_SESSION["cart"] as $id => $qty) {
            mysqli_query($conn, "INSERT INTO product_order (product_id, order_id, quantity) VALUES ($id, $idOrder, $qty)");
        }
    }

    // Xóa session cart và thông tin khách
    unset($_SESSION["cart"]);
    unset($_SESSION["name_cus"]);
    unset($_SESSION["email_cus"]);
    unset($_SESSION["address"]);
    unset($_SESSION["phone_cus"]);

    header("Location: orderSuccess.php?idOrderDetail=$idOrder");
    exit();
}

// Xóa sản phẩm theo id
if (isset($_GET["id"]) && $_GET["id"] != 0) {
    $id = $_GET["id"];
    unset($_SESSION["cart"][$id]);
    header("Location: view-cart.php");
    exit();
}
?>
