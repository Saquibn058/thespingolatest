<?php
    include_once('include/head.php');
    $pageinfo = $obj->admin_page_info('Review', 'review.php', 'review');  
    
    if($obj->sis_check_adminauth( ) == 'success') {
        if(isset($_GET['id'])) { $id = intval($_GET['id']); } else { $id = ''; }
        $table_name = $pageinfo['tablename'];
        $query = "SELECT * FROM `".$table_name."` ORDER BY id DESC";
        $alldata = $obj->sis_query("SELECT * FROM `".$table_name."` WHERE id='".$id."'"); 
        if (isset($_GET['del'])) {
            $obj->sis_query("DELETE FROM `".$table_name."` WHERE `".$table_name."`.`id` = '".$id."'");
            $_SESSION['action_msg'] = '<div class="alert alert-success" style="background: #fbc6c6;">'.$pageinfo['type'].' deleted !!</div>';
        }
    ?>
    <style>
        .toggle{ background-color: #e7d3d3; }
    </style>
    <link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">
    <script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>
    <?php if(isset($_GET['action']) && $_GET['action'] == 'edit') { ?>
    <div class="container">
        <h4 class="py-2 fw-bold fs-6">Edit <?php echo $pageinfo['type']; ?></h4>
        <?php if(isset($_SESSION['action_msg'])) { echo $_SESSION['action_msg']; unset($_SESSION['action_msg']); } ?>
        <form accept-charset="utf-8" method="POST" action="admin-action.php?id=<?php echo $id; ?>">
            <div class="card">
                <div class="row">
                    <div class="col-md-6">
                            <div class="card-body form-horizontal">
                                <input type="hidden" name="type" value='<?php echo serialize($pageinfo); ?>' />
                                <?php $obj->sis_print_setting($fields, $alldata ); ?>
                                <div class="control-group user">
                                    <label class="control-label">Password</label>
                                    <div class="controls">
                                        <input class="form-control" name="password" id="password" type="password" value="<?php echo $alldata['password']?>">
                                        <p class="description">Enter Password</p>
                                    </div>
                                </div>
                            </div>
                        
                    </div>
                    <div class="col-md-6 sideform border-start">
                        <div class="card-body form-horizontal">
                            <?php $obj->sis_print_setting($docs, $alldata ); ?>
                        </div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <div class="col-sm-10 offset-sm-2">
                        <input type="submit" name="submit" value="update" class="btn btn-primary">
                    </div>
                </div>
            </div>
        </form>
        <div id="imageUpdater"></div>
    </div>            
    <?php } ?>
    
    <?php if(isset($_GET['action']) && $_GET['action'] == 'list_view') {

        $filter = '';
        if ( isset( $_GET['filter_by'] ) ) {
            $filter = " WHERE ".$_GET['filter_by']." LIKE '%%".$_GET['filter_text']."%%'";
        } else {
            $filter = "";
        }

        $query = "SELECT review.*, product.product_title FROM review LEFT JOIN product ON product.id = review.product_id {$filter} ORDER BY review.id DESC";
        $paging = $obj->paging_query(10, $query);
        $stsa = $obj->sis_query_args($paging['querypage']);
    ?>
    <div class="container">
        <div class="page-title">
            <h3><?php echo $pageinfo['type']; ?>
                <!--<a href="<?php echo $pageinfo['file']; ?>?action=add_new" class="btn btn-sm btn-outline-primary float-end"><i class="bi bi-person-add"></i> Add New</a>-->
            </h3>
            <h6>Total <?php echo $paging['total_records']; ?> records found</h6>
        </div>
        <form method="GET" action="review.php">
        <div class="row py-2 bg-light m-0 mb-2">
    		<div class="col-md-3">
    		        <input type="hidden" name="action" value="list_view">
    			    <select class="form-select" name="filter_by">
    			        <option value="product.product_title">By Product Name</option>
    			        <option value="review.name">By Reviewer Name</option>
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
                <table width="100%" class="table table-hover" id="dataTables-example">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Product</th>
                            <th>Rating</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php                        
                        if( $stsa && $stsa->num_rows > 0 ) {
                            while($row = mysqli_fetch_array($stsa)) { ?>
                            <tr>
                                <td><?php echo $row['name']; ?></td>
                                <td><?php echo $row['email']; ?></td>
                                <td><?php echo $row['product_title']; ?></td>
                                <td>
                                    <?php
                                        $rating = $row['rating']; // Rating value (1–5)
                                        $totalStars = 5;

                                        for ($i = 1; $i <= $totalStars; $i++) {
                                            if ($i <= $rating) {
                                                echo '<i class="bi bi-star-fill" style="color:gold;"></i> ';
                                            } else {
                                                echo '<i class="bi bi-star" style="color:#ccc;"></i> ';
                                            }
                                        }
                                    ?>
                                </td>
                                <td>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input status-toggle" type="checkbox"
                                            data-id="<?php echo $row['id']; ?>"
                                            <?php echo ($row['status'] == 'active') ? 'checked' : ''; ?>>

                                        <span class="status-text">
                                            <?php echo ($row['status'] == 'active') ? 'Active' : 'Inactive'; ?>
                                        </span>
                                    </div>
                                </td>
                                <td class="text-end">
                                    <a href="<?php echo $pageinfo['file']; ?>?del=true&id=<?php echo $row['id']; ?>&action=list_view" class="btn btn-outline-danger btn-rounded"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                            <?php 
                            } 
                        } ?>
                    </tbody>
                </table>
                <?php $obj->srp_admin_pagination( $paging['total_pages'], $paging['pn'], $paging['ql']); ?>
            </div>
        </div>
    </div>
    <?php } ?>
    
<script>
    $(document).on('change', '.status-toggle', function () {
        let $checkbox = $(this);
        let id = $checkbox.data('id');
        let status = $checkbox.prop('checked') ? 'active' : 'inactive';

        // Update text dynamically
        $checkbox.closest('.form-check').find('.status-text').text(status.charAt(0).toUpperCase() + status.slice(1));

        // Send update to server
        $.post('ajax-load.php', { action: 'update_status', id: id, status: status }, function (response) {
            console.log(response);
        });
    });
</script>

    <script>
function printUserData() {
    var content = document.getElementById('userData').innerHTML; // Get the content to print
    var printWindow = window.open('', '', 'height=500, width=800'); // Open a new window

    // Write the content into the print window
    printWindow.document.write('<html><head><title>User Data</title>');
    printWindow.document.write('<style>'); // Add styles to maintain the same design during print
    printWindow.document.write('body { font-family: Arial, sans-serif; margin: 20px; }');
    printWindow.document.write('.card { border: 1px solid #ddd; border-radius: 5px; padding: 15px; margin-bottom: 20px; }');
    printWindow.document.write('.card-header { font-weight: bold; background-color: #f1f1f1; padding: 10px; border-bottom: 1px solid #ddd; }');
    printWindow.document.write('.card-body { padding: 20px; }');
    printWindow.document.write('.text-center { text-align: center; }');
    printWindow.document.write('.mb-1 { margin-bottom: 1rem; }');
    printWindow.document.write('.doc-image { max-width: 100%; height: auto; border-radius: 5px; }');
    printWindow.document.write('</style></head><body>');
    
    printWindow.document.write(content); // Write the content of #userData
    printWindow.document.write('</body></html>');
    
    printWindow.document.close(); // Close the document
    printWindow.print(); // Trigger the print dialog
}
</script>
    <?php }
    include('include/footer.php');