<?php
include __DIR__ . '/../includes/db.php';

echo "<h2>1. Tasks Table Schema</h2>";
$res = mysqli_query($conn, "DESCRIBE tasks");
if ($res) {
    echo "<table border='1' cellpadding='5' style='border-collapse:collapse;'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while ($row = mysqli_fetch_assoc($res)) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['Field']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Type']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Null']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Key']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Default']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Extra']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color:red;'>Error describing tasks: " . mysqli_error($conn) . "</p>";
}

echo "<h2>2. Last 5 Tasks Stored</h2>";
$res2 = mysqli_query($conn, "SELECT id, task_text, priority, category, is_ai FROM tasks ORDER BY id DESC LIMIT 5");
if ($res2) {
    echo "<table border='1' cellpadding='5' style='border-collapse:collapse;'>";
    echo "<tr><th>ID</th><th>Task Text</th><th>Priority</th><th>Category</th><th>Is AI?</th></tr>";
    while ($row = mysqli_fetch_assoc($res2)) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['id']) . "</td>";
        echo "<td>" . htmlspecialchars($row['task_text']) . "</td>";
        echo "<td>" . htmlspecialchars($row['priority']) . "</td>";
        echo "<td>" . htmlspecialchars($row['category'] ?? 'NULL') . "</td>";
        echo "<td>" . htmlspecialchars($row['is_ai'] ?? 'NULL') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color:red;'>Error fetching tasks: " . mysqli_error($conn) . "</p>";
}
?>
