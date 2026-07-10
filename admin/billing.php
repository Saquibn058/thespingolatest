<?php
include_once('include/head.php');
$pageinfo = $obj->admin_page_info('Category', 'event-category.php', 'eventcategory');  

if($obj->sis_check_adminauth( ) == 'success') {
    $fields = array(
        array(
            'label' => 'Category Name',
            'id' => 'category_name',
            'type' => 'text',
            'desc' => 'Enter category name',
            'placeholder' => '',
            'section' => 'Category'
        ),
        array(
            'label' => 'Category Description',
            'id' => 'category_description',
            'type' => 'texteditor',
            'desc' => 'Enter category Description',
            'placeholder' => '',
            'section' => 'Category'
        ),
        array(
            'label' => 'Category image',
            'id' => 'category_image',
            'type' => 'image',
            'desc' => 'Select Category image',
            'section' => 'Category'
        ),
        array(
            'label' => 'Category image',
            'id' => 'category_imagemulti',
            'type' => 'multiimage',
            'desc' => 'Select Category image',
            'section' => 'Category'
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
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Add New <?php echo $pageinfo['type']; ?></div>
                <div class="card-body form-horizontal">
                    <?php if(isset($_SESSION['action_msg'])) { echo $_SESSION['action_msg']; unset($_SESSION['action_msg']); } ?>
                    <form accept-charset="utf-8" method="POST" action="">
                        <input type="hidden" name="type" value="<?php echo $pageinfo['type']; ?>" />
                        <?php $obj->sis_print_setting( $fields, $alldata ); ?><hr />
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

<?php }
include('include/footer.php');