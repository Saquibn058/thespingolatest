<?php
include_once('include/head.php');
$pageinfo = $obj->admin_page_info('Coupon', 'coupon.php', 'coupon');   

if($obj->sis_check_adminauth( ) == 'success') {
    $fields = array(
        array(
            'label' => 'Product Category',
            'id' => 'category',
            'type' => 'select',
            'select' => $obj->get_category_list()
        ),
        array(
            'label' => 'Product ids',
            'id' => 'productId',
            'type' => 'text',
            'desc' => 'Enter Product ID in this box<br>eg: 4,7,2,9<br>Leave the input box blank if you want to use this coupon for all categories'
        ),
        array(
            'label' => 'Code',
            'id' => 'code',
            'type' => 'text',
            'required' => 'required'
        ),
        array(
            'label' => 'Type',
            'id' => 'dtype',
            'type' => 'select',
            'select' => array(
                'percent' => '%',
                'price' => '₹'
            ),
            'required' => 'required'
        ),
        array(
            'label' => 'Discount Amount',
            'id' => 'discount_amount',
            'type' => 'number',
            'required' => 'required'
        ),
        array(
            'label' => 'Minimum Amount',
            'id' => 'min_amount',
            'type' => 'number',
            'required' => 'required'
        ),
        array(
            'label' => 'Start Date',
            'id' => 'start_date',
            'type' => 'date',
            'required' => 'required'
        ),
        array(
            'label' => 'End Date',
            'id' => 'end_date',
            'type' => 'date',
            'required' => 'required'
        ),
        array(
            'label' => 'Featured',
            'id' => 'featured',
            'type' => 'select',
            'select' => array(
                'yes' => 'Yes',
                'no' => 'No'
            ),
            'required' => 'required'
        ),
        array(
            'label' => 'Status',
            'id' => 'status',
            'type' => 'select',
            'select' => array(
                'active' => 'Active',
                'inactive' => 'Inactive'
            ),
            'required' => 'required'
        ),
    );

    if(isset($_GET['id'])) { $id = intval($_GET['id']); } else { $id = ''; }
    $table_name = $pageinfo['tablename'];
    $query = "SELECT coupon.*, productcategory.categoryname FROM `coupon` LEFT JOIN productcategory on productcategory.id = coupon.category GROUP BY coupon.id ORDER BY coupon.id DESC";
    $alldata = $obj->sis_query("SELECT * FROM `".$table_name."` WHERE id='".$id."'"); 
    if (isset($_GET['del'])) {
        $obj->sis_query("DELETE FROM `".$table_name."` WHERE `".$table_name."`.`id` = '".$id."'");
        $_SESSION['action_msg'] = '<div class="alert alert-success" style="background: #fbc6c6;">'.$pageinfo['type'].' deleted !!</div>';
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
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Add New <?php echo $pageinfo['type']; ?></div>
                <div class="card-body form-horizontal">
                    <?php if(isset($_SESSION['action_msg'])) { echo $_SESSION['action_msg']; unset($_SESSION['action_msg']); } ?>
                    <form accept-charset="utf-8" method="POST" action="admin-action.php">
                        <input type="hidden" name="type" value='<?php echo serialize($pageinfo); ?>' />
                        <?php $obj->sis_print_setting( $fields, $alldata ); ?>
                        <hr />
                        <div class="mb-3 row">
                            <div class="col-sm-10 offset-sm-2">
                                <input type="submit" name="submit" value="add" class="btn btn-primary">
                            </div>
                        </div>
                    </form>
                    <div id="imageUpdater"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php } ?>

<?php if(isset($_GET['action']) && $_GET['action'] == 'edit') { ?>
<div class="container">
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Edit <?php echo $pageinfo['type']; ?></div>
                <div class="card-body form-horizontal">
                    <?php if(isset($_SESSION['action_msg'])) { echo $_SESSION['action_msg']; unset($_SESSION['action_msg']); } ?>
                    <form accept-charset="utf-8" method="POST" action="admin-action.php?id=<?php echo $id; ?>">
                        <input type="hidden" name="type" value='<?php echo serialize($pageinfo); ?>' />
                        <?php $obj->sis_print_setting( $fields, $alldata ); ?>
                        <hr />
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
<?php } ?>

<?php if(isset($_GET['action']) && $_GET['action'] == 'list_view') { 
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
    <div class="box box-primary">
        <div class="box-body">
            <?php if(isset($_SESSION['action_msg'])) { echo $_SESSION['action_msg']; unset($_SESSION['action_msg']); } ?>
            <table width="100%" class="table table-hover" id="dataTables-example">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Category</th>
                        <th>Code</th>
                        <th>Discount</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $ie = '1';
                    if( $stsa && $stsa->num_rows > 0 ) {
                        while($row = mysqli_fetch_array($stsa)) { 
                            ?>
                            <tr>
                                <td><?php echo $ie++; ?></td>
                                <td><?php echo $row['categoryname']; ?></td>
                                <td><?php echo $row['code']; ?></td>
                                <td><?php echo $row['discount_amount']; ?><?php echo ($row['dtype'] = 'percent') ? '%' : '₹'; ?> </td>
                                <td><?php echo $row['status']; ?></td>
                                <td class="text-end">
                                    <a href="<?php echo $pageinfo['file']; ?>?id=<?php echo $row['id']; ?>&action=edit" 
                                        class="btn btn-outline-info btn-rounded"><i class="bi bi-pencil-square"></i></a>
                                    <a href="<?php echo SITEURL.'page.php?id='.$row['id']; ?>"
                                        class="btn btn-outline-info btn-rounded"><i class="bi bi-eye"></i>
                                    <a href="<?php echo $pageinfo['file']; ?>?del=true&id=<?php echo $row['id']; ?>&action=list_view"
                                        class="btn btn-outline-danger btn-rounded"><i class="bi bi-trash"></i></a>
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

<?php }
include('include/footer.php');