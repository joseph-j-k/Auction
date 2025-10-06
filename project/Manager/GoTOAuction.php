<?php
include("../Assets/Connection/Connection.php");
?>
<?php include("Head.php"); ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Manager :: View Auction Details</title>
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
      margin-bottom: 40px;
      text-transform: uppercase;
      letter-spacing: 3px;
      text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.3);
      animation: fadeIn 1.2s ease-in-out;
    }

    table {
      width: 90%;
      max-width: 1200px;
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

    td[colspan="5"] {
      color: #e74c3c;
      font-weight: 500;
      padding: 25px;
      font-size: 1.2em;
      background: rgba(255, 245, 245, 0.9);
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
    @media (max-width: 768px) {
      body {
        padding: 30px;
      }

      h1 {
        font-size: 2.2em;
        letter-spacing: 2px;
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
        letter-spacing: 1px;
      }

      th, td {
        font-size: 0.85em;
        padding: 10px;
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
<h1 align="center" style="margin-top:150px">Manager :: View Auction Details</h1>
<table>
  <tr>
    <th>Auction Title</th>
    <th>Auction Date</th>
    <th>Auction Details</th>
    <th>Action</th>
  </tr>
  <?php
  // Fetch all auctions
  $selAuctionHead = "SELECT * FROM tbl_auction_head";
  $result = $conn->query($selAuctionHead);

  if ($result->num_rows > 0) {
    while ($auction = $result->fetch_assoc()) {
      ?>
      <tr>
        <td><?php echo $auction["auction_head_title"]; ?></td>
        <td><?php echo $auction["auction_head_date"]; ?></td>
        <td><?php echo $auction["auction_head_details"]; ?></td>
        <td>
          <a href="ManagerAuctionPlayers.php?auctionid=<?php echo $auction['auction_head_id']; ?>" class="a">View Players</a>
        </td>
      </tr>
      <?php
    }
  } else {
    echo "<tr><td colspan='4'>No auction found</td></tr>";
  }
  ?>
</table>
<p style="margin-bottom:150px"></p>
</body>
</html>
<?php include("Foot.php"); ?>
