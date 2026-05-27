<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM tasks WHERE user_id = '$user_id' ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

$tasks = [];
$total_tasks = 0;
$pending_count = 0;
$completed_count = 0;
$high_priority_count = 0;

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $tasks[] = $row;
        if ($row['completed']) {
            $completed_count++;
        } else {
            $pending_count++;
            if ($row['priority'] === 'high') {
                $high_priority_count++;
            }
        }
    }
    $total_tasks = count($tasks);
}
$completion_percentage = ($total_tasks > 0) ? round(($completed_count / $total_tasks) * 100) : 0;
?>
<!DOCTYPE html>
<html class="dark" lang="en">
<head>
    <link rel="manifest" href="manifest.json">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow Pro | Dashboard</title>
    
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 512 512'%3E%3Crect width='512' height='512' rx='100' fill='%238b5cf6'/%3E%3Cpath d='M368 216L220 364L144 288' fill='none' stroke='white' stroke-width='40' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E">
    
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@100..900&family=Inter:wght@100..900&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .glass-card {
            background: rgba(23, 31, 51, 0.4);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 0.5px solid rgba(255, 255, 255, 0.08);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .glass-card:hover {
            border-color: rgba(255, 255, 255, 0.15);
            box-shadow: 0 0 25px rgba(139, 92, 246, 0.15);
        }
        .plasma-glow {
            filter: blur(90px);
            opacity: 0.35;
            z-index: -1;
        }
        .custom-checkbox:checked {
            background: linear-gradient(135deg, #a078ff 0%, #03b5d3 100%);
            box-shadow: 0 0 10px rgba(160, 120, 255, 0.5);
            border-color: transparent;
        }
        .progress-glow {
            box-shadow: 0 0 12px #a078ff;
        }
        
        /* Dropdown Styling */
        select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23cbc3d7' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 14px;
        }
        option {
            background: #131b2e;
            color: #dae2fd;
        }
        
        /* Animations */
        @keyframes slideInUp {
            0% { opacity: 0; transform: translateY(20px) scale(0.98); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }
        .task-item-anim {
            animation: slideInUp 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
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
                        "surface": "#0b1326",
                        "surface-container": "#171f33",
                        "surface-container-low": "#131b2e",
                        "surface-container-lowest": "#060e20",
                        "surface-bright": "#31394d",
                        "on-surface": "#dae2fd",
                        "on-surface-variant": "#cbc3d7",
                        "outline": "#958ea0",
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
<body class="bg-background text-on-surface font-inter min-h-screen overflow-x-hidden selection:bg-primary/30">

    <!-- Ambient Plasma Orbs -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden z-0">
        <div class="plasma-glow absolute top-[-10%] left-[-10%] w-[500px] h-[500px] bg-primary rounded-full"></div>
        <div class="plasma-glow absolute bottom-[-10%] right-[-10%] w-[600px] h-[600px] bg-secondary rounded-full"></div>
        <div class="plasma-glow absolute top-[30%] right-[10%] w-[300px] h-[300px] bg-tertiary rounded-full opacity-20"></div>
    </div>

    <!-- Sidebar overlay for Mobile -->
    <div id="sidebarOverlay" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-40 hidden transition-opacity duration-300 opacity-0"></div>

    <!-- SideNavBar -->
    <aside id="sidebar" class="fixed left-0 top-0 h-full w-64 bg-surface-container/30 backdrop-blur-xl border-r border-white/10 flex flex-col py-8 z-50 transition-transform duration-300 -translate-x-full md:translate-x-0">
        <div class="px-6 mb-8 flex justify-between items-center">
            <div>
                <h1 class="font-geist text-2xl font-bold text-primary tracking-tight">TaskFlow Pro</h1>
                <p class="font-geist text-xs text-on-surface-variant opacity-70 uppercase tracking-widest">Productivity Hub</p>
            </div>
            <!-- Close button for Mobile -->
            <button id="sidebarClose" class="md:hidden text-on-surface-variant hover:text-primary transition-colors focus:outline-none">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <!-- Logged In User Info -->
        <div class="px-6 py-4 mb-6 bg-white/5 rounded-2xl mx-4 border border-white/5">
            <p class="text-[10px] text-on-surface-variant font-geist uppercase tracking-widest">Logged in as</p>
            <p class="text-sm font-semibold text-primary truncate mt-0.5"><?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
        </div>

        <nav class="flex-1 px-4 space-y-1.5">
            <!-- Active Tab: Dashboard -->
            <a class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300 text-primary border-r-2 border-primary bg-primary/10 shadow-[0_0_15px_rgba(160,120,255,0.15)]" href="#">
                <span class="material-symbols-outlined">grid_view</span>
                <span class="font-geist text-sm font-semibold">Dashboard</span>
            </a>
            
            <div class="h-px bg-white/10 my-4 mx-2"></div>
            
            <!-- Category Filter Section inside Sidebar -->
            <div class="px-4 py-2">
                <p class="text-[10px] text-on-surface-variant font-geist uppercase tracking-widest mb-2">Categories</p>
            </div>
            
            <button onclick="selectCategoryFilter('all')" id="cat-all" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-300 text-left font-medium text-primary bg-primary/10">
                <span class="w-2.5 h-2.5 rounded-full bg-primary shadow-[0_0_8px_var(--primary)]"></span>
                <span class="text-xs font-geist">All Categories</span>
            </button>
            
            <button onclick="selectCategoryFilter('college')" id="cat-college" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-300 text-left font-medium text-on-surface-variant hover:bg-white/5">
                <span class="w-2.5 h-2.5 rounded-full bg-blue-500 shadow-[0_0_8px_#3b82f6]"></span>
                <span class="text-xs font-geist">🎓 College</span>
            </button>
            
            <button onclick="selectCategoryFilter('freelance')" id="cat-freelance" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-300 text-left font-medium text-on-surface-variant hover:bg-white/5">
                <span class="w-2.5 h-2.5 rounded-full bg-purple-500 shadow-[0_0_8px_#a855f7]"></span>
                <span class="text-xs font-geist">💻 Freelance</span>
            </button>
            
            <button onclick="selectCategoryFilter('personal')" id="cat-personal" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-300 text-left font-medium text-on-surface-variant hover:bg-white/5">
                <span class="w-2.5 h-2.5 rounded-full bg-pink-500 shadow-[0_0_8px_#ec4899]"></span>
                <span class="text-xs font-geist">🏠 Personal</span>
            </button>
        </nav>

        <div class="px-4 mt-auto space-y-2">
            <div class="h-px bg-white/10 my-4"></div>
            <a class="flex items-center gap-3 px-4 py-2.5 text-on-surface-variant hover:text-error transition-colors rounded-xl hover:bg-error/5" href="logout.php">
                <span class="material-symbols-outlined">logout</span>
                <span class="font-geist text-xs font-semibold uppercase tracking-wider">Logout</span>
            </a>
        </div>
    </aside>

    <!-- Hidden native filter to integrate with script.js legacy events -->
    <select id="categoryFilter" onchange="updateCategoryFilter()" style="display: none;">
        <option value="all">all</option>
        <option value="college">college</option>
        <option value="freelance">freelance</option>
        <option value="personal">personal</option>
    </select>

    <!-- Main Content Area -->
    <main class="ml-0 md:ml-64 min-h-screen flex flex-col relative z-10">
        
        <!-- Header -->
        <header class="sticky top-0 z-40 bg-background/80 backdrop-blur-md flex justify-between items-center px-6 md:px-10 py-6 border-b border-white/5">
            <div class="flex items-center gap-4 flex-1">
                <!-- Hamburger Button for Mobile -->
                <button id="sidebarToggle" class="md:hidden p-2 text-on-surface-variant hover:text-primary transition-colors focus:outline-none mr-2 bg-white/5 rounded-xl border border-white/10">
                    <span class="material-symbols-outlined">menu</span>
                </button>
                <div class="relative w-full max-w-md group hidden sm:block">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant" data-icon="search">search</span>
                    <input id="searchInput" onkeyup="searchTasks()" class="w-full bg-surface-container-low border border-white/5 rounded-full py-2.5 pl-12 pr-4 focus:outline-none focus:border-primary/50 focus:ring-4 focus:ring-primary/10 text-sm transition-all text-on-surface placeholder:text-on-surface-variant/50" placeholder="Search your tasks..." type="text"/>
                </div>
            </div>
            
            <div class="flex items-center gap-6">
                <span class="text-xs font-semibold text-primary bg-primary/10 border border-primary/20 px-4 py-2 rounded-full hidden sm:inline-block shadow-[0_0_10px_rgba(160,120,255,0.1)]" id="currentDate"></span>
                <div class="w-10 h-10 rounded-full border border-primary/30 p-0.5 overflow-hidden bg-surface-container">
                    <img alt="User profile" class="w-full h-full object-cover rounded-full" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCoX-XsKpw_N2cppA03eVM9sQOesmo97fMIqwLZjl_3Cnues9WFKULKE-C5tU_4mgLiOqCf8zLwBeAOs-wsgT55I3lO8GaIlSp---ywcCnP0jVL1RedIYrU1nPk8wGALxYygyKlg4f4KpjcLpAt6AUsSsKe3AusFKIEaMuVba2OiQHNaxiE6x6D_vbbujOWmAYIRRb_EgubggX8G27UBj4qdjrCgdzTPe2C0mOZwzF5IFppoNn_VBzeC2MpGW7VGUJdCq8K5J5U8HM5"/>
                </div>
            </div>
        </header>

        <!-- Dashboard Canvas -->
        <div class="p-6 md:p-10 space-y-8 flex-1">
            
            <!-- Mobile Search Bar -->
            <div class="relative w-full group sm:hidden">
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                <input id="searchInputMobile" onkeyup="syncAndSearchTasks(this.value)" class="w-full bg-surface-container border border-white/5 rounded-full py-3 pl-12 pr-4 focus:outline-none focus:border-primary/50 focus:ring-4 focus:ring-primary/10 text-sm transition-all text-on-surface placeholder:text-on-surface-variant/50" placeholder="Search your tasks..." type="text"/>
            </div>

            <!-- Bento Stat Cards -->
            <section class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
                <!-- Total Card -->
                <div class="glass-card p-5 md:p-6 rounded-2xl flex flex-col justify-between h-28 md:h-32 relative overflow-hidden group">
                    <div class="flex justify-between items-start">
                        <span class="text-[10px] md:text-xs font-semibold font-geist uppercase text-on-surface-variant tracking-wider">Total Tasks</span>
                        <span class="material-symbols-outlined text-primary text-xl md:text-2xl">inventory_2</span>
                    </div>
                    <div class="text-2xl md:text-4xl font-bold text-on-surface font-geist" id="totalCountDisplay"><?php echo $total_tasks; ?></div>
                    <div class="absolute -bottom-2 -right-2 opacity-5 transition-transform group-hover:scale-110 pointer-events-none">
                        <span class="material-symbols-outlined text-[60px] md:text-[80px]">inventory_2</span>
                    </div>
                </div>

                <!-- Pending Card -->
                <div class="glass-card p-5 md:p-6 rounded-2xl flex flex-col justify-between h-28 md:h-32 relative overflow-hidden group">
                    <div class="flex justify-between items-start">
                        <span class="text-[10px] md:text-xs font-semibold font-geist uppercase text-on-surface-variant tracking-wider">Pending</span>
                        <span class="material-symbols-outlined text-tertiary text-xl md:text-2xl">pending_actions</span>
                    </div>
                    <div class="text-2xl md:text-4xl font-bold text-on-surface font-geist" id="pendingCountDisplay"><?php echo $pending_count; ?></div>
                    <div class="absolute -bottom-2 -right-2 opacity-5 transition-transform group-hover:scale-110 pointer-events-none">
                        <span class="material-symbols-outlined text-[60px] md:text-[80px]">pending_actions</span>
                    </div>
                </div>

                <!-- Completed Card -->
                <div class="glass-card p-5 md:p-6 rounded-2xl flex flex-col justify-between h-28 md:h-32 relative overflow-hidden group">
                    <div class="flex justify-between items-start">
                        <span class="text-[10px] md:text-xs font-semibold font-geist uppercase text-on-surface-variant tracking-wider">Completed</span>
                        <span class="material-symbols-outlined text-secondary text-xl md:text-2xl">task_alt</span>
                    </div>
                    <div class="text-2xl md:text-4xl font-bold text-on-surface font-geist" id="completedCountDisplay"><?php echo $completed_count; ?></div>
                    <div class="absolute -bottom-2 -right-2 opacity-5 transition-transform group-hover:scale-110 pointer-events-none">
                        <span class="material-symbols-outlined text-[60px] md:text-[80px]">task_alt</span>
                    </div>
                </div>

                <!-- High Priority Card -->
                <div class="glass-card p-5 md:p-6 rounded-2xl flex flex-col justify-between h-28 md:h-32 relative overflow-hidden group border-primary/20 bg-primary/5">
                    <div class="flex justify-between items-start">
                        <span class="text-[10px] md:text-xs font-semibold font-geist uppercase text-primary tracking-wider">High Priority</span>
                        <span class="material-symbols-outlined text-error text-xl md:text-2xl">priority_high</span>
                    </div>
                    <div class="text-2xl md:text-4xl font-bold text-on-surface font-geist" id="highPriorityCountDisplay"><?php echo $high_priority_count; ?></div>
                    <div class="absolute -bottom-2 -right-2 opacity-5 transition-transform group-hover:scale-110 pointer-events-none">
                        <span class="material-symbols-outlined text-[60px] md:text-[80px]">priority_high</span>
                    </div>
                </div>
            </section>

            <!-- Action Bar & Add Task -->
            <section class="flex flex-col lg:flex-row gap-6">
                <!-- Quick Add panel -->
                <div class="glass-card p-6 md:p-8 rounded-2xl flex-1">
                    <div class="flex items-center gap-3 mb-6">
                        <span class="material-symbols-outlined text-primary">bolt</span>
                        <h2 class="font-geist text-base font-semibold">Quick Add Task</h2>
                    </div>
                    <form id="taskForm" action="add_task.php" method="POST" class="flex flex-col gap-4">
                        <div class="flex gap-4">
                            <input name="task_text" id="taskInput" class="flex-1 bg-surface-container-lowest border border-white/5 rounded-xl px-5 py-3 focus:outline-none focus:border-primary/50 focus:ring-4 focus:ring-primary/10 transition-all text-sm text-on-surface placeholder:text-on-surface-variant/40" placeholder="What needs to be done?" type="text" required autocomplete="off"/>
                            <button type="submit" class="px-6 md:px-8 bg-primary text-background font-bold text-sm rounded-xl hover:opacity-90 active:scale-95 transition-all shadow-[0_0_15px_rgba(160,120,255,0.3)] flex items-center gap-2">
                                <span class="material-symbols-outlined text-lg">add</span>
                                <span class="hidden sm:inline">Create Task</span>
                            </button>
                        </div>
                        
                        <!-- Extra Option Selectors -->
                        <div class="grid grid-cols-3 gap-3">
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-xs md:text-sm text-on-surface-variant pointer-events-none">label</span>
                                <select name="category" id="categoryInput" class="w-full bg-surface-container border border-white/5 rounded-xl py-2.5 pl-8 md:pl-9 pr-6 md:pr-8 text-[11px] md:text-xs text-on-surface-variant hover:text-primary transition-colors focus:outline-none appearance-none font-medium cursor-pointer">
                                    <option value="College">🎓 College</option>
                                    <option value="Freelance">💻 Freelance</option>
                                    <option value="Personal" selected>🏠 Personal</option>
                                </select>
                            </div>
                            
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-xs md:text-sm text-on-surface-variant pointer-events-none">priority_high</span>
                                <select name="priority" id="priorityInput" class="w-full bg-surface-container border border-white/5 rounded-xl py-2.5 pl-8 md:pl-9 pr-6 md:pr-8 text-[11px] md:text-xs text-on-surface-variant hover:text-primary transition-colors focus:outline-none appearance-none font-medium cursor-pointer">
                                    <option value="low">Low Priority</option>
                                    <option value="medium" selected>Medium Priority</option>
                                    <option value="high">High Priority</option>
                                </select>
                            </div>

                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-xs md:text-sm text-on-surface-variant pointer-events-none">calendar_today</span>
                                <input type="date" name="due_date" id="dateInput" class="w-full bg-surface-container border border-white/5 rounded-xl py-2.5 pl-8 md:pl-9 pr-4 text-[11px] md:text-xs text-on-surface-variant hover:text-primary transition-colors focus:outline-none font-medium cursor-pointer">
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Completion Progress Card -->
                <div class="glass-card p-6 md:p-8 rounded-2xl lg:w-80 flex flex-col justify-center gap-4">
                    <h3 class="text-[10px] md:text-xs font-semibold font-geist text-on-surface-variant uppercase tracking-wider">Completion Progress</h3>
                    <div class="h-2 w-full bg-white/5 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-primary to-secondary w-0 relative progress-glow transition-all duration-1000" id="progressFill"></div>
                    </div>
                    <div class="flex justify-between font-geist text-[10px] md:text-xs">
                        <span class="text-secondary font-bold" id="progressPercentDisplay">0% Complete</span>
                        <span class="text-on-surface-variant"><span id="completedCount">0</span> of <span id="totalCount"><?php echo $total_tasks; ?></span> tasks</span>
                    </div>
                </div>
            </section>

            <!-- Task List Section -->
            <section class="space-y-4">
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4 px-2 mb-2">
                    <h2 class="font-geist text-lg md:text-xl font-bold">Today's Focus</h2>
                    <div class="flex items-center gap-3">
                        <!-- Standard Tab Filters styled as capsules -->
                        <div class="flex bg-surface-container-low border border-white/5 rounded-full p-1 gap-1">
                            <button onclick="filterTasks('all')" id="filter-all" class="filter-item text-xs font-semibold px-4 py-1.5 rounded-full transition-all duration-300 font-geist text-primary bg-primary/10">All</button>
                            <button onclick="filterTasks('pending')" id="filter-pending" class="filter-item text-xs font-semibold px-4 py-1.5 rounded-full transition-all duration-300 font-geist text-on-surface-variant hover:text-on-surface">Pending</button>
                            <button onclick="filterTasks('completed')" id="filter-completed" class="filter-item text-xs font-semibold px-4 py-1.5 rounded-full transition-all duration-300 font-geist text-on-surface-variant hover:text-on-surface">Completed</button>
                        </div>
                        
                        <!-- Sort Filter -->
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-xs md:text-sm text-on-surface-variant pointer-events-none">sort</span>
                            <select id="sortTasks" onchange="sortTasks()" class="bg-surface-container-low border border-white/5 rounded-full py-1.5 pl-8 md:pl-9 pr-8 text-[11px] md:text-xs text-on-surface font-semibold hover:bg-surface-bright transition-colors appearance-none cursor-pointer focus:outline-none">
                                <option value="newest">Newest</option>
                                <option value="priority">Priority</option>
                                <option value="alphabetical">A-Z</option>
                            </select>
                        </div>
                        
                        <!-- Clear Completed -->
                        <button id="clearCompleted" onclick="clearCompleted()" class="flex items-center gap-2 px-4 py-1.5 bg-error/10 hover:bg-error/20 border border-error/20 text-error rounded-full text-[11px] md:text-xs font-bold uppercase transition-colors">
                            <span class="material-symbols-outlined text-xs md:text-sm">mop</span>
                            <span class="hidden sm:inline">Clear</span>
                        </button>
                    </div>
                </div>

                <!-- Empty State -->
                <div id="emptyState" class="glass-card p-12 text-center rounded-2xl" style="display: none;">
                    <span class="material-symbols-outlined text-5xl text-on-surface-variant/40 mb-3">assignment_turned_in</span>
                    <p class="text-on-surface-variant font-medium text-sm">No tasks match your selection. Start by adding one!</p>
                </div>

                <!-- Task Items List -->
                <ul class="task-list space-y-3" id="taskList">
                    <?php if ($total_tasks > 0): ?>
                        <?php foreach ($tasks as $index => $row): ?>
                            <li class="task-item glass-card group p-4 md:p-5 rounded-2xl flex items-center justify-between hover:translate-x-1 transition-transform duration-300 task-item-anim <?php echo $row['completed'] ? 'done opacity-60 bg-surface-container-low/30' : ''; ?>" style="animation-delay: <?php echo min($index * 0.05, 0.3); ?>s;">
                                <div class="flex items-center gap-4 md:gap-6 flex-1 min-w-0">
                                    <div class="relative flex items-center justify-center flex-shrink-0">
                                        <!-- Custom Checkbox -->
                                        <input type="checkbox" onchange="toggleTask(<?php echo $row['id']; ?>)" <?php echo $row['completed'] ? 'checked' : ''; ?> class="w-6 h-6 rounded-full appearance-none border-2 border-primary/40 cursor-pointer custom-checkbox transition-all" />
                                        <span class="material-symbols-outlined absolute pointer-events-none text-white text-xs check-icon <?php echo $row['completed'] ? 'opacity-100' : 'opacity-0'; ?>">check</span>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <h3 class="font-geist text-sm md:text-base font-semibold text-on-surface mb-1.5 truncate task-text <?php echo $row['completed'] ? 'line-through opacity-50' : ''; ?>">
                                            <?php echo htmlspecialchars($row['task_text']); ?>
                                        </h3>
                                        <div class="flex flex-wrap items-center gap-3">
                                            <span class="px-2 py-0.5 bg-primary/10 text-primary text-[10px] font-bold rounded-md uppercase tracking-wide border border-primary/20 category-tag">
                                                <?php echo htmlspecialchars($row['category'] ?? 'Personal'); ?>
                                            </span>
                                            
                                            <span class="flex items-center gap-1 text-[10px] text-on-surface-variant font-medium">
                                                <span class="material-symbols-outlined text-[10px] md:text-xs">calendar_today</span>
                                                <?php echo $row['due_date'] ? date("M d, Y", strtotime($row['due_date'])) : 'No Deadline'; ?>
                                            </span>

                                            <?php if (isset($row['is_ai']) && $row['is_ai'] == 1): ?>
                                                <span class="px-2 py-0.5 bg-gradient-to-r from-purple-500 to-pink-500 text-white text-[9px] font-bold rounded-md uppercase tracking-wider shadow-[0_0_8px_rgba(217,70,239,0.4)] flex items-center gap-0.5">
                                                    <span class="material-symbols-outlined text-[10px] animate-pulse">sparkles</span>AI
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 md:gap-4 ml-4 flex-shrink-0">
                                    <!-- Priority Tag -->
                                    <span class="priority-tag px-2.5 py-0.5 text-[9px] font-bold rounded-md uppercase tracking-wide <?php 
                                        if ($row['priority'] === 'high') echo 'bg-error/15 text-error border border-error/20';
                                        elseif ($row['priority'] === 'medium') echo 'bg-tertiary/15 text-tertiary border border-tertiary/20';
                                        else echo 'bg-surface-bright text-on-surface-variant border border-white/5';
                                    ?>">
                                        <?php echo htmlspecialchars($row['priority']); ?>
                                    </span>

                                    <!-- Actions (visible on card hover, or always on mobile) -->
                                    <div class="flex items-center gap-1 md:opacity-0 md:group-hover:opacity-100 transition-opacity duration-200">
                                        <button onclick="editTask(<?php echo $row['id']; ?>, '<?php echo addslashes(htmlspecialchars($row['task_text'])); ?>')" class="p-2 text-on-surface-variant hover:text-primary transition-colors duration-200 bg-white/5 hover:bg-white/10 rounded-xl" title="Edit Task">
                                            <span class="material-symbols-outlined text-base md:text-lg">edit</span>
                                        </button>
                                        <button onclick="deleteTask(<?php echo $row['id']; ?>)" class="p-2 text-on-surface-variant hover:text-error transition-colors duration-200 bg-white/5 hover:bg-white/10 rounded-xl" title="Delete Task">
                                            <span class="material-symbols-outlined text-base md:text-lg">delete</span>
                                        </button>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <script>document.addEventListener('DOMContentLoaded', () => { document.getElementById('emptyState').style.display = 'block'; });</script>
                    <?php endif; ?>
                </ul>
            </section>
        </div>
        
        <!-- Footer -->
        <footer class="bg-surface-container-low/40 backdrop-blur-lg border-t border-white/5 flex flex-col md:flex-row justify-between items-center px-6 md:px-10 py-4 fixed bottom-0 right-0 w-full md:w-[calc(100%-16rem)] z-30 gap-2 md:gap-0">
            <span class="text-[10px] text-secondary font-bold tracking-widest uppercase flex items-center gap-1.5"><span class="w-1.5 h-1.5 bg-secondary rounded-full animate-ping"></span>System Status: Operational</span>
            <div class="flex gap-6 text-[10px] font-medium text-on-surface-variant/70">
                <a class="hover:text-secondary transition-colors duration-200" href="#">Privacy Policy</a>
                <a class="hover:text-secondary transition-colors duration-200" href="#">Terms of Service</a>
            </div>
        </footer>
    </main>

    <script src="script.js?v=<?php echo time(); ?>"></script>
    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('service-worker.js');
        }
    </script>
</body>
</html>