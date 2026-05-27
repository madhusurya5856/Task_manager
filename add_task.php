<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $task_text = mysqli_real_escape_string($conn, $_POST['task_text']);
    $due_date = !empty($_POST['due_date']) ? "'" . mysqli_real_escape_string($conn, $_POST['due_date']) . "'" : "NULL";
    $final_priority = mysqli_real_escape_string($conn, $_POST['priority']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $is_ai = 0; 

    // --- AI MACHINE LEARNING LOGIC ---
    $api_url = 'https://madhusurya5856.pythonanywhere.com/predict';
   // NEW: Sending both the text AND the category to the AI
$data = json_encode(array(
    'task_text' => $task_text,
    'category' => $category
));

    $ch = curl_init($api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json', 'Content-Length: ' . strlen($data)));
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    
    // FIX: Ignore SSL certificate checks (common issue on free InfinityFree servers)
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $response = curl_exec($ch);
    $curl_err = curl_error($ch); // Catch any connection errors from InfinityFree
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($http_code == 200 && $response) {
        $result = json_decode($response, true);
        if (isset($result['predicted_priority'])) {
            $final_priority = mysqli_real_escape_string($conn, $result['predicted_priority']);
            $is_ai = 1; 
        }
    } else {
        // DEBUG HACK: If the AI fails, append the error right into the task text!
        $error_msg = mysqli_real_escape_string($conn, " [AI Error: HTTP $http_code | $curl_err]");
        $task_text .= $error_msg;
    }

    // Save to database
    $query = "INSERT INTO tasks (user_id, task_text, priority, due_date, is_ai, category) VALUES ('$user_id', '$task_text', '$final_priority', $due_date, $is_ai, '$category')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error adding task: " . mysqli_error($conn);
    }
}
?>