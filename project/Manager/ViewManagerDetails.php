<?php include("../Assets/Connection/Connection.php"); ?>

<?php include("Head.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Manager Details</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(45deg, #667eea, #764ba2, #f093fb, #f5576c, #4facfe, #00f2fe);
            background-size: 400% 400%;
            animation: gradientWave 20s ease infinite;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 30px 20px;
        }

        @keyframes gradientWave {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        form {
            max-width: 1400px;
            margin: 0 auto;
        }

        h1 {
            text-align: center;
            color: white;
            font-size: 3rem;
            margin-bottom: 40px;
            text-shadow: 3px 3px 6px rgba(0,0,0,0.4);
            font-weight: 800;
            letter-spacing: 2px;
            position: relative;
        }

        h1:before {
            content: '👨‍💼';
            font-size: 2rem;
            margin-right: 15px;
        }

        h1:after {
            content: '📊';
            font-size: 2rem;
            margin-left: 15px;
        }

        table {
            width: 100%;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            box-shadow: 
                0 25px 50px rgba(0,0,0,0.2),
                0 0 80px rgba(102, 126, 234, 0.3);
            overflow: hidden;
            backdrop-filter: blur(20px);
            border: 2px solid rgba(255,255,255,0.3);
            animation: tableFloat 8s ease-in-out infinite;
        }

        @keyframes tableFloat {
            0%, 100% { transform: translateY(0px) rotateX(0deg); }
            50% { transform: translateY(-15px) rotateX(2deg); }
        }

        tr:first-child {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            color: white;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
            overflow: hidden;
        }

        tr:first-child:before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        tr:first-child td {
            padding: 25px 20px;
            text-align: center;
            font-size: 1rem;
            position: relative;
            z-index: 1;
        }

        tr:not(:first-child) {
            background: rgba(255, 255, 255, 0.9);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        tr:not(:first-child):hover {
            background: rgba(255, 255, 255, 0.95);
            transform: scale(1.02) translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }

        tr:not(:first-child):before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        tr:not(:first-child):hover:before {
            opacity: 1;
        }

        td {
            padding: 20px;
            text-align: center;
            vertical-align: middle;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            position: relative;
            z-index: 1;
        }

        td:first-child {
            font-weight: 700;
            color: #667eea;
            font-size: 1.3rem;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .img {
            border-radius: 50%;
            box-shadow: 
                0 10px 20px rgba(0,0,0,0.3),
                0 0 30px rgba(102, 126, 234, 0.5);
            transition: all 0.4s ease;
            object-fit: cover;
            border: 4px solid rgba(255,255,255,0.8);
        }

        .img:hover {
            transform: scale(1.15) rotate(5deg);
            box-shadow: 
                0 20px 40px rgba(0,0,0,0.4),
                0 0 50px rgba(118, 75, 162, 0.8);
        }

        td:nth-child(3) {
            font-weight: 700;
            color: #2c3e50;
            font-size: 1.3rem;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }

        td:nth-child(4) {
            color: #3498db;
            font-weight: 600;
            font-family: 'Courier New', monospace;
            background: rgba(52, 152, 219, 0.1);
            border-radius: 8px;
            margin: 5px;
            padding: 15px;
        }

        td:nth-child(5) {
            max-width: 250px;
            word-wrap: break-word;
            color: #7f8c8d;
            line-height: 1.5;
            font-style: italic;
            background: rgba(127, 140, 141, 0.1);
            border-radius: 8px;
            margin: 5px;
        }

        td:nth-child(6) {
            font-weight: 800;
            font-size: 1.4rem;
            color: #27ae60;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
            position: relative;
        }

        td:nth-child(6):before {
            content: '💰';
            font-size: 1.2rem;
            margin-right: 10px;
        }

        td:nth-child(7) {
            font-weight: 800;
            font-size: 1.4rem;
            color: #e74c3c;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
            position: relative;
        }

        td:nth-child(7):before {
            content: '🔥';
            font-size: 1.2rem;
            margin-right: 10px;
        }

        .no-team {
            padding: 50px !important;
            font-size: 1.8rem;
            color: #e74c3c;
            font-style: italic;
            background: rgba(231, 76, 60, 0.1) !important;
            border: 3px dashed rgba(231, 76, 60, 0.4);
            border-radius: 15px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            body {
                padding: 15px 10px;
            }
            
            h1 {
                font-size: 2.2rem;
                margin-bottom: 25px;
                letter-spacing: 1px;
            }
            
            table {
                font-size: 0.9rem;
            }
            
            td {
                padding: 15px 10px;
            }
            
            .img {
                width: 80px;
                height: 80px;
            }
            
            td:nth-child(6), td:nth-child(7) {
                font-size: 1.2rem;
            }
        }

        @media (max-width: 480px) {
            h1 {
                font-size: 1.8rem;
            }
            
            table {
                font-size: 0.8rem;
            }
            
            td {
                padding: 12px 8px;
            }
            
            .img {
                width: 60px;
                height: 60px;
            }
        }

        /* Additional decorative elements */
        body:before {
            content: '';
            position: fixed;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: moveStars 30s linear infinite;
            pointer-events: none;
        }

        @keyframes moveStars {
            0% { transform: translate(0, 0); }
            100% { transform: translate(-50px, -50px); }
        }

        /* Glassmorphism enhancement */
        table {
            position: relative;
            z-index: 2;
        }

        table:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: inherit;
            border-radius: inherit;
            filter: blur(20px);
            opacity: 0.7;
            z-index: -1;
        }
    </style>
</head>
<body>
<br />
<form>
    <h1 align="center" style="margin-top:150px">View Manager Details</h1>
    <table border="1">
        <tr>
            <td>SLNO</td>
            <td>Photo</td>
            <td>Manager-Name</td>
            <td>Email</td>
            <td>Address</td>
            <td>Total-Points Allocated</td>
            <td>Highest Bid Point</td>
        </tr>
        <?php
        $i=0;
        $selectTeam = "select * from tbl_auction_body b inner join tbl_manager m on m.manager_id = b.manager_id inner join tbl_points p on p.manager_id = b.manager_id where b.auction_body_status = 3 and b.manager_id = '".$_SESSION['mid']."'";
        $result = $conn->query($selectTeam);
        if ($result->num_rows > 0) {
            while($data = $result -> fetch_assoc())
            {
                $i++;
            ?>
            <tr>
                <td><?php echo $i ?></td>
                <td><img src="../Assets/File/ManagerDocs/Photo/<?php echo $data['manager_photo']; ?>" width="100" height="100" class="img" /></td>
                <td><?php echo $data['manager_name']; ?></td>
                <td><?php echo $data['manager_email']; ?></td>
                <td><?php echo $data['manager_address']; ?></td>
                <td><?php echo $data['total_points']; ?></td>
                <td><?php echo $data['higest_bid_point']; ?></td>
            </tr>
        <?php
        } }else {
                // Show a message if no players are in the team
                ?>
                <tr>
                    <td colspan="11" class="no-team">No players in your team yet!</td>
                </tr>
                <?php
            }
        ?>
    </table>
</form>
<p style="margin-bottom: 100px;"></p>
</body>
</html>
<?php include("Foot.php") ?>