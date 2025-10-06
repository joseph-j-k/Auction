<?php
include("../Connection/connection.php");

// Get auction and player IDs from GET parameters
$auctionid = mysqli_real_escape_string($conn, $_GET["auctionid"]);
$playerid = mysqli_real_escape_string($conn, $_GET["playerid"]);

// Fetch highest bid
$qry = "SELECT 
          b.auction_body_id,
          b.auction_body_point,
          m.manager_id,
          m.manager_name,
          p.player_name
        FROM tbl_auction_body b
        INNER JOIN tbl_manager m ON b.manager_id = m.manager_id
        INNER JOIN tbl_player p ON b.player_id = p.player_id
        WHERE b.auction_head_id = '$auctionid' 
          AND b.player_id = '$playerid'
        ORDER BY CAST(b.auction_body_point AS UNSIGNED) DESC
        LIMIT 1";

$result = $conn->query($qry);
$highestBid = $result->fetch_assoc();

$response = [];

if ($highestBid) {
    $bidId = $highestBid['auction_body_id'];
    $points = $highestBid['auction_body_point'];
    $managerId = mysqli_real_escape_string($conn, $highestBid['manager_id']);

    // Check manager's remaining points
    $pointsQry = "SELECT remaining_points 
                  FROM tbl_points 
                  WHERE manager_id = '$managerId' 
                    AND head_id = '$auctionid'";
    $pointsResult = $conn->query($pointsQry);
    $pointsData = $pointsResult->fetch_assoc();

    if ($pointsData && $pointsData['remaining_points'] >= $points) {
        // Mark winner
        $updateWinnerQry = "UPDATE tbl_auction_body 
                            SET auction_body_status = 3, 
                                higest_bid_point = '$points'
                            WHERE auction_body_id = '$bidId'";
        $updateSuccess = $conn->query($updateWinnerQry);

        // Mark losers
        $updateLosersQry = "UPDATE tbl_auction_body 
                            SET auction_body_status = 0 
                            WHERE auction_head_id = '$auctionid' 
                              AND player_id = '$playerid' 
                              AND auction_body_id != '$bidId'";
        $conn->query($updateLosersQry);

        if ($updateSuccess) {
            $response = $highestBid;
        } else {
            $response = ["error" => "Failed to update winner or deduct points"];
        }
    } else {
        $response = ["error" => "Insufficient points for winner. Bid cannot be processed."];
    }
} else {
    $response = ["error" => "No valid bids found for this player"];
}

echo json_encode($response);
$conn->close();
?>