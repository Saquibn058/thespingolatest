<?php
include_once('include/head.php');
if($obj->sis_check_adminauth( ) == 'success') {
$pageinfo = $obj->admin_page_info('Homepage', 'layout-homepage.php', 'site_setting');

$hero_img1 = array(
    array( 'label' => 'Hero image 1', 'id' => 'hero_img1', 'type' => 'image', 'default' => SITEURL.'image/admin/no-image.jpg' ),
);

// $slide1 = array(
//     array( 'label' => 'Slide 1 Img', 'id' => 'slide_1_image', 'type' => 'image', 'default' => SITEURL.'image/admin/no-image.jpg' ),
//     array( 'label' => 'Slide 1 Link', 'id' => 'slide_1_link', 'type' => 'text' )
// );
// $slide2 = array(
//     array( 'label' => 'Slide 2 Img', 'id' => 'slide_2_image', 'type' => 'image', 'default' => SITEURL.'image/admin/no-image.jpg'  ),
//     array( 'label' => 'Slide 2 Link', 'id' => 'slide_2_link', 'type' => 'text' )
// );
// $slide3 = array(
//     array( 'label' => 'Slide 3 Img', 'id' => 'slide_3_image', 'type' => 'image', 'default' => SITEURL.'image/admin/no-image.jpg'  ),
//     array( 'label' => 'Slide 3 Link', 'id' => 'slide_3_link', 'type' => 'text' )
// );
// $slide4 = array(
//     array( 'label' => 'Slide 4 Img', 'id' => 'slide_4_image', 'type' => 'image', 'default' => SITEURL.'image/admin/no-image.jpg'  ),
//     array( 'label' => 'Slide 4 Link', 'id' => 'slide_4_link', 'type' => 'text' )
// );

$feature1 = array(
    array( 'label' => 'FC Image 1', 'id' => 'feature_cate_img1', 'type' => 'image' ),
    array( 'label' => 'FC Text 1', 'id' => 'feature_cate_text1', 'type' => 'text' ),
    array( 'label' => 'FC Button Text 1', 'id' => 'feature_cate_btntxt1', 'type' => 'text' ),
    array( 'label' => 'FC Button Link 1', 'id' => 'feature_cate_btnlnk1', 'type' => 'text' ),
    array( 'label' => 'FC Color 1', 'id' => 'feature_cate_color1', 'type' => 'color' )
);
$feature2 = array(
    array( 'label' => 'FC Image 2', 'id' => 'feature_cate_img2', 'type' => 'image' ),
    array( 'label' => 'FC Text 2', 'id' => 'feature_cate_text2', 'type' => 'text' ),
    array( 'label' => 'FC Button Text 2', 'id' => 'feature_cate_btntxt2', 'type' => 'text' ),
    array( 'label' => 'FC Button Link 2', 'id' => 'feature_cate_btnlnk2', 'type' => 'text' ),
    array( 'label' => 'FC Color 2', 'id' => 'feature_cate_color2', 'type' => 'color' )
);
$feature3 = array(
    array( 'label' => 'FC Image 3', 'id' => 'feature_cate_img3', 'type' => 'image' ),
    array( 'label' => 'FC Text 3', 'id' => 'feature_cate_text3', 'type' => 'text' ),
    array( 'label' => 'FC Button Text 3', 'id' => 'feature_cate_btntxt3', 'type' => 'text' ),
    array( 'label' => 'FC Button Link 3', 'id' => 'feature_cate_btnlnk3', 'type' => 'text' ),
    array( 'label' => 'FC Color 3', 'id' => 'feature_cate_color3', 'type' => 'color' )
);
$proSlider1 = array(
    array( 'label' => 'Image', 'id' => 'prosli_img', 'type' => 'image' ),
    array( 'label' => 'Title', 'id' => 'prosli_title', 'type' => 'text' ),
    array( 'label' => 'Subtitle', 'id' => 'prosli_subtitle', 'type' => 'textarea' )
);
$proSlider2 = array(
    array( 'label' => 'Order By', 'id' => 'prosli_orderby', 'type' => 'select', 'select' => array( 'ASC' => 'ASC', 'DESC' => 'DESC' ) ),
    array( 'label' => 'Total Post', 'id' => 'prosli_totalpost', 'type' => 'number' )
);
$alldata = $obj->get_multi_setting("'hero_img1','slide_1_image', 'slide_1_link', 'slide_2_image', 'slide_2_link', 'slide_3_image', 'slide_3_link', 'slide_4_image', 'slide_4_link', 'feature_cate_img1', 'feature_cate_text1', 'feature_cate_btntxt1', 'feature_cate_btnlnk1', 'feature_cate_img2', 'feature_cate_text2', 'feature_cate_btntxt2', 'feature_cate_btnlnk2', 'feature_cate_img3', 'feature_cate_text3', 'feature_cate_btntxt3', 'feature_cate_btnlnk3', 'prosli_img', 'prosli_title', 'prosli_subtitle', 'prosli_orderby', 'prosli_totalpost', 'feature_cate_color1', 'feature_cate_color2', 'feature_cate_color3'");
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
                        <div class="row">
                            <h5 class="bg-primary text-white fs-6 p-2">Hero image</h5>
                            <div class="col">
                                <?php $obj->sis_print_setting($hero_img1, $alldata ); ?>
                            </div>
                        </div>
                        <!--<div class="row">-->
                        <!--    <h5 class="bg-primary text-white fs-6 p-2">Slider</h5>-->
                        <!--    <div class="col-md-3">-->
                        <!--        <?php $obj->sis_print_setting( $slide1, $alldata ); ?>-->
                        <!--    </div>-->
                        <!--    <div class="col-md-3">-->
                        <!--        <?php $obj->sis_print_setting( $slide2, $alldata ); ?>-->
                        <!--    </div> -->
                        <!--    <div class="col-md-3">-->
                        <!--        <?php $obj->sis_print_setting( $slide3, $alldata ); ?>-->
                        <!--    </div>-->
                        <!--    <div class="col-md-3">-->
                        <!--        <?php $obj->sis_print_setting( $slide4, $alldata ); ?>-->
                        <!--    </div>-->
                        <!--    <h5 class="bg-primary text-white fs-6 p-2">Feature Category</h5>-->
                        <!--    <div class="col-md-4">-->
                        <!--        <?php $obj->sis_print_setting( $feature1, $alldata ); ?>-->
                        <!--    </div>-->
                        <!--    <div class="col-md-4">-->
                        <!--        <?php $obj->sis_print_setting( $feature2, $alldata ); ?>-->
                        <!--    </div>-->
                        <!--    <div class="col-md-4">-->
                        <!--        <?php $obj->sis_print_setting( $feature3, $alldata ); ?>-->
                        <!--    </div>-->
                        <!--    <h5 class="bg-primary text-white fs-6 p-2">Product Slider</h5>-->
                        <!--    <div class="col-md-4">-->
                        <!--        <?php $obj->sis_print_setting( $proSlider1, $alldata ); ?><hr />-->
                        <!--    </div>-->
                        <!--    <div class="col-md-8">-->
                        <!--        <?php $obj->sis_print_setting( $proSlider2, $alldata ); ?><hr />-->
                        <!--    </div>-->
                        <!--</div>-->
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
