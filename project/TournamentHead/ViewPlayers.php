<?php include("../Assets/Connection/Connection.php"); ?>
<?php include("Head.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>View Player</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(45deg, #1e3c72, #2a5298, #a1c4fd, #c2e9fb, #1e3c72);
        background-size: 300% 300%;
        animation: gradientMove 12s ease infinite;
        color: #2c3e50;
        padding-bottom: 50px;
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
        max-width: 1200px;
        margin: 0 auto 50px auto;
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

    .player-img {
        width: 100px;
        height: 100px;
        border-radius: 12px;
        object-fit: cover;
        border: 2px solid #3498db;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .player-img:hover {
        transform: scale(1.08) rotate(2deg);
        box-shadow: 0 6px 12px rgba(0,0,0,0.3);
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
    @media (max-width: 1024px) {
        table { width: 95%; }
        th, td { font-size: 1em; padding: 12px; }
    }

    @media (max-width: 768px) {
        h1 { font-size: 2.2em; }
        th, td { font-size: 0.95em; padding: 10px; }
        img.player-img { width: 80px; height: 80px; }
    }

    @media (max-width: 480px) {
        h1 { font-size: 1.6em; }
        th, td { font-size: 0.85em; padding: 8px; }
        img.player-img { width: 60px; height: 60px; }
    }
</style>
</head>

<body>
<br />
<h1 style="margin-top: 80px">View Player</h1>
<form id="form1" name="form1" method="post" action="">
<table>
	<tr>
    	<th>SLNO</th>
        <th>Photo</th>
        <th>Name</th>
        <th>Detail</th>
        <th>BasePoint</th>
        <th>Category</th>
        <th>Sub-Category</th>
    </tr>
    <?php 
	$i=0;
	$selectPlayer = "SELECT * FROM tbl_player p 
                     INNER JOIN tbl_subcategory s ON s.subcategory_id = p.subcategory_id 
                     INNER JOIN tbl_category c ON c.category_id = s.category_id";
	$row = $conn->query($selectPlayer);
	while($data = $row->fetch_assoc())
	{
		$i++;
	?>
    <tr>
    	<td><?php echo $i ?></td>
        <td><img src="../Assets/File/Playerdocs/Photo/<?php echo $data["player_photo"] ?>" class="player-img"  /></td>
        <td><?php echo $data["player_name"] ?></td>
        <td><?php echo $data["player_details"] ?></td>
        <td><?php echo $data["player_basepoint"] ?></td>
        <td><?php echo $data["category_name"] ?></td>
        <td><?php echo $data["subcategory_name"] ?></td>
    </tr>
    <?php } ?>
</table>
</form>
</body>
</html>
<?php include("Foot.php"); ?>
