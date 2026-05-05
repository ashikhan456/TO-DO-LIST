<?php
session_start();
require_once 'config.php';

// Guest access setup
$is_guest = false;
$logged_in = false;

if(isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];
    $logged_in = true;
} else {
    // Guest mode
    $is_guest = true;
    $logged_in = false;
    $username = "Guest";
    $user_id = 0;
}

// Handle task deletion for logged in users
if($logged_in && isset($_GET['delete_task'])) {
    $delete_id = $_GET['delete_task'];
    $sql = "DELETE FROM tasks WHERE task_id = $delete_id AND user_id = $user_id";
    mysqli_query($conn, $sql);
    header("Location: dashboard.php?deleted=success");
    exit();
}

// Handle task completion
if($logged_in && isset($_GET['complete_task'])) {
    $complete_id = $_GET['complete_task'];
    $sql = "UPDATE tasks SET status = 'completed' WHERE task_id = $complete_id AND user_id = $user_id";
    mysqli_query($conn, $sql);
    header("Location: dashboard.php?completed=success");
    exit();
}

// Check if showing completed tasks
$show_completed = isset($_GET['show']) && $_GET['show'] == 'completed';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Smart To-Do List</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Fira+Sans+Condensed:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Space+Grotesk:wght@300..700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Fira Sans Condensed", sans-serif;
            background-color: #f7d5e1;
            color: #333;
            min-height: 100vh;
        }

        .heading {
            background-color: #470212;
            color: #f3edf2;
            text-align: center;
            padding: 20px;
            font-size: 2em;
            font-weight: bold;
        }

        .welcome-section {
            text-align: center;
            padding: 25px;
            background: linear-gradient(to right, #f1b2bf, #f7d5e1);
            color: #672d2d;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 50px;
        }

        .welcome-section h2 {
            font-size: 1.8rem;
        }

        .user-actions {
            display: flex;
            gap: 15px;
        }

        .login-btn, .logout-btn, .home-btn {
            background-color: #815058;
            color: #f7e0e0;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 5px;
            font-size: 1em;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }

        .login-btn:hover, .logout-btn:hover, .home-btn:hover {
            background-color: #6c4550;
            transform: translateY(-2px);
        }

        .app-container {
            display: flex;
            min-height: 75vh;
        }

        .sidebar {
            width: 250px;
            background-color: #f1b2bf;
            color: #672d2d;
            padding: 25px 15px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .sidebar button {
            background-color: #815058;
            color: #f7e0e0;
            border: none;
            padding: 12px 18px;
            cursor: pointer;
            border-radius: 8px;
            font-size: 1.05em;
            transition: all 0.3s;
            text-align: left;
            font-family: "Fira Sans Condensed", sans-serif;
        }

        .sidebar button:hover {
            background-color: #6c4550;
            transform: translateX(5px);
        }

        .main-content {
            flex: 1;
            padding: 30px;
            background-color: #fae6ef;
        }

        .section-title {
            color: #3e1c1d;
            margin-bottom: 25px;
            font-size: 1.8rem;
            border-bottom: 2px solid #f1b2bf;
            padding-bottom: 10px;
        }

        .task-form {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        #taskInput {
            width: 70%;
            padding: 12px;
            margin-right: 10px;
            border: 2px solid #f1b2bf;
            border-radius: 8px;
            font-size: 1em;
            font-family: "Fira Sans Condensed", sans-serif;
        }

        #taskInput:focus {
            outline: none;
            border-color: #815058;
        }

        .add-btn, .complete-btn, .reminder-btn {
            background-color: #6c4550;
            color: #f4cece;
            border: none;
            padding: 12px 25px;
            cursor: pointer;
            border-radius: 8px;
            font-size: 1em;
            transition: all 0.3s;
            margin-right: 10px;
        }

        .add-btn:hover {
            background-color: #582f3a;
        }

        .complete-btn {
            background-color: #28a745;
            color: white;
        }

        .complete-btn:hover {
            background-color: #218838;
        }

        .reminder-btn {
            background-color: #ffc107;
            color: #333;
        }

        .reminder-btn:hover {
            background-color: #e0a800;
        }

        .date-input {
            padding: 10px;
            border: 2px solid #f1b2bf;
            border-radius: 8px;
            margin-left: 10px;
            font-family: "Fira Sans Condensed", sans-serif;
        }

        .task-list {
            list-style-type: none;
            margin-top: 20px;
        }

        .task-item {
            background-color: white;
            padding: 15px;
            margin-bottom: 12px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 5px solid #815058;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }

        .task-item:hover {
            background-color: #fcf4f7;
            transform: translateX(5px);
        }

        .task-item.completed {
            border-left-color: #28a745;
            opacity: 0.7;
        }

        .task-item.completed .task-title {
            text-decoration: line-through;
            color: #666;
        }

        .task-item.has-reminder {
            border-left-color: #ffc107;
        }

        .task-info {
            flex: 1;
        }

        .task-title {
            font-weight: bold;
            font-size: 1.1em;
            margin-bottom: 5px;
        }

        .task-meta {
            font-size: 0.9em;
            color: #666;
        }

        .reminder-indicator {
            display: inline-block;
            background: #ffc107;
            color: #333;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 0.8em;
            margin-left: 10px;
        }

        .task-actions {
            display: flex;
            gap: 10px;
        }

        .delete-btn {
            background-color: #e74c3c;
            color: white;
            border: none;
            padding: 8px 15px;
            cursor: pointer;
            border-radius: 5px;
            font-size: 0.9em;
            text-decoration: none;
            transition: all 0.3s;
        }

        .delete-btn:hover {
            background-color: #c0392b;
            transform: scale(1.05);
        }

        .complete-link {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 8px 15px;
            cursor: pointer;
            border-radius: 5px;
            font-size: 0.9em;
            text-decoration: none;
            transition: all 0.3s;
        }

        .complete-link:hover {
            background-color: #218838;
            transform: scale(1.05);
        }

        .guest-alert {
            background: #fff3cd;
            border: 2px solid #ffeaa7;
            border-radius: 10px;
            padding: 20px;
            margin: 25px 0;
            color: #856404;
            font-size: 1.05em;
        }

        .guest-alert a {
            color: #815058;
            font-weight: bold;
            text-decoration: none;
        }

        .guest-alert a:hover {
            text-decoration: underline;
        }

        .voice-btn {
            background: linear-gradient(to right, #815058, #a8717a);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1em;
            margin-top: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: transform 0.3s;
        }

        .voice-btn:hover {
            transform: scale(1.05);
        }

        /* Success Messages */
        .success-message {
            background-color: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #c3e6cb;
            text-align: center;
        }

        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #f5c6cb;
            text-align: center;
        }

        /* Reminder Section */
        .reminder-section {
            display: none;
            margin-top: 30px;
            animation: fadeIn 0.5s;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .reminder-form {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #672d2d;
            font-weight: 500;
        }

        .form-group select,
        .form-group input[type="datetime-local"],
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #f1b2bf;
            border-radius: 8px;
            font-size: 1em;
            font-family: "Fira Sans Condensed", sans-serif;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }

        .form-group select:focus,
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #815058;
        }

        .reminder-item {
            background: white;
            padding: 15px;
            margin-bottom: 12px;
            border-radius: 8px;
            border-left: 5px solid #ffc107;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .reminder-item .reminder-time {
            color: #815058;
            font-weight: bold;
            margin-top: 5px;
        }

        .reminder-item .reminder-message {
            color: #666;
            margin-top: 5px;
            font-style: italic;
        }

        .no-reminders {
            text-align: center;
            color: #666;
            padding: 30px;
            background: white;
            border-radius: 10px;
        }

        /* Footer */
        .dashboard-footer {
            background: linear-gradient(135deg, #37142b, #7c4f5f);
            color: #f085ae;
            padding: 25px;
            text-align: center;
            margin-top: 30px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .app-container {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                flex-direction: row;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .sidebar button {
                flex: 1;
                min-width: 150px;
                text-align: center;
            }
            
            .welcome-section {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .user-actions {
                justify-content: center;
            }
            
            #taskInput {
                width: 100%;
                margin-bottom: 10px;
            }
            
            .task-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            
            .task-actions {
                align-self: flex-end;
            }
        }
    </style>
</head>
<body>

<header class="heading">Task Dashboard</header>

<div class="welcome-section">
    <h2>Welcome, <?php echo htmlspecialchars($username); ?>!</h2>
    <div class="user-actions">
        <?php if($logged_in): ?>
            <a href="logout.php" class="logout-btn">Logout</a>
        <?php else: ?>
            <a href="login.php" class="login-btn">Login / Register</a>
        <?php endif; ?>
        <a href="index.html" class="home-btn">Home</a>
    </div>
</div>

<div class="app-container">
    <div class="sidebar">
        <button onclick="showAddTask()">➕ Add Task</button>
        <button onclick="showCompletedTasks()">✓ Show Completed</button>
        <button onclick="showPendingTasks()">📝 Show Pending</button>
        <button onclick="startVoiceRecognition()">🎤 Voice Input</button>
        <button onclick="showReminders()">⏰ Set Reminder</button>
    </div>

    <div class="main-content">
        <!-- Success Messages -->
        <?php if(isset($_GET['deleted']) && $_GET['deleted'] == 'success'): ?>
            <div class="success-message">✅ Task deleted successfully!</div>
        <?php endif; ?>
        
        <?php if(isset($_GET['completed']) && $_GET['completed'] == 'success'): ?>
            <div class="success-message">✅ Task marked as completed!</div>
        <?php endif; ?>
        
        <?php if(isset($_GET['reminder']) && $_GET['reminder'] == 'success'): ?>
            <div class="success-message">✅ Reminder set successfully!</div>
        <?php endif; ?>
        
        <?php if(isset($_GET['reminder_deleted']) && $_GET['reminder_deleted'] == 'success'): ?>
            <div class="success-message">✅ Reminder deleted successfully!</div>
        <?php endif; ?>

        <h2 class="section-title" id="sectionTitle">
            <?php echo $show_completed ? 'Completed Tasks' : 'Your Tasks'; ?>
        </h2>
        
        <?php if($is_guest): ?>
        <div class="guest-alert">
            <p>⚠️ <strong>You are in Guest Mode.</strong> Tasks will be saved in your browser only. 
            <a href="login.php">Login or Register</a> to save tasks permanently and access all features.</p>
        </div>
        <?php endif; ?>

        <!-- Add Task Form -->
        <div class="task-form" id="taskForm">
            <form method="POST" action="<?php echo $logged_in ? 'add_task.php' : '#'; ?>" id="addTaskForm">
                <input type="text" name="task_title" id="taskInput" placeholder="Enter your task here..." required>
                <select name="category" class="date-input" required>
    <option value="">Select Category</option>
    <option value="Work">Work</option>
    <option value="Study">Study</option>
    <option value="Personal">Personal</option>
    <option value="Other">Other</option>
</select>
                <input type="date" name="due_date" class="date-input">
                <button type="<?php echo $logged_in ? 'submit' : 'button'; ?>" 
                        class="add-btn"
                        onclick="<?php echo $logged_in ? '' : 'addGuestTask()'; ?>">
                    Add Task
                </button>
            </form>
            
            <button onclick="startVoiceRecognition()" class="voice-btn">
                🎤 Speak to Add Task
            </button>
        </div>
         <!--categories2-->
         <?php if($logged_in): ?>
<?php
$total_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM tasks WHERE user_id = $user_id");
$completed_query = mysqli_query($conn, "SELECT COUNT(*) as completed FROM tasks WHERE user_id = $user_id AND status='completed'");

$total = mysqli_fetch_assoc($total_query)['total'];
$completed = mysqli_fetch_assoc($completed_query)['completed'];

$progress = ($total > 0) ? round(($completed / $total) * 100) : 0;
?>

<div style="margin-bottom:20px;">
    <strong>Progress: <?php echo $progress; ?>%</strong>
    <div style="width:100%; background:#ddd; border-radius:10px; overflow:hidden;">
        <div style="width:<?php echo $progress; ?>%; background:#28a745; padding:8px;"></div>
    </div>
</div>
<?php endif; ?>
        <!-- Tasks List -->
        <ul class="task-list" id="taskList">
            <!-- categories-->
             <?php if($logged_in): ?>
<?php
$total_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM tasks WHERE user_id = $user_id");
$completed_query = mysqli_query($conn, "SELECT COUNT(*) as completed FROM tasks WHERE user_id = $user_id AND status='completed'");

$total = mysqli_fetch_assoc($total_query)['total'];
$completed = mysqli_fetch_assoc($completed_query)['completed'];

$progress = ($total > 0) ? round(($completed / $total) * 100) : 0;
?>

<div style="margin-bottom:20px;">
    <strong>Progress: <?php echo $progress; ?>%</strong>
    <div style="width:100%; background:#ddd; border-radius:10px; overflow:hidden;">
        <div style="width:<?php echo $progress; ?>%; background:#28a745; padding:8px;"></div>
    </div>
</div>
<?php endif; ?>
             <!--category-->
            <?php if($logged_in): ?>
                <?php
                // Fetch tasks from database
                $status_condition = $show_completed ? "status = 'completed'" : "status = 'pending'";
                $sql = "SELECT * FROM tasks WHERE user_id = $user_id AND $status_condition ORDER BY due_date ASC";
                $result = mysqli_query($conn, $sql);
                
                if(mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                        $due_date = $row['due_date'] ? date('d M Y', strtotime($row['due_date'])) : 'No deadline';
                        $task_id = $row['task_id'];
                        $is_completed = $row['status'] == 'completed';
                        $has_reminder = $row['has_reminder'] == 1;
                        $task_class = 'task-item';
                        if($is_completed) $task_class .= ' completed';
                        if($has_reminder) $task_class .= ' has-reminder';
                        
                        echo "<li class='{$task_class}'>";
                        echo "<div class='task-info'>";
                        echo "<div class='task-title'>" . htmlspecialchars($row['task_title']) . " ";
                        if($logged_in && isset($_SESSION['last_category'])) {
    echo " <span class='category-badge'>" . $_SESSION['last_category'] . "</span>";
}
                        if($has_reminder) {
                            $reminder_time = $row['reminder_time'] ? date('d M, h:i A', strtotime($row['reminder_time'])) : '';
                            echo "<span class='reminder-indicator' title='Reminder: {$reminder_time}'>⏰</span>";
                        }
                        echo "</div>";
                        echo "<div class='task-meta'>";
                        echo "Due: " . $due_date . " | ";
                        echo "Priority: " . ucfirst($row['priority']) . " | ";
                        echo "Status: " . ucfirst($row['status']);
                        echo "</div>";
                        echo "</div>";
                        
                        echo "<div class='task-actions'>";
                        if(!$is_completed) {
                            echo "<a href='dashboard.php?complete_task={$task_id}' class='complete-link'>✓ Complete</a>";
                        }
                        echo "<a href='dashboard.php?delete_task={$task_id}' class='delete-btn' 
                               onclick=\"return confirm('Are you sure you want to delete this task?');\">Delete</a>";
                        echo "</div>";
                        echo "</li>";
                    }
                } else {
                    $message = $show_completed 
                              ? "No completed tasks yet." 
                              : "No tasks found. Add your first task above!";
                    echo "<li class='task-item'>{$message}</li>";
                }
                ?>
            <?php else: ?>
                <!-- Guest tasks will be loaded via JavaScript -->
                <li id="guestTaskPlaceholder">Loading guest tasks...</li>
            <?php endif; ?>
        </ul>

        <!-- Reminder Section -->
        <div class="reminder-section" id="reminderSection">
            <h2 class="section-title">⏰ Set Reminder</h2>
            
            <?php if($logged_in): ?>
                <!-- Reminder Form -->
                <div class="reminder-form">
                    <form method="POST" action="set_reminder.php" id="reminderForm">
                        <div class="form-group">
                            <label for="reminderTask">Select Task</label>
                            <select name="task_id" id="reminderTask" required>
                                <option value="">-- Choose a task --</option>
                                <?php
                                $task_sql = "SELECT task_id, task_title FROM tasks 
                                            WHERE user_id = $user_id AND status = 'pending' 
                                            ORDER BY task_title";
                                $task_result = mysqli_query($conn, $task_sql);
                                while($task = mysqli_fetch_assoc($task_result)) {
                                    echo "<option value='{$task['task_id']}'>" . htmlspecialchars($task['task_title']) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="reminderTime">Reminder Date & Time</label>
                            <input type="datetime-local" name="reminder_time" id="reminderTime" required 
                                   min="<?php echo date('Y-m-d\TH:i'); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="reminderMessage">Message (Optional)</label>
                            <textarea name="reminder_message" id="reminderMessage" 
                                      placeholder="Add reminder message..."></textarea>
                        </div>
                        
                        <button type="submit" class="add-btn" style="width: 100%;">
                            ⏰ Set Reminder
                        </button>
                    </form>
                </div>
                
                <!-- Active Reminders List -->
                <h3 style="color: #3e1c1d; margin: 30px 0 15px 0;">Your Active Reminders</h3>
                
                <?php
                // Fetch active reminders
                $reminder_sql = "SELECT r.*, t.task_title 
                                FROM reminders r 
                                LEFT JOIN tasks t ON r.task_id = t.task_id 
                                WHERE r.user_id = $user_id AND r.is_sent = 0 
                                AND r.reminder_time > NOW() 
                                ORDER BY r.reminder_time ASC";
                $reminder_result = mysqli_query($conn, $reminder_sql);
                
                if(mysqli_num_rows($reminder_result) > 0): 
                ?>
                    <div>
                        <?php while($reminder = mysqli_fetch_assoc($reminder_result)): 
                            $reminder_time = date('d M Y, h:i A', strtotime($reminder['reminder_time']));
                        ?>
                            <div class="reminder-item">
                                <div style="display: flex; justify-content: space-between; align-items: start;">
                                    <div>
                                        <strong>📌 <?php echo htmlspecialchars($reminder['task_title']); ?></strong>
                                        <div class="reminder-time">⏰ <?php echo $reminder_time; ?></div>
                                        <?php if($reminder['reminder_message']): ?>
                                            <div class="reminder-message">💬 <?php echo htmlspecialchars($reminder['reminder_message']); ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <a href="delete_reminder.php?id=<?php echo $reminder['reminder_id']; ?>" 
                                       class="delete-btn"
                                       onclick="return confirm('Delete this reminder?');">
                                        Delete
                                    </a>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="no-reminders">
                        <p>⏰ No active reminders. Set one above!</p>
                    </div>
                <?php endif; ?>
                
            <?php else: ?>
                <div class="guest-alert">
                    <p>🔒 Please <a href="login.php">login</a> to use reminders feature.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Voice Recognition Function
function startVoiceRecognition() {
    if ('webkitSpeechRecognition' in window || 'SpeechRecognition' in window) {
        const recognition = new (window.SpeechRecognition || window.webkitSpeechRecognition)();
        recognition.lang = 'en-US';
        recognition.continuous = false;
        
        recognition.onstart = function() {
            alert("🎤 Speak now...");
        };
        
        recognition.onresult = function(event) {
            const voiceText = event.results[0][0].transcript;
            document.getElementById('taskInput').value = voiceText;
            alert("✅ Voice input captured: \"" + voiceText + "\"");
        };
        
        recognition.onerror = function(event) {
            alert("❌ Voice recognition error: " + event.error);
        };
        
        recognition.start();
    } else {
        alert("❌ Voice recognition is not supported in your browser. Please use Google Chrome.");
    }
}

// Guest Task Management
function addGuestTask() {
    const taskInput = document.getElementById('taskInput');
    const taskText = taskInput.value.trim();
    const dueDate = document.querySelector('input[name="due_date"]').value;
    
    if (!taskText) {
        alert("Please enter a task!");
        return;
    }
    
    // Get existing tasks from localStorage
    let tasks = JSON.parse(localStorage.getItem('guest_tasks') || '[]');
    
    // Add new task
    const newTask = {
        id: Date.now(),
        text: taskText,
        date: dueDate || new Date().toISOString().split('T')[0],
        status: 'pending',
        added: new Date().toLocaleString(),
        priority: 'medium',
        has_reminder: false
    };
    
    tasks.push(newTask);
    localStorage.setItem('guest_tasks', JSON.stringify(tasks));
    
    // Refresh task list
    displayGuestTasks();
    
    // Clear input
    taskInput.value = '';
    if(document.querySelector('input[name="due_date"]')) {
        document.querySelector('input[name="due_date"]').value = '';
    }
    
    alert("✅ Task added (saved in browser)");
}

function displayGuestTasks() {
    const taskList = document.getElementById('taskList');
    const tasks = JSON.parse(localStorage.getItem('guest_tasks') || '[]');
    
    taskList.innerHTML = '';
    
    if (tasks.length === 0) {
        taskList.innerHTML = '<li class="task-item">No tasks yet. Add your first task above!</li>';
        return;
    }
    
    tasks.forEach(task => {
        const li = document.createElement('li');
        li.className = task.status === 'completed' ? 'task-item completed' : 'task-item';
        
        li.innerHTML = `
            <div class="task-info">
                <div class="task-title">${task.text}</div>
                <div class="task-meta">
                    Added: ${task.added} | 
                    Status: ${task.status} | 
                    Priority: ${task.priority}
                </div>
            </div>
            <div class="task-actions">
                <button class="complete-link" onclick="completeGuestTask(${task.id})">
                    ✓ Complete
                </button>
                <button class="delete-btn" onclick="deleteGuestTask(${task.id})">
                    Delete
                </button>
            </div>
        `;
        taskList.appendChild(li);
    });
}

function deleteGuestTask(taskId) {
    if (!confirm("Are you sure you want to delete this task?")) return;
    
    let tasks = JSON.parse(localStorage.getItem('guest_tasks') || '[]');
    tasks = tasks.filter(task => task.id !== taskId);
    localStorage.setItem('guest_tasks', JSON.stringify(tasks));
    displayGuestTasks();
}

function completeGuestTask(taskId) {
    let tasks = JSON.parse(localStorage.getItem('guest_tasks') || '[]');
    tasks = tasks.map(task => {
        if (task.id === taskId) {
            task.status = 'completed';
        }
        return task;
    });
    localStorage.setItem('guest_tasks', JSON.stringify(tasks));
    displayGuestTasks();
}

// Section Toggles
function showAddTask() {
    document.getElementById('reminderSection').style.display = 'none';
    document.getElementById('taskForm').style.display = 'block';
    document.getElementById('sectionTitle').textContent = 'Add New Task';
    document.getElementById('taskInput').focus();
}

function showCompletedTasks() {
    window.location.href = 'dashboard.php?show=completed';
}

function showPendingTasks() {
    window.location.href = 'dashboard.php';
}

function showReminders() {
    document.getElementById('taskForm').style.display = 'none';
    document.getElementById('reminderSection').style.display = 'block';
    document.getElementById('sectionTitle').textContent = 'Set Reminders';
    
    // Set minimum date/time for reminder input
    const now = new Date();
    const localDateTime = now.toISOString().slice(0, 16);
    if(document.getElementById('reminderTime')) {
        document.getElementById('reminderTime').min = localDateTime;
    }
}

// Load guest tasks on page load if in guest mode
<?php if($is_guest): ?>
document.addEventListener('DOMContentLoaded', function() {
    displayGuestTasks();
});
<?php endif; ?>

// Request notification permission
if ("Notification" in window && Notification.permission === "default") {
    Notification.requestPermission();
}
</script>

</body>
</html>