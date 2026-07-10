<?php
include_once('include/function.php'); // Ensure this contains database connection

// Prevent premature output before headers
ob_start();

if (isset($_GET['period'])) {
    $period = $_GET['period'];
    $filename = "sales_report_$period.csv";

    // Determine date condition based on the requested period
    switch ($period) {
        case 'daily':
            $condition = "DATE(order_time) = CURDATE()";
            break;
        case 'weekly':
            $condition = "YEARWEEK(order_time, 1) = YEARWEEK(CURDATE(), 1)";
            break;
        case 'monthly':
            $condition = "MONTH(order_time) = MONTH(CURDATE()) AND YEAR(order_time) = YEAR(CURDATE())";
            break;
        case 'yearly':
            $condition = "YEAR(order_time) = YEAR(CURDATE())";
            break;
        default:
            die("Invalid period selected.");
    }

    // Query to fetch sales data
    $query = "SELECT orders.id, user.name AS user_name, product.product_title,orders.payment_amount, orders.payment_currency, orders.payment_method, orders.order_status, orders.order_time
          FROM orders LEFT JOIN user ON user.id = orders.uid LEFT JOIN product ON product.id = orders.pid WHERE orders.order_status = 'delivered' AND $condition";

    $result = $obj->sis_query_args($query);

    // ✅ Debug: Ensure `sis_query()` returns a valid result
    if (!$result) {
        die("Query Error: "); // Use correct database connection object
    }

    // ✅ Ensure query returns data before proceeding
    if ($result->num_rows === 0) {
        die("No sales data found for this period.");
    }

    // ✅ Send Headers for CSV Download
    header('Content-Type: text/csv; charset=UTF-8');
    header("Content-Disposition: attachment; filename=\"$filename\"");

    $output = fopen("php://output", "w");

    // ✅ CSV Header Row
    fputcsv($output, ['Order ID', 'User Name', 'Product Name', 'Amount', 'Currency', 'Payment Method', 'Status', 'Order Time']);

    // ✅ Fetch and write data to CSV
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, $row);
    }

    fclose($output);
    ob_end_flush(); // Flush output buffer
    exit();
} else {
    die("No period selected.");
}
?>
