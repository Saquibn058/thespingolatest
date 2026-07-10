<?php
    include_once('include/head.php');
    $pageinfo = $obj->admin_page_info('Vendor', 'vendor.php', 'vendor');  
    
    if($obj->sis_check_adminauth( ) == 'success') {
        $mediafields = array(
            array(
                'label' => 'Bank Account Number',
                'id' => 'bank_account_number',
                'type' => 'text',
                'desc' => '',
                'placeholder' => '',
                
            ),
            array(
                'label' => 'IFSC Code',
                'id' => 'ifsc_code',
                'type' => 'text',
                'desc' => '',
                'placeholder' => '',
                
            ),
            array(
                'label' => 'Passbook / Chequebook',
                'id' => 'passbook_chequebook',
                'type' => 'file',
                'desc' => '',
                'placeholder' => '',
                
            ),
            array(
                'label' => 'Aadhar Card',
                'id' => 'aadhar_card',
                'type' => 'file',
                'desc' => '',
                'placeholder' => '',
                
            ),
            array(
                'label' => 'Pan Card',
                'id' => 'pancard',
                'type' => 'file',
                'desc' => '',
                'placeholder' => '',
                
            ),
        );

        $fields = array(
            array(
                'label' => 'Status',
                'id' => 'status',
                'type' => 'select',
                'select' => array(
                    'pending' => 'Pending',
                    'active' => 'Active',
                    'inactive' => 'Inactive'
                ),
                'required' => 'required'
            ),
            array(
                'label' => 'Name',
                'id' => 'name',
                'type' => 'text',
                'desc' => 'Enter your name',
                'placeholder' => '',
                'section' => 'vendor'
            ),
            array(
                'label' => 'Phone',
                'id' => 'phone',
                'type' => 'text',
                'desc' => 'Enter phone number',
                'placeholder' => '',
                'section' => 'vendor'
            ),
            array(
                'label' => 'Email',
                'id' => 'email',
                'type' => 'text',
                'desc' => 'info@mail.com',
                'placeholder' => '',
                'section' => 'vendor'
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
    
    <?php if(isset($_GET['action']) && $_GET['action'] == 'add_new') { ?>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">Add New <?php echo $pageinfo['type']; ?></div>
                    <div class="card-body form-horizontal">
                        <?php if(isset($_SESSION['action_msg'])) { echo $_SESSION['action_msg']; unset($_SESSION['action_msg']); } ?>
                        <form accept-charset="utf-8" method="POST" action="admin-action.php">
                            <div class="row">
                                <div class="col-md-8">
                                    <input type="hidden" name="type" value="<?php echo $pageinfo['type']; ?>" />
                                    <?php $obj->sis_print_setting( $fields, $alldata ); ?>
                                    <div class="control-group user">
                                        <p class="section">Member</p>
                                        <label class="control-label">Password</label>
                                        <div class="controls">
                                            <input class="form-control" name="password" id="password" type="password" value="">
                                            <p class="description">Enter Password</p>
                                        </div>
                                    </div>
                                    <div class="control-group user">
                                        <p class="section">Member</p>
                                        <label class="control-label">Confirm Password</label>
                                        <div class="controls">
                                            <input class="form-control" name="confirmPassword" id="confirmPassword" type="password" value="">
                                            <p class="description">Enter Confirm Password</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <?php $obj->sis_print_setting( $mediafields, $alldata ); ?>
                                </div>
                            </div>
                            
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
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">Edit <?php echo $pageinfo['type']; ?>
                        <a href="<?php echo $pageinfo['file']; ?>?action=add_new" class="btn btn-sm btn-outline-secondary float-end"><i class="bi bi-list"></i> Add New</a>
                        <!--<button type="button" class="btn btn-sm btn-primary float-end me-2" data-bs-toggle="modal" data-bs-target="#passwordModal" data-user-id="<?php echo $id; ?>" data-token="<?php echo $token_non; ?>">Change Password</button>-->
                    </div>
                    <div class="card-body form-horizontal">
                        <?php if(isset($_SESSION['action_msg'])) { echo $_SESSION['action_msg']; unset($_SESSION['action_msg']); } ?>
                        <form accept-charset="utf-8" method="POST"  action="admin-action.php?id=<?php echo $id; ?>">
                            <div class="row">
                                <div class="col-md-8">
                                    <input type="hidden" name="type" value="<?php echo $pageinfo['type']; ?>" />
                                    <?php $obj->sis_print_setting( $fields, $alldata ); ?>
                                    <div class="control-group user">
                                        <p class="section">Member</p>
                                        <label class="control-label">Password</label>
                                        <div class="controls">
                                            <input class="form-control" name="password" id="password" type="password" value="<?php echo $alldata['password']; ?>" readonly>
                                            <p class="description">Enter Password</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <?php $obj->sis_print_setting( $mediafields, $alldata ); ?>
                                </div>
                            </div>
                            
                            <hr />
                            <div class="mb-3 row">
                                <div class="col-sm-10 offset-sm-2">
                                    <input type="submit" name="submit" value="update" class="btn btn-primary">
                                </div>
                            </div>
                        </form>
                        <div id="imageUpdater"></div>
                        <!-- Bootstrap 5 Modal -->
                        <div class="modal fade" id="passwordModal" tabindex="-1" aria-labelledby="passwordModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="passwordModalLabel">Change Password</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form id="changePasswordForm" action="" method="post">
                                            <div class="mb-3">
                                                <label for="password" class="form-label">New Password</label>
                                                <input type="password" class="form-control" id="password" name="password" placeholder="Enter new password" required>
                                            </div>
                                            <input type="hidden" id="userId" name="id" value="<?= $id ?>">
                                            <input type="hidden" id="token" name="token" value="token">
                                            <button type="submit" name="cpassword" class="btn btn-primary w-100">Update Password</button>
                                        </form>
                                        <div id="modalMessage" class="mt-3 text-center" style="display: none;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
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
                <a href="<?php echo $pageinfo['file']; ?>?action=add_new" class="btn btn-sm btn-outline-primary float-end"><i class="bi bi-person-add"></i> Add New</a>
            </h3>
            <h6>Total <?php echo $paging['total_records']; ?> records found</h6>
        </div>
        <div class="box box-primary">
            <div class="box-body">            
            <?php if(isset($_SESSION['action_msg'])) { echo $_SESSION['action_msg']; unset($_SESSION['action_msg']); } ?>
                <table width="100%" class="table table-hover" id="dataTables-example">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php                        
                        if( $stsa && $stsa->num_rows > 0 ) {
                            while($row = mysqli_fetch_array($stsa)) { ?>
                            <tr>
                                <td><?php echo $row['name']; ?></td>
                                <td><?php echo $row['email']; ?></td>
                                <td><?php echo $row['phone']; ?></td>
                                <td class="text-end">
                                    <a href="<?php echo $pageinfo['file']; ?>?id=<?php echo $row['id']; ?>&action=edit" class="btn btn-outline-info btn-rounded"><i class="bi bi-pencil-square"></i></a>
                                    <a href="<?php echo $pageinfo['file']; ?>?del=true&id=<?php echo $row['id']; ?>&action=list_view" class="btn btn-outline-danger btn-rounded"><i class="bi bi-trash"></i></a>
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