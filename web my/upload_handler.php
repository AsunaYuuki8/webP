<?php
// Function to log file uploads
function logUpload($message) {
    $logFile = 'upload_log.txt';
    $dateTime = date('Y-m-d H:i:s');
    $logEntry = "[$dateTime] $message\n";
    file_put_contents($logFile, $logEntry, FILE_APPEND);
}

$target_dir = "uploads/"; // Directory where files will be uploaded
$uploadOk = 1; // Flag for upload status
$message = "";
$status = "error";

// Create uploads directory if it doesn't exist
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true); // Create directory with full permissions
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["profilePhoto"])) {
    $file = $_FILES["profilePhoto"];

    // File properties
    $fileName = $file["name"];
    $fileTmpName = $file["tmp_name"];
    $fileSize = $file["size"];
    $fileError = $file["error"];
    $fileType = $file["type"];

    // Get file extension
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    // Allowed file types
    $allowed = array('jpg', 'jpeg', 'png', 'gif');

    // Validate file type
    if (!in_array($fileExt, $allowed)) {
        $message = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        $uploadOk = 0;
    }

    // Check file size (e.g., max 5MB)
    if ($fileSize > 5000000) {
        $message = "Sorry, your file is too large (max 5MB).";
        $uploadOk = 0;
    }

    // Check for upload errors
    if ($fileError !== 0) {
        $message = "Sorry, there was an error uploading your file.";
        $uploadOk = 0;
    }

    // If everything is OK, try to upload file
    if ($uploadOk == 1) {
        // Generate a unique name for the file to prevent overwriting
        $newFileName = uniqid('', true) . "." . $fileExt;
        $target_file = $target_dir . $newFileName;

        if (move_uploaded_file($fileTmpName, $target_file)) {
            $message = "The file " . htmlspecialchars($fileName) . " has been uploaded successfully.";
            $status = "success";
            logUpload("File uploaded: $newFileName (Original: $fileName, Size: $fileSize bytes)");
        } else {
            $message = "Sorry, there was an error moving the uploaded file.";
            $status = "error";
            logUpload("Failed to move file: $fileName");
        }
    } else {
        logUpload("Upload failed for $fileName: $message");
    }
} else {
    $message = "No file selected for upload or invalid request.";
    logUpload("No file selected for upload or invalid request.");
}

// Redirect back to upload_photo.html with status and message
header("Location: upload_photo.html?status=" . $status . "&message=" . urlencode($message));
exit();
?>