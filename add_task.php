<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $task_text = mysqli_real_escape_string($conn, $_POST['task_text']);
    $due_date = !empty($_POST['due_date']) ? "'" . mysqli_real_escape_string($conn, $_POST['due_date']) . "'" : "NULL";
    $final_priority = mysqli_real_escape_string($conn, $_POST['priority']);
    
    // NEW: Capture the category
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    
    $is_ai = 0; 

    // --- AI MACHINE LEARNING LOGIC ---
    $api_url = 'http://127.0.0.1:5000/predict';
    $data = json_encode(array('task_text' => $task_text));

    $ch = curl_init($api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json', 'Content-Length: ' . strlen($data)));
    curl_setopt($ch, CURLOPT_TIMEOUT, 3);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($http_code == 200 && $response) {
        $result = json_decode($response, true);
        if (isset($result['predicted_priority'])) {
            $final_priority = mysqli_real_escape_string($conn, $result['predicted_priority']);
            $is_ai = 1; 
        }
    }

    // Save to database (Now includes the category!)
    $query = "INSERT INTO tasks (user_id, task_text, priority, due_date, is_ai, category) VALUES ('$user_id', '$task_text', '$final_priority', $due_date, $is_ai, '$category')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error adding task: " . mysqli_error($conn);
    }
}
?>