<?php
include_once('include/head.php');
$pageinfo = $obj->admin_page_info('Testimonial', 'testimonial.php', 'testimonial');   

if($obj->sis_check_adminauth( ) == 'success') {
    $fields = array(
        array(
            'label' => 'Reviewer Name',
            'id' => 'reviewer_name',
            'type' => 'text',
            'required' => 'required'
        ),
        array(
            'label' => 'Reviewer Post',
            'id' => 'reviewer_post',
            'type' => 'text',
            'required' => 'required'
        ),
        array(
            'label' => 'Review Content',
            'id' => 'review_text',
            'type' => 'textarea',
            'required' => 'required'
        ),
        array(
            'label' => 'Rating Star Value',
            'id' => 'rating',
            'type' => 'textarea',
            'required' => 'required',
            'desc' => 'like 4 or 5 or 3 or 2 max 5 values use only one number'
        ),
        
          array(
            'label' => 'Profile image',
            'id' => 'profile_image',
            'type' => 'image',
            'default' => '',
        ),
    );

    if(isset($_GET['id'])) { $id = intval($_GET['id']); } else { $id = ''; }
    $table_name = $pageinfo['tablename'];
    $query = "SELECT * FROM `".$table_name."`";
    $alldata = $obj->sis_query("SELECT * FROM `".$table_name."` WHERE id='".$id."'"); 
    if (isset($_GET['del'])) {
        $obj->sis_query("DELETE FROM `".$table_name."` WHERE `".$table_name."`.`id` = '".$id."'");
        $_SESSION['action_msg'] = '<div class="alert alert-success" style="background: #fbc6c6;">'.$pageinfo['type'].' deleted !!</div>';
    }
?>


<div class="container">
    <div class="row justify-content-center">

<?php if(isset($_GET['action']) && $_GET['action'] == 'add_new') { ?>
        <div class="col-md-8">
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
<?php } ?>

<?php if(isset($_GET['action']) && $_GET['action'] == 'edit') { ?>
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Edit <?php echo $pageinfo['type']; ?></div>
                <div class="card-body form-horizontal">
                    <?php if(isset($_SESSION['action_msg'])) { echo $_SESSION['action_msg']; unset($_SESSION['action_msg']); } ?>
                    <form accept-charset="utf-8" method="POST" action="admin-action.php?id=<?php echo $id; ?>">
                        <input type="hidden" name="type" value="<?php echo $pageinfo['type']; ?>" />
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
<?php } ?>
<?php if(isset($_GET['action']) && $_GET['action'] == 'list_view') { 
    $paging = $obj->paging_query(10, $query);
    $stsa = $obj->sis_query_args($paging['querypage']);
    ?>
    <div class="container">
        <div class="page-title">
            <h3><?php echo $pageinfo['type']; ?>
                <a href="<?php echo $pageinfo['file']; ?>?action=add_new" class="btn btn-sm btn-outline-primary float-end"><i class="bi bi-person-add"></i> Add New</a>
            </h3>
            <h6>Total <?php echo $paging['total_records']; ?> records found</h6>
        </div>
        <div class="box box-primary">
            <div class="box-body">            
            <?php if(isset($_SESSION['action_msg'])) { echo $_SESSION['action_msg']; unset($_SESSION['action_msg']); } ?>
                <table width="100%" class="table table-hover" id="dataTables-example">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Message</th>
                            <th>Rating</th>
                            <!--<th>Image</th>-->
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php                        
                        if( $stsa && $stsa->num_rows > 0 ) {
                            while($row = mysqli_fetch_array($stsa)) { ?>
                            <tr>
                                <td><?php echo $row['reviewer_name']; ?></td>
                                <td><?php echo stz_de($row['review_text']); ?></td>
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
                                <!--<td><img src="<?php echo $row['profile_image']; ?>" style="height:100px; width:100px;" /></td>-->
                                <td class="text-end">
                                    <a href="<?php echo $pageinfo['file']; ?>?id=<?php echo $row['id']; ?>&action=edit" class="btn btn-outline-info btn-rounded"><i class="bi bi-pencil-square"></i></a>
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

</div>
</div>

<?php }
include('include/footer.php');
