<?php
include("../Assets/Connection/Connection.php");
if(isset($_POST['btn_submit']))
{
	$name=$_POST['txt_name'];
	$email=$_POST['txt_email'];
	$password=$_POST['txt_password'];
	$hiddenId = $_POST['txt_hidden'];
	if($hiddenId == "")
	{
	$insQry="insert into tbl_admin(admin_name,admin_email,admin_password) values('".$name."','".$email."',
'".$password."')";
	if($conn->query($insQry))
	{
		?>
        <script>
		alert("Inserted Successfully");
		window.location="AdminRegistration.php";
		</script>
        <?php
	}
	}else{
		
			$insQry="update tbl_admin set admin_name = '".$name."', admin_email = '".$email."', admin_password = '".$password."' where admin_id  = '".$hiddenId."'";
	if($conn->query($insQry))
	{
		?>
        <script>
		alert("Updated Successfully");
		window.location="AdminRegistration.php";
		</script>
        <?php
	}
		
	}
}
if(isset($_GET['did']))
{
	$delQy="delete from tbl_admin where admin_id='".$_GET['did']."'";
	if($conn->query($delQy))
	{
		?>
        <script>
		alert("Deleted Successfully");
		window.location="AdminRegistration.php";
		</script>
        <?php
	}
}

$admin_id="";
$admin_name="";
$admin_email="";
$admin_password="";
if(isset($_GET['eid']))
{
	$selQy="select * from tbl_admin where admin_id='".$_GET['eid']."'";
	$data=$conn->query($selQy);
	if($row = $data->fetch_assoc())
	{
		$admin_id = $row['admin_id'];
		$admin_name = $row['admin_name'];
		$admin_email = $row['admin_email'];
		$admin_password = $row['admin_password'];
	}
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Admin Registration</title>
</head>
<body>
<form id="form1" name="form1" method="post" action="">
  <h1 align="center">Admin Registration</h1>
  <table border="1" align="center">
    <tr>
      <td>Name</td>
      <td><label for="txt_name"></label>
      <input type="hidden" name="txt_hidden" id="txt_hidden" value="<?php echo $admin_id ?>"/>
      <input type="text" name="txt_name" id="txt_name" value="<?php echo $admin_name ?>"/></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><label for="txt_email"></label>
      <input type="text" name="txt_email" id="txt_email" value="<?php echo $admin_email ?>"/></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><label for="txt_password"></label>
      <input type="text" name="txt_password" id="txt_password" value="<?php echo $admin_password ?>"/></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
        <input type="submit" name="btn_cancel" id="btn_cancel" value="cancel" />
      </td>
    </tr>
  </table>
  <table border="1" align="center">
    <tr>
      <td>Sl.no</td>
      <td>Name</td>
      <td>Email</td>
      <td>Password</td>
      <td>Action</td>
    </tr>
    <?php
	$i=0;
	$selAdmin="select * from tbl_admin";
	$selResult=$conn->query($selAdmin);
	while($selRow=$selResult->fetch_assoc())
	{
		$i++;
	?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $selRow['admin_name']?></td>
      <td><?php echo $selRow['admin_email']?></td>
      <td><?php echo $selRow['admin_password']?></td>
      <td>
     <a href="AdminRegistration.php?eid=<?php echo $selRow['admin_id']?>">Edit</a>
	 <a href="AdminRegistration.php?did=<?php echo $selRow['admin_id']?>">Delete</a>
      </td>
    </tr>
    <?php
	}
	?>
  </table>
  <p>&nbsp;</p>
</form>
</body>
</html>


