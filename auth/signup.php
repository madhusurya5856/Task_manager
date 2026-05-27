<?php
session_start();
include '../db.php';

if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    if (empty($username) || empty($email) || empty($password)) {
        echo "<script>alert('All fields are required!');</script>";
    } else {
        $check = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($conn, $check);

        if (mysqli_num_rows($result) > 0) {
            echo "<script>alert('Email already registered! Please login.'); window.location.href='login.php';</script>";
        } else {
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
<html class="dark" lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow Pro | Sign Up</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 512 512'%3E%3Crect width='512' height='512' rx='100' fill='%238b5cf6'/%3E%3Cpath d='M368 216L220 364L144 288' fill='none' stroke='white' stroke-width='40' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E">
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@100..900&family=Inter:wght@100..900&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <style>
        .glass-card {
            background: rgba(23, 31, 51, 0.4);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 0.5px solid rgba(255, 255, 255, 0.08);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .plasma-glow {
            filter: blur(95px);
            opacity: 0.35;
            z-index: -1;
        }
    </style>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#a078ff",
                        "secondary": "#03b5d3",
                        "tertiary": "#ffb869",
                        "error": "#ffb4ab",
                        "background": "#0b1326",
                        "surface-container": "#171f33",
                        "surface-container-low": "#131b2e",
                        "on-surface": "#dae2fd",
                        "on-surface-variant": "#cbc3d7",
                    },
                    fontFamily: {
                        "geist": ["Geist", "sans-serif"],
                        "inter": ["Inter", "sans-serif"],
                    }
                },
            },
        }
    </script>
</head>
<body class="bg-background text-on-surface font-inter min-h-screen flex items-center justify-center p-4 overflow-hidden selection:bg-primary/30 relative">

    <!-- Ambient Plasma Orbs -->
    <div class="absolute inset-0 pointer-events-none overflow-hidden z-0">
        <div class="plasma-glow absolute top-[-20%] left-[-20%] w-[600px] h-[600px] bg-primary rounded-full"></div>
        <div class="plasma-glow absolute bottom-[-20%] right-[-20%] w-[600px] h-[600px] bg-secondary rounded-full"></div>
    </div>

    <!-- Signup Container -->
    <div class="w-full max-w-4xl glass-card rounded-[32px] overflow-hidden flex flex-col md:flex-row-reverse min-h-[500px] z-10 shadow-2xl">
        <!-- Left side (Green/Gradient panel) - mirrored for signup visual fun -->
        <div class="md:w-5/12 bg-gradient-to-br from-secondary/20 to-primary/20 p-8 md:p-12 flex flex-col justify-center text-center items-center border-b md:border-b-0 md:border-l border-white/10 relative overflow-hidden">
            <div class="plasma-glow absolute w-48 h-48 bg-secondary rounded-full opacity-40 blur-3xl"></div>
            
            <h2 class="font-geist text-3xl font-extrabold text-secondary mb-4 relative z-10">Welcome Back!</h2>
            <p class="text-sm text-on-surface-variant/80 leading-relaxed mb-8 max-w-xs relative z-10">To stay connected with us please sign in with your personal account.</p>
            <a href="login.php" class="relative z-10 px-8 py-3 bg-white/5 hover:bg-white/10 text-secondary border border-secondary/40 font-bold rounded-full transition-all hover:scale-105 active:scale-95 text-xs uppercase tracking-widest">Sign In</a>
        </div>
        
        <!-- Right side (Form panel) -->
        <div class="flex-1 p-8 md:p-12 flex flex-col justify-center">
            <div class="max-w-md w-full mx-auto">
                <div class="mb-8">
                    <h1 class="font-geist text-3xl font-extrabold bg-gradient-to-r from-secondary to-primary bg-clip-text text-transparent tracking-tight">Create Account</h1>
                    <p class="text-xs text-on-surface-variant/60 font-semibold mt-1 uppercase tracking-wider">Start journey with TaskFlow Pro</p>
                </div>
                
                <form action="signup.php" method="POST" class="space-y-4">
                    <div class="space-y-4">
                        <!-- Username Input -->
                        <div class="relative flex items-center bg-surface-container-low/50 border border-white/5 rounded-2xl px-5 py-3.5 focus-within:border-primary/50 focus-within:ring-4 focus-within:ring-primary/10 transition-all">
                            <span class="material-symbols-outlined text-on-surface-variant text-xl mr-3 pointer-events-none">person</span>
                            <input type="text" name="username" placeholder="Username" required class="bg-transparent border-none p-0 w-full focus:ring-0 focus:outline-none text-sm text-on-surface placeholder:text-on-surface-variant/40" />
                        </div>
                        
                        <!-- Email Input -->
                        <div class="relative flex items-center bg-surface-container-low/50 border border-white/5 rounded-2xl px-5 py-3.5 focus-within:border-primary/50 focus-within:ring-4 focus-within:ring-primary/10 transition-all">
                            <span class="material-symbols-outlined text-on-surface-variant text-xl mr-3 pointer-events-none">mail</span>
                            <input type="email" name="email" placeholder="Email Address" required class="bg-transparent border-none p-0 w-full focus:ring-0 focus:outline-none text-sm text-on-surface placeholder:text-on-surface-variant/40" />
                        </div>
                        
                        <!-- Password Input -->
                        <div class="relative flex items-center bg-surface-container-low/50 border border-white/5 rounded-2xl px-5 py-3.5 focus-within:border-primary/50 focus-within:ring-4 focus-within:ring-primary/10 transition-all">
                            <span class="material-symbols-outlined text-on-surface-variant text-xl mr-3 pointer-events-none">lock</span>
                            <input type="password" name="password" placeholder="Password" required class="bg-transparent border-none p-0 w-full focus:ring-0 focus:outline-none text-sm text-on-surface placeholder:text-on-surface-variant/40" />
                        </div>
                    </div>
                    
                    <button type="submit" class="w-full mt-2 py-4 bg-gradient-to-r from-secondary to-primary text-background font-bold text-sm rounded-2xl hover:opacity-95 hover:scale-[1.01] active:scale-95 transition-all shadow-[0_0_20px_rgba(3,181,211,0.25)] uppercase tracking-wider">Sign Up</button>
                </form>
            </div>
        </div>
    </div>

</body>
</html>
