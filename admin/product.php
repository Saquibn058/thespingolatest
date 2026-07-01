<?php
include_once('include/head.php');
$pageinfo = $obj->admin_page_info('Product', 'product.php', 'product');

if($obj->sis_check_adminauth( ) == 'success') {
    $mediafield = array(
        array(
            'label' => 'Host Name',
            'id' => 'host_name',
            'type' => 'select',
            'select' => $obj->get_vendor_list(),
            // 'required' => 'required'
        ),
        array(
            'label' => 'Type',
            'id' => 'rtype',
            'type' => 'select',
            'select' => array(
                'Manual' => 'Manual',
                'Automatic' => 'Automatic'
            ),
            'required' => 'required'
        ),
        array(
            'label' => 'Fuel Type',
            'id' => 'liquide_type',
            'type' => 'select',
            'select' => array(
                'Petrolium' => 'Petrolium',
                'CNG' => 'CNG',
                'Diesel' => 'Diesel',
            ),
            'required' => 'required'
        ),
        array(
            'label' => 'Per Hour Price',
            'id' => 'product_price',
            'type' => 'number',
            'required' => 'required'
        ),
        array(
            'label' => 'Refundable Deposit',
            'id' => 'refundable_deposit',
            'type' => 'number',
            'required' => 'required'
        ),
        array(
            'label' => 'Base fare Amount',
            'id' => 'base_fare_amount',
            'type' => 'number',
            'required' => 'required'
        ),
        array(
            'label' => 'Registration Certificate',
            'id' => 'registration_certificate',
            'type' => 'image',
            'required' => 'required',
            'default' => ''
        ),
        array(
            'label' => 'Insurance Certificate',
            'id' => 'insurance_certificate',
            'type' => 'image',
            'required' => 'required',
            'default' => ''
        ),
        array(
            'label' => 'Pollution Certificate',
            'id' => 'pollution_certificate',
            'type' => 'image',
            'required' => 'required',
            'default' => ''
        ),
        array(
            'label' => 'Product Image',
            'id' => 'product_image',
            'type' => 'image',
            'required' => 'required',
            'default' => ''
        ),
        array(
            'label' => 'Product Gallery',
            'id' => 'product_gallery',
            'type' => 'multiimage',
        ),
    );
    $fields = array(
        array(
            'label' => 'Status',
            'id' => 'product_status',
            'type' => 'select',
            'select' => array(
                'active' => 'Active',
                'inactive' => 'Inactive'
            ),
            'required' => 'required'
        ),
        array(
            'label' => 'Car With ',
            'id' => 'car_with',
            'type' => 'select',
            'select' => array(
                'With Driver' => 'With Driver',
                'Without Driver' => 'Without Driver',
            ),
            'required' => 'required'
        ),
        array(
            'label' => 'Select City',
            'id' => 'product_city',
            'type' => 'select',
            'select' => $obj->get_city_list(),
            'required' => 'required'
        ),
        array(
            'label' => 'Select Location',
            'id' => 'location',
            'type' => 'text',
            'required' => 'required'
        ),
        array(
            'label' => 'Title',
            'id' => 'product_title',
            'type' => 'text',
            'required' => 'required'
        ),
        array(
            'label' => 'Car Model',
            'id' => 'car_model',
            'type' => 'text',
            'required' => 'required'
        ),
        array(
            'label' => 'Car Year',
            'id' => 'car_year',
            'type' => 'text',
            'required' => 'required'
        ),
        array(
            'label' => 'Registration Number',
            'id' => 'registration_number',
            'type' => 'text',
            'required' => 'required'
        ),
        array(
            'label' => 'Gst Number',
            'id' => 'gst_number',
            'type' => 'text',
            'required' => 'required'
        ),
        array(
            'label' => 'Select Category',
            'id' => 'product_category',
            'type' => 'select',
            'select' => $obj->get_category_list(),
            'required' => 'required'
        ),
        // array(
        //     'label' => 'Select Subcategory',
        //     'id' => 'product_subcategory',
        //     'type' => 'select',
        //     'select' => $obj->get_subcategory_list(),
        // ),
        
        array(
            'label' => 'Select Tax Class',
            'id' => 'tax_class',
            'type' => 'select',
            'select' => $obj->get_taxclass_list()
        ),
        array(
            'label' => 'Kilo Meter Limit',
            'id' => 'kms_limit',
            'type' => 'text',
            'required' => 'required'
        ),
        array(
            'label' => 'Excess Kms Charges',
            'id' => 'Excess_kms_charge',
            'type' => 'text',
            'required' => 'required'
        ),
        array(
            'label' => 'Product Description',
            'id' => 'product_description',
            'type' => 'texteditor'
        ),
        array(
            'label' => 'Additional Features',
            'id' => 'product_features',
            'type' => 'texteditor'
        )  
    );

    if(isset($_GET['id'])) { $id = intval($_GET['id']); } else { $id = ''; }
    $table_name = $pageinfo['tablename'];
    $alldata = $obj->sis_query("SELECT * FROM `".$table_name."` WHERE id='".$id."'"); 
    if (isset($_GET['del'])) {
        $obj->sis_query("DELETE FROM `".$table_name."` WHERE `".$table_name."`.`id` = '".$id."'");
        $_SESSION['action_msg'] = '<div class="alert alert-success" style="background: #fbc6c6;">'.$pageinfo['type'].' deleted !!</div>';
        $url = modifyQueryParams('', ['del', 'id']);
        echo '<script>window.location.replace("'.$url.'")</script>';
    }
?>
<style>
#file_pathimg {
    display: none;
}

