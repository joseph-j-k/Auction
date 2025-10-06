<?php include("Head.php") ?>
<?php
include("../Assets/Connection/Connection.php");

if(isset($_POST["btn_submit"]))
{
    $reply = $_POST["txt_reply"];
    $Accepted="UPDATE tbl_complaint SET complaint_status=1, complaint_reply='".$reply."' WHERE complaint_id='".$_GET['cid']."'";
    if($conn->query($Accepted))
    {
        ?>
        <script>
        alert("Replied");
        window.location="viewComplaint.php";
        </script>
        <?php
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reply</title>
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

    .h1 {
        text-align: center;
        color: #ffffff;
        font-size: 2.5em;
        font-weight: 800;
        margin: 50px 0 20px;
        text-transform: uppercase;
        letter-spacing: 2px;
        text-shadow: 2px 2px 6px rgba(0,0,0,0.3);
        animation: fadeIn 1.2s ease-in-out;
    }

    table {
        width: 80%;
        max-width: 600px;
        margin: 30px auto 50px auto;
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
        padding: 12px;
        text-align: left;
        font-size: 1em;
        vertical-align: top;
    }

    textarea {
        width: 100%;
        padding: 10px;
        border-radius: 8px;
        border: 1px solid #ccc;
        resize: vertical;
        font-family: 'Poppins', sans-serif;
        font-size: 1em;
    }

    .btn-submit {
        display: inline-block;
        padding: 10px 20px;
        border-radius: 8px;
        border: none;
        background: linear-gradient(45deg, #ff6b6b, #ff8e53);
        color: #fff;
        font-weight: 600;
        font-size: 1em;
        cursor: pointer;
        transition: transform 0.3s ease, box-shadow 0.3s ease, background 0.3s ease;
    }

    .btn-submit:hover {
        transform: scale(1.05);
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
        table { width: 90%; }
        td { font-size: 0.95em; }
    }

    @media (max-width: 480px) {
        h1 { font-size: 1.8em; }
        .btn-submit { padding: 8px 16px; font-size: 0.9em; }
    }
</style>
</head>

<body>
<h1 class="h1" style="margin-top:150px">Reply to Complaint</h1>
<form method="post">
  <table>
    <tr>
      <td>Reply</td>
      <td><textarea name="txt_reply" id="txt_reply" rows="5"></textarea></td>
    </tr>
    <tr>
      <td colspan="2" style="text-align:center;">
        <input type="submit" name="btn_submit" class="btn-submit" value="Submit" />
      </td>
    </tr>
  </table>
</form>
</body>
</html>
<?php include("Foot.php") ?>