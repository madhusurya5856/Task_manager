<?php
// --- PART 1: PHP LOGIC ---
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (!file_exists('db.php')) {
    die("Error: db.php file not found.");
}
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize inputs
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    if (empty($username) || empty($email) || empty($password)) {
        echo "<script>alert('All fields are required!');</script>";
    } else {
        // Check if email already exists
        $check = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($conn, $check);

        if (mysqli_num_rows($result) > 0) {
            echo "<script>alert('Email already registered! Please login.'); window.location.href='login.php';</script>";
        } else {
            // Create new user
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$hashed_password')";

            if (mysqli_query($conn, $sql)) {
                echo "<script>alert('Account created successfully!'); window.location.href='login.php';</script>";
            } else {
                echo "Error: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow Pro | Sign Up</title>

    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>📝</text></svg>">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <script>
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
    </script>

    <style>
        /* --- 1. RESET & LAYOUT --- */
        * { box-sizing: border-box; }
        body { 
            font-family: 'Inter', sans-serif; 
            margin: 0; 
            padding: 0; 
            height: 100vh; 
            display: flex; 
            overflow: hidden; 
        }

        /* --- 2. LEFT SIDE (BRANDING) --- */
        .split-left {
            width: 50%;
            background: linear-gradient(135deg, #4f46e5 0%, #2563eb 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
            padding: 40px;
        }

        .brand-icon-large svg {
            width: 120px;
            height: 120px;
            fill: white;
            margin-bottom: 20px;
            filter: drop-shadow(0 10px 15px rgba(0,0,0,0.2));
        }

        .split-left h1 { font-size: 3rem; margin: 0; font-weight: 800; letter-spacing: -1px; }
        .split-left p { font-size: 1.2rem; opacity: 0.9; margin-top: 10px; font-weight: 300; }

        /* --- 3. RIGHT SIDE (FORM) --- */
        .split-right {
            width: 50%;
            background: #ffffff;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
            transition: background 0.3s;
        }

        .login-wrapper {
            width: 100%;
            max-width: 400px;
        }

        .login-header { margin-bottom: 30px; text-align: left; }
        .login-header h2 { font-size: 2rem; margin: 0; color: #1e293b; font-weight: 700; }
        .login-header p { color: #64748b; margin-top: 5px; }

        /* --- 4. FORM ELEMENTS --- */
        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; margin-bottom: 8px; color: #475569; font-weight: 500; font-size: 0.9rem; }
        
        .input-group input { 
            width: 100%; 
            padding: 14px; 
            border: 1px solid #e2e8f0; 
            border-radius: 10px; 
            font-size: 1rem; 
            transition: 0.2s; 
            background: #f8fafc;
        }
        
        .input-group input:focus { 
            border-color: #4f46e5; 
            outline: none; 
            background: #fff; 
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1); 
        }

        .primary-btn { 
            width: 100%; 
            padding: 14px; 
            background: #2563eb; 
            color: white; 
            border: none; 
            border-radius: 10px; 
            font-weight: 600; 
            font-size: 1rem; 
            cursor: pointer; 
            transition: 0.2s; 
            margin-top: 10px;
        }
        .primary-btn:hover { background: #1d4ed8; transform: translateY(-1px); }

        .links { 
            text-align: center;
            margin-top: 20px; 
            font-size: 0.9rem; 
            color: #64748b;
        }
        .links a { color: #2563eb; text-decoration: none; font-weight: 500; }
        .links a:hover { text-decoration: underline; }

        /* --- 5. DARK MODE --- */
        [data-theme="dark"] .split-right { background: #0f172a; }
        [data-theme="dark"] .login-header h2 { color: #fff; }
        [data-theme="dark"] .input-group label { color: #cbd5e1; }
        [data-theme="dark"] .input-group input { background: #1e293b; border-color: #334155; color: white; }
        [data-theme="dark"] .input-group input:focus { border-color: #6366f1; }

        /* --- 6. MOBILE --- */
        @media (max-width: 768px) {
            .split-left { display: none; }
            .split-right { width: 100%; }
        }
    </style>
</head>
<body>

    <div class="split-left">
        <div class="brand-icon-large">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
            </svg>
        </div>
        <h1>TaskFlow Pro</h1>
        <p>Join us and get organized today!</p>
    </div>

    <div class="split-right">
        <div class="login-wrapper">
            <div class="login-header">
                <h2>Create Account</h2>
                <p>Start managing your tasks effectively.</p>
            </div>

            <form action="signup.php" method="POST">
                <div class="input-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="e.g. Madhusurya" required>
                </div>

                <div class="input-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="name@example.com" required>
                </div>
                
                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Create a strong password" required>
                </div>
                
                <button type="submit" class="primary-btn">Sign Up</button>
                
                <div class="links">
                    Already have an account? <a href="login.php">Log in here</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>