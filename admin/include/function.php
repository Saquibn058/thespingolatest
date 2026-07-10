<?php
header("X-Frame-Options: DENY");
header("X-XSS-Protection: 1; mode=block");
header("X-Content-Type-Options: nosniff");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Max-Age: 3600");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit();
}

require_once 'config.php';

if (SIS_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

if (!isset($_SESSION)) {
    session_start();
}

$se_id = session_id();
if (!$se_id) {
    ini_set('session.use_strict_mode', 1);
    session_start();
    session_regenerate_id();
}

$referrer = $_SERVER['HTTP_HOST'];
$allowedDomain = 'thespingo.com';
if (strpos($referrer, $allowedDomain) === false) {
    exit();
}

require_once COREPATH.'/admin/include/sisdb.php';
require_once COREPATH.'/admin/include/connection.php';
require_once COREPATH.'/admin/include/error-handler.php';
require_once COREPATH.'/mail.php';

$obj = new sis();
$chk = $obj->dbconnect();
$sisdb = new sisdb();

function stz_en($val) {
    if(!empty($val)) {
        return htmlentities($val, ENT_QUOTES);
    }
}

function stz_de($val) {
    if(!empty($val)) {
        return html_entity_decode($val, ENT_QUOTES);
    }
}

function modifyQueryParams($paramsToAdd = array(), $paramsToRemove = array()) {
    $url = (empty($_SERVER['HTTPS']) ? 'http' : 'https') . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
    $queryParams = array();
    parse_str(parse_url($url, PHP_URL_QUERY), $queryParams);
    foreach ($paramsToAdd as $key => $value) {
        $queryParams[$key] = $value;
    }
    foreach ($paramsToRemove as $key) {
        unset($queryParams[$key]);
    }
    $query = http_build_query($queryParams);
    $finalUrl = strtok($url, '?') . ($query ? '?' . $query : '');
    return $finalUrl;
}

function modify_image_url($url, $size = 'medium') {
    $size_mappings = array(
        'small' => '150x150',
        'medium' => '300x300',
        'large' => '600x600',
        'full' => '', 
    );
    if (empty($url)) {
        return SITEURL.'image/no-image.jpg';
    }
    if (!isset($size_mappings[$size])) {
        $size = 'medium';
    }
    if ($size !== 'full') {
        $parts = pathinfo($url);
        $modified_url = $parts['dirname'] . '/' . $parts['filename'] . '-' . $size_mappings[$size] . '.' . $parts['extension'];
    } else {
        $modified_url = $url;
    }
    return $modified_url;
}

function sendMemberWelcomeMail($name, $email) {
    $subject = "Welcome to Srpurvi – Member Registration Successful";

    $body = "
        <p>Dear <strong>$name</strong>,</p>
        <p>Welcome to <strong>Srpurvi</strong>! Your member account has been successfully registered.</p>
        <p>We’re excited to have you on board. You can now log in and start exploring our services.</p>
        <p>If you have any questions or need help, feel free to contact our support team.</p>
        <p>Best regards,<br>Team Srpurvi</p>
    ";

    return sis_send_mail($email, $subject, $body);
}

function action_msg($message, $type = 'success') {
    // Define valid types for the message
    $valid_types = ['success', 'error', 'warning', 'info'];
    
    // If the passed type is not valid, default to 'info'
    if (!in_array($type, $valid_types)) {
        $type = 'info';
    }

    // Bootstrap alert classes based on the type
    $alert_class = '';
    switch ($type) {
        case 'success':
            $alert_class = 'alert-success';
            break;
        case 'error':
            $alert_class = 'alert-danger';
            break;
        case 'warning':
            $alert_class = 'alert-warning';
            break;
        case 'info':
            $alert_class = 'alert-info';
            break;
    }

    // Return the Bootstrap alert HTML
    return '<div class="alert ' . $alert_class . ' alert-dismissible fade show" role="alert">'
         . $message 
         . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>'
         . '</div>';
}

// include_once COREPATH.'/include/shortcode.php';