.sfilepath {
    display: block;
}
</style>

<?php if(isset($_GET['action']) && $_GET['action'] == 'add_new') { ?>
<div class="container">
    <h4 class="py-2 fw-bold fs-6">Add New <?php echo $pageinfo['type']; ?></h4>
    <?php if(isset($_SESSION['action_msg'])) { echo $_SESSION['action_msg']; unset($_SESSION['action_msg']); } ?>    
    <form accept-charset="utf-8" method="POST" action="admin-action.php">
        <div class="card">
            <div class="row">
                <div class="col-md-8">
                    <div class="card-body form-horizontal">
                        <input type="hidden" name="type" value='<?php echo serialize($pageinfo); ?>' />
                        <?php $obj->sis_print_setting( $fields, $alldata ); ?>

                    </div>
                </div>
                <div class="col-md-4 sideform border-start">
                    <div class="card-body form-horizontal">
                        <?php $obj->sis_print_setting( $mediafield, $alldata ); ?>
                    </div>
                </div>
            </div>
            <div class="card-footer text-end bg-white">
                <input type="submit" name="submit" value="add" class="btn btn-primary">
            </div>
        </div>
    </form>
<?php include_once('include/templates/location-model.php'); ?>
    <div id="imageUpdater"></div>
    <script>
        $('#product_category').ready(function() {
            var vals = $(this).val();
            get_subcategory( vals );
        });
        $('#product_city').ready(function() {
            var vals = $(this).val();
            get_location( vals );
        });
    </script>
</div>
<?php } ?>

