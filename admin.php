<?php
session_start();
if (empty($_SESSION['admin_logged_in'])) {
  header('Location: login.php');
  exit;
}

$conn = new mysqli('localhost','root','','portfolio_db');
$result = $conn->query("SELECT name,email,message,created_at FROM messages ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Messages</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>
<header>
  <h1>Messages</h1>
  <a href="logout.php" style="color:white;">Logout</a>
</header>

<table>
  <tr><th>Name</th><th>Email</th><th>Message</th><th>Date</th></tr>
  <?php while ($r = $result->fetch_assoc()): ?>
    <tr>
      <td><?php echo htmlspecialchars($r['name']); ?></td>
      <td><?php echo htmlspecialchars($r['email']); ?></td>
      <td><?php echo nl2br(htmlspecialchars($r['message'])); ?></td>
      <td><?php echo htmlspecialchars($r['created_at']); ?></td>
    </tr>
  <?php endwhile; ?>
</table>

</body>
</html>
