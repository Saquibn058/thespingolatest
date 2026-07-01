<?php
session_start();
if(isset($_SESSION['aloggedin'])) {
    unset($_SESSION['aloggedin'], $_SESSION['auname'], $_SESSION['akey'], $_SESSION['akey2'], $_SESSION['aid']);
}
$_SESSION['errmsg'] = '<div class="alert alert-warning" role="alert">You have successfully logout</div>';
header('location: index.php');
?>