<?php if(isset($_GET['action']) && $_GET['action'] == 'edit') { ?>
<div class="container">
    <h4 class="py-2 fw-bold fs-6">Edit <?php echo $pageinfo['type']; ?></h4>
    <?php if(isset($_SESSION['action_msg'])) { echo $_SESSION['action_msg']; unset($_SESSION['action_msg']); } ?>    
    <form accept-charset="utf-8" method="POST" action="admin-action.php?id=<?php echo $id; ?>">
        <div class="card">
            <div class="row">
                <div class="col-md-8">
                    <div class="card-body form-horizontal">
                        <input type="hidden" name="type" value='<?php echo serialize($pageinfo); ?>' />
                        <?php $obj->sis_print_setting( $fields, $alldata ); ?>
                    </div>
                </div>
                <div class="col-md-4 sideform border-start">
                    <div class="card-body form-horizontal">
                        <?php $obj->sis_print_setting( $mediafield, $alldata ); ?>
                    </div>
                </div>
            </div>
            <div class="card-footer text-end bg-white">
                <input type="submit" name="submit" value="update" class="btn btn-primary">
            </div>
        </div>
    </form>
    <?php include_once('include/templates/location-model.php'); ?>
    <?php //include_once(COREPATH . '/admin/product-var-edit.php'); ?>
    <div id="imageUpdater"></div>
    <script>
        $('#product_category').ready(function() {
            var vals = $(this).val();
            get_subcategory( vals );
        });
        $('#product_city').ready(function() {
            var vals = $(this).val();
            get_location( vals );
        });
    </script>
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
    $query = "SELECT product.*, productcategory.categoryname, productsubcategory.subcategoryname from product LEFT JOIN productcategory on productcategory.id=product.product_category LEFT JOIN productsubcategory on productsubcategory.id=product.product_subcategory{$filter} ORDER BY `product`.`id` DESC";
    $paging = $obj->paging_query(10, $query);
    $stsa = $obj->sis_query_args($paging['querypage']);
?>
<div class="container">
    <div class="page-title">
        <h3><?php echo $pageinfo['type']; ?>
            <a href="<?php echo $pageinfo['file']; ?>?action=add_new"
                class="btn btn-sm btn-outline-primary float-end"><i class="bi bi-person-add"></i> Add New</a>
        </h3>
        <h6>Total <?php echo $paging['total_records']; ?> records found</h6>
    </div>
    <form method="GET" action="product.php">
        <div class="row py-2 bg-light m-0 mb-2">
    		<div class="col-md-3">
    		        <input type="hidden" name="action" value="list_view">
    			    <select class="form-select" name="filter_by">
    			        <option value="productcategory.categoryname">By Category</option>
    			        <option value="productsubcategory.subcategoryname">By Subcategory</option>
    			        <option value="product.id">By Product ID</option>
    			        <option value="product.product_sku">By Product SKU</option>
    			        <option value="product.product_title">By Product Name</option>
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
                        <th>PID</th>
                        <th>Product Name</th>
                        <th>SKU</th>
                        <th></th>
                        <!--<th>Price</th>-->
                        <th>Status</th>
                        <th>Add Time</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if( $stsa && $stsa->num_rows > 0 ) {
                        while($row = mysqli_fetch_array($stsa)) { 
                            $deladd = array(
                                'del' => 'true',
                                'id' => $row['id'],
                                );
                            ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo stz_de($row['product_title']); ?></td>
                        <td><?php echo $row['product_sku']; ?></td>
                        <td><?php //echo $row['product_sale_price']; ?></td>
                        <td><?php echo $row['product_status']; ?></td>
                        <td><?php echo $row['create_date']; ?></td>
                        <td class="text-end">
                            <a href="<?php echo $pageinfo['file']; ?>?id=<?php echo $row['id']; ?>&action=edit" class="btn btn-outline-info btn-rounded"><i class="bi bi-pencil-square"></i></a>
                            <a href="<?php echo $obj->get_product_link($row['id']); ?>" class="btn btn-outline-info btn-rounded"><i class="bi bi-eye"></i>
                            <a href="<?php echo modifyQueryParams($deladd); ?>" class="btn btn-outline-danger btn-rounded"><i class="bi bi-trash"></i></a>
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

<div class="modal" id="ediQue">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="qupdate" accept-charset="utf-8" method="POST" action="admin-action.php?id=1">
                <div class="modal-header">
                    <h4 class="modal-title">Edit question</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary quizupdate">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<link rel="stylesheet" href="<?php echo SITEURL.'assets/adminstyle/vendor/tagify/tagify.css'; ?>">
<script src="<?php echo SITEURL.'assets/adminstyle/vendor/tagify/tagify.min.js'; ?>"></script>
<script>
    
    function initializeTagify(inputName, values) {
    const input = document.querySelector(`input[name="${inputName}"]`);
    const whitelist = values.split(',').map(value => value.trim());
    return new Tagify(input, {
        whitelist,
        maxTags: 10,
        dropdown: {
            maxItems: 20,
            classname: "input-tags-look",
            enabled: 0,
            closeOnSelect: true
        }
    });
}

initializeTagify('product_tags', 'T-Shirts, Dress, Top,');
initializeTagify('product_type', '24K, 22K, 20K, 18K, 16K');
initializeTagify('product_color', '<?php echo $colorval; ?>');
initializeTagify('product_size', 'XXS, XS, S, M, L, XL,  	XXL ');

    if ( window.history.replaceState ) { window.history.replaceState( null, null, window.location.href ); } 
</script>

<?php }
include('include/footer.php');
