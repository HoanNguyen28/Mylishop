<?php
// Khởi tạo session nếu chưa có
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kết nối database nếu chưa có
if (!isset($conn)) {
    require_once('connect.php');
}

// Đếm số sản phẩm trong giỏ hàng
$cart_count = isset($_SESSION['cart']) && is_array($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>
<!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<!-- Font Awesome 6 CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

<header class="sticky-top bg-white shadow-sm">
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <!-- Logo -->
            <a class="navbar-brand" href="index.php">
                <img src="images/logohong.png" alt="MyLiShop Logo" height="50" />
            </a>

            <!-- Mobile Toggle -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Main Navigation -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="index.php">Trang chủ</a></li>
                    <li class="nav-item"><a class="nav-link" href="products.php?category=1">Thời trang nam</a></li>
                    <li class="nav-item"><a class="nav-link" href="products.php?category=2">Thời trang nữ</a></li>
                    <li class="nav-item"><a class="nav-link" href="products.php?category=3">Hàng mới về</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Liên hệ</a></li>
                </ul>

                <!-- Search -->
                <form class="d-flex me-3" action="search.php" method="get">
                    <input class="form-control me-2" type="search" name="search" placeholder="Tìm kiếm..." />
                    <button class="btn btn-outline-primary" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </form>

                <!-- User & Cart -->
                <div class="d-flex align-items-center">
                    <!-- User -->
                    <?php if (isset($_SESSION['username'])): ?>
                        <!-- Dropdown khi đã đăng nhập -->
                        <div class="dropdown">
                            <a href="#" class="btn btn-outline-primary position-relative" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user"></i> <?= htmlspecialchars($_SESSION['username']) ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="profile.php">Tài khoản</a></li>
                                <li><a class="dropdown-item" href="logout.php">Đăng xuất</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <!-- Chưa đăng nhập: click đi login.php -->
                        <a href="login.php" class="btn btn-outline-primary position-relative" aria-label="Tài khoản">
                            <i class="fas fa-user"></i>
                        </a>
                    <?php endif; ?>

                    <!-- Cart -->
                    <a href="view-cart.php" class="btn btn-outline-primary ms-2 position-relative" aria-label="Giỏ hàng">
                        <i class="fas fa-shopping-cart"></i>
                        <?php if ($cart_count > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                <?= $cart_count ?>
                                <span class="visually-hidden">sản phẩm trong giỏ hàng</span>
                            </span>
                        <?php endif; ?>
                    </a>
                </div>
            </div>
        </div>
    </nav>
</header>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
