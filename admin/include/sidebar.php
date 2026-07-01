<?php 
$get_order_cnt = $obj->sis_query("SELECT count(id) as t_order FROM `orders` WHERE order_status IS NULL AND payment_status='Completed'");
$menu_list = array(
    array('menu', 'dashboard', 'Dashboard', 'dashboard.php', 'fa fa-home'),
    array('menu', 'hr1', '<hr />', '#', ''),
    
    array('menu', 'order', 'Order', 'order.php?action=list_view', 'bi bi-cart3', $get_order_cnt['t_order']), 
    // array('menu', 'wishlist', 'Wishlist', 'wishlist.php?action=list_view', 'bi bi-heart'),
    array('menu', 'hr4', '<hr />', '#', ''),

    array('menu', 'product', 'Product', 'product.php?action=list_view', 'bi bi-cart3'), 
    array('menu', 'procategory', 'Product Category', 'product-category.php?action=list_view', 'bi bi-cart3'), 
    // array('menu', 'product-subcategory', 'Product Subcategory', 'product-subcategory.php?action=list_view', 'bi bi-cart3'),
    array('menu', 'hr2', '<hr />', '#', ''),
    array('menu', 'city', 'City', 'city.php?action=list_view', 'bi bi-buildings-fill'), 
    // array('menu', 'location', 'Location', 'location.php?action=list_view', 'bi bi-map-fill'), 
    array('menu', 'hr6', '<hr />', '#', ''),
    array('menu', 'blogs', 'Blogs', 'blogs.php?action=list_view', 'bi bi-file-earmark-text'),  
    array('menu', 'tax-class', 'Tax Class', 'tax-class.php?action=add_new', 'bi bi-calculator-fill'), 
    // array('menu', 'coupon', 'Coupon', 'coupon.php?action=list_view', 'bi bi-percent'), 
    array('menu', 'insurance', 'Insurance', 'insurance.php?action=list_view', 'bi bi-percent'), 
    array('menu', 'customerreview', 'Customer Review', 'review.php?action=list_view', 'bi bi-person-lines-fill'), 
    array('menu', 'testimonial', 'Testimonial', 'testimonial.php?action=list_view', 'bi bi-star'), 
    array('menu', 'faqs', 'Add Faqs', 'add-faqs.php?action=list_view', 'bi bi-question-circle'),
    
    array('menu', 'hr5', '<hr />', '#', ''),

    array('menu', 'vendor', 'Vendor', 'vendor.php?action=list_view', 'bi bi-person'),
    array('menu', 'user', 'User', 'user.php?action=list_view', 'bi bi-person'),
    // array('menu', 'menu', 'Menu', 'menu.php?action=add_new', 'bi bi-card-checklist'),
    array('menu', 'page', 'Page', 'page.php?action=list_view', 'bi bi-card-checklist'),

    array('menu', 'layout', 'Layout', '#', 'bi bi-card-checklist'),
    array('submenu', 'layout', 'Layout Footer', 'layout-footer.php', 'bi bi-card-checklist'), 
    array('submenu', 'layout', 'Vendor Footer Layout', 'vendor-layout-footer.php', 'bi bi-card-checklist'), 
    array('submenu', 'layout', 'Layout Homepage', 'layout-homepage.php', 'bi bi-card-checklist'), 
    array('menu', 'hr3', '<hr />', '#', ''),
    array('menu', 'email', 'Email Templates', 'email-template.php', 'bi bi-envelope'), 
    array('menu', 'setting', 'Setting', 'setting.php', 'bi bi-gear'), 
);
$obj->get_menu_list($menu_list); 

?>
<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>

<script>
$(document).ready(function() {
  $('li.active').removeClass('active').removeAttr('aria-current');
  $('a[href="' + location.pathname + '"]').closest('li').addClass('active').attr('aria-current', 'page'); 
});
$(document).ready(function() {
    $('a[href$="' + location.pathname + '"]').addClass('active');
});
</script>