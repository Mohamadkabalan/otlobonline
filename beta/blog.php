<?php require_once __DIR__ . '/app.php'; ?>
<!doctype html>
<html class="no-js" lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <title>Blog || Otlob Online</title>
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
                                <p>Blog</p>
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
                                    <li class="shop-pro">Blog</li>
                                </ul>
                            </div>
                        </div>
                        <!--end-shop-head-->
                    </div>
                </div>
            </div>
            <!--end-single-heading-->
            <!--start-shop-product-area-->
            <div class="shop-product-area">
                <div class="container">
                    <div class="blog-all-wrap">
                        <div class="row">
                            <div class="col-lg-3 col-md-3 col-sm-4 col-xs-12">
                                <!--start-search-option-->
                                <div id="search-category-wrap">
                                    <form class="header-search-box-blog" action="#" method="post">
                                        <input type="search" placeholder="Search here..." id="text- search" name="search">
                                        <button id="btn-search-category-blog" type="submit">
                                            <i class="fa fa-search"></i>
                                        </button>
                                    </form>
                                </div>
                                <!--end-search-option-->
                                <div class="left-sidebar blog">
                                    <!-- Shop-Layout-start -->
                                    <div class="shop-layout">
                                        <div class="layout-title">
                                            <h2>Category</h2>
                                        </div>
                                        <div class="layout-list">
                                            <ul>
                                                <li><a href="#">Bags</a><span>(9)</span></li>
                                                <li><a href="#">Tops & Tees</a><span>(8)</span></li>
                                                <li><a href="#">Shirts</a><span>(10)</span></li>
                                                <li><a href="#">Polo Shirts</a><span>(12)</span></li>
                                                <li><a href="#">jeans pants</a><span>(15)</span></li>
                                                <li><a href="#">Handbags</a><span>(17)</span></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <!-- Shop-Layout-end -->
                                    <!-- Shop-Layout-start -->
                                    <div class="shop-layout">
                                        <div class="layout-title">
                                            <h2>Recent Post</h2>
                                        </div>
                                        <div class="layout-list recent-post">
                                            <ul>
                                                <!--start-OurStore-post-->
                                                <li>
                                                    <div class="row">
                                                        <div class="col-sm-4 col-xs-4 pad-right">
                                                            <div class="post-thumb">
                                                                <a href="#"><img src="images/recent/1.jpg" alt="blog"></a>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-8 col-xs-8 pad-left">
                                                            <div class="post-info">
                                                                <a href="#">Blog image post</a>
                                                                <span class="re-date">September 10, 2017</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                                <!--end-OurStore-post-->
                                                <!--start-OurStore-post-->
                                                <li>
                                                    <div class="row">
                                                        <div class="col-sm-4 col-xs-4 pad-right">
                                                            <div class="post-thumb">
                                                                <a href="#"><img src="images/recent/2.jpg" alt="blog"></a>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-8 col-xs-8 pad-left">
                                                            <div class="post-info">
                                                                <a href="#">Blog image post</a>
                                                                <span class="re-date">September 10, 2017</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                                <!--end-OurStore-post-->
                                                <!--start-OurStore-post-->
                                                <li>
                                                    <div class="row">
                                                        <div class="col-sm-4 col-xs-4 pad-right">
                                                            <div class="post-thumb">
                                                                <a href="#"><img src="images/recent/3.jpg" alt="blog"></a>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-8 col-xs-8 pad-left">
                                                            <div class="post-info">
                                                                <a href="#">Blog image post</a>
                                                                <span class="re-date">September 10, 2017</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                                <!--end-OurStore-post-->
                                            </ul>
                                        </div>
                                    </div>
                                    <!-- Shop-Layout-end -->
                                    <!-- Shop-Layout-start -->
                                    <div class="shop-layout">
                                        <div class="layout-title">
                                            <h2>Popular Tags</h2>
                                        </div>
                                        <div class="tag-area blog-tag">
                                            <ul>
                                                <li><a href="#">men</a></li>
                                                <li><a href="#">women</a></li>
                                                <li><a href="#">Clothing</a></li>
                                                <li><a href="#">accessories</a></li>
                                                <li><a href="#">fashion</a></li>
                                                <li><a href="#">top</a></li>
                                                <li><a href="#">Gallery</a></li>
                                                <li><a href="#">new</a></li>
                                                <li><a href="#">furniture</a></li>
                                                <li><a href="#">footwear</a></li>
                                                <li><a href="#">Jewellery</a></li>
                                                <li><a href="#">kid</a></li>
                                                <li><a href="#">sports</a></li>
                                                <li><a href="#">Electronics</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <!-- Shop-Layout-end -->
                                    <!-- Shop-Layout-start -->
                                    <div class="shop-layout">
                                        <div class="layout-title">
                                            <h2>Blog Archives</h2>
                                        </div>
                                        <div class="layout-list">
                                            <ul>
                                                <li><a href="#">January 2017</a></li>
                                                <li><a href="#">December 2017</a></li>
                                                <li><a href="#">November 2015</a></li>
                                                <li><a href="#">September 2014</a></li>
                                                <li><a href="#">August 2013</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <!-- Shop-Layout-end -->
                                </div>
                                <!-- End-Left-Sidebar -->
                                <!-- Shop-Layout-Banner-start -->
                                <div class="shop-banner-area banner-r-b">
                                    <div class="single-banner">
                                        <div class="single-banner">
                                            <a href="#"><img alt="Hi Guys" src="images/banner/18.jpg" /></a>
                                        </div>
                                    </div>
                                </div>
                                <!-- Shop-Layout-Banner-end -->
                            </div>
                            <div class="col-lg-9 col-md-9 col-sm-8 col-xs-12">
                                <div class="blog-page-area">
                                    <!--start-single-blog-area-->
                                    <div class="single-blog margin-blog">
                                        <div class="blog-img">
                                            <a href="#"><img src="images/blog/6.jpg" alt=""></a>
                                            <div class="blog-up-text">
                                                <span class="date">21</span>
                                                <span class="month">February</span>
                                            </div>
                                        </div>
                                        <div class="blog-inner-content">
                                            <div class="blog-inner-text">
                                                <div class="blog-title">
                                                    <a href="#"><h4>Lorem Ipsum is not simply random. </h4></a>
                                                </div>
                                                <div class="post-time">
                                                    <span class="post-date"><i class="fa fa-user"></i> Posted By Admin</span>
                                                    <span class="comment"><i class="fa fa-comment-o"></i> <a href="#">21 Comments</a></span>
                                                </div>
                                            </div>
                                            <div class="blog-pragraph">
                                                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Tempore dolore et veniam facere voluptatem voluptatibus nulla nesciunt expedita ad vitae, beatae voluptas perspiciatis iste voluptates quas pariatur, accusantium aliquam reiciendis quasi, vero sint. Laborum cupiditate quis fuga nesciunt atque dicta nobis dolorem enim excepturi ipsam amet perferendis iure, non quasi.</p>
                                            </div>
                                            <div class="blog-button">
                                                <a class="blog-readmore" href="#">read more <span><i class="fa fa-long-arrow-right"></i></span></a>
                                            </div>
                                        </div>
                                    </div>
                                    <!--end-single-blog-area-->
                                    <!--start-single-blog-area-->
                                    <div class="single-blog margin-blog">
                                        <!--start-video-clip-->
                                        <div class="youtube-video">
                                            <iframe src="https://www.youtube.com/embed/7e90gBu4pas" allowfullscreen>
                                            </iframe>
                                        </div>
                                        <!--end-video-clip-->
                                        <div class="blog-inner-content">
                                            <div class="blog-inner-text">
                                                <div class="blog-title">
                                                    <a href="#"><h4>Post With Video</h4></a>
                                                </div>
                                                <div class="post-time">
                                                    <span class="post-date"><i class="fa fa-user"></i> Posted By Admin</span>
                                                    <span class="comment"><i class="fa fa-comment-o"></i> <a href="#">21 Comments</a></span>
                                                     <span class="da-yar">23-06-17</span>
                                                </div>
                                            </div>
                                            <div class="blog-pragraph">
                                                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Tempore dolore et veniam facere voluptatem voluptatibus nulla nesciunt expedita ad vitae, beatae voluptas perspiciatis iste voluptates quas pariatur, accusantium aliquam reiciendis quasi, vero sint. Laborum cupiditate quis fuga nesciunt atque dicta nobis dolorem enim excepturi ipsam amet perferendis iure, non quasi.</p>
                                            </div>
                                            <div class="blog-button">
                                                <a class="blog-readmore" href="#">read more <span><i class="fa fa-long-arrow-right"></i></span></a>
                                            </div>
                                        </div>
                                    </div>
                                    <!--end-single-blog-area-->
                                    <!--start-single-blog-area-->
                                    <div class="single-blog margin-blog">
                                        <!--start-audio-clip-->
                                        <div class="blog-audio">
                                            <audio controls="">
                                                <source src="audio/1.MP3" type="audio/mp3">
                                            </audio>
                                        </div>
                                        <!--end-audio-clip-->
                                        <div class="blog-inner-content">
                                            <div class="blog-inner-text">
                                                <div class="blog-title">
                                                    <a href="#"><h4>POST WITH AUDIO </h4></a>
                                                </div>
                                                <div class="post-time">
                                                    <span class="post-date"><i class="fa fa-user"></i> Posted By Admin</span>
                                                    <span class="comment"><i class="fa fa-comment-o"></i> <a href="#">21 Comments</a></span>
                                                    <span class="da-yar">23-06-17</span>
                                                </div>
                                            </div>
                                            <div class="blog-pragraph">
                                                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Tempore dolore et veniam facere voluptatem voluptatibus nulla nesciunt expedita ad vitae, beatae voluptas perspiciatis iste voluptates quas pariatur, accusantium aliquam reiciendis quasi, vero sint. Laborum cupiditate quis fuga nesciunt atque dicta nobis dolorem enim excepturi ipsam amet perferendis iure, non quasi.</p>
                                            </div>
                                            <div class="blog-button">
                                                <a class="blog-readmore" href="#">read more <span><i class="fa fa-long-arrow-right"></i></span></a>
                                            </div>
                                        </div>
                                    </div>
                                    <!--end-single-blog-area-->
                                    <!--start-single-blog-area-->
                                    <div class="latest-blog-wra">
                                        <div class="row">
                                            <div class="blog-carousel-2 indicator">
                                                <!--start-single-blog-area-->
                                                <div class="col-md-6 col-sm-6 col-xs-12">
                                                    <div class="single-blog blog-w">
                                                        <div class="blog-img">
                                                            <a href="#"><img src="images/blog/1.jpg" alt=""></a>
                                                            <div class="blog-up-text blog-small">
                                                                <span class="date">23</span>
                                                                <span class="month">June</span>
                                                            </div>
                                                        </div>
                                                        <div class="blog-inner-content">
                                                            <div class="blog-title">
                                                                <a href="#"><h4>Post With Gallery</h4></a>
                                                            </div>
                                                            <div class="post-time">
                                                                <span title="posted by admin" class="post-date"><i class="fa fa-user"></i>Posted <a href="#">By Admin</a></span>
                                                                <span title="comment" class="comment"><i class="fa fa-comment-o"></i> <a href="#">23</a></span>
                                                                <span title="likes" class="likes"><i class="fa fa-heart-o"></i> <a href="#">3</a></span>
                                                                <span title="share" class="share"><i class="fa fa-share-alt"></i> <a href="#">5</a></span>
                                                                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has.</p>
                                                            </div>
                                                            <div class="blog-button">
                                                                <a class="blog-readmore" href="#">Read More <span><i class="fa fa-angle-double-right"></i></span></a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--end-single-blog-area-->
                                                <!--start-single-blog-area-->
                                                <div class="col-md-6 col-sm-6 col-xs-12">
                                                    <div class="single-blog blog-w">
                                                        <div class="blog-img">
                                                            <a href="#"><img src="images/blog/2.jpg" alt=""></a>
                                                            <div class="blog-up-text blog-small">
                                                                <span class="date">23</span>
                                                                <span class="month">June</span>
                                                            </div>
                                                        </div>
                                                        <div class="blog-inner-content">
                                                            <div class="blog-title">
                                                                <a href="#"><h4>Post With Gallery</h4></a>
                                                            </div>
                                                            <div class="post-time">
                                                                <span title="posted by admin" class="post-date"><i class="fa fa-user"></i>Posted <a href="#">By Admin</a></span>
                                                                <span title="comment" class="comment"><i class="fa fa-comment-o"></i> <a href="#">23</a></span>
                                                                <span title="likes" class="likes"><i class="fa fa-heart-o"></i> <a href="#">3</a></span>
                                                                <span title="share" class="share"><i class="fa fa-share-alt"></i> <a href="#">5</a></span>
                                                                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has.</p>
                                                            </div>
                                                            <div class="blog-button">
                                                                <a class="blog-readmore" href="#">Read More <span><i class="fa fa-angle-double-right"></i></span></a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--end-single-blog-area-->
                                                <!--start-single-blog-area-->
                                                <div class="col-md-6 col-sm-6 col-xs-12">
                                                    <div class="single-blog blog-w">
                                                        <div class="blog-img">
                                                            <a href="#"><img src="images/blog/3.jpg" alt=""></a>
                                                            <div class="blog-up-text blog-small">
                                                                <span class="date">23</span>
                                                                <span class="month">June</span>
                                                            </div>
                                                        </div>
                                                        <div class="blog-inner-content">
                                                            <div class="blog-title">
                                                                <a href="#"><h4>Post With Gallery</h4></a>
                                                            </div>
                                                            <div class="post-time">
                                                                <span title="posted by admin" class="post-date"><i class="fa fa-user"></i>Posted <a href="#">By Admin</a></span>
                                                                <span title="comment" class="comment"><i class="fa fa-comment-o"></i> <a href="#">23</a></span>
                                                                <span title="likes" class="likes"><i class="fa fa-heart-o"></i> <a href="#">3</a></span>
                                                                <span title="share" class="share"><i class="fa fa-share-alt"></i> <a href="#">5</a></span>
                                                                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has.</p>
                                                            </div>
                                                            <div class="blog-button">
                                                                <a class="blog-readmore" href="#">Read More <span><i class="fa fa-angle-double-right"></i></span></a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--end-single-blog-area-->
                                                <!--start-single-blog-area-->
                                                <div class="col-md-6 col-sm-6 col-xs-12">
                                                    <div class="single-blog blog-w">
                                                        <div class="blog-img">
                                                            <a href="#"><img src="images/blog/4.jpg" alt=""></a>
                                                            <div class="blog-up-text blog-small">
                                                                <span class="date">23</span>
                                                                <span class="month">June</span>
                                                            </div>
                                                        </div>
                                                        <div class="blog-inner-content">
                                                            <div class="blog-title">
                                                                <a href="#"><h4>Post With Gallery</h4></a>
                                                            </div>
                                                            <div class="post-time">
                                                                <span title="posted by admin" class="post-date"><i class="fa fa-user"></i>Posted <a href="#">By Admin</a></span>
                                                                <span title="comment" class="comment"><i class="fa fa-comment-o"></i> <a href="#">23</a></span>
                                                                <span title="likes" class="likes"><i class="fa fa-heart-o"></i> <a href="#">3</a></span>
                                                                <span title="share" class="share"><i class="fa fa-share-alt"></i> <a href="#">5</a></span>
                                                                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has.</p>
                                                            </div>
                                                            <div class="blog-button">
                                                                <a class="blog-readmore" href="#">Read More <span><i class="fa fa-angle-double-right"></i></span></a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--end-single-blog-area-->
                                            </div>
                                        </div>
                                    </div>
                                    <!--end-single-blog-area-->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--shop-product-area-end-->
            <!--Start-pagination-area-->
            <div class="pagination-wrap">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="blog-pagination">
                                <div class="shop-breadcrumb">
                                    <ul>
                                        <li class="active"><a href="#">1</a></li>
                                        <li><a href="#">2</a></li>
                                        <li><a href="#">3</a></li>
                                        <li><a href="#">4</a></li>
                                        <li><a href="#">5</a></li>
                                        <li><a href="#">6</a></li>
                                        <li><a href="#"><i class="fa fa-angle-right"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--End-pagination-area-->
            <!--Start-newsletter-wrap-->
            <div class="news-letter-wrap shop-news text-center">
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
        <!-- isotope.pkgd.min -->
        <script src="js/isotope.pkgd.min.js"></script>
		<!-- wow js -->
        <script src="js/wow.min.js"></script>
		<!-- plugins js -->
        <script src="js/plugins.js"></script>
		<!-- main js -->
        <script src="js/main.js"></script>
    </body>
</html>
