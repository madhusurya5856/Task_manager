// Store the original 'Newest' (Database) order here
let initialTaskOrder = [];

// ==========================================
// 1. RUN ON PAGE LOAD
// ==========================================
document.addEventListener('DOMContentLoaded', () => {
    const dateElement = document.getElementById('currentDate');
    if (dateElement) {
        const options = { weekday: 'short', month: 'short', day: 'numeric' };
        dateElement.textContent = new Date().toLocaleDateString('en-US', options);
    }

    const taskList = document.getElementById('taskList');
    if (taskList) {
        initialTaskOrder = Array.from(taskList.getElementsByClassName('task-item'));
    }

    // Restore Sort state
    const savedSort = localStorage.getItem('activeSort') || 'newest';
    const sortDropdown = document.getElementById('sortTasks');
    if (sortDropdown) sortDropdown.value = savedSort;

    // Restore Category Filter state
    const savedCatFilter = localStorage.getItem('activeCategory') || 'all';
    const catFilterDropdown = document.getElementById('categoryFilter');
    if (catFilterDropdown) catFilterDropdown.value = savedCatFilter;

    // Restore Tab state
    const savedFilter = localStorage.getItem('activeTab') || 'all';
    
    // Setup tabs and run all filters
    sortTasks();
    filterTasks(savedFilter); 
    
    updateProgress();
});

// ==========================================
// 2. UNIFIED FILTERING SYSTEM
// ==========================================
function filterTasks(filterType) {
    localStorage.setItem('activeTab', filterType);

    document.querySelectorAll('.filter-item').forEach(tab => tab.classList.remove('active'));
    const activeTab = document.getElementById('filter-' + filterType);
    if (activeTab) activeTab.classList.add('active');

    applyAllFilters();
}

function updateCategoryFilter() {
    const cat = document.getElementById('categoryFilter').value;
    localStorage.setItem('activeCategory', cat);
    applyAllFilters();
}

function searchTasks() {
    applyAllFilters();
}

function applyAllFilters() {
    const filterTab = localStorage.getItem('activeTab') || 'all';
    const filterCat = localStorage.getItem('activeCategory') || 'all';
    const searchInput = document.getElementById('searchInput') ? document.getElementById('searchInput').value.toLowerCase() : '';
    
    const tasks = document.querySelectorAll('.task-item');
    let visibleCount = 0;

    tasks.forEach(task => {
        const isDone = task.classList.contains('done');
        
        // 1. Check Tab
        let showTab = false;
        if (filterTab === 'all') showTab = true;
        if (filterTab === 'pending' && !isDone) showTab = true;
        if (filterTab === 'completed' && isDone) showTab = true;

        // 2. Check Category
        let showCat = false;
        const catTag = task.querySelector('.category-tag');
        const taskCat = catTag ? catTag.innerText.trim().toLowerCase() : 'personal';
        if (filterCat === 'all' || taskCat === filterCat) showCat = true;

        // 3. Check Search
        let showSearch = true;
        if (searchInput !== '') {
            const textTag = task.querySelector('.task-text');
            const taskText = textTag ? textTag.innerText.toLowerCase() : '';
            showSearch = taskText.includes(searchInput);
        }

        // Final Decision (Must pass all 3 tests to be shown)
        const finalShow = showTab && showCat && showSearch;
        task.style.display = finalShow ? 'flex' : 'none';
        if (finalShow) visibleCount++;
    });

    const emptyState = document.getElementById('emptyState');
    if (emptyState) {
        emptyState.style.display = (visibleCount === 0) ? 'block' : 'none';
    }
}

// ==========================================
// 3. SORTING
// ==========================================
function sortTasks() {
    const sortDropdown = document.getElementById('sortTasks');
    if (!sortDropdown) return;
    
    const sortType = sortDropdown.value;
    const taskList = document.getElementById('taskList');
    
    localStorage.setItem('activeSort', sortType);

    if (sortType === 'newest') {
        taskList.innerHTML = '';
        initialTaskOrder.forEach(task => taskList.appendChild(task));
        applyAllFilters(); 
        return; 
    }

    const tasks = Array.from(taskList.getElementsByClassName('task-item'));

    tasks.sort((a, b) => {
        if (sortType === 'alphabetical') {
            const tagA = a.querySelector('.task-text');
            const tagB = b.querySelector('.task-text');
            const textA = tagA ? tagA.innerText.toLowerCase() : '';
            const textB = tagB ? tagB.innerText.toLowerCase() : '';
            return textA.localeCompare(textB);
        }
        
        if (sortType === 'priority') {
            const tagA = a.querySelector('.priority-tag');
            const tagB = b.querySelector('.priority-tag');
            const pA = tagA ? tagA.innerText.trim().toLowerCase() : '';
            const pB = tagB ? tagB.innerText.trim().toLowerCase() : '';
            const weights = { 'high': 3, 'medium': 2, 'low': 1 };
            return (weights[pB] || 0) - (weights[pA] || 0);
        }
        
        return 0; 
    });

    taskList.innerHTML = '';
    tasks.forEach(task => taskList.appendChild(task));
    
    // Re-apply filters after sorting so hidden tasks don't reappear!
    applyAllFilters();
}

// ==========================================
// 4. DATABASE ACTIONS
// ==========================================
function toggleTask(id) {
    window.location.href = 'toggle_task.php?id=' + id;
}

function editTask(id, currentText) {
    const newText = prompt('Edit your task:', currentText);
    if (newText !== null && newText.trim() !== '') {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'edit_task.php';
        
        const idInput = document.createElement('input');
        idInput.type = 'hidden';
        idInput.name = 'id';
        idInput.value = id;
        form.appendChild(idInput);
        
        const textInput = document.createElement('input');
        textInput.type = 'hidden';
        textInput.name = 'task_text';
        textInput.value = newText;
        form.appendChild(textInput);
        
        document.body.appendChild(form);
        form.submit();
    }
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