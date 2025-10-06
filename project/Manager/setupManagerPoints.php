<?php
// setupManagerPoints.php - Call this once when manager joins auction
include("../Assets/Connection/Connection.php");

$managerid = $_GET["managerid"];
$auctionid = $_GET["auctionid"];

// Check if this manager already has points for this auction
$checkExisting = "SELECT points_id FROM tbl_points 
                  WHERE manager_id = '$managerid' AND head_id = '$auctionid'";
$result = $conn->query($checkExisting);
$data = $result -> fetch_assoc();
$startingPoints = $data["total_points"]; // Give each manager 10,000 points to start

if ($result->num_rows == 0) {
    // Give manager starting points
    $givePoints = "INSERT INTO tbl_points(manager_id, total_points, remaining_points, head_id) 
                   VALUES('$managerid', '$startingPoints pts', '$startingPoints pts', '$auctionid')";
    
    if ($conn->query($givePoints)) {
        echo "Starting points given: $startingPoints";
    } else {
        echo "Error giving starting points";
    }
} else {
    echo "Manager already has points for this auction";
}
?>