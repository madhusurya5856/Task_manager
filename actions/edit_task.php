<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id']) && isset($_POST['task_text'])) {
    $id = (int)$_POST['id'];
    $task_text = mysqli_real_escape_string($conn, trim($_POST['task_text']));
    $user_id = $_SESSION['user_id'];
    
    if (!empty($task_text)) {
        $query = "UPDATE tasks SET task_text = '$task_text' WHERE id = '$id' AND user_id = '$user_id'";
        mysqli_query($conn, $query);
    }
}

header("Location: ../index.php");
exit();
?>
