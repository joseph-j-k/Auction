<?php include("Head.php"); ?>
<?php
include("../Assets/Connection/Connection.php");
if(isset($_POST['btn_submit']))
{
	$content=$_POST['txt_content'];
	$insQry="insert into tbl_feedback(feedback_Content,manager_id) values('".$content."','".$_SESSION['mid']."')";
	if($conn->query($insQry))
	{
		?>
        <script>
		alert("Inserted Successfully");
		window.location="feedback.php";
		</script>
        <?php
     }
}
if(isset($_GET['did']))
{
	$delQy="delete from tbl_feedback where feedback_id='".$_GET['did']."'";
	if($conn->query($delQy))
	{
		?>
        <script>
		alert("Deleted Successfully");
		window.location="feedback.php";
		</script>
        <?php
	}
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Feedback Page</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap">
<style>
/* General Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* Body Styling (Provided by User) */
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(45deg, #1e3c72, #2a5298, #a1c4fd, #c2e9fb, #1e3c72);
    background-size: 300% 300%;
    animation: gradientMove 12s ease infinite;
    color: #2c3e50;
}

/* Gradient Animation */
@keyframes gradientMove {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* Form Container */
form#form1 {
    max-width: 700px;
    width: 100%;
    background-color: rgba(255, 255, 255, 0.95);
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
    backdrop-filter: blur(5px);
}

/* Table Styling */
table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    margin-bottom: 30px;
    border-radius: 8px;
    overflow: hidden;
}

table, th, td {
    border: none;
}

td {
    padding: 15px;
    text-align: left;
    background-color: #000000ff;
    transition: background-color 0.3s;
}

tr:nth-child(even) td {
    background-color: #f8fafc;
}

tr:hover td {
    background-color: #e6f0fa;
}

/* Form Table Specifics */
table:first-of-type {
    margin-bottom: 30px;
}

table:first-of-type td {
    vertical-align: middle;
    background-color: transparent;
}

/* Textarea Styling */
textarea#txt_content {
    width: 100%;
    padding: 12px;
    border: 2px solid #a1c4fd;
    border-radius: 8px;
    resize: vertical;
    font-size: 16px;
    font-family: 'Poppins', sans-serif;
    background-color: #f8fafc;
    transition: border-color 0.3s, box-shadow 0.3s;
}

textarea#txt_content:focus {
    outline: none;
    border-color: #2a5298;
    box-shadow: 0 0 8px rgba(42, 82, 152, 0.3);
}

/* Submit Button Styling */
input#btn_submit {
    background: linear-gradient(45deg, #2a5298, #1e3c72);
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 25px;
    cursor: pointer;
    font-size: 16px;
    font-weight: 600;
    font-family: 'Poppins', sans-serif;
    transition: transform 0.2s, box-shadow 0.2s;
}

input#btn_submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(30, 60, 114, 0.4);
}

/* Delete Link Styling */
a {
    color: #e63946;
    text-decoration: none;
    font-weight: 600;
    font-family: 'Poppins', sans-serif;
    transition: color 0.3s;
}

a:hover {
    color: #b71c1c;
    text-decoration: underline;
}

/* Table Header Styling */
table:last-of-type tr:first-child {
    background: linear-gradient(45deg, #2a5298, #1e3c72);
    color: white;
}

table:last-of-type tr:first-child td {
    font-weight: 600;
    font-size: 16px;
    padding: 15px;
}

/* Responsive Design */
@media (max-width: 600px) {
    body {
        padding: 20px;
    }

    table, th, td {
        font-size: 14px;
    }

    input#btn_submit {
        width: 100%;
        padding: 12px;
    }

    textarea#txt_content {
        cols: 30;
        font-size: 14px;
    }

    form#form1 {
        padding: 20px;
    }
}
</style>
</head>

<body>
<br />
<h1 align="center" style="margin-top:150px; margin-left: 50px; font-size: 100px">Feedback</h1>
<form id="form1" name="form1" method="post" action="" style="margin-left: 250px">
  <table width="200" border="1">
    <tr>
      <td>Content</td>
      <td><label for="txt_content"></label>
      <textarea name="txt_content" id="txt_content" cols="45" rows="5"></textarea></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
  </table>
  <table width="200" border="1">
    <tr>
      <td>Sl.no</td>
      <td>Content</td>
      <td>Action</td>
    </tr>
    <?php
	$i=0;
	$selQry="select * from tbl_feedback where manager_id='".$_SESSION['mid']."'";
	$selResult=$conn->query($selQry);
	while($selRow=$selResult->fetch_assoc())
	{
		$i++
	?>    
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $selRow['feedback_content']?></td>
      <td>
      <a href="Feedback.php?did=<?php echo $selRow['feedback_id']?>">Delete</a>
      </td>
    </tr>
    <?php
	}
	?>
  </table>
</form>
<p style="margin-bottom:150px"></p>
</body>
</html>
<?php include("Foot.php"); ?>