<?php
include '../includes/db.php';
$message = "";

$token = isset($_GET['token']) ? $_GET['token'] : (isset($_POST['token']) ? $_POST['token'] : "");

if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($token)) {
    $new_pass = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE reset_token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $hashed_pass = password_hash($new_pass, PASSWORD_BCRYPT);
        $update_stmt = $conn->prepare("UPDATE users SET password = ?, reset_token = NULL WHERE reset_token = ?");
        $update_stmt->bind_param("ss", $hashed_pass, $token);
        
        if ($update_stmt->execute()) {
            echo "<script>alert('Password updated! Please login.'); window.location.href='login.php';</script>";
        } else {
            $message = "<div class='p-4 bg-error/10 border border-error/30 text-error rounded-2xl text-xs text-center font-medium mb-5'>Database error.</div>";
        }
    } else {
        $message = "<div class='p-4 bg-error/10 border border-error/30 text-error rounded-2xl text-xs text-center font-medium mb-5'>Invalid or expired link.</div>";
    }
}
?>
<!DOCTYPE html>
<html class="dark" lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow Pro | Set New Password</title>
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

    <!-- Card Container -->
    <div class="w-full max-w-md glass-card rounded-[32px] p-8 md:p-10 z-10 shadow-2xl relative">
        <div class="mb-8 text-center">
            <div class="w-12 h-12 bg-primary/10 rounded-2xl flex items-center justify-center text-primary mx-auto mb-4 border border-primary/20">
                <span class="material-symbols-outlined text-2xl">password</span>
            </div>
            <h1 class="font-geist text-2xl font-extrabold bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">Set New Password</h1>
            <p class="text-xs text-on-surface-variant/70 mt-2">Please create a strong, secure password for your account.</p>
        </div>

        <?php echo $message; ?>

        <form method="POST" class="space-y-6">
            <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

            <!-- Password Input -->
            <div class="relative flex items-center bg-surface-container-low/50 border border-white/5 rounded-2xl px-5 py-3.5 focus-within:border-primary/50 focus-within:ring-4 focus-within:ring-primary/10 transition-all">
                <span class="material-symbols-outlined text-on-surface-variant text-xl mr-3 pointer-events-none">lock</span>
                <input type="password" name="password" placeholder="New Password" required class="bg-transparent border-none p-0 w-full focus:ring-0 focus:outline-none text-sm text-on-surface placeholder:text-on-surface-variant/40" />
            </div>

            <button type="submit" class="w-full py-4 bg-gradient-to-r from-primary to-secondary text-background font-bold text-sm rounded-2xl hover:opacity-95 hover:scale-[1.01] active:scale-95 transition-all shadow-[0_0_20px_rgba(160,120,255,0.25)] uppercase tracking-wider">Update Password</button>
        </form>
    </div>

</body>
</html>
