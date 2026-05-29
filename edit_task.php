<!-- dashboard/edit_task.php -->
<?php
require_once '../includes/auth_check.php';
require_once '../config/database.php';

$success = '';
$error = '';
$task = null;

// Get task ID
if (!isset($_GET['id'])) {
    header('Location: my_tasks.php');
    exit();
}

$task_id = clean_input($_GET['id']);

// Fetch task
$query = "SELECT * FROM tasks WHERE id = ? AND user_id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ii", $task_id, $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    header('Location: my_tasks.php');
    exit();
}

$task = mysqli_fetch_assoc($result);

// Handle update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = clean_input($_POST['title']);
    $description = clean_input($_POST['description']);
    $priority = clean_input($_POST['priority']);
    $due_date = clean_input($_POST['due_date']);
    $due_time = clean_input($_POST['due_time']);
    $due_datetime = $due_date . ' ' . $due_time . ':00';
    
    if (empty($title) || empty($due_date) || empty($due_time)) {
        $error = 'Please fill in all required fields';
    } else {
        $update_query = "UPDATE tasks SET title = ?, description = ?, priority = ?, due_datetime = ? 
                        WHERE id = ? AND user_id = ?";
        $stmt = mysqli_prepare($conn, $update_query);
        mysqli_stmt_bind_param($stmt, "ssssii", $title, $description, $priority, $due_datetime, $task_id, $user_id);
        
        if (mysqli_stmt_execute($stmt)) {
            $success = 'Task updated successfully!';
            // Refresh task data
            $task['title'] = $title;
            $task['description'] = $description;
            $task['priority'] = $priority;
            $task['due_datetime'] = $due_datetime;
        } else {
            $error = 'Failed to update task';
        }
    }
}
?>

<?php include '../includes/header.php'; ?>
<div class="dashboard-container">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="main-content">
        <div class="top-navbar">
            <div class="greeting">
                <h2>Edit Task</h2>
                <p>Update your task details</p>
            </div>
        </div>
        
        <div class="content-area">
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <div class="form-card">
                <form method="POST" class="task-form">
                    <div class="form-group">
                        <label for="title">
                            <i class="fas fa-heading"></i>
                            Task Title *
                        </label>
                        <input type="text" id="title" name="title" 
                               value="<?php echo htmlspecialchars($task['title']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">
                            <i class="fas fa-align-left"></i>
                            Description
                        </label>
                        <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($task['description']); ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="priority">
                                <i class="fas fa-flag"></i>
                                Priority *
                            </label>
                            <select id="priority" name="priority" required>
                                <option value="Low" <?php echo $task['priority'] == 'Low' ? 'selected' : ''; ?>>Low Priority</option>
                                <option value="Medium" <?php echo $task['priority'] == 'Medium' ? 'selected' : ''; ?>>Medium Priority</option>
                                <option value="High" <?php echo $task['priority'] == 'High' ? 'selected' : ''; ?>>High Priority</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="due_date">
                                <i class="fas fa-calendar"></i>
                                Due Date *
                            </label>
                            <input type="date" id="due_date" name="due_date" 
                                   value="<?php echo date('Y-m-d', strtotime($task['due_datetime'])); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="due_time">
                                <i class="fas fa-clock"></i>
                                Due Time *
                            </label>
                            <input type="time" id="due_time" name="due_time" 
                                   value="<?php echo date('H:i', strtotime($task['due_datetime'])); ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-save"></i>
                            Update Task
                        </button>
                        <a href="my_tasks.php" class="btn-secondary">
                            <i class="fas fa-arrow-left"></i>
                            Back to Tasks
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>