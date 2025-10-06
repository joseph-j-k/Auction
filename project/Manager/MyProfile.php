<?php
include("../Assets/Connection/Connection.php");
?>
<?php include("Head.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>My Profile</title>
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
        font-size: 3em;
        font-weight: 800;
        margin-bottom: 50px;
        text-transform: uppercase;
        letter-spacing: 3px;
        text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.3);
        animation: fadeIn 1.2s ease-in-out;
    }

    table {
        width: 90%;
        max-width: 800px;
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

    td {
        padding: 5px;
        text-align: left;
        border-bottom: 1px solid rgba(224, 224, 224, 0.5);
        font-size: 1.2em;
        color: #2c3e50;
    }

    td:first-child {
        font-weight: 600;
        background: linear-gradient(45deg, #3498db, #2980b9);
        color: #ffffff;
        width: 35%;
        border-right: 1px solid rgba(224, 224, 224, 0.5);
    }

    tr:last-child td {
        border-bottom: none;
    }

    tr:hover td {
        background: rgba(230, 243, 255, 0.7);
        transition: background 0.3s ease;
    }

    .img {
        display: block;
        margin: 0 auto;
        border-radius: 16px;
        object-fit: cover;
        max-width: 100%;
        height: auto;
        border: 3px solid #3498db;
        transition: transform 0.4s ease, box-shadow 0.4s ease;
    }

    .img:hover {
        transform: scale(1.08) rotate(2deg);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
    }

    .a {
        display: inline-block;
        text-decoration: none;
        color: #ffffff;
        background: linear-gradient(45deg, #ff6b6b, #ff8e53);
        padding: 12px 20px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1em;
        margin: 8px;
        transition: transform 0.3s ease, box-shadow 0.3s ease, background 0.3s ease;
    }

    .a:hover {
        transform: scale(1.1);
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
        from { opacity: 0; transform: translateY(-30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes slideUp {
        from { opacity: 0; transform: translateY(40px); }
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

        td {
            font-size: 1em;
            padding: 15px;
        }

        .img {
            width: 100%;
            height: auto;
        }

        .a {
            padding: 10px 16px;
            font-size: 0.95em;
        }
    }

    @media (max-width: 480px) {
        h1 {
            font-size: 1.8em;
            letter-spacing: 1px;
        }

        td {
            font-size: 0.9em;
            padding: 10px;
        }

        .a {
            padding: 8px 12px;
            font-size: 0.85em;
        }
    }
</style>
</head>

<body>
    <?php
    $i=0;
    $selQry="select * from tbl_manager where manager_id='".$_SESSION['mid']."'"; 
    $selResult=$conn->query($selQry);
    ($selRow=$selResult->fetch_assoc())
    ?>

<br />
<h1 align="center" style="margin-top:150px">My Profile</h1>
<form id="form1" name="form1" method="post" action="">
  <table>
    <tr>
      <td colspan="2"><img src="../Assets/File/ManagerDocs/Photo/<?php echo $selRow['manager_photo'] ?>" width="200" height="200" class="img" /></td>
    </tr>
    <tr>
      <td>Name</td>
      <td><?php echo $selRow['manager_name']?></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><?php echo $selRow['manager_email']?></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><?php echo $selRow['manager_address']?></td>
    </tr>
    <tr>
      <td><a href="Changepassword.php" class="a">Change</a></td>
      <td><a href="Editprofile.php" class="a">Edit Profile</a></td>
    </tr>
  </table>
</form>
</body>
<p style="margin-bottom:150px"></p>
</html>

    <?php include("Foot.php"); ?>