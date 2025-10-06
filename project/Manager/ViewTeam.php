<?php include("../Assets/Connection/Connection.php"); ?>
<?php include("Head.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Team</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(45deg, #1e3c72, #2a5298, #a1c4fd, #c2e9fb, #667eea, #764ba2);
            background-size: 400% 400%;
            animation: gradientShift 18s ease infinite;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 15px;
            overflow-x: auto;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            25% { background-position: 100% 0%; }
            50% { background-position: 100% 100%; }
            75% { background-position: 0% 100%; }
            100% { background-position: 0% 50%; }
        }

        /* Animated background pattern */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 25% 25%, rgba(255,255,255,0.2) 2px, transparent 2px),
                radial-gradient(circle at 75% 75%, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 80px 80px, 120px 120px;
            animation: patternMove 25s linear infinite;
            pointer-events: none;
            z-index: 1;
        }

        @keyframes patternMove {
            0% { transform: translate(0, 0); }
            100% { transform: translate(-80px, -80px); }
        }

        form {
            max-width: 95%;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        h1 {
            text-align: center;
            background: linear-gradient(135deg, #ffffff, #f8f9fa, #ffffff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-size: clamp(2rem, 4vw, 3rem);
            margin-bottom: 25px;
            text-shadow: 0 0 20px rgba(255,255,255,0.6);
            font-weight: 900;
            letter-spacing: 2px;
            animation: titleGlow 3s ease-in-out infinite alternate;
        }

        @keyframes titleGlow {
            from { 
                filter: drop-shadow(0 0 15px rgba(255,255,255,0.7)); 
                transform: scale(1);
            }
            to { 
                filter: drop-shadow(0 0 25px rgba(255,255,255,1)); 
                transform: scale(1.02);
            }
        }

        h1::before {
            content: '🏆';
            animation: trophyBounce 2s infinite;
            margin-right: 15px;
            font-size: 0.8em;
        }

        h1::after {
            content: '🏆';
            animation: trophyBounce 2s infinite 1s;
            margin-left: 15px;
            font-size: 0.8em;
        }

        @keyframes trophyBounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-10px); }
            60% { transform: translateY(-5px); }
        }

        /* Table container to ensure it stays in viewport */
        table {
            width: 100%;
            max-width: 100%;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            box-shadow: 
                0 25px 50px rgba(0,0,0,0.25),
                0 0 80px rgba(102, 126, 234, 0.3),
                inset 0 1px 0 rgba(255,255,255,0.2);
            overflow: hidden;
            backdrop-filter: blur(20px);
            border: 2px solid rgba(255,255,255,0.15);
            position: relative;
            animation: tableFloat 7s ease-in-out infinite;
            table-layout: fixed; /* Ensures consistent column widths */
        }

        @keyframes tableFloat {
            0%, 100% { 
                transform: translateY(0px);
                box-shadow: 
                    0 25px 50px rgba(0,0,0,0.25),
                    0 0 80px rgba(102, 126, 234, 0.3);
            }
            50% { 
                transform: translateY(-8px);
                box-shadow: 
                    0 35px 70px rgba(0,0,0,0.3),
                    0 0 100px rgba(102, 126, 234, 0.5);
            }
        }

        /* Shimmer effect */
        table::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            animation: tableShimmer 4s infinite;
            z-index: 1;
        }

        @keyframes tableShimmer {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        tr:first-child {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 30%, #f093fb 70%, #f5576c 100%);
            color: white;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
        }

        tr:first-child td {
            padding: 18px 12px;
            text-align: center;
            font-size: clamp(0.7rem, 1.5vw, 0.95rem);
            position: relative;
            z-index: 2;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.3);
            word-wrap: break-word;
        }

        tr:not(:first-child) {
            background: rgba(255, 255, 255, 0.9);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        tr:not(:first-child):hover {
            background: rgba(255, 255, 255, 0.95);
            transform: scale(1.015) translateY(-3px);
            box-shadow: 
                0 15px 30px rgba(0,0,0,0.2),
                0 0 40px rgba(102, 126, 234, 0.4);
            z-index: 5;
        }

        tr:nth-child(even):not(:first-child) {
            background: rgba(248, 249, 250, 0.85);
        }

        td {
            padding: 15px 10px;
            text-align: center;
            vertical-align: middle;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            position: relative;
            z-index: 2;
            font-size: clamp(0.75rem, 1.2vw, 0.9rem);
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        /* Column width management */
        td:nth-child(1) { width: 8%; } /* SLNO */
        td:nth-child(2) { width: 12%; } /* Photo */
        td:nth-child(3) { width: 15%; } /* Player Name */
        td:nth-child(4) { width: 18%; } /* Details */
        td:nth-child(5) { width: 12%; } /* Category */
        td:nth-child(6) { width: 12%; } /* Sub-Category */
        td:nth-child(7) { width: 10%; } /* Base Points */
        td:nth-child(8) { width: 18%; } /* Achievements */
        td:nth-child(9) { width: 15%; } /* Action */

        td:first-child {
            font-weight: 800;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-size: clamp(1rem, 2vw, 1.3rem);
        }

        .img {
            border-radius: 50%;
            box-shadow: 
                0 12px 24px rgba(0,0,0,0.3),
                0 0 30px rgba(102, 126, 234, 0.4);
            transition: all 0.4s ease;
            object-fit: cover;
            border: 3px solid rgba(255,255,255,0.8);
            width: clamp(60px, 8vw, 100px);
            height: clamp(60px, 8vw, 100px);
        }

        .img:hover {
            transform: scale(1.15) rotate(5deg);
            box-shadow: 
                0 20px 40px rgba(0,0,0,0.4),
                0 0 50px rgba(118, 75, 162, 0.7);
        }

        td:nth-child(3) {
            font-weight: 700;
            color: #2c3e50;
            font-size: clamp(0.9rem, 1.5vw, 1.1rem);
        }

        td:nth-child(4) {
            font-style: italic;
            color: #555;
            line-height: 1.4;
            background: rgba(85, 85, 85, 0.05);
            border-radius: 8px;
            margin: 2px;
        }

        td:nth-child(5), td:nth-child(6) {
            font-weight: 600;
            color: #764ba2;
            background: rgba(118, 75, 162, 0.1);
            border-radius: 15px;
            margin: 2px;
        }

        td:nth-child(7) {
            font-weight: 800;
            color: #27ae60;
            font-size: clamp(1rem, 1.8vw, 1.2rem);
            position: relative;
        }

        td:nth-child(7)::before {
            content: '💰';
            font-size: 0.9em;
            margin-right: 5px;
            animation: coinFlip 2s infinite;
        }

        @keyframes coinFlip {
            0%, 100% { transform: rotateY(0deg); }
            50% { transform: rotateY(180deg); }
        }

        td:nth-child(8) {
            color: #e67e22;
            font-weight: 600;
            line-height: 1.3;
            background: rgba(230, 126, 34, 0.1);
            border-radius: 8px;
            margin: 2px;
        }

        td:nth-child(8)::before {
            content: '🏅';
            margin-right: 5px;
            font-size: 0.9em;
        }

        .a {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            color: white;
            text-decoration: none;
            padding: clamp(8px, 2vw, 12px) clamp(12px, 3vw, 20px);
            border-radius: 20px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
            text-transform: uppercase;
            font-size: clamp(0.65rem, 1.2vw, 0.8rem);
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
        }

        .a::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.4s ease;
        }

        .a:hover::before {
            left: 100%;
        }

        .a:hover {
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.6);
        }

        .no-team {
            padding: 40px 20px !important;
            font-size: clamp(1.2rem, 3vw, 1.8rem);
            background: linear-gradient(135deg, rgba(231, 76, 60, 0.1), rgba(245, 87, 108, 0.1)) !important;
            border: 2px dashed rgba(231, 76, 60, 0.4);
            border-radius: 15px;
            animation: noTeamPulse 3s ease-in-out infinite;
            color: #e74c3c;
            font-style: italic;
        }

        @keyframes noTeamPulse {
            0%, 100% { 
                transform: scale(1);
                box-shadow: 0 0 15px rgba(231, 76, 60, 0.3);
            }
            50% { 
                transform: scale(1.02);
                box-shadow: 0 0 30px rgba(231, 76, 60, 0.5);
            }
        }

        /* Enhanced responsive design */
        @media (max-width: 1024px) {
            form {
                max-width: 98%;
            }
            
            td {
                padding: 12px 8px;
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 10px;
            }
            
            table {
                border-radius: 15px;
            }
            
            td {
                padding: 10px 6px;
            }
            
            tr:first-child td {
                padding: 15px 8px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 8px;
            }
            
            table {
                border-radius: 12px;
            }
            
            td {
                padding: 8px 4px;
            }
            
            tr:first-child td {
                padding: 12px 6px;
            }
        }

        /* Sparkle effect in corner */
        table::after {
            content: '✨';
            position: absolute;
            top: 15px;
            right: 15px;
            font-size: 1.5rem;
            animation: sparkle 3s infinite;
            z-index: 3;
        }

        @keyframes sparkle {
            0%, 100% { opacity: 0.5; transform: scale(0.8) rotate(0deg); }
            50% { opacity: 1; transform: scale(1.2) rotate(180deg); }
        }
    </style>
