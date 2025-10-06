<?php
// Include database connection
include("../Connection/connection.php");

// 1. Check if auctionid was sent
if (!isset($_POST['auctionid'])) {
    echo "Error: auctionid not provided.";
    exit;
}

$auctionid = $_POST['auctionid'];

// 2. Current time (both readable datetime and milliseconds)
$now = date("Y-m-d H:i:s");           // e.g. 2025-09-15 14:30:00
$nowMs = round(microtime(true) * 1000); // JS-style timestamp in ms

// 3. Build SQL update query
//    - Set auction_end_time to NOW
//    - Calculate duration as (NOW - auction_start_ms)
$sql = "
    UPDATE tbl_auction_head 
    SET 
        auction_end_time = '$now',
        auction_duration = TIMESTAMPDIFF(
            SECOND, 
            FROM_UNIXTIME(auction_start_ms/1000), 
            '$now'
        )
    WHERE auction_head_id = '$auctionid'
";

// 4. Run query and check result
if ($conn->query($sql)) {
    echo "✅ Auction manually ended at: $now";
} else {
    echo "❌ Database Error: " . $conn->error;
}
?>
