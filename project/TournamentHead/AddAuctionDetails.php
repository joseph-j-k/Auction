<?php include("Head.php"); ?>
<?php
include("../Assets/Connection/Connection.php");
if(isset($_POST["btnSubmit"])) {
    $title = $_POST["txt_title"];
    $details = $_POST["txt_detail"];
    $insQry = "INSERT INTO tbl_auction_head(auction_head_title, auction_head_details, auction_head_date, head_id) 
               VALUES('$title','$details', CURDATE(),'".$_SESSION['hid']."')";
    if($conn->query($insQry)) {
        ?>
        <script>
            alert("Inserted Successfully");
            window.location="AddAuctiondetails.php";
        </script>
        <?php
    }
}

if(isset($_GET["did"]))
{
    $deleteAuction = "delete from tbl_auction_head where auction_head_id = '".$_GET["did"]."'";
    ?>
    <script>
        alert("Deleted Auction");
        window.location="AddAuctionDetails.php";
    </script>
    <?php
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Add Auction</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(45deg, #1e3c72, #2a5298, #a1c4fd, #c2e9fb, #1e3c72);
        background-size: 300% 300%;
        animation: gradientMove 12s ease infinite;
        color: #2c3e50;
        padding-bottom: 50px;
    }

    h1 {
        text-align: center;
        color: #ffffff;
        font-size: 3em;
        font-weight: 800;
        margin: 50px 0;
        text-transform: uppercase;
        letter-spacing: 3px;
        text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.3);
        animation: fadeIn 1.2s ease-in-out;
    }

    table {
        width: 80%;
        max-width: 600px;
        margin: 0 auto 50px auto;
        border-collapse: separate;
        border-spacing: 0;
        background: rgba(255, 255, 255, 0.95);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 20px rgba(0,0,0,0.25);
        backdrop-filter: blur(10px);
        animation: slideUp 1s ease-out;
    }

    td {
        padding: 15px;
        font-size: 1.1em;
        color: #2c3e50;
    }

    td:first-child {
        font-weight: 600;
        background: linear-gradient(45deg, #3498db, #2980b9);
        color: #fff;
        width: 35%;
    }

    input[type="text"], textarea {
        width: 100%;
        padding: 10px;
        border-radius: 8px;
        border: 1px solid #ccc;
        font-size: 1em;
        font-family: 'Poppins', sans-serif;
        transition: border 0.3s ease, box-shadow 0.3s ease;
    }

    input[type="text"]:focus, textarea:focus {
        border-color: #3498db;
        box-shadow: 0 0 8px rgba(52,152,219,0.5);
        outline: none;
    }

    textarea {
        resize: vertical;
        min-height: 100px;
    }

    input[type="submit"] {
        display: inline-block;
        padding: 12px 25px;
        border-radius: 8px;
        border: none;
        background: linear-gradient(45deg, #ff6b6b, #ff8e53);
        color: #fff;
        font-weight: 600;
        font-size: 1em;
        cursor: pointer;
        transition: transform 0.3s ease, box-shadow 0.3s ease, background 0.3s ease;
    }

    input[type="submit"]:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 12px rgba(0,0,0,0.3);
        background: linear-gradient(45deg, #ff8e53, #ff6b6b);
    }

    /* Animations */
    @keyframes gradientMove {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes slideUp {
        from { opacity: 0; transform: translateY(40px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Responsive */
    @media (max-width: 768px) {
        table { width: 95%; }
        td { font-size: 1em; padding: 12px; }
    }

    @media (max-width: 480px) {
        h1 { font-size: 1.6em; }
        td { font-size: 0.9em; padding: 10px; }
        input[type="submit"] { padding: 10px 20px; font-size: 0.9em; }
    }
</style>
</head>
<body>
<br />
<h1 style="margin-top: 80px">Add Auction</h1>
<form id="form1" name="form1" method="post" action="">
  <table>
    <tr>
      <td>Title</td>
      <td><input type="text" name="txt_title" id="txt_title" /></td>
    </tr>
    <tr>
      <td>Details</td>
      <td><textarea name="txt_detail"></textarea></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btnSubmit" id="btnSubmit" value="Submit" />
      </td>
    </tr>
  </table>
  <table>
    <tr>
        <td>SLNO</td>
        <td>Title</td>
        <td>Details</td>
        <td>Action</td>
    </tr>
    <?php 
    $i=0;
    $selectAuctionHead = "select * from tbl_auction_head";
    $dataAuction = $conn -> query($selectAuctionHead);
    while($rowAuction = $dataAuction -> fetch_assoc())
    {
        $i++;
    ?>
    <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $rowAuction["auction_head_title"]; ?></td>
        <td><?php echo $rowAuction["auction_head_details"]; ?></td>
        <td>
            <a href="AddAuctionDetails.php?did=<?php echo $rowAuction["auction_head_details"] ?>">Delete</a>
        </td>
    </tr>
    <?php } ?>
  </table>
</form>
</body>
</html>
<?php include("Foot.php"); ?>
