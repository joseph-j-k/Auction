<?php
include("../Assets/Connection/Connection.php");

if(isset($_GET['aid'])) {
    $updqry="UPDATE tbl_manager SET manager_status = 1 WHERE manager_id ='".$_GET['aid']."'";
    if($conn->query($updqry)) {
        ?>
        <script>
        alert("Verified");
        window.location="AcceptedTeamManager.php";
        </script>
        <?php
    }
}

if(isset($_GET['rid'])) {
    $updqry="UPDATE tbl_manager SET manager_status = 2 WHERE manager_id ='".$_GET['rid']."'";
    if($conn->query($updqry)) {
        ?>
        <script>
        alert("Rejected");
        window.location="RejectTeamManager.php";
        </script>
        <?php
    }
}
?>

<?php include("Head.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>Manager Verification</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body{
        background: linear-gradient(135deg, #2c3e50, #3498db, #7f8c8d);
        background-size: 300% 300%;
        animation: gradientShift 12s ease infinite;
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

    .table-responsive {
        border-radius: 8px;
        overflow: hidden;
    }

    .table {
        background-color: rgba(255, 255, 255, 0.95);
        border-collapse: separate;
        border-spacing: 0;
    }

    .table-dark {
        background-color: #2c3e50;
        --bs-table-bg: #2c3e50;
    }

    .table-dark th {
        color: #fff;
        font-weight: 600;
    }

    .table-striped tbody tr:nth-of-type(odd) {
        background-color: rgba(0, 0, 0, 0.05);
    }

    .table-bordered td, .table-bordered th {
        border: 1px solid rgba(0, 0, 0, 0.1);
    }

    .img-thumbnail {
        border: 2px solid #3498db;
        border-radius: 8px;
        transition: transform 0.3s ease;
    }

    .img-thumbnail:hover {
        transform: scale(1.1);
    }

    .btn-success {
        background-color: #2ecc71;
        border-color: #2ecc71;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 0.9rem;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }

    .btn-success:hover {
        background-color: #27ae60;
        border-color: #27ae60;
        transform: translateY(-2px);
    }

    .btn-danger {
        background-color: #e74c3c;
        border-color: #e74c3c;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 0.9rem;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }

    .btn-danger:hover {
        background-color: #c0392b;
        border-color: #c0392b;
        transform: translateY(-2px);
    }

    .container {
        padding: 40px 20px;
    }

    @media (max-width: 576px) {
        .card {
            margin: 10px;
            padding: 1.5rem;
        }

        h3 {
            font-size: 1.5rem;
        }

        .table {
            font-size: 0.85rem;
        }

        .img-thumbnail {
            width: 60px !important;
            height: 60px !important;
        }

        .btn-success, .btn-danger {
            padding: 5px 10px;
            font-size: 0.8rem;
        }
    }
</style>
</head>

<body>
<br />
<div class="container py-5" style="margin-top: 80px">
  <div class="card shadow-lg p-4">
    <h3 class="text-center mb-4">Manager List</h3>
    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle text-center">
        <thead class="table-dark">
          <tr>
            <th>SI NO</th>
            <th>Name</th>
            <th>Email</th>
            <th>Address</th>
            <th>Photo</th>
            <th>Proof</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
        <?php
        $i=0;
        $selQry="SELECT * FROM tbl_manager WHERE manager_status = 0";
        $row=$conn->query($selQry);
        while($data=$row->fetch_assoc()) {
            $i++;
        ?>
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $data['manager_name']?></td>
            <td><?php echo $data['manager_email']?></td>
            <td><?php echo $data['manager_address']?></td>
            <td>
              <img src="../Assets/File/ManagerDocs/Photo/<?php echo $data['manager_photo']?>" 
                   class="img-thumbnail" style="width:100px; height:100px; object-fit:cover;">
            </td>
            <td>
              <img src="../Assets/File/ManagerDocs/Proof/<?php echo $data['manager_proof']?>" 
                   class="img-thumbnail" style="width:100px; height:100px; object-fit:cover;">
            </td>
            <td>
              <a href="VerifyTeamManager.php?aid=<?php echo $data['manager_id']?>" 
                 class="btn btn-success btn-sm me-2">Accept</a>
              <a href="VerifyTeamManager.php?rid=<?php echo $data['manager_id']?>" 
                 class="btn btn-danger btn-sm">Reject</a>
            </td>
          </tr>
        <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php include("Foot.php"); ?>
