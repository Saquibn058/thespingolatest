
<div class="container">
    <?php if (isset($_SESSION['action_msg'])) { 
        echo $_SESSION['action_msg']; 
        unset($_SESSION['action_msg']); 
    } ?>

    <form accept-charset="utf-8" method="POST" action="admin-action.php">
        <input type="hidden" name="type" value="<?php echo $pageinfo['type']; ?>" />
        <input type="hidden" id="hidden_booking_type" name="booking_type" value="">
        <input type="hidden" id="hidden_dist_kms" name="dist_kms" value="">
        <input type="hidden" id="hidden_pick_up_date" name="pick_up_date" value="">
        <input type="hidden" id="hidden_pick_up_time" name="pick_up_time" value="">
        <input type="hidden" id="hidden_drop_off_date" name="drop_off_date" value="">
        <input type="hidden" id="hidden_drop_off_time" name="drop_off_time" value="">
        
        <div class="row">
            <div class="col-md-12">
                <h2>Add New <?php echo $pageinfo['type']; ?></h2>
                <a href="<?php echo $pageinfo['file']; ?>?action=add_new_user" class="btn btn-sm btn-outline-primary float-end" style="margin-top: -45px !important;">
                    <i class="bi bi-person-add"></i> Add New User
                </a>
            </div>

            <div class="col-md-9">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="formFileSm" class="form-label">Status:</label>
                                    <select class="form-select form-control form-control-sm" id="souhoihi" name="order_status">
                                        <option value="Pending Payment">Pending Payment</option>
                                        <option value="Processing">Processing</option>
                                        <option value="On Hold">On Hold</option>
                                        <option value="Prtially Paid">Partially Paid</option>
                                        <option value="Completed">Completed</option>
                                        <option value="Cancelled">Cancelled</option>
                                        <option value="Refunded">Refunded</option>
                                        <option value="Failed">Failed</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="userDataList" class="form-label">User:</label>
                                    <input 
                                        class="form-control user-search" 
                                        list="userlistOptions" 
                                        id="userDataList" 
                                        name="userinfo" 
                                        placeholder="Search user..."
                                        autocomplete="off"
                                     required>
                                    <datalist id="userlistOptions"></datalist>
                                </div>
                                <div class="border-top pt-3" style="margin-top: 36px;">
                                    <label for="userDataList" class="form-label">Add on price:</label>
                                    <input class="form-control " type="number" id="add_on_price" name="add_on_price">
                                </div>
                                <div class="" style="">
                                    <label for="userDataList" class="form-label">Discount Price:</label>
                                    <input class="form-control " type="number" id="disc_price" name="disc_price">
                                </div>
                            </div>

                            <div class="col-md-9">
                                <div class="userInfo">
                                    <table class="table" style="color: #e7e7e7;">
                                        <p class="mb-1">User Info</p>
                                        <tbody>
                                            <tr>
                                                <th scope="row">Name</th>
                                                <td>User Full Name</td>
                                            </tr>
                                            <tr>
                                                <th scope="row">Phone</th>
                                                <td>+91-0000000000</td>
                                            </tr>
                                            <tr>
                                                <th scope="row">Email</th>
                                                <td>user#example.com</td>
                                            </tr>
                                            <tr>
                                                <th scope="row">Address</th>
                                                <td>User Address</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <input type="hidden" name="uid" required>
                                </div>
                                
                                <div class="">
                                    <label for="userDataList" class="form-label ps-2">Add on price statement:</label>
                                    <input class="form-control ps-3" type="text" id="add_on_price_txt" name="add_on_price_txt">
                                </div>
                                <div class="">
                                    <label for="userDataList" class="form-label ps-2">Discount price statement:</label>
                                    <input class="form-control ps-3" type="text" id="disc_price_txt" name="disc_price_txt">
                                </div>
                                <div class="">
                                    <label for="destination" class="form-label ps-2">Destination :</label>
                                    <input class="form-control ps-3" type="text" id="destination" name="destination">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col"></th>
                                    <th scope="col">Item</th>
                                    <th scope="col">Cost</th>
                                    <th scope="col">Distances</th>
                                    <th scope="col">Qty</th>
                                    <th scope="col" class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody class="productList">
                                <!-- Product rows will be dynamically added here -->
                            </tbody>
                        </table>
                    
                        <div class="row justify-content-center align-items-center g-2">
                            <div class="col-md-8"></div>
                            <div class="col-md-4">
                                <table class="table text-end">
                                    <tbody>
                                        <tr>
                                            <th>Subtotal:</th>
                                            <td class="invsubtotal">00.00</td>
                                        </tr>
                                        <tr>
                                            <th>You Save:</th>
                                            <td class="invyousave">00.00</td>
                                        </tr>
                                        <tr>
                                            <th>Offer:</th>
                                            <td class="invoffer">00.00</td>
                                        </tr>
                                        <tr>
                                            <th>Order Total:</th>
                                            <td class="invtotal">00.00</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="button" class="btn btn-outline-dark addProduct" data-bs-toggle="modal" data-bs-target="#addProduct">Add Item</button>
                        <!--<button type="button" class="btn btn-secondary" onclick="recalculate()">Recalculate</button>-->
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card p-2">
                    <input type="submit" name="submit" value="Add Order" class="btn btn-primary">
                </div>
            </div>
        </div>
    </form>

    <div id="imageUpdater"></div>
    
    <style>
        .modelstyle{
            display: flex;
        }
        .mwidth{
            width: 50%;
        }
        @media (max-width: 668px){
            .modelstyle{ display: inline !important; }
            /*.archit{ width: 200px !important; }*/
            .ml{ margin-left: 10px !important; }
            .mwidth{ width: 100% !important; }
        }
    </style>
    <!-- The Modal -->
    <div class="modal" id="addProduct">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Add Product</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
    
                <div class="modal-body">
                    <form id="productSearchForm" method="POST">
                        <div class="modelstyle mb-3">
                            <div class="mwidth">
                                <label for="userDataList" class="form-label">Picking Up:</label>
                                <div class="d-flex">
                                    <input class="form-control archit" type="date" id="pick_up_date" name="pick_up_date" required>
                                    <!--<input class="form-control ms-1" type="time" id="pick_up_time" name="pick_up_time">-->
                                    <select id="pick_up_time" name="pick_up_time" class="form-control ml archit" required>
                                        <option value="">Select Time</option>
                                        <?php 
                                            $times = $obj->Get_time();
                                            foreach($times as $key => $value) {
                                                // $selected = isset($filter['pick_up_time']) && $filter['pick_up_time'] == $key ? 'selected' : '';
                                                echo "<option value='$value'>$value</option>";
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div class="mwidth">
                                <label for="userDataList" class="form-label">Dropping Off:</label>
                                <div class="d-flex">
                                    <input class="form-control archit" type="date" id="drop_off_date" name="drop_off_date" required>
                                    <!--<input class="form-control ms-1" type="time" id="drop_off_time" name="drop_off_time">-->
                                    <select id="drop_off_time" name="drop_off_time" class="form-control ml archit" required>
                                        <option value="">Select Time</option>
                                        <?php 
                                        $times = $obj->Get_time();
                                        foreach($times as $key => $value) {
                                            // $selected = isset($filter['drop_off_time']) && $filter['drop_off_time'] == $key ? 'selected' : '';
                                            echo "<option value='$value'>$value</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex mb-3">
                            <div class="w-50">
                                <label for="booking_type">Book at:</label>
                                <select id="booking_type" name="booking_type" class="form-control" required>
                                    <?php
                                        // PHP: Populate booking type dropdown
                                        $bookat = $obj->sis_get_booktime();
                                        foreach ($bookat as $key => $value) {
                                            $selected = ($key === '12_hour') ? 'selected' : ''; // Set default value
                                            echo "<option value='$key' $selected>$value</option>";
                                        }
                                    ?>
                                </select>
                            </div>
                            <div class="w-50 ms-1">
                                <label for="dist_kms">Distance:</label>
                                <select id="dist_kms" name="dist_kms" class="form-control" required>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="btn royalbtn w-100">Search Now</button>
                    </form>
                    <div id="product-list" class="row py-4">
                        <!-- Products will be displayed here dynamically -->
                    </div>
                </div>
    
                <div class="modal-footer">
                    <span class="btn btn-secondary" data-bs-dismiss="modal">Close</span>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        $(document).ready(function() {
            // Populate hidden fields with default values on page load
            $('#hidden_booking_type').val($('#booking_type').val());
            $('#hidden_dist_kms').val($('#dist_kms').val());
            $('#hidden_pick_up_date').val($('#pick_up_date').val());
            $('#hidden_pick_up_time').val($('#pick_up_time').val());
            $('#hidden_drop_off_date').val($('#drop_off_date').val());
            $('#hidden_drop_off_time').val($('#drop_off_time').val());
        
            // Update hidden fields when the user changes booking_type or dist_kms
            $('#booking_type, #dist_kms, #pick_up_date, #pick_up_time, #drop_off_date, #drop_off_time').on('change', function() {
                $('#hidden_booking_type').val($('#booking_type').val());
                $('#hidden_dist_kms').val($('#dist_kms').val());
                $('#hidden_pick_up_date').val($('#pick_up_date').val());
                $('#hidden_pick_up_time').val($('#pick_up_time').val());
                $('#hidden_drop_off_date').val($('#drop_off_date').val());
                $('#hidden_drop_off_time').val($('#drop_off_time').val());
            });
        });
    
        document.addEventListener("DOMContentLoaded", function () {
            const userInput = document.getElementById("userDataList");
            const userList = document.getElementById("userlistOptions");
        
            // Function to fetch user list (with or without search query)
            function fetchUserList(query = "") {
                const xhr = new XMLHttpRequest();
                xhr.open("POST", "ajax-load.php", true);
                xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        
                xhr.onload = function () {
                    if (this.status === 200) {
                        userList.innerHTML = this.responseText;
                    } else {
                        userList.innerHTML = '<option value="" disabled>Error loading users</option>';
                    }
                };
        
                xhr.send("action=user_list&query=" + encodeURIComponent(query));
            }
        
            // Fetch all users by default on page load
            fetchUserList();
        
            // Event listener for input focus (single click)
            userInput.addEventListener("focus", function () {
                fetchUserList(); // Show all users when the input is clicked (focused)
            });
        
            // Event listener for input changes
            userInput.addEventListener("input", function () {
                const query = userInput.value.trim();
                fetchUserList(query); // Fetch users based on input
            });
        });
    // -------------------------------
       $(document).ready(function() {
            // Update hidden fields when the user changes booking_type or dist_kms
            $('#booking_type,pick_up_date,pick_up_time, drop_off_date, drop_off_time, #dist_kms').on('change', function() {
                $('#hidden_booking_type').val($('#booking_type').val());
                $('#hidden_dist_kms').val($('#dist_kms').val());
                $('#hidden_pick_up_date').val($('#pick_up_date').val());
                $('#hidden_pick_up_time').val($('#pick_up_time').val());
                $('#hidden_drop_off_date').val($('#drop_off_date').val());
                $('#hidden_drop_off_time').val($('#drop_off_time').val());
            });
        
            // When the form is submitted
            $('#productSearchForm').on('submit', function(e) {
                e.preventDefault(); // Prevent the form from submitting normally
        
                // Collect form data, including values of all form elements
                var formData = {
                    action: 'search_products',  // Action parameter for PHP to identify request type
                    aspfilter: true,
                    booking_type: $('#booking_type').val(),
                    dist_kms: $('#dist_kms').val(),
                    pick_up_date: $('#pick_up_date').val(),
                    pick_up_time: $('#pick_up_time').val(),
                    drop_off_date: $('#drop_off_date').val(),
                    drop_off_time: $('#drop_off_time').val(),
                };
        
                // Show loading spinner (optional)
                $('#product-list').html('<div class="text-center">Loading...</div>');
        
                // Make an AJAX request to search products
                $.ajax({
                    url: 'ajax-load.php', // Adjust to your PHP file that processes the search
                    method: 'POST',
                    data: formData,  // Send form data
                    success: function(response) {
                        // Replace the current product list with the filtered results
                        $('#product-list').html(response);
                    },
                    error: function() {
                        // Handle AJAX error
                        $('#product-list').html('<div class="text-center text-danger">Error loading products.</div>');
                    }
                });
            });
        });
        
        
        
     // Define distance options based on booking types
    const distanceOptions = {
        '12_hour': [80, 120, 150, 200, 250, 300],
        'daily': [120, 150, 200, 250, 300],
        'weekly': [700],
        'monthly': [2000]
    };

    // References to the dropdowns
    const bookingTypeSelect = document.getElementById('booking_type');
    const distanceSelect = document.getElementById('dist_kms');

    // Function to update distance options dynamically
    function updateDistanceOptions() {
        const selectedType = bookingTypeSelect.value;

        // Reset distance options
        distanceSelect.innerHTML = '';

        // Add options based on selected booking type
        if (distanceOptions[selectedType]) {
            distanceOptions[selectedType].forEach((distance, index) => {
                const option = document.createElement('option');
                option.value = distance;
                option.textContent = `${distance} Km`;
                if (index === 0) option.selected = true; // Set the first option as selected
                distanceSelect.appendChild(option);
            });
        }
    }

    // Populate initial options for '12_hour' on page load
    document.addEventListener('DOMContentLoaded', () => {
        updateDistanceOptions(); // Automatically populate distances for the default booking type
    });

    // Attach event listener to booking type dropdown
    bookingTypeSelect.addEventListener('change', updateDistanceOptions);
    
    </script>

</div>

