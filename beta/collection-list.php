<?php require_once __DIR__ . '/app.php'; ?>
<!doctype html>
<html class="no-js" lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <title>Collection List || Otlob Online</title>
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
        <div class="blog-page collection">
            <!--Start-Header-area-->
            <?php include("header.php");?>
            <!--End-Header-area-->
            <!--start-single-heading-banner-->
            <div class="single-banner-top">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12 text-center">
                            <div class="single-ban-top-content">
                                <p>Collection List</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end-single-heading-banner-->
            <!--start-single-heading-->
            <div class="signle-heading collection-single">
                <div class="container">
                    <div class="row">
                        <!--start-shop-head -->
                        <div class="col-lg-12">
                            <div class="shop-head-menu">
                                <ul>
                                    <li><i class="fa fa-home"></i><a class="shop-home" href="index.php"><span>Home</span></a><span><i class="fa fa-angle-right"></i></span></li>
                                    <li class="shop-pro">Collection</li>
                                </ul>
                            </div>
                        </div>
                        <!--end-shop-head-->
                    </div>
                </div>
            </div>
            <!--end-single-heading-->
            <!--Start-top-catagories-wrap-->
            <div class="latest-products-wrap padding-t">
                <div class="container">
                    <div class="latest-content text-center">
                        <div class="section-heading">
                            <h3><span class="h-color">Women</span> Categories</h3>
                        </div>
                    </div>
                    <div class="row">
                        <div class="featured-carousel indicator">
                            <!-- Start-single-product -->
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <div class="single-product sold-out">
                                <div class="sale">Sale</div>
                                <div class="sale-border"></div>
                                    <div class="product-img-wrap">
                                        <a class="product-img" href="#"> <img src="images/product/2.jpg" alt="product-image" /></a>
                                        <div class="add-to-link">
                                            <a href="#">
                                                <div><i class="fa fa-heart"></i><span>Add to Wishlist</span></div>
                                            </a>
                                            <a data-toggle="modal" data-target="#productModal" href="#">
                                                <div><i class="fa fa-eye"></i><span>Quick view</span></div>
                                            </a>
                                            <a href="#">
                                                <div><i class="fa fa-random"></i><span>Add to compare</span></div>
                                            </a>
                                        </div>
                                        <div class="sold-text">
                                            <span>Sold <br> Out</span>
                                        </div>
                                    </div>
                                    <div class="product-info text-center">
                                        <div class="product-content">
                                            <a href="#"><h3 class="pro-name">Sample Product</h3></a>
                                            <div class="pro-rating">
                                                <ul>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star-half-o"></i></li>
                                                </ul>
                                            </div>
                                            <div class="pro-price">
                                                <span class="price-text">Price:</span>
                                                <span class="normal-price">$200.00</span>
                                                <span class="old-price"><del>$220.00</del></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End-single-product -->
                            <!-- Start-single-product -->
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <div class="single-product">
                                <div class="sale">Sale</div>
                                <div class="new">new</div>
                                <div class="sale-border"></div>
                                    <div class="product-img-wrap">
                                        <a class="product-img" href="#"> <img src="images/product/13.jpg" alt="product-image" /></a>
                                        <div class="add-to-link">
                                            <a href="#">
                                                <div><i class="fa fa-heart"></i><span>Add to Wishlist</span></div>
                                            </a>
                                            <a data-toggle="modal" data-target="#productModal" href="#">
                                                <div><i class="fa fa-eye"></i><span>Quick view</span></div>
                                            </a>
                                            <a href="#">
                                                <div><i class="fa fa-random"></i><span>Add to compare</span></div>
                                            </a>
                                        </div>
                                        <div class="add-to-cart">
                                            <a href="#" title="add to cart">
                                                <div><i class="fa fa-shopping-cart"></i><span>Add to cart</span></div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="product-info text-center">
                                        <div class="product-content">
                                            <a href="#"><h3 class="pro-name">Sample Product</h3></a>
                                            <div class="pro-rating">
                                                <ul>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star-half-o"></i></li>
                                                </ul>
                                            </div>
                                            <div class="pro-price">
                                                <span class="price-text">Price:</span>
                                                <span class="normal-price">$200.00</span>
                                                <span class="old-price"><del>$220.00</del></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End-single-product -->
                            <!-- Start-single-product -->
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <div class="single-product">
                                    <div class="product-img-wrap">
                                        <a class="product-img" href="#"> <img src="images/product/14.jpg" alt="product-image" /></a>
                                        <div class="add-to-link">
                                            <a href="#">
                                                <div><i class="fa fa-heart"></i><span>Add to Wishlist</span></div>
                                            </a>
                                            <a data-toggle="modal" data-target="#productModal" href="#">
                                                <div><i class="fa fa-eye"></i><span>Quick view</span></div>
                                            </a>
                                            <a href="#">
                                                <div><i class="fa fa-random"></i><span>Add to compare</span></div>
                                            </a>
                                        </div>
                                        <div class="add-to-cart">
                                            <a href="#" title="add to cart">
                                                <div><i class="fa fa-shopping-cart"></i><span>Add to cart</span></div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="product-info text-center">
                                        <div class="product-content">
                                            <a href="#"><h3 class="pro-name">Sample Product</h3></a>
                                            <div class="pro-rating">
                                                <ul>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star-half-o"></i></li>
                                                </ul>
                                            </div>
                                            <div class="pro-price">
                                                <span class="price-text">Price:</span>
                                                <span class="normal-price">$170.00</span>
                                                <span class="old-price"><del>$200.00</del></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End-single-product -->
                            <!-- Start-single-product -->
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <div class="single-product">
                                <div class="new">new</div>
                                    <div class="product-img-wrap">
                                        <a class="product-img" href="#"> <img src="images/product/8.jpg" alt="product-image" /></a>
                                        <div class="add-to-link">
                                            <a href="#">
                                                <div><i class="fa fa-heart"></i><span>Add to Wishlist</span></div>
                                            </a>
                                            <a data-toggle="modal" data-target="#productModal" href="#">
                                                <div><i class="fa fa-eye"></i><span>Quick view</span></div>
                                            </a>
                                            <a href="#">
                                                <div><i class="fa fa-random"></i><span>Add to compare</span></div>
                                            </a>
                                        </div>
                                        <div class="add-to-cart">
                                            <a href="#" title="add to cart">
                                                <div><i class="fa fa-shopping-cart"></i><span>Add to cart</span></div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="product-info text-center">
                                        <div class="product-content">
                                            <a href="#"><h3 class="pro-name">Sample Product</h3></a>
                                            <div class="pro-rating">
                                                <ul>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star-half-o"></i></li>
                                                </ul>
                                            </div>
                                            <div class="pro-price">
                                                <span class="price-text">Price:</span>
                                                <span class="normal-price">$200.00</span>
                                                <span class="old-price"><del>$220.00</del></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End-single-product -->
                            <!-- Start-single-product -->
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <div class="single-product">
                                <div class="sale">Sale</div>
                                <div class="sale-border"></div>
                                    <div class="product-img-wrap">
                                        <a class="product-img" href="#"> <img src="images/product/12.jpg" alt="product-image" /></a>
                                        <div class="add-to-link">
                                            <a href="#">
                                                <div><i class="fa fa-heart"></i><span>Add to Wishlist</span></div>
                                            </a>
                                            <a data-toggle="modal" data-target="#productModal" href="#">
                                                <div><i class="fa fa-eye"></i><span>Quick view</span></div>
                                            </a>
                                            <a href="#">
                                                <div><i class="fa fa-random"></i><span>Add to compare</span></div>
                                            </a>
                                        </div>
                                        <div class="add-to-cart">
                                            <a href="#" title="add to cart">
                                                <div><i class="fa fa-shopping-cart"></i><span>Add to cart</span></div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="product-info text-center">
                                        <div class="product-content">
                                            <a href="#"><h3 class="pro-name">Sample Product</h3></a>
                                            <div class="pro-rating">
                                                <ul>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star-half-o"></i></li>
                                                </ul>
                                            </div>
                                            <div class="pro-price">
                                                <span class="price-text">Price:</span>
                                                <span class="normal-price">$200.00</span>
                                                <span class="old-price"><del>$220.00</del></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End-single-product -->
                            <!-- Start-single-product -->
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <div class="single-product">
                                <div class="sale">Sale</div>
                                <div class="new">new</div>
                                <div class="sale-border"></div>
                                    <div class="product-img-wrap">
                                        <a class="product-img" href="#"> <img src="images/product/10.jpg" alt="product-image" /></a>
                                        <div class="add-to-link">
                                            <a href="#">
                                                <div><i class="fa fa-heart"></i><span>Add to Wishlist</span></div>
                                            </a>
                                            <a data-toggle="modal" data-target="#productModal" href="#">
                                                <div><i class="fa fa-eye"></i><span>Quick view</span></div>
                                            </a>
                                            <a href="#">
                                                <div><i class="fa fa-random"></i><span>Add to compare</span></div>
                                            </a>
                                        </div>
                                        <div class="add-to-cart">
                                            <a href="#" title="add to cart">
                                                <div><i class="fa fa-shopping-cart"></i><span>Add to cart</span></div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="product-info text-center">
                                        <div class="product-content">
                                            <a href="#"><h3 class="pro-name">Sample Product</h3></a>
                                            <div class="pro-rating">
                                                <ul>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star-half-o"></i></li>
                                                </ul>
                                            </div>
                                            <div class="pro-price">
                                                <span class="price-text">Price:</span>
                                                <span class="normal-price">$280.00</span>
                                                <span class="old-price"><del>$300.00</del></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End-single-product -->
                            <!-- Start-single-product -->
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <div class="single-product">
                                <div class="sale">Sale</div>
                                <div class="sale-border"></div>
                                    <div class="product-img-wrap">
                                        <a class="product-img" href="#"> <img src="images/product/16.jpg" alt="product-image" /></a>
                                        <div class="add-to-link">
                                            <a href="#">
                                                <div><i class="fa fa-heart"></i><span>Add to Wishlist</span></div>
                                            </a>
                                            <a data-toggle="modal" data-target="#productModal" href="#">
                                                <div><i class="fa fa-eye"></i><span>Quick view</span></div>
                                            </a>
                                            <a href="#">
                                                <div><i class="fa fa-random"></i><span>Add to compare</span></div>
                                            </a>
                                        </div>
                                        <div class="add-to-cart">
                                            <a href="#" title="add to cart">
                                                <div><i class="fa fa-shopping-cart"></i><span>Add to cart</span></div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="product-info text-center">
                                        <div class="product-content">
                                            <a href="#"><h3 class="pro-name">Sample Product</h3></a>
                                            <div class="pro-rating">
                                                <ul>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star-half-o"></i></li>
                                                </ul>
                                            </div>
                                            <div class="pro-price">
                                                <span class="price-text">Price:</span>
                                                <span class="normal-price">$200.00</span>
                                                <span class="old-price"><del>$220.00</del></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End-single-product -->

                        </div>
                    </div>
                </div>
            </div>
            <!--End-top-categories-wrap-->
            <!--Start-top-catagories-wrap-->
            <div class="latest-products-wrap padding-t">
                <div class="container">
                    <div class="latest-content text-center">
                        <div class="section-heading">
                            <h3><span class="h-color">Man</span> Categories</h3>
                        </div>
                    </div>
                    <div class="row">
                        <div class="featured-carousel indicator">
                            <!-- Start-single-product -->
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <div class="single-product sold-out">
                                    <div class="product-img-wrap">
                                        <a class="product-img" href="#"> <img src="images/product/1.jpg" alt="product-image" /></a>
                                        <div class="add-to-link">
                                            <a href="#">
                                                <div><i class="fa fa-heart"></i><span>Add to Wishlist</span></div>
                                            </a>
                                            <a data-toggle="modal" data-target="#productModal" href="#">
                                                <div><i class="fa fa-eye"></i><span>Quick view</span></div>
                                            </a>
                                            <a href="#">
                                                <div><i class="fa fa-random"></i><span>Add to compare</span></div>
                                            </a>
                                        </div>
                                        <div class="sold-text">
                                            <span>Sold <br> Out</span>
                                        </div>
                                    </div>
                                    <div class="product-info text-center">
                                        <div class="product-content">
                                            <a href="#"><h3 class="pro-name">Sample Product</h3></a>
                                            <div class="pro-rating">
                                                <ul>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star-half-o"></i></li>
                                                </ul>
                                            </div>
                                            <div class="pro-price">
                                                <span class="price-text">Price:</span>
                                                <span class="normal-price">$200.00</span>
                                                <span class="old-price"><del>$220.00</del></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End-single-product -->
                            <!-- Start-single-product -->
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <div class="single-product">
                                <div class="sale">Sale</div>
                                <div class="new">new</div>
                                <div class="sale-border"></div>
                                    <div class="product-img-wrap">
                                        <a class="product-img" href="#"> <img src="images/product/9.jpg" alt="product-image" /></a>
                                        <div class="add-to-link">
                                            <a href="#">
                                                <div><i class="fa fa-heart"></i><span>Add to Wishlist</span></div>
                                            </a>
                                            <a data-toggle="modal" data-target="#productModal" href="#">
                                                <div><i class="fa fa-eye"></i><span>Quick view</span></div>
                                            </a>
                                            <a href="#">
                                                <div><i class="fa fa-random"></i><span>Add to compare</span></div>
                                            </a>
                                        </div>
                                        <div class="add-to-cart">
                                            <a href="#" title="add to cart">
                                                <div><i class="fa fa-shopping-cart"></i><span>Add to cart</span></div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="product-info text-center">
                                        <div class="product-content">
                                            <a href="#"><h3 class="pro-name">Sample Product</h3></a>
                                            <div class="pro-rating">
                                                <ul>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star-half-o"></i></li>
                                                </ul>
                                            </div>
                                            <div class="pro-price">
                                                <span class="price-text">Price:</span>
                                                <span class="normal-price">$200.00</span>
                                                <span class="old-price"><del>$220.00</del></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End-single-product -->
                            <!-- Start-single-product -->
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <div class="single-product">
                                <div class="sale">Sale</div>
                                <div class="sale-border"></div>
                                    <div class="product-img-wrap">
                                        <a class="product-img" href="#"> <img src="images/product/11.jpg" alt="product-image" /></a>
                                        <div class="add-to-link">
                                            <a href="#">
                                                <div><i class="fa fa-heart"></i><span>Add to Wishlist</span></div>
                                            </a>
                                            <a data-toggle="modal" data-target="#productModal" href="#">
                                                <div><i class="fa fa-eye"></i><span>Quick view</span></div>
                                            </a>
                                            <a href="#">
                                                <div><i class="fa fa-random"></i><span>Add to compare</span></div>
                                            </a>
                                        </div>
                                        <div class="add-to-cart">
                                            <a href="#" title="add to cart">
                                                <div><i class="fa fa-shopping-cart"></i><span>Add to cart</span></div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="product-info text-center">
                                        <div class="product-content">
                                            <a href="#"><h3 class="pro-name">Sample Product</h3></a>
                                            <div class="pro-rating">
                                                <ul>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star-half-o"></i></li>
                                                </ul>
                                            </div>
                                            <div class="pro-price">
                                                <span class="price-text">Price:</span>
                                                <span class="normal-price">$170.00</span>
                                                <span class="old-price"><del>$200.00</del></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End-single-product -->
                            <!-- Start-single-product -->
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <div class="single-product">
                                <div class="new">new</div>
                                    <div class="product-img-wrap">
                                        <a class="product-img" href="#"> <img src="images/product/15.jpg" alt="product-image" /></a>
                                        <div class="add-to-link">
                                            <a href="#">
                                                <div><i class="fa fa-heart"></i><span>Add to Wishlist</span></div>
                                            </a>
                                            <a data-toggle="modal" data-target="#productModal" href="#">
                                                <div><i class="fa fa-eye"></i><span>Quick view</span></div>
                                            </a>
                                            <a href="#">
                                                <div><i class="fa fa-random"></i><span>Add to compare</span></div>
                                            </a>
                                        </div>
                                        <div class="add-to-cart">
                                            <a href="#" title="add to cart">
                                                <div><i class="fa fa-shopping-cart"></i><span>Add to cart</span></div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="product-info text-center">
                                        <div class="product-content">
                                            <a href="#"><h3 class="pro-name">Sample Product</h3></a>
                                            <div class="pro-rating">
                                                <ul>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star-half-o"></i></li>
                                                </ul>
                                            </div>
                                            <div class="pro-price">
                                                <span class="price-text">Price:</span>
                                                <span class="normal-price">$200.00</span>
                                                <span class="old-price"><del>$220.00</del></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End-single-product -->
                            <!-- Start-single-product -->
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <div class="single-product">
                                <div class="sale">Sale</div>
                                <div class="sale-border"></div>
                                    <div class="product-img-wrap">
                                        <a class="product-img" href="#"> <img src="images/product/15.jpg" alt="product-image" /></a>
                                        <div class="add-to-link">
                                            <a href="#">
                                                <div><i class="fa fa-heart"></i><span>Add to Wishlist</span></div>
                                            </a>
                                            <a data-toggle="modal" data-target="#productModal" href="#">
                                                <div><i class="fa fa-eye"></i><span>Quick view</span></div>
                                            </a>
                                            <a href="#">
                                                <div><i class="fa fa-random"></i><span>Add to compare</span></div>
                                            </a>
                                        </div>
                                        <div class="add-to-cart">
                                            <a href="#" title="add to cart">
                                                <div><i class="fa fa-shopping-cart"></i><span>Add to cart</span></div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="product-info text-center">
                                        <div class="product-content">
                                            <a href="#"><h3 class="pro-name">Sample Product</h3></a>
                                            <div class="pro-rating">
                                                <ul>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star-half-o"></i></li>
                                                </ul>
                                            </div>
                                            <div class="pro-price">
                                                <span class="price-text">Price:</span>
                                                <span class="normal-price">$200.00</span>
                                                <span class="old-price"><del>$220.00</del></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End-single-product -->
                            <!-- Start-single-product -->
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <div class="single-product">
                                <div class="sale">Sale</div>
                                <div class="new">new</div>
                                <div class="sale-border"></div>
                                    <div class="product-img-wrap">
                                        <a class="product-img" href="#"> <img src="images/product/6.jpg" alt="product-image" /></a>
                                        <div class="add-to-link">
                                            <a href="#">
                                                <div><i class="fa fa-heart"></i><span>Add to Wishlist</span></div>
                                            </a>
                                            <a data-toggle="modal" data-target="#productModal" href="#">
                                                <div><i class="fa fa-eye"></i><span>Quick view</span></div>
                                            </a>
                                            <a href="#">
                                                <div><i class="fa fa-random"></i><span>Add to compare</span></div>
                                            </a>
                                        </div>
                                        <div class="add-to-cart">
                                            <a href="#" title="add to cart">
                                                <div><i class="fa fa-shopping-cart"></i><span>Add to cart</span></div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="product-info text-center">
                                        <div class="product-content">
                                            <a href="#"><h3 class="pro-name">Sample Product</h3></a>
                                            <div class="pro-rating">
                                                <ul>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star-half-o"></i></li>
                                                </ul>
                                            </div>
                                            <div class="pro-price">
                                                <span class="price-text">Price:</span>
                                                <span class="normal-price">$280.00</span>
                                                <span class="old-price"><del>$300.00</del></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End-single-product -->
                            <!-- Start-single-product -->
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <div class="single-product">
                                <div class="sale">Sale</div>
                                <div class="sale-border"></div>
                                    <div class="product-img-wrap">
                                        <a class="product-img" href="#"> <img src="images/product/2.jpg" alt="product-image" /></a>
                                        <div class="add-to-link">
                                            <a href="#">
                                                <div><i class="fa fa-heart"></i><span>Add to Wishlist</span></div>
                                            </a>
                                            <a data-toggle="modal" data-target="#productModal" href="#">
                                                <div><i class="fa fa-eye"></i><span>Quick view</span></div>
                                            </a>
                                            <a href="#">
                                                <div><i class="fa fa-random"></i><span>Add to compare</span></div>
                                            </a>
                                        </div>
                                        <div class="add-to-cart">
                                            <a href="#" title="add to cart">
                                                <div><i class="fa fa-shopping-cart"></i><span>Add to cart</span></div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="product-info text-center">
                                        <div class="product-content">
                                            <a href="#"><h3 class="pro-name">Sample Product</h3></a>
                                            <div class="pro-rating">
                                                <ul>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star-half-o"></i></li>
                                                </ul>
                                            </div>
                                            <div class="pro-price">
                                                <span class="price-text">Price:</span>
                                                <span class="normal-price">$200.00</span>
                                                <span class="old-price"><del>$220.00</del></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End-single-product -->

                        </div>
                    </div>
                </div>
            </div>
            <!--End-top-categories-wrap-->
            <!--Start-top-catagories-wrap-->
            <div class="latest-products-wrap padding-t">
                <div class="container">
                    <div class="latest-content text-center">
                        <div class="section-heading">
                            <h3><span class="h-color">Random</span> Categories</h3>
                        </div>
                    </div>
                    <div class="row">
                        <div class="featured-carousel indicator">
                            <!-- Start-single-product -->
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <div class="single-product sold-out">
                                <div class="sale">Sale</div>
                                <div class="sale-border"></div>
                                    <div class="product-img-wrap">
                                        <a class="product-img" href="#"> <img src="images/product/17.jpg" alt="product-image" /></a>
                                        <div class="add-to-link">
                                            <a href="#">
                                                <div><i class="fa fa-heart"></i><span>Add to Wishlist</span></div>
                                            </a>
                                            <a data-toggle="modal" data-target="#productModal" href="#">
                                                <div><i class="fa fa-eye"></i><span>Quick view</span></div>
                                            </a>
                                            <a href="#">
                                                <div><i class="fa fa-random"></i><span>Add to compare</span></div>
                                            </a>
                                        </div>
                                        <div class="sold-text">
                                            <span>Sold <br> Out</span>
                                        </div>
                                    </div>
                                    <div class="product-info text-center">
                                        <div class="product-content">
                                            <a href="#"><h3 class="pro-name">Sample Product</h3></a>
                                            <div class="pro-rating">
                                                <ul>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star-half-o"></i></li>
                                                </ul>
                                            </div>
                                            <div class="pro-price">
                                                <span class="price-text">Price:</span>
                                                <span class="normal-price">$200.00</span>
                                                <span class="old-price"><del>$220.00</del></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End-single-product -->
                            <!-- Start-single-product -->
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <div class="single-product">
                                    <div class="product-img-wrap">
                                        <a class="product-img" href="#"> <img src="images/product/38.jpg" alt="product-image" /></a>
                                        <div class="add-to-link">
                                            <a href="#">
                                                <div><i class="fa fa-heart"></i><span>Add to Wishlist</span></div>
                                            </a>
                                            <a data-toggle="modal" data-target="#productModal" href="#">
                                                <div><i class="fa fa-eye"></i><span>Quick view</span></div>
                                            </a>
                                            <a href="#">
                                                <div><i class="fa fa-random"></i><span>Add to compare</span></div>
                                            </a>
                                        </div>
                                        <div class="add-to-cart">
                                            <a href="#" title="add to cart">
                                                <div><i class="fa fa-shopping-cart"></i><span>Add to cart</span></div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="product-info text-center">
                                        <div class="product-content">
                                            <a href="#"><h3 class="pro-name">Sample Product</h3></a>
                                            <div class="pro-rating">
                                                <ul>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star-half-o"></i></li>
                                                </ul>
                                            </div>
                                            <div class="pro-price">
                                                <span class="price-text">Price:</span>
                                                <span class="normal-price">$200.00</span>
                                                <span class="old-price"><del>$220.00</del></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End-single-product -->
                            <!-- Start-single-product -->
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <div class="single-product">
                                <div class="sale">Sale</div>
                                <div class="sale-border"></div>
                                    <div class="product-img-wrap">
                                        <a class="product-img" href="#"> <img src="images/product/46.jpg" alt="product-image" /></a>
                                        <div class="add-to-link">
                                            <a href="#">
                                                <div><i class="fa fa-heart"></i><span>Add to Wishlist</span></div>
                                            </a>
                                            <a data-toggle="modal" data-target="#productModal" href="#">
                                                <div><i class="fa fa-eye"></i><span>Quick view</span></div>
                                            </a>
                                            <a href="#">
                                                <div><i class="fa fa-random"></i><span>Add to compare</span></div>
                                            </a>
                                        </div>
                                        <div class="add-to-cart">
                                            <a href="#" title="add to cart">
                                                <div><i class="fa fa-shopping-cart"></i><span>Add to cart</span></div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="product-info text-center">
                                        <div class="product-content">
                                            <a href="#"><h3 class="pro-name">Sample Product</h3></a>
                                            <div class="pro-rating">
                                                <ul>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star-half-o"></i></li>
                                                </ul>
                                            </div>
                                            <div class="pro-price">
                                                <span class="price-text">Price:</span>
                                                <span class="normal-price">$170.00</span>
                                                <span class="old-price"><del>$200.00</del></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End-single-product -->
                            <!-- Start-single-product -->
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <div class="single-product">
                                <div class="new">new</div>
                                    <div class="product-img-wrap">
                                        <a class="product-img" href="#"> <img src="images/product/27.jpg" alt="product-image" /></a>
                                        <div class="add-to-link">
                                            <a href="#">
                                                <div><i class="fa fa-heart"></i><span>Add to Wishlist</span></div>
                                            </a>
                                            <a data-toggle="modal" data-target="#productModal" href="#">
                                                <div><i class="fa fa-eye"></i><span>Quick view</span></div>
                                            </a>
                                            <a href="#">
                                                <div><i class="fa fa-random"></i><span>Add to compare</span></div>
                                            </a>
                                        </div>
                                        <div class="add-to-cart">
                                            <a href="#" title="add to cart">
                                                <div><i class="fa fa-shopping-cart"></i><span>Add to cart</span></div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="product-info text-center">
                                        <div class="product-content">
                                            <a href="#"><h3 class="pro-name">Sample Product</h3></a>
                                            <div class="pro-rating">
                                                <ul>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star-half-o"></i></li>
                                                </ul>
                                            </div>
                                            <div class="pro-price">
                                                <span class="price-text">Price:</span>
                                                <span class="normal-price">$200.00</span>
                                                <span class="old-price"><del>$220.00</del></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End-single-product -->
                            <!-- Start-single-product -->
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <div class="single-product">
                                <div class="sale">Sale</div>
                                <div class="sale-border"></div>
                                    <div class="product-img-wrap">
                                        <a class="product-img" href="#"> <img src="images/product/29.jpg" alt="product-image" /></a>
                                        <div class="add-to-link">
                                            <a href="#">
                                                <div><i class="fa fa-heart"></i><span>Add to Wishlist</span></div>
                                            </a>
                                            <a data-toggle="modal" data-target="#productModal" href="#">
                                                <div><i class="fa fa-eye"></i><span>Quick view</span></div>
                                            </a>
                                            <a href="#">
                                                <div><i class="fa fa-random"></i><span>Add to compare</span></div>
                                            </a>
                                        </div>
                                        <div class="add-to-cart">
                                            <a href="#" title="add to cart">
                                                <div><i class="fa fa-shopping-cart"></i><span>Add to cart</span></div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="product-info text-center">
                                        <div class="product-content">
                                            <a href="#"><h3 class="pro-name">Sample Product</h3></a>
                                            <div class="pro-rating">
                                                <ul>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star-half-o"></i></li>
                                                </ul>
                                            </div>
                                            <div class="pro-price">
                                                <span class="price-text">Price:</span>
                                                <span class="normal-price">$200.00</span>
                                                <span class="old-price"><del>$220.00</del></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End-single-product -->
                            <!-- Start-single-product -->
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <div class="single-product">
                                <div class="sale">Sale</div>
                                <div class="new">new</div>
                                <div class="sale-border"></div>
                                    <div class="product-img-wrap">
                                        <a class="product-img" href="#"> <img src="images/product/35.jpg" alt="product-image" /></a>
                                        <div class="add-to-link">
                                            <a href="#">
                                                <div><i class="fa fa-heart"></i><span>Add to Wishlist</span></div>
                                            </a>
                                            <a data-toggle="modal" data-target="#productModal" href="#">
                                                <div><i class="fa fa-eye"></i><span>Quick view</span></div>
                                            </a>
                                            <a href="#">
                                                <div><i class="fa fa-random"></i><span>Add to compare</span></div>
                                            </a>
                                        </div>
                                        <div class="add-to-cart">
                                            <a href="#" title="add to cart">
                                                <div><i class="fa fa-shopping-cart"></i><span>Add to cart</span></div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="product-info text-center">
                                        <div class="product-content">
                                            <a href="#"><h3 class="pro-name">Sample Product</h3></a>
                                            <div class="pro-rating">
                                                <ul>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star-half-o"></i></li>
                                                </ul>
                                            </div>
                                            <div class="pro-price">
                                                <span class="price-text">Price:</span>
                                                <span class="normal-price">$280.00</span>
                                                <span class="old-price"><del>$300.00</del></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End-single-product -->
                            <!-- Start-single-product -->
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <div class="single-product">
                                <div class="sale">Sale</div>
                                <div class="sale-border"></div>
                                    <div class="product-img-wrap">
                                        <a class="product-img" href="#"> <img src="images/product/50.jpg" alt="product-image" /></a>
                                        <div class="add-to-link">
                                            <a href="#">
                                                <div><i class="fa fa-heart"></i><span>Add to Wishlist</span></div>
                                            </a>
                                            <a data-toggle="modal" data-target="#productModal" href="#">
                                                <div><i class="fa fa-eye"></i><span>Quick view</span></div>
                                            </a>
                                            <a href="#">
                                                <div><i class="fa fa-random"></i><span>Add to compare</span></div>
                                            </a>
                                        </div>
                                        <div class="add-to-cart">
                                            <a href="#" title="add to cart">
                                                <div><i class="fa fa-shopping-cart"></i><span>Add to cart</span></div>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="product-info text-center">
                                        <div class="product-content">
                                            <a href="#"><h3 class="pro-name">Sample Product</h3></a>
                                            <div class="pro-rating">
                                                <ul>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star"></i></li>
                                                    <li class="r-grey"><i class="fa fa-star-half-o"></i></li>
                                                </ul>
                                            </div>
                                            <div class="pro-price">
                                                <span class="price-text">Price:</span>
                                                <span class="normal-price">$200.00</span>
                                                <span class="old-price"><del>$220.00</del></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End-single-product -->
                        </div>
                    </div>
                </div>
            </div>
            <!--End-top-categories-wrap-->
            <!--start-instagram-area-->
            <div class="instagram-area">
                <div class="container-fluid">
                    <div class="latest-content text-center">
                        <div class="section-heading">
                            <h3><span class="h-color">Latest</span> Instagram</h3>
                        </div>
                    </div>
                    <div id="instafeed" class="instafeed">
                        <a href="#" target="_blank"><img src="images/product/1.jpg"></a>
                        <a href="#" target="_blank"><img src="images/product/2.jpg"></a>
                        <a href="#" target="_blank"><img src="images/product/3.jpg"></a>
                        <a href="#" target="_blank"><img src="images/product/4.jpg"></a>
                        <a href="#" target="_blank"><img src="images/product/5.jpg"></a>
                        <a href="#" target="_blank"><img src="images/product/6.jpg"></a>
                        <a href="#" target="_blank"><img src="images/product/8.jpg"></a>
                        <a href="#" target="_blank"><img src="images/product/9.jpg"></a>
                        <a href="#" target="_blank"><img src="images/product/10.jpg"></a>
                        <a href="#" target="_blank"><img src="images/product/11.jpg"></a>
                        <a href="#" target="_blank"><img src="images/product/12.jpg"></a>
                        <a href="#" target="_blank"><img src="images/product/13.jpg"></a>
                        <a href="#" target="_blank"><img src="images/product/14.jpg"></a>
                        <a href="#" target="_blank"><img src="images/product/3.jpg"></a>
                        <a href="#" target="_blank"><img src="images/product/5.jpg"></a>
                        <a href="#" target="_blank"><img src="images/product/6.jpg"></a>
                        <a href="#" target="_blank"><img src="images/product/8.jpg"></a>
                        <a href="#" target="_blank"><img src="images/product/9.jpg"></a>
                        <a href="#" target="_blank"><img src="images/product/10.jpg"></a>
                        <a href="#" target="_blank"><img src="images/product/19.jpg"></a>
                    </div>
                </div>
            </div>
            <!--start-instagram-area-->
            <!--end-newsletter-wrap-->
            <div class="news-letter-wrap collection-news text-center">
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
        <!-- countdown.min.js -->
        <script src="js/instafeed.min.js"></script>
		<!-- wow js -->
        <script src="js/wow.min.js"></script>
		<!-- plugins js -->
        <script src="js/plugins.js"></script>
		<!-- main js -->
        <script src="js/main.js"></script>
    </body>
</html>
