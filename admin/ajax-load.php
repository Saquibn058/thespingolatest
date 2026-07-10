<script src="https://www.thespingo.com/assets/adminstyle/js/admin.js"></script>
<?php
include_once('include/function.php');

if($_POST['action'] == 'get_subcategory_list') {
    $user_data = $obj->sis_query_args("SELECT * FROM `productsubcategory` WHERE categoryid='".$_POST['cat_id']."'");
    if($user_data &&  $user_data->num_rows > 0) {
        while($row = $user_data->fetch_assoc()) {
            echo '<option value="'.$row['id'].'">'.$row['subcategoryname'].'</option>';
        }
    } else {
        echo '<option value="0"></option>';
    }
}

if($_POST['action'] == 'get_location_list') {
    $user_data = $obj->sis_query_args("SELECT * FROM `location` WHERE cityid='".$_POST['city_id']."'");
    if($user_data &&  $user_data->num_rows > 0) {
        while($row = $user_data->fetch_assoc()) {
            echo '<option value="'.$row['id'].'">'.$row['locationname'].'</option>';
        }
    } else {
        echo '<option value="0"></option>';
    }
}

if (isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $id = intval($_POST['id']);
    $status = ($_POST['status'] === 'active') ? 'active' : 'inactive';

    $update_data = array('status' => $status);

    // Make sure this function signature is correct for your system
    $update_result = $obj->sis_update_datadir($update_data, 'review', $id);

    if ($update_result && isset($update_result['status']) && $update_result['status'] === 'success') {
        echo "Status updated to $status";
    } else {
        echo "Failed to update status";
    }
}
// $update_data = array(
//     'status' => $status,
// );
// $product_insert = $obj->sis_update_datadir($update_data, 'review', $id);

if($_POST['action'] == 'addVar') {
    
    $fields = array(
        array(
            'label' => 'Product Image',
            'id' => 'product_image',
            'type' => 'image',
            'required' => 'required',
            'default' => ''
        ),
        array(
            'label' => 'Product Gallery',
            'id' => 'product_gallery',
            'type' => 'multiimage',
        ),
        array(
            'label' => 'SKU',
            'id' => 'product_sku',
            'type' => 'text',
            'required' => 'required'
        ),
        array(
            'label' => 'Product Price',
            'id' => 'product_price',
            'type' => 'number',
            'required' => 'required'
        ),
        array(
            'label' => 'Product Sale price',
            'id' => 'product_sale_price',
            'type' => 'number',
            'required' => 'required'
        ),
        array(
            'label' => 'Total Stock',
            'id' => 'product_stock',
            'type' => 'text',
            'required' => 'required',
            'default' => '5'
        ),
        array(
            'label' => 'Weight in gram',
            'id' => 'product_weight',
            'type' => 'text',
            'required' => 'required',
            'default' => '1 Kg'
        )
    );
    ?>
    <form accept-charset="utf-8" method="POST" action="admin-action.php">
        <div class="card">
            <div class="card-body form-horizontal">
                <input type="hidden" name="type" value='<?php echo serialize($pageinfo); ?>' />
                <?php $obj->sis_print_setting( $fields, $alldata ); ?>
            </div>
        </div>
    </form>
    <?php
}

// if ($_POST['action'] == 'user_list') {
//     $query = "SELECT id, name FROM `user`";
//     if (!empty($_POST['query'])) {
//         $query .= " WHERE name LIKE '%" . $_POST['query'] . "%'";
//     }
//     $result = $obj->sis_query_args($query);
//     if ($result && $result->num_rows > 0) {
//         while ($row = $result->fetch_assoc()) {
//             echo '<option value="' . htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') . '">' . $row['name'] . '</option>';
//         }
//     } else {
//         echo '<option value="" disabled>No users found</option>';
//     }
// }

if ($_POST['action'] == 'user_list') {
    $query = "SELECT id, name FROM `user`";

    // If a search query is provided, filter the results
    if (!empty($_POST['query'])) {
        $query .= " WHERE name LIKE '%" . $_POST['query'] . "%'";
    }

    $result = $obj->sis_query_args($query);

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            // Populate datalist options dynamically
            echo '<option value="' . htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') . '</option>';
        }
    } else {
        echo '<option value="" disabled>No users found</option>';
    }
    exit();
}

