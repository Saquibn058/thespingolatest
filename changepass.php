<?php
include_once('admin/include/function.php');

if ($_POST['action'] == 'update_user_password') { 
    $chkpas = $sisdb->getSingleRow("SELECT id, email FROM `user` WHERE password = MD5(?) AND id = ?", [$_POST['oldpassword'], $_SESSION['uid']]);
    if ($chkpas) {
        $sisdb->update("UPDATE `user` SET `password` = MD5(?) WHERE `user`.`id` = ?", [$_POST['password'], $_SESSION['uid']]);
        echo 'Password Changed Successfully.';
         $login = $obj->sis_user_auth($chkpas['email'], $_POST['password'], 'setting');
         if(!empty($login)) {
            $errmsg = '<div class="alert alert-warning" role="alert">'.$login.'</div>';
        }
    } else {
        echo 'Old password does not match!';
    }
      exit();
}