<?php
// Include database connection
require 'db.php';
require_once 'mailer.php';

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

        // Send via PHPMailer (Gmail SMTP)
        $send_result = sendEmail($user_email, "Task Reminder: $task_text", $html_content);

        if ($send_result === true) {
            echo "<p style='color:green;'>Success: Reminder sent to $user_email for task '$task_text'.</p>";
        } else {
            echo "<p style='color:red;'>Error sending to $user_email. Error: " . htmlspecialchars($send_result) . "</p><hr>";
        }
    }
} else {
    echo "<h3>No pending high-priority tasks found.</h3>";
}
?>