<?php
header("Content-Type: application/json; charset=utf-8");
session_start();
require __DIR__ . "/db.php";   

if (empty($_SESSION["admin_id"])) {
  http_response_code(401);
  echo json_encode(["success"=>false, "message"=>"Unauthorized"]);
  exit;
}

try {
  $rows = [];
  $q = $conn->query("SELECT * FROM registers ORDER BY registrationDate DESC");
  while ($r = $q->fetch_assoc()) { $rows[] = $r; }

  echo json_encode(["success"=>true, "data"=>$rows]);
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(["success"=>false, "message"=>"DB error"]);
}
