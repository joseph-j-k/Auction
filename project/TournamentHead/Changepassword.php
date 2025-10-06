<?php include("Head.php"); ?>
<?php
include("../Assets/Connection/Connection.php");

$selquery="SELECT * FROM tbl_tournamenthead WHERE head_Id='".$_SESSION['hid']."'";
$data=$conn->query($selquery);
$row=$data->fetch_assoc();

if(isset($_POST['btn_submit'])){
    $oldpassword=$_POST['txt_oldpassword'];
    $newpassword=$_POST['txt_newpassword'];
    $retypepassword=$_POST['txt_retypepassword'];

    if($oldpassword==$row['head_password']){
        if($newpassword==$retypepassword){
            $updateQuery="UPDATE tbl_tournamenthead SET head_password='".$newpassword."' WHERE head_id='".$_SESSION['hid']."' ";
            if($conn->query($updateQuery)){
                ?>
                <script>
                alert("Password updated");
                window.location="myprofile.php";
                </script>
                <?php
            }
        } else {
            echo "<div class='alert alert-danger text-center'>New Password & Retype Password do not match</div>";
        }
    } else {
        echo "<div class='alert alert-danger text-center'>Old Password is incorrect</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>Change Password</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body{
        background: linear-gradient(90deg, #3b5998, #8b9dc3, #dfe3ee);
        background-size: 300% 300%;
        animation: gradientShift 10s ease infinite;
        font-family: 'Segoe UI', Arial, sans-serif;
        min-height: 100vh;
    }

    @keyframes gradientShift {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .card {
        background-color: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border: none;
        border-radius: 12px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.25);
    }

    h3.text-center {
        color: #2d3436;
        font-weight: 600;
        margin-bottom: 1.5rem;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
    }

    .form-control {
        border: 2px solid #dfe6e9;
        border-radius: 8px;
        padding: 12px;
        font-size: 1rem;
        background-color: rgba(255, 255, 255, 0.8);
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .form-control:focus {
        border-color: #1dd1a1;
        box-shadow: 0 0 0 0.2rem rgba(29, 209, 161, 0.25);
        outline: none;
    }

    .form-label {
        color: #2d3436;
        font-weight: 500;
    }

    .btn-success {
        background-color: #1dd1a1;
        border-color: #1dd1a1;
        border-radius: 8px;
        padding: 12px;
        font-size: 1rem;
        font-weight: 500;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }

    .btn-success:hover {
        background-color: #10ac84;
        border-color: #10ac84;
        transform: translateY(-2px);
    }

    .container {
        padding: 20px;
    }

    @media (max-width: 576px) {
        .card {
            margin: 10px;
            padding: 1.5rem;
        }

        h3 {
            font-size: 1.5rem;
        }

        .form-control {
            font-size: 0.95rem;
            padding: 10px;
        }

        .btn-success {
            padding: 10px;
            font-size: 0.95rem;
        }
    }
</style>
</head>
<body>
<br />
<div class="container d-flex justify-content-center align-items-center vh-100" style="margin-top: 80px">
  <div class="card shadow-lg p-4" style="max-width: 400px; width: 100%;">
    <h3 class="text-center mb-4">Change Password</h3>
    <form method="post">
      <div class="mb-3">
        <label for="txt_oldpassword" class="form-label">Old Password</label>
        <input type="password" class="form-control" name="txt_oldpassword" id="txt_oldpassword" required>
      </div>
      <div class="mb-3">
        <label for="txt_newpassword" class="form-label">New Password</label>
        <input type="password" class="form-control" name="txt_newpassword" id="txt_newpassword" required>
      </div>
      <div class="mb-3">
        <label for="txt_retypepassword" class="form-label">Retype Password</label>
        <input type="password" class="form-control" name="txt_retypepassword" id="txt_retypepassword" required>
      </div>
      <div class="d-grid">
        <button type="submit" name="btn_submit" class="btn btn-primary">Update Password</button>
      </div>
    </form>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php include("Foot.php"); ?>
