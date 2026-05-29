<!-- dashboard/reminders.php -->
<?php
require_once '../includes/auth_check.php';
require_once '../config/database.php';
require_once '../config/php_config.php';

$message = '';

// Handle reminder sending
if (isset($_GET['send']) && isset($_GET['id'])) {
    $task_id = clean_input($_GET['id']);
    
    // Get task info
    $query = "SELECT * FROM tasks WHERE id = ? AND user_id = ? AND completed = 0 AND reminder_sent = 0";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ii", $task_id, $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if ($task = mysqli_fetch_assoc($result)) {
        if (sendReminderEmail($user_email, $user_name, $task['title'], $task['due_datetime'], $task['priority'])) {
            // Mark reminder as sent
            $update_query = "UPDATE tasks SET reminder_sent = 1 WHERE id = ?";
            $stmt = mysqli_prepare($conn, $update_query);
            mysqli_stmt_bind_param($stmt, "i", $task_id);
            mysqli_stmt_execute($stmt);
            $message = 'Reminder sent successfully!';
        } else {
            $message = 'Failed to send reminder. Please check your email configuration.';
        }
    }
    header("Location: reminders.php?msg=" . urlencode($message));
    exit();
}

if (isset($_GET['msg'])) {
    $message = $_GET['msg'];
}

// Get upcoming tasks
$query = "SELECT * FROM tasks WHERE user_id = ? AND completed = 0 ORDER BY due_datetime ASC";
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
                <h2>Reminders</h2>
                <p>Manage your task reminders</p>
            </div>
        </div>
        
        <div class="content-area">
            <?php if ($message): ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <div class="reminders-list">
                <?php while ($task = mysqli_fetch_assoc($tasks)): 
                    $due_timestamp = strtotime($task['due_datetime']);
                ?>
                    <div class="reminder-card">
                        <div class="reminder-info">
                            <h3><?php echo htmlspecialchars($task['title']); ?></h3>
                            <div class="reminder-meta">
                                <span class="priority-badge priority-<?php echo strtolower($task['priority']); ?>">
                                    <?php echo htmlspecialchars($task['priority']); ?>
                                </span>
                                <span class="due-date">
                                    <i class="fas fa-clock"></i>
                                    <?php echo date('M d, Y h:i A', $due_timestamp); ?>
                                </span>
                            </div>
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
                        </div>
                        <div class="reminder-actions">
                            <?php if (!$task['reminder_sent']): ?>
                                <a href="?send&id=<?php echo $task['id']; ?>" class="btn-primary">
                                    <i class="fas fa-paper-plane"></i>
                                    Send Reminder
                                </a>
                            <?php else: ?>
                                <span class="reminder-sent">
                                    <i class="fas fa-check-circle"></i>
                                    Reminder Sent
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
                
                <?php if (mysqli_num_rows($tasks) == 0): ?>
                    <div class="empty-state">
                        <i class="fas fa-bell-slash"></i>
                        <h3>No reminders needed</h3>
                        <p>All tasks are completed or there are no tasks yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>