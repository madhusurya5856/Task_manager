<?php
session_start();
include '../includes/db.php';

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $sql = "DELETE FROM tasks WHERE user_id = $user_id AND completed = 1";
    mysqli_query($conn, $sql);
}
header("Location: ../index.php");
exit();
?>
