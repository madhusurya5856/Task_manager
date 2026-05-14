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
            $message = "<div style='background: #dcfce7; color: #166534; padding: 15px; border-radius: 10px; margin-bottom: 20px; font-size: 0.9rem; line-height: 1.5; text-align: left;'>
                            <strong>Password Reset Link Sent!</strong><br>
                            Please check your email inbox (and spam folder) for the reset link.
                        </div>";
        } else {
            // Note: If they haven't verified a domain on Resend, it will fail for emails other than the registered one.
            $message = "<div style='background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 10px; margin-bottom: 20px; text-align: left;'>Failed to send email. Resend Error: $http_code</div>";
        }
    } else {
        $message = "<div style='background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 10px; margin-bottom: 20px; text-align: left;'>Email not found!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow Pro | Forgot Password</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>📝</text></svg>">
    <link rel="stylesheet" href="auth_style.css?v=<?php echo time(); ?>">
</head>
<body>
  <div class="bg-yellow-blob"></div>
  <div class="bg-red-blob"></div>

  <div class="container">
    <div class="auth-card">
      <div class="green-panel panel-left">
        <div class="shape shape-circle"></div>
        <div class="shape shape-triangle"></div>
        <div class="shape shape-rect"></div>
        <h2>Hello, Friend!</h2>
        <p>Enter your personal details<br>and start journey with us</p>
        <a href="signup.php" class="btn-ghost">SIGN UP</a>
      </div>
      <div class="white-panel panel-right">
        <h2>Forgot Password</h2>
        
        <form method="POST" style="margin-top: 20px; width: 100%; max-width: 340px;">
          <?php echo $message; ?>
          
          <div class="form-group" style="margin-bottom: 15px;">
            <div class="input-wrapper">
              <svg viewBox="0 0 512 512"><path d="M502.3 190.8c3.9-3.1 9.7-.2 9.7 4.7V400c0 26.5-21.5 48-48 48H48c-26.5 0-48-21.5-48-48V195.6c0-5 5.7-7.8 9.7-4.7 22.4 17.4 52.1 39.5 154.1 113.6 21.1 15.4 56.7 47.8 92.2 47.6 35.7.3 72-32.8 92.3-47.6 102-74.1 131.6-96.3 154-113.7zM256 320c23.2.4 56.6-29.2 73.4-41.4 132.7-96.3 142.8-104.7 173.4-128.7 5.8-4.5 9.2-11.5 9.2-18.9v-19c0-26.5-21.5-48-48-48H48C21.5 64 0 85.5 0 112v19c0 7.4 3.4 14.3 9.2 18.9 30.6 23.9 40.7 32.4 173.4 128.7 16.8 12.2 50.2 41.8 73.4 41.4z"/></svg>
              <input type="email" name="email" placeholder="Enter Email" required>
            </div>
          </div>
          <button type="submit" class="btn-solid" style="margin-bottom: 20px; width: 100%;">Send Reset Link</button>
          
          <a href="login.php" class="forgot-pass" style="font-size: 14px; color: #50BBA0; font-weight: bold;">Back To SIGN IN</a>
        </form>
      </div>
    </div>
  </div>
</body>
</html>