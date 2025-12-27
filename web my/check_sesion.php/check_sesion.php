<?php
session_start(); // Start the session

echo "<h2>Session and Cookie Check:</h2>";

// Check for session variable
if (isset($_SESSION['user_email'])) {
    echo "Welcome back, " . htmlspecialchars($_SESSION['user_email']) . "!<br>";
} else {
    echo "No user session found.<br>";
}

// Check for cookie
if (isset($_COOKIE['last_registered_email'])) {
    echo "Last registered email from cookie: " . htmlspecialchars($_COOKIE['last_registered_email']) . "<br>";
} else {
    echo "No last registered email cookie found.<br>";
}

echo "<br><a href='registration.html'>Register again</a> to set session/cookie.";
echo "<br><a href='logout.php'>Logout (destroy session)</a>"; // Link to logout.php
?>