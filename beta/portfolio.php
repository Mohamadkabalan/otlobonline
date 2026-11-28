<?php require_once __DIR__ . '/app.php'; ?>
<!doctype html>
<html class="no-js" lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <title>Portfolio || Otlob Online</title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,400i,500,700" rel="stylesheet">
		<link href="https://fonts.googleapis.com/css?family=Raleway:300,400,500,600,700,800i" rel="stylesheet">

        <!-- favicon icon -->
        <link rel="shortcut icon" type="images/png" href="images/favicon.ico">

		<!-- all css here -->
		<link rel="stylesheet" href="style.css">
		<!-- modernizr css -->
        <script src="js/vendor/modernizr-2.8.3.min.js"></script>
    </head>
    <body>
        <!--[if lt IE 8]>
            <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
        <![endif]-->
        <!-- Add your site or application content here -->
        <!--Start-Preloader-area-->
        <div class="preloader">
            <div class="loading-center">
                <div class="loading-center-absolute">
                    <div class="object object_one"></div>
                    <div class="object object_two"></div>
                    <div class="object object_three"></div>
                </div>
            </div>
        </div>
        <!--end-Preloader-area-->
        <!--header-area-start-->
        <!--Start-main-wrapper-->
        <div class="blog-page">
            <!--Start-Header-area-->
            <?php include("header.php"); ?>
            <!--End-Header-area-->
            <!--start-single-heading-banner-->
            <div class="single-banner-top">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12  text-center">
                            <div class="single-ban-top-content">
                                <p>Portfolio</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end-single-heading-banner-->
            <!--start-single-heading-->
            <div class="signle-heading">
                <div class="container">
                    <div class="row">
                        <!--start-shop-head -->
                        <div class="col-lg-12">
                            <div class="shop-head-menu">
                                <ul>
                                    <li><i class="fa fa-home"></i><a class="shop-home" href="index.php"><span>Home</span></a><span><i class="fa fa-angle-right"></i></span></li>
                                    <li class="shop-pro">Portfolio</li>
                                </ul>
                            </div>
                        </div>
                        <!--end-shop-head-->
                    </div>
                </div>
            </div>
            <!--end-single-heading-->
            <!--start-portfolio-area-->
            <div class="isotope-area" id="latest-work">
                <div class="container">
                    <div class="isotop-headign-area">
                        <div class="row">
                            <div class="col-md-12 col-sm-12 col-xs-12 text-center">
                                <div class="section-title iso-title">
                                    <h1>Portfolio</h1>
                                </div>
                            </div>
                            <div class="col-md-12 col-sm-12 col-xs-12 text-center">
                                <div class="isotop-manu">
                                    <ul>
                                        <li data-filter="*" class="active">All</li>
                                        <li data-filter=".jquery">Jquery</li>
                                        <li data-filter=".wordpress">Wordpress</li>
                                        <li data-filter=".magento">Magento</li>
                                        <li data-filter=".html">Html</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 col-sm-12 co-xs-12">
                            <div class="isotop-items">
                                <!--start-single-portfolio-->
                                <div class="single-item  jquery wordpress">
                                    <h3 class="isotop-title"><a href="project-details.html">User Experience</a></h3>
                                    <a href="#"><img src="images/portfolio/1.jpg" class="img-responsive" alt="Hi Jhon"></a>
                                    <a href="portfolio-details.php" class="isotop-effect"></a>
                                </div>
                                <!--end-single-portfolio-->
                                <!--start-single-portfolio-->
                                <div class="single-item  magento html">
                                   <h3 class="isotop-title"><a href="project-details.html">Gadget and Gears</a></h3>
                                    <a href="#"><img src="images/portfolio/2.jpg" class="img-responsive" alt="Hi Jhon"></a>
                                    <a href="portfolio-details.php" class="isotop-effect"></a>
                                </div>
                                <!--end-single-portfolio-->
                                <!--start-single-portfolio-->
                                <div class="single-item  jquery">
                                    <h3 class="isotop-title"><a href="project-details.html">User Analysis</a></h3>
                                    <a href="#"><img src="images/portfolio/3.jpg" class="img-responsive" alt="Hi Jhon"></a>
                                    <a href="portfolio-details.php" class="isotop-effect"></a>
                                </div>
                                <!--end-single-portfolio-->
                                <!--start-single-portfolio-->
                                <div class="single-item  jquery magento html">
                                    <h3 class="isotop-title"><a href="project-details.html">Food Court</a></h3>
                                    <a href="#"><img src="images/portfolio/4.jpg" class="img-responsive" alt="Hi Jhon"></a>
                                    <a href="portfolio-details.php" class="isotop-effect"></a>
                                </div>
                                <!--end-single-portfolio-->
                                <!--start-single-portfolio-->
                                <div class="single-item  magento jquery html">
                                    <h3 class="isotop-title"><a href="project-details.html">Corporate</a></h3>
                                    <a href="#"><img src="images/portfolio/5.jpg" class="img-responsive" alt="Hi Jhon"></a>
                                    <a href="portfolio-details.php" class="isotop-effect"></a>
                                </div>
                                <!--end-single-portfolio-->
                                <!--start-single-portfolio-->
                                <div class="single-item  wordpress magento ">
                                    <h3 class="isotop-title"><a href="project-details.html">Flow Chart</a></h3>
                                    <a href="#"><img src="images/portfolio/6.jpg" class="img-responsive" alt="Hi Jhon"></a>
                                    <a href="portfolio-details.php" class="isotop-effect"></a>
                                </div>
                                <!--end-single-portfolio-->
                                <!--start-single-portfolio-->
                                <div class="single-item  wordpress html magento ">
                                    <h3 class="isotop-title"><a href="project-details.html">Studio</a></h3>
                                    <a href="#"><img src="images/portfolio/7.jpg" class="img-responsive" alt="Hi Jhon"></a>
                                    <a href="portfolio-details.php" class="isotop-effect"></a>
                                </div>
                                <!--end-single-portfolio-->
                                <!--start-single-portfolio-->
                                <div class="single-item html wordpress">
                                    <h3 class="isotop-title"><a href="project-details.html">Design</a></h3>
                                    <a href="#"><img src="images/portfolio/8.jpg" class="img-responsive" alt="Hi Jhon"></a>
                                    <a href="portfolio-details.php" class="isotop-effect"></a>
                                </div>
                                <!--end-single-portfolio-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end-portfolio-area-->
            <!--Start-newsletter-wrap-->
            <div class="news-letter-wrap isotop-news text-center">
                <div class="container">
                    <div class="row">
                        <div class="news-subscribe">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <div class="letter-text">
                                    <h3><span class="h-color">Don't</span> Miss Out <br> <span><img src="images/newsletter/1.png" alt=""></span></h3>
                                    <p>Subscribe for the latest styles and sales, plus get <span class="h-color">30%</span> offer <br> your first order.</p>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <div class="email-area">
                                    <form class="input-group" action="#" method="post">
                                        <span class="input-group-addon icon-envlop">
                                        <i class="fa fa-envelope-o"></i>
                                        </span>
                                        <input type="email" class="form-control form_text" placeholder="Enter your email address">
                                        <input type="submit" class="submit" value="Sign up">
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--End-newsletter-wrap-->
            <!--Start-footer-wrap-->
            <?php include("footer.php"); ?>
            <!--End-footer-wrap-->

        </div>
        <!--End-main-wrapper-->


		<!-- all js here -->
		<!-- jquery latest version -->
        <script src="js/vendor/jquery-1.12.0.min.js"></script>
		<!-- bootstrap js -->
        <script src="js/bootstrap.min.js"></script>
		<!-- owl.carousel js -->
        <script src="js/owl.carousel.min.js"></script>
		<!-- meanmenu.js -->
        <script src="js/jquery.meanmenu.js"></script>
		<!-- nivo.slider.js -->
        <script src="lib/js/jquery.nivo.slider.js" type="text/javascript"></script>
        <script src="lib/home.js" type="text/javascript"></script>
		<!-- jquery-ui js -->
        <script src="js/jquery-ui.min.js"></script>
		<!-- scrollUp.min.js -->
        <script src="js/jquery.scrollUp.min.js"></script>
		<!-- jquery.parallax.js -->
        <script src="js/jquery.parallax.js"></script>
		<!-- sticky.js -->
        <script src="js/jquery.sticky.js"></script>
		<!-- jquery.simpleGallery.min.js -->
        <script src="js/jquery.simpleGallery.min.js"></script>
        <script src="js/jquery.simpleLens.min.js"></script>
        <!-- countdown.min.js -->
        <script src="js/jquery.countdown.min.js"></script>
        <!-- isotope.pkgd.min.js -->
        <script src="js/isotope.pkgd.min.js"></script>
		<!-- wow js -->
        <script src="js/wow.min.js"></script>
		<!-- plugins js -->
        <script src="js/plugins.js"></script>
		<!-- main js -->
        <script src="js/main.js"></script>
    </body>
</html>
