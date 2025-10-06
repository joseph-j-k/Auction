<?php
include("../Assets/Connection/Connection.php");
?>
<?php include("Head.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>View Allocated Total Points</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(45deg, #1e3c72, #2a5298, #a1c4fd, #c2e9fb, #1e3c72);
        background-size: 300% 300%;
        animation: gradientMove 12s ease infinite;
        color: #2c3e50;
    }

    h1 {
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
        width: 90%;
        max-width: 800px;
        margin: 0 auto 100px auto;
        border-collapse: separate;
        border-spacing: 0;
        background: rgba(255, 255, 255, 0.95);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.25);
        backdrop-filter: blur(10px);
        animation: slideUp 1s ease-out;
    }

    th, td {
        padding: 15px;
        text-align: center;
        border-bottom: 1px solid rgba(224, 224, 224, 0.5);
        font-size: 1.2em;
    }

    th {
        font-weight: 700;
        background: linear-gradient(45deg, #3498db, #2980b9);
        color: #ffffff;
        letter-spacing: 1px;
    }

    tr:last-child td {
        border-bottom: none;
    }

    tr:hover td {
        background: rgba(230, 243, 255, 0.7);
        transition: background 0.3s ease;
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
        h1 { font-size: 2.2em; }
        th, td { font-size: 1em; padding: 12px; }
        table { width: 100%; }
    }

    @media (max-width: 480px) {
        h1 { font-size: 1.6em; }
        th, td { font-size: 0.9em; padding: 10px; }
    }
</style>
</head>

<body>
<br />
<h1 align="center" style="margin-top:150px">View Allocated Total Points</h1>
<table>
  <tr>
    <th>SI NO</th>
    <th>Manager</th>
    <th>Total Points</th>
  </tr>
  <?php
  $i=0;
  $selQry="select * from tbl_points p inner join tbl_manager m on m.manager_id = p.manager_id where p.manager_id = '".$_SESSION['mid']."'";
  $row=$conn->query($selQry);
  while($data=$row->fetch_assoc())
  {
      $i++;
  ?>
  <tr>
    <td><?php echo $i ?></td>
    <td><?php echo $data['manager_name']?></td>
    <td><?php echo $data['total_points']?></td>
  </tr>
  <?php
  }
  ?>
</table>
<p style="margin-bottom:150px"></p>
</body>
</html>
<?php include("Foot.php"); ?>