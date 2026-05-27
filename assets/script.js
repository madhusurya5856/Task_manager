// Store the original 'Newest' (Database) order here
let initialTaskOrder = [];

// ==========================================
// 1. RUN ON PAGE LOAD
// ==========================================
document.addEventListener('DOMContentLoaded', () => {
    // Current date display in header
    const dateElement = document.getElementById('currentDate');
    if (dateElement) {
        const options = { weekday: 'short', month: 'short', day: 'numeric' };
        dateElement.textContent = new Date().toLocaleDateString('en-US', options);
    }

    // Save initial task list items order for 'newest' sorting restore
    const taskList = document.getElementById('taskList');
    if (taskList) {
        initialTaskOrder = Array.from(taskList.getElementsByClassName('task-item'));
    }

    // Setup Mobile Sidebar Toggling
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarClose = document.getElementById('sidebarClose');

    if (sidebarToggle && sidebar && sidebarOverlay) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.remove('-translate-x-full');
            sidebarOverlay.classList.remove('hidden');
            setTimeout(() => {
                sidebarOverlay.classList.remove('opacity-0');
                sidebarOverlay.classList.add('opacity-100');
            }, 10);
        });
    }

    const closeSidebar = () => {
        if (sidebar && sidebarOverlay) {
            sidebar.classList.add('-translate-x-full');
            sidebarOverlay.classList.remove('opacity-100');
            sidebarOverlay.classList.add('opacity-0');
            setTimeout(() => {
                sidebarOverlay.classList.add('hidden');
            }, 300);
        }
    };

    if (sidebarClose) sidebarClose.addEventListener('click', closeSidebar);
    if (sidebarOverlay) sidebarOverlay.addEventListener('click', closeSidebar);

    // Restore Sort state
    const savedSort = localStorage.getItem('activeSort') || 'newest';
    const sortDropdown = document.getElementById('sortTasks');
    if (sortDropdown) sortDropdown.value = savedSort;

    // Restore Category Filter state
    const savedCatFilter = localStorage.getItem('activeCategory') || 'all';
    const catFilterDropdown = document.getElementById('categoryFilter');
    if (catFilterDropdown) {
        catFilterDropdown.value = savedCatFilter;
        selectCategoryFilter(savedCatFilter, false);
    }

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

    // Styling active tab capsules
    document.querySelectorAll('.filter-item').forEach(tab => {
        tab.classList.remove('text-primary', 'bg-primary/10');
        tab.classList.add('text-on-surface-variant', 'hover:text-on-surface');
    });
    
    const activeTab = document.getElementById('filter-' + filterType);
    if (activeTab) {
        activeTab.classList.remove('text-on-surface-variant', 'hover:text-on-surface');
        activeTab.classList.add('text-primary', 'bg-primary/10');
    }

    applyAllFilters();
}

// Category selection handling inside the left sidebar drawer
function selectCategoryFilter(cat, triggerFilter = true) {
    const filter = document.getElementById('categoryFilter');
    if (filter) {
        filter.value = cat;
        
        // Auto-sync the Quick Add form category selector to match active filter!
        const categoryInput = document.getElementById('categoryInput');
        if (categoryInput) {
            if (cat === 'college') categoryInput.value = 'College';
            else if (cat === 'freelance') categoryInput.value = 'Freelance';
            else if (cat === 'personal') categoryInput.value = 'Personal';
        }
        
        // Update sidebar visual active states
        document.querySelectorAll('[id^="cat-"]').forEach(btn => {
            btn.classList.remove('text-primary', 'bg-primary/10');
            btn.classList.add('text-on-surface-variant', 'hover:bg-white/5');
            // Remove shadow from indicator dot
            const dot = btn.querySelector('span');
            if (dot) {
                dot.classList.remove('shadow-[0_0_8px_var(--primary)]', 'shadow-[0_0_8px_#3b82f6]', 'shadow-[0_0_8px_#a855f7]', 'shadow-[0_0_8px_#ec4899]');
            }
        });
        
        const activeBtn = document.getElementById('cat-' + cat);
        if (activeBtn) {
            activeBtn.classList.remove('text-on-surface-variant', 'hover:bg-white/5');
            activeBtn.classList.add('text-primary', 'bg-primary/10');
            
            // Add shadow back to active indicator dot
            const dot = activeBtn.querySelector('span');
            if (dot) {
                if (cat === 'all') dot.classList.add('shadow-[0_0_8px_#a078ff]');
                else if (cat === 'college') dot.classList.add('shadow-[0_0_8px_#3b82f6]');
                else if (cat === 'freelance') dot.classList.add('shadow-[0_0_8px_#a855f7]');
                else if (cat === 'personal') dot.classList.add('shadow-[0_0_8px_#ec4899]');
            }
        }
        
        if (triggerFilter) {
            localStorage.setItem('activeCategory', cat);
            applyAllFilters();
        }
    }
}