</head>
<body>
<form>
    <br />
    <h1 align="center" style="margin-top:150px">🏆 View Team 🏆</h1>
    <table border="1">
        <tr>
            <td>SLNO</td>
            <td>Photo</td>
            <td>Player Name</td>
            <td>Details</td>
            <td>Category</td>
            <td>Sub-Category</td>
            <td>PlayerBasePoint</td>
            <td>PlayerAchievements</td>
            <td>Action</td>
        </tr>
        <?php
        $i=0;
        $selectTeam = "select * from tbl_auction_body b inner join tbl_player p on p.player_id = b.player_id inner join tbl_subcategory s on s.subcategory_id = p.subcategory_id inner join tbl_category c on c.category_id = s.category_id inner join tbl_manager m on m.manager_id = b.manager_id where b.auction_body_status = 3 and b.manager_id = '".$_SESSION['mid']."'";
        $result = $conn->query($selectTeam);
        if ($result->num_rows > 0) {
            while($data = $result -> fetch_assoc())
            {
                $i++;
            ?>
            <tr>
                <td><?php echo $i ?></td>
                <td><img src="../Assets/File/Playerdocs/Photo/<?php echo $data['player_photo']; ?>" width="100" height="100" class="img" /></td>
                <td><?php echo $data['player_name']; ?></td>
                <td><?php echo $data['player_details']; ?></td>
                <td><?php echo $data['category_name']; ?></td>
                <td><?php echo $data['subcategory_name']; ?></td>
                <td><?php echo $data['player_basepoint']; ?></td>
                <td><?php echo $data['player_acheivements']; ?></td>
                <td><a href="ViewManagerDetails.php?managerid=<?php echo $data['manager_id']; ?>" class="a">View Manager Details</a></td>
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
<p style="margin-bottom:150px"></p>
</body>
</html>
<?php include("Foot.php"); ?>