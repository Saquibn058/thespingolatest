<?php
/* ----- edit-order.php ----*/
$inv_data = $obj->sis_query("SELECT * FROM `orders` WHERE id='".$id."'");
$uaadata = $obj->sis_query("SELECT `name`, `phone`, `email` FROM `user` WHERE id='".$inv_data['uid']."'");
$get_pay = unserialize($inv_data['payment_info']);
$get_uninfo = unserialize($inv_data['user_info']);
$udata = $obj->sis_query("SELECT * FROM `vendor` WHERE id='".$inv_data['vendor_id']."'");
?>
<div class="container">
    <?php if(isset($_SESSION['action_msg'])) { echo $_SESSION['action_msg']; unset($_SESSION['action_msg']); } ?>
    <form accept-charset="utf-8" method="POST" action="admin-action.php">
        <input type="hidden" name="type" value='<?php echo serialize($pageinfo); ?>' />
        <input type="hidden" name="oid" value="<?php echo $id; ?>" />
        <div class="row">
            <div class="col-md-12">
                <h3>Edit <?php echo $pageinfo['type']; ?> 
                <!--<a href="store-setting.php" class="btn btn-sm btn-outline-primary float-end" id="openModalBtn" data-bs-toggle="modal" data-bs-target="#trackModal"><i class="bi bi-gear"></i> Track Order</a></h3>-->
            </div>
            <div class="col-md-9">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    Order Id: #<?php echo $id; ?>
                                </div>
                                <div class="mb-3">
                                    <label for="orderTime" class="form-label">Order Time:</label>
                                    <input id="orderTime" class="form-control form-control-sm" type="text" value="<?php echo $inv_data['order_time']; ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="payment_status" class="form-label">Payment Status:</label>
                                    <select class="form-select form-control form-control-sm" id="payment_status" name="payment_status">
                                        <option value="Pending Payment" <?php $obj->selected($inv_data['payment_status'], 'Pending Payment'); ?>>Pending Payment</option>
                                        <option value="Processing" <?php $obj->selected($inv_data['payment_status'], 'Processing'); ?>>Processing</option>
                                        <option value="On Hold" <?php $obj->selected($inv_data['payment_status'], 'On Hold'); ?>>On Hold</option>
                                        <option value="Completed" <?php $obj->selected($inv_data['payment_status'], 'Completed'); ?>>Completed</option>
                                        <option value="Cancelled" <?php $obj->selected($inv_data['payment_status'], 'Cancelled'); ?>>Cancelled</option>
                                        <option value="Refunded" <?php $obj->selected($inv_data['payment_status'], 'Refunded'); ?>>Refunded</option>
                                        <option value="Failed" <?php $obj->selected($inv_data['payment_status'], 'Failed'); ?>>Failed</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="order_status" class="form-label">Order Status:</label>
                                    <select type="number" class="form-select" id="order_status" name="order_status">
                                        <option value="" <?php $obj->selected($inv_data['order_status'], ''); ?>>Select Status</option>
                                        <option value="inprocess" <?php $obj->selected($inv_data['order_status'], 'inprocess'); ?>>In Process</option>
                                        <option value="delivered" <?php $obj->selected($inv_data['order_status'], 'delivered'); ?>>Delivered</option>
                                        <option value="cancelled" <?php $obj->selected($inv_data['order_status'], 'cancelled'); ?>>Cancelled</option>
                                        <option value="shipped" <?php $obj->selected($inv_data['order_status'], 'shipped'); ?>>Shipped</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-md-8">
                                <div class="userInfo">
                                    <table class="table">
                                        <p>User Info</p>
                                        <tbody>
                                            <tr>
                                                <th scope="row">Name</th>
                                                <td><?php echo $uaadata['name']; ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row">Phone</th>
                                                <td><?php echo $uaadata['phone']; ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row">Email</th>
                                                <td><?php echo $uaadata['email']; ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row">Destination</th>
                                                    <td>
                                                        <?php echo htmlspecialchars($inv_data['destination']); ?>
                                                    </td>

                                            </tr>
                                            <tr>
                                                <th scope="row">Deliver Location</th>
                                                  <td><?php echo $inv_data['deliver_location']; ?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div id="form_fields">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <style>
                    .aspp th, td{ font-size: 12px; }
                    .table > :not(caption) > * > * {
  padding: 7px;}
                </style>
                <div class="card">
                    <div class="card-body">
                        <table class="table aspp">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Item</th>
                                    <th scope="col">MRP</th>
                                    <th scope="col">Refund prc</th>
                                    <th scope="col">Fare Amount</th>
                                    <th scope="col">Insu. Amount</th>
                                    <th scope="col">Pickup Timing</th>
                                    <th scope="col">Dropoff Timing</th>
                                    <th scope="col" class="text-end">Total</th>
                                    <!--<th scope="col">Action</th>-->
                                </tr>
                            </thead>
                            <tbody class="productList">
                            <?php $pi = '1'; 
                                    $pdata = $obj->sis_query("SELECT * FROM product WHERE id='".$inv_data['pid']."'");
                                  
                                  if(!$pdata == 0) {             
                                    $subtotal = '0';
                                    $yousave = '0';
                                    $offer = '0';
                                    $addontxt = null;
                                    $discount = 0;
                                    $discounttxt = null;
                                    $refundamt = 0;
                                    // while ($pdata = $pdata->fetch_assoc()) {                                     
                                        // $subtotal += ( $pdata['product_sale_price'] );
                                        $pickUpTime = new DateTime($inv_data['pickupdateTime']);
                                        $dropOffTime = new DateTime($inv_data['dropoffdateTime']);
                                        $interval = $pickUpTime->diff($dropOffTime);
                                    
                                        // Get the number of hours and minutes from the time difference
                                        $hours = $interval->h + ($interval->days * 24); // Adding the days * 24 to get the total hours
                                        $minutes = $interval->i; // Get minutes from the interval
                                    
                                        // If minutes are greater than 0, round up the hours to the next whole number
                                        if ($minutes > 0) {
                                            $hours = ceil($hours + ($minutes / 60)); // Round up if there are any minutes
                                        }
                                    
                                        // Calculate the subtotal based on product price per hour
                                        $subtotal = $pdata['product_sale_price'] * $hours;
                                    // echo $hours; exit;
                                        // Calculate the subtotal based on product price per hour
                                        $subtotal = $pdata['product_sale_price'] * $hours;
                                        $refundamt += (( $inv_data['refundable_deposit']) );
                                        echo '<tr>
                                            <th scope="row">'.$pi++.'</th>
                                            <td><a href="'.$obj->get_product_link($pdata['id']).'">'.$pdata['product_title'].'</a><br /><small style="font-size: 11px;color: #666;">SKU: '.$pdata['product_sku'].'<br />
                                                
                                            <td>'.$obj->sis_currency($pdata['product_sale_price']).'</td>
                                            <td>'.$obj->sis_currency($pdata['refundable_deposit']).'</td>
                                            <td>'; if(!empty($inv_data['fare_amount'])){ echo $obj->sis_currency($inv_data['fare_amount']); } else{ echo $obj->sis_currency('0'); } echo '</td>
                                            <td>'.$obj->sis_currency($inv_data['insurance_price']).'</td>
                                            <td>'.$inv_data['pickupdateTime'].'</td>
                                            <td>'.$inv_data['dropoffdateTime'].' </td>
                                            <td>'.$inv_data['payment_amount'].'</td>
                                            </tr>';
                                        }
                                       
                                  ?>
                            </tbody>
                        </table>
                        <div class="row justify-content-center align-items-center g-2">
                            <div class="col-md-8"></div>
                            <div class="col-md-4">
                                <table class="table text-end">
                                    <tbody>
                                        <tr>
                                            <th>Subtotal:</th>
                                            <td class="invsubtotal"><?php echo $obj->sis_currency($subtotal); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Refundable Amount:</th>
                                            <td class="invoffer"><?php echo $obj->sis_currency($refundamt); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Insurance Amount:</th>
                                            <td class="invoffer"><?php echo $obj->sis_currency($inv_data['insurance_price']); ?></td>
                                        </tr>
                                        <?php 
                                        if(!empty($inv_data['fare_amount'])){ ?>
                                        <tr>
                                            <th>Fare Amount:</th>
                                            <td class="invoffer"><?php echo $obj->sis_currency($inv_data['fare_amount']); ?></td>
                                        </tr>
                                        <?php  } ?>
                                        <tr>
                                            <th>Order Total:</th>
                                            <td class="invtotal"><?php echo $obj->sis_currency($inv_data['payment_amount']); ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-2">
                    <input type="submit" name="submit" value="Update Order" class="btn btn-primary">
                    <hr />
                    <span><strong>Paid Using: </strong><br /><?php echo $inv_data['payment_method']; ?></span><br>
                    <span><strong>Transaction ID: </strong><br /><?php echo isset($get_pay['razorpay_payment_id']) ? $get_pay['razorpay_payment_id'] : ''; ?></span>
                </div>
                <!--<div class="card p-2">-->
                <!--    <div class="card-header">-->
                <!--    Order Tracking-->
                <!--    </div>-->
                <!--    <hr />-->
                <!--    <div id="trackHistory">-->
                        <?php
                        // $trackingdta = $obj->sis_query_args("SELECT * FROM `ordertrackhistory` WHERE orderId='{$id}'");
                        // if($trackingdta) {
                        //     while($row = $trackingdta->fetch_assoc()) {
                        //         echo '<strong>Status</strong>: '.$row['status'].'<br />';
                        //         echo stz_de($row['remark']).'<br />';
                        //         echo '<small style="font-size: 11px;color: #ccc;">On '.$row['postingDate'].'</small><hr />';
                        //     }
                        // } else {
                        //     echo 'No status found;';
                        // }
                        ?>
                <!--    </div>-->
                <!--    <button type="button" class="btn btn-outline-dark updateStatus"-->
                <!--            data-bs-toggle="modal" data-bs-target="#updateStatus">Add Step</button>-->
                <!--</div>-->
            </div>
        </div>
    </form>
    <div id="imageUpdater"></div>
    
    <!--Order Edit-->
    <!-- The Modal -->
    <div class="modal" id="updateStatus">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Add Order Process</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="orderId" class="form-label">Order ID:</label>
                        <input type="number" class="form-control" value="<?php echo $id; ?>" id="orderId" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="order_status" class="form-label">Status</label>
                        <select type="number" class="form-select" id="order_status">
                            <option value="">Select Status</option>
                            <option value="inprocess">In Process</option>
                            <option value="delivered">Delivered</option>
                            <option value="cancelled">Cancelled</option>
                            <option value="shipped">Shipped</option>
                            </select>
                    </div>
                    <div class="mb-3">
                        <label for="remark" class="form-label">Remark</label>
                        <textarea type="number" class="form-control" value="1" id="remark"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <span class="btn btn-secondary" data-bs-dismiss="modal">Close</span>
                    <span class="btn btn-primary statusAdd">Add</span>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal End -->
