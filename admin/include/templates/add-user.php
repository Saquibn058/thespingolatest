<?php
/* ----- insert-order.php ----*/
$pageinfo = $obj->admin_page_info('User', 'user.php', 'user');  
?>
<div class="container">
    <?php if(isset($_SESSION['action_msg'])) { echo $_SESSION['action_msg']; unset($_SESSION['action_msg']); } ?>
    <!--<form accept-charset="utf-8" method="POST" action="admin-action.php">-->
        <input type="hidden" name="type" value="<?php // echo $pageinfo['type']; ?>" /> 
        <div class="row">
            <div class="col-md-12">
                <h2>Add New User<?php // echo $pageinfo['type']; ?></h2>
            <a href="<?php echo $pageinfo['file']; ?>?action=add_new"
                class="btn btn-sm btn-outline-primary float-end"><i class="bi bi-person-add"></i> Add New</a>
            </div>
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header">Add New User</div>
                    <div class="card-body form-horizontal">
                        <?php if(isset($_SESSION['action_msg'])) { echo $_SESSION['action_msg']; unset($_SESSION['action_msg']); } ?>
                        <form accept-charset="utf-8" method="POST" action="admin-action.php">
                            <input type="hidden" name="type" value='<?php echo serialize($pageinfo); ?>' />
                             
                            <div class="control-group user">
                                <p class="section">User</p>
                                <label class="control-label">Name</label>
                                <div class="controls">
                                    <input class="form-control" name="name" id="name" type="text" value="" >
                                    <p class="description">Enter Name</p>
                                </div>
                            </div>
                            <div class="control-group user">
                                <p class="section">User</p>
                                <label class="control-label">Phone</label>
                                <div class="controls">
                                    <input class="form-control" name="phone" id="phone" type="text" value="" >
                                    <p class="description">Enter Phone Number</p>
                                </div>
                            </div>
                            <div class="control-group user">
                                <p class="section">User</p>
                                <label class="control-label">Email</label>
                                <div class="controls">
                                    <input class="form-control" name="email" id="email" type="text" value="" >
                                    <p class="description">Enter Email</p>
                                </div>
                            </div>
                            <div class="control-group user">
                                <p class="section">User</p>
                                <label class="control-label">Address</label>
                                <div class="controls">
                                    <input class="form-control" name="address" id="address" type="address" value="" >
                                    <p class="description">Enter Address</p>
                                </div>
                            </div>
                            <div class="control-group user">
                                <p class="section">User</p>
                                <label class="control-label">Password</label>
                                <div class="controls">
                                    <input class="form-control" name="password" id="password" type="password" value="" >
                                    <p class="description">Enter Password</p>
                                </div>
                            </div>
                            <!--<div class="control-group user">-->
                            <!--    <p class="section">User</p>-->
                            <!--    <label class="control-label">Password</label>-->
                            <!--    <div class="controls">-->
                            <!--        <input class="form-control" name="password" id="password" type="password" value="" >-->
                            <!--        <p class="description">Enter Password</p>-->
                            <!--    </div>-->
                            <!--</div>-->
                            <hr />
                            <div class="mb-3 row">
                                <div class="col-sm-10 offset-sm-2">
                                    <input type="submit" name="submit" value="add user" class="btn btn-primary">
                                </div>
                            </div>
                        </form>
                        <div id="imageUpdater"></div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>      
</div>

