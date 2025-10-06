<?php include("Head.php") ?>
<?php
include("../Assets/Connection/Connection.php");
if(isset($_POST['btn_submit']))
{
    $subcategory=$_POST['txt_subcategory'];
    $category=$_POST['sel_category'];
    $insQry="INSERT INTO tbl_subcategory(category_id,subcategory_name) VALUES ('$category','$subcategory')";
    if($conn->query($insQry))
    {
        ?>
        <script>
        alert("Inserted Successfully");
        window.location="subcategory.php";
        </script>
        <?php
    }
}
if(isset($_GET['did']))
{
    $delQy="DELETE FROM tbl_subcategory WHERE subcategory_id='".$_GET['did']."'";
    if($conn->query($delQy))
    {
        ?>
        <script>
        alert("Deleted Successfully");
        window.location="subcategory.php";
        </script>
        <?php
    }
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>SubCategory</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(45deg, #1e3c72, #2a5298, #a1c4fd, #c2e9fb, #1e3c72);
        background-size: 300% 300%;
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
        max-width: 900px;
        margin: 20px auto 50px auto;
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

    select, input[type="text"] {
        width: 100%;
        padding: 10px;
        border-radius: 8px;
        border: 1px solid #ccc;
        font-size: 1em;
        font-family: 'Poppins', sans-serif;
        transition: border 0.3s ease, box-shadow 0.3s ease;
    }

    select:focus, input[type="text"]:focus {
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
<form id="form1" name="form1" method="post" action="SubCategory.php">
<h1 class="h1" style="margin-top:150px">Sub-Category</h1>
<table>
    <tr>
      <td>Category</td>
      <td>
        <select name="sel_category">
            <option>--Select Category--</option>
            <?php
            $selCategory="SELECT * FROM tbl_category";
            $selResult=$conn->query($selCategory);
            while($selRow=$selResult->fetch_assoc())
            {
            ?>
            <option value="<?php echo $selRow['category_id']?>"><?php echo $selRow['category_name']?></option>
            <?php
            }
            ?>
        </select>
      </td>
    </tr>
    <tr>
      <td>Sub-Category</td>
      <td><input type="text" name="txt_subcategory" id="txt_subcategory" /></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </td>
    </tr>
</table>

<table>
    <tr>
      <th>Sl.no</th>
      <th>Category</th>
      <th>Subcategory</th>
      <th>Action</th>
    </tr>
    <?php
    $i=0;
    $selsubcategory="SELECT * FROM tbl_subcategory s INNER JOIN tbl_category c ON c.category_id=s.category_id";
    $selResult=$conn->query($selsubcategory);
    while($selRow=$selResult->fetch_assoc())
    {
        $i++;
    ?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $selRow['category_name']?></td>
      <td><?php echo $selRow['subcategory_name']?></td>
      <td>
        <a class="btn-action" href="SubCategory.php?did=<?php echo $selRow['subcategory_id']?>" onclick="return confirm('Are you sure?')">Delete</a>
      </td>
    </tr>
    <?php
    }
    ?>
</table>
</form>
</body>
</html>
<?php include("Foot.php") ?>