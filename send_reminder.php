<?php
// Include database connection
require 'db.php';

// 1. Your Resend API Key
$api_key = 're_hbgRMUeW_F6ubFH1V8wwo3h1svdCHUmW5'; 

// Fetch all users who have pending tasks where the deadline is reached (today or past)
$query = "
    SELECT u.id, u.username, u.email, t.task_text, t.category, t.due_date, t.priority
    FROM users u
    JOIN tasks t ON u.id = t.user_id
    WHERE t.completed = 0 AND t.due_date IS NOT NULL AND t.due_date <= CURDATE() AND t.priority = 'high'
    ORDER BY u.id
";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $username = htmlspecialchars($row['username']);
        $user_email = $row['email'];
        $task_text = htmlspecialchars($row['task_text']);
        $category = htmlspecialchars($row['category'] ?? 'General');
        $due_date = $row['due_date'] ? date("M d, Y", strtotime($row['due_date'])) : 'No Deadline';

        // --- EMAIL CONTENT ---
        $html_content = "
            <div style='font-family: Arial, sans-serif; padding: 20px; color: #1e293b; max-width: 600px; margin: auto; border: 1px solid #e2e8f0; border-radius: 10px;'>
                <h2 style='color: #ef4444; text-align: center;'>Deadline Reached: Action Required</h2>
                <p>Hello <strong>$username</strong>,</p>
                <p>You have an incomplete task that has reached its deadline. Please address it as soon as possible:</p>
                
                <div style='background: #f8fafc; padding: 15px; border-left: 4px solid #ef4444; margin: 20px 0; border-radius: 5px;'>
                    <strong style='color: #475569;'>Category:</strong> $category <br>
                    <strong style='color: #475569;'>Task:</strong> $task_text <br>
                    <strong style='color: #475569;'>Due Date:</strong> <span style='color: #ef4444; font-weight: bold;'>$due_date</span>
                </div>
                
                <p style='text-align: center; margin-top: 30px;'>
                    <a href='http://my-task-manager.42web.io/login.php' style='background-color: #2563eb; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; font-weight: bold;'>Log In to Complete Task</a>
                </p>
            </div>
        ";

        $data = json_encode(array(
            'from' => 'Task Flow Pro <Task_flow_pro@resend.dev>', // NOTE: Resend requires a verified domain to send FROM a custom address
            'to' => [$user_email], // Dynamic email
            'subject' => "Task Reminder: $task_text",
            'html' => $html_content
        ));

        // Send via Resend
        $ch = curl_init('https://api.resend.com/emails');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Authorization: Bearer ' . $api_key,
            'Content-Type: application/json'
        ));

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($http_code == 200) {
            echo "<p style='color:green;'>Success: Reminder sent to $user_email for task '$task_text'.</p>";
        } else {
            echo "<p style='color:red;'>Error sending to $user_email. HTTP Code: $http_code. Response: $response</p>";
            echo "<p style='font-size: 0.9em;'><strong>Note:</strong> If you are using 'onboarding@resend.dev', Resend only allows sending to the email you registered with. To send to other users, verify a domain in Resend.</p><hr>";
        }
    }
} else {
    echo "<h3>No pending high-priority tasks found.</h3>";
}
?>