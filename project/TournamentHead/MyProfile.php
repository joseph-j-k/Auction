<?php include("Head.php"); ?>
<?php
include("../Assets/Connection/Connection.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>My Profile</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body{
        background: linear-gradient(90deg, #3b5998, #8b9dc3, #dfe3ee);
        background-size: 300% 300%;
        animation: gradientFlow 12s ease infinite;
        font-family: 'Segoe UI', Arial, sans-serif;
        min-height: 100vh;
    }

    @keyframes gradientFlow {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .card {
        background-color: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(12px);
        border: none;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
    }

    .rounded-circle {
        border: 3px solid #3b5998;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .rounded-circle:hover {
        transform: scale(1.05);
        box-shadow: 0 0 15px rgba(59, 89, 152, 0.5);
    }

    h3.text-center {
        color: #333;
        font-weight: 600;
        margin-bottom: 1.5rem;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
    }

    .list-group-item {
        background-color: transparent;
        border: none;
        border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        color: #333;
        font-size: 1.1rem;
        padding: 12px 15px;
        transition: background-color 0.3s ease;
    }

    .list-group-item strong {
        color: #3b5998;
    }

    .list-group-item:hover {
        background-color: rgba(59, 89, 152, 0.05);
    }

    .btn-primary {
        background-color: #3b5998;
        border-color: #3b5998;
        border-radius: 8px;
        padding: 8px 20px;
        font-size: 0.95rem;
        font-weight: 500;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }

    .btn-primary:hover {
        background-color: #2a4373;
        border-color: #2a4373;
        transform: translateY(-2px);
    }

    .btn-warning {
        background-color: #f7c948;
        border-color: #f7c948;
        border-radius: 8px;
        padding: 8px 20px;
        font-size: 0.95rem;
        font-weight: 500;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }

    .btn-warning:hover {
        background-color: #e0b438;
        border-color: #e0b438;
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
            font-size: 1.6rem;
        }

        .rounded-circle {
            width: 120px !important;
            height: 120px !important;
        }

        .list-group-item {
            font-size: 1rem;
            padding: 10px 12px;
        }
    }
</style>  
</head>

<body>
<?php
  $selQry="select * from tbl_tournamenthead where head_id='".$_SESSION['hid']."'";
  $selResult=$conn->query($selQry);
  $selRow=$selResult->fetch_assoc();
?>    
<br />
<div class="container d-flex justify-content-center align-items-center vh-100" style="margin-top: 80px">
  <div class="card shadow-lg p-4" style="max-width: 500px; width: 100%;">
    <div class="text-center mb-3">
      <img src="../Assets/File/TournamentheadDocs/Photo/<?php echo $selRow['head_photo']?>" 
           class="rounded-circle img-fluid shadow" 
           style="width: 150px; height: 150px; object-fit: cover;" alt="Profile Photo">
    </div>
    <h3 class="text-center mb-4">My Profile</h3>
    <ul class="list-group mb-3">
      <li class="list-group-item d-flex justify-content-between"><strong>Name:</strong> <?php echo $selRow['head_name']?></li>
      <li class="list-group-item d-flex justify-content-between"><strong>Email:</strong> <?php echo $selRow['head_email']?></li>
      <li class="list-group-item d-flex justify-content-between"><strong>Address:</strong> <?php echo $selRow['head_email']?></li>
    </ul>
    <div class="d-flex justify-content-around">
      <a href="EditProfile.php" class="btn btn-primary btn-sm">Edit Profile</a>
      <a href="Changepassword.php" class="btn btn-warning btn-sm">Change Password</a>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php include("Foot.php"); ?>