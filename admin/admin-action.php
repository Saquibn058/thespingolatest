<?php
include_once 'include/function.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

// echo '<pre>',print_r($_POST),'</pre>';
// exit;
$obj = new sis();
$chk = $obj->dbconnect();
$se_id = session_id();
if (!isset($se_id)) {
    ini_set('session.use_strict_mode', 1);
    my_session_start();
    my_session_regenerate_id();
}

// if(isset($_POST['type'])) {
//  $type = @unserialize($_POST['type']); 
// }

if (isset($_POST['type'])) {
    if ($obj->is_serialized($_POST['type'])) {
        $type = @unserialize($_POST['type']);
    } else {
        $type = ['type' => $_POST['type']];
    }
} else {
    $type = ['type' => ''];
}

if($obj->sis_check_adminauth( ) == 'success') {
    ob_start();
    if(isset($_GET['id'])) { $id = intval($_GET['id']); } else { $id = ''; }
    if(isset($_GET['pvid'])) { $pvid = intval($_GET['pvid']); } else { $pvid = ''; }
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_password') {
        $id = $_POST['id'];
        $token = $_POST['token'];
        $password = $_POST['password'];
    
        if ($obj->verifyNonce($token)) {
            $password = !empty($password) ? $password : $obj->generatePassword(8);
            $data['password'] = md5($password);
            $update_password = $obj->db->updateWithArray('vendor', $data, 'id = ?', [$id]);

            if ($update_password) {
                echo "Password updated successfully! New Password: {$password}";
            } else {
                echo "Failed to update password.";
            }
        } else {
            echo "Invalid security token.";
        }
        exit();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_password_customer') {
        $id = $_POST['id'];
        $token = $_POST['token'];
        $password = $_POST['password'];
    
        if ($obj->verifyNonce($token)) {
            $password = !empty($password) ? $password : $obj->generatePassword(8);
            $data['password'] = md5($password);
            $update_password = $obj->db->updateWithArray('user', $data, 'id = ?', [$id]);
    
            if ($update_password) {
                echo "Password updated successfully! New Password: {$password}";
            } else {
                echo "Failed to update password.";
            }
        } else {
            echo "Invalid security token.";
        }
        exit();
    }

    if($type['type'] == 'Vendor') {
            $table_name = 'vendor';
            $template_name = 'vendor.php';
            if($_POST['submit'] == 'add') {            
                $insert_data = array(
                    'status' => stz_en($_POST['status']),
                    'name' => stz_en($_POST['name']),
                    'email' => stz_en($_POST['email']),
                    'phone' => stz_en($_POST['phone']),
                    'password' => md5($_POST['password']),
                    'bank_account_number' => stz_en($_POST['bank_account_number']),
                    'ifsc_code' => stz_en($_POST['ifsc_code']),
                    'aadhar_card' => $_POST['aadhar_cardurl'],
                    'pancard' => $_POST['pancardurl'],
                    'passbook_chequebook' => $_POST['passbook_chequebookurl'],
                );
                // $obj->sis_query("INSERT INTO `member` (`name`, `email`, `phone`, `password`, `status`, `profileimage`) VALUES ('{$insert_data['name']}', '{$insert_data['email']}', '{$insert_data['phone']}', '{$insert_data['password']}', '{$insert_data['status']}', '{$insert_data['profileimage']}');");
                // header('location: '.$template_name.'?action=add_new');
                // exit();
                $obj->sis_insert_data($insert_data, $table_name, $type['type'], $template_name, '?action=add_new');
                exit();
            } else {                       
                $insert_data = array(
                    'status' => stz_en($_POST['status']),
                    'name' => stz_en($_POST['name']),
                    'email' => stz_en($_POST['email']),
                    'phone' => stz_en($_POST['phone']),
                    // 'password' => md5($_POST['password']),
                    'bank_account_number' => stz_en($_POST['bank_account_number']),
                    'ifsc_code' => stz_en($_POST['ifsc_code']),
                    'aadhar_card' => $_POST['aadhar_cardurl'],
                    'pancard' => $_POST['pancardurl'],
                    'passbook_chequebook' => $_POST['passbook_chequebookurl'],
                );
                // $obj->sis_query("UPDATE `member` SET `status` = '{$insert_data['status']}', `name` = '{$insert_data['name']}', `email` = '{$insert_data['email']}', `phone` = '{$insert_data['phone']}', `profileimage` = '{$insert_data['profileimage']}' WHERE `member`.`id` = {$id};");
                // header('location: '.$template_name.'?id='.$id.'&action=edit');
                // exit();
                $obj->sis_update_data($insert_data, $table_name, $id, $type['type'], $template_name);
                exit();
            }
        }

    if(isset($_POST['submit'])) {  
        if($type['type'] == 'User' ) {
            if($_POST['submit'] == 'add' || $_POST['submit'] == 'add user') {
                $insert_data = array(
                    'name' => $_POST['name'],
                    'email' => $_POST['email'],
                    'phone' => $_POST['phone'],
                    'password' =>$_POST['password'],
                    'profileImage' => $_POST['profileImageurl'],
                    'aadharcard' => $_POST['aadharcardurl'],
                    'drivinglicense' => $_POST['drivinglicenseurl'],
                );
                $product_insert = $obj->sis_insert_datadir($insert_data, $type['tablename']);
                if($product_insert['status'] == 'success') {    
                    $_SESSION['action_msg'] = '<div class="alert alert-success bg-success""><strong>Success!</strong> '. $type['type'] .' added successfully</div>';
                    if($_POST['submit'] == 'add'){
                        header('Location: '. $type['file'] .'?id='. $product_insert['id'] .'&action=edit');
                    }else{
                        header('Location: ' . SITEURL . 'admin/order.php?action=add_new');
                    }
                } else {                         
                    $_SESSION['action_msg'] = '<div class="alert alert-success bg-danger""><strong>Error!</strong></div>'.$product_insert['status'];
                    header('Location: '. $type['file'] .'?action=add_new');
                }
                exit();
            } else {
               $insert_data = array(
                    'name' => $_POST['name'],
                    'email' => $_POST['email'],
                    'phone' => $_POST['phone'],
                    'password' =>$_POST['password'],
                    'profileImage' => $_POST['profileImageurl'],
                    'aadharcard' => $_POST['aadharcardurl'],
                    'drivinglicense' => $_POST['drivinglicenseurl'],
                );
                $product_insert = $obj->sis_update_datadir($insert_data, $type['tablename'], $id);
                if($product_insert['status'] == 'success') {   
                    $_SESSION['action_msg'] = '<div class="alert alert-success bg-success text-white"><strong>Success! </strong>'. $type['type'] .' updated successfully</div>';
                    header('Location: '. $type['file'] .'?id='. $id .'&action=edit');
                } else {                         
                    $_SESSION['action_msg'] = '<div class="alert alert-success bg-danger text-white"><strong>Error!</strong></div>';
                    header('Location: '. $type['file'] .'?action=add_new');
                }
                exit();
            }
        }
        
        if($type['type'] == 'Tax Class') {
            $table_name = $type['tablename'];
            $template_name = $type['file'];
            $tax_name = $_POST['tax_name'];
            $tax_type = $_POST['tax_type'];
            $tax_value = $_POST['tax_value'];
            $tax_incexc = $_POST['tax_incexc'];
            if($_POST['submit'] == 'add') { 
                echo 'add';
                $obj->sis_query("INSERT INTO `{$table_name}` (`id`, `tax_name`, `tax_type`, `tax_value`, `tax_incexc`) VALUES (NULL, '{$tax_name}', '{$tax_type}', '{$tax_value}', '{$tax_incexc}');");
                header('location: '.$template_name.'?action=add_new');
                exit();
            } else { 
                echo 'Edit';
                $obj->sis_query("UPDATE `{$table_name}` SET `tax_name` = '{$tax_name}', `tax_type` = '{$tax_type}', `tax_value` = '{$tax_value}', `tax_incexc` = '{$tax_incexc}' WHERE `{$table_name}`.`id` = {$id};");
                header('location: '.$template_name.'?id='.$id.'&action=edit');
                exit();
            }
        }
        
        if(isset($_POST['action']) && $_POST['action'] == 'update-password') {
            $oldid = $obj->sis_query("SELECT id, email FROM `admin` WHERE id='{$_SESSION['aid']}' AND password=md5('{$_POST['old_password']}') ");
            if(isset($oldid['id'])) {
                $obj->sis_query("UPDATE `admin` SET `password` = MD5('{$_POST['password']}') WHERE `admin`.`id` = '{$_SESSION['aid']}';");
                $_SESSION['action_msg'] = '<div class="alert alert-success" style="background: #fbc6c6;"><strong>Success!</strong> Your password has been changed.</div>';
                header('Location: https://ecommercehub.in/admin/manage-profile.php');
                exit();
            } else {
                $_SESSION['action_msg'] = '<div class="alert alert-success" style="background: #fbc6c6;"><strong>Error!</strong> Old password does not match.</div>';
                header('Location: https://ecommercehub.in/admin/manage-profile.php');
                exit();
            }
        }
        
        if($_POST['type'] == 'Menu') {
            $type = 'Menu';
            $table_name = 'menu';
            $template_name = 'menu.php';
            if(empty($_POST['menu_slug'])) {
                $slug = $obj->slugify($_POST['menu_title']);
            } else {
                $slug = $_POST['menu_slug'];
            }
            if($_POST['submit'] == 'add') {            
                $categoryData = array(
                    'menu_title' => $_POST['menu_title'],
                    'menu_slug' => $slug,
                    'menu_link' => $_POST['menu_link'],
                    'parent_menu' => $_POST['parent_menu']
                );
                $obj->sis_query("INSERT INTO `menu` (`id`, `parent_menu`, `menu_title`, `menu_slug`, `menu_link`) VALUES (NULL, '{$categoryData['parent_menu']}', '{$categoryData['menu_title']}', '{$categoryData['menu_slug']}', '{$categoryData['menu_link']}');");
                header('location: '.$template_name.'?action=add_new');
                exit();
            } else {                       
                $categoryData = array(
                    'menu_title' => $_POST['menu_title'],
                    'menu_slug' => $slug,
                    'menu_link' => $_POST['menu_link'],
                    'parent_menu' => $_POST['parent_menu']
                );
                $obj->sis_query("UPDATE `menu` SET `parent_menu` = '{$categoryData['parent_menu']}', `menu_title` = '{$categoryData['menu_title']}', `menu_slug` = '{$categoryData['menu_slug']}', `menu_link` = '{$categoryData['menu_link']}' WHERE `menu`.`id` = {$id};");
                header('location: '.$template_name.'?id='.$id.'&action=edit');
                exit();
            }
        }

        if($type['type'] == 'Blog') {
            if($_POST['submit'] == 'add') {            
                $insert_data = array(
                    'b_name' => $_POST['b_name'],
                    'b_desc' => stz_en($_POST['b_desc']),
                    'b_image' => $_POST['b_imageurl'],
                    'banner_image' => $_POST['banner_imageurl'],
                    'meta_title' => $_POST['meta_title'],
                    'meta_keywords' => $_POST['meta_keywords'],
                    'meta_description' => $_POST['meta_description'],
                    'slug' => $obj->slugify($_POST['b_name']),
                );
                $blog_insert = $obj->sis_insert_datadir($insert_data, $type['tablename']);
                if($blog_insert['status'] == 'success') {    
                    $_SESSION['action_msg'] = '<div class="alert alert-success bg-success""><strong>Success!</strong> '. $type['type'] .' added successfully</div>';
                    header('Location: '. $type['file'] .'?id='. $blog_insert['id'] .'&action=edit');
                } else {                         
                    $_SESSION['action_msg'] = '<div class="alert alert-success bg-danger""><strong>Error!</strong></div>';
                    header('Location: '. $type['file'] .'?action=add_new');
                }
                exit();
            } else {          
                $insert_data = array(
                    'b_name' => $_POST['b_name'],
                    'b_desc' => stz_en($_POST['b_desc']),
                    'b_image' => $_POST['b_imageurl'],
                    'banner_image' => $_POST['banner_imageurl'],
                    'meta_title' => $_POST['meta_title'],
                    'meta_keywords' => $_POST['meta_keywords'],
                    'meta_description' => $_POST['meta_description'],
                    'slug' => $obj->slugify($_POST['b_name']),
                );
                
                $blog_insert = $obj->sis_update_datadir($insert_data, $type['tablename'], $id);
                if($blog_insert['status'] == 'success') {   
                    $_SESSION['action_msg'] = '<div class="alert alert-success bg-success text-white"><strong>Success!</strong> Blog updated successfully</div>';
                    header('Location: '. $type['file'] .'?id='. $id .'&action=edit');
                } else {                         
                    $_SESSION['action_msg'] = '<div class="alert alert-success bg-danger text-white"><strong>Error!</strong></div>';
                    header('Location: '. $type['file'] .'?action=add_new');
                }
                exit();
            }
        }
        
        if($type['type'] == 'Product Category') {
            if($_POST['submit'] == 'add') {            
                $insert_data = array(
                    'categoryname' => stz_en($_POST['categoryname']),
                    'categorydescription' => stz_en($_POST['categorydescription']),
                    'categoryimage' => $_POST['categoryimageurl'],
                    'slug' => $obj->slugify($_POST['categoryname'])
                );
                $obj->sis_insert_data($insert_data, $type['tablename'], $type['type'], $type['file'], '?action=add_new');
                exit();
            } else {                       
                $insert_data = array(
                    'categoryname' => stz_en($_POST['categoryname']),
                    'categorydescription' => stz_en($_POST['categorydescription']),
                    'categoryimage' => $_POST['categoryimageurl'],
                    'slug' => $obj->slugify($_POST['categoryname'])
                );
                $obj->sis_update_data($insert_data, $type['tablename'], $id, $type['type'], $type['file']);
                exit();
            }
        }
        
        if($type['type'] == 'Product Subcategory') {
            if($_POST['submit'] == 'add') {            
                $insert_data = array(
                    'categoryid' => intval($_POST['categoryid']),
                    'subcategoryname' => stz_en($_POST['subcategoryname']),
                    'subcategory_image' => stz_en($_POST['subcategoryimageurl']),
                    'slug' => $obj->slugify($_POST['subcategoryname'])
                );
                $obj->sis_insert_data($insert_data, $type['tablename'], $type['type'], $type['file'], '?action=add_new');
                exit();
            } else {                       
                $insert_data = array(
                    'categoryid' => intval($_POST['categoryid']),
                    'subcategoryname' => stz_en($_POST['subcategoryname']),
                    'subcategory_image' => stz_en($_POST['subcategoryimageurl']),
                    'slug' => $obj->slugify($_POST['subcategoryname'])
                );
                $obj->sis_update_data($insert_data, $type['tablename'], $id, $type['type'], $type['file']);
                exit();
            }
        }

        if($type['type'] == 'City') {
            if($_POST['submit'] == 'add') {            
                $insert_data = array(
                    'city_status' => intval($_POST['city_status']),
                    'cityname' => stz_en($_POST['cityname']),
                    'cityimage' => stz_en($_POST['cityimageurl']),
                    'slug' => $obj->slugify($_POST['cityname'])
                );
                $obj->sis_insert_data($insert_data, $type['tablename'], $type['type'], $type['file'], '?action=add_new');
                exit();
            } else {                       
                $insert_data = array(
                    'city_status' => intval($_POST['city_status']),
                    'cityname' => stz_en($_POST['cityname']),
                    'cityimage' => stz_en($_POST['cityimageurl']),
                    'slug' => $obj->slugify($_POST['cityname'])
                );
                $obj->sis_update_data($insert_data, $type['tablename'], $id, $type['type'], $type['file']);
                exit();
            }
        }
        if($type['type'] == 'Location') {
            if($_POST['submit'] == 'add') {            
                $insert_data = array(
                    'cityid' => intval($_POST['cityid']),
                    'locationname' => stz_en($_POST['locationname']),
                    'pincode' => stz_en($_POST['pincode']),
                    'slug' => $obj->slugify($_POST['locationname'])
                );
                $obj->sis_insert_data($insert_data, $type['tablename'], $type['type'], $type['file'], '?action=add_new');
                exit();
            } else {                       
                $insert_data = array(
                    'cityid' => intval($_POST['cityid']),
                    'locationname' => stz_en($_POST['locationname']),
                    'pincode' => stz_en($_POST['pincode']),
                    'slug' => $obj->slugify($_POST['locationname'])
                );
                $obj->sis_update_data($insert_data, $type['tablename'], $id, $type['type'], $type['file']);
                exit();
            }
        }
        
        if($type['type'] == 'Insurance') {
            if($_POST['submit'] == 'add') {            
                $insert_data = array(
                    'name' => stz_en($_POST['name']),
                    'price' => stz_en($_POST['price']),
                    'tagline' => stz_en($_POST['tagline']),
                );
                $obj->sis_insert_data($insert_data, $type['tablename'], $type['type'], $type['file'], '?action=add_new');
                exit();
            } else {                       
                $insert_data = array(
                    'name' => stz_en($_POST['name']),
                    'price' => stz_en($_POST['price']),
                    'tagline' => stz_en($_POST['tagline']),
                );
                $obj->sis_update_data($insert_data, $type['tablename'], $id, $type['type'], $type['file']);
                exit();
            }
        }
        
        if($type['type'] == 'Testimonial') {
            $type = 'Testimonial';
            $table_name = 'testimonial';
            $template_name = 'testimonial.php';
            if($_POST['submit'] == 'add') {            
                $insert_data = array(
                    'reviewer_name' => stz_en($_POST['reviewer_name']),
                    'reviewer_post' => stz_en($_POST['reviewer_post']),
                    'review_text' => stz_en($_POST['review_text']),
                    'rating' => stz_en($_POST['rating']),
                    'profile_image' => stz_en($_POST['profile_imageurl']),
                );
                $obj->sis_insert_data($insert_data, $table_name, $type, $template_name, '?action=add_new');
                exit();
            } else {                       
                $insert_data = array(
                    'reviewer_name' => stz_en($_POST['reviewer_name']),
                    'reviewer_post' => stz_en($_POST['reviewer_post']),
                    'review_text' => stz_en($_POST['review_text']),
                    'rating' => stz_en($_POST['rating']),
                    'profile_image' => stz_en($_POST['profile_imageurl']),
                );
                // $obj->sis_update_data($insert_data, $type['tablename'], $id, $type['type'], $type['file']);
                $obj->sis_update_data($insert_data, $table_name, $id, $type, $template_name);
                exit();
            }
        }
        
        if($type['type'] == 'Faqs') {
            $type = 'Faqs';
            $table_name = 'faqs';
            $template_name = 'add-faqs.php';
            if($_POST['submit'] == 'add') {            
                $insert_data = array(
                    'faq_question' => stz_en($_POST['faq_question']),
                    'faq_answer' => stz_en($_POST['faq_answer']),
                    'page' => stz_en($_POST['page']),
                );
                $obj->sis_insert_data($insert_data, $table_name, $type, $template_name, '?action=add_new');
                exit();
            } else {                       
                 $insert_data = array(
                    'faq_question' => stz_en($_POST['faq_question']),
                    'faq_answer' => stz_en($_POST['faq_answer']),
                    'page' => stz_en($_POST['page']),
                );
                // $obj->sis_update_data($insert_data, $type['tablename'], $id, $type['type'], $type['file']);
                $obj->sis_update_data($insert_data, $table_name, $id, $type, $template_name);
                exit();
            }
        }
        
        // echo 'Type: '.$type['type']; exit();
        if($type['type'] == 'Product') {
            
            // echo 'Archit'; exit;
            if($_POST['submit'] == 'add') { 
                $registration = stz_en($_POST['registration_number']);
                $title        = $_POST['product_title'];
                $slugText = $registration . '-' . $title;
                $insert_data = array(
                    'product_category' => intval($_POST['product_category']),
                    // 'product_subcategory' => intval($_POST['product_subcategory']),
                    'location' => stz_en($_POST['location']),
                    'product_title' => stz_en($_POST['product_title']),
                    'gst_number' => $_POST['gst_number'],
                    'registration_number' => stz_en($_POST['registration_number']),
                    'car_year' => stz_en($_POST['car_year']),
                    'car_model' => stz_en($_POST['car_model']),
                    'refundable_deposit' => floatval($_POST['refundable_deposit']),
                    'product_status' => stz_en($_POST['product_status']),
                    'car_with' => stz_en($_POST['car_with']),
                    'product_description' => stz_en($_POST['product_description']),
                    'product_features' => stz_en($_POST['product_features']),
                    'product_image' => $_POST['product_imageurl'],
                    'registration_certificate' => $_POST['registration_certificateurl'],
                    'insurance_certificate' => $_POST['insurance_certificateurl'],
                    'pollution_certificate' => $_POST['pollution_certificateurl'],
                    'host_name' => $_POST['host_name'],
                    'rtype' => $_POST['rtype'],
                    'liquide_type' => $_POST['liquide_type'],
                    'product_city' => intval($_POST['product_city']),
                    'product_price' => $_POST['product_price'],
                    // 'product_sale_price' => $_POST['product_sale_price'],
                    'base_fare_amount' => $_POST['base_fare_amount'],
                    // 'host_deliver_car_location' => $_POST['host_deliver_car_location'],
                    'tax_class' => $_POST['tax_class'],
                    'product_gallery' => $_POST['product_galleryurl'],
                    'slug' => $obj->slugify($slugText),
                    'kms_limit' => $_POST['kms_limit'],
                    'Excess_kms_charge' => $_POST['Excess_kms_charge'],
                );
                $product_insert = $obj->sis_insert_datadir($insert_data, $type['tablename']);
                if($product_insert['status'] == 'success') {    
                    // if(!empty($_POST['product_type']) && !empty($_POST['product_color']) && !empty($_POST['product_size']) && !empty($_POST['product_stock']) && !empty($product_insert['id'])) {
                    //     $obj->sis_insert_variation($_POST['product_type'], $_POST['product_color'], $_POST['product_size'], $_POST['product_stock'], $product_insert['id']);
                    // }
                    $_SESSION['action_msg'] = '<div class="alert alert-success bg-success""><strong>Success!</strong> '. $type['type'] .' added successfully</div>';
                    header('Location: '. $type['file'] .'?id='. $product_insert['id'] .'&action=edit');
                } else {                         
                    $_SESSION['action_msg'] = '<div class="alert alert-success bg-danger""><strong>Error!</strong></div>';
                    header('Location: '. $type['file'] .'?action=add_new');
                }
                exit();
            } else {
                $registration = stz_en($_POST['registration_number']);
                $title        = $_POST['product_title'];
                $slugText = $registration . '-' . $title;
               $insert_data = array(
                    'product_category' => intval($_POST['product_category']),
                    // 'product_subcategory' => intval($_POST['product_subcategory']),
                    'location' => stz_en($_POST['location']),
                    'product_title' => stz_en($_POST['product_title']),
                    'gst_number' => $_POST['gst_number'],
                    'registration_number' => stz_en($_POST['registration_number']),
                    'car_year' => stz_en($_POST['car_year']),
                    'car_model' => stz_en($_POST['car_model']),
                    'refundable_deposit' => floatval($_POST['refundable_deposit']),
                    'product_status' => stz_en($_POST['product_status']),
                    'car_with' => stz_en($_POST['car_with']),
                    'product_description' => stz_en($_POST['product_description']),
                    'product_features' => stz_en($_POST['product_features']),
                    'product_image' => $_POST['product_imageurl'],
                    'registration_certificate' => $_POST['registration_certificateurl'],
                    'insurance_certificate' => $_POST['insurance_certificateurl'],
                    'pollution_certificate' => $_POST['pollution_certificateurl'],
                    'host_name' => $_POST['host_name'],
                    'rtype' => $_POST['rtype'],
                    'liquide_type' => $_POST['liquide_type'],
                    'product_city' => intval($_POST['product_city']),
                    'product_price' => $_POST['product_price'],
                    // 'product_sale_price' => $_POST['product_sale_price'],
                    'base_fare_amount' => $_POST['base_fare_amount'],
                    // 'host_deliver_car_location' => $_POST['host_deliver_car_location'],
                    'tax_class' => $_POST['tax_class'],
                    'product_gallery' => $_POST['product_galleryurl'],
                    'slug' => $obj->slugify($slugText),
                    'kms_limit' => $_POST['kms_limit'],
                    'Excess_kms_charge' => $_POST['Excess_kms_charge'],
                );
                
                $product_insert = $obj->sis_update_datadir($insert_data, $type['tablename'], $id);
                if($product_insert['status'] == 'success') {   
                    // if(!empty($_POST['product_type']) && !empty($_POST['product_color']) && !empty($_POST['product_size']) && !empty($_POST['product_stock']) && !empty($product_insert['id'])) {
                    //     $obj->sis_insert_variation($_POST['product_type'], $_POST['product_color'], $_POST['product_size'], $_POST['product_stock'], $product_insert['id']);
                    // }
                    $_SESSION['action_msg'] = '<div class="alert alert-success bg-success text-white"><strong>Success!</strong> Product updated successfully</div>';
                    header('Location: '. $type['file'] .'?id='. $id .'&action=edit');
                } else {                         
                    $_SESSION['action_msg'] = '<div class="alert alert-success bg-danger text-white"><strong>Error!</strong></div>';
                    header('Location: '. $type['file'] .'?action=add_new');
                }
                exit();
            }
        }
        
        if($type['type'] == 'Product Variation') {
            if($_POST['submit'] == 'add') {            
                $insert_data = array(
                    'variation_status' => stz_en($_POST['variation_status']),
                    'var_type' => $_POST['var_type'],
                    'var_kms_limit' => $_POST['var_kms_limit'], 
                    'var_booking_type' => $_POST['var_booking_type'], 
                    'var_refundable_deposit' => $_POST['var_refundable_deposit'], 
                    'var_pid' => $id, 
                    'var_sku' => $_POST['var_sku'], 
                    'var_price' => $_POST['var_price'], 
                    'var_sale_price' => $_POST['var_sale_price'], 
                    'var_qty' => $_POST['var_qty'], 
                    'var_image' => $_POST['var_imageurl'], 
                    'var_Excess_kms_charge' => $_POST['var_Excess_kms_charge'], 
                );
                $obj->sis_insert_datadir($insert_data, $type['tablename']);
                header('location: '.SITEURL.'admin/product.php?id='.$id.'&action=edit');
                exit();
            } else {           
                $insert_data = array(
                    'variation_status' => stz_en($_POST['variation_status']),
                    'var_type' => $_POST['var_type'],
                    'var_kms_limit' => $_POST['var_kms_limit'], 
                    'var_booking_type' => $_POST['var_booking_type'], 
                    'var_refundable_deposit' => $_POST['var_refundable_deposit'], 
                    'var_pid' => $id, 
                    'var_sku' => $_POST['var_sku'], 
                    'var_price' => $_POST['var_price'], 
                    'var_sale_price' => $_POST['var_sale_price'], 
                    'var_qty' => $_POST['var_qty'], 
                    'var_image' => $_POST['var_imageurl'], 
                    'var_Excess_kms_charge' => $_POST['var_Excess_kms_charge'], 
                );
                $obj->sis_update_vardata($insert_data, $type['tablename'], $pvid);
                header('location: '.SITEURL.'admin/product.php?id='.$id.'&action=edit&vaction=edit&pvid='.$pvid);
                exit();
            }
        }
        
        if($type['type'] == 'Page') {
            if($_POST['submit'] == 'add') {            
                $insert_data = array(
                    'page_title' => stz_en($_POST['page_title']),
                    'page_content' => stz_en($_POST['page_content']),
                    'page_description' => stz_en($_POST['page_description']),
                    'slug' => $obj->slugify($_POST['page_title'])
                );
                $obj->sis_insert_data($insert_data, $type['tablename'], $type['type'], $type['file'], '?action=add_new');
                exit();
            } else {                       
                $insert_data = array(
                    'page_title' => stz_en($_POST['page_title']),
                    'page_content' => stz_en($_POST['page_content']),
                    'page_description' => stz_en($_POST['page_description']),
                    'slug' => $obj->slugify($_POST['page_title'])
                );
                $obj->sis_update_data($insert_data, $type['tablename'], $id, $type['type'], $type['file']);
                exit();
            }
        }

        if($type['type'] == 'Setting') {
            if($_POST['submit'] == 'update') {                       
                $categoryData = array(
                    'site_logo_url' => $_POST['site_logo_urlurl'],
                    'site_icon_url' => $_POST['site_icon_urlurl'],
                    'site_title' => stz_en($_POST['site_title']),
                    'site_description' => stz_en($_POST['site_description']),
                    'site_tags' => stz_en($_POST['site_tags']),
                    'facebook_url' => $_POST['facebook_url'],
                    'instagram_url' => $_POST['instagram_url'],
                    'youtube_url' => $_POST['youtube_url'],
                    'twitter_url' => $_POST['twitter_url'],
                    'linkedin_url' => $_POST['linkedin_url'],
                    'whatsapp_number' => $_POST['whatsapp_number'],
                    'admin_email' => $_POST['admin_email'],
                    'site_address' => $_POST['site_address'],
                    'cod_status' => $_POST['cod_status']
                );
                $obj->sis_update_setting($categoryData, $type['file']);
                exit();
            }
        }

        if($type['type'] == 'Email') {
            if($_POST['submit'] == 'update') {                       
                $categoryData = array(
                    'email_user_register' => stz_en($_POST['email_user_register']),
                    'email_new_order' => stz_en($_POST['email_new_order']),
                    'email_order_update' => stz_en($_POST['email_order_update'])
                );
                $obj->sis_update_setting($categoryData, $type['file']);
                exit();
            }
        }

        if($type['type'] == 'Homepage') {
            if($_POST['submit'] == 'update') {                      
                $categoryData = array(
                    // 'hero_img1' => $_POST['hero_img1'],
                    'slide_1_image' => $_POST['slide_1_imageurl'],
                    'slide_1_link' => $_POST['slide_1_link'],
                    'slide_2_image' => $_POST['slide_2_imageurl'],
                    'slide_2_link' => $_POST['slide_2_link'],
                    'slide_3_image' => $_POST['slide_3_imageurl'],
                    'slide_3_link' => $_POST['slide_3_link'],
                    'slide_4_image' => $_POST['slide_4_imageurl'],
                    'slide_4_link' => $_POST['slide_4_link'],
                    'feature_cate_img1' => $_POST['feature_cate_img1url'],
                    'feature_cate_text1' => $_POST['feature_cate_text1'],
                    'feature_cate_btntxt1' => $_POST['feature_cate_btntxt1'],
                    'feature_cate_btnlnk1' => $_POST['feature_cate_btnlnk1'],
                    'feature_cate_img2' => $_POST['feature_cate_img2url'],
                    'feature_cate_text2' => $_POST['feature_cate_text2'],
                    'feature_cate_btntxt2' => $_POST['feature_cate_btntxt2'],
                    'feature_cate_btnlnk2' => $_POST['feature_cate_btnlnk2'],
                    'feature_cate_img3' => $_POST['feature_cate_img3url'],
                    'feature_cate_text3' => $_POST['feature_cate_text3'],
                    'feature_cate_btntxt3' => $_POST['feature_cate_btntxt3'],
                    'feature_cate_btnlnk3' => $_POST['feature_cate_btnlnk3'],
                    'prosli_img' => $_POST['prosli_imgurl'],
                    'prosli_title' => $_POST['prosli_title'],
                    'prosli_subtitle' => $_POST['prosli_subtitle'],
                    'prosli_orderby' => $_POST['prosli_orderby'],
                    'prosli_totalpost' => $_POST['prosli_totalpost'],
                    'feature_cate_color1' => $_POST['feature_cate_color1'],
                    'feature_cate_color2' => $_POST['feature_cate_color2'],
                    'feature_cate_color3' => $_POST['feature_cate_color3'],
                );
                $obj->sis_update_setting($categoryData, $type['file']);
                exit();
            }
        }
        
        if($type['type'] == 'Profile') {
            if($_POST['submit'] == 'update') {                      
                $categoryData = array(
                    'name' => $_POST['name'],
                    'email' => $_POST['email']
                );
                $obj->sis_update_data($categoryData, $type['tablename'], $id, $type['type'], $type['file']);
                exit();
            }
        }

        if($type['type'] == 'Footer') {
            if($_POST['submit'] == 'update') {                      
                $categoryData = array(
                    'footerColOne' => stz_en($_POST['footerColOne']),
                    'footerColTwo' => stz_en($_POST['footerColTwo']),
                    'footerColThree' => stz_en($_POST['footerColThree']),
                    'footerColFour' => stz_en($_POST['footerColFour']),
                );
                $obj->sis_update_setting($categoryData, $type['file']);
                exit();
            }
        }
        
        if($type['type'] == 'Vendor Footer') {
            if($_POST['submit'] == 'update') {                      
                $categoryData = array(
                    'vendorfooterColOne' => stz_en($_POST['vendorfooterColOne']),
                    'vendorfooterColTwo' => stz_en($_POST['vendorfooterColTwo']),
                    'vendorfooterColThree' => stz_en($_POST['vendorfooterColThree']),
                    'vendorfooterColFour' => stz_en($_POST['vendorfooterColFour']),
                );
                $obj->sis_update_setting($categoryData, $type['file']);
                exit();
            }
        }
        
        if($type['type'] == 'Coupon') {
            if($_POST['submit'] == 'add') {            
                $insert_data = array(
                    'dtype' => $_POST['dtype'],
                    'category' => $_POST['category'],
                    'productId' => $_POST['productId'],
                    'code' => $_POST['code'],
                    'discount_amount' => $_POST['discount_amount'],
                    'min_amount' => $_POST['min_amount'],
                    'start_date' => $_POST['start_date'],
                    'end_date' => $_POST['end_date'],
                    'featured' => $_POST['featured'],
                    'status' => $_POST['status']
                );
                $obj->sis_insert_data($insert_data, $type['tablename'], $type['type'], $type['file'], '?action=add_new');
                exit();
            } else {                       
                $insert_data = array(
                    'dtype' => $_POST['dtype'],
                    'category' => $_POST['category'],
                    'productId' => $_POST['productId'],
                    'code' => $_POST['code'],
                    'discount_amount' => $_POST['discount_amount'],
                    'min_amount' => $_POST['min_amount'],
                    'start_date' => $_POST['start_date'],
                    'end_date' => $_POST['end_date'],
                    'featured' => $_POST['featured'],
                    'status' => $_POST['status']
                );
                $obj->sis_update_data($insert_data, $type['tablename'], $id, $type['type'], $type['file']);
                exit();
            }
        }
        
        if($type['type'] == 'Order') {
            if($_POST['submit'] == 'Add Order') {      
                    // $insOrder =  $obj->sis_insert_order($se_id, 'Direct', $o_status, '', $uid); 
                    $insOrder = $obj->sis_insert_order($se_id, $pid, null, $_POST['pick_up_date'].$_POST['pick_up_time'], 
                                    $_POST['drop_off_date'].$_POST['drop_off_time'], $_POST['destination'], 'cod', 'Pending', '', $uid);

                    // $order = $obj->get_order($insOrder);
                    $text = $obj->get_multi_setting("'email_order_update'");
                    $variables = array(
                        '{username}' => $order['name'],
                        '{useremail}' => $order['email'],
                        '{orderid}' => $insOrder,
                        '{payment_status}' => $order['payment_status'],
                        '{total_amount}' => $order['payment_amount'],
                        '{product_list}' => $order['product_list'],
                        '{shipping_address}' => $order['shipping'],
                        '{billing_address}' => $order['billing'],
                        '{order_status}' => $o_status
                    );
                    $message = str_replace(array_keys($variables), array_values($variables), stz_de($text['email_order_update']));
                    sis_send_mail($order['email'], 'Regarding Ecommercehub Enterprise Order #'.$order['id'].' '.$order['order_status'], $message);
                    
                    $_SESSION['oid'] = $insOrder;
                    unset($_SESSION['cartn']);
                header('location: order.php?oid='.$insOrder.'&action=edit');
                exit();
            } else {
                $oid = $_POST['oid'];
                $oid = $_POST['oid'];
                $o_status = $_POST['order_status'];
                $p_status = $_POST['payment_status'];
                $obj->sis_query("UPDATE `orders` SET `order_status` = '".$o_status."', `payment_status` = '".$p_status."' WHERE `orders`.`id` ='".$oid."'");
                // $order = $obj->get_order($oid);
                $que_w = "SELECT * FROM `orders` WHERE id='{$oid}'";
                $res_w = $obj->sis_query($que_w);
                $text = $obj->get_multi_setting("'email_order_update'");
                $variables = array(
                    '{username}' => $res_w['name'],
                    '{useremail}' => $res_w['email'],
                    '{orderid}' => $oid,
                    '{payment_status}' => $res_w['payment_status'],
                    '{total_amount}' => $res_w['payment_amount'],
                    '{product_list}' => $res_w['product_list'],
                    '{shipping_address}' => $res_w['shipping'],
                    '{billing_address}' => $res_w['billing'],
                    '{order_status}' => $res_w
                );
                $message = str_replace(array_keys($variables), array_values($variables), stz_de($text['email_order_update']));
                sis_send_mail($res_w['email'], 'Order Status Update - Order #'.$res_w['order_status'], $message);
                $_SESSION['action_msg'] = '<div class="alert alert-success" style="background: #fbc6c6;"><strong>Success!</strong> Order updated successfully</div>';
                header('location: order.php?oid='.$oid.'&action=edit');
                exit();
            }
            
            if($_POST['type'] == 'Tax Class') {
                $type = $type['type'];
                $table_name = $type['tablename'];
                $template_name = $type['file'];
                if($_POST['submit'] == 'add') { 
                    $obj->sis_query("INSERT INTO `{$table_name}` (`id`, `tax_name`, `tax_type`, `tax_value`, `tax_incexc`) VALUES (NULL, '{$_POST['tax_name']}', '{$_POST['tax_type']}', '{$_POST['tax_value']}', '{$_POST['tax_incexc']}');");
                    header('location: '.$template_name.'?action=add_new');
                    exit();
                } else { 
                    $obj->sis_query("UPDATE `{$table_name}` SET `tax_name` = '{$_POST['tax_name']}', `tax_type` = '{$_POST['tax_type']}', `tax_value` = '{$_POST['tax_value']}', `tax_incexc` = '{$_POST['tax_incexc']}' WHERE `{$table_name}`.`id` = {$id};");
                    header('location: '.$template_name.'?id='.$id.'&action=edit');
                    exit();
                }
            }
        }
    }
    
    ob_end_flush();
}

