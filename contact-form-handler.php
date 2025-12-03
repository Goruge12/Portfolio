<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: contact.html');
  exit;
}

function clean($v) { return trim($v ?? ''); }

$name = clean($_POST['name']);
$email = clean($_POST['email']);
$message = clean($_POST['message']);

$errors = [];

if ($name === '') $errors[] = 'Name required.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';
if (strlen($message) < 10) $errors[] = 'Message too short.';

if ($errors) {
  echo "<h1>Fix the following:</h1><ul>";
  foreach ($errors as $e) echo "<li>".htmlspecialchars($e)."</li>";
  echo "</ul><a href='contact.html'>Back</a>";
  exit;
}

$conn = new mysqli('localhost', 'root', '', 'portfolio_db');
if ($conn->connect_error) die("DB error");

$stmt = $conn->prepare("INSERT INTO messages (name,email,message) VALUES (?,?,?)");
$stmt->bind_param("sss", $name, $email, $message);
$stmt->execute();
$stmt->close();
$conn->close();

echo "<h1>Message Sent</h1><p>Thank you for reaching out.</p><a href='contact.html'>Back</a>";
