<?php
include_once('include/head.php');
if($obj->sis_check_adminauth( ) == 'success') {
$pageinfo = $obj->admin_page_info('Setting', 'setting.php', 'site_setting');

$fields = array(
    array(
        'label' => 'LOGO',
        'id' => 'site_logo_url',
        'type' => 'image',
        'desc' => 'Choose main logo',
        'section' => 'Setting Logo'
    ),
    array(
        'label' => 'Favicon',
        'id' => 'site_icon_url',
        'type' => 'image',
        'desc' => 'Choose site icon',
        'section' => 'Setting icon'
    ),
    array(
        'label' => 'Site title',
        'id' => 'site_title',
        'type' => 'text',
        'desc' => 'Enter site title',
        'section' => 'Setting'
    ),    
    array(
        'label' => 'Site Description',
        'id' => 'site_description',
        'type' => 'textarea',
        'section' => 'Setting'
    ),    
    array(
        'label' => 'Site Tags',
        'id' => 'site_tags',
        'type' => 'text',
        'section' => 'Setting'
    ),    
    array(
        'label' => 'Facebook URL',
        'id' => 'facebook_url',
        'type' => 'text',
        'desc' => '',
        'section' => 'Setting'
    ),
    array(
        'label' => 'Linkedin URL',
        'id' => 'linkedin_url',
        'type' => 'text',
        'desc' => '',
        'section' => 'Setting'
    ),
    array(
        'label' => 'Instagram URL',
        'id' => 'instagram_url',
        'type' => 'text',
        'desc' => '',
        'section' => 'Setting'
    ),
    array(
        'label' => 'Youtube URL',
        'id' => 'youtube_url',
        'type' => 'text',
        'desc' => '',
        'section' => 'Setting'
    ),
    array(
        'label' => 'Twitter URL',
        'id' => 'twitter_url',
        'type' => 'text',
        'desc' => '',
        'section' => 'Setting'
    ),
    array(
        'label' => 'Whatsapp Number',
        'id' => 'whatsapp_number',
        'type' => 'text',
        'desc' => '',
        'section' => 'Setting'
    ),
    array(
        'label' => 'Admin Email',
        'id' => 'admin_email',
        'type' => 'text',
        'desc' => '',
        'section' => 'Setting'
    ),
    array(
        'label' => 'Address',
        'id' => 'site_address',
        'type' => 'text',
        'desc' => '',
        'section' => 'Setting'
    ),
    // array(
    //     'label' => 'Top Highlight text',
    //     'id' => 'top_update',
    //     'type' => 'text',
    //     'desc' => '',
    //     'section' => 'Setting'
    // ),
    // array(
    //     'label' => 'COD status',
    //     'id' => 'cod_status',
    //     'type' => 'select', 
    //     'select' => array( 'on' => 'On', 'off' => 'Off' )
    // ),
);

$alldata =  $obj->get_multi_setting("'site_logo_url', 'site_icon_url', 'site_description', 'site_tags', 'site_title', 'pay_image', 'pay_qr', 'facebook_url', 'instagram_url', 'youtube_url', 'twitter_url', 'linkedin_url', 'whatsapp_number', 'admin_email', 'site_address'");
?>

<div class="container">
    <div class="page-title">
        <h3><?php echo $pageinfo['type']; ?></h3>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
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