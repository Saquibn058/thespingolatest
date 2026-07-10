<?php 
include_once('admin/include/function.php'); 
include_once('include/route.php');

$request_url = '';
$url = isset($_GET['url']) ? $_GET['url'] : '';
$parts = explode('/', $url);

if (!empty($parts[0])) {
    $request_url = $parts[0];
}

if (!empty($parts[1])) {
    $action = $parts[1];
}


foreach ($routes as $route => $file) {
    if ($request_url === $route) {
        $bodyClass = $route;
        $pagename = $route;
        include_once('public/'.$file);
        exit;
    }
}

$query = "SELECT id, page_title AS post_title, page_description AS post_description from page WHERE slug='".$request_url."' LIMIT 1";
$getData = $obj->sis_query($query);
if(isset($getData['id'])) {
    $ogTitle = stz_de($getData['post_title'].' - '.$obj->get_site_title());
    $ogDescription = @strip_tags(stz_de($getData['post_description']));
    $id = $getData['id'];   
    include(COREPATH.'/public/page.php');
    exit();
}
$query = "SELECT id, b_name AS post_title, b_desc AS post_description, b_image as post_image from blogs  WHERE slug='".$request_url."' LIMIT 1";
$getData = $obj->sis_query($query);
if(isset($getData['id'])) {
    $ogTitle = stz_de($getData['post_title'].' - '.$obj->get_site_title());
    $ogDescription = @strip_tags(stz_de($getData['post_description']));
    $ogImageURL = stz_de($getData['post_image']);
    $id = $getData['id'];
    include(COREPATH.'/public/blog-details.php');
    exit();
}
// if(isset($action)) {
//     $query = "SELECT CONCAT(productsubcategory.subcategoryname, ' ', productcategory.categoryname) AS post_title, productsubcategory.id FROM `productsubcategory` LEFT JOIN productcategory on productcategory.id = productsubcategory.categoryid WHERE productcategory.slug = '{$request_url}' AND productsubcategory.slug = '{$action}' LIMIT 1";
//     $getData = $obj->sis_query($query);
//     if(isset($getData['id'])) {
//         $ogTitle = stz_de($getData['post_title'].' - '.$obj->get_site_title());
//         $id = $getData['id'];
//         include(COREPATH.'/public/sub-category.php');
//         exit();
//     }
// }

$query = "SELECT id, categoryname AS post_title, categorydescription AS post_description, categoryimage as post_image from productcategory WHERE slug='".$request_url."' LIMIT 1";
$getData = $obj->sis_query($query);
if(isset($getData['id'])) {
    $ogTitle = stz_de($getData['post_title'].' - '.$obj->get_site_title());
    $ogDescription = empty($getData['post_description']) ? '' : strip_tags(stz_de($getData['post_description']));
    $ogImageURL = stz_de($getData['post_image']);
    $id = $getData['id']; 
    include(COREPATH.'/public/category.php');
    exit();
}

$query = "SELECT id, product_title AS post_title, product_description AS post_description, product_image as post_image from product WHERE slug='".$request_url."' LIMIT 1";
$getData = $obj->sis_query($query);
if(isset($getData['id'])) {
    $ogTitle = stz_de($getData['post_title'].' - '.$obj->get_site_title());
    $ogDescription = @strip_tags(stz_de($getData['post_description']));
    $ogImageURL = stz_de($getData['post_image']);
    $id = $getData['id'];
    include(COREPATH.'/public/car-detail.php');
    exit();
}


http_response_code(404);
include_once('public/404.php');
