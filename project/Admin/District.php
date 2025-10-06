<?php
include("../Assets/Connection/Connection.php");
$dis_name="";
$dis_id="";
if(isset($_POST['btn_submit']))
{
	$district=$_POST['txt_district'];
	$hid=$_POST['hidden'];
	
	if($hid=="")
	{
	$insQry="insert into tbl_district(district_name) values ('".$district."')";
	if($conn->query($insQry))
	{
		?>
<script>
		alert("Inserted Successfully");
		window.location="District.php";
		</script>
<?php
	}
}
else{
	$upQry="update tbl_district set district_name='".$district."' where district_id='".$hid."'";
	if($conn->query($upQry))
	{
		?>
<script>
		alert("Updated Successfully");
		window.location="District.php";
		</script>
<?php
	}
}
}
		


if(isset($_GET['did']))
{
	$delQry="delete from tbl_district where district_id='".$_GET['did']."'";
if($conn->query($delQry))
	{
		?>
<script>
		alert("Deleted Successfully");
		window.location="District.php";
		</script>
<?php
	}	
}
if(isset($_GET['eid']))
{
	$selQry="select * from tbl_district where district_id='".$_GET['eid']
	."'";
	$row=$conn->query($selQry);
	$data=$row->fetch_assoc();
	$dis_id=$data['district_id'];
	$dis_name=$data['district_name'];
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>District</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <h1 align="center">District</h1>
  <table border="1" align="center">
    <tr>
      <td>District Name</td>
      <input type="hidden" name="hidden" value="<?php echo $dis_id?>" />
      <td><label for="txt_district"></label>
        <input type="text" name="txt_district" id="txt_district" value="<?php echo $dis_name?>" /></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
          <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </td>
    </tr>
  </table>
  </div>
</form>
<table border="1" align="center">
  <tr>
    <td>SI NO</td>
    <td>District</td>
    <td>Action</td>
  </tr>
  <?php
  $i=0;
  $selQry="select * from tbl_district";
  $row=$conn->query($selQry);
  while($data=$row->fetch_assoc())
  {
	  $i++;
  ?>
  <tr>
    <td><?php echo $i; ?></td>
    <td><?php echo $data['district_name']?></td>
    <td> 
    <a href="District.php?eid=<?php echo $data['district_id']?>">Edit</a>
    <a href="District.php?did=<?php echo $data['district_id']?>">Delete</a>
    </td>
  </tr>
  <?php
  }
  ?>
</table>
<p>&nbsp;</p>
</body>
</html>