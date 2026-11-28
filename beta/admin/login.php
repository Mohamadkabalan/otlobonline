<?php
require_once __DIR__ . '/auth.php';

if (is_admin()) {
    header('Location: Categories.php');
    exit;
}

$error = '';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $email = mb_strtolower(input_str($_POST, 'email', 255));
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $ipBucket = 'admin-login:ip:' . client_ip();
    $emailBucket = 'admin-login:email:' . $email;

    if (!csrf_valid()) {
        $error = 'Your session expired. Please try again.';
    } elseif (!rate_limit($ipBucket, 10, 900) || !rate_limit($emailBucket, 5, 900)) {
        http_response_code(429);
        $error = 'Too many login attempts. Please wait 15 minutes and try again.';
    } else {
        $user = db_one('SELECT ID, first_name, last_name, password FROM users WHERE LOWER(email) = ?', [$email]);
        if ($user && is_string($user['password']) && password_verify($password, $user['password'])) {
            rate_limit_clear($ipBucket);
            rate_limit_clear($emailBucket);
            if (password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
                db_query('UPDATE users SET password = ? WHERE ID = ?', [password_hash($password, PASSWORD_DEFAULT), $user['ID']]);
            }
            login_session([
                'admin_id' => (int) $user['ID'],
                'webappusername' => trim($user['first_name'] . ' ' . $user['last_name']),
            ]);
            header('Location: Categories.php');
            exit;
        }
        $error = 'Incorrect email or password.';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Otlob Online | Log in</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="bower_components/Ionicons/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="plugins/iCheck/square/blue.css">

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

  <!-- Google Font -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
        </head>
<body class="hold-transition login-page" style="background: url('images/login/loginBackground.jpg'),no-repeat;background-size: cover;background-attachment: fixed;">
<div class="login-box">
  <div class="login-logo">
    <a href="Categories.php" style="color: white;"><b>O</b>tlob Online</a>
  </div>
  <!-- /.login-logo -->
  <div class="login-box-body" style="background: rgba(0, 0, 0, 0.411764705;">
    <p class="login-box-msg">Sign in to start your session</p>

    <?php if ($error !== '') { ?>
      <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
    <?php } ?>
    <form id="loginForm" method="post" action="login.php">
      <?= csrf_field() ?>
      <div class="form-group has-feedback">
        <label for="username" class="sr-only">Email</label>
        <input id="username" name="email" type="email" class="form-control" placeholder="Email" autocomplete="username" required>
        <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
      </div>
      <div class="form-group has-feedback">
        <label for="password" class="sr-only">Password</label>
        <input id="password" name="password" type="password" class="form-control" placeholder="Password" autocomplete="current-password" required>
        <span class="glyphicon glyphicon-lock form-control-feedback"></span>
      </div>
      <div class="row">
        <div class="col-xs-8">
          <div class="checkbox icheck">
            <label>
              <input type="checkbox"> Remember Me
            </label>
          </div>
        </div>
        <!-- /.col -->
        <div class="col-xs-4">
          <button type="submit" class="btn btn-primary btn-block btn-flat">Sign In</button>
        </div>
        <!-- /.col -->
      </div>
    </form>

   <!-- <div class="social-auth-links text-center">
      <p>- OR -</p>
      <a href="#" class="btn btn-block btn-social btn-facebook btn-flat"><i class="fa fa-facebook"></i> Sign in using
        Facebook</a>
      <a href="#" class="btn btn-block btn-social btn-google btn-flat"><i class="fa fa-google-plus"></i> Sign in using
        Google+</a>
    </div>-->
    <!-- /.social-auth-links -->

    <a href="#">I forgot my password</a><br>
    <!--<a href="register.html" class="text-center">Register a new membership</a>-->

  </div>
  <!-- /.login-box-body -->
</div>
<!-- /.login-box -->

<!-- jQuery 3 -->
<script src="bower_components/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap 3.3.7 -->
<script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- iCheck -->
<script src="plugins/iCheck/icheck.min.js"></script>
<script>
  $(function () {
    $('input').iCheck({
      checkboxClass: 'icheckbox_square-blue',
      radioClass: 'iradio_square-blue',
      increaseArea: '20%' // optional
    });
  });
</script>
<script>

</script>
</body>
</html>
