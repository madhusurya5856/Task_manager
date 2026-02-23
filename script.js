// ==========================================
// 1. RUN ON PAGE LOAD
// ==========================================
document.addEventListener('DOMContentLoaded', () => {
    // Set the Current Date in the header
    const dateElement = document.getElementById('currentDate');
    if (dateElement) {
        const options = { weekday: 'short', month: 'short', day: 'numeric' };
        dateElement.textContent = new Date().toLocaleDateString('en-US', options);
    }

    // 🧠 THE FIX: Check memory for the last active tab!
    const savedFilter = localStorage.getItem('activeTab') || 'all';
    filterTasks(savedFilter);

    // Update Progress Bar
    updateProgress();
});

// ==========================================
// 2. FILTER TABS (With Memory)
// ==========================================
function filterTasks(filterType) {
    // 🧠 THE FIX: Save the clicked tab to memory!
    localStorage.setItem('activeTab', filterType);

    // Update Tab Colors
    document.querySelectorAll('.filter-item').forEach(tab => {
        tab.classList.remove('active');
    });
    const activeTab = document.getElementById('filter-' + filterType);
    if (activeTab) activeTab.classList.add('active');

    // Hide/Show Tasks Based on Tab
    const tasks = document.querySelectorAll('.task-item');
    let visibleCount = 0;

    tasks.forEach(task => {
        const isDone = task.classList.contains('done');
        let show = false;

        if (filterType === 'all') show = true;
        if (filterType === 'pending' && !isDone) show = true;
        if (filterType === 'completed' && isDone) show = true;

        task.style.display = show ? 'flex' : 'none';
        if (show) visibleCount++;
    });

    // Show "Empty State" if no tasks match the filter
    const emptyState = document.getElementById('emptyState');
    if (emptyState) {
        emptyState.style.display = (visibleCount === 0) ? 'block' : 'none';
    }
}

// ==========================================
// 3. SEARCH & SORT
// ==========================================
function searchTasks() {
    const input = document.getElementById('searchInput').value.toLowerCase();
    const tasks = document.querySelectorAll('.task-item');
    
    tasks.forEach(task => {
        const text = task.querySelector('.task-text').innerText.toLowerCase();
        task.style.display = text.includes(input) ? 'flex' : 'none';
    });
}

function sortTasks() {
    const sortType = document.getElementById('sortTasks').value;
    const taskList = document.getElementById('taskList');
    const tasks = Array.from(taskList.getElementsByClassName('task-item'));

    tasks.sort((a, b) => {
        if (sortType === 'alphabetical') {
            const textA = a.querySelector('.task-text').innerText.toLowerCase();
            const textB = b.querySelector('.task-text').innerText.toLowerCase();
            return textA.localeCompare(textB);
        }
        if (sortType === 'priority') {
            const pA = a.querySelector('.priority-tag').innerText.trim().toLowerCase();
            const pB = b.querySelector('.priority-tag').innerText.trim().toLowerCase();
            const weights = { 'high': 3, 'medium': 2, 'low': 1 };
            return (weights[pB] || 0) - (weights[pA] || 0);
        }
        return 0; // Default (Newest) relies on the original database order
    });

    taskList.innerHTML = '';
    tasks.forEach(task => taskList.appendChild(task));
}

// ==========================================
// 4. DATABASE ACTIONS
// ==========================================
function toggleTask(id) {
    window.location.href = 'toggle_task.php?id=' + id;
}

function deleteTask(id) {
    if (confirm('Are you sure you want to delete this task?')) {
        window.location.href = 'delete_task.php?id=' + id;
    }
}

function clearCompleted() {
    if (confirm('Are you sure you want to delete all completed tasks?')) {
        window.location.href = 'clear_completed.php';
    }
}

// ==========================================
// 5. PROGRESS BAR MATH
// ==========================================
function updateProgress() {
    const tasks = document.querySelectorAll('.task-item');
    const completed = document.querySelectorAll('.task-item.done');
    const fill = document.getElementById('progressFill');
    const countDisplay = document.getElementById('completedCount');
    
    if (tasks.length > 0 && fill && countDisplay) {
        const percentage = (completed.length / tasks.length) * 100;
        fill.style.width = percentage + '%';
        countDisplay.innerText = completed.length;
    }
}