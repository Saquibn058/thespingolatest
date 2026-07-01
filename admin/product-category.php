<?php
include_once('include/head.php');
$pageinfo = $obj->admin_page_info('Product Category', 'product-category.php', 'productcategory');   

if($obj->sis_check_adminauth( ) == 'success') {
    $fields = array(
        array(
            'label' => 'Category Name',
            'id' => 'categoryname',
            'type' => 'text',
            'placeholder' => '',
            'section' => 'product',
            'required' => 'required'
        ),
        array(
            'label' => 'Category Description',
            'id' => 'categorydescription',
            'type' => 'texteditor',
            'placeholder' => '',
            'section' => 'product'
        ),
        array(
            'label' => 'Catgory Image',
            'id' => 'categoryimage',
            'type' => 'image',
            'section' => 'product',
            'default' => ''
        )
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
    <div class="row">
    <?php if(isset($_GET['action']) && $_GET['action'] == 'list_view') { ?>
        <div class="col-md-6"><h4 class="py-2 fw-bold fs-6">Add New <?php echo $pageinfo['type']; ?></h4></div>
        <div class="col-md-6 text-end"><a href="<?php echo $pageinfo['file']; ?>?action=list_view" class="btn btn-sm btn-outline-primary float-end"><i class="bi bi-person-add"></i> Add New</a></div>
        <div class="col-md-6">
            <?php if(isset($_SESSION['action_msg'])) { echo $_SESSION['action_msg']; unset($_SESSION['action_msg']); } ?>
            <form accept-charset="utf-8" method="POST" action="admin-action.php">
                <div class="card">
                    <div class="card-body form-horizontal">
                            <input type="hidden" name="type" value='<?php echo serialize($pageinfo); ?>' />
                            <?php $obj->sis_print_setting( $fields, $alldata ); ?>
                    </div>
                    <div class="card-footer text-end bg-white"><input type="submit" name="submit" value="add" class="btn btn-primary"></div>
                </div>
            </form>
            <div id="imageUpdater"></div>
        </div>
    <?php } ?>

    <?php if(isset($_GET['action']) && $_GET['action'] == 'edit') { ?>
        <div class="col-md-6"><h4 class="py-2 fw-bold fs-6">Edit <?php echo $pageinfo['type']; ?></h4></div>
        <div class="col-md-6 text-end"><a href="<?php echo $pageinfo['file']; ?>?action=list_view" class="btn btn-sm btn-outline-primary float-end"><i class="bi bi-person-add"></i> Add New</a></div>
        <div class="col-md-6">
            <?php if(isset($_SESSION['action_msg'])) { echo $_SESSION['action_msg']; unset($_SESSION['action_msg']); } ?>
            <form accept-charset="utf-8" method="POST" action="admin-action.php?id=<?php echo $id; ?>">
                <div class="card">
                    <div class="card-body form-horizontal">
                            <input type="hidden" name="type" value='<?php echo serialize($pageinfo); ?>' />
                            <?php $obj->sis_print_setting( $fields, $alldata ); ?>
                    </div>
                    <div class="card-footer text-end bg-white"><input type="submit" name="submit" value="update" class="btn btn-primary"></div>
                </div>
            </form>
            <div id="imageUpdater"></div>
        </div>
        <?php 
    } 

    $paging = $obj->paging_query(10, $query);
    $stsa = $obj->sis_query_args($paging['querypage']); 
    ?>
    <div class="col-md-6">
        <!-- bordered table -->
        <div class="box box-primary">
            <div class="box-body">
                <table class="table table-hover" id="dataTables-example" style="font-size: 13px;width: 100%;">
                  <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Add Time</th>
                        <th></th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php 
                    if(isset($_SESSION['action_msg'])) { echo $_SESSION['action_msg']; unset($_SESSION['action_msg']); } 
                    if($stsa) {                
                        while($row = mysqli_fetch_array($stsa)) { 
                            echo '<tr>
                                <td>'.$row['id'].'</td>
                                <td>'.stz_de($row['categoryname']).'</td>
                                <td>'.stz_de($row['categorydescription']).'</td>
                                <td>'.$row['creationDate'].'</td>
                                <td class="text-end">
                                    <a href="'.$pageinfo['file'].'?id='.$row['id'].'&action=edit"
                                        class="btn btn-outline-info btn-rounded"><i class="bi bi-pencil-square"></i></a>
                                    <a href="'.$obj->get_category_link($row['id']).'"
                                        class="btn btn-outline-info btn-rounded"><i class="bi bi-eye"></i>
                                    <a href="'.$pageinfo['file'].'?del=true&id='.$row['id'].'&action=list_view"
                                        class="btn btn-outline-danger btn-rounded"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>';
                        }
                    }
                    ?>
                  </tbody>
                </table>
                <?php $obj->srp_admin_pagination( $paging['total_pages'], $paging['pn'], $paging['ql']); ?>
            </div>
        </div>
    </div>
</div>
</div>

<?php }
include('include/footer.php');
