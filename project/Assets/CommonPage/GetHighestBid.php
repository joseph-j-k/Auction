<?php 
include("../Assets/Connection/Connection.php");
header('Content-Type: application/json');

$auction_body_id = $_GET["auctionbody_id"];

"select MAX(bid_point) as highest_bid, m.manager_name 
          FROM tbl_manage_bid mb 
          LEFT JOIN tbl_manager m ON mb.manager_id = m.manager_id 
          WHERE mb.auctionbody_id = '$auction_body_id' 
          GROUP BY mb.auctionbody_id";
$result = $conn->query($query);
$bid = $result->fetch_assoc();

echo json_encode([
    "highest_bid" => $bid["highest_bid"] ?? 0,
    "manager_name" => $bid["manager_name"]
]);
?>