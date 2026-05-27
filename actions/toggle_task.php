<?php
session_start();
include '../includes/db.php';

if (isset($_GET['id']) && isset($_SESSION['user_id'])) {
    $id = (int)$_GET['id'];
    $user_id = $_SESSION['user_id'];

    // Flip the 'completed' status (0 -> 1 or 1 -> 0)
    $sql = "UPDATE tasks SET completed = NOT completed WHERE id = $id AND user_id = $user_id";
    mysqli_query($conn, $sql);
}
header("Location: ../index.php");
exit();
?>
