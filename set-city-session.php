<?php
    include_once('admin/include/function.php');
    if (isset($_POST['cityid'])) {
        $_SESSION['selected_cityid'] = intval($_POST['cityid']);
        echo "success";
        exit;
    }

    if (!isset($_SESSION['selected_cityid'])) {
        $_SESSION['selected_cityid'] = 4;
    }

    json_encode([
        'selected_cityid' => $_SESSION['selected_cityid']
    ]);
?>