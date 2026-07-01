<?php
include_once('include/head.php');
$pageinfo = $obj->admin_page_info('Product Color', 'product-color.php', 'productcolor');   

if($obj->sis_check_adminauth( ) == 'success') {
    $fields = array(
        array(
            'label' => 'Color Name',
            'id' => 'color_name',
            'type' => 'text',
            'required' => 'required'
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
                        <div class="control-group ">
                            <label class="control-label">Color Code</label>
                            <div class="controls">
                                <input class="form-control" name="color_code" id="color_code" type="color" placeholder="" value="#f00">
                                <p class="description">Color</p>
                            </div>
                        </div>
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
                        <div class="control-group ">
                            <label class="control-label">Color Code</label>
                            <div class="controls">
                                <input class="form-control" name="color_code" id="color_code" type="color" placeholder="" value="<?php echo $alldata['color_code']; ?>">
                                <p class="description">Color</p>
                            </div>
                        </div>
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
                        <th>Color</th>
                        <th>Color Name</th>
                        <th></th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php 
                    if(isset($_SESSION['action_msg'])) { echo $_SESSION['action_msg']; unset($_SESSION['action_msg']); } 
                    if($stsa) {                
                        while($row = mysqli_fetch_array($stsa)) { 
                            echo '<tr>
                                <td><span style="background-color: '.stz_de($row['color_code']).';height: 20px;width: 30px;display: block;border: double 3px #fff;"></td>
                                <td>'.stz_de($row['color_name']).'</td>
                                <td class="text-end">
                                    <a href="'.$pageinfo['file'].'?id='.$row['id'].'&action=edit"
                                        class="btn btn-outline-info btn-rounded"><i class="bi bi-pencil-square"></i></a>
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
