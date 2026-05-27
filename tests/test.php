<script>
    const taskInput = document.getElementById('taskInput');
    const taskList = document.querySelector('.task-list');
    const addBtn = document.querySelector('.add-btn');

    // Function to add a task to the UI
    function addTask() {
        const taskValue = taskInput.value.trim();
        
        if (taskValue === "") {
            alert("Please enter a task!");
            return;
        }

        // Create the task item element
        const li = document.createElement('li');
        li.className = 'task-item';
        li.innerHTML = `
            <div class="task-details">
                <input type="checkbox" class="task-checkbox">
                <span class="task-text">${taskValue}</span>
            </div>
            <button class="delete-icon">&times;</button>
        `;

        // Add to list
        taskList.appendChild(li);
        
        // Clear input
        taskInput.value = "";

        // Add Delete functionality
        li.querySelector('.delete-icon').addEventListener('click', function() {
            li.style.opacity = '0';
            setTimeout(() => li.remove(), 300);
        });

        // Add Toggle Completion functionality
        li.querySelector('.task-checkbox').addEventListener('change', function() {
            li.querySelector('.task-text').style.textDecoration = this.checked ? "line-through" : "none";
            li.querySelector('.task-text').style.color = this.checked ? "#94a3b8" : "#f8fafc";
        });
    }

    // Event Listener for the button
    addBtn.addEventListener('click', (e) => {
        e.preventDefault(); // Stop form from refreshing for now
        addTask();
    });

    // Allow "Enter" key to add task
    taskInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            addTask();
        }
    });
</script>
<link rel="stylesheet" href="../assets/style.css">
