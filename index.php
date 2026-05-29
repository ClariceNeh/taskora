<!-- dashboard/index.php -->
<?php
require_once '../includes/auth_check.php';
require_once '../config/database.php';

// Get task statistics
$stats_query = "SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN completed = 0 AND due_datetime > NOW() THEN 1 ELSE 0 END) as pending,
    SUM(CASE WHEN completed = 1 THEN 1 ELSE 0 END) as completed,
    SUM(CASE WHEN completed = 0 AND due_datetime < NOW() THEN 1 ELSE 0 END) as overdue
    FROM tasks WHERE user_id = ?";
$stmt = mysqli_prepare($conn, $stats_query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$stats = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// Get recent tasks
$recent_query = "SELECT * FROM tasks WHERE user_id = ? ORDER BY created_at DESC LIMIT 5";
$stmt = mysqli_prepare($conn, $recent_query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$recent_tasks = mysqli_stmt_get_result($stmt);

// Get priority distribution for chart
$priority_query = "SELECT 
    SUM(CASE WHEN priority = 'High' THEN 1 ELSE 0 END) as high,
    SUM(CASE WHEN priority = 'Medium' THEN 1 ELSE 0 END) as medium,
    SUM(CASE WHEN priority = 'Low' THEN 1 ELSE 0 END) as low
    FROM tasks WHERE user_id = ? AND completed = 0";
$stmt = mysqli_prepare($conn, $priority_query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$priority_stats = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
?>

<?php include '../includes/header.php'; ?>
<div class="dashboard-container">
    <?php include '../includes/sidebar.php'; ?>
<audio id="alarmsound">
    <source src="assets/audio/alarm.mp3" type="audio/mpeg">
</audio>

    
    <div class="main-content">
        <div class="top-navbar">
            <div class="greeting">
                <h2><?php echo getGreeting(); ?>, <?php echo htmlspecialchars($user_name); ?></h2>
                <p>Here's your task overview</p>
            </div>
            <div class="user-info">
                <span class="user-avatar">
                    <i class="fas fa-user"></i>
                </span>
                <span><?php echo htmlspecialchars($user_name); ?></span>
            </div>
        </div>
        
        <div class="content-area">
            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card total">
                    <div class="stat-icon">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['total'] ?? 0; ?></h3>
                        <p>Total Tasks</p>
                    </div>
                </div>
                
                <div class="stat-card pending">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['pending'] ?? 0; ?></h3>
                        <p>Pending Tasks</p>
                    </div>
                </div>
                
                <div class="stat-card completed">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['completed'] ?? 0; ?></h3>
                        <p>Completed Tasks</p>
                    </div>
                </div>
                
                <div class="stat-card overdue">
                    <div class="stat-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $stats['overdue'] ?? 0; ?></h3>
                        <p>Overdue Tasks</p>
                    </div>
                </div>
            </div>
            
            <div class="dashboard-grid">
                <!-- Recent Tasks -->
                <div class="dashboard-card">
                    <h3 class="card-title">
                        <i class="fas fa-history"></i>
                        Recent Tasks
                    </h3>
                    <div class="recent-tasks">
                        <?php while ($task = mysqli_fetch_assoc($recent_tasks)): ?>
                            <div class="recent-task-item">
                                <div class="task-info">
                                    <h4><?php echo htmlspecialchars($task['title']); ?></h4>
                                    <span class="priority-badge priority-<?php echo strtolower($task['priority']); ?>">
                                        <?php echo htmlspecialchars($task['priority']); ?>
                                    </span>
                                </div>
                                <div class="task-status">
                                    <?php if ($task['completed']): ?>
                                        <i class="fas fa-check-circle completed-icon"></i>
                                    <?php elseif (strtotime($task['due_datetime']) < time()): ?>
                                        <i class="fas fa-exclamation-circle overdue-icon"></i>
                                    <?php else: ?>
                                        <i class="fas fa-clock pending-icon"></i>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
                
                <!-- Priority Chart -->
                <div class="dashboard-card">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie"></i>
                        Task Priority Distribution
                    </h3>
                    <div class="chart-container">
                        <canvas id="priorityChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Pie Chart Data
const priorityData = {
    high: <?php echo $priority_stats['high'] ?? 0; ?>,
    medium: <?php echo $priority_stats['medium'] ?? 0; ?>,
    low: <?php echo $priority_stats['low'] ?? 0; ?>
};

function playAlarm(taskName)
{
    let sound = document.getElementById("alarmSound");

    sound.play();

    alert("Reminder: " + taskName);
}
// step 5
<?php
$tasks = mysqli_query($conn, "SELECT * FROM tasks");

while($task = mysqli_fetch_assoc($tasks))
{
?>
<script>

let reminderTime = new Date("<?= $task['reminder_time']; ?>").getTime();

let now = new Date().getTime();

let timeLeft = reminderTime - now;

if(timeLeft > 0)
{
    setTimeout(() => {

        playAlarm("<?= $task['task_name']; ?>");

    }, timeLeft);
}

</script>
<?php
}
?>


</script>
<?php include '../includes/footer.php'; ?>