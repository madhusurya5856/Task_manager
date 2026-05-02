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
$total_tasks = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <link rel="manifest" href="manifest.json">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow Pro | Dashboard</title>
    
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 512 512'%3E%3Crect width='512' height='512' rx='100' fill='%236366f1'/%3E%3Cpath d='M368 216L220 364L144 288' fill='none' stroke='white' stroke-width='40' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E">
    
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        .ai-badge {
            font-size: 0.65rem;
            background: linear-gradient(135deg, #8b5cf6, #d946ef);
            color: white;
            padding: 3px 8px;
            border-radius: 12px;
            margin-left: 8px;
            font-weight: 700;
            letter-spacing: 0.5px;
            box-shadow: 0 0 10px rgba(217, 70, 239, 0.4);
            vertical-align: middle;
        }
    </style>
</head>
<body>

    <div class="app-container">
        <header>
            <div class="header-main">
                <h1>TaskFlow Pro</h1>
                <div class="header-actions">
                    <span class="date-display" id="currentDate"></span>
                    <a href="logout.php" class="logout-btn" title="Logout">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </div>
            </div>
            <p>Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>
        </header>

        <section class="input-section">
            <div class="search-wrapper">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" placeholder="Search your tasks..." onkeyup="searchTasks()">
            </div>

            <form id="taskForm" action="add_task.php" method="POST">
                <div class="input-group">
                    <input type="text" name="task_text" id="taskInput" placeholder="Add a new goal..." required autocomplete="off">
                    <button type="submit" class="add-btn" title="Add Task"><i class="fas fa-plus"></i></button>
                </div>
                
                <div class="extra-options">
                    <select name="category" id="categoryInput" style="width: 32%;">
                        <option value="College">🎓 College</option>
                        <option value="Freelance">💻 Freelance</option>
                        <option value="Personal" selected>🏠 Personal</option>
                    </select>
                    <select name="priority" id="priorityInput" style="width: 32%;">
                        <option value="low">Low Priority</option>
                        <option value="medium" selected>Medium Priority</option>
                        <option value="high">High Priority</option>
                    </select>
                    <input type="date" name="due_date" id="dateInput" style="width: 32%;">
                </div>
            </form>
        </section>

        <section class="task-section">
            <div class="filter-row">
                <div class="task-filters">
                    <span id="filter-all" class="filter-item active" onclick="filterTasks('all')">All</span>
                    <span id="filter-pending" class="filter-item" onclick="filterTasks('pending')">Pending</span>
                    <span id="filter-completed" class="filter-item" onclick="filterTasks('completed')">Completed</span>
                </div>
                
                <div class="sort-section" style="display: flex; gap: 15px;">
                    <select id="categoryFilter" onchange="updateCategoryFilter()">
                        <option value="all">All Categories</option>
                        <option value="college">College</option>
                        <option value="freelance">Freelance</option>
                        <option value="personal">Personal</option>
                    </select>
                    
                    <select id="sortTasks" onchange="sortTasks()">
                        <option value="newest">Newest</option>
                        <option value="priority">Priority</option>
                        <option value="alphabetical">A-Z</option>
                    </select>
                </div>
            </div>

            <ul class="task-list" id="taskList">
                <?php 
                if ($total_tasks > 0): 
                    mysqli_data_seek($result, 0);
                    while($row = mysqli_fetch_assoc($result)): 
                ?>
                        <li class="task-item <?php echo $row['completed'] ? 'done' : ''; ?>">
                            <div class="task-details">
                                <label class="checkbox-container">
                                    <input type="checkbox" onchange="toggleTask(<?php echo $row['id']; ?>)" <?php echo $row['completed'] ? 'checked' : ''; ?>>
                                    <span class="checkmark"></span>
                                </label>
                                <div>
                                    <span class="task-text"><?php echo htmlspecialchars($row['task_text']); ?></span>
                                    <div class="task-meta">
                                        <small style="color:#94a3b8; font-size: 0.8rem;">
                                            <i class="far fa-calendar-alt"></i> <?php echo $row['due_date'] ? date("M d, Y", strtotime($row['due_date'])) : 'No Deadline'; ?>
                                        </small>
                                        
                                        <span class="category-tag category-<?php echo strtolower($row['category'] ?? 'personal'); ?>">
                                            <?php echo htmlspecialchars($row['category'] ?? 'Personal'); ?>
                                        </span>
                                        
                                        <span class="priority-tag priority-<?php echo $row['priority']; ?>">
                                            <?php echo strtoupper($row['priority']); ?>
                                        </span>
                                        
                                        <?php if(isset($row['is_ai']) && $row['is_ai'] == 1): ?>
                                            <span class="ai-badge" title="Auto-categorized by AI">✨ AI</span>
                                        <?php endif; ?>
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="task-actions" style="display: flex; gap: 8px;">
                                <button class="edit-icon" onclick="editTask(<?php echo $row['id']; ?>, '<?php echo addslashes(htmlspecialchars($row['task_text'])); ?>')" title="Edit Task">
                                    <i class="far fa-edit"></i>
                                </button>
                                <button class="delete-icon" onclick="deleteTask(<?php echo $row['id']; ?>)" title="Delete Task">
                                    <i class="far fa-trash-alt"></i>
                                </button>
                            </div>
                        </li>
                    <?php endwhile; ?>
                <?php else: ?>
                    <script>document.addEventListener('DOMContentLoaded', () => { document.getElementById('emptyState').style.display = 'block'; });</script>
                <?php endif; ?>
            </ul>

            <div id="emptyState" style="text-align: center; margin-top: 40px; color: #64748b; display: none;">
                <i class="fas fa-clipboard-check" style="font-size: 3rem; margin-bottom: 15px; opacity: 0.5;"></i>
                <p>No tasks found. Start by adding one!</p>
            </div>

            <button id="clearCompleted" onclick="clearCompleted()" class="secondary-btn">
                <i class="fas fa-broom"></i> Clear Completed
            </button>
        </section>
        
        <footer>
            <div class="progress-bar-container">
                <div class="progress-fill" id="progressFill" style="width: 0%"></div>
            </div>
            <p class="stats"><span id="completedCount">0</span> of <span id="totalCount"><?php echo $total_tasks; ?></span> tasks completed</p>
        </footer>
    </div>

    <script src="script.js?v=<?php echo time(); ?>"></script>
    <script>
  if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('service-worker.js');
  }
</script>
</body>
</html>