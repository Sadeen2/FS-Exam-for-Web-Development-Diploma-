<?php
header("Content-Type: application/json; charset=utf-8");
session_start();
require __DIR__ . "/db.php";

$raw   = file_get_contents("php://input");
$data  = json_decode($raw ?: "[]", true);
if (!is_array($data) || !$data) { $data = $_POST; }

$user = isset($data['username']) ? trim($data['username']) : '';
$pass = isset($data['password']) ? (string)$data['password'] : '';

if ($user === '' || $pass === '') {
  http_response_code(400);
  echo json_encode(["success"=>false, "message"=>"Username and password are required."]);
  exit;
}

try{
  $stmt = $conn->prepare("SELECT id, password FROM admins WHERE username=? LIMIT 1");
  $stmt->bind_param('s', $user);
  $stmt->execute();
  $res = $stmt->get_result();
  $row = $res->fetch_assoc();

  if (!$row || !password_verify($pass, $row['password'])) {
    http_response_code(401);
    echo json_encode(["success"=>false, "message"=>"Invalid username or password"]);
    exit;
  }

  $_SESSION['admin_id'] = (int)$row['id'];
  echo json_encode(["success"=>true, "message"=>"Login ok"]);
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(["success"=>false, "message"=>"Login server error"]);
}
