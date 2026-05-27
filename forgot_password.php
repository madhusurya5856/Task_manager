<?php
// --- PART 1: PHP LOGIC ---
session_start();
include 'db.php';
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    
    // Check if email exists
    $check = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {
        $otp = rand(100000, 999999);
        $update = "UPDATE users SET reset_token='$otp' WHERE email='$email'";
        mysqli_query($conn, $update);

        $email_html = "
            <div style='font-family: Arial, sans-serif; padding: 20px; color: #1e293b; max-width: 500px; margin: 0 auto; border: 1px solid #e2e8f0; border-radius: 10px;'>
                <h2 style='color: #4f46e5; text-align: center;'>Security Verification Code</h2>
                <p>Hello,</p>
                <p>We received a request to reset your TaskFlow Pro password. Use the security code below to complete the verification process:</p>
                <div style='text-align: center; margin: 30px 0;'>
                    <div style='display: inline-block; background-color: #f1f5f9; border: 1px solid #cbd5e1; color: #1e293b; padding: 15px 30px; font-size: 2rem; font-weight: bold; letter-spacing: 5px; border-radius: 8px;'>$otp</div>
                </div>
                <p style='font-size: 0.85rem; color: #64748b; text-align: center;'>This verification code is secure and will expire shortly. Do not share this code with anyone.</p>
            </div>
        ";

        // --- SEND EMAIL VIA GMAIL SMTP ---
        require_once 'mailer.php';
        $send_result = sendEmail($email, 'TaskFlow Pro: Verification Code', $email_html);

        if ($send_result === true) {
            $_SESSION['reset_email'] = $email;
            header("Location: verify_otp.php");
            exit();
        } else {
            $message = "<div style='background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 10px; margin-bottom: 20px; text-align: center;'>Failed to send email. Error: " . htmlspecialchars($send_result) . "</div>";
        }
    } else {
        $message = "<div style='background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 10px; margin-bottom: 20px; text-align: center;'>Email not found!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow Pro | Forgot Password</title>

    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>📝</text></svg>">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    
    <script>
        const savedTheme = localStorage.getItem('theme') || 'dark';
        document.documentElement.setAttribute('data-theme', savedTheme);
    </script>
</head>
<body>

    <div class="forgot-container auth-container">
        <h2>Reset Password</h2>
        <p style="color: var(--text-muted); margin-bottom: 30px;">Enter your email to receive a recovery link.</p>

        <?php echo $message; ?>

        <form method="POST">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
            </div>
            
            <button type="submit" class="auth-btn">Send Reset Link</button>
            
            <div class="switch-link">
                Remembered it? <a href="login.php">Back to Login</a>
            </div>
        </form>
    </div>

</body>
</html>