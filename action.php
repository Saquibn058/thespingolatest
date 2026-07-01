<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include_once('admin/include/function.php');
include_once('include/vendor.php');
ob_start(); 
        if(isset($_POST['pay_submit'])) {
            if($_POST['action'] == 'payment_oo') {
                $_SESSION['booking_data'] = $_POST;
                // print_r($_SESSION['booking_data']); exit();
                $insusr = $_SESSION['uid'];
                $_SESSION['total_paying_amount'] = $_POST['total_price'];
                // print_r($_POST); exit;
                if($insusr) {
                    if($_POST['pay_mode'] == 'cod') {
                        header('location: pay-cod');
                    } else {
                        header('location: pay');
                    }
                    exit();
                }
                $_SESSION['msg'] = 'Account Updation Error!';
                header('location: login');
                exit();
            }
        }
        if(isset($_POST['usrbooking'])) {
        // if($_POST['action'] == 'booking') {  
        // echo $_POST['pay_mode']; exit;
            $drivingLicense = handle_upload('drivingLicense', $uploadDir, $uploadRelativePath);
            $aadhar_passport = handle_upload('aadhar_passport', $uploadDir, $uploadRelativePath);          
            $userData = array(
                'product_id' => $_POST['product_id'],
                'vendor_id' => $_POST['vendor_id'],
                'categoryid' => $_POST['categoryid'],
                'paymentType' => $_POST['pay_mode'],
                'product_price' => $_POST['product_price'],
                'product_sale_price' => $_POST['product_sale_price'],
                'totalprice' => $_POST['totalprice'],
                'refundable_deposit' => $_POST['refundable_deposit'],
                'name' => $_POST['name'],
                'mobileNumber' => $_POST['mobileNumber'],
                'email' => $_POST['email'],
                'picklocation' => $_POST['picklocation'],
                'dropoffLocation' => $_POST['dropoffLocation'],
                'pickupDate' => $_POST['pickupDate'],
                'pickupTime' => $_POST['pickupTime'],
                'dropoffDate' => $_POST['dropoffDate'],
                'dropoffTime' => $_POST['dropoffTime'],
                'rentalPlanType' => $_POST['rentalPlanType'],
                'drivingLicenseNumber' => $_POST['drivingLicenseNumber'],
                'aadhar_passport' => $aadhar_passport,
                'drivingLicense' => $drivingLicense,
            );
            //  print_r($userData);exit;
            $text = $obj->get_multi_setting("'email_user_register'");
            $variables = array(
                '{username}' => $_POST['name'],
                '{useremail}' => $_POST['email']
            );
            $message = str_replace(array_keys($variables), array_values($variables), stz_de($text['email_user_register']));
            sis_send_mail($_POST['email'], 'Welcome to '.SITENAME, $message);
            
            $insusr = $obj->sis_insert_datadir($userData, 'booking');
            if($insusr['status'] == 'success') {
                $que_w = "SELECT * FROM `booking` WHERE id='{$insusr['id']}'";
                $res_w = $obj->sis_query($que_w);

                $product = "SELECT * FROM `product` WHERE id='{$res_w['product_id']}'";
                $pro_w = $obj->sis_query($product);
            // print_r($res_w);exit;
                if($_POST['pay_mode'] == 'cod') {
                    $obj->sis_query("UPDATE `booking` SET `payment_status` = 'pending' WHERE `booking`.`id` ='".$res_w['id']."'");
                    
                    echo '<p class="fw-bold">Please wait ...</p>';
                    echo '<h3 class="fw-bolder">you will be redirected soon...</h3>';
                    $oid = $insusr['id'];
                    // $order = $obj->get_order($oid);
                    $text = $obj->get_multi_setting("'email_order_update'");
                    $variables = array(
                        '{username}' => $res_w['name'],
                        '{useremail}' => $res_w['email'],
                        '{orderid}' => $oid,
                        '{payment_status}' => $res_w['payment_status'],
                        '{total_amount}' => $res_w['totalprice'],
                        '{product_list}' => $pro_w['product_title'],
                        '{pickup_address}' => $res_w['picklocation'],
                        '{dropoff_address}' => $res_w['dropoffLocation'],
                        '{pickupDate}' => $res_w['pickupDate'],
                        '{pickupTime}' => $res_w['pickupTime'],
                        '{dropoffTime}' => $res_w['dropoffTime'],
                        '{dropoffDate}' => $res_w['dropoffDate'],
                        '{order_status}' => $res_w['order_status'],
                    );
                    $message = str_replace(array_keys($variables), array_values($variables), stz_de($text['email_order_update']));
                    sis_send_mail($res_w['email'], 'Order Status Update - Order #'.$res_w['order_status'], $message);
                    
                    echo "<script>alert('Booking Successful!');</script>";
                    header('location: https://www.thespingo.com');
                    exit();
                } else {
                    header('location: pay');
                    exit();
                }
                exit();
            }
            // $_SESSION['msg'] = 'Account Creation Error!';
            // header('location: my-cart-user');
            // exit();
        // }
          
        }
        
        if ($_POST['action'] == 'update_user_password') { 
            $chkpas = $sisdb->getSingleRow("SELECT id FROM `user` WHERE password = MD5(?) AND id = ?", [$_POST['oldpassword'], $_SESSION['uid']]);
            if ($chkpas) {
                $sisdb->update("UPDATE `user` SET `password` = MD5(?) WHERE `user`.`id` = ?", [$_POST['password'], $_SESSION['uid']]);
                echo 'Password Changed Successfully.';
            } else {
                echo 'Old password does not match!';
            }
        }
        
        $yearMonthPath = date("Y") . "/" . date("m");
        $uploadDir = COREPATH . "/image/upload/" . $yearMonthPath . "/";
        $uploadRelativePath = "image/upload/" . $yearMonthPath . "/";
        
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        function handle_uploads($input, $uploadDir, $relativePath) {
        
            if (!isset($_FILES[$input]) || $_FILES[$input]['error'] !== UPLOAD_ERR_OK) {
                return '';
            }
        
            $allowed = ['jpg','jpeg','png','webp'];
            $ext = strtolower(pathinfo($_FILES[$input]['name'], PATHINFO_EXTENSION));
        
            if (!in_array($ext, $allowed)) {
                echo "Invalid file type";
                exit;
            }
        
            $newName = uniqid() . "." . $ext;
            $target = $uploadDir . $newName;
        
            if (!move_uploaded_file($_FILES[$input]['tmp_name'], $target)) {
                echo "Upload failed";
                exit;
            }
        
            return "https://www.thespingo.com/" . $relativePath . $newName;
        }
        
        if (isset($_POST['action']) && $_POST['action'] === 'user_update_profile') {
        
            $uid    = $_SESSION['uid'];
            $uname  = trim($_POST['uname']);
            $uphone = trim($_POST['uphone']);
        
            $aadharcard     = handle_uploads('aadharcard', $uploadDir, $uploadRelativePath);
            $drivinglicense = handle_uploads('drivinglicense', $uploadDir, $uploadRelativePath);
            $profileImage = handle_uploads('profileImage', $uploadDir, $uploadRelativePath);
        
            $sql = "UPDATE user SET name = ?, phone = ?";
            $params = [$uname, $uphone];
        
            if ($profileImage) {
                $sql .= ", profileImage = ?";
                $params[] = $profileImage;
            }
            
            if ($drivinglicense) {
                $sql .= ", drivinglicense = ?";
                $params[] = $drivinglicense;
            }
        
            if ($aadharcard) {
                $sql .= ", aadharcard = ?";
                $params[] = $aadharcard;
            }
        
            $sql .= " WHERE id = ?";
            $params[] = $uid;
        
            if ($sisdb->update($sql, $params)) {
                echo "Profile updated successfully.";
            } else {
                echo "Database update failed.";
            }
        }


        if (isset($_POST['action']) && $_POST['action'] == 'submit_rating') {
            // Collect form data
            $ratingData = array(
                'product_id'  => $_POST['product_id'],
                'name'        => $_POST['name'],
                'email'       => $_POST['email'],
                'rating'      => $_POST['rating'],
                'comments'    => $_POST['comments'],
                'status'      => 'inactive'
            );

            // Insert data into 'rating' table
            $insrating = $obj->sis_insert_datadir($ratingData, 'review');

            if ($insrating) {
                echo "Thank you! Your review has been submitted.";
            } else {
                echo "Error: Unable to submit your review.";
            }
        }
        
        if ($_POST['action'] == 'vendor_contact_form') {
            // if ($obj->verifyNonce($_POST['sistbs_nonce'])) {
                $msg = '<strong>Name</strong>: '.$_POST['name'].'<br>'; 
                $msg .= '<strong>Email</strong>: '.$_POST['email'].'<br>'; 
                $msg .= '<strong>Phone</strong>: '.$_POST['phone'].'<br>'; 
                $msg .= '<strong>Message</strong>: '.$_POST['msg']; 
                $send_mail = sis_send_mail('info@thespingo.com', 'Contact Form', $msg);
                if($send_mail == 'success') {
                    echo 'Thank you for contacting us! Your message has been successfully submitted. We will get back to you as soon as possible.';
                } else {
                    echo 'Error on submission';
                }
            // } else {
            //     echo 'Something went wrong';
            // }
        }
        if ($_POST['action'] == 'contact_form') {
            // if ($obj->verifyNonce($_POST['sistbs_nonce'])) {
                $msg = '<strong>Name</strong>: '.$_POST['name'].'<br>'; 
                $msg .= '<strong>Email</strong>: '.$_POST['email'].'<br>'; 
                $msg .= '<strong>Phone</strong>: '.$_POST['phone'].'<br>'; 
                $msg .= '<strong>Message</strong>: '.$_POST['msg']; 
                $send_mail = sis_send_mail('customersupport@thespingo.com', 'Contact Form', $msg);
                if($send_mail == 'success') {
                    echo 'Thank you for contacting us! Your message has been successfully submitted. We will get back to you as soon as possible.';
                } else {
                    echo 'Error on submission';
                }
            // } else {
            //     echo 'Something went wrong';
            // }
        }
ob_end_flush();