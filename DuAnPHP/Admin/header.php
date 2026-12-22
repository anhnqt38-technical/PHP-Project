
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../model/connect.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Đếm liên hệ chưa đọc
$newContacts = 0;

$sqlContacts = "SELECT COUNT(*) AS newContacts FROM contacts WHERE status = 0";
$resultContacts = mysqli_query($conn, $sqlContacts);

if ($resultContacts) {
    $row = mysqli_fetch_assoc($resultContacts);
    $newContacts = (int)$row['newContacts'];
}

// Đếm đơn hàng mới
$newOrders = 0;

$sqlOrders = "SELECT COUNT(*) AS newOrders FROM view_groupby_idorder WHERE status = 0";
$resultOrders = mysqli_query($conn, $sqlOrders);

if ($resultOrders) {
    $row = mysqli_fetch_assoc($resultOrders);
    $newOrders = (int)$row['newOrders'];
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Admin - Fashion MyLiShop</title>

    <meta name="description" content="Trang quản lý Fashion MyLiShop">

    <link rel="icon" type="image/png" href="../images/logohong.png">

    <!-- Bootstrap -->
    <link href="bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu -->
    <link href="bower_components/metisMenu/dist/metisMenu.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="dist/css/sb-admin-2.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="bower_components/font-awesome/css/font-awesome.min.css" rel="stylesheet">

    <!-- DataTables -->
    <link href="bower_components/datatables-plugins/integration/bootstrap/3/dataTables.bootstrap.css" rel="stylesheet">

    <link href="bower_components/datatables-responsive/css/dataTables.responsive.css" rel="stylesheet">

    <style>
        a {
            color: #B4BCC8;
        }

        .top-message {
            position: absolute;
            top: 5px;
            background-color: #fff;
            border-radius: 100%;
            color: black;
            width: 18px;
            height: 18px;
            left: 10px;
            padding-left: 4px;
            font-size: 11px;
        }

        .navbar-default .navbar-nav > li > a {
            color: #B4BCC8;
        }
    </style>
</head>

<body>

<div id="wrapper">

    <!-- Navigation -->
    <nav class="navbar navbar-default navbar-static-top"
         role="navigation"
         style="margin-bottom: 0; background: #2b3643; border-color: #2b3643;">

        <div class="navbar-header">

            <button type="button"
                    class="navbar-toggle"
                    data-toggle="collapse"
                    data-target=".navbar-collapse">

                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>

            </button>

            <a class="navbar-brand" href="index.php" style="margin-top: -15px;">
                <img src="../images/logohong.png"
                     alt="MyLiShop"
                     width="150"
                     height="52">
            </a>

        </div>

        <!-- Thông báo phía trên -->
        <ul class="nav navbar-top-links navbar-right">

            <!-- Liên hệ -->
            <li>
                <a href="contact-new.php" title="Danh sách liên hệ mới">
                    <i class="fa fa-envelope-o" style="font-size: 20px;"></i>

                    <div class="top-message">
                        <?php echo $newContacts; ?>
                    </div>
                </a>
            </li>

            <!-- Đơn hàng -->
            <li>
                <a href="neworder.php" title="Đơn đặt hàng mới">
                    <i class="fa fa-building" style="font-size: 20px;"></i>

                    <div class="top-message">
                        <?php echo $newOrders; ?>
                    </div>
                </a>
            </li>

            <!-- Admin -->
            <li class="dropdown">

                <a class="dropdown-toggle"
                   data-toggle="dropdown"
                   href="#">

                    <i>
                        <?php
                        echo isset($_SESSION['usernameAdmin'])
                            ? htmlspecialchars($_SESSION['usernameAdmin'])
                            : 'Admin';
                        ?>
                    </i>

                    <i class="fa fa-user fa-fw"></i>
                    <i class="fa fa-caret-down"></i>

                </a>

                <ul class="dropdown-menu dropdown-user">
                    <li>
                        <a href="logout.php">
                            <i class="fa fa-sign-out fa-lg"></i>
                            Đăng xuất
                        </a>
                    </li>
                </ul>

            </li>

        </ul>

        <!-- Menu trái -->
        <div class="navbar-default sidebar"
             role="navigation"
             style="background: #364150;">

            <div class="sidebar-nav navbar-collapse">

                <ul class="nav" id="side-menu">

                    <li style="background-color: red;">
                        <a href="index.php" style="color: white;">
                            <i class="fa fa-dashboard fa-fw"></i>
                            Dashboard
                        </a>
                    </li>

                    <li>
                        <a href="category-list.php">
                            <i class="fa fa-bar-chart-o fa-fw"></i>
                            Danh mục sản phẩm
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            <i class="fa fa-cube fa-fw"></i>
                            Sản phẩm
                            <span class="fa arrow"></span>
                        </a>

                        <ul class="nav nav-second-level">

                            <li>
                                <a href="product-list.php">
                                    Danh sách sản phẩm
                                </a>
                            </li>

                            <li>
                                <a href="product-add.php">
                                    Thêm sản phẩm
                                </a>
                            </li>

                        </ul>
                    </li>

                    <li>
                        <a href="#">
                            <i class="fa fa-shopping-cart"></i>
                            Đơn hàng
                            <span class="fa arrow"></span>
                        </a>

                        <ul class="nav nav-second-level">

                            <li>
                                <a href="order-list.php">
                                    Danh sách đơn hàng
                                </a>
                            </li>

                            <li>
                                <a href="neworder.php">
                                    Đơn đặt hàng mới
                                </a>
                            </li>

                        </ul>
                    </li>

                    <li>
                        <a href="user-list.php">
                            <i class="fa fa-users fa-fw"></i>
                            Tài khoản người dùng
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            <i class="fa fa-comments-o"></i>
                            Liên hệ
                            <span class="fa arrow"></span>
                        </a>

                        <ul class="nav nav-second-level">

                            <li>
                                <a href="contact-list.php">
                                    Tin nhắn liên hệ
                                </a>
                            </li>

                            <li>
                                <a href="contact-new.php">
                                    Tin nhắn chưa đọc
                                </a>
                            </li>

                        </ul>
                    </li>

                </ul>

            </div>
        </div>

    </nav>