if ($_POST['action'] == 'user_info') {
    $user_data = $obj->sis_query("SELECT * FROM `user` WHERE name='" . $_POST['umail'] . "'");
    if (isset($user_data['id'])) {
        echo '<table class="table"><p class="mb-1">User Info</p><tbody>';
        echo '<tr><td>Name</td><td>' . htmlspecialchars($user_data['name']) . '</td></tr>';
        echo '<tr><td>Phone</td><td>' . htmlspecialchars($user_data['phone']) . '</td></tr>';
        echo '<tr><td>Email</td><td>' . htmlspecialchars($user_data['email']) . '</td></tr>';

        // Check if address is empty
        if (empty($user_data['localaddr'])) {
            echo '<tr><td>Address</td><td><input type="text" name="localaddr" placeholder="Add Address" class="form-control" required></td></tr>';
        } else {
            echo '<tr><td>Address</td><td>' . htmlspecialchars($user_data['localaddr']) . '</td></tr>';
            echo '<input type="hidden" name="localaddr" value="' . htmlspecialchars($user_data['localaddr']) . '" required>';
        }

        echo '</tbody></table>';
        echo '<input type="hidden" name="uid" value="' . htmlspecialchars($user_data['id']) . '" required>';
    } else {
        // Default user info for missing user
        echo '<table class="table" style="color: #e7e7e7;"><p class="mb-1">User Info</p><tbody>';
        // echo '<tr><td>Name</td><td>User Full Name</td></tr>';
        // echo '<tr><td>Phone</td><td>+91-0000000000</td></tr>';
        // echo '<tr><td>Email</td><td>user@example.com</td></tr>';
        echo '<tr><td>User Info not found!</td></tr>';
        echo '</tbody></table>';
    }
}


if($_POST['action'] == 'product_list') {
    $pro_data = $obj->sis_query_args("SELECT id, product_title FROM `product` WHERE product_title LIKE '%%".$_POST['query']."%%'");
    if($pro_data &&  $pro_data->num_rows > 0) {
        while($row = $pro_data->fetch_assoc()) {
            echo '<option value="'.$row['id'] .','. $row['product_title'].'">'.$row['product_title'].'</option>';
        }
    }
}

// if($_POST['action'] == 'product_info') {
//     $pid = explode(',', $_POST['name']);
//     $p_data = $obj->sis_query("SELECT * FROM `product` WHERE id='".$pid['0']."'");
//     if(isset($p_data['id'])) {
//         echo '<tr class="item">';
//         echo '<th scope="row" onclick="return this.parentNode.remove();"><span class="rmvproduct"><i class="bi bi-trash"></i></span></th>';
//         echo '<td>'.$p_data['product_title'].'</td>';
//         echo '<td class="stl">'.$p_data['product_sale_price'].'</td>';
//         echo '<td>'.$_POST['qty'].'</td>
//                 <input type="hidden" name="product['.$p_data['id'].']" value="'.$_POST['qty'].'">';
//         echo '<td class="text-end ttl">'.($_POST['qty']*$p_data['product_sale_price']).'</td>';
//         echo '</tr>';
//     }
// }


if($_POST['action'] == 'add_new_ordertrk') {
    $oid = $_POST['oid'];
    $status = $_POST['status'];
    $remark = stz_en($_POST['remark']);
    $obj->sis_query("INSERT INTO `ordertrackhistory` (`id`, `orderId`, `status`, `remark`, `postingDate`) VALUES (NULL, '{$oid}', '{$status}', '{$remark}', CURRENT_TIMESTAMP)");
    $umail = $obj->sis_query("SELECT orders.id, user.email FROM `orders` LEFT JOIN user ON user.id = orders.uid WHERE orders.id = '".$oid."'");
    $sendmail = sis_send_mail($umail['email'], 'Regarding Ecommercehub Enterprise Order #'.$oid.' '.$status, $remark);
    echo $sendmail;
}

if($_POST['action'] == 'get_otracking_history') {
    $oid = $_POST['oid'];
    $trackingdta = $obj->sis_query_args("SELECT * FROM `ordertrackhistory` WHERE orderId='{$oid}'");
    if($trackingdta) {
        while($row = $trackingdta->fetch_assoc()) {
            echo '<strong>Status</strong>: '.$row['status'].'<br />';
            echo stz_de($row['remark']).'<br />';
            echo '<small style="font-size: 11px;color: #ccc;">On '.$row['postingDate'].'</small><hr />';
        }
    } else {
        echo 'No status found;';
    }
}


