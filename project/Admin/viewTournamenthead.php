<?php include("Head.php") ?>
<?php
include("../Assets/Connection/Connection.php");

if(isset($_GET['aid']))
{
    $Accepted="UPDATE tbl_tournamenthead SET head_status=1 WHERE head_id='".$_GET['aid']."'";
    if($conn->query($Accepted))
    {
        ?>
        <script>
        alert("Accepted");
        window.location="ViewTournamentHead.php";
        </script>
        <?php
    }
}
if(isset($_GET['rid']))
{
    $Rejected="UPDATE tbl_tournamenthead SET head_status=2 WHERE head_id='".$_GET['rid']."'";
    if($conn->query($Rejected))
    {
        ?>
        <script>
        alert("Rejected");
        window.location="ViewTournamentHead.php";
        </script>
        <?php
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Tournament Head</title>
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
        font-size: 2.5em;
        font-weight: 800;
        margin: 50px 0 20px;
        text-transform: uppercase;
        letter-spacing: 2px;
        text-shadow: 2px 2px 6px rgba(0,0,0,0.3);
        animation: fadeIn 1.2s ease-in-out;
    }

    table {
        width: 90%;
        max-width: 1000px;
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
        padding: 12px;
        text-align: center;
        border-bottom: 1px solid rgba(224,224,224,0.5);
        font-size: 1em;
    }

    th {
        font-weight: 700;
        background: linear-gradient(45deg, #3498db, #2980b9);
        color: #fff;
        letter-spacing: 1px;
    }

    tr:last-child td {
        border-bottom: none;
    }

    tr:hover td {
        background: rgba(230,243,255,0.7);
        transition: background 0.3s ease;
    }

    .btn-action {
        display: inline-block;
        padding: 8px 16px;
        border-radius: 8px;
        border: none;
        background: linear-gradient(45deg, #ff6b6b, #ff8e53);
        color: #fff;
        font-weight: 600;
        font-size: 0.95em;
        cursor: pointer;
        text-decoration: none;
        transition: transform 0.3s ease, box-shadow 0.3s ease, background 0.3s ease;
    }

    .btn-action:hover {
        transform: scale(1.05);
        box-shadow: 0 6px 12px rgba(0,0,0,0.3);
        background: linear-gradient(45deg, #ff8e53, #ff6b6b);
    }

    img {
        max-width: 100px;
        max-height: 100px;
        border-radius: 8px;
        object-fit: cover;
        border: 2px solid #3498db;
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
        th, td { font-size: 0.9em; padding: 10px; }
        img { max-width: 80px; max-height: 80px; }
    }

    @media (max-width: 480px) {
        h1 { font-size: 1.8em; }
        th, td { font-size: 0.8em; padding: 8px; }
        .btn-action { padding: 6px 12px; font-size: 0.8em; }
        img { max-width: 60px; max-height: 60px; }
    }
</style>
</head>

<body>
<form method="post">
    <h1 class="h1" style="margin-top:150px">Pending Tournament Heads</h1>
    <table>
        <tr>
            <th>Sl.no</th>
            <th>Name</th>
            <th>Email</th>
            <th>Contact</th>
            <th>Address</th>
            <th>Photo</th>
            <th>Proof</th>
            <th>Action</th>
        </tr>
        <?php
        $i=0;
        $seltournamenthead="SELECT * FROM tbl_tournamenthead WHERE head_status=0";
        $selResult=$conn->query($seltournamenthead);
        while($selRow=$selResult->fetch_assoc())
        {
            $i++;
        ?>
        <tr>
            <td><?php echo $i ?></td>
            <td><?php echo $selRow['head_name']?></td>
            <td><?php echo $selRow['head_email']?></td>
            <td><?php echo $selRow['head_number']?></td>
            <td><?php echo $selRow['head_address']?></td>
            <td><img src="../Assets/File/TournamentheadDocs/Photo/<?php echo $selRow['head_photo']?>" /></td>
            <td><img src="../Assets/File/TournamentheadDocs/Proof/<?php echo $selRow['head_proof']?>" /></td>
            <td>
                <a class="btn-action" href="ViewTournamentHead.php?aid=<?php echo $selRow['head_id']?>">Accept</a>
                <a class="btn-action" href="ViewTournamentHead.php?rid=<?php echo $selRow['head_id']?>">Reject</a>
            </td>
        </tr>
        <?php } ?>
    </table>

    <h1 class="h1" style="margin-top:150px">Accepted Tournament Heads</h1>
    <table>
        <tr>
            <th>Sl.no</th>
            <th>Name</th>
            <th>Email</th>
            <th>Contact</th>
            <th>Address</th>
            <th>Photo</th>
            <th>Proof</th>
            <th>Action</th>
        </tr>
        <?php
        $i=0;
        $seltournamenthead="SELECT * FROM tbl_tournamenthead WHERE head_status=1";
        $selResult=$conn->query($seltournamenthead);
        while($selRow=$selResult->fetch_assoc())
        {
            $i++;
        ?>
        <tr>
            <td><?php echo $i ?></td>
            <td><?php echo $selRow['head_name']?></td>
            <td><?php echo $selRow['head_email']?></td>
            <td><?php echo $selRow['head_number']?></td>
            <td><?php echo $selRow['head_address']?></td>
            <td><img src="../Assets/File/TournamentheadDocs/Photo/<?php echo $selRow['head_photo']?>" /></td>
            <td><img src="../Assets/File/TournamentheadDocs/Proof/<?php echo $selRow['head_proof']?>" /></td>
            <td>
                <a class="btn-action" href="ViewTournamentHead.php?rid=<?php echo $selRow['head_id']?>">Reject</a>
            </td>
        </tr>
        <?php } ?>
    </table>

    <h1 class="h1" style="margin-top:150px">Rejected Tournament Heads</h1>
    <table>
        <tr>
            <th>Sl.no</th>
            <th>Name</th>
            <th>Email</th>
            <th>Contact</th>
            <th>Address</th>
            <th>Photo</th>
            <th>Proof</th>
            <th>Action</th>
        </tr>
        <?php
        $i=0;
        $seltournamenthead="SELECT * FROM tbl_tournamenthead WHERE head_status=2";
        $selResult=$conn->query($seltournamenthead);
        while($selRow=$selResult->fetch_assoc())
        {
            $i++;
        ?>
        <tr>
            <td><?php echo $i ?></td>
            <td><?php echo $selRow['head_name']?></td>
            <td><?php echo $selRow['head_email']?></td>
            <td><?php echo $selRow['head_number']?></td>
            <td><?php echo $selRow['head_address']?></td>
            <td><img src="../Assets/File/TournamentheadDocs/Photo/<?php echo $selRow['head_photo']?>" /></td>
            <td><img src="../Assets/File/TournamentheadDocs/Proof/<?php echo $selRow['head_proof']?>" /></td>
            <td>
                <a class="btn-action" href="ViewTournamentHead.php?aid=<?php echo $selRow['head_id']?>">Accept</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</form>
</body>
</html>
<?php include("Foot.php") ?>