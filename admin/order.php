<?php
include_once('include/head.php');

if($obj->sis_check_adminauth( ) == 'success') {
    $filter = '';
    if ( isset( $_GET['filter_by'] ) ) {
        $filter = " WHERE ".$_GET['filter_by']." LIKE '%%".$_GET['filter_text']."%%'";
    } else {
        $filter = "";
    }
    if(isset($_GET['oid'])) { $id = intval($_GET['oid']); } else { $id = ''; }
    $query = "SELECT orders.*, 
            vendor.name as vname, vendor.phone as vphone, vendor.email as vemail, 
            user.name as uname, user.phone as uphone, user.email as uemail, 
            GROUP_CONCAT(product.product_title SEPARATOR ', ') AS product_titles
          FROM orders
          LEFT JOIN vendor ON vendor.id = orders.vendor_id
          LEFT JOIN user ON user.id = orders.uid
          LEFT JOIN product ON product.id = orders.pid
          $filter
          GROUP BY orders.id
          ORDER BY orders.id DESC";

    $alldata = $obj->sis_query("SELECT * FROM `orders` WHERE id='".$id."'"); 
    $pageinfo = $obj->admin_page_info('Order', 'order.php');   
    if (isset($_GET['del'])) {
        $obj->sis_query("DELETE FROM orders WHERE `orders`.`id` = '".$id."'");
        $_SESSION['action_msg'] = '<div class="alert alert-success" style="background: #fbc6c6;">'.$pageinfo['type'].' deleted !!</div>';
    }
?>
<style>
    .card { overflow: scroll; }
</style>
<?php 
if(isset($_GET['action']) && $_GET['action'] == 'add_new') { 
    include('include/templates/insert-order.php');
}
if(isset($_GET['action']) && $_GET['action'] == 'add_new_user') { 
    include('include/templates/add-user.php');
}

if(isset($_GET['action']) && $_GET['action'] == 'edit') { 
    include('include/templates/edit-order.php');
}
?>

<?php if(isset($_GET['action']) && $_GET['action'] == 'list_view') { 
$paging = $obj->paging_query(10, $query);
$stsa = $obj->sis_query_args($paging['querypage']);
?>
<div class="container">
    <div class="page-title">
        <h3><?php echo $pageinfo['type']; ?>
            <!--<a href="<?php echo $pageinfo['file']; ?>?action=add_new"-->
            <!--    class="btn btn-sm btn-outline-primary float-end"><i class="bi bi-person-add"></i> Add New</a>-->
        </h3>
        <h6>Total <?php echo $paging['total_records']; ?> records found</h6>
    </div>
    <form method="GET" action="order.php">
        <div class="row py-2 bg-light m-0 mb-2">
    		<div class="col-md-3">
    		        <input type="hidden" name="action" value="list_view">
    			    <select class="form-select" name="filter_by">
    			        <option value="orders.id">By Order ID</option>
    			        <option value="orders.user_info">By Username</option>
    			        <option value="orders.user_info">By Email</option>
    			        <option value="orders.user_info">By Phone</option>
    			    </select>
    			</div>
    			<div class="col-md-7"><input class="form-control" type="text" name="filter_text" value=""></div>
    			<div class="col-md-2"><input class="btn btn-secondary" type="submit" value="Search" style="width: 100%;"></div>
    		</tr>
    	</div>
	</form>
    <div class="box box-primary">
        <div class="box-body">
            <?php if(isset($_SESSION['action_msg'])) { echo $_SESSION['action_msg']; unset($_SESSION['action_msg']); } ?>
            <table width="100%" class="table table-hover" id="dataTables-order" style="font-size: 13px;">
                <thead>
                    <tr>
                        <th>Order No.</th>
                        <th>Host</th>
                        <th>User</th>
                        <th>Vehicle</th>
                        <th>Order Status</th>
                        <th>Payment Status</th>
                        <th>Order Amount</th>
                        <th>Date/Time</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if($stsa && $stsa->num_rows > 0) {
                        while($row = mysqli_fetch_array($stsa)) { ?>
                        <tr>
                            <td><a href="#" onclick="openInvoiceWindow('<?php echo $row['id']; ?>')">#<?php echo $row['id']; ?></a></td>
                            <td><?php echo $row['vname'].'<span>Phone: '.$row['vphone'].'</span><span>Email: '.$row['vemail'].'</span>'; ?></td>
                            <td><?php echo $row['uname'].'<span>Phone: '.$row['uphone'].'</span><span>Email: '.$row['uemail'].'</span>'; ?></td>
                            <td><?php echo $row['product_titles']; ?></td>
                            <td><?php echo $row['order_status']; ?></td>
                            <td><?php echo $row['payment_status']; ?></td>
                            <td><?php echo $obj->sis_currency($row['payment_amount']); ?></td>
                            <td><?php echo date('d-m-Y h:i:s', strtotime($row['order_time'])); ?></td>
                            <td class="text-end">
                                <a href="<?php echo $pageinfo['file']; ?>?oid=<?php echo $row['id']; ?>&action=edit"
                                    class="btn btn-outline-info btn-rounded"><i class="bi bi-pencil-square"></i></a>
                                <a href="<?php echo $pageinfo['file']; ?>?del=true&oid=<?php echo $row['id']; ?>&action=list_view"
                                    class="btn btn-outline-danger btn-rounded"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <?php }
                    } ?>
                </tbody>
            </table>
            <?php $obj->srp_admin_pagination( $paging['total_pages'], $paging['pn'], $paging['ql']); ?>
        </div>
    </div>
</div>
<script>
    function openInvoiceWindow( oid ) {
        const urlToOpen = "<?php echo SITEURL.'invoice?oid='; ?>" + oid;
        const windowFeatures = 'width=800,height=600';
        const newWindow = window.open(urlToOpen, '_blank', windowFeatures);
        if (!newWindow || newWindow.closed || typeof newWindow.closed === 'undefined') {
            alert('Popup blocked. Please allow popups for this website.');
        }
    }
</script>
<?php } ?>

<?php }
include('include/footer.php');