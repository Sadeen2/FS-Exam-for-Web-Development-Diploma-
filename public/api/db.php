<?php
header("Content-Type: application/json; charset=utf-8");
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$CFG = [
  'host' => 'localhost',
  'user' => 'root',
  'pass' => '12345678',   
  'db'   => 'reg',
];

try {
  $server = new mysqli($CFG['host'], $CFG['user'], $CFG['pass']);
  $server->set_charset('utf8mb4');

  $server->query("CREATE DATABASE IF NOT EXISTS `{$CFG['db']}` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");

  $conn = new mysqli($CFG['host'], $CFG['user'], $CFG['pass'], $CFG['db']);
  $conn->set_charset('utf8mb4');

  $conn->query(
    "CREATE TABLE IF NOT EXISTS admins (
      id INT AUTO_INCREMENT PRIMARY KEY,
      username VARCHAR(64) NOT NULL UNIQUE,
      password VARCHAR(255) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
  );

  $conn->query(
    "CREATE TABLE IF NOT EXISTS registers (
      id INT AUTO_INCREMENT PRIMARY KEY,
      fullName VARCHAR(150) NOT NULL,
      dateOfBirth DATE NOT NULL,
      address TEXT NOT NULL,
      gender VARCHAR(10) NOT NULL,
      degree VARCHAR(100) NOT NULL,
      universityOrCollege VARCHAR(150) NOT NULL,
      registrationDate TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
      notification TINYINT(1) NOT NULL DEFAULT 1
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
  );

  $adminUser = 'admin';
  $stmt = $conn->prepare("SELECT id FROM admins WHERE username=? LIMIT 1");
  $stmt->bind_param('s', $adminUser);
  $stmt->execute();
  $stmt->store_result();
  if ($stmt->num_rows === 0) {
    $stmt->close();
    $hash = password_hash('password123', PASSWORD_DEFAULT);
    $ins  = $conn->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
    $ins->bind_param('ss', $adminUser, $hash);
    $ins->execute();
    $ins->close();
  } else {
    $stmt->close();
  }

} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(['success'=>false, 'message'=>'DB initialization/connection failed']);
  exit;
}
