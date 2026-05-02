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
        $token = bin2hex(random_bytes(16));
        $update = "UPDATE users SET reset_token='$token' WHERE email='$email'";
        mysqli_query($conn, $update);

        // --- THE FIX: LIVE URL INSTEAD OF LOCALHOST ---
        $resetLink = "http://my-task-manager.42web.io/reset_password.php?token=" . $token;
        
        // --- SEND EMAIL VIA RESEND ---
        $api_key = 're_hbgRMUeW_F6ubFH1V8wwo3h1svdCHUmW5'; 
        
        $email_html = "
            <div style='font-family: Arial, sans-serif; padding: 20px; color: #1e293b; max-width: 500px; margin: 0 auto; border: 1px solid #e2e8f0; border-radius: 10px;'>
                <h2 style='color: #4f46e5; text-align: center;'>Password Reset Request</h2>
                <p>Hello,</p>
                <p>We received a request to reset your TaskFlow Pro password. Click the button below to set a new password:</p>
                <div style='text-align: center; margin: 30px 0;'>
                    <a href='$resetLink' style='background-color: #4f46e5; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; font-weight: bold;'>Reset My Password</a>
                </div>
                <p style='font-size: 0.85rem; color: #64748b;'>If you didn't request this, you can safely ignore this email.</p>
            </div>
        ";

        $data = json_encode(array(
            'from' => 'Task Flow Pro <onboarding@resend.dev>', 
            'to' => [$email], 
            'subject' => 'TaskFlow Pro: Password Reset',
            'html' => $email_html
        ));

        $ch = curl_init('https://api.resend.com/emails');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Authorization: Bearer ' . $api_key,
            'Content-Type: application/json'
        ));

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($http_code == 200) {
            $message = "<div style='background: #dcfce7; color: #166534; padding: 15px; border-radius: 10px; margin-bottom: 20px; font-size: 0.9rem; line-height: 1.5;'>
                            <strong>Password Reset Link Sent!</strong><br>
                            Please check your email inbox (and spam folder) for the reset link.
                        </div>";
        } else {
            // Note: If they haven't verified a domain on Resend, it will fail for emails other than the registered one.
            $message = "<div style='background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 10px; margin-bottom: 20px; text-align: center;'>Failed to send email. Resend Error: $http_code</div>";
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