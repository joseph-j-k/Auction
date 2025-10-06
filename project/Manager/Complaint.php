<?php include("Head.php"); ?> 
<?php include("../Assets/Connection/Connection.php"); 
if(isset($_POST['btn_submit'])) { 	
    $title=$_POST['txt_title']; 	
    $content=$_POST['txt_content']; 	
    $insQry="insert into tbl_complaint(complaint_title,complaint_Content,manager_id) values('".$title."','".$content."','".$_SESSION['mid']."')"; 	
    if($conn->query($insQry)) 	{ 		
        ?>         <script> 		
        alert("Inserted Successfully"); 		
        window.location="Complaint.php"; 		
        </script>     
        <?php      } }  
        if(isset($_GET['did'])) { 	
        $delQy="delete from tbl_complaint where complaint_id='".$_GET['did']."'"; 	
        if($conn->query($delQy)) 	{ 		
            ?>         
            <script> 		
            alert("Deleted Successfully"); 		
            window.location="Complaint.php"; 		
            </script>         
        <?php 	} } ?>   

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"> <html xmlns="http://www.w3.org/1999/xhtml"> <head> <meta http-equiv="Content-Type" content="text/html; charset=utf-8" /> <title>Complaint Management System</title>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}



.form-container {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    margin-bottom: 30px;
    max-width: 600px;
    margin: 20px auto;
}

.form-title {
    color: white;
    margin-bottom: 25px;
    font-size: 1.8rem;
    text-align: center;
    border-bottom: 3px solid white;
    padding-bottom: 10px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

.form-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
}

.form-table td {
    padding: 15px;
    vertical-align: top;
}

.form-table td:first-child {
    font-weight: 600;
    color: white;
    width: 120px;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
}

.form-input {
    width: 100%;
    padding: 12px;
    border: 2px solid #e1e5e9;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.3s ease;
    font-family: inherit;
}

.form-input:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.form-textarea {
    width: 100%;
    padding: 12px;
    border: 2px solid #e1e5e9;
    border-radius: 8px;
    font-size: 14px;
    resize: vertical;
    min-height: 100px;
    font-family: inherit;
    transition: all 0.3s ease;
}

.form-textarea:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.submit-btn {
    background: linear-gradient(45deg, #667eea, #764ba2);
    color: white;
    padding: 12px 30px;
    border: none;
    border-radius: 25px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
}

.table-container {
    margin-top: 30px;
}

.table-title {
    color: white;
    margin-bottom: 20px;
    font-size: 1.8rem;
    text-align: center;
    font-weight: 600;
}

.complaints-table {
    width: 55%;
    border-collapse: separate;
    border-spacing: 0;
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    margin: 20px auto;
}

.complaints-table th {
    background: linear-gradient(45deg, #667eea, #764ba2);
    color: white;
    padding: 18px 15px;
    font-weight: 600;
    text-align: left;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.complaints-table td {
    padding: 15px;
    border-bottom: 1px solid #eee;
    transition: background-color 0.3s ease;
}

.complaints-table tr:hover td {
    background-color: #f8f9ff;
}

.complaints-table tr:last-child td {
    border-bottom: none;
}

.delete-btn {
    background: linear-gradient(45deg, #ff6b6b, #ee5a52);
    color: white;
    text-decoration: none;
    padding: 8px 15px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
    display: inline-block;
}

.delete-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 107, 107, 0.4);
    text-decoration: none;
    color: white;
}

.serial-number {
    background: linear-gradient(45deg, #667eea, #764ba2);
    color: white;
    border-radius: 50%;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    margin: 0 auto;
    font-size: 12px;
}

.content-cell {
    max-width: 200px;
    word-wrap: break-word;
    line-height: 1.4;
}

.reply-cell {
    max-width: 200px;
    word-wrap: break-word;
    line-height: 1.4;
    font-style: italic;
    color: #666;
}

.title-cell {
    font-weight: 600;
    color: #333;
}

@media (max-width: 768px) {
    .form-container {
        padding: 20px;
        margin: 10px;
    }
    
    .complaints-table {
        font-size: 12px;
        margin: 10px;
    }
    
    .complaints-table th,
    .complaints-table td {
        padding: 10px 8px;
    }
    
    .serial-number {
        width: 25px;
        height: 25px;
        font-size: 10px;
    }
    
    .delete-btn {
        padding: 6px 12px;
        font-size: 10px;
    }
}
</style>
</head>  

<body>
<br />
<div class="form-container" style="margin-top:150px;">
    <h2 class="form-title">📝 Submit New Complaint</h2>
    
    <form id="form1" name="form1" method="post" action="">   
        <table class="form-table">
            <tr>
                <td>📋 Title</td>
                <td>
                    <label for="txt_title"></label>
                    <input type="text" name="txt_title" id="txt_title" class="form-input" placeholder="Enter complaint title..." />
                </td>
            </tr>
            <tr>
                <td>📄 Content</td>
                <td>
                    <label for="txt_content"></label>
                    <textarea name="txt_content" id="txt_content" class="form-textarea" placeholder="Describe your complaint in detail..."></textarea>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <div align="center">
                        <input type="submit" name="btn_submit" id="btn_submit" value="Submit Complaint" class="submit-btn" />
                    </div>
                </td>
            </tr>
        </table>
    </form>
</div>

<div class="table-container">
    <h2 class="table-title">📊 Your Complaints History</h2>
    
    <table class="complaints-table">
        <tr>
            <th>Sl No</th>
            <th>Title</th>
            <th>Content</th>
            <th>Reply</th>
            <th>Action</th>
        </tr>
        <?php 
        $i=0; 
        $selQry="select * from tbl_complaint where manager_id='".$_SESSION['mid']."'"; 
        $selResult=$conn->query($selQry); 
        while($selRow=$selResult->fetch_assoc()) 
        { 
            $i++ 
        ?>
        <tr>
            <td>
                <div class="serial-number"><?php echo $i ?></div>
            </td>
            <td class="title-cell"><?php echo $selRow['complaint_title']?></td>
            <td class="content-cell"><?php echo $selRow['complaint_Content']?></td>
            <td class="reply-cell">
                <?php 
                if($selRow['complaint_status'] == 0) {
                    echo "<em>⏳ Pending response...</em>";
                } else {
                    echo $selRow['complaint_reply'];
                }
                ?>
            </td>
            <td>
                <a href="complaint.php?did=<?php echo $selRow['complaint_id']?>" class="delete-btn" 
                   onclick="return confirm('Are you sure you want to delete this complaint?')">🗑️ Delete</a>
            </td>
        </tr>
        <?php 
        } 
        ?>
    </table>
</div>
<p style="margin-bottom:150px"></p>
</body> 
</html>
<?php include("Foot.php"); ?>