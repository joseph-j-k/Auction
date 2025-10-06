<?php
include("../Connection/connection.php");
$auctionid = $_GET["auctionid"];

// Get manager name, player name, bid amount, and timestamp
$qry = "SELECT 
          b.auction_body_point, 
          m.manager_name, 
          p.player_name,
          h.auction_head_title,
          t.head_name
        FROM tbl_auction_body b
        INNER JOIN tbl_manager m ON b.manager_id = m.manager_id
        INNER JOIN tbl_player p ON b.player_id = p.player_id
        INNER JOIN tbl_auction_head h ON b.auction_head_id = h.auction_head_id
        INNER JOIN tbl_tournamenthead t ON h.head_id = t.head_id 
        WHERE b.auction_head_id = '".$auctionid."' and b.auction_body_status = 2
        ORDER BY b.auction_body_id DESC";

$result = $conn->query($qry);
$bids = [];

while ($row = $result->fetch_assoc()) {
    $bids[] = $row;
}

// return JSON
echo json_encode($bids);
?>
