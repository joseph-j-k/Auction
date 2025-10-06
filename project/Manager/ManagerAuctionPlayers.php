<?php include("Head.php"); ?>
<?php
// Start the session to track the logged-in user
// session_start();

// Include the database connection file
include("../Assets/Connection/Connection.php");

// Check if the user is logged in as a tournament head
if (!isset($_SESSION["mid"])) {
    echo "Please log in as a tournament head.";
    exit; // Stop the script
}

// Get the tournament head's ID
$managerid = $_SESSION['mid'];

// Check if auction ID is provided in the URL
if (!isset($_GET["auctionid"])) {
    echo "No auction selected.";
    exit; // Stop the script
}
$auctionid = $_GET["auctionid"];

$head_query = "SELECT head_id FROM tbl_auction_head WHERE auction_head_id = '$auctionid'";
$head_result = $conn->query($head_query);

if ($head_result->num_rows == 0) {
    echo "No auction found!";
    exit;
}
$head_id = $head_result->fetch_assoc()["head_id"];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Select Players for Auction</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(45deg, #1e3c72, #2a5298, #a1c4fd, #c2e9fb, #1e3c72);
            background-size: 300% 300%;
            animation: gradientMove 12s ease infinite;
            color: #2c3e50;
        }

        h1 {
            text-align: center;
            color: #ffffff;
            font-size: 2.8em;
            font-weight: 800;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 3px;
            text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.3);
            animation: fadeIn 1.2s ease-in-out;
        }

        h3 {
            text-align: center;
            color: #ffffff;
            font-size: 1.5em;
            margin-bottom: 30px;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
            animation: fadeIn 1.2s ease-in-out;
        }

        table {
            width: 90%;
            max-width: 1400px;
            margin: 0 auto;
            border-collapse: separate;
            border-spacing: 0;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
            animation: slideUp 1s ease-out;
        }

        th, td {
            padding: 18px;
            text-align: center;
            border-bottom: 1px solid rgba(224, 224, 224, 0.5);
            font-size: 1.1em;
        }

        th {
            background: linear-gradient(45deg, #3498db, #2980b9);
            color: #ffffff;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 1.2em;
        }

        tr {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        tr:nth-child(even) {
            background: rgba(248, 250, 252, 0.9);
        }

        tr:hover {
            background: rgba(230, 243, 255, 0.7);
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .img {
            display: block;
            margin: 0 auto;
            border-radius: 8px;
            object-fit: cover;
            width: 100px;
            height: 100px;
            transition: transform 0.3s ease;
        }

        .img:hover {
            transform: scale(1.1);
        }

        .a {
            display: inline-block;
            text-decoration: none;
            color: #ffffff;
            background: linear-gradient(45deg, #ff6b6b, #ff8e53);
            padding: 10px 16px;
            border-radius: 8px;
            font-weight: 600;
            transition: transform 0.3s ease, box-shadow 0.3s ease, background 0.3s ease;
        }

        .a:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
            background: linear-gradient(45deg, #ff8e53, #ff6b6b);
        }

        td[colspan="8"] {
            color: #e74c3c;
            font-weight: 500;
            padding: 25px;
            font-size: 1.2em;
            background: rgba(255, 245, 245, 0.9);
        }

        p {
            text-align: center;
            margin-top: 30px;
        }

        p .a {
            background: linear-gradient(45deg, #2ecc71, #27ae60);
        }

        /* Animations */
        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive design */
        @media (max-width: 1024px) {
            table {
                width: 100%;
            }

            th, td {
                font-size: 0.95em;
                padding: 12px;
            }

            .img {
                width: 80px;
                height: 80px;
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 30px;
            }

            h1 {
                font-size: 2.2em;
                letter-spacing: 2px;
            }

            h3 {
                font-size: 1.2em;
            }

            th, td {
                font-size: 0.9em;
                padding: 10px;
            }

            .img {
                width: 60px;
                height: 60px;
            }

            .a {
                padding: 8px 12px;
                font-size: 0.9em;
            }
        }

        @media (max-width: 480px) {
            h1 {
                font-size: 1.8em;
                letter-spacing: 1px;
            }

            h3 {
                font-size: 1em;
            }

            th, td {
                font-size: 0.85em;
                padding: 8px;
            }

            .img {
                width: 50px;
                height: 50px;
            }

            .a {
                padding: 6px 10px;
                font-size: 0.85em;
            }
        }
    </style>
</head>
<body>
    <br />
    <h1 align="center" style="margin-top:150px">Select Players for Auction</h1>
    <h3>Auction ID: <?php echo $auctionid; ?></h3>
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
            // Get players who are NOT in this auction
            $query = "SELECT DISTINCT p.player_photo, p.player_name, p.player_details, 
                             c.category_name, s.subcategory_name, p.player_acheivements, 
                             p.player_basepoint, p.player_id , ab.auction_body_status
                      FROM tbl_player p 
                      INNER JOIN tbl_subcategory s ON s.subcategory_id = p.subcategory_id 
                      INNER JOIN tbl_category c ON c.category_id = s.category_id 
                      INNER JOIN tbl_auction_body ab ON ab.player_id = p.player_id 
                      WHERE ab.auction_head_id = '$auctionid' 
                      AND ab.head_id = '$head_id'
                      AND ab.auction_body_status=1";
            $result = $conn->query($query);

            // Check if there are players to show
            if ($result->num_rows > 0) {
                // Loop through each player
                while ($player = $result->fetch_assoc()) {
                    ?>
                    <tr>
                        <td><img src="../Assets/File/Playerdocs/Photo/<?php echo $player["player_photo"]; ?>" width="100" height="100" class="img" /></td>
                        <td><?php echo $player["player_name"]; ?></td>
                        <td><?php echo $player["player_details"]; ?></td>
                        <td><?php echo $player["category_name"]; ?></td>
                        <td><?php echo $player["subcategory_name"]; ?></td>
                        <td><?php echo $player["player_acheivements"]; ?></td>
                        <td><?php echo $player["player_basepoint"]; ?></td>
                        <td>
                            <a href="ManagerLiveAuction.php?playerid=<?php echo $player['player_id']; ?>&auctionid=<?php echo $auctionid; ?>" class="a">Participate in Auction</a>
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
            <a href="GoTOAuction.php">Back to Auctions</a>
        </p>
    </form>
    <p style="margin-bottom:150px"></p>
</body>
</html>
<?php include("Foot.php"); ?>