<?php
// --- PART 1: PHP LOGIC ---
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        echo "<script>alert('Please fill in all fields');</script>";
    } else {
        $query = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($conn, $query);
        $user = mysqli_fetch_assoc($result);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['username'];
            header("Location: index.php");
            exit();
        } else {
            echo "<script>alert('Invalid Email or Password');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow Pro | Login</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>📝</text></svg>">
    <link rel="stylesheet" href="auth_style.css?v=<?php echo time(); ?>">
</head>
<body>
  <div class="container">
    <div class="auth-card">
      <div class="white-panel panel-left">
        <h2>Welcome Back</h2>

        <form action="login.php" method="POST">
          <div class="form-group">
            <div class="input-wrapper">
              <svg viewBox="0 0 512 512"><path d="M502.3 190.8c3.9-3.1 9.7-.2 9.7 4.7V400c0 26.5-21.5 48-48 48H48c-26.5 0-48-21.5-48-48V195.6c0-5 5.7-7.8 9.7-4.7 22.4 17.4 52.1 39.5 154.1 113.6 21.1 15.4 56.7 47.8 92.2 47.6 35.7.3 72-32.8 92.3-47.6 102-74.1 131.6-96.3 154-113.7zM256 320c23.2.4 56.6-29.2 73.4-41.4 132.7-96.3 142.8-104.7 173.4-128.7 5.8-4.5 9.2-11.5 9.2-18.9v-19c0-26.5-21.5-48-48-48H48C21.5 64 0 85.5 0 112v19c0 7.4 3.4 14.3 9.2 18.9 30.6 23.9 40.7 32.4 173.4 128.7 16.8 12.2 50.2 41.8 73.4 41.4z"/></svg>
              <input type="email" name="email" placeholder="Email Address" required>
            </div>
            <div class="input-wrapper">
              <svg viewBox="0 0 448 512"><path d="M400 224h-24v-72C376 68.2 307.8 0 224 0S72 68.2 72 152v72H48c-26.5 0-48 21.5-48 48v192c0 26.5 21.5 48 48 48h352c26.5 0 48-21.5 48-48V272c0-26.5-21.5-48-48-48zm-104 0H152v-72c0-39.7 32.3-72 72-72s72 32.3 72 72v72z"/></svg>
              <input type="password" name="password" placeholder="Password" required>
            </div>
          </div>
          <a href="forgot_password.php" class="forgot-pass">Forgot your password?</a>
          <button type="submit" class="btn-solid">SIGN IN</button>
        </form>

      </div>
      <div class="green-panel panel-right">
        <div class="shape shape-circle" style="top: auto; bottom: -50px; left: auto; right: -50px;"></div>
        <div class="shape shape-triangle" style="bottom: auto; top: 60px; right: auto; left: 40px; transform: rotate(-15deg);"></div>
        <div class="shape shape-rect" style="top: auto; bottom: 100px; right: auto; left: 50px; transform: rotate(-45deg);"></div>
        <h2>Hello, Friend!</h2>
        <p>Enter your personal details<br>and start journey with us</p>
        <a href="signup.php" class="btn-ghost">SIGN UP</a>
      </div>
    </div>
  </div>
</body>
</html>