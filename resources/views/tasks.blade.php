<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taskify - Task Manager</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
            color: #333;
            background-color: #f5f5f5;
        }
        h1, h2 {
            margin-top: 0;
        }
        .container {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .section {
            background-color: #fff;
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 6px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .form-row {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }
        .form-group {
            flex: 1;
            min-width: 200px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            font-size: 0.9em;
        }
        input[type="text"], select {
            padding: 8px 12px;
            width: 100%;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 1em;
        }
        .btn {
            padding: 8px 15px;
            cursor: pointer;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 1em;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .btn:hover {
            background-color: #0056b3;
        }
        .btn-danger {
            background-color: #dc3545;
        }
        .btn-danger:hover {
            background-color: #bd2130;
        }
        .btn-secondary {
            background-color: #6c757d;
        }
        .btn-secondary:hover {
            background-color: #5a6268;
        }
        .tasks-list {
            list-style-type: none;
            padding: 0;
            margin: 0;
        }
        .draggable-task {
            background: #fff;
            border: 1px solid #ddd;
            padding: 12px 15px;
            margin-bottom: 8px;
            border-radius: 4px;
            cursor: grab;
            display: flex;
            justify-content: space-between;
            align-items: center;
            user-select: none;
            transition: background-color 0.2s;
        }
        .draggable-task:active {
            cursor: grabbing;
        }
        .draggable-task.dragging {
            opacity: 0.4;
            border: 2px dashed #007bff;
            background-color: #e7f1ff;
        }
        .task-left {
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 1;
        }
        .priority-badge {
            background: #e9ecef;
            color: #495057;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.85em;
            font-weight: bold;
        }
        .project-badge {
            background: #e2f0fe;
            color: #004085;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 0.8em;
            font-weight: bold;
        }
        .task-name-text {
            font-size: 1.05em;
        }
        .task-actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }
        .edit-form {
            display: none;
            width: 100%;
            gap: 10px;
            align-items: center;
        }
        .alert {
            padding: 12px 15px;
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .error-list {
            padding: 12px 15px;
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            margin-bottom: 20px;
            border-radius: 4px;
            list-style-type: none;
            margin: 0 0 20px 0;
        }
        .empty-state {
            text-align: center;
            padding: 30px;
            color: #777;
            background-color: #fff;
            border: 1px solid #eee;
            border-radius: 4px;
        }
    </style>
</head>
<body>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1>Taskify - Task Manager</h1>
        <div>
            <a href="/" style="text-decoration: none; color: #007bff; font-weight: bold;">Reset View</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <ul class="error-list">
            @foreach ($errors->all() as $error)
                <li>• {{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <div class="container">
        <!-- Projects Section -->
        <div class="section">
            <h2>Projects</h2>
            <form action="{{ route('projects.store') }}" method="POST" style="margin-bottom: 20px;">
                @csrf
                <div style="display: flex; gap: 10px;">
                    <input type="text" name="name" placeholder="Create a new project..." required style="flex: 1;">
                    <button type="submit" class="btn">Add Project</button>
                </div>
            </form>

            <div style="display: flex; align-items: center; gap: 10px; border-top: 1px solid #eee; padding-top: 15px;">
                <label for="project-filter"><strong>Filter Tasks by Project:</strong></label>
                <select id="project-filter" onchange="filterProject(this.value)" style="width: auto; min-width: 200px;">
                    <option value="">All Projects</option>
                    @foreach ($projects as $project)
                        <option value="{{ $project->id }}" {{ $selectedProjectId == $project->id ? 'selected' : '' }}>
                            {{ $project->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Add Task Section -->
        <div class="section">
            <h2>Add Task</h2>
            <form action="{{ route('tasks.store') }}" method="POST">
                @csrf
                <div class="form-row">
                    <div class="form-group" style="flex: 2;">
                        <label for="task-name">Task Name</label>
                        <input type="text" id="task-name" name="name" placeholder="What needs to be done?" required>
                    </div>
                    <div class="form-group">
                        <label for="task-project">Project (Optional)</label>
                        <select id="task-project" name="project_id">
                            <option value="">No Project</option>
                            @foreach ($projects as $project)
                                <option value="{{ $project->id }}" {{ $selectedProjectId == $project->id ? 'selected' : '' }}>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div style="display: flex; align-items: flex-end;">
                        <button type="submit" class="btn" style="height: 38px;">Create Task</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Tasks List Section -->
        <div class="section">
            <h2>Tasks List</h2>

            @if ($tasks->isEmpty())
                <div class="empty-state">
                    No tasks found. Create some above!
                </div>
            @else
                <ul id="tasks-list" class="tasks-list">
                    @foreach ($tasks as $task)
                        <li class="draggable-task" draggable="true" data-id="{{ $task->id }}" id="task-item-{{ $task->id }}">
                            <!-- Display state -->
                            <div class="task-left" id="task-display-{{ $task->id }}">
                                <span class="priority-badge" id="badge-{{ $task->id }}">#{{ $loop->iteration }}</span>
                                <span class="task-name-text">{{ $task->name }}</span>
                                @if ($task->project)
                                    <span class="project-badge">{{ $task->project->name }}</span>
                                @endif
                            </div>

                            <div class="task-actions" id="actions-display-{{ $task->id }}">
                                <button type="button" class="btn btn-secondary" onclick="toggleEdit({{ $task->id }})" style="padding: 5px 10px; font-size: 0.85em;">Edit</button>
                                <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this task?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 5px 10px; font-size: 0.85em;">Delete</button>
                                </form>
                            </div>

                            <!-- Edit inline form (hidden by default) -->
                            <form action="{{ route('tasks.update', $task) }}" method="POST" class="edit-form" id="edit-form-{{ $task->id }}">
                                @csrf
                                @method('PUT')
                                <input type="text" name="name" value="{{ $task->name }}" required style="flex: 2;">
                                <select name="project_id" style="flex: 1;">
                                    <option value="">No Project</option>
                                    @foreach ($projects as $project)
                                        <option value="{{ $project->id }}" {{ $task->project_id == $project->id ? 'selected' : '' }}>
                                            {{ $project->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn" style="padding: 5px 10px; font-size: 0.85em;">Save</button>
                                <button type="button" class="btn btn-secondary" onclick="toggleEdit({{ $task->id }})" style="padding: 5px 10px; font-size: 0.85em;">Cancel</button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <script>
        function filterProject(val) {
            if (val) {
                window.location.href = '?project_id=' + val;
            } else {
                window.location.href = '/';
            }
        }

        function toggleEdit(taskId) {
            const displayEl = document.getElementById(`task-display-${taskId}`);
            const actionsEl = document.getElementById(`actions-display-${taskId}`);
            const formEl = document.getElementById(`edit-form-${taskId}`);
            
            if (formEl.style.display === 'none' || formEl.style.display === '') {
                // Show form, hide display/actions
                formEl.style.display = 'flex';
                displayEl.style.display = 'none';
                actionsEl.style.display = 'none';
                
                // Disable dragging when editing
                document.getElementById(`task-item-${taskId}`).setAttribute('draggable', 'false');
            } else {
                // Hide form, show display/actions
                formEl.style.display = 'none';
                displayEl.style.display = 'flex';
                actionsEl.style.display = 'flex';
                
                // Re-enable dragging
                document.getElementById(`task-item-${taskId}`).setAttribute('draggable', 'true');
            }
        }

        // Drag and Drop implementation
        const list = document.getElementById('tasks-list');
        if (list) {
            let draggingItem = null;

            list.addEventListener('dragstart', (e) => {
                const target = e.target.closest('.draggable-task');
                if (!target) return;
                draggingItem = target;
                target.classList.add('dragging');
            });

            list.addEventListener('dragend', (e) => {
                const target = e.target.closest('.draggable-task');
                if (!target) return;
                target.classList.remove('dragging');
                saveNewOrder();
            });

            list.addEventListener('dragover', (e) => {
                e.preventDefault();
                const afterElement = getDragAfterElement(list, e.clientY);
                if (afterElement == null) {
                    list.appendChild(draggingItem);
                } else {
                    list.insertBefore(draggingItem, afterElement);
                }
            });

            function getDragAfterElement(container, y) {
                const draggableElements = [...container.querySelectorAll('.draggable-task:not(.dragging)')];
                return draggableElements.reduce((closest, child) => {
                    const box = child.getBoundingClientRect();
                    const offset = y - box.top - box.height / 2;
                    if (offset < 0 && offset > closest.offset) {
                        return { offset: offset, element: child };
                    } else {
                        return closest;
                    }
                }, { offset: Number.NEGATIVE_INFINITY }).element;
            }

            function saveNewOrder() {
                const items = [...list.querySelectorAll('.draggable-task')];
                const ids = items.map(item => item.getAttribute('data-id'));

                fetch('{{ route('tasks.reorder') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ ids: ids })
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Order updated:', data);
                    // Update the visual index display
                    items.forEach((item, index) => {
                        const badge = item.querySelector('.priority-badge');
                        if (badge) {
                            badge.innerText = '#' + (index + 1);
                        }
                    });
                })
                .catch(error => {
                    console.error('Error updating order:', error);
                    alert('Failed to save the new order. Please refresh the page and try again.');
                });
            }
        }
    </script>
</body>
</html>
