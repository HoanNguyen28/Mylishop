<?php 
    require_once('model/connect.php');
    session_start(); // cần cho $_SESSION
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>MyLiShop Fashion</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="My đẹp trai">
    <meta name="author" content="Hôih My handsome">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="images/logohong.png">

    <!-- Bootstrap Core CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" 
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" 
          href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">

    <!-- JS -->
    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery-1.9.1.min.js"></script>
    <script src="js/mylishop.js" type="text/javascript"></script>

    <!-- Custom CSS -->
    <link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>
    <div class="container" style="margin-top:40px;">
        <div class="row">
            <div class="col-md-offset-3 col-md-6 col-sm-6 col-xs-12">
                <div class="panel panel-danger register">
                    
                    <!-- panel heading -->
                    <div class="panel-heading">
                        <center><h4><strong> ĐĂNG KÝ TÀI KHOẢN </strong></h4></center>
                    </div>
                    
                    <!-- form -->
                    <form action="register-back.php" method="POST" 
                          name="myForm" onsubmit="return validateForm();">
                        <div class="panel-body">
                            <div class="form-group">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-user-circle"></i></span>
                                    <input type="text" class="form-control" name="fullname" 
                                           placeholder="Nhập họ tên đầy đủ của bạn" required />
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                    <input type="text" class="form-control" name="username" 
                                           placeholder="Nhập tên đăng ký của bạn" required />
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-envelope"></i></span>
                                    <input type="email" class="form-control" name="email" 
                                           placeholder="Nhập email của bạn" required />
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-phone"></i></span>
                                    <input type="text" class="form-control" name="phone" 
                                           onkeypress="return event.charCode >= 48 && event.charCode <= 57"
                                           minlength="9" maxlength="11"
                                           placeholder="Nhập số điện thoại của bạn" required />
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-address-book"></i></span>
                                    <input type="text" class="form-control" name="address" 
                                           placeholder="Nhập địa chỉ của bạn" required />
                                </div>
                            </div>

                            <!-- password -->
                            <div class="row">
                                <div class="col-xs-12 col-sm-6">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fa fa-lock"></i></span>
                                            <input type="password" class="form-control" name="password" 
                                                   placeholder="Nhập mật khẩu của bạn" required />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xs-12 col-sm-6">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fa fa-lock"></i></span>
                                            <input type="password" class="form-control" name="confirmPassword" 
                                                   id="password_confirmation" 
                                                   placeholder="Nhập lại mật khẩu của bạn" required />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- button -->
                            <div class="form-group">
                                <input type="submit" class="btn btn-info btn-block btn-lg" 
                                       name="submit" value="Đăng ký">
                            </div>
                        </div>
                    </form>

                    <!-- panel-footer -->
                    <div class="panel-footer text-center">
                        <img src="images/logohong.png" width="230" height="110" alt="MyLiShop Logo">
                    </div>

                </div>
            </div>
        </div>
    </div>
</body>
</html>
