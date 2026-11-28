<?php
require_once __DIR__ . '/app.php';

const MIN_PASSWORD_LENGTH = 8;

$loginError = '';
$signupErrors = [];
$signup = ['firstName' => '', 'lastName' => '', 'email' => '', 'phone' => '', 'address' => ''];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $action = $_POST['submit'] ?? '';
    if (!csrf_valid()) {
        $loginError = 'Your session expired. Please try again.';
    } elseif ($action === 'Create Account') {
        foreach (array_keys($signup) as $field) {
            $signup[$field] = input_str($_POST, $field, $field === 'address' ? 500 : 255);
        }
        $signup['email'] = mb_strtolower($signup['email']);
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

        if (mb_strlen($signup['firstName']) < 2 || mb_strlen($signup['lastName']) < 2) {
            $signupErrors[] = 'Please enter your first and last name.';
        }
        if (filter_var($signup['email'], FILTER_VALIDATE_EMAIL) === false) {
            $signupErrors[] = 'Please enter a valid email address.';
        }
        if (!preg_match('/^\+?[0-9 ]{8,20}$/', $signup['phone'])) {
            $signupErrors[] = 'Please enter a valid phone number.';
        }
        if (mb_strlen($signup['address']) < 10) {
            $signupErrors[] = 'Please enter your full delivery address.';
        }
        if (mb_strlen($password) < MIN_PASSWORD_LENGTH) {
            $signupErrors[] = 'Your password must be at least ' . MIN_PASSWORD_LENGTH . ' characters.';
        }
        if (!$signupErrors && !rate_limit('signup:' . client_ip(), 10, 3600)) {
            $signupErrors[] = 'Too many sign-ups from your network. Please try again later.';
        }
        if (!$signupErrors && db_one('SELECT id FROM clients WHERE LOWER(email) = ?', [$signup['email']])) {
            $signupErrors[] = 'An account with this email already exists. Please log in instead.';
        }
        if (!$signupErrors) {
            db_query(
                'INSERT INTO clients (first_name, last_name, email, phone, address, password) VALUES (?, ?, ?, ?, ?, ?)',
                [$signup['firstName'], $signup['lastName'], $signup['email'], $signup['phone'], $signup['address'],
                 password_hash($password, PASSWORD_DEFAULT)]
            );
            login_session([
                'userID' => db()->insert_id,
                'userName' => $signup['firstName'] . ' ' . $signup['lastName'],
            ]);
            header('Location: index.php');
            exit;
        }
    } elseif ($action === 'Login') {
        $email = mb_strtolower(input_str($_POST, 'email', 255));
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
        $ipBucket = 'login:ip:' . client_ip();
        $emailBucket = 'login:email:' . $email;
        if (!rate_limit($ipBucket, 20, 900) || !rate_limit($emailBucket, 5, 900)) {
            http_response_code(429);
            $loginError = 'Too many login attempts. Please wait 15 minutes and try again.';
        } else {
            $client = db_one('SELECT id, first_name, last_name, password FROM clients WHERE LOWER(email) = ?', [$email]);
            if ($client && is_string($client['password']) && password_verify($password, $client['password'])) {
                rate_limit_clear($ipBucket);
                rate_limit_clear($emailBucket);
                if (password_needs_rehash($client['password'], PASSWORD_DEFAULT)) {
                    db_query('UPDATE clients SET password = ? WHERE id = ?', [password_hash($password, PASSWORD_DEFAULT), $client['id']]);
                }
                login_session([
                    'userID' => (int) $client['id'],
                    'userName' => trim($client['first_name'] . ' ' . $client['last_name']),
                ]);
                header('Location: index.php');
                exit;
            }
            $loginError = 'Incorrect email or password.';
        }
    }
}
?>
<!doctype html>
<html class="no-js" lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <title>Login || Otlob Online</title>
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
          <!--  --><?php include("header.php"); ?>
            <!--End-Header-area-->
            <!--start-single-heading-banner-->
            <div class="single-banner-top">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12  text-center">
                            <div class="single-ban-top-content">
                                <p>Login</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end-single-heading-banner-->
            <!--start-single-heading-->
            <div class="signle-heading login-m">
                <div class="container">
                    <div class="row">
                        <!--start-shop-head -->
                        <div class="col-lg-12">
                            <div class="shop-head-menu">
                                <ul>
                                    <li><i class="fa fa-home"></i><a class="shop-home" href="index.php"><span>Home</span></a><span><i class="fa fa-angle-right"></i></span></li>
                                    <li class="shop-pro">Login</li>
                                </ul>
                            </div>
                        </div>
                        <!--end-shop-head-->
                    </div>
                </div>
            </div>
            <!--end-single-heading-->
            <!-- login-area start -->
            <div class="login-area">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="login-content banner-r-b">
                                <h2 class="login-title">Login</h2>
                                <p>Hello,Welcome to your account</p>
                               <!-- <div class="social-sign">
                                    <a class="banner-r-b" href="#"><i class="fa fa-facebook"></i> Sign in with facebook</a>
                                    <a class="twitter" href="#"><i class="fa fa-twitter"></i> Sign in with twitter</a>
                                </div>-->
                                <?php if ($loginError !== '') { ?>
                                    <div class="alert alert-danger" role="alert"><?= e($loginError) ?></div>
                                <?php } ?>
                                <form action="login.php" method="post" id="FormLogin">
                                    <?= csrf_field() ?>
                                    <label for="login-email">Email Address</label>
                                    <input type="email" id="login-email" name="email" placeholder="Email" autocomplete="username" required />
                                    <label for="login-password">Password</label>
                                    <input type="password" id="login-password" name="password" placeholder="Password" autocomplete="current-password" required />
                                    <div class="login-lost">
                                        <span class="log-rem">
                                            <input type="checkbox" />
                                            <label>Remember me!</label>
                                        </span>
                                        <span class="forgot-login">
                                            <a href="#">Forgot your password?</a>
                                        </span>
                                    </div>
                                    <input class="login-sub" type="submit" value="Login" name="submit" />
                                </form>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="login-content login-margin">
                                <h2 class="login-title">create a new account</h2>
                                <p>Create your own Otlob Online account.</p>
                                <?php if ($signupErrors) { ?>
                                    <div class="alert alert-danger" role="alert"><?php foreach ($signupErrors as $signupError) { echo e($signupError), '<br>'; } ?></div>
                                <?php } ?>
                                <form action="login.php" method="post" id="FormCreateAccount">
                                    <?= csrf_field() ?>
                                    <div style="width: 48%;float: left;" class="form-group">
                                        <label for="signup-firstName">First Name</label>

                                        <input minlength="2" maxlength="255" class="form-control" type="text" id="signup-firstName" name="firstName" placeholder="First Name" autocomplete="given-name" value="<?= e($signup['firstName']) ?>" required />

                                    </div>
                                    <div style="width: 48%;float: left;margin-left: 4%;" class="form-group">
                                        <label for="signup-lastName">Last Name</label>

                                        <input minlength="2" maxlength="255" class="form-control" type="text" id="signup-lastName" name="lastName" placeholder="Last Name" autocomplete="family-name" value="<?= e($signup['lastName']) ?>" required />

                                    </div>
                                    <div class="form-group">
                                        <label for="signup-email">Email Address</label>

                                        <input class="form-control NewAccountEmail" type="email" id="signup-email" name="email" placeholder="Email" autocomplete="email" value="<?= e($signup['email']) ?>" required />
                                        <div  class="alert alert-danger hidden NewAccountEmailAlert">The Entered Email Is Already Exist, Please Try another one</div>
                                    </div>
                                    <div class="form-group">
                                        <label for="signup-password">Password</label>

                                        <input minlength="8" class="form-control" type="password" id="signup-password" name="password" placeholder="Password (at least 8 characters)" autocomplete="new-password" required />
                                    </div>
                                    <div class="form-group">
                                        <label for="signup-phone">Phone Number</label>

                                        <input minlength="8" maxlength="20" class="form-control number_input" id="signup-phone" name="phone" type="tel" placeholder="Phone Number" autocomplete="tel" value="<?= e($signup['phone']) ?>" required />
                                    </div>
                                    <div class="form-group">
                                        <label for="signup-address">Address</label>

                                        <input minlength="10" maxlength="500" class="form-control" type="text" id="signup-address" name="address" placeholder="ex: City / Area/ Street / building / Floor " autocomplete="street-address" value="<?= e($signup['address']) ?>" required />
                                    </div>
                                    <div class="form-group"> <input class="login-sub form-control" name="submit"  type="submit" value="Create Account" /></div>
                                </form>
                                <div class="sign-up-today">
                                    <h2 class="login-title">sign up today and you'll be able to:</h2>
                                    <ul>
                                        <li>
                                            <span>
                                                <i class="fa fa-check-square-o"></i>
                                                <span>speed your way through the checkout</span>
                                            </span>
                                        </li>
                                        <li>
                                            <span>
                                                <i class="fa fa-check-square-o"></i>
                                                <span>track your order easily</span>
                                            </span>
                                        </li>
                                        <li>
                                            <span>
                                                <i class="fa fa-check-square-o"></i>
                                                <span>keep a record of your all purchase</span>
                                            </span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- login-area end -->
            <!--Start-brand-area-->

            <!--End-brand-area-->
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
<script>
        $(document).ready(function () {
        $(document).on('keydown','.number_input',function(e){
        if ($.inArray(e.keyCode, [46, 8, 9, 27, 13, 110, 190]) !== -1 ||
        // Allow: Ctrl+A, Command+A
        (e.keyCode === 65 && (e.ctrlKey === true || e.metaKey === true)) ||
        // Allow: home, end, left, right, down, up
        (e.keyCode >= 35 && e.keyCode <= 40)) {
        // let it happen, don't do anything
        return;
        }
        if ((e.shiftKey ||  (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105)) {
        e.preventDefault();
        }
        });
            $(document).on('blur','.NewAccountEmail',function(e){
              var email=$(this).val();
                $.ajax({
                    url: "CheckAccountExisit.php",
                    method: "POST",
                    dataType: "json",
                    data: {
                        username: email
                    },

                    success: function (data) {
                        var value = data.response["status"];
                        if(value == true){
$(".NewAccountEmailAlert").removeClass("hidden");
                            $(".NewAccountEmail").val("");
                        }else{
                            $(".NewAccountEmailAlert").addClass("hidden");
                        }
                    }
                });

            });
        });
</script>
    </body>
</html>
