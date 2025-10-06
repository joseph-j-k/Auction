<?php
include("../Assets/Connection/Connection.php");

$selquery="select * from tbl_tournamenthead where head_Id='".$_SESSION['mid']."'";
$data=$conn->query($selquery);
$row=$data->fetch_assoc();
if(isset($_POST['btn_submit'])){
	
	$name=$_POST['txt_name'];
	$email=$_POST['txt_email'];
	$address=$_POST['txt_address'];

	$insQry="update tbl_manager set manager_name = '".$name."', manager_email = '".$email."', manager_address = '".$address."' where manager_id='".$_SESSION['mid']."'";
	if($conn->query($insQry))
	{
		?>
        <script>
		alert("Updated Successfully");
		window.location="Editprofile.php";
		</script>
        <?php
	}
}
?>
<?php include("Head.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Edit Profile</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Poppins', sans-serif;
        align-items: center;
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

    form {
        width: 90%;
        max-width: 500px;
        margin: 0 auto;
        background: rgba(255, 255, 255, 0.9);
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        backdrop-filter: blur(10px);
        animation: slideUp 1s ease-out;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    td {
        padding: 15px;
        font-size: 1.1em;
        color: #2c3e50;
    }

    td:first-child {
        font-weight: 600;
        background: linear-gradient(45deg, #3498db, #2980b9);
        color: #ffffff;
        width: 40%;
        border-radius: 8px 0 0 8px;
    }

    input[type="text"], textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        font-size: 1em;
        background: rgba(255, 255, 255, 0.8);
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
        font-family: 'Poppins', sans-serif;
    }

    textarea {
        resize: vertical;
        min-height: 100px;
    }

    input[type="text"]:focus, textarea:focus {
        outline: none;
        border-color: #3498db;
        box-shadow: 0 0 8px rgba(52, 152, 219, 0.3);
    }

    input[type="submit"] {
        display: block;
        width: 100%;
        padding: 12px;
        background: linear-gradient(45deg, #ff6b6b, #ff8e53);
        border: none;
        border-radius: 8px;
        color: #ffffff;
        font-size: 1.1em;
        font-weight: 600;
        cursor: pointer;
        transition: transform 0.3s ease, box-shadow 0.3s ease, background 0.3s ease;
    }

    input[type="submit"]:hover {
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

        form {
            padding: 20px;
        }

        td {
            font-size: 1em;
            padding: 10px;
        }

        input[type="text"], textarea {
            font-size: 0.95em;
            padding: 10px;
        }

        input[type="submit"] {
            font-size: 1em;
        }
    }

    @media (max-width: 480px) {
        h1 {
            font-size: 1.8em;
            letter-spacing: 1px;
        }

        td {
            font-size: 0.9em;
            padding: 8px;
        }

        input[type="text"], textarea {
            font-size: 0.9em;
            padding: 8px;
        }

        input[type="submit"] {
            font-size: 0.95em;
            padding: 10px;
        }
    }
</style>
</head>

<body>
<?php
    $i=0;
    $selQry="select * from tbl_manager where manager_id ='".$_SESSION['mid']."'";
    $selResult=$conn->query($selQry);
    ($selRow=$selResult->fetch_assoc())
?>
<br />
<h1 align="center" style="margin-top:150px">Edit Profile</h1>
<form id="form1" name="form1" method="post" action="">
  <table>
    <tr>
      <td>Name</td>
      <td><label for="txt_name"></label>
      <input type="text" name="txt_name" id="txt_name" value="<?php echo $selRow['manager_name']?>" /></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><label for="txt_email"></label>
      <input type="text" name="txt_email" id="txt_email" value="<?php echo $selRow['manager_email']?>" /></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><label for="txt_address"></label>
      <textarea name="txt_address" id="txt_address" cols="45" rows="5"><?php echo $selRow['manager_address']?></textarea></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
  </table>
</form>
<p style="margin-bottom:150px"></p>
</body>
</html>
<?php include("Foot.php"); ?>