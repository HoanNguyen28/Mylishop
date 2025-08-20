<?php
// register-back.php

session_start();
require_once __DIR__ . '/model/connect.php'; // gọi file connect.php trong thư mục model

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lấy dữ liệu từ form
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $email    = trim($_POST['email'] ?? '');

    // Kiểm tra rỗng
    if ($username === '' || $password === '' || $email === '') {
        $_SESSION['error'] = "Vui lòng nhập đầy đủ thông tin!";
        header("Location: register.php");
        exit();
    }

    // Hash mật khẩu an toàn
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // Kiểm tra trùng username/email
    $stmt = $conn->prepare("SELECT id FROM users WHERE username=? OR email=? LIMIT 1");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $_SESSION['error'] = "Tên đăng nhập hoặc email đã tồn tại!";
        header("Location: register.php");
        exit();
    }

    // Thêm user mới
    $stmt = $conn->prepare("INSERT INTO users (username, password, email) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $passwordHash, $email);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Đăng ký thành công! Mời bạn đăng nhập.";
        header("Location: login.php");
        exit();
    } else {
        $_SESSION['error'] = "Lỗi khi đăng ký. Vui lòng thử lại!";
        header("Location: register.php");
        exit();
    }
} else {
    // Nếu truy cập trực tiếp
    header("Location: register.php");
    exit();
}