// Synchronized search inputs (desktop vs mobile)
function syncAndSearchTasks(val) {
    const desktopSearch = document.getElementById('searchInput');
    const mobileSearch = document.getElementById('searchInputMobile');
    
    if (desktopSearch && desktopSearch.value !== val) desktopSearch.value = val;
    if (mobileSearch && mobileSearch.value !== val) mobileSearch.value = val;
    
    applyAllFilters();
}

function updateCategoryFilter() {
    const cat = document.getElementById('categoryFilter').value;
    localStorage.setItem('activeCategory', cat);
    applyAllFilters();
}

function searchTasks() {
    const desktopVal = document.getElementById('searchInput') ? document.getElementById('searchInput').value : '';
    syncAndSearchTasks(desktopVal);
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

    // Refresh bento counts based on updated filters
    updateProgress();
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
    window.location.href = 'actions/toggle_task.php?id=' + id;
}

function editTask(id, currentText) {
    const newText = prompt('Edit your task:', currentText);
    if (newText !== null && newText.trim() !== '') {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'actions/edit_task.php';
        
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
        window.location.href = 'actions/delete_task.php?id=' + id;
    }
}

function clearCompleted() {
    if (confirm('Are you sure you want to delete all completed tasks?')) {
        window.location.href = 'actions/clear_completed.php';
    }
}

// ==========================================
// 5. PROGRESS BAR & REALTIME STATS MATH
// ==========================================
function updateProgress() {
    const tasks = document.querySelectorAll('.task-item');
    const completed = document.querySelectorAll('.task-item.done');
    const fill = document.getElementById('progressFill');
    const countDisplay = document.getElementById('completedCount');
    const totalDisplay = document.getElementById('totalCount');
    const percentDisplay = document.getElementById('progressPercentDisplay');
    
    if (fill) {
        const total = tasks.length;
        const done = completed.length;
        const percentage = total > 0 ? Math.round((done / total) * 100) : 0;
        
        fill.style.width = percentage + '%';
        if (countDisplay) countDisplay.innerText = done;
        if (totalDisplay) totalDisplay.innerText = total;
        if (percentDisplay) percentDisplay.innerText = percentage + '% Complete';
        
        // Also update Bento Stats Cards dynamically for a premium SaaS dashboard feel!
        const totalCountDisplay = document.getElementById('totalCountDisplay');
        const pendingCountDisplay = document.getElementById('pendingCountDisplay');
        const completedCountDisplay = document.getElementById('completedCountDisplay');
        const highPriorityCountDisplay = document.getElementById('highPriorityCountDisplay');
        
        // Count high priority pending tasks
        let highPriorityPending = 0;
        tasks.forEach(item => {
            const isDone = item.classList.contains('done');
            const pTag = item.querySelector('.priority-tag');
            const isHigh = pTag && pTag.innerText.trim().toLowerCase() === 'high';
            if (!isDone && isHigh) {
                highPriorityPending++;
            }
        });
        
        const formatNumber = (num) => num < 10 ? '0' + num : num;
        
        if (totalCountDisplay) totalCountDisplay.innerText = formatNumber(total);
        if (pendingCountDisplay) pendingCountDisplay.innerText = formatNumber(total - done);
        if (completedCountDisplay) completedCountDisplay.innerText = formatNumber(done);
        if (highPriorityCountDisplay) highPriorityCountDisplay.innerText = formatNumber(highPriorityPending);
    }
}
