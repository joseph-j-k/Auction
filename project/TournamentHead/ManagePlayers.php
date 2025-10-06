<?php include("Head.php"); ?>
<?php
include("../Assets/Connection/Connection.php");
if(isset($_POST['btn_submit'])) {
    $name=$_POST['txt_name'];
    $details=$_POST['txt_details'];
    $subcategory_id=$_POST['sel_subcategory'];
    $achievement=$_POST['txt_achievements'];
    $base=$_POST["txt_basepoint"];

    $photo=$_FILES['file_photo']['name'];
    $temp=$_FILES['file_photo']['tmp_name'];
    move_uploaded_file($temp,"../Assets/File/playerDocs/Photo/".$photo);

    $insQry="INSERT INTO tbl_player
    (player_name, player_details, player_acheivements, subcategory_id, player_photo, player_basepoint, head_id) 
    VALUES('".$name."','".$details."','".$achievement."', '".$subcategory_id."','".$photo."', '".$base."', '".$_SESSION["hid"]."')";
    
    if($conn->query($insQry)) {
        ?>
        <script>
            alert("Inserted");
            window.location="ManagePlayers.php";
        </script>
        <?php
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>Add Players</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body{
        background: linear-gradient(90deg, #3b5998, #8b9dc3, #dfe3ee);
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

    .form-control, .form-select {
        border: 2px solid #dfe6e9;
        border-radius: 8px;
        padding: 12px;
        font-size: 1rem;
        background-color: rgba(255, 255, 255, 0.8);
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
        color: black !important;
    }

    .form-control:focus, .form-select:focus {
        border-color: #ff9f43;
        box-shadow: 0 0 0 0.2rem rgba(255, 159, 67, 0.25);
        outline: none;
    }

    .form-label {
        color: #2d3436;
        font-weight: 500;
    }

    .btn-success {
        background-color: #ff9f43;
        border-color: #ff9f43;
        border-radius: 8px;
        padding: 12px;
        font-size: 1rem;
        font-weight: 500;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }

    .btn-success:hover {
        background-color: #e88c30;
        border-color: #e88c30;
        transform: translateY(-2px);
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
        background-color: #2d3436;
        --bs-table-bg: #2d3436;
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
        border: 2px solid #ff9f43;
        border-radius: 8px;
        transition: transform 0.3s ease;
    }

    .img-thumbnail:hover {
        transform: scale(1.1);
    }

    .btn-danger {
        background-color: #ee5253;
        border-color: #ee5253;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 0.9rem;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }

    .btn-danger:hover {
        background-color: #d43f40;
        border-color: #d43f40;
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

        .form-control, .form-select {
            font-size: 0.95rem;
            padding: 10px;
        }

        .btn-success, .btn-danger {
            padding: 10px;
            font-size: 0.9rem;
        }

        .table {
            font-size: 0.85rem;
        }

        .img-thumbnail {
            width: 60px !important;
            height: 60px !important;
        }
    }
</style>
</head>

<body>
  <br />
  <div class="container py-5" style="margin-top: 80px">
    <div class="card shadow-lg p-4 mb-5">
      <h3 class="text-center mb-4">Add Players</h3>
      <form  method="post" enctype="multipart/form-data">
        <div class="mb-3">
          <label for="txt_name" class="form-label">Name</label>
          <input type="text" name="txt_name" id="txt_name" class="form-control" required>
        </div>
        
        <div class="mb-3">
          <label for="txt_details" class="form-label">Details</label>
          <input type="text" name="txt_details" id="txt_details" class="form-control" required>
        </div>
        
        <div class="mb-3">
          <label for="sel_category" class="form-label">Category</label>
          <select name="sel_category" id="sel_category" class="form-select" onchange="getSubcategory(this.value)" required>
            <option value="">Select Category</option>
            <?php
          $selCategory="SELECT * FROM tbl_category";
          $selResult=$conn->query($selCategory);
          while($selRow=$selResult->fetch_assoc()) {
            ?>
          <option value="<?php echo $selRow['category_id']?>"><?php echo $selRow['category_name']?></option>
          <?php } ?>
        </select>
      </div>
      
      <div class="mb-3">
        <label for="sel_subcategory" class="form-label">Subcategory</label>
        <select name="sel_subcategory" id="sel_subcategory" class="form-select" required>
          <option value="">Select Subcategory</option>
        </select>
      </div>
      
      <div class="mb-3">
        <label for="txt_achievements" class="form-label">Achievements</label>
        <input type="text" name="txt_achievements" id="txt_achievements" class="form-control">
      </div>
      
      <div class="mb-3">
        <label for="file_photo" class="form-label">Photo</label>
        <input type="file" name="file_photo" id="file_photo" class="form-control" required>
      </div>
      
      <div class="mb-3">
        <label for="txt_basepoint" class="form-label">Base Point</label>
        <input type="number" name="txt_basepoint" id="txt_basepoint" class="form-control" required>
      </div>
      
      <div class="d-grid">
        <button type="submit" name="btn_submit" class="btn btn-success">Submit</button>
      </div>
    </form>
  </div>
  
  <!-- Players List -->
  <div class="card shadow-lg p-4">
    <h3 class="mb-4">Player List</h3>
    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle text-center">
        <thead class="table-dark">
          <tr>
            <th>SLNO</th>
            <th>Photo</th>
            <th>Name</th>
            <th>Details</th>
            <th>Base Point</th>
            <th>Category</th>
            <th>Sub-Category</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php 
        $i=0;
        $selectPlayer = "SELECT * FROM tbl_player p 
                         INNER JOIN tbl_subcategory s ON s.subcategory_id = p.subcategory_id 
                         INNER JOIN tbl_category c ON c.category_id = s.category_id ORDER BY p.player_id desc";
        $row = $conn -> query($selectPlayer);
        while($data = $row -> fetch_assoc()) {
          $i++;
          ?>
          <tr>
            <td><?php echo $i ?></td>
            <td><img src="../Assets/File/Playerdocs/Photo/<?php echo $data["player_photo"] ?>" class="img-thumbnail" style="width:80px;height:80px;object-fit:cover;"></td>
            <td><?php echo $data["player_name"] ?></td>
            <td><?php echo $data["player_details"] ?></td>
            <td><?php echo $data["player_basepoint"] ?></td>
            <td><?php echo $data["category_name"] ?></td>
            <td><?php echo $data["subcategory_name"] ?></td>
            <td>
              <a href="Player.php?did=<?php echo $data['player_id']?>" class="btn btn-danger btn-sm">Delete</a>
            </td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script src="../Assets/JQuery/JQuery.js"></script>
<script>
function getSubcategory(did) {
  $.ajax({
    url:"../Assets/AjaxPages/AjaxSubcategory.php",
    data:{did:did},
    success:function(response){
      $('#sel_subcategory').html(response);
    }
  })
}
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php include("Foot.php"); ?>
