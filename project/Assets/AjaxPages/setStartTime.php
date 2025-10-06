<?php
include("../Connection/connection.php");

$auctionid = $_POST['auctionid'];
$startMs   = $_POST['start_ms'];
$duration  = $_POST['duration'];
$endtime   = $_POST['endtime']; // milliseconds

// convert JS milliseconds to MySQL DATETIME
$endDatetime = date("Y-m-d H:i:s", $endtime / 1000);

$update = "UPDATE tbl_auction_head 
           SET auction_start_ms = '".$startMs."', 
               auction_duration = '".$duration."', 
               auction_end_time = '".$endDatetime."' 
           WHERE auction_head_id = '".$auctionid."'";

if ($conn->query($update)) {
    echo "Auction Started: $endDatetime";
} else {
    echo "Error: " . $conn->error;
}
?>
