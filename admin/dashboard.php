<?php
include_once('include/head.php');

if ($obj->sis_check_adminauth() == 'success') {

    $total_orders = $obj->dab->getSingleRow("SELECT COUNT(*) AS count_val FROM orders");

    $total_users = $obj->dab->getSingleRow("SELECT COUNT(*) AS count_val FROM user");

    $total_vendors = $obj->dab->getSingleRow("SELECT COUNT(*) AS count_val FROM vendor");

    $pending_vendor_approvals = $obj->dab->getSingleRow("SELECT COUNT(*) AS count_val FROM vendor WHERE status = 'pending'");
    $pending_product_approvals = $obj->dab->getMultipleRows("SELECT COUNT(*) AS count_val FROM product WHERE product_status = 'pending'");

    $recent_orders = $obj->dab->getMultipleRows("
    SELECT o.order_id, CONCAT(u.name) as user_name, o.order_status 
    FROM orders AS o 
    LEFT JOIN user AS u ON u.id = o.uid 
    ORDER BY o.id DESC 
    LIMIT 3
");

    $latest_requests = $obj->dab->getMultipleRows("
    SELECT CONCAT(u.name) as request, CONCAT(u.name) as user, r.destination 
    FROM orders AS r 
    LEFT JOIN user AS u ON u.id = r.uid 
    ORDER BY r.id DESC 
    LIMIT 3
");
    $latest_product = $obj->dab->getMultipleRows("
    SELECT 
        p.product_title AS request,
        p.product_status,
        v.name AS name
    FROM product AS p
    LEFT JOIN vendor AS v ON v.id = p.host_name
    WHERE p.product_status = 'pending'
    ORDER BY p.id DESC
    LIMIT 10
");


    $vendor_list = $obj->dab->getMultipleRows("
    SELECT name, phone, status 
    FROM vendor 
    ORDER BY id DESC 
    LIMIT 3
");

    $dashboardData = [
        'total_orders' => $total_orders['count_val'],
        'total_users' => $total_users['count_val'],
        'total_vendors' => $total_vendors['count_val'],
        'pending_vendor_approvals' => $pending_vendor_approvals['count_val'],
        // 'pending_product_approvals' => $pending_product_approvals['count_val'],

        'recent_orders' => array_map(function ($order) {
            return [
                // 'id' => 'ORD' . str_pad($order['id'], 3, '0', STR_PAD_LEFT),
                'id' => $order['order_id'],
                'user' => $order['user_name'],
                'status' => $order['order_status'],
            ];
        }, $recent_orders),

        'vendor_list' => $vendor_list,

        'latest_requests' => $latest_requests,
        'latest_product' => $latest_product,
    ];
?>

    <div class="container-fluid dashboard">
        <div class="header-body">
            <!-- Stats Grid -->
            <div class="row g-4 mb-4">
                <div class="col-sm-6 col-lg-3">
                    <div class="card bg-primary text-white shadow text-center">
                        <a href="https://www.thespingo.com/admin/order.php?action=list_view">
                            <div class="card-body">
                                <i class="bi bi-bag-fill fs-2 mb-2"></i>
                                <h6>Total Orders</h6>
                                <h4><?= $dashboardData['total_orders'] ?></h4>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="card bg-success text-white shadow text-center">
                        <a href="https://www.thespingo.com/admin/user.php?action=list_view">
                            <div class="card-body">
                                <i class="bi bi-people-fill fs-2 mb-2"></i>
                                <h6>Total Users</h6>
                                <h4><?= $dashboardData['total_users'] ?></h4>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="card bg-warning text-dark shadow text-center">
                        <a href="https://www.thespingo.com/admin/vendor.php?action=list_view">
                            <div class="card-body">
                                <i class="bi bi-person-gear fs-2 mb-2"></i>
                                <h6>Total Vendor</h6>
                                <h4><?= $dashboardData['total_vendors'] ?></h4>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="card bg-danger text-white shadow text-center">
                        <a href="https://www.thespingo.com/admin/vendor.php?action=list_view">
                            <div class="card-body">
                                <i class="bi bi-exclamation-circle fs-2 mb-2"></i>
                                <h6>Pending Approvals</h6>
                                <h4><?= $dashboardData['pending_vendor_approvals'] ?></h4>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Orders & Technicians -->
            <div class="row g-4">
                <!-- Recent Orders -->
                <div class="col-lg-6">
                    <div class="card shadow-sm">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0"><i class="bi bi-cart-check-fill me-2"></i>Recent Orders</h5>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Order ID</th>
                                        <th>User</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($dashboardData['recent_orders'] as $order): ?>
                                        <tr>
                                            <td><?= $order['id'] ?></td>
                                            <td><?= $order['user'] ?></td>
                                            <td>
                                                <span class="badge bg-<?= $order['status'] === 'Completed' ? 'success' : ($order['status'] === 'Pending' ? 'warning' : 'danger') ?>">
                                                    <?= $order['status'] ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Technician List -->
                <div class="col-lg-6">
                    <div class="card shadow-sm">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="mb-0"><i class="bi bi-person-lines-fill me-2"></i>Vendor</h5>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-striped mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Name</th>
                                        <th>Phone</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($dashboardData['vendor_list'] as $tech): ?>
                                        <tr>
                                            <td><?= $tech['name'] ?></td>
                                            <td>
                                                <?php
                                                $skillsData = $tech['phone'];
                                                $skills = is_string($skillsData) ? json_decode($skillsData, true) : $skillsData;

                                                if (!empty($skills) && is_array($skills)) {
                                                    foreach ($skills as $skill) {
                                                        $value = is_array($skill) ? $skill['value'] ?? '' : $skill;
                                                        if (!empty($value)) {
                                                            echo '<span class="badge bg-info me-1">' . htmlspecialchars($value) . '</span>';
                                                        }
                                                    }
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-<?= $tech['status'] === 'Approved' ? 'primary' : 'secondary' ?>">
                                                    <?= $tech['status'] ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Latest Requests -->
            <div class="row g-4 mt-4">
                <!-- Technician List -->
                <div class="col-lg-6">
                    <div class="card shadow-sm">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="mb-0"><i class="bi bi-person-lines-fill me-2"></i>Product Pending Approvels</h5>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-striped mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Name</th>
                                        <th>Host Name</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($dashboardData['latest_product'] as $prod): ?>
                                        <tr>
                                            <td><?= $prod['request'] ?></td>
                                            <td>
                                                <?php
                                                $skillsData = $prod['name'];
                                                $skills = is_string($skillsData) ? json_decode($skillsData, true) : $skillsData;

                                                if (!empty($skills) && is_array($skills)) {
                                                    foreach ($skills as $skill) {
                                                        $value = is_array($skill) ? $skill['value'] ?? '' : $skill;
                                                        if (!empty($value)) {
                                                            echo '<span class="badge bg-info me-1">' . htmlspecialchars($value) . '</span>';
                                                        }
                                                    }
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-<?= $prod['product_status'] === 'Approved' ? 'primary' : 'secondary' ?>">
                                                    <?= $prod['product_status'] ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!--<div class="col-12 col-md-6">-->
                <!--    <div class="card shadow-sm">-->
                <!--        <div class="card-header bg-dark text-white">-->
                <!--            <h5 class="mb-0"><i class="bi bi-bell-fill me-2"></i>Latest Service Requests</h5>-->
                <!--        </div>-->
                <!--        <div class="card-body p-0">-->
                <!--            <ul class="list-group list-group-flush">-->
                <!--                <?php foreach ($dashboardData['latest_requests'] as $req): ?>-->
                <!--                    <li class="list-group-item d-flex justify-content-between align-items-center">-->
                <!--                        <div><strong><?= $req['request'] ?></strong> by <?= $req['user'] ?></div>-->
                <!--                        <span class="text-muted"><i class="bi bi-geo-alt-fill"></i> <?= $req['destination'] ?></span>-->
                <!--                    </li>-->
                <!--                <?php endforeach; ?>-->
                <!--            </ul>-->
                <!--        </div>-->
                <!--    </div>-->
                <!--</div>-->
            </div>
        </div>
    </div>

<?php }
include('include/footer.php');
