<?php
session_start();
include '../includes/db.php';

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
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 0.5px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.4), inset 0 1px 0 rgba(255, 255, 255, 0.1);
        }
        .plasma-glow {
            filter: blur(100px);
            opacity: 0.3;
            z-index: -1;
        }
        @keyframes float {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-12px) rotate(3deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }
        .animate-float {
            animation: float 6s ease-in-out infinite;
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
<body class="bg-[#0b1224] text-[#dae2fd] font-inter min-h-screen flex items-center justify-center p-4 overflow-hidden selection:bg-primary/30 relative">

    <!-- Ambient Plasma Orbs -->
    <div class="absolute inset-0 pointer-events-none overflow-hidden z-0">
        <div class="plasma-glow absolute top-[-10%] left-[-10%] w-[550px] h-[550px] bg-[#6366f1] rounded-full"></div>
        <div class="plasma-glow absolute bottom-[-10%] right-[-10%] w-[600px] h-[600px] bg-[#06b6d4] rounded-full"></div>
    </div>

    <!-- Signup Container -->
    <div class="w-full max-w-4xl glass-card rounded-[32px] overflow-hidden flex flex-col md:flex-row-reverse min-h-[520px] z-10">
        
        <!-- Right side (Form panel) -->
        <div class="flex-1 p-8 md:p-12 lg:p-16 flex flex-col justify-center bg-[#0d162a]/90">
            <div class="max-w-sm w-full mx-auto">
                <div class="mb-10 text-center md:text-left">
                    <h1 class="font-geist text-3.5xl font-extrabold bg-gradient-to-r from-[#6366f1] to-[#06b6d4] bg-clip-text text-transparent tracking-tight text-3xl md:text-4xl">Create Account</h1>
                </div>
                
                <form action="signup.php" method="POST" class="space-y-4">
                    <div class="space-y-4">
                        <!-- Username Input -->
                        <div class="relative flex items-center bg-[#131b2e] border border-white/10 rounded-2xl px-5 py-3.5 focus-within:border-[#6366f1]/60 focus-within:ring-4 focus-within:ring-[#6366f1]/10 transition-all">
                            <span class="material-symbols-outlined text-on-surface-variant/70 text-lg mr-4 pointer-events-none">person</span>
                            <input type="text" name="username" placeholder="Username" required class="bg-transparent border-none p-0 w-full focus:ring-0 focus:outline-none text-sm text-on-surface placeholder:text-on-surface-variant/40" />
                        </div>
                        
                        <!-- Email Input -->
                        <div class="relative flex items-center bg-[#131b2e] border border-white/10 rounded-2xl px-5 py-3.5 focus-within:border-[#6366f1]/60 focus-within:ring-4 focus-within:ring-[#6366f1]/10 transition-all">
                            <span class="material-symbols-outlined text-on-surface-variant/70 text-lg mr-4 pointer-events-none">mail</span>
                            <input type="email" name="email" placeholder="Email Address" required class="bg-transparent border-none p-0 w-full focus:ring-0 focus:outline-none text-sm text-on-surface placeholder:text-on-surface-variant/40" />
                        </div>
                        
                        <!-- Password Input -->
                        <div class="relative flex items-center bg-[#131b2e] border border-white/10 rounded-2xl px-5 py-3.5 focus-within:border-[#6366f1]/60 focus-within:ring-4 focus-within:ring-[#6366f1]/10 transition-all">
                            <span class="material-symbols-outlined text-on-surface-variant/70 text-lg mr-4 pointer-events-none">lock</span>
                            <input type="password" name="password" placeholder="Password" required class="bg-transparent border-none p-0 w-full focus:ring-0 focus:outline-none text-sm text-on-surface placeholder:text-on-surface-variant/40" />
                        </div>
                    </div>
                    
                    <button type="submit" class="w-full py-4 bg-gradient-to-r from-[#6366f1] to-[#06b6d4] text-white font-bold text-sm rounded-full hover:opacity-95 hover:scale-[1.01] active:scale-95 transition-all shadow-[0_6px_20px_rgba(6,182,212,0.3)] uppercase tracking-widest font-geist mt-4">Sign Up</button>
                </form>
            </div>
        </div>
        
        <!-- Left side (Green/Gradient panel) - exactly matching colors and floating shapes -->
        <div class="md:w-5/12 bg-gradient-to-br from-[#8b5cf6] to-[#ec4899] p-8 md:p-12 flex flex-col justify-center text-center items-center relative overflow-hidden">
            
            <!-- Refractive floating shapes exactly like in the user image -->
            <div class="absolute inset-0 pointer-events-none overflow-hidden z-0 opacity-20">
                <!-- Floating Triangle -->
                <div class="absolute w-20 h-20 bg-white/15 border border-white/20 top-10 right-12 rotate-[15deg] rounded-lg animate-float"></div>
                <!-- Floating Circle -->
                <div class="absolute w-36 h-36 bg-white/10 border border-white/20 bottom-[-20px] left-[-30px] rounded-full animate-float" style="animation-delay: -2s;"></div>
                <!-- Floating Rounded Box -->
                <div class="absolute w-10 h-20 bg-white/15 border border-white/20 bottom-16 right-10 rotate-[-45deg] rounded-2xl animate-float" style="animation-delay: -4s;"></div>
            </div>
            
            <h2 class="font-geist text-3xl font-extrabold text-white mb-4 relative z-10">Welcome Back!</h2>
            <p class="text-sm text-white/80 leading-relaxed mb-8 max-w-xs relative z-10 font-medium">To stay connected with us please login with your personal info</p>
            <a href="login.php" class="relative z-10 px-10 py-3.5 border border-white/60 hover:bg-white hover:text-[#8b5cf6] text-white font-bold rounded-full transition-all hover:scale-105 active:scale-95 text-xs uppercase tracking-widest font-geist">Sign In</a>
        </div>
    </div>

</body>
</html>
