<?php include("Head.php") ?>
<?php
include("../Assets/Connection/Connection.php");
$cat_name="";
$cat_id="";
if(isset($_POST['btn_submit']))
{
    $category=$_POST['txt_category'];
    $hid=$_POST['hidden'];

    if($hid=="")
    {
        $insQry="INSERT INTO tbl_category(category_name) VALUES ('$category')";
        if($conn->query($insQry))
        {
            ?>
            <script>
            alert("Inserted Successfully");
            window.location="Category.php";
            </script>
            <?php
        }
    }
    else{
        $upQry="UPDATE tbl_category SET category_name='$category' WHERE category_id='$hid'";
        if($conn->query($upQry))
        {
            ?>
            <script>
            alert("Updated Successfully");
            window.location="Category.php";
            </script>
            <?php
        }
    }
}

if(isset($_GET['did']))
{
    $delQry="DELETE FROM tbl_category WHERE category_id='".$_GET['did']."'";
    if($conn->query($delQry))
    {
        ?>
        <script>
        alert("Deleted Successfully");
        window.location="Category.php";
        </script>
        <?php
    }
}

if(isset($_GET['eid']))
{
    $selQry="SELECT * FROM tbl_category WHERE category_id='".$_GET['eid']."'";
    $row=$conn->query($selQry);
    $data=$row->fetch_assoc();
    $cat_id=$data['category_id'];
    $cat_name=$data['category_name'];
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Category</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(45deg, #1e3c72, #2a5298, #a1c4fd, #c2e9fb, #1e3c72);
        animation: gradientMove 12s ease infinite;
        color: #2c3e50;
    }

    .h1 {
        text-align: center;
        color: #ffffff;
        font-size: 3em;
        font-weight: 800;
        margin: 50px 0;
        text-transform: uppercase;
        letter-spacing: 3px;
        text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.3);
        animation: fadeIn 1.2s ease-in-out;
    }

    table {
        width: 80%;
        max-width: 800px;
        margin: 0 auto 50px auto;
        border-collapse: separate;
        border-spacing: 0;
        background: rgba(255, 255, 255, 0.95);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 20px rgba(0,0,0,0.25);
        backdrop-filter: blur(10px);
        animation: slideUp 1s ease-out;
    }

    th, td {
        padding: 15px;
        text-align: center;
        border-bottom: 1px solid rgba(224, 224, 224, 0.5);
        font-size: 1.1em;
    }

    th {
        font-weight: 700;
        background: linear-gradient(45deg, #3498db, #2980b9);
        color: #fff;
        letter-spacing: 1px;
    }

    td:first-child, td:nth-child(2) {
        font-weight: 600;
        background: rgba(52, 152, 219, 0.1);
    }

    tr:last-child td {
        border-bottom: none;
    }

    tr:hover td {
        background: rgba(230, 243, 255, 0.7);
        transition: background 0.3s ease;
    }

    input[type="text"] {
        width: 100%;
        padding: 10px;
        border-radius: 8px;
        border: 1px solid #ccc;
        font-size: 1em;
        font-family: 'Poppins', sans-serif;
        transition: border 0.3s ease, box-shadow 0.3s ease;
    }

    input[type="text"]:focus {
        border-color: #3498db;
        box-shadow: 0 0 8px rgba(52,152,219,0.5);
        outline: none;
    }

    input[type="submit"], .btn-action {
        display: inline-block;
        padding: 10px 20px;
        border-radius: 8px;
        border: none;
        background: linear-gradient(45deg, #ff6b6b, #ff8e53);
        color: #fff;
        font-weight: 600;
        font-size: 1em;
        cursor: pointer;
        text-decoration: none;
        transition: transform 0.3s ease, box-shadow 0.3s ease, background 0.3s ease;
    }

    input[type="submit"]:hover, .btn-action:hover {
        transform: scale(1.05);
        box-shadow: 0 6px 12px rgba(0,0,0,0.3);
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

    /* Responsive */
    @media (max-width: 768px) {
        table { width: 95%; }
        td, th { font-size: 1em; padding: 12px; }
    }

    @media (max-width: 480px) {
        h1 { font-size: 1.6em; }
        td, th { font-size: 0.9em; padding: 8px; }
        input[type="submit"], .btn-action { padding: 8px 16px; font-size: 0.9em; }
    }
</style>
</head>

<body>
<form id="form1" name="form1" method="post">
<h1 class="h1" style="margin-top:150px">Category</h1>
<table>
  <tr>
    <td>Category</td>
    <input type="hidden" name="hidden" value="<?php echo $cat_id?>" />
    <td>
      <input type="text" name="txt_category" id="txt_category" value="<?php echo $cat_name?>"/>
    </td>
  </tr>
  <tr>
    <td colspan="2" align="center">
      <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
    </td>
  </tr>
</table>
</form>

<table>
  <tr>
    <th>SI NO</th>
    <th>Category Name</th>
    <th>Action</th>
  </tr>
  <?php
  $i=0;
  $selQry="SELECT * FROM tbl_category";
  $row=$conn->query($selQry);
  while($data=$row->fetch_assoc())
  {
      $i++;
  ?>
  <tr>
    <td><?php echo $i ?></td>
    <td><?php echo $data['category_name']?></td>
    <td>
      <a class="btn-action" href="Category.php?eid=<?php echo $data['category_id']?>">Edit</a>
      <a class="btn-action" href="Category.php?did=<?php echo $data['category_id']?>" onclick="return confirm('Are you sure?')">Delete</a>
    </td>
  </tr>
  <?php
  }
  ?>
</table>
</body>
</html>

<?php include("Foot.php") ?>
