<?php
session_start(); // Start the session
include("../Connection/connection.php"); // Connect to the database

// Check if manager is logged in
if (!isset($_SESSION["mid"])) {
    echo "Please log in first!";
    exit; // Stop the script
}

// Get data from the form
$manager_id = $_SESSION["mid"]; // Manager's ID from session
$auction_id = $_POST["auctionid"]; // Auction ID
$bid_amount = (int)$_POST["bidAmount"]; // Convert bid to a number
$player_id = $_POST["playerid"]; // Player ID

// Get the head_id for this auction
$head_query = "SELECT head_id FROM tbl_auction_head WHERE auction_head_id = '$auction_id'";
$head_result = $conn->query($head_query);
if ($head_result->num_rows == 0) {
    echo "Invalid auction ID!";
    exit;
}
$head_id = $head_result->fetch_assoc()["head_id"];

// Check the highest bid for the player in this auction
$highest_bid_query = "SELECT MAX(higest_bid_point) as highest_bid 
                      FROM tbl_auction_body 
                      WHERE auction_head_id = '$auction_id' 
                      AND player_id = '$player_id'";
$highest_bid_result = $conn->query($highest_bid_query);
$highest_bid = $highest_bid_result->fetch_assoc()["highest_bid"];

// Get the player's base points from tbl_player
$base_point_query = "SELECT player_basepoint 
                     FROM tbl_player 
                     WHERE player_id = '$player_id'";
$base_point_result = $conn->query($base_point_query);
if ($base_point_result->num_rows == 0) {
    echo "Invalid player ID!";
    exit;
}
$base_point = (int)$base_point_result->fetch_assoc()["player_basepoint"];

// Check if the bid is greater than the highest bid or base points
if ($highest_bid !== null && $bid_amount <= (int)$highest_bid) {
    echo "Your bid must be greater than the current highest bid of $highest_bid!";
    exit;
} elseif ($bid_amount <= $base_point) {
    echo "Your bid must be greater than the player's base points of $base_point!";
    exit;
}

// Check if the manager has points data
$points_query = "SELECT remaining_points, total_points 
                 FROM tbl_points 
                 WHERE manager_id = '$manager_id' 
                 AND head_id = '$head_id'";
$points_result = $conn->query($points_query);

if ($points_result->num_rows == 0) {
    // If no points record, create one with 10000 points
    $total_points = 10000;
    $insert_query = "INSERT INTO tbl_points (manager_id, total_points, remaining_points, head_id) 
                     VALUES ('$manager_id', '$total_points pts', '$total_points', '$head_id')";
    $conn->query($insert_query);
    $remaining_points = $total_points; // Start with total points
} else {
    // Get existing points
    $points_data = $points_result->fetch_assoc();
    $total_points = (int)str_replace(" pts", "", $points_data["total_points"]); // Remove " pts"
    $remaining_points = $points_data["remaining_points"] ? (int)$points_data["remaining_points"] : $total_points;
    if ($remaining_points == 0) {
        $remaining_points = $total_points; // Reset if empty
    }
}

// Check if the bid is valid
if ($bid_amount <= 0) {
    echo "Please enter a number greater than 0!";
    exit;
}
if ($bid_amount > $remaining_points) {
    echo "You don’t have enough points! You have $remaining_points points.";
    exit;
}

// Save the bid
$insert_bid = "INSERT INTO tbl_auction_body 
               (manager_id, auction_head_id, player_id, auction_body_point, higest_bid_point, head_id, auction_body_status) 
               VALUES ('$manager_id', '$auction_id', '$player_id', '$bid_amount', '$bid_amount', '$head_id', 2)";
if ($conn->query($insert_bid)) {
    // Update remaining points
    $new_remaining_points = $remaining_points - $bid_amount;
    $update_points = "UPDATE tbl_points 
                      SET remaining_points = '$new_remaining_points' 
                      WHERE manager_id = '$manager_id' 
                      AND head_id = '$head_id'";
    $conn->query($update_points);

    echo "Bid placed successfully! You have $new_remaining_points points left.";
} else {
    echo "Something went wrong saving the bid.";
}

$conn->close();
?>