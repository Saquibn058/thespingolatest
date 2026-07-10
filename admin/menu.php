<?php
include_once('include/head.php');
$pageinfo = $obj->admin_page_info('Menu', 'menu.php', 'menu');   

if($obj->sis_check_adminauth( ) == 'success') {
    $fields = array(
        array(
            'label' => 'Menu Title',
            'id' => 'menu_title',
            'type' => 'text',
            'required' => 'required'
        ),
        array(
            'label' => 'Menu Slug',
            'id' => 'menu_slug',
            'type' => 'text',
        ),
        array(
            'label' => 'Menu Link',
            'id' => 'menu_link',
            'type' => 'text',
            'required' => 'required'
        ),
        array(
            'label' => 'Parent Menu',
            'id' => 'parent_menu',
            'type' => 'select',
            'select' => $obj->get_menuparent_list(),
            'section' => 'menu'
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
    <div class="row">

<?php if(isset($_GET['action']) && $_GET['action'] == 'add_new') { ?>
        <div class="col-md-6">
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
        <div class="col-md-6">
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

<?php 
$stsa = $obj->sis_query_args($query);
?>

        <div class="col-md-6">
            <div class="adminMenu">
                <?php 
                if(isset($_SESSION['action_msg'])) { echo $_SESSION['action_msg']; unset($_SESSION['action_msg']); }                 
                $mlist = array();
                if($stsa) {
                    while($row = mysqli_fetch_array($stsa)) { 
                        $mlist[] = ['menu_title' => $row['menu_title'], 'menu_slug' => $row['menu_slug'], 'menu_link' => $row['menu_link'], 'parent_menu' => $row['parent_menu'], 'id' => $row['id']]; 
                    }
                    echo $obj->generateMenu($mlist); 
                } else {
                    echo 'Nothing Found';
                }
                ?>
            </div>
        </div>
</div>
</div>

<?php }
include('include/footer.php');