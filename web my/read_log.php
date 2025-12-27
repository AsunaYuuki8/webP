<?php
$logFile = 'registration_log.txt';

echo "<h2>Registration Log:</h2>";

if (file_exists($logFile)) {
    $logContent = file_get_contents($logFile); // Read entire file content
    echo "<pre>" . htmlspecialchars($logContent) . "</pre>"; // Display as preformatted text
} else {
    echo "Log file does not exist yet.";
}

echo "<br><a href='delete_log.php'>Delete Log File</a>"; // Link to delete log
?>