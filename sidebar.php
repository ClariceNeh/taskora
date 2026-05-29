<!-- includes/sidebar.php -->
<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-tasks"></i>
        <h2>Taskora</h2>
        <p>Plan Better. Finish Faster.</p>
    </div>
    
    <nav class="sidebar-nav">
        <a href="../dashboard/index.php" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>">
            <i class="fas fa-th-large"></i>
            <span>Overview</span>
        </a>
        <a href="../dashboard/create_task.php" class="<?php echo $current_page == 'create_task.php' ? 'active' : ''; ?>">
            <i class="fas fa-plus-circle"></i>
            <span>Create Task</span>
        </a>
        <a href="../dashboard/my_tasks.php" class="<?php echo $current_page == 'my_tasks.php' ? 'active' : ''; ?>">
            <i class="fas fa-list-check"></i>
            <span>My Tasks</span>
        </a>
        <a href="../dashboard/reminders.php" class="<?php echo $current_page == 'reminders.php' ? 'active' : ''; ?>">
            <i class="fas fa-bell"></i>
            <span>Reminders</span>
        </a>
        <a href="../auth/logout.php">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </nav>
</div>