<?php include("Head.php") ?>
<?php
include("../Assets/Connection/Connection.php");
if(isset($_POST['btn_submit']))
{
    $name=$_POST['txt_name'];
	$email=$_POST['txt_email'];
	$password=$_POST['txt_password'];
	$address=$_POST['txt_address'];
	
	$photo=$_FILES['file_photo']['name'];
	$temp=$_FILES['file_photo']['tmp_name'];
	move_uploaded_file($temp,"../Assets/File/TournamentheadDocs/Photo/".$photo);
	
	$proof=$_FILES['file_proof']['name'];
	$temp=$_FILES['file_proof']['tmp_name'];
	move_uploaded_file($temp,"../Assets/File/TournamentheadDocs/Proof/".$proof);
	
	$number=$_POST['number_txt'];
	
	
	$insQry="insert into tbl_tournamenthead
(head_name,head_email,head_password,head_address,head_photo,head_proof,head_number) values('".$name."','".$email."',
'".$password."','".$address."','".$photo."','".$proof."','".$number."')";
	if($conn->query($insQry))
	{
		?>
        <script>
		alert("Registered Successfully");
		window.location="TournamentHead.php";
		</script>
        <?php
	}
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>TournamentHead</title>
<style>
    body {
        font-family: 'Segoe UI', Arial, sans-serif;
        background: radial-gradient(circle, #1a1a3d, #2a2a5e, #1a3d4a, #2a5e4a);
        background-size: 200% 200%;
        animation: radialAnimation 20s ease infinite;
    }

    @keyframes radialAnimation {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .h1 {
        color: #ffffff;
        font-size: 2.2em;
        margin-bottom: 25px;
        text-align: center;
        text-shadow: 0 0 10px rgba(255, 255, 255, 0.3);
    }

    form {
        background-color: rgba(30, 30, 50, 0.85);
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
        max-width: 600px;
        width: 100%;
        backdrop-filter: blur(5px);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin: 0 auto;
    }

    td {
        padding: 12px;
        vertical-align: middle;
        color: #ffffff;
    }

    td:first-child {
        font-weight: bold;
        width: 30%;
        background-color: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    td:last-child {
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    input[type="text"],
    input[type="email"],
    input[type="password"],
    textarea,
    input[type="file"] {
        width: 100%;
        padding: 10px;
        border: 1px solid #4a90e2;
        border-radius: 5px;
        font-size: 1em;
        background-color: rgba(255, 255, 255, 0.1);
        color: #ffffff;
        box-sizing: border-box;
        transition: border-color 0.3s;
    }

    input[type="text"]:focus,
    input[type="email"]:focus,
    input[type="password"]:focus,
    textarea:focus,
    input[type="file"]:focus {
        border-color: #50e3c2;
        outline: none;
    }

    textarea {
        resize: vertical;
        min-height: 120px;
    }

    input[type="submit"] {
        background-color: #4a90e2;
        color: #ffffff;
        padding: 12px 24px;
        border: none;
        border-radius: 5px;
        font-size: 1.1em;
        cursor: pointer;
        transition: background-color 0.3s, transform 0.2s;
    }

    input[type="submit"]:hover {
        background-color: #357abd;
        transform: translateY(-2px);
    }

    @media (max-width: 600px) {
        .h1 {
            font-size: 1.8em;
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
<h1 align="center" class="h1">TournamentHead</h1>
  <table align="center">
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
      <td>Contact</td>
      <td><label for="number_txt"></label>
      <input type="text" name="number_txt" id="number_txt" pattern="[0-9]{10}" title="Contact number must be exactly 10 digits" required /></td>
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
      <td><label for="file_photo"></label>
      <input type="file" name="file_photo" id="file_photo" accept="image/*" required /></td>
    </tr>
    <tr>
      <td>Proof</td>
      <td><label for="file_proof"></label>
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