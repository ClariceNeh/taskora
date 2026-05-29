<!-- dashboard/my_tasks.php -->
<?php
require_once '../includes/auth_check.php';
require_once '../config/database.php';

// Handle task completion toggle
if (isset($_GET['toggle']) && isset($_GET['id'])) {
    $task_id = clean_input($_GET['id']);
    $query = "UPDATE tasks SET completed = NOT completed WHERE id = ? AND user_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ii", $task_id, $user_id);
    mysqli_stmt_execute($stmt);
    header('Location: my_tasks.php');
    exit();
}

// Get all tasks
$query = "SELECT * FROM tasks WHERE user_id = ? ORDER BY due_datetime ASC";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$tasks = mysqli_stmt_get_result($stmt);
?>

<?php include '../includes/header.php'; ?>
<div class="dashboard-container">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="main-content">
        <div class="top-navbar">
            <div class="greeting">
                <h2>My Tasks</h2>
                <p>Manage all your tasks</p>
            </div>
        </div>
        
        <div class="content-area">
            <div class="tasks-grid">
                <?php while ($task = mysqli_fetch_assoc($tasks)): 
                    $is_overdue = !$task['completed'] && strtotime($task['due_datetime']) < time();
                    $due_timestamp = strtotime($task['due_datetime']);
                ?>
                    <div class="task-card <?php echo $task['completed'] ? 'completed' : ''; ?> <?php echo $is_overdue ? 'overdue' : ''; ?>">
                        <div class="task-card-header">
                            <div class="task-priority priority-<?php echo strtolower($task['priority']); ?>">
                                <i class="fas fa-flag"></i>
                                <?php echo htmlspecialchars($task['priority']); ?>
                            </div>
                            <div class="task-actions">
                                <a href="edit_task.php?id=<?php echo $task['id']; ?>" class="btn-icon" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="delete_task.php?id=<?php echo $task['id']; ?>" 
                                   class="btn-icon delete" title="Delete"
                                   onclick="return confirm('Are you sure you want to delete this task?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>
                        
                        <h3 class="task-title"><?php echo htmlspecialchars($task['title']); ?></h3>
                        
                        <?php if ($task['description']): ?>
                            <p class="task-description"><?php echo htmlspecialchars($task['description']); ?></p>
                        <?php endif; ?>
                        
                        <div class="task-meta">
                            <div class="task-due">
                                <i class="fas fa-calendar-alt"></i>
                                <?php echo date('M d, Y h:i A', strtotime($task['due_datetime'])); ?>
                            </div>
                            
                            <?php if (!$task['completed']): ?>
                                <div class="countdown" data-due="<?php echo $due_timestamp; ?>">
                                    <div class="countdown-item">
                                        <span class="days">00</span>
                                        <small>Days</small>
                                    </div>
                                    <div class="countdown-item">
                                        <span class="hours">00</span>
                                        <small>Hrs</small>
                                    </div>
                                    <div class="countdown-item">
                                        <span class="minutes">00</span>
                                        <small>Min</small>
                                    </div>
                                    <div class="countdown-item">
                                        <span class="seconds">00</span>
                                        <small>Sec</small>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="task-footer">
                            <a href="?toggle&id=<?php echo $task['id']; ?>" 
                               class="btn-toggle <?php echo $task['completed'] ? 'completed' : ''; ?>">
                                <?php if ($task['completed']): ?>
                                    <i class="fas fa-undo"></i> Mark as Incomplete
                                <?php else: ?>
                                    <i class="fas fa-check"></i> Mark as Complete
                                <?php endif; ?>
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
                
                <?php if (mysqli_num_rows($tasks) == 0): ?>
                    <div class="empty-state">
                        <i class="fas fa-tasks"></i>
                        <h3>No tasks found</h3>
                        <p>Create your first task to get started!</p>
                        <a href="create_task.php" class="btn-primary">Create Task</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>