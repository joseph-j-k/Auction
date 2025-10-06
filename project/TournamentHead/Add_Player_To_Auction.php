<?php include("Head.php"); ?>
<?php
// Include the database connection file
include("../Assets/Connection/Connection.php");

// Check if the user is logged in as a tournament head
if (!isset($_SESSION["hid"])) {
    echo "Please log in as a tournament head.";
    exit; // Stop the script
}

// Get the tournament head's ID
$head_id = $_SESSION['hid'];

// Check if auction ID is provided in the URL
if (!isset($_GET["auctionid"])) {
    echo "No auction selected.";
    exit; // Stop the script
}
$auctionid = $_GET["auctionid"];

// Handle adding a player to the auction
if (isset($_GET["playerid"])) {
    $playerid = $_GET["playerid"];

    // Get the player's base point
    $query = "SELECT player_basepoint FROM tbl_player WHERE player_id = '$playerid' AND head_id = '$head_id'";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        $player = $result->fetch_assoc();
        $basepoint = $player['player_basepoint'];

        // Check if the player is already in this auction
        $check_query = "SELECT auction_body_id, auction_body_status FROM tbl_auction_body WHERE auction_head_id = '$auctionid' AND player_id = '$playerid'";
        $check_result = $conn->query($check_query);

        if ($check_result->num_rows == 0) {
            // Player is not in the auction, so add them
            $insert_query = "INSERT INTO tbl_auction_body (manager_id, auction_body_point, auction_body_status, auction_head_id, player_id, head_id) 
                             VALUES (0, '$basepoint', 1, '$auctionid', '$playerid', '$head_id')";
            if ($conn->query($insert_query)) {
                echo "<script>
                        alert('Player added to auction!');
                        window.location = 'HeadLiveAuction.php?auctionid=$auctionid';
                      </script>";
            } else {
                echo "<script>alert('Failed to add player.');</script>";
            }
        } else {
            echo "<script>alert('Player is already in this auction.');
                  window.location = 'HeadLiveAuction.php?auctionid=$auctionid';
                 </script>";
        }
    } else {
        echo "<script>alert('Player not found.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Select Players for Auction</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(90deg, #3b5998, #8b9dc3, #dfe3ee);
            color: #2c3e50;
        }

        h1 {
            text-align: center;
            color: #ffffff;
            font-size: 2.8em;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
            animation: fadeIn 1s ease-in-out;
        }

        h3 {
            text-align: center;
            color: #ffffff;
            font-size: 1.5em;
            margin-bottom: 30px;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
        }

        table {
            width: 90%;
            max-width: 1400px;
            margin: 0 auto;
            border-collapse: separate;
            border-spacing: 0;
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
            animation: slideUp 0.8s ease-out;
        }

        th, td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #e0e0e0;
        }

        th {
            background: linear-gradient(45deg, #3498db, #2980b9);
            color: #ffffff;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 1.1em;
        }

        tr:nth-child(even) {
            background-color: #f8fafc;
        }

        tr:hover {
            background-color: #e6f3ff;
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .img {
            display: block;
            margin: 0 auto;
            border-radius: 8px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .img:hover {
            transform: scale(1.1);
        }

        .a {
            display: inline-block;
            text-decoration: none;
            color: #ffffff;
            background: linear-gradient(45deg, #e67e22, #d35400);
            padding: 10px 16px;
            border-radius: 6px;
            font-weight: 500;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .a:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            text-decoration: none;
        }

        td[colspan="8"] {
            color: #e74c3c;
            font-weight: 500;
            padding: 25px;
            font-size: 1.2em;
            background-color: #fff5f5;
        }

        p {
            text-align: center;
            margin-top: 30px;
        }

        p .a {
            background: linear-gradient(45deg, #2ecc71, #27ae60);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 1024px) {
            table { width: 100%; }
            th, td { font-size: 0.95em; padding: 12px; }
            .img { width: 80px; height: 80px; }
        }

        @media (max-width: 768px) {
            body { padding: 20px; }
            h1 { font-size: 2em; }
            h3 { font-size: 1.2em; }
            th, td { font-size: 0.9em; padding: 10px; }
            .img { width: 60px; height: 60px; }
            .a { padding: 8px 12px; font-size: 0.9em; }
        }

        @media (max-width: 480px) {
            h1 { font-size: 1.8em; }
            h3 { font-size: 1em; }
            th, td { font-size: 0.85em; padding: 8px; }
            .img { width: 50px; height: 50px; }
        }
    </style>
</head>
<body>
    <br />
    <h1 style="margin-top: 80px">Select Players for Auction</h1>
    <form>
        <table>
            <tr>
                <th>Photo</th>
                <th>Name</th>
                <th>Details</th>
                <th>Category</th>
                <th>Sub-Category</th>
                <th>Achievements</th>
                <th>Base Point</th>
                <th>Action</th>
            </tr>
            <?php
            // Get all players for the tournament head
            $query = "
                SELECT p.player_id, p.player_name, p.player_details, p.player_acheivements, 
                       p.player_basepoint, p.player_photo, s.subcategory_name, c.category_name
                FROM tbl_player p
                INNER JOIN tbl_subcategory s ON p.subcategory_id = s.subcategory_id
                INNER JOIN tbl_category c ON s.category_id = c.category_id
                WHERE p.head_id = '$head_id'";
            $result = $conn->query($query);

            // Check if there are players to show
            if ($result->num_rows > 0) {
                while ($player = $result->fetch_assoc()) {
                    // Check if the player is already in the auction
                    $check_query = "SELECT auction_body_status FROM tbl_auction_body 
                                    WHERE auction_head_id = '$auctionid' AND player_id = '" . $player['player_id'] . "'";
                    $check_result = $conn->query($check_query);
                    $is_auctioned = $check_result->num_rows > 0;
                    $auction_status = $is_auctioned ? $check_result->fetch_assoc()['auction_body_status'] : null;

                    ?>
                    <tr>
                        <td><img src="../Assets/File/Playerdocs/Photo/<?php echo $player["player_photo"]; ?>" width="100" height="100" class="img"/></td>
                        <td><?php echo $player["player_name"]; ?></td>
                        <td><?php echo $player["player_details"]; ?></td>
                        <td><?php echo $player["category_name"]; ?></td>
                        <td><?php echo $player["subcategory_name"]; ?></td>
                        <td><?php echo $player["player_acheivements"]; ?></td>
                        <td><?php echo $player["player_basepoint"]; ?></td>
                        <td>
                            <?php if (!$is_auctioned && $auction_status>=0) { ?>
                                <a href="Add_Player_To_Auction.php?playerid=<?php echo $player['player_id']; ?>&auctionid=<?php echo $auctionid; ?>" class="a">Add to Auction</a>
                            <?php } else { ?>
                                Player Auctioned
                            <?php } ?>
                        </td>
                    </tr>
                    <?php
                }
            } else {
                ?>
                <tr>
                    <td colspan="8">No players available to add.</td>
                </tr>
                <?php
            }
            ?>
        </table>
        <p>
            <a href="GoTOAuction.php" class="a">Back to Auctions</a>
        </p>
    </form>
</body>
</html>
<?php include("Foot.php"); ?>