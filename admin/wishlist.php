<?php
include_once 'include/head.php';

$pageinfo = $obj->admin_page_info('Wishlist', 'wishlist.php', 'wishlist');
if ($obj->sis_check_adminauth() == 'success') {
    if (isset($_GET['action']) && $_GET['action'] == 'list_view') {
        $query = "SELECT wishlist.*, user.name, user.email, user.phone, product.product_title FROM `wishlist` LEFT JOIN user on user.id = wishlist.userId LEFT JOIN product on product.id = wishlist.productId ORDER BY `wishlist`.`id` DESC";
        $paging = $obj->paging_query(10, $query);
        $stsa = $obj->sis_query_args($paging['querypage']);
        ?>

<div class="container">
    <div class="page-title">
        <h3><?php echo $pageinfo['type']; ?></h3>
        <h6>Total <?php echo $paging['total_records']; ?> records found</h6>
    </div>
    <div class="box box-primary">
        <div class="box-body">
            <?php if (isset($_SESSION['action_msg'])) {echo $_SESSION['action_msg'];unset($_SESSION['action_msg']);}?>
            <table width="100%" class="table table-hover" id="dataTables-example" style="font-size: 13px;">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product name</th>
                        <th>User Info</th>
                        <th>Add Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $ie = '1';
                    if ($stsa && $stsa->num_rows > 0) {
                        while ($row = mysqli_fetch_array($stsa)) { ?>
                    <tr>
                        <td><?php echo $ie++; ?></td>
                        <td class="text"><a href="<?php echo $obj->get_product_link($row['productId']); ?>" target="__blank"><?php echo $row['product_title']; ?></a></td>
                        <td><?php echo $row['name'].'<br />Phone: '.$row['phone'].'<br />Email: '.$row['email']; ?></td>
                        <td><?php echo date('d-m-Y @ h:m:s', strtotime($row['create_time'])); ?></td>
                    </tr>
                    <?php
                    }
                } ?>
                </tbody>
            </table>
            <?php $obj->srp_admin_pagination($paging['total_pages'], $paging['pn'], $paging['ql']);?>
        </div>
    </div>
</div>
<?php }?>

<?php }
include 'include/footer.php';