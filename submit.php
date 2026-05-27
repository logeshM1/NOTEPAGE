<?php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'notes_db';

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$title = $_POST['title'];
$description = $_POST['description'];

$sql = "INSERT INTO notes (title, description) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $title, $description);
$stmt->execute();

if ($stmt->affected_rows > 0) {
  echo "Note saved successfully!";
} else {
  echo "Failed to save note.";
}

$stmt->close();
$conn->close();
?>