if (isset($_POST['action'])) {

    // Handle searching products
    if ($_POST['action'] == 'search_products' && isset($_POST['aspfilter'])) {
        $booking_type = htmlspecialchars($_POST['booking_type'] ?? '');
        $dist_kms = htmlspecialchars($_POST['dist_kms'] ?? '');
        $pick_up_date = htmlspecialchars($_POST['pick_up_date'] ?? '');
        $pick_up_time = htmlspecialchars($_POST['pick_up_time'] ?? '');
        $drop_off_date = htmlspecialchars($_POST['drop_off_date'] ?? '');
        $drop_off_time = htmlspecialchars($_POST['drop_off_time'] ?? '');

        $_SESSION['filter'] = [
            'booking_type' => $booking_type,
            'dist_kms' => $dist_kms,
            'pick_up_date' => $pick_up_date,
            'pick_up_time' => $pick_up_time,
            'drop_off_date' => $drop_off_date,
            'drop_off_time' => $drop_off_time,
        ];
        // print_r($_SESSION['filter']);
        $filt = [];
        if (!empty($booking_type)) {
            $filt[] = "pv.var_booking_type = '" . $booking_type . "' AND pv.variation_status = 'active' AND prdct.product_status = 'active'";
        }
        if (!empty($dist_kms)) {
            $filt[] = "(pv.var_kms_limit = '" . $dist_kms . "' OR prdct.kms_limit = '" . $dist_kms . "')";
        }

        $filt_query = !empty($filt) ? " WHERE " . implode(" AND ", $filt) : "";

        $query = "SELECT prdct.*, pv.* FROM product prdct LEFT JOIN productvariation pv ON prdct.id = pv.var_pid $filt_query ORDER BY pv.var_sale_price ASC";
        $getData = $obj->sis_query_args($query);

        if ($getData) {
            while ($row = $getData->fetch_assoc()) {
               
                $pstatus = '';
                $pvarstatus='';
                $pvarstatus='';
                $disabled='';
                $class = '';
                $status = $row['product_status'];
                $pvarstatus = $row['variation_status'];
                if ($status == 'active' && $pvarstatus == 'active') {
                    $pstatus = 'Available at';
                }
                else{
                    $pstatus = 'Sold';
                    $class = 'text-danger';
                    $disabled = 'disabled';
                }
        
                // Initialize variables with default values
                $additional_plan = 0;
                $extraCharge = 0;
                $total_Amt = 0;
                $days = 0;
                $remaining_hours = 0;
                $totalKms = 0;
                $original_price = isset($row['var_price']) && is_numeric($row['var_price']) ? (float)$row['var_price'] : 0;
                $TotalOriginalPrice = $original_price;
                // Check the booking type: 'daily', 'weekly', or 'monthly'
                if (isset($_SESSION['filter']['booking_type'])) {
                    $booking_type = $_SESSION['filter']['booking_type'];
                
                    // Validate and sanitize inputs for datetime
                    if (!isset($pick_up_date, $pick_up_time, $drop_off_date, $drop_off_time)) {
                        echo "Error: Missing date/time variables.<br>";
                        continue;
                    }
                
                    // Calculate the pick-up and drop-off timestamps
                    $pick_up_datetime = strtotime($pick_up_date . ' ' . $pick_up_time);
                    $drop_off_datetime = strtotime($drop_off_date . ' ' . $drop_off_time);
                
                    if (!$pick_up_datetime || !$drop_off_datetime) {
                        echo "Invalid datetime format.<br>";
                        continue;
                    }
                
                    // Calculate total duration in hours, days, and remaining hours
                    $total_duration_hours = ($drop_off_datetime - $pick_up_datetime) / 3600;
                    $total_duration_days = floor($total_duration_hours / 24);
                    $remaining_hours = fmod($total_duration_hours, 24);
                
                    // Initialize variables for pricing and distances
                    $additional_Amt = isset($row['12HRPlan']) && is_numeric($row['12HRPlan']) ? (float)$row['12HRPlan'] : 0;
                    $daily_additional_Amt = isset($row['dailyPlanprice']) && is_numeric($row['dailyPlanprice']) ? (float)$row['dailyPlanprice'] : 0;
                    $weekly_additional_Amt = isset($row['weeklyPlanprice']) && is_numeric($row['weeklyPlanprice']) ? (float)$row['weeklyPlanprice'] : 0;
                    $base_price = isset($row['var_sale_price']) && is_numeric($row['var_sale_price']) ? (float)$row['var_sale_price'] : 0;
                    $kms_limit = isset($row['var_kms_limit']) && is_numeric($row['var_kms_limit']) ? (float)$row['var_kms_limit'] : (isset($row['kms_limit']) && is_numeric($row['kms_limit']) ? (float)$row['kms_limit'] : 0);
                
                    $weeks = 0;
                    $months = 0;
                    $remaining_days = 0;
                    $remainkms = 0;
                    $totalOriginal_price = 0;
                    // Booking type-specific logicif 
                    if($booking_type === 'daily') {
                        // Logic for 'daily' booking type
                        if ($remaining_hours > 0 && $remaining_hours <= 12) {
                            $total_Amt += $additional_Amt; // Add half-day charge
                            $remainkms += 80; // Extra 80 km for half-day
                        } elseif ($remaining_hours > 12) {
                            $total_duration_days += 1; // Add an extra day for >12 hours
                        }
                
                        $total_Amt += $total_duration_days * $base_price;
                        $totalKms = $total_duration_days * $kms_limit + ($remainkms);
                        $totalOriginal_price = $original_price * (float)$total_duration_days;
                    } elseif ($booking_type === 'weekly') {
                        // Logic for 'weekly' booking type
                        $weeks = floor($total_duration_days / 7);
                        $remaining_days = $total_duration_days % 7;
                
                
                        // Add extra charge for remaining hours
                        if ($remaining_hours > 0 && $remaining_hours <= 12) {
                            $total_Amt += $additional_Amt; // Half-day charge
                            $remainkms += 80;
                        } elseif ($remaining_hours > 12) {
                            $total_Amt += (+ $daily_additional_Amt); // Full-day charge
                            $remainkms += 120;
                        }
                
                        // Calculate weekly and remaining daily charges
                        $total_Amt += ($weeks * ($base_price)) + ($remaining_days * ($daily_additional_Amt));
                        
                        $totalKms = ($weeks * $kms_limit) + ($remaining_days * 120) + ($remainkms);
                        $weekprice = $original_price * (float)$weeks + ($daily_additional_Amt * $remaining_days) + ($additional_Amt) ;
                        $totalOriginal_price = (float)$weekprice;
                    
                    } elseif ($booking_type === 'monthly') {
                        // Logic for 'monthly' booking type
                        $months = floor($total_duration_days / 30);
                        $remaining_days = $total_duration_days % 30;
                
                        // Split remaining days into weeks and extra days
                        $weeks = floor($remaining_days / 7);
                        $extra_days = $remaining_days % 7;
                
                        // Add extra charge for remaining hours
                        if ($remaining_hours > 0 && $remaining_hours <= 12) {
                            $total_Amt += $additional_Amt; // Half-day charge
                            $remainkms += 80; // Extra 80 km for half-day
                        } elseif ($remaining_hours > 12) {
                            $total_Amt += ($daily_additional_Amt); // Full Day Charge
                            $remainkms += 120; // Extra 120 km for Full-day
                        }
                        
                        // Calculate monthly, weekly, and extra daily charges
                        $total_Amt += ($months * (float)($base_price)) + ($weeks * ($weekly_additional_Amt)) + ($extra_days * ($daily_additional_Amt));
                        $totalKms = ($months * $kms_limit) + ($weeks  * 700) + ($extra_days * 120) + ($remainkms);
                        
                        $weekprice = $original_price * (float)$months + ($weeks * $weekly_additional_Amt ) + ($daily_additional_Amt * $remaining_days) + ($additional_Amt) ;
                        $totalOriginal_price = (float)$weekprice;
                        
                        // echo 'Total Pr '.$total_Amt.'<br>';
                        // echo 'Total Km '.$totalKms.'<br>';
                        // echo 'Total Months '.$months.'<br>';
                        // echo 'Total week '.$weeks.'<br>';
                        // echo 'Days ' .$extra_days.'<br>';
                        // echo 'Hour ' .$remaining_hours.'<br>';
                        
                        // echo 'Base price ' .$base_price.'<br>';
                        // echo 'original Price'. $totalOriginal_price. '<br>';
                    }
                    elseif($booking_type === '12_hour'){
                        $total_Amt = $base_price;
                        $totalKms = $kms_limit;
                        $totalOriginal_price = $original_price;
                    }
                    $total_price = $total_Amt;
                    $totalDistances = $totalKms;
                    $discount_price = $original_price - $base_price;
                    $offer_text = ($discount_price > 0) ? '<span class="price_off bg-primary text-white p-3">-' . round($discount_price / $original_price * 100) . '%</span>' : '';
                    $final_discount_price = $base_price - $discount_price;
                // Output the calculated results
                }
                // Display product
                // echo $booking_type; exit();
                echo '
                    <div class="col-md-4 col-12 item" data-id="' . htmlspecialchars($row['id']) . '">
                        <div class="product card">
                            <div class="image-area">
                                <div class="py-2 text-center p-title">' . htmlspecialchars($row['product_title']) . '</div>
                                <img src="' . htmlspecialchars($row['product_image']) . '" class="img-main" alt="Product Image">
                            </div>
                            <div class="border-top px-3">
                                <div class="row g-0 p-2">
                                    <div class="col-md-12 text-center" style="border-top: 4px solid #f2f2f2;">
                                        <span class="'.$class.'">' . $pstatus . '</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 col-lg-12 col-12 text-center">
                                <p class="product_price text-center">' . $obj->sis_currency($total_price) . ' </p>
                                <p class="original_product_price text-center d-none">' . $obj->sis_currency($totalOriginal_price) . ' </p>
                            <p class="product_distance text-center"><span>' . $totalDistances . ' km Included</span></p>
                            </div>
                            <button class="btn btn-primary productAdd w-100">Add</button>
                        </div>
                    </div>
                ';
            }
        } else {
            echo '<div class="text-center text-danger">No products found.</div>';
        }

    }
}
?>

