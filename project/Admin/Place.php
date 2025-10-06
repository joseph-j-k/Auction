<?php
include("../Assets/Connection/Connection.php");
if(isset($_POST['btn_submit']))
{
	$place=$_POST['txt_place'];
	$district=$_POST['slc_district'];
	$hid=$_POST['hidden'];
	
	if($hid=="")
	{
	$insQry="insert into tbl_place(place_name,district_id) values ('".$place."','".$district."')";
	if($conn->query($insQry))
	{
		//echo "inserted";
		?>
        <script>
		alert("Inserted Successfully");
		window.location="Place.php";
		</script>
        <?php
	}
	}
		else{
	$upQry="update tbl_place set place_name='".$place."' where place_id='".$hid."'";
	if($conn->query($upQry))
	{
		?>
        <script>
		alert("Updated Successfully");
		window.location="Place.php";
		</script>
        <?php
	}
	}
}


if(isset($_GET['did']))
{
	$delQry="delete from tbl_place where place_id='".$_GET['did']."'";
if($conn->query($delQry))
	{
		//echo "deleted";
		?>
        <script>
		alert("Deleted Successfully");
		window.location="Place.php";
		</script>
        <?php
	}	
}

$place_id="";
$place_name="";
if(isset($_GET['eid']))
{
	$selQry="select * from tbl_place where place_id='".$_GET['eid']
	."'";
	$row=$conn->query($selQry);
	$data=$row->fetch_assoc();
	$place_id=$data['place_id'];
	$place_name=$data['place_name'];
}

?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Place</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
<h1 align="center">Place</h1>
  <table border="1" align="center">
    <tr>
      <td>District</td>
      <td><label for="slc_district"></label>
        <select name="slc_district" id="slc_district">
        <option>Select District</option>
        <?php
		  $selQry="select * from tbl_district";
		  $row=$conn->query($selQry);
		  while($data=$row->fetch_assoc())
		  {
		  ?>
          <option value="<?php echo $data['district_id'] ?>"><?php echo $data['district_name'] ?></option>
          <?php
		  }
		  ?>
      </select></td>
    </tr>
    <tr>
      <td>Place</td>
      <input type="hidden" name="hidden" value="<?php echo $place_id?>" />
      
      <td><label for="txt_place"></label>
      <input type="text" name="txt_place" id="txt_place" value="<?php echo $place_name ?>" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />        
        <input type="submit" name="btn_cancel" id="btn_cancel" value="cancel" />
      </div></td>
    </tr>
  </table>
</form>
<table border="1" align="center">
  <tr>
    <td>SI.NO</td>
    <td>District</td>
    <td>Place</td>
    <td>Actions</td>
  </tr>
  <?php
  $i=0;
  $selQry="select * from tbl_place p INNER JOIN tbl_district  d on p.district_id = d.district_id";
  $row=$conn->query($selQry);
  while($data=$row->fetch_assoc())
  {
	  $i++;
  ?>
  <tr>
    <td><?php echo $i ?></td>
    <td><?php echo $data['district_name']?></td>
    <td><?php echo $data['place_name']?></td>
    <td>
    <a href="Place.php?eid=<?php echo $data['place_id']?>">Edit</a>
    <a href="Place.php?did=<?php echo $data['place_id']?>">Delete</a>
    </td>
  </tr>
  <?php
  }
  ?>
</table>
<p>&nbsp;</p>
</body>
</html>