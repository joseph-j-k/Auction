<?php
$ServerName="localhost";
$UserName="root";
$Password="";
$DBname="db_shibil";
$conn=mysqli_connect($ServerName,$UserName,$Password,$DBname);
if(!$conn)
{
	echo "not connected";
}
?>  