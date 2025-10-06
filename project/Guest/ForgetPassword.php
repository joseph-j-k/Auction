<?php
include("../Assets/Connection/Connection.php");

// Simple error and success message variables
$message = "";
$messageType = "";
$showPasswordForm = false;
$userEmail = "";
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Forgot Password</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(45deg, #1e3c72, #2a5298, #a1c4fd, #c2e9fb, #1e3c72);
        background-size: 300% 300%;
        animation: gradientMove 12s ease infinite;
        color: #2c3e50;
        margin: 0;
        padding: 20px;
    }

    h1 {
        text-align: center;
        color: #ffffff;
        font-size: 2.5em;
        font-weight: 800;
        margin-bottom: 30px;
        text-transform: uppercase;
        letter-spacing: 2px;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
    }

    .container {
        width: 90%;
        max-width: 500px;
        margin: 0 auto;
        background: rgba(255, 255, 255, 0.95);
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }

    .step-indicator {
        text-align: center;
        margin-bottom: 20px;
        font-weight: 600;
        color: #3498db;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    td {
        padding: 12px;
        font-size: 1em;
    }

    .label-cell {
        font-weight: 600;
        background: linear-gradient(45deg, #3498db, #2980b9);
        color: #ffffff;
        width: 35%;
        border-radius: 8px 0 0 8px;
        text-align: center;
    }

    input[type="email"], input[type="password"] {
        width: 100%;
        padding: 12px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 1em;
        background: #ffffff;
        box-sizing: border-box;
    }

    input[type="email"]:focus, input[type="password"]:focus {
        outline: none;
        border-color: #3498db;
        box-shadow: 0 0 8px rgba(52, 152, 219, 0.3);
    }

    .btn {
        width: 100%;
        padding: 12px;
        border: none;
        border-radius: 8px;
        color: #ffffff;
        font-size: 1.1em;
        font-weight: 600;
        cursor: pointer;
        margin: 10px 0;
        transition: all 0.3s ease;
    }

    .btn-primary {
        background: linear-gradient(45deg, #3498db, #2980b9);
    }

    .btn-primary:hover {
        background: linear-gradient(45deg, #2980b9, #3498db);
        transform: translateY(-2px);
    }

    .btn-success {
        background: linear-gradient(45deg, #27ae60, #2ecc71);
    }

    .btn-success:hover {
        background: linear-gradient(45deg, #2ecc71, #27ae60);
        transform: translateY(-2px);
    }

    .message {
        padding: 15px;
        margin: 15px 0;
        border-radius: 8px;
        text-align: center;
        font-weight: 500;
    }

    .error {
        background: rgba(231, 76, 60, 0.1);
        color: #e74c3c;
        border: 2px solid rgba(231, 76, 60, 0.3);
    }

    .success {
        background: rgba(39, 174, 96, 0.1);
        color: #27ae60;
        border: 2px solid rgba(39, 174, 96, 0.3);
    }

    .info {
        background: rgba(52, 152, 219, 0.1);
        color: #3498db;
        border: 2px solid rgba(52, 152, 219, 0.3);
        text-align: left;
        font-size: 0.9em;
    }

    .back-link {
        text-align: center;
        margin-top: 20px;
    }

    .back-link a {
        color: #3498db;
        text-decoration: none;
        font-weight: 600;
    }

    .back-link a:hover {
        text-decoration: underline;
    }

    /* Animations */
    @keyframes gradientMove {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    /* Responsive design */
    @media (max-width: 600px) {
        body { padding: 10px; }
        h1 { font-size: 2em; }
        .container { padding: 20px; }
        td { padding: 10px; font-size: 0.9em; }
    }
</style>
</head>

<body>
<?php
// Step 1: Check if user submitted email to find account
if (isset($_POST['find_account'])) {
    $email = trim($_POST['user_email']);
    
    // Simple validation
    if (empty($email)) {
        $message = "Please enter your email address";
        $messageType = "error";
    } else {
        // Check if email exists in database
        $checkEmail = "SELECT * FROM tbl_manager WHERE manager_email = '$email'";
        $result = mysqli_query($conn, $checkEmail);
        
        if (mysqli_num_rows($result) > 0) {
            $showPasswordForm = true;
            $userEmail = $email;
            $message = "Account found! Now enter your new password below.";
            $messageType = "success";
        } else {
            $message = "No account found with this email address";
            $messageType = "error";
        }
    }
}

// Step 2: Update password if user submitted new password
if (isset($_POST['update_password'])) {
    $email = $_POST['user_email'];
    $newPassword = trim($_POST['new_password']);
    $confirmPassword = trim($_POST['confirm_password']);
    
    // Simple validation
    if (empty($newPassword) || empty($confirmPassword)) {
        $message = "Please fill in both password fields";
        $messageType = "error";
        $showPasswordForm = true;
        $userEmail = $email;
    } else if (strlen($newPassword) < 6) {
        $message = "Password must be at least 6 characters long";
        $messageType = "error";
        $showPasswordForm = true;
        $userEmail = $email;
    } else if ($newPassword !== $confirmPassword) {
        $message = "Passwords do not match";
        $messageType = "error";
        $showPasswordForm = true;
        $userEmail = $email;
    } else {
        // Update password in database
        $updateQuery = "UPDATE tbl_manager SET manager_password = '$newPassword' WHERE manager_email = '$email'";
        
        if (mysqli_query($conn, $updateQuery)) {
            $message = "Password updated successfully! You can now login with your new password.";
            $messageType = "success";
            $showPasswordForm = false;
        } else {
            $message = "Error updating password. Please try again.";
            $messageType = "error";
            $showPasswordForm = true;
            $userEmail = $email;
        }
    }
}
?>

<h1>Forgot Password</h1>

<div class="container">
    <?php if (!empty($message)): ?>
        <div class="message <?php echo $messageType; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <?php if (!$showPasswordForm): ?>
        <!-- Step 1: Find Account Form -->
        <div class="step-indicator">Step 1: Find Your Account</div>
        
        <div class="message info">
            Enter your email address to find your account. We'll then let you reset your password.
        </div>
        
        <form method="post" action="">
            <table>
                <tr>
                    <td class="label-cell">Email Address</td>
                    <td>
                        <input type="email" name="user_email" placeholder="Enter your email" required />
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="submit" name="find_account" value="Find My Account" class="btn btn-primary" />
                    </td>
                </tr>
            </table>
        </form>
        
    <?php else: ?>
        <!-- Step 2: Reset Password Form -->
        <div class="step-indicator">Step 2: Set New Password</div>
        
        <div class="message info">
            <strong>Account found:</strong> <?php echo $userEmail; ?><br/>
            Now enter your new password below.
        </div>
        
        <form method="post" action="">
            <input type="hidden" name="user_email" value="<?php echo $userEmail; ?>" />
            
            <table>
                <tr>
                    <td class="label-cell">New Password</td>
                    <td>
                        <input type="password" name="new_password" placeholder="Enter new password" required />
                    </td>
                </tr>
                <tr>
                    <td class="label-cell">Confirm Password</td>
                    <td>
                        <input type="password" name="confirm_password" placeholder="Confirm new password" required />
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="submit" name="update_password" value="Update Password" class="btn btn-success" />
                    </td>
                </tr>
            </table>
        </form>
    <?php endif; ?>
    
    <div class="back-link">
        <a href="login.php">← Back to Login</a>
    </div>
</div>

</body>
</html>