<?php
include_once('include/head.php');
if($obj->sis_check_adminauth( ) == 'success') {
$pageinfo = $obj->admin_page_info('Profile', 'manage-profile.php', 'admin');

$profile = array(
    array(
        'label' => 'Your Name',
        'id' => 'name',
        'type' => 'text'
    ),
    array(
        'label' => 'Your email',
        'id' => 'email',
        'type' => 'text'
    ),
    array(
        'label' => 'Username',
        'id' => 'username',
        'type' => 'text'
    )
);

if(isset($_GET['id'])) { $id = intval($_GET['id']); } else { $id = $_SESSION['aloggedin']; }
$alldata = $obj->sis_query("SELECT name, email, profile_picture, username FROM `admin` WHERE id='1'");
?>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <?php if(isset($_SESSION['action_msg'])) { echo $_SESSION['action_msg']; unset($_SESSION['action_msg']); } ?>
             <!-- javascript behaviour -->
            <ul class="nav nav-tabs" id="myTab" role="tablist">
              <li class="nav-item">
                <a class="nav-link" id="profile-tab" data-bs-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">Profile</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" id="changepassword-tab" data-bs-toggle="tab" href="#changepassword" role="tab" aria-controls="changepassword" aria-selected="false">Change Password</a>
              </li>
            </ul>
            <div class="tab-content p-0" id="myTabContent">
              <div class="tab-pane fade show active" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                <div class="card">
                    <div class="card-body form-horizontal">
                        <form method="POST" action="admin-action.php?id=<?php echo $id; ?>">
                            <input type="hidden" name="type" value='<?php echo serialize($pageinfo); ?>' />
                            <?php $obj->sis_print_setting( $profile, $alldata ); ?><hr />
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
              <div class="tab-pane fade" id="changepassword" role="tabpanel" aria-labelledby="changepassword-tab">
              
                <div class="card">
                    <div class="card-body form-horizontal">
                        <form method="POST" action="admin-action.php?id=<?php echo $id; ?>">
                            <input type="hidden" name="action" value='update-password' />
                            <div class="control-group ">
                                <label class="control-label">Old Password</label>
                                <div class="controls">
                                    <input class="form-control" name="old_password" id="old_password" type="password">
                                </div>
                            </div>
                            <div class="control-group ">
                                <label class="control-label">Password</label>
                                <div class="controls">
                                    <input class="form-control" name="password" id="password" type="password">
                                    <span class="error" id="password-error" style="color: #f00;"></span>
                                </div>
                            </div>
                            <div class="control-group ">
                                <label class="control-label">Repeat Password</label>
                                <div class="controls">
                                    <input class="form-control" name="confirm_password" id="confirm_password" type="password">
                                    <span class="error" id="confirm-password-error" style="color: #f00;"></span>
                                </div>
                            </div>
                            <hr />
                            <div class="mb-3 row">
                                <div class="col-sm-10 offset-sm-2">
                                    <input type="submit" name="submit" id="pChange" value="update" class="btn btn-primary">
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
    </div>
</div>              

<script>
$(document).ready(function() {
    $('#password, #confirm_password').keyup(function() {
        var password = $('#password').val();
        var confirm_password = $('#confirm_password').val();
        var prohibitedSymbols = ['@', '#', '$', '%']; // Add more symbols if needed

        // Check if the password contains prohibited symbols
        var hasProhibitedSymbol = prohibitedSymbols.some(function(symbol) {
            return password.includes(symbol);
        });

        if (hasProhibitedSymbol) {
            $('#password-error').text('Password contains invailid symbols.');
            $('#pChange').prop('disabled', true);
        } else {
            $('#password-error').text('');
            if (password !== confirm_password) {
                $('#confirm-password-error').text('Passwords do not match.');
                $('#pChange').prop('disabled', true);
            } else {
                $('#confirm-password-error').text('');
                $('#pChange').prop('disabled', false);
            }
        }
    });
});
</script>

<?php }
include('include/footer.php');
