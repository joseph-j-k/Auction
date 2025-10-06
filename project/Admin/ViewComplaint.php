<?php include("Head.php") ?>
<?php include("../Assets/Connection/Connection.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Complaint</title>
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
        padding: 6px 14px;
        border-radius: 8px;
        border: none;
        background: linear-gradient(45deg, #ff6b6b, #ff8e53);
        color: #fff;
        font-weight: 600;
        font-size: 0.9em;
        cursor: pointer;
        text-decoration: none;
        transition: transform 0.3s ease, box-shadow 0.3s ease, background 0.3s ease;
    }

    .btn-action:hover {
        transform: scale(1.05);
        box-shadow: 0 6px 12px rgba(0,0,0,0.3);
        background: linear-gradient(45deg, #ff8e53, #ff6b6b);
    }

    p {
        margin: 0;
        font-size: 0.95em;
        color: #2c3e50;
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
    }

    @media (max-width: 480px) {
        h1 { font-size: 1.8em; }
        th, td { font-size: 0.8em; padding: 8px; }
        .btn-action { padding: 5px 10px; font-size: 0.8em; }
    }
</style>
</head>

<body>
<h1 class="h1" style="margin-top:150px">View Complaints</h1>
<table>
    <tr>
        <th>Slno</th>
        <th>Title</th>
        <th>Content</th>
        <th>Action</th>
    </tr>
    <?php
    $i=0;
    $selQry="SELECT * FROM tbl_complaint";
    $selResult=$conn->query($selQry);
    while($selRow=$selResult->fetch_assoc())
    {
        $i++;
    ?>    
    <tr>
        <td><?php echo $i ?></td>
        <td><?php echo $selRow['complaint_title']?></td>
        <td><?php echo $selRow['complaint_Content']?></td>
        <td>
        <?php if($selRow['complaint_status'] == 0) { ?>
            <a class="btn-action" href="Reply.php?cid=<?php echo $selRow['complaint_id']?>">Reply</a>
        <?php } else { ?>
            <p><?php echo $selRow['complaint_reply'] ?></p>
        <?php } ?>
        </td>
    </tr>
    <?php } ?>
</table>
</body>
</html>
<?php include("Foot.php") ?>