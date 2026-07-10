<?php
include_once 'connection.php';

class sis_action {
    function sis_authentication( $user, $pass, $type )   { 
    	$password = md5($pass); 
        $chck =  $obj->sis_query_args("SELECT username, email, password FROM $type WHERE email='$user' OR username='$user' AND password='$password'");
        
    	if ($chck > 0) {
    // 		$extra = "my-cart.php";
    // 		$_SESSION['login'] = $_POST['email'];
    // 		$_SESSION['id'] = $num['id'];
    // 		$_SESSION['phone'] = $num['contactno'];
    // 		$_SESSION['username'] = $num['name'];
    // 		$uip = $_SERVER['REMOTE_ADDR'];
    // 		$status = 1;
    // 		$log = mysqli_query($con, "insert into userlog(userEmail,userip,status) values('" . $_SESSION['login'] . "','$uip','$status')");
    // 		$host = $_SERVER['HTTP_HOST'];
    // 		$uri = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
    // 		header("location:http://$host$uri/$extra");
    // 		exit();
    	    echo 'success';
    	} else {
    // 		$extra = "login.php";
    // 		$email = $_POST['email'];
    // 		$uip = $_SERVER['REMOTE_ADDR'];
    // 		$status = 0;
    // 		$log = mysqli_query($con, "insert into userlog(userEmail,userip,status) values('$email','$uip','$status')");
    // 		$host  = $_SERVER['HTTP_HOST'];
    // 		$uri  = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
    // 		header("location:http://$host$uri/$extra");
    // 		$_SESSION['errmsg'] = "Invalid email id or Password";
    // 		exit();
            echo 'failed';
    	}
    }
}

$action = new sis_action();