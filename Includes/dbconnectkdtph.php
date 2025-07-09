<?php
$envPath = dirname(__DIR__) . '/.env';
if (file_exists($envPath)) {
  $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
  foreach ($lines as $line) {
    $line = trim($line);
    if ($line === '' || str_starts_with($line, '#')) continue;
    [$name, $value] = explode('=', $line, 2);
    $_ENV[trim($name)] = trim($value);
  }
} else {
  die("Missing .env file at: $envPath");
}

$host     = $_ENV['DB1_HOST'] ?? 'localhost';
$dbname   = $_ENV['DB1_NAME'] ?? 'kdtphdb';
$charset  = $_ENV['DB1_CHARSET'] ?? 'utf8mb4';
$username = $_ENV['DB1_USER'] ?? 'root';
$password = $_ENV['DB1_PASS'] ?? '';

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

try {
  $connkdt = new PDO($dsn, $username, $password, [
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
  ]);
} catch (PDOException $e) {
  die("Connection failed: " . $e->getMessage());
}

$kdtPresidentQ = "SELECT DISTINCT fldEmployeeNum FROM emp_prof WHERE fldDesig='KDTP' AND fldActive=1";
$kdtPresidentStmt = $connkdt->query($kdtPresidentQ);
$kdtPresident = $kdtPresidentStmt->fetchColumn();

$kdtAdmin = "121";

$devs = ["464", "487"];
$sm   = ["10", "104"];

$itMembers = [];
$itQ = "SELECT fldEmployeeNum FROM emp_prof WHERE fldGroup='IT' AND fldActive=1";
$itArr = $connkdt->query($itQ)->fetchAll();
foreach ($itArr as $row) {
  $itMembers[] = $row['fldEmployeeNum'];
}

$actMembers = [];
$actQ = "SELECT fldEmployeeNum FROM emp_prof WHERE fldGroup='ACT' AND fldActive=1";
$actArr = $connkdt->query($actQ)->fetchAll();
foreach ($actArr as $row) {
  $actMembers[] = $row['fldEmployeeNum'];
}

$allAccess = array_merge($devs, $sm, $itMembers, $actMembers);
array_push($allAccess, $kdtAdmin, $kdtPresident);
