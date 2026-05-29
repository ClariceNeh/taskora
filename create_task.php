<!-- dashboard/create_task.php -->
<?php
require_once '../includes/auth_check.php';
require_once '../config/database.php';

$success = '';
$error = '';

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
        $query = "INSERT INTO tasks (user_id, title, description, priority, due_datetime) 
                  VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "issss", $user_id, $title, $description, $priority, $due_datetime);
        
        if (mysqli_stmt_execute($stmt)) {
            $success = 'Task created successfully!';
            // Reset form
            $_POST = array();
        } else {
            $error = 'Failed to create task';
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
                <h2>Create New Task</h2>
                <p>Add a new task to your list</p>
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
                               value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">
                            <i class="fas fa-align-left"></i>
                            Description
                        </label>
                        <textarea id="description" name="description" rows="4"><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="priority">
                                <i class="fas fa-flag"></i>
                                Priority *
                            </label>
                            <select id="priority" name="priority" required>
                                <option value="">Select Priority</option>
                                <option value="Low" <?php echo (isset($_POST['priority']) && $_POST['priority'] == 'Low') ? 'selected' : ''; ?>>Low Priority</option>
                                <option value="Medium" <?php echo (isset($_POST['priority']) && $_POST['priority'] == 'Medium') ? 'selected' : ''; ?>>Medium Priority</option>
                                <option value="High" <?php echo (isset($_POST['priority']) && $_POST['priority'] == 'High') ? 'selected' : ''; ?>>High Priority</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="due_date">
                                <i class="fas fa-calendar"></i>
                                Due Date *
                            </label>
                            <input type="date" id="due_date" name="due_date" 
                                   value="<?php echo isset($_POST['due_date']) ? htmlspecialchars($_POST['due_date']) : ''; ?>" 
                                   required>
                        </div>
                        
                        <div class="form-group">
                            <label for="due_time">
                                <i class="fas fa-clock"></i>
                                Due Time *
                            </label>
                            <input type="time" id="due_time" name="due_time" 
                                   value="<?php echo isset($_POST['due_time']) ? htmlspecialchars($_POST['due_time']) : ''; ?>" 
                                   required>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-plus-circle"></i>
                        Create Task
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>