<?php
session_start();
if(!(isset($_SESSION['hid']) && !empty($_SESSION['hid']))) {
    header("location:../index.php");
}
?>