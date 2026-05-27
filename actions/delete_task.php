<?php
session_start();
include '../includes/db.php';

if (isset($_GET['id']) && isset($_SESSION['user_id'])) {
    $id = (int)$_GET['id'];
    $user_id = $_SESSION['user_id'];
    
    // Delete only if the task belongs to the logged-in user
    $sql = "DELETE FROM tasks WHERE id = $id AND user_id = $user_id";
    mysqli_query($conn, $sql);
}
header("Location: ../index.php");
exit();
?>
