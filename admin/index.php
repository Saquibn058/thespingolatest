<?php

$maintenance = false; // Set to true to enable maintenance mode

if ($maintenance) {
    // Optional: Allow access to your IP
    $allowed_ip = '103.116.136.251'; // Replace with your IP
    $allowed_ip = '110.235.238.11'; // Replace with your IP

    if ($_SERVER['REMOTE_ADDR'] !== $allowed_ip) {
        echo "<h1 style='margin-left: 600px; margin-top: 20%;'>Taking Off soon</h1>";
        echo "<p style='margin-left: 550px;'>We'll be back shortly. Thank you for your patience.</p>";
        exit;
    }
}

include_once('include/function.php');

$errmsg = '';

if(isset($_POST['submit'])) {
    if (!empty($_POST['sis_nonce']) && hash_equals($_SESSION['sis_nonce'], $_POST['sis_nonce'])) {
        unset($_SESSION['sis_nonce']);
        $login = $obj->sis_authentication($_POST['email'], $_POST['password'], 'admin');
        if(!empty($login)) {
            $errmsg = '<div class="alert alert-warning" role="alert">'.$login.'</div>';
        }
    } else {
        $errmsg = '<div class="alert alert-danger" role="alert">CSRF Token validation failed.</div>';
    }
}

if($obj->sis_check_adminauth() == 'success') {
    header('location: dashboard.php');
    exit();
}

$sis_nonce = bin2hex(random_bytes(8));
$_SESSION['sis_nonce'] = $sis_nonce;
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Login | <?php echo SITENAME; ?></title>
    <link href="<?php echo SITEURL; ?>assets/adminstyle/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo SITEURL; ?>assets/adminstyle/css/auth.css" rel="stylesheet">
</head>

<body>
    <div class="wrapper">
        <div class="auth-content">
            <div class="card">
                <div class="card-body text-center">
                    <div class="mb-4">
                        <img class="brand" src="<?php echo $obj->get_site_logourl(); ?>" alt="<?php $obj->get_site_title(); ?> logo" style="height: 60px;width: auto;">
                    </div>
                    <h6 class="mb-4 text-muted">Login to your account</h6>
                    <?php echo $errmsg; 
                    if(isset($_SESSION['errmsg'])) {
                        echo $_SESSION['errmsg'];
                        unset($_SESSION['errmsg']);
                    }
                    ?>
                    <form action="" method="POST">
                         <!--Step 3: Include the token as a hidden input field -->
                        <input type="hidden" name="sis_nonce" value="<?php echo $sis_nonce; ?>">

                        <div class="mb-3 text-start">
                            <label for="email" class="form-label">Email address</label>
                            <input type="text" name="email" class="form-control" placeholder="Enter Email or username" required>
                        </div>
                        <div class="mb-3 text-start">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                        </div>
                        <div class="mb-3 text-start">
                            <div class="form-check">
                              <input class="form-check-input" name="remember" type="checkbox" value="" id="check1">
                              <label class="form-check-label" for="check1">
                                Remember me on this device
                              </label>
                            </div>
                        </div>
                        <input type="submit" name="submit" value="Login" class="btn btn-primary shadow-2 mb-4">
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="<?php echo SITEURL; ?>assets/adminstyle/vendor/jquery/jquery.min.js"></script>
    <script src="<?php echo SITEURL; ?>assets/adminstyle/vendor/bootstrap/js/bootstrap.min.js"></script>
</body>

</html>