</div>


            <div class="modal fade" id="trackModal" tabindex="-1" aria-labelledby="trackModalLabel" aria-hidden="true">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="trackModalLabel">Modal Title</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                    <!-- Content loaded dynamically via AJAX will be inserted here -->
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  </div>
                </div>
              </div>
            </div>

<script>
$(document).ready(function() {
  function handleOrderStatusChange() {
    var selectedValue = $("#order_status").val();
    if (selectedValue === "cancelled") {
      $('#payment_status, #order_status, .updateStatus, input[name="submit"]').prop("disabled", true);
    } else {
      $('#payment_status, #order_status, .updateStatus, input[name="submit"]').prop("disabled", false);
    }
  }

  handleOrderStatusChange();

  $("#order_status").trigger("change");
  
  $('.statusAdd').on('click', function() {
    var oid = $('#orderId').val();
    var status = $('#order_status').val();
    var remark = $('#remark').val();
    $.ajax({
      url: adminAjaxURL,
      type: 'POST',
      data: {
        action: 'add_new_ordertrk',
        oid: oid,
        status: status,
        remark: remark
      },
      success: function(response) {
        $('#updateStatus').modal('hide');
        get_otracking_history(oid);
      }
    });
  });

  function get_otracking_history(id) {
    $.ajax({
      url: adminAjaxURL,
      type: 'POST',
      data: {
        action: 'get_otracking_history',
        oid: id
      },
      success: function(response) {
        $("#trackHistory").html(response);
      }
    });
  }
  
  // Function to load content via AJAX and populate modal body
  $("#openModalBtn").click(function() {
    $.ajax({
      url: "<?php echo SITEURL.'track-order?oid='.$id; ?>", // PHP script to load content
      success: function(response) {
        $(".modal-body").html(response);
      }
    });
  });

  // Function to remove modal content on modal close
  $("#trackModal").on("hidden.bs.modal", function() {
    $(".modal-body").empty();
  });

});
</script>