<script>
    $(document).ready(function() {
        // Event listener for adding product
        $('#product-list').off('click', '.productAdd').on('click', '.productAdd', function(e) {
            e.preventDefault();
            
            // Get product details
            var productId = $(this).closest('.item').data('id');
            var productTitle = $(this).closest('.item').find('.p-title').text();
            var productPrice = parseInt($(this).closest('.item').find('.product_price').text().replace(/[^\d]/g, ''), 10);
            var ori_productPrice = parseInt($(this).closest('.item').find('.original_product_price').text().replace(/[^\d]/g, ''), 10);
            var productDistances = $(this).closest('.item').find('.product_distance').text();

            if (isNaN(productPrice)) {
                alert('Invalid price value!');
                return; 
            }

            // Check if the product is already in the list
            var existingRow = $('.productList').find('tr[data-id="' + productId + '"]');
            
            if (existingRow.length > 0) {
                // If product is already added, update the quantity
                var currentQty = parseInt(existingRow.find('.product-qty').text());
                var newQty = currentQty + 1;
                existingRow.find('.product-qty').text(newQty);
                existingRow.find('.product-total').text('₹' + (newQty * productPrice).toFixed(2));

                // Update the hidden input value
                existingRow.find('input[name="product[' + productId + ']"]').val(newQty);
            } else {
                // If product is not in the list, add it with quantity 1
                var newRow = `
                    <tr data-id="${productId}">
                        <td><span class="rmvproduct"><i class="bi bi-trash"></i></span></td>
                        <td>${productTitle}</td>
                        <td class="product-price">₹${productPrice.toFixed(2)}</td>
                        <td class="product-price">${productDistances}</td>
                        <td class="product-qty">1</td>
                        <input type="hidden" name="product[${productId}]" value="1">
                        <input type="hidden" name="price" value="${ori_productPrice.toFixed(2)}">
                        <input type="hidden" name="sale_price" value="${productPrice.toFixed(2)}">
                        <td class="text-end product-total">₹${productPrice.toFixed(2)}</td>
                    </tr>
                `;
                $('.productList').append(newRow);
                 $('#addProduct').modal('hide');
            }

            // Update the invoice totals
            updateInvoiceTotals();
        });

        // Event listener for removing a product
        $(document).on('click', '.rmvproduct', function() {
            var productRow = $(this).closest('tr');
            productRow.remove();

            // Update the invoice totals after removal
            updateInvoiceTotals();
        });

        // Function to calculate and update the totals
        function updateInvoiceTotals() {
            var subtotal = 0;
            var totalDiscount = 0;
            var totalOffer = 0;
            var total = 0;

            // Loop through each product and calculate totals
            $('.productList tr').each(function() {
                var price = parseFloat($(this).find('.product-price').text().replace(/[^\d.-]/g, ''));
                var qty = parseInt($(this).find('.product-qty').text());
                var totalPrice = price * qty;

                // Check for valid price and quantity before performing calculations
                if (!isNaN(price) && !isNaN(qty)) {
                    subtotal += totalPrice;
                    $(this).find('.product-total').text('₹' + totalPrice.toFixed(2));
                }
            });

            // Assuming you have logic for discounts and offers (for simplicity, using 0 for now)
            totalDiscount = 0;
            totalOffer = 0;
            total = subtotal - totalDiscount - totalOffer;

            // Update the table with the new values
            $('.invsubtotal').text('₹' + subtotal.toFixed(2));
            $('.invyousave').text('₹' + totalDiscount.toFixed(2));
            $('.invoffer').text('₹' + totalOffer.toFixed(2));
            $('.invtotal').text('₹' + total.toFixed(2));
        }
    });
</script>

