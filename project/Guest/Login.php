<?php include("Head.php") ?>

<?php
session_start();
include("../Assets/Connection/Connection.php");

if (isset($_POST['btn_submit'])) {
    $email = $_POST['txt_email'];
    $pswd = $_POST['txt_pswd'];

    // Manager login
    $selQuery = "SELECT * FROM tbl_manager WHERE manager_email='" . $email . "' AND manager_password='" . $pswd . "'";
    $row = $conn->query($selQuery);

    if ($data = $row->fetch_assoc()) {
        $_SESSION['mid'] = $data['manager_id'];
        $_SESSION['mname'] = $data['manager_name'];
        header("location:../Manager/ManagerHome.php");
        exit;
    }

    // Tournament Head login
    $selQuery = "SELECT * FROM tbl_tournamenthead WHERE head_email='" . $email . "' AND head_password='" . $pswd . "'";
    $row = $conn->query($selQuery);

    if ($data = $row->fetch_assoc()) {
        $_SESSION['hid'] = $data['head_id'];
        $_SESSION['hname'] = $data['head_name'];

        if ($data["head_status"] == 1) {
            header("location:../Tournamenthead/TournamentHome.php");
            exit;
        } else {
            echo "<div class='alert alert-warning text-center mt-3'>Please Contact Admin For Approval</div>";
        }
    } else {
        echo "<script>
                alert('Invalid');
                window.location='Login.php';
              </script>";
    }



    // Tournament Head login
    $selQuery = "SELECT * FROM tbl_admin WHERE admin_email='" . $email . "' AND admin_password='" . $pswd . "'";
    $row = $conn->query($selQuery);

    if ($data = $row->fetch_assoc()) {
        $_SESSION['aid'] = $data['admin_id'];
        $_SESSION['aname'] = $data['admin_name'];
            header("location:../Admin/Dashboard.php");
    } else {
        echo "<script>
                alert('Invalid');
                window.location='Login.php';
              </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body{
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      background-size: 300% 300%;
      animation: gradientShift 10s ease infinite;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      min-height: 100vh;
    }

    @keyframes gradientShift {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .card {
      background-color: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      border: none;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
      border-radius: 15px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;

    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 40px rgba(0, 0, 0, 0.25);
    }

    h3.text-center {
      color: #333;
      font-weight: 600;
      margin-bottom: 1.5rem;
      text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
    }

    .form-control {
      border: 2px solid #e9ecef;
      border-radius: 8px;
      padding: 12px;
      font-size: 1rem;
      transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .form-control:focus {
      border-color: #667eea;
      box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
      outline: none;
    }

    .form-label {
      color: #495057;
      font-weight: 500;
    }

    .btn-primary {
      background-color: #667eea;
      border-color: #667eea;
      border-radius: 8px;
      padding: 12px;
      font-size: 1rem;
      font-weight: 500;
      transition: background-color 0.3s ease, transform 0.2s ease;
    }

    .btn-primary:hover {
      background-color: #5a6fd8;
      border-color: #5a6fd8;
      transform: translateY(-1px);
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
    }
  </style>
</head>
<body>

  <div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-lg p-4" style="max-width: 400px; width: 100%;">
      <h3 class="text-center mb-4">Login</h3>
      <form method="post" novalidate> <!-- novalidate can be removed if you want browser default messages -->
        <div class="mb-3">
          <label for="txt_email" class="form-label">Email</label>
          <input type="email" class="form-control" name="txt_email" id="txt_email" placeholder="Enter Email" required 
                 pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$" 
                 title="Please enter a valid email address (e.g., user@example.com)" 
                 style="color:black !important">
        </div>
        <div class="mb-3">
          <label for="txt_pswd" class="form-label">Password</label>
          <input type="password" class="form-control" name="txt_pswd" id="txt_pswd" placeholder="Enter Password" required 
                 pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d@$!%*?&]{8,}$" 
                 title="Password must be at least 8 characters long and include at least one uppercase letter, one lowercase letter, and one number" 
                 style="color:black !important">
        </div>
        <div class="d-grid">
          <button type="submit" name="btn_submit" class="btn btn-primary">Login</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Optional: Custom JavaScript for better validation feedback -->
  <script>
    // Add custom validation message display if needed
    const form = document.querySelector('form');
    form.addEventListener('submit', function(event) {
      if (!form.checkValidity()) {
        event.preventDefault();
        // You can add custom alert or styling here
        alert('Please fill out the form correctly.');
      }
    });
  </script>
</body>
</html>

<?php include("Foot.php") ?>