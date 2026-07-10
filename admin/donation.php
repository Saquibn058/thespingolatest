<?php
include_once('include/head.php');

if($obj->sis_check_adminauth( ) == 'success') {
    $fields = array(
        array(
            'label' => 'Title',
            'id' => 'quiz_title',
            'type' => 'text',
            'desc' => 'Enter practice set title',
            'placeholder' => '',
            'section' => 'Practice Set'
        ),
        array(
            'label' => 'Category',
            'id' => 'quiz_category',
            'type' => 'quizcategory',
            'desc' => 'Enter practice set category name',
            'placeholder' => '',
            'section' => 'Practice Set'
        ),
        array(
            'label' => 'Description',
            'id' => 'quiz_description',
            'type' => 'texteditor',
            'desc' => 'Enter practice set short description',
            'placeholder' => '',
            'section' => 'Practice Set'
        ),
        array(
            'label' => 'Total Duration',
            'id' => 'quiz_duration',
            'type' => 'text',
            'desc' => 'Enter total duration in minutes',
            'placeholder' => '',
            'section' => 'Practice Set'
        )
    );



    if(isset($_GET['id'])) { $id = intval($_GET['id']); } else { $id = ''; }
    $query = "SELECT donations.*, event.event_name FROM `donations` LEFT JOIN event on event.id = donations.eid ORDER BY `donations`.`id` DESC";
    $alldata = $obj->sis_query("SELECT * FROM `donations` WHERE id='".$id."'"); 
    $pageinfo = $obj->admin_page_info('Orders', 'order.php');   
    if (isset($_GET['del'])) {
        $obj->sis_query("DELETE FROM donations WHERE `donations`.`id` = '".$id."'");
        $_SESSION['action_msg'] = '<div class="alert alert-success" style="background: #fbc6c6;">'.$pageinfo['type'].'deleted !!</div>';
    }
?>

<?php if(isset($_GET['action']) && $_GET['action'] == 'add_new') { ?>
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">Add New <?php echo $pageinfo['type']; ?></div>
                <div class="card-body form-horizontal">
                    <?php if(isset($_SESSION['action_msg'])) { echo $_SESSION['action_msg']; unset($_SESSION['action_msg']); } ?>
                    <form accept-charset="utf-8" method="POST" action="admin-action.php">
                        <input type="hidden" name="type" value="<?php echo $pageinfo['type']; ?>" />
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

<?php if(isset($_GET['action']) && $_GET['action'] == 'view') { ?>
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">Edit <?php echo $pageinfo['type']; ?></div>
                <div class="card-body form-horizontal">
                <?php include_once(COREPATH.'/invoice.php'); ?>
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
            <table width="100%" class="table table-hover" id="dataTables-order">
                <thead>
                    <tr>
                        <th>Order No.</th>
                        <th>User</th>
                        <th>Payment Status</th>
                        <th>payment Amount</th>
                        <th>Date/Time</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_array($stsa)) { ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['fname'].' '.$row['lname'].'<span>Phone: '.$row['phone'].'</span><span>Email: '.$row['email'].'</span>'; ?></td>
                        <td><?php echo $row['payment_status']; ?></td>
                        <td><?php echo $obj->sis_currency($row['payment_amount']); ?></td>
                        <td><?php echo $row['order_time']; ?></td>
                        <td class="text-end">
                            <a href="<?php echo $pageinfo['file']; ?>?oid=<?php echo $row['id']; ?>&action=view"
                                class="btn btn-outline-info btn-rounded"><i class="bi bi-eye"></i>
                            <a href="<?php echo $pageinfo['file']; ?>?del=true&id=<?php echo $row['id']; ?>&action=list_view"
                                class="btn btn-outline-danger btn-rounded"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
            <?php $obj->srp_admin_pagination( $paging['total_pages'], $paging['pn'], $paging['ql']); ?>
        </div>
    </div>
</div>
<?php } ?>

<?php }
include('include/footer.php');