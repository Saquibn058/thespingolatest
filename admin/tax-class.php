<?php
include_once('include/head.php');
$pageinfo = $obj->admin_page_info('Tax Class', 'tax-class.php', 'taxclass');   

if($obj->sis_check_adminauth( ) == 'success') {
    $fields = array(
        array(
            'label' => 'Name',
            'id' => 'tax_name',
            'type' => 'text',
            'required' => 'required'
        ),
        array(
            'label' => 'Tax Type',
            'id' => 'tax_type',
            'type' => 'select',
            'select' => array(
                'GST' => 'GST',
                // 'VAT' => 'VAT'
                ),
            'required' => 'required'
        ),
        array(
            'label' => 'Tax value in %',
            'id' => 'tax_value',
            'type' => 'text',
            'required' => 'required'
        ),
        // array(
        //     'label' => 'Tax Include/Exclude',
        //     'id' => 'tax_incexc',
        //     'type' => 'select',
        //     'select' => array(
        //         'Include' => 'Include',
        //         'Exclude' => 'Exclude'
        //         ),
        // ),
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

<?php if(isset($_GET['action']) && $_GET['action'] == 'add_new') { ?>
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
<?php } ?>

<?php if(isset($_GET['action']) && $_GET['action'] == 'edit') { ?>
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
    <?php 
    } 
    $stsa = $obj->sis_query_args($query);
    ?>
    <div class="col-md-6">
        <!-- bordered table -->
        <div class="box box-primary">
            <div class="box-body">
                <table width="100%" class="table table-hover" id="dataTables-example">
                  <thead>
                    <tr>
                      <th scope="col">Tax Name</th>
                      <th scope="col">Type</th>
                      <th scope="col">Value</th>
                      <th scope="col">IN/EX</th>
                      <th scope="col" class="text-end">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php 
                    if(isset($_SESSION['action_msg'])) { echo $_SESSION['action_msg']; unset($_SESSION['action_msg']); }                 
                    while($row = mysqli_fetch_array($stsa)) { 
                        echo '<tr><th scope="row">'.$row['tax_name'].'</th><td>'.$row['tax_type'].'</td><td>'.$row['tax_value'].'</td><td>'.$row['tax_incexc'].'</td>';
                        echo '<td class="text-end"><a href="'.$pageinfo['file'].'?id='.$row['id'].'&action=edit" 
                                            class="btn btn-outline-info btn-rounded"><i class="bi bi-pencil-square"></i></a><a href="'.$pageinfo['file'].'?del=true&id='.$row['id'].'&action=list_view"
                                            class="btn btn-outline-danger btn-rounded"><i class="bi bi-trash"></i></a></td></tr>';
                    }
                    ?>
                  </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div>

<?php }
include('include/footer.php');