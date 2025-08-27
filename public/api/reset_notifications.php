<?php
session_start();
include 'db.php';

$sql = "UPDATE registers SET notification = 0 WHERE notification = 1";

if ($conn->query($sql) === TRUE) {
    echo json_encode(['success' => true, 'message' => 'Notifications have been reset.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $conn->error]);
}

$conn->close();
?>