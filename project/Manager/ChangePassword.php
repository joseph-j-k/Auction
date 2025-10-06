<?php
include("../Assets/Connection/Connection.php");
?>
<?php include("Head.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Change Password</title>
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

    input[type="text"], input[type="password"] {
        width: 100%;
        padding: 12px;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        font-size: 1em;
        background: rgba(255, 255, 255, 0.8);
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    input[type="text"]:focus, input[type="password"]:focus {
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

    /* Error messages */
    p {
        color: #e74c3c;
        font-weight: 500;
        text-align: center;
        margin: 10px 0;
        font-size: 1.1em;
        animation: fadeIn 0.5s ease-in-out;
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

        input[type="text"], input[type="password"] {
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

        input[type="text"], input[type="password"] {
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
$selquery="select * from tbl_manager where manager_id='".$_SESSION['mid']."'";
$data=$conn->query($selquery);
$row=$data->fetch_assoc();
if(isset($_POST['btn_submit'])){
    $oldpass=$_POST['txt_oldpassword'];
    $newpass=$_POST['txt_newpassword'];
    $retypepass=$_POST['txt_retypepassword'];
    if($oldpass==$row['manager_password']){
        if($newpass==$retypepass){
            $upateQuery="update tbl_manager set manager_password='".$newpass."' where manager_id='".$_SESSION['mid']."'";
            if($conn->query($upateQuery)) {
                ?>
                <script>
                    alert("Password updated");
                    window.location="myprofile.php";
                </script>
                <?php
            }
        } else {
            echo "<p>Passwords do not match</p>";
        }
    } else {
        echo "<p>Invalid password</p>";
    }
}
?>
<br />
<h1 align="center" style="margin-top:150px">Change Password</h1>
<form id="form1" name="form1" method="post" action="">
  <table>
    <tr>
      <td>Old Password</td>
      <td><label for="txt_oldpassword"></label>
      <input type="password" name="txt_oldpassword" id="txt_oldpassword" /></td>
    </tr>
    <tr>
      <td>New Password</td>
      <td><label for="txt_newpassword"></label>
      <input type="password" name="txt_newpassword" id="txt_newpassword" /></td>
    </tr>
    <tr>
      <td>Retype Password</td>
      <td><label for="txt_retypepassword"></label>
      <input type="password" name="txt_retypepassword" id="txt_retypepassword" /></td>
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