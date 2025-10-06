<?php include("Head.php"); ?>
<?php
// Start the session to track the logged-in user

// Include the database connection file
include("../Assets/Connection/Connection.php");

// Check if the user is a tournament head (logged in)
if (!isset($_SESSION["hid"])) {
    echo "Please log in as a tournament head.";
    exit;
}

// Get the logged-in tournament head's ID
$head_id = $_SESSION['hid'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>View Auction Details</title>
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
            margin-bottom: 40px;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
            animation: fadeIn 1s ease-in-out;
        }

        table {
            width: 90%;
            max-width: 1300px;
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
            padding: 18px;
            text-align: center;
            border-bottom: 1px solid #e0e0e0;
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
            background-color: #f8fafc;
        }

        tr:hover {
            background-color: #e6f3ff;
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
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
        }

        td[colspan="4"] {
            color: #e74c3c;
            font-weight: 500;
            padding: 25px;
            font-size: 1.2em;
            background-color: #fff5f5;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive design */
        @media (max-width: 768px) {
            body {
                padding: 20px;
            }

            h1 {
                font-size: 2em;
            }

            table {
                width: 100%;
            }

            th, td {
                font-size: 0.95em;
                padding: 12px;
            }

            .a {
                padding: 8px 12px;
                font-size: 0.9em;
            }
        }

        @media (max-width: 480px) {
            h1 {
                font-size: 1.8em;
            }

            th, td {
                font-size: 0.85em;
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <br />
    <h1 style="margin-top: 80px">View Auction Details</h1>
    <form id="form1" method="post">
        <table>
            <tr>
                <th>Auction Title</th>
                <th>Auction Date</th>
                <th>Auction Details</th>
                <th>Action</th>
            </tr>
            <?php
            // Fetch all auctions for the logged-in tournament head
            $selAuctionHead = "SELECT * FROM tbl_auction_head WHERE head_id = $head_id";
            $result = $conn->query($selAuctionHead);

            // Check if there are any auctions
            if ($result->num_rows > 0) {
                // Loop through each auction
                while ($auction = $result->fetch_assoc()) {
                    ?>
                    <tr>
                        <td><?php echo $auction["auction_head_title"]; ?></td>
                        <td><?php echo $auction["auction_head_date"]; ?></td>
                        <td><?php echo $auction["auction_head_details"]; ?></td>
                        <td>
                            <a href="Add_Player_To_Auction.php?auctionid=<?php echo $auction['auction_head_id']; ?>" class="a">Select Players</a>
                        </td>
                    </tr>
                    <?php
                }
            } else {   
                ?>
                <tr>
                    <td colspan="4">No auctions found.</td>
                </tr>
                <?php
            }
            ?>
        </table>
    </form>
    <p style="margin-top: 100px;"></p>
</body>
</html>
<?php include("Foot.php"); ?>