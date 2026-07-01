<?php
include_once 'include/function.php';
$pvinfo = $obj->admin_page_info('Product Variation', 'product.php', 'productvariation');

if($obj->sis_check_adminauth( ) == 'success') {
    $variation = array(
        array(
            'label' => 'Status',
            'id' => 'variation_status',
            'type' => 'select',
            'select' => array(
                'active' => 'Active',
                'inactive' => 'Inactive'
            ),
            'required' => 'required'
        ),
        array(
            'label' => 'Variation Type',
            'id' => 'var_type',
            'type' => 'text'
        ),
        
        array(
            'label' => 'Refundable Deposit',
            'id' => 'var_refundable_deposit',
            'type' => 'number',
            'required' => 'required'
        ),
        array(
            'label' => 'Variation SKU',
            'id' => 'var_sku',
            'type' => 'text'
        ),
        array(
            'label' => 'Variation Price',
            'id' => 'var_price',
            'type' => 'text'
        ),
        array(
            'label' => 'Variation Sale price',
            'id' => 'var_sale_price',
            'type' => 'text'
        ),
        array(
            'label' => 'Select Booking Type',
            'id' => 'var_booking_type',
            'type' => 'select',
            'select' => $obj->sis_get_booktime(),
            'required' => 'required'
        ),
        array(
            'label' => 'Kilo Miter Limit',
            'id' => 'var_kms_limit',
            'type' => 'text',
            'required' => 'required'
        ),
        array(
            'label' => 'Excess Kms Charges',
            'id' => 'var_Excess_kms_charge',
            'type' => 'text',
            'required' => 'required'
        ),
        array(
            'label' => 'Variation Stock',
            'id' => 'var_qty',
            'type' => 'number'
        ),
        array(
            'label' => 'Product Image',
            'id' => 'var_image',
            'type' => 'image',
            'required' => 'required',
            'default' => ''
        ),
    );               

    if(isset($_GET['pvid'])) { $pvid = intval($_GET['pvid']); } else { $pvid = ''; }
    $pvquery = "SELECT * FROM `productvariation` WHERE var_pid='{$id}'";
    $pvdata = $obj->sis_query_args($pvquery);
    $pvdata_e = $obj->sis_query("SELECT * FROM `productvariation` WHERE var_id='{$pvid}'");
    if (isset($_GET['delvar'])) {
        $pvid = intval($_GET['vid']);
        $obj->sis_query("DELETE FROM `productvariation` WHERE `var_id` = '$pvid'");
        $_SESSION['action_msg'] = '<div class="alert alert-success" style="background: #fbc6c6;">'.$pageinfo['type'].' deleted !!</div>';
        $url = modifyQueryParams('', ['delvar', 'vid']);
        echo '<script>window.location.replace("'.$url.'#var_edit")</script>';
    }


    ?>
    <h4 class="py-2 fw-bold fs-6">Add New Product variation</h4>
    <div id="var_edit" class="card">
        <div class="row">
            <div class="col-md-8">
                <?php if(isset($_SESSION['action_msg'])) { echo $_SESSION['action_msg']; unset($_SESSION['action_msg']); } ?>
                <div class="box box-primary">
                    <div class="box-body">
                        <table class="table table-hover" id="dataTables-example" style="font-size: 13px;width: 100%;">
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>Booking Type</th>
                                    <th>kms Lmt</th>
                                    <th>Price</th>
                                    <th>S Price</th>
                                    <th>SKU</th>
                                    <th>Stock</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            if ($pvdata) {
                                while ($pvdta = $pvdata->fetch_assoc()) {
                                    echo '<tr>
                                        <td>' . $pvdta['var_type'] . '</td>
                                        <td>' . $pvdta['var_booking_type'] . '</td>
                                        <td>' . $pvdta['var_kms_limit'] . '</td>
                                        <td>' . $pvdta['var_price'] . '</td>
                                        <td>' . $pvdta['var_sale_price'] . '</td>
                                        <td>' . $pvdta['var_sku'] . '</td>
                                        <td>' . $pvdta['var_qty'] . '</td>
                                        <td class="text-end">
                                            <a href="' . $pageinfo['file'] . '?id=' . $id . '&action=edit&vaction=edit&pvid=' . $pvdta['var_id'] . '#var_edit" class="btn btn-outline-info btn-rounded"><i class="bi bi-pencil-square"></i></a>
                                            <a href="' . modifyQueryParams( [ 'delvar' => 'true', 'vid' => $pvdta['var_id'] ] ) . '" class="btn btn-outline-danger btn-rounded"><i class="bi bi-trash"></i></a>
                                        </td>
                                    </tr>';
                                }
                            } else {
                                echo '<tr><td colspan="7">No Variation Found</td></tr>';
                            }
                            ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 sideform border-start">
               
            <?php if(isset($_GET['vaction']) && $_GET['vaction'] == 'edit') { ?>
                <?php if(isset($_SESSION['action_msg'])) { echo $_SESSION['action_msg']; unset($_SESSION['action_msg']); } ?>    
                <form accept-charset="utf-8" method="POST" action="admin-action.php?id=<?php echo $id; ?>&pvid=<?php echo $pvid; ?>">
                    <div class="card-body form-horizontal">
                    <input type="hidden" name="type" value='<?php echo serialize($pvinfo); ?>' />
                        <?php $obj->sis_print_setting( $variation, $pvdata_e ); ?>
                    </div>  
                    <div class="card-footer text-end bg-white">
                        <input type="submit" name="submit" value="update" class="btn btn-primary">
                    </div>
                </form>
            <?php } else {
                ?>                
                <?php if(isset($_SESSION['action_msg'])) { echo $_SESSION['action_msg']; unset($_SESSION['action_msg']); } ?>    
                <form accept-charset="utf-8" method="POST" action="admin-action.php?id=<?php echo $id; ?>">
                    <div class="card-body form-horizontal">
                    <input type="hidden" name="type" value='<?php echo serialize($pvinfo); ?>' />
                        <?php $obj->sis_print_setting( $variation, $pvdata_e ); ?>
                    </div>  
                    <div class="card-footer text-end bg-white">
                        <input type="submit" name="submit" value="add" class="btn btn-primary">
                    </div>
                </form>
                <?php
            } ?>
            </div>
        </div>
    </div>
<?php 
}