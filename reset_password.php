<?php
include 'db.php';
$message = "";

// Get token from URL or from the submitted form
$token = isset($_GET['token']) ? $_GET['token'] : (isset($_POST['token']) ? $_POST['token'] : "");

if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($token)) {
    $new_pass = $_POST['password'];

    // 1. Verify Token using Prepared Statements (Safer for Live Servers)
    $stmt = $conn->prepare("SELECT * FROM users WHERE reset_token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // 2. Update Password & Clear Token
        $hashed_pass = password_hash($new_pass, PASSWORD_BCRYPT);
        $update_stmt = $conn->prepare("UPDATE users SET password = ?, reset_token = NULL WHERE reset_token = ?");
        $update_stmt->bind_param("ss", $hashed_pass, $token);
        
        if ($update_stmt->execute()) {
            echo "<script>alert('Password updated! Please login.'); window.location.href='login.php';</script>";
        } else {
            $message = "<div style='color: #ef4444; background: #fee2e2; padding: 10px; border-radius: 8px; margin-bottom: 15px; text-align: center;'>Database error.</div>";
        }
    } else {
        $message = "<div style='color: #ef4444; background: #fee2e2; padding: 10px; border-radius: 8px; margin-bottom: 15px; text-align: center;'>Invalid or expired link.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow Pro | Set New Password</title>
    
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>📝</text></svg>">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    
    <script>
        const savedTheme = localStorage.getItem('theme') || 'dark';
        document.documentElement.setAttribute('data-theme', savedTheme);
    </script>
</head>
<body>

    <div class="forgot-container auth-container">
        <h2>Set New Password</h2>
        <p style="color: var(--text-muted); margin-bottom: 30px;">Please create a strong, secure password.</p>
        
        <?php echo $message; ?>
        
        <form method="POST">
            <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
            <div class="form-group">
                <label>New Password</label>
                <input type="password" name="password" class="form-control" required placeholder="Enter new password">
            </div>
            
            <button type="submit" class="auth-btn">Update Password</button>
        </form>
    </div>

</body>
</html>