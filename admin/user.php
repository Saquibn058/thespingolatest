<?php
    include_once('include/head.php');
    $pageinfo = $obj->admin_page_info('User', 'user.php', 'user');  
    
    if($obj->sis_check_adminauth( ) == 'success') {
        $fields = array(
            array(
                'label' => 'Name',
                'id' => 'name',
                'type' => 'text',
                'desc' => 'Enter name',
                'required' => 'required',
                'placeholder' => ''
            ),
           
            array(
                'label' => 'Email',
                'id' => 'email',
                'type' => 'text',
                'desc' => 'info@mail.com',
                'placeholder' => ''
            ),
            array(
                'label' => 'Phone',
                'id' => 'phone',
                'type' => 'text',
                'desc' => 'Enter phone number',
                'placeholder' => ''
            ),
        );
        
        $docs = array(
            array(
                'label' => 'Profile Image',
                'id' => 'profileImage',
                'type' => 'image',
                'default' => 'https://aspecom.netherlandsservers.org/prop/image/upload/2024/09/e6BIa-noimage.webp'
            ),
            array(
                'label' => 'Adhar Card Image',
                'id' => 'aadharcard',
                'type' => 'image',
                'default' => 'https://aspecom.netherlandsservers.org/prop/image/upload/2024/09/e6BIa-noimage.webp'
            ),
            
            array(
                'label' => 'Driving License Image',
                'id' => 'drivinglicense',
                'type' => 'image',
                'default' => 'https://aspecom.netherlandsservers.org/prop/image/upload/2024/09/e6BIa-noimage.webp'
            ),
        );
    
        if(isset($_GET['id'])) { $id = intval($_GET['id']); } else { $id = ''; }
        $table_name = $pageinfo['tablename'];
        $query = "SELECT * FROM `".$table_name."` ORDER BY id DESC";
        $alldata = $obj->sis_query("SELECT * FROM `".$table_name."` WHERE id='".$id."'"); 
        if (isset($_GET['del'])) {
            $obj->sis_query("DELETE FROM `".$table_name."` WHERE `".$table_name."`.`id` = '".$id."'");
            $_SESSION['action_msg'] = '<div class="alert alert-success" style="background: #fbc6c6;">'.$pageinfo['type'].' deleted !!</div>';
        }
    ?>
    
    <?php if(isset($_GET['action']) && $_GET['action'] == 'add_new') { ?>
    <div class="container">
        <h4 class="py-2 fw-bold fs-6">Add New <?php echo $pageinfo['type']; ?></h4>
        <?php if(isset($_SESSION['action_msg'])) { echo $_SESSION['action_msg']; unset($_SESSION['action_msg']); } ?>
        <form accept-charset="utf-8" method="POST" action="admin-action.php">
            <div class="card">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card-body form-horizontal">
                            <input type="hidden" name="type" value='<?php echo serialize($pageinfo); ?>' />
                            <?php $obj->sis_print_setting( $fields, $alldata ); ?>
                            <div class="control-group user">
                                <label class="control-label">Password</label>
                                <div class="controls">
                                    <input class="form-control" name="password" id="password" type="password" value="">
                                    <p class="description">Enter Password</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 sideform border-start">
                        <div class="card-body form-horizontal">
                            <?php $obj->sis_print_setting($docs, $alldata ); ?>
                        </div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <div class="col-sm-10 offset-sm-2">
                        <input type="submit" name="submit" value="add" class="btn btn-primary">
                    </div>
                </div>
            </div>
        </form>
        <div id="imageUpdater"></div>
    </div>             
    <?php } ?>
    
    <?php if(isset($_GET['action']) && $_GET['action'] == 'edit') { ?>
    <div class="container">
        <h4 class="py-2 fw-bold fs-6">Edit <?php echo $pageinfo['type']; ?></h4>
        <?php if(isset($_SESSION['action_msg'])) { echo $_SESSION['action_msg']; unset($_SESSION['action_msg']); } ?>
        <form accept-charset="utf-8" method="POST" action="admin-action.php?id=<?php echo $id; ?>">
            <div class="card">
                <div class="row">
                    <div class="col-md-6">
                            <div class="card-body form-horizontal">
                                <input type="hidden" name="type" value='<?php echo serialize($pageinfo); ?>' />
                                <?php $obj->sis_print_setting($fields, $alldata ); ?>
                                <div class="control-group user">
                                    <label class="control-label">Password</label>
                                    <div class="controls">
                                        <input class="form-control" name="password" id="password" type="password" value="<?php echo $alldata['password']?>">
                                        <p class="description">Enter Password</p>
                                    </div>
                                </div>
                            </div>
                        
                    </div>
                    <div class="col-md-6 sideform border-start">
                        <div class="card-body form-horizontal">
                            <?php $obj->sis_print_setting($docs, $alldata ); ?>
                        </div>
                    </div>
                </div>
                <div class="mb-3 row">
                    <div class="col-sm-10 offset-sm-2">
                        <input type="submit" name="submit" value="update" class="btn btn-primary">
                    </div>
                </div>
            </div>
        </form>
        <div id="imageUpdater"></div>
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
                                    <a href="<?php echo $pageinfo['file']; ?>?id=<?php echo $row['id']; ?>&action=show_data" class="btn btn-outline-info btn-rounded"><i class="bi bi-eye"></i></a>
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
    
    <?php if(isset($_GET['action']) && $_GET['action'] == 'show_data') { ?>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <?php echo $pageinfo['type']; ?>
                        <?php
                        if (isset($_GET['id'])) {
                            $user_id = intval($_GET['id']);
                             $user = $obj->sis_query("SELECT * FROM `user` WHERE id=' $user_id '");
                            // print_r($user);
                        ?>
                        <button type="button" class="btn btn-primary" onclick="printUserData()">Download Data</button>
                    </div>
                    <div id="userData" class="card-body form-horizontal">
                            <!--<button onclick="window.print()" class="btn btn-info">Print</button>-->
                                <div class="row">
                                    <div class="col-lg-4 col-md-4 col-12">
                                        <!-- Card -->
                                        <div class="card mb-4">
                                            <!-- Card Body -->
                                            <div class="card-body">
                                                <div class="text-center">
                                                    <img style="width: 100px;height: 100px;object-fit: cover;" src="<?php echo $user['profileImage']; ?>" class="rounded-circle avatar-xl mb-3"
                                                        alt="">
                                                    <h4 class="mb-1"><?php echo $user['name']; ?></h4>
                        
                                                    <p class="mb-0 fs-6"><i class="fe fe-map-pin me-1"></i><?php echo $user['u_city'].', '.$user['u_state'].', '.$user['u_country']; ?></p>
                                                </div>
                                                <div class="d-flex justify-content-between border-bottom py-2 mt-4 fs-6">
                    
                                                    <span>Enrolled</span>
                                                    <span class="text-dark"> <?php echo date('d-m-Y', strtotime($user['create_time'])); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-8 col-md-8 col-12">
                                        <form id="porUpdate">
                                            <div class="row">
                                                <div class="msgpro"></div>
                                                <div class="col-md-12 col-12">
                                                    <div class="mb-3">
                                                        <label for="youtname" class="form-label">User Name</label>
                                                        <input type="hidden" name="action" value="user_update_profile" />
                                                        <input type="text" class="form-control" id="youtname" name="uname" value="<?php echo $user['name']; ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-12">
                                                     <div class="mb-3">
                                                        <label for="email" class="form-label">User Email</label>
                                                        <input type="email" class="form-control" id="email" name="umail" value="<?php echo $user['email']; ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-12">
                                                    <div class="mb-3">
                                                        <label for="phone" class="form-label">User Phone</label>
                                                        <input type="text" class="form-control" id="phone" name="uphone" value="<?php echo $user['phone']; ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-12">
                                                    <div class="mb-3">
                                                        <label for="phone" class="form-label">User Alternate Number</label>
                                                        <input type="text" class="form-control" id="alternatephone" name="alternatephone" value="<?php echo $user['alternatephone']; ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-12">
                                                    <div class="mb-3">
                                                        <label for="phone" class="form-label">User Emergency Contact NO.</label>
                                                        <input type="text" class="form-control" id="emergencycontactno" name="emergencycontactno" value="<?php echo $user['emergencycontactno']; ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 col-12">
                                                    <div class="mb-3">
                                                        <label for="localaddr" class="form-label">User Local Address</label>
                                                        <input type="text" class="form-control" id="localaddr" name="localaddr" value="<?php echo $user['localaddr']; ?>" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <!--<div class="col-md-8  justify-content-center">-->
                                    <div class="row justify-content-center">
                                        <div class="col-lg-3 col-md-3 col-12">
                                            <!-- Card -->
                                            <div class="card mb-4">
                                                <div class="card-body">
                                                    <div class="text-center">
                                                        <img style="" src="<?php echo $user['aadharfront']; ?>" class="mb-3 w-100 doc-image"
                                                            alt="">
                                                        <h4 class="mb-1">Aadhar Card</h4>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-12">
                                            <!-- Card -->
                                            <div class="card mb-4">
                                                <div class="card-body ">
                                                    <div class="text-center">
                                                        <img style=" "src="<?php echo $user['aadharback']; ?>" class="mb-3 w-100 doc-image"
                                                            alt="">
                                                        <h4 class="mb-1">Aadhar Card</h4>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-12">
                                            <!-- Card -->
                                            <div class="card mb-4">
                                                <div class="card-body ">
                                                    <div class="text-center">
                                                        <img style="" src="<?php echo $user['drivinglicensefront']; ?>" class="mb-3 w-100 doc-image"
                                                            alt="">
                                                        <h4 class="mb-1">Driver License</h4>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-12">
                                            <!-- Card -->
                                            <div class="card mb-4">
                                                <div class="card-body ">
                                                    <div class="text-center">
                                                        <img style="" src="<?php echo $user['drivinglicenseback']; ?>" class="mb-3 w-100 doc-image"
                                                            alt="">
                                                        <h4 class="mb-1">Driver License</h4>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php
                        }
                            ?>
                    </div>
                </div>
            </div>
        </div>
    </div>              
    <?php } ?>
    <script>
function printUserData() {
    var content = document.getElementById('userData').innerHTML; // Get the content to print
    var printWindow = window.open('', '', 'height=500, width=800'); // Open a new window

    // Write the content into the print window
    printWindow.document.write('<html><head><title>User Data</title>');
    printWindow.document.write('<style>'); // Add styles to maintain the same design during print
    printWindow.document.write('body { font-family: Arial, sans-serif; margin: 20px; }');
    printWindow.document.write('.card { border: 1px solid #ddd; border-radius: 5px; padding: 15px; margin-bottom: 20px; }');
    printWindow.document.write('.card-header { font-weight: bold; background-color: #f1f1f1; padding: 10px; border-bottom: 1px solid #ddd; }');
    printWindow.document.write('.card-body { padding: 20px; }');
    printWindow.document.write('.text-center { text-align: center; }');
    printWindow.document.write('.mb-1 { margin-bottom: 1rem; }');
    printWindow.document.write('.doc-image { max-width: 100%; height: auto; border-radius: 5px; }');
    printWindow.document.write('</style></head><body>');
    
    printWindow.document.write(content); // Write the content of #userData
    printWindow.document.write('</body></html>');
    
    printWindow.document.close(); // Close the document
    printWindow.print(); // Trigger the print dialog
}
</script>
    <?php }
    include('include/footer.php');