<?php
require 'config.php';
if(!isset($_COOKIE["PHPSESSID"]))
{
  session_start();
}

require 'razorpay-php/Razorpay.php';
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

$success = true;

$error = "Payment Failed";

if (empty($_POST['razorpay_payment_id']) === false) {
    $api = new Api($keyId, $keySecret);

    try
    {
        // Please note that the razorpay order ID must
        // come from a trusted source (session here, but
        // could be database or something else)
        $attributes = array(
            'razorpay_order_id' => $_SESSION['razorpay_order_id'],
            'razorpay_payment_id' => $_POST['razorpay_payment_id'],
            'razorpay_signature' => $_POST['razorpay_signature'],
        );

        $api->utility->verifyPaymentSignature($attributes);
    } catch (SignatureVerificationError $e) {
        $success = false;
        $error = 'Razorpay Error : ' . $e->getMessage();
    }
}

if ($success === true) {

    $razorpay_order_id = $_SESSION['razorpay_order_id'];
    $razorpay_payment_id = $_POST['razorpay_payment_id'];
    $email = $_SESSION['email'];
    // $price = $_SESSION['price'];

    $obj->sis_query("UPDATE `orders` SET `payment_status` = 'success', `payment_info` = '".serialize($_POST)."' WHERE `orders`.`id` ='".$_SESSION['oid']."'");

    $html = "<p>Your payment was successful</p>
             <p>Payment ID: {$_POST['razorpay_payment_id']}</p>";
} else {

    $razorpay_order_id = $_SESSION['razorpay_order_id'];

    $obj->sis_query("UPDATE `orders` SET `payment_status` = 'failed', `payment_info` = '".serialize($_POST)."' WHERE `orders`.`id` ='".$_SESSION['oid']."'");

    $html = "<p>Your payment failed</p>
             <p>{$error}</p>";
}
echo $html;