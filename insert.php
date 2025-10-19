<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<h3>Form reached insert.php</h3>";
echo "<pre>";
print_r($_POST);
echo "</pre>";

// Connect to database
$conn = new mysqli("localhost", "root", "", "project_1");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Sanitize input
function sanitize($data) {
  return htmlspecialchars(trim($data));
}

$fields = ['first_name', 'last_name', 'country', 'address', 'city', 'state', 'zip_code', 'phone', 'phone_type'];
$input = [];

foreach ($fields as $field) {
  if (!isset($_POST[$field]) || trim($_POST[$field]) === '') {
    die("Missing field: $field");
  }
  $input[$field] = sanitize($_POST[$field]);
}

// Prepare and execute
$stmt = $conn->prepare("INSERT INTO customers (first_name, last_name, country, address, city, state, zip_code, phone, phone_type) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssssss", $input['first_name'], $input['last_name'], $input['country'], $input['address'], $input['city'], $input['state'], $input['zip_code'], $input['phone'], $input['phone_type']);

if ($stmt->execute()) {
  echo "<h2>Record inserted successfully!</h2>";
} else {
  echo "<h2>Error: " . $stmt->error . "</h2>";
}

$stmt->close();
$conn->close();
?>
