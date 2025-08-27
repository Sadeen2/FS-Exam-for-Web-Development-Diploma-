<?php
header("Content-Type: application/json; charset=utf-8");
require __DIR__ . "/db.php";   

$raw  = file_get_contents("php://input");
$data = json_decode($raw, true);
if (!is_array($data)) {
  http_response_code(400);
  echo json_encode(["success"=>false, "message"=>"Invalid JSON"]);
  exit;
}

$fields = ["fullName","dateOfBirth","address","gender","degree","universityOrCollege"];
foreach ($fields as $f) {
  if (empty($data[$f])) {
    http_response_code(400);
    echo json_encode(["success"=>false, "message"=>"Missing field: $f"]);
    exit;
  }
}

if (!in_array($data["gender"], ["Male","Female"], true)) {
  http_response_code(400);
  echo json_encode(["success"=>false, "message"=>"Invalid gender"]);
  exit;
}

try {
  $stmt = $conn->prepare(
    "INSERT INTO registers (fullName, dateOfBirth, address, gender, degree, universityOrCollege)
     VALUES (?,?,?,?,?,?)"
  );
  $stmt->bind_param(
    "ssssss",
    $data["fullName"],
    $data["dateOfBirth"],          
    $data["address"],
    $data["gender"],
    $data["degree"],
    $data["universityOrCollege"]
  );
  $stmt->execute();

  echo json_encode(["success"=>true, "message"=>"Registered successfully"]);
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(["success"=>false, "message"=>"DB error while inserting"]);
}
