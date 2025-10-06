<?php
include("../Connection/connection.php");

header("Content-Type: application/json");

$auctionid = isset($_GET["auctionid"]) ? (int)$_GET["auctionid"] : 0;
if ($auctionid <= 0) {
    echo json_encode([
        "success" => false,
        "error"   => "Invalid auction ID"
    ]);
    exit;
}

$sql = "SELECT auction_start_ms, auction_duration FROM tbl_auction_head WHERE auction_head_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $auctionid);
$stmt->execute();
$result = $stmt->get_result();

if (!$result || $result->num_rows === 0) {
    echo json_encode([
        "success" => false,
        "error"   => "Auction not found"
    ]);
    exit;
}

$row = $result->fetch_assoc();
$start = (int)$row['auction_start_ms'];
$duration = (int)$row['auction_duration'];
$end = $start + $duration;
$now = time();
$remaining = max(0, $end - $now);

echo json_encode([
    "success"     => true,
    "auction_id"  => $auctionid,
    "start"       => $start,
    "duration"    => $duration,
    "end"         => $end,
    "remaining"   => $remaining,
    "server_time" => $now,
    "ended"       => ($remaining <= 0)
]);
?>
