<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="content-type" content="text/html;charset=UTF-8" />
    <title>Hariom Holiday</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="keywords" content="Free HTML Templates">
    <meta name="description" content="Free HTML Templates">

    <!-- Favicon -->
    <link rel="icon" href="img/favicon.ico">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css">

    <!-- Libraries Stylesheet -->
    <link rel="stylesheet" href="<?= BASE_URL ?>lib/owlcarousel/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css">

    <!-- Customized Bootstrap Stylesheet -->
    <link rel="stylesheet" href="<?= BASE_URL ?>css/style.css">
</head>

<body>

<!-- Topbar Start -->
<div class="container-fluid bg-light pt-3 pb-3 d-none d-lg-block">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 text-center text-lg-left mb-2 mb-lg-0">
                <div class="d-inline-flex align-items-center">
                    <p class="mb-0">
                        <i class="fa fa-envelope mr-2"></i>
                        <a href="mailto:bs6071500@gmail.com">bs6071500@gmail.com</a>
                    </p>
                    <span class="text-body px-3">|</span>
                    <p class="mb-0">
                        <i class="fa fa-phone-alt mr-2"></i>
                        <a href="tel:8860604047">+91 88606 04047</a>
                    </p>
                </div>
            </div>

            <div class="col-lg-6 text-center text-lg-right">
                <div class="d-inline-flex align-items-center">
                    <a class="text-primary px-3" href="javascript:void(0)"><i class="fab fa-facebook-f"></i></a>
                    <a class="text-primary px-3" href="javascript:void(0)"><i class="fab fa-twitter"></i></a>
                    <a class="text-primary px-3" href="javascript:void(0)"><i class="fab fa-linkedin-in"></i></a>
                    <a class="text-primary px-3" href="javascript:void(0)"><i class="fab fa-instagram"></i></a>
                    <a class="text-primary pl-3" href="javascript:void(0)"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Topbar End -->
<!-- Navbar Start -->
<div class="container-fluid position-relative nav-bar p-0">
    <div class="container-lg position-relative p-0 px-lg-3" style="z-index:9;">
        <nav class="navbar navbar-expand-lg bg-light navbar-light shadow-lg py-3 py-lg-0 pl-3 pl-lg-5">

            <!-- Logo -->
            <a href="<?= BASE_URL ?>" class="navbar-brand d-flex align-items-center">
                <img src="<?= BASE_URL ?>img/logo.png" alt="Hariom Holiday" class="navbar-logo navbar-logo-lg">
            </a>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-between px-3" id="navbarCollapse">
                <div class="navbar-nav ml-auto py-0">

                    <!-- Home -->
                    <a href="<?= BASE_URL ?>" class="nav-item nav-link ">Home</a>

                    <!-- About -->
                    <a href="<?= BASE_URL ?>about-us" class="nav-item nav-link">About Us</a>

                    <!-- Packages Dropdown -->
                    <div class="nav-item dropdown">
                        <a href="javascript:void(0)" class="nav-link dropdown-toggle" data-toggle="dropdown">
                            Packages
                        </a>

                        <div class="dropdown-menu border-0 rounded-0 m-0">

                            <!-- All Packages -->
                            <a href="<?= BASE_URL ?>packages" class="dropdown-item font-weight-bold">
                                All Packages
                            </a>

                            <div class="dropdown-divider"></div>

                            <!-- City Packages -->
                            <a href="<?= BASE_URL ?>packages/kashmir" class="dropdown-item">Kashmir</a>
                            <a href="<?= BASE_URL ?>packages/goa" class="dropdown-item">Goa</a>
                            <a href="<?= BASE_URL ?>packages/uttarakhand" class="dropdown-item">Uttarakhand</a>
                            <a href="<?= BASE_URL ?>packages/himachal" class="dropdown-item">Himachal Pradesh</a>
                            <a href="<?= BASE_URL ?>packages/odisha" class="dropdown-item">Odisha</a>
                            <a href="<?= BASE_URL ?>packages/nainital" class="dropdown-item">Nainital</a>
                            <a href="<?= BASE_URL ?>packages/sikkim" class="dropdown-item">Sikkim</a>
                            <a href="<?= BASE_URL ?>packages/temple" class="dropdown-item">Temple Tours</a>

                        </div>
                    </div>

                    <!-- Blog -->
                    <a href="<?= BASE_URL ?>blog" class="nav-item nav-link">Blog</a>

                    <!-- Contact -->
                    <a href="<?= BASE_URL ?>contact" class="nav-item nav-link">Contact</a>

                </div>
            </div>
        </nav>
    </div>
</div>
<!-- Navbar End -->


