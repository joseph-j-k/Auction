<?php
session_start(); // Start the session to get manager_id
include("../Connection/Connection.php"); // Connect to the database

// Check if manager is logged in
if (!isset($_SESSION["mid"])) {
    echo "0"; // Return 0 if not logged in
    exit;
}

// Get the manager ID and auction ID
$manager_id = $_SESSION["mid"];
$managername = $_SESSION["mname"];
$auction_id = $_GET["auctionid"];


// Get the head_id for this auction
$head_query = "SELECT head_id FROM tbl_auction_head WHERE auction_head_id = '$auction_id'";
$head_result = $conn->query($head_query);

if ($head_result->num_rows == 0) {
    echo "No auction found!";
    exit;
}

$head_id = $head_result->fetch_assoc()["head_id"];


// Get remaining points from the database
$points_query = "SELECT remaining_points FROM tbl_points 
                 WHERE manager_id = '$manager_id' 
                 AND head_id = '$head_id'";
$points_result = $conn->query($points_query);

if ($points_result->num_rows > 0) {
    $points_data = $points_result->fetch_assoc();
    $remaining_points = $points_data["remaining_points"];
    if ($remaining_points == "") {
        $remaining_points = "10000"; // Use 10000 if empty
    }
    echo $remaining_points; // Send the number back
} else {
    echo "10000"; // Default if no record
}

$conn->close();
?>