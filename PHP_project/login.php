<?php
session_start();

// Nếu đã đăng nhập, chuyển về index
if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

// Lấy lỗi từ session (nếu có)
$error = "";
if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']); // xóa lỗi sau khi hiển thị
}

// Thông báo đăng ký thành công/thất bại
if (isset($_GET['rs'])) {
    echo "<script>alert('Bạn đã đăng ký thành công!');</script>";
    echo "<script>alert('Vui lòng đăng nhập để mua hàng!');</script>";
}
if (isset($_GET['rf'])) {
    echo "<script>alert('Đăng ký thất bại!');</script>";
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>MyLiShop Fashion</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="images/logohong.png">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel='stylesheet'
          href='https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.min.css'>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <div class="container-fluid header_top wow bounceIn" data-wow-delay="0.1s">
        <!-- Header trên cùng -->
        <div class="col-sm-10 col-md-10">
            <div class="header_top_left">
                <span><i class="fa fa-phone"></i></span>
                <span>01697 450 200 | 0926 055 983</span>&nbsp;&nbsp;&nbsp;
                <span><i class="fa fa-envelope-o" aria-hidden="true"></i></span>
                <span>admin@mylishop.com.vn</span>
            </div>
        </div>
        <div class="col-sm-2 col-md-2">
            <div class="header_top_right">
                <a href="https://www.facebook.com/" target="_blank" title="facebook"><i class="fa fa-facebook"></i></a>
                <a href="https://twitter.com/" target="_blank" title="twitter"><i class="fa fa-twitter"></i></a>
                <a href="https://www.rss.com/" target="_blank" title="rss"><i class="fa fa-rss"></i></a>
                <a href="https://www.youtube.com/" target="_blank" title="youtube"><i class="fa fa-youtube"></i></a>
                <a href="https://plus.google.com/" target="_blank" title="google"><i class="fa fa-google-plus"></i></a>
                <a href="https://linkedin.com/" target="_blank" title="linkedin"><i class="fa fa-linkedin"></i></a>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>

    <!-- Logo -->
    <div class="container">
        <div class="title">
            <a href="index.php" title="MyLiShop">
                <img src="images/logohong.png" width="260" height="180" alt="MyLiShop Logo">
            </a>
        </div>

        <!-- Phần tài khoản -->
        <div class="col-sm-12 col-md-12 account">
            <div class="row">
                <i class="fa fa-user fa-lg"></i>
                <a href="login.php"> Đăng nhập </a> &nbsp;
                <i class="fa fa-users fa-lg"></i>
                <a href="register.php"> Đăng ký </a>
            </div>
        </div>
        <div class="clearfix"></div>

        <!-- Menu -->
        <nav class="navbar navbar-default" role="navigation">
            <div class="container-fluid">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse"
                            data-target="#bs-example-navbar-collapse-1">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                </div>
                <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                    <ul class="nav navbar-nav">
                        <li><a href="index.php">Trang Chủ</a></li>
                        <li><a href="introduceshop.php">Dịch Vụ</a></li>
                        <li class="dropdown">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                Sản Phẩm <b class="fa fa-caret-down"></b>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a href="fashionboy.php"><i class="fa fa-caret-right"></i> Thời Trang Nam</a></li>
                                <li class="divider"></li>
                                <li><a href="fashiongirl.php"><i class="fa fa-caret-right"></i> Thời Trang Nữ</a></li>
                                <li class="divider"></li>
                                <li><a href="newproduct.php"><i class="fa fa-caret-right"></i> Hàng Mới Về</a></li>
                            </ul>
                        </li>
                        <li><a href="lienhe.php">Liên Hệ</a></li>
                    </ul>
                    <ul class="nav navbar-nav navbar-right">
                        <form role="search" action="search.php" method="get">
                            <div class="input-group header-search">
                                <input type="text" maxlength="50" name="query" id="searchs"
                                       class="form-control" placeholder="Nhập từ khóa..." style="font-size: 14px;">
                                <span class="input-group-btn">
                                    <button class="btn btn-default btn-search" type="submit">
                                        <span class="fa fa-search"></span>
                                    </button>
                                </span>
                            </div>
                        </form>
                    </ul>
                </div>
            </div>
        </nav>
    </div>
</header>

<div class="container" style="margin-top: 40px;">
    <div class="row">
        <div class="col-sm-6 col-md-4 col-md-offset-4">
            <div class="panel panel-danger">
                <div class="panel-heading">
                    <center><h4><strong> ĐĂNG NHẬP VÀO TÀI KHOẢN </strong></h4></center>
                    <?php if($error): ?>
                        <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
                    <?php endif; ?>
                </div>
                <div class="panel-body">
                    <form action="login-back.php" method="post" name="form-login" accept-charset="utf-8">
                        <div class="row">
                            <div class="col-sm-12 col-md-10 col-md-offset-1">
                                <div class="form-group">
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-user fa-lg"></i></span>
                                        <input type="text" name="username" class="form-control"
                                               placeholder="Tên đăng nhập của bạn" required />
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="input-form">
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fa fa-lock fa-lg"></i></span>
                                            <input type="password" name="password" class="form-control"
                                                   placeholder="Mật khẩu của bạn" required />
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <input type="submit" name="submit"
                                           class="btn btn-info btn-block btn-lg" value="Đăng nhập">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="panel-footer">
                    <p>Nếu bạn chưa có tài khoản. Vui lòng <a href="register.php"> Đăng ký </a></p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
