<?php
ob_start();
session_start();
require_once __DIR__ . '/model/connect.php';

// Kiểm tra kết nối database
if (!$conn) {
    die("Kết nối database thất bại: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $_SESSION['error'] = "Vui lòng nhập tên đăng nhập và mật khẩu!";
        header("Location: login.php");
        exit();
    }

    // Chuẩn bị truy vấn an toàn
    if ($stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username=? LIMIT 1")) {
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($id, $user, $hash);
            $stmt->fetch();

            // Kiểm tra password hash
            if (password_verify($password, $hash)) {
                // Lưu session
                $_SESSION['username'] = $user;
                $_SESSION['id'] = $id;

                header("Location: index.php");
                exit();
            } else {
                $_SESSION['error'] = "Mật khẩu không đúng!";
                header("Location: login.php");
                exit();
            }
        } else {
            $_SESSION['error'] = "Tài khoản không tồn tại!";
            header("Location: login.php");
            exit();
        }

        $stmt->close();
    } else {
        $_SESSION['error'] = "Có lỗi xảy ra, vui lòng thử lại!";
        header("Location: login.php");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
?>
