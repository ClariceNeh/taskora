<!-- dashboard/delete_task.php -->
<?php
require_once '../includes/auth_check.php';
require_once '../config/database.php';

if (isset($_GET['id'])) {
    $task_id = clean_input($_GET['id']);
    $query = "DELETE FROM tasks WHERE id = ? AND user_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ii", $task_id, $user_id);
    mysqli_stmt_execute($stmt);
}

header('Location: my_tasks.php');
exit();
?>