<?php
include_once('include/head.php');
if($obj->sis_check_adminauth( ) == 'success') {
$pageinfo = $obj->admin_page_info('Email', 'email-template.php', 'site_setting');

$fields = array(
    array(
        'label' => 'User Registration',
        'id' => 'email_user_register',
        'type' => 'texteditor',
        'desc' => 'You can use these tags: {username} {useremail}'
    ),
    array(
        'label' => 'New Order',
        'id' => 'email_new_order',
        'type' => 'texteditor',
        'desc' => 'You can use these tags: {username} {useremail} {orderid} {payment_status} {total_amount} {product_list} {shipping_address} {billing_address} {order_status}'
    ),
    array(
        'label' => 'Order Update',
        'id' => 'email_order_update',
        'type' => 'texteditor',
        'desc' => 'You can use these tags: {username} {useremail} {orderid} {payment_status} {total_amount} {product_list} {shipping_address} {billing_address} {order_status}'
    ),
);

$alldata =  $obj->get_multi_setting("'email_user_register', 'email_new_order', 'email_order_update'");
?>
<style>
.description {
  color: #d0a9a9;
  font-style: normal;
  font-size: 14px;
}
</style>
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header"><?php echo $pageinfo['type']; ?></div>
                <div class="card-body form-horizontal">
                    <?php if(isset($_SESSION['action_msg'])) { echo $_SESSION['action_msg']; unset($_SESSION['action_msg']); } ?>
                    <form method="POST" action="admin-action.php">
                        <input type="hidden" name="type" value='<?php echo serialize($pageinfo); ?>' />
                        <?php $obj->sis_print_setting( $fields, $alldata ); ?><hr />
                        <div class="mb-3 row">
                            <div class="col-sm-10 offset-sm-2">
                                <input type="submit" name="submit" value="update" class="btn btn-primary">
                            </div>
                        </div>
                    </form>
                    <div id="imageUpdater"></div>
                </div>
            </div>
        </div>
    </div>
</div>              

<?php }
include('include/footer.php');