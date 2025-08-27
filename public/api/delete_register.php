<?php
session_start();
include 'db.php';

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->id) || !is_numeric($data->id)) {
     echo json_encode(['success' => false, 'message' => 'Invalid ID.']);
     exit;
}

$id = intval($data->id);

$sql = "DELETE FROM registers WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Applicant deleted successfully.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Delete failed: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>