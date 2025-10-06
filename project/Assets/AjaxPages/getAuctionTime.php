<?php
include("../Connection/connection.php");

$auctionid = $_GET['auctionid'];

$sql = "SELECT auction_start_ms, auction_duration, auction_end_time 
        FROM tbl_auction_head 
        WHERE auction_head_id = '".$auctionid."'";

$result = $conn->query($sql);
$row = $result->fetch_assoc();

echo json_encode($row);
?>
