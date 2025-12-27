<?php
$logFile = 'registration_log.txt';

echo "<h2>Deleting Registration Log:</h2>";

if (file_exists($logFile)) {
    if (unlink($logFile)) { // Delete the file
        echo "Log file '$logFile' deleted successfully.";
    } else {
        echo "Error: Could not delete log file '$logFile'.";
    }
} else {
    echo "Log file '$logFile' does not exist.";
}

echo "<br><a href='read_log.php'>Check Log again</a>";
echo "<br><a href='index.html'>Go to Home</a>";
?>