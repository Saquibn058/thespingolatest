<?php
include_once('admin/include/function.php');

header('Content-Type: application/json');

$cityid = intval($_GET['cityid'] ?? 0);
$locations = [];

if ($cityid > 0) {
    $sql = "SELECT * FROM location WHERE cityid = '$cityid'";
    $ldata = $obj->sis_query_args($sql);

    if ($ldata && $ldata instanceof mysqli_result) {
        while ($row = $ldata->fetch_assoc()) {
            $locations[] = [
                'locationname' => $row['locationname'],
                'pincode' => $row['pincode']
            ];
        }
    } else {
        // Optional: log error if query failed
        // echo json_encode(['error' => $conn->error]);
    }
    // exit();
}

echo json_encode($locations);


$apiKey = "pk.53210917284f3573cea99fc8a8516b1a";

if(isset($_GET['q']) && isset($_GET['lat']) && isset($_GET['lon'])){
    $query = urlencode($_GET['q']);
    $lat = $_GET['lat'];
    $lon = $_GET['lon'];
    
    // LocationIQ Autocomplete with location bias
    $url = "https://api.locationiq.com/v1/autocomplete.php?key={$apiKey}&q={$query}&limit=10&viewbox=".($lon-0.1).",".($lat+0.1).",".($lon+0.1).",".($lat-0.1)."&bounded=1";

    echo file_get_contents($url);
    exit;
}
