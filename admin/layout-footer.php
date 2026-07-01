<?php
include_once('include/head.php');
if($obj->sis_check_adminauth( ) == 'success') {
$pageinfo = $obj->admin_page_info('Footer', 'layout-footer.php', 'site_setting');

$fields = array(
    array(
        'label' => 'Footer Column One',
        'id' => 'footerColOne',
        'type' => 'texteditor',
        'desc' => 'Input footer column data',
        'section' => 'Footero'
    ),
    array(
        'label' => 'Footer Column Two',
        'id' => 'footerColTwo',
        'type' => 'texteditor',
        'desc' => 'Input footer column data',
        'section' => 'Footer'
    ),
    array(
        'label' => 'Footer Column Three',
        'id' => 'footerColThree',
        'type' => 'texteditor',
        'desc' => 'Input footer column data',
        'section' => 'Footer'
    ),
    array(
        'label' => 'Footer Column Four',
        'id' => 'footerColFour',
        'type' => 'texteditor',
        'desc' => 'Input footer column data',
        'section' => 'Footer'
    ),
);

$alldata =  $obj->get_multi_setting("'footerColOne', 'footerColTwo', 'footerColThree', 'footerColFour'");
?>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header"><?php echo $pageinfo['type']; ?></div>
                <div class="card-body form-horizontal">
                    <?php if(isset($_SESSION['action_msg'])) { echo $_SESSION['action_msg']; unset($_SESSION['action_msg']); } ?>
                    <form method="POST" action="admin-action.php">
                        <input type="hidden" name="type" value='<?php echo serialize($pageinfo); ?>' />
                        <?php $obj->sis_print_setting( $fields, $alldata ); ?><hr />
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

<?php }
include('include/footer.php');
