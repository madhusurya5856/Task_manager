<?php
session_start();
include 'db.php';

if (!isset($_SESSION['reset_email'])) {
    header("Location: forgot_password.php");
    exit();
}

$message = "";
$email = $_SESSION['reset_email'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $otp = mysqli_real_escape_string($conn, trim($_POST['otp']));

    if (empty($otp)) {
        $message = "<div style='background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 10px; margin-bottom: 20px; text-align: center;'>Please enter the verification code.</div>";
    } else {
        // Query to check if the OTP matches the reset_token in database
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND reset_token = ?");
        $stmt->bind_param("ss", $email, $otp);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Success: OTP matches. Redirect to reset_password.php with the code as the token.
            header("Location: reset_password.php?token=" . urlencode($otp));
            exit();
        } else {
            $message = "<div style='background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 10px; margin-bottom: 20px; text-align: center;'>Invalid or expired security code.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow Pro | Verify Security Code</title>

    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>📝</text></svg>">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    
    <script>
        const savedTheme = localStorage.getItem('theme') || 'dark';
        document.documentElement.setAttribute('data-theme', savedTheme);
    </script>
</head>
<body>

    <div class="forgot-container auth-container">
        <h2>Verify OTP</h2>
        <p style="color: var(--text-muted); margin-bottom: 20px;">We have sent a 6-digit security code to your email address.</p>
        <p style="color: #4f46e5; font-weight: bold; text-align: center; margin-bottom: 20px; font-size: 0.95rem;"><?php echo htmlspecialchars($email); ?></p>

        <?php echo $message; ?>

        <form method="POST">
            <div class="form-group">
                <label>6-Digit Security Code</label>
                <input type="text" name="otp" class="form-control" placeholder="123456" maxlength="6" pattern="\d{6}" required autocomplete="one-time-code" style="text-align: center; font-size: 1.5rem; letter-spacing: 4px;">
            </div>
            
            <button type="submit" class="auth-btn">Verify & Continue</button>
            
            <div class="switch-link">
                Didn't get the code? <a href="forgot_password.php">Resend Code</a>
            </div>
        </form>
    </div>

</body>
</html>
