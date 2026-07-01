<?php
include_once('include/head.php');
$pageinfo = $obj->admin_page_info('Page', 'page.php', 'page');   

if($obj->sis_check_adminauth( ) == 'success') {
    $fields = array(
        array(
            'label' => 'Title',
            'id' => 'page_title',
            'type' => 'text',
            'desc' => 'Enter Page title',
            'placeholder' => '',
            'section' => 'page'
        ),
        array(
            'label' => 'page Content',
            'id' => 'page_content',
            'type' => 'texteditor',
            'desc' => 'Page content',
            'placeholder' => '',
            'section' => 'page'
        ),
        array(
            'label' => 'Page Short Description',
            'id' => 'page_description',
            'type' => 'texteditor',
            'desc' => 'Short page description',
            'placeholder' => '',
            'section' => 'page'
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
        <div class="col-md-6"><h4 class="py-2 fw-bold fs-6">Add New <?php echo $pageinfo['type']; ?></h4></div>
        <div class="col-md-6 text-end"><a href="<?php echo $pageinfo['file']; ?>?action=add_new" class="btn btn-sm btn-outline-primary float-end"><i class="bi bi-person-add"></i> Add New</a></div>
        <div class="col-md-12">
            <div class="card">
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
        <div class="col-md-6"><h4 class="py-2 fw-bold fs-6">Edit <?php echo $pageinfo['type']; ?></h4></div>
        <div class="col-md-6 text-end"><a href="<?php echo $pageinfo['file']; ?>?action=add_new" class="btn btn-sm btn-outline-primary float-end"><i class="bi bi-person-add"></i> Add New</a></div>
        <div class="col-md-12">
            <div class="card">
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
                        <th>Title</th>
                        <th>Description</th>
                        <th>Add Time</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if( $stsa && $stsa->num_rows > 0 ) {
                        while($row = mysqli_fetch_array($stsa)) { 
                            ?>
                            <tr>
                                <td><?php echo $row['page_title']; ?></td>
                                <td style="font-size: 11px;max-width: 500px;"><?php echo stz_de($row['page_description']); ?></td>
                                <td><?php echo $row['add_time']; ?></td>
                                <td class="text-end">
                                    <a href="<?php echo $pageinfo['file']; ?>?id=<?php echo $row['id']; ?>&action=edit" 
                                        class="btn btn-outline-info btn-rounded"><i class="bi bi-pencil-square"></i></a>
                                    <a href="<?php echo $obj->get_page_link($row['id']); ?>"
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