<?php include("Head.php") ?>
<?php
include("../Assets/Connection/Connection.php");
if(isset($_POST['btn_submit']))
{
	$name=$_POST['txt_name'];
	$email=$_POST['txt_email'];
	$address=$_POST['txt_address'];
	$password=$_POST['txt_password'];
	
	$photo=$_FILES['file_photo']['name'];
	$temp=$_FILES['file_photo']['tmp_name'];
	move_uploaded_file($temp,"../Assets/File/ManagerDocs/Photo/".$photo);
	
	$proof=$_FILES['file_proof']['name'];
	$temp=$_FILES['file_proof']['tmp_name'];
	move_uploaded_file($temp,"../Assets/File/ManagerDocs/Proof/".$proof);
	
	$insQry="insert into tbl_manager
(manager_name,manager_email,manager_password,manager_photo,manager_proof,manager_address) values('".$name."','".$email."',
'".$password."','".$photo."','".$proof."','".$address."')";
	if($conn->query($insQry))
	{
		?>
        <script>
		alert("Registered Successfully");
		window.location="TeamManagerRegistration.php";
		</script>
        <?php
	}
}

?>	

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Team Manager Registration</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: linear-gradient(45deg, #ff6b6b, #4ecdc4, #45b7d1, #96c93d);
        background-size: 400% 400%;
        animation: gradientAnimation 15s ease infinite;
    }

    @keyframes gradientAnimation {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .h1 {
        color: #333;
        font-size: 2em;
        margin-bottom: 20px;
        text-align: center;
    }

    form {
        background-color: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        max-width: 600px;
        width: 100%;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin: 0 auto;
    }

    td {
        padding: 10px;
        vertical-align: middle;
        color: #333;
    }

    td:first-child {
        font-weight: bold;
        width: 30%;
        background-color: #f9f9f9;
        border: 1px solid #ddd;
    }

    td:last-child {
        border: 1px solid #ddd;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"],
    textarea,
    input[type="file"] {
        width: 100%;
        padding: 8px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 1em;
        box-sizing: border-box;
    }

    textarea {
        resize: vertical;
        min-height: 100px;
    }

    input[type="submit"] {
        background-color: #007bff;
        color: #fff;
        padding: 10px 20px;
        border: none;
        border-radius: 4px;
        font-size: 1em;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    input[type="submit"]:hover {
        background-color: #0056b3;
    }

    @media (max-width: 600px) {
        h1 {
            font-size: 1.5em;
        }

        td {
            display: block;
            width: 100%;
            box-sizing: border-box;
        }

        td:first-child {
            background-color: transparent;
            font-weight: bold;
            border: none;
            padding-bottom: 5px;
        }

        td:last-child {
            border: none;
            padding-bottom: 15px;
        }

        table {
            border: none;
        }
    }
</style>
</head>

<body>
<br />
<p style="margin-top: 150px;"></p>
<form action="" method="post" enctype="multipart/form-data" name="form1" id="form1" style="margin-left: 300px;">
<h1 align="center" class="h1">Team&nbsp;Manager&nbsp;Registration</h1>
  <table border="1" align="center">
    <tr>
      <td>Name</td>
      <td><label for="txt_name"></label>
      <input type="text" name="txt_name" id="txt_name" pattern="[A-Za-z\s]{2,50}" title="Name must be 2-50 characters long and contain only letters and spaces" required /></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><label for="txt_email"></label>
      <input type="email" name="txt_email" id="txt_email" pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$" title="Please enter a valid email address (e.g., user@example.com)" required /></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><label for="txt_password"></label>
      <input type="password" name="txt_password" id="txt_password" pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d@$!%*?&]{8,}$" title="Password must be at least 8 characters long and include at least one uppercase letter, one lowercase letter, and one number" required /></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><label for="txt_address"></label>
      <textarea name="txt_address" id="txt_address" cols="45" rows="5" required></textarea></td>
    </tr>
    <tr>
      <td>Photo</td>
      <td><label for="txt_photo"></label>
      <input type="file" name="file_photo" id="file_photo" accept="image/*" required /></td>
    </tr>
    <tr>
      <td>Proof</td>
      <td><label for="txt_proof"></label>
      <input type="file" name="file_proof" id="file_proof" accept=".pdf,.jpg,.jpeg,.png" required /></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </td>
    </tr>
  </table>
</form>
<p style="margin-top: 150px;"></p>
</body>
</html>
<?php include("Foot.php") ?>