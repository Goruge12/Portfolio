<?php
session_start();
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $u = trim($_POST['username']);
    $p = trim($_POST['password']);

    // Connect to database
    $conn = new mysqli('localhost', 'root', '', 'portfolio_db');

    if ($conn->connect_error) {
        die("Database connection failed: " . $conn->connect_error);
    }

    // Check username and password
    $stmt = $conn->prepare("SELECT id, password_hash FROM admins WHERE username = ?");
    $stmt->bind_param("s", $u);
    $stmt->execute();
    $stmt->bind_result($id, $hash);

    if ($stmt->fetch() && password_verify($p, $hash)) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = $id;
        header("Location: admin.php");
        exit;
    } else {
        $error = "Login failed. Please try again.";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <link rel="stylesheet" href="css/styles.css">

    <style>
        /* Make all text selectable for copying */
        body, h1, h3, p, label, input, button, section {
            user-select: text;
        }
    </style>
</head>

<body>

<header>
    <h1>Admin Login</h1>
</header>

<main>

    <?php if (!empty($error)): ?>
        <p class="error" style="color:red;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form action="login.php" method="POST" style="max-width:400px; margin:0 auto; text-align:center;">
        <label for="username">Username</label>
        <input id="username" name="username" type="text" required>

        <label for="password">Password</label>
        <input id="password" name="password" type="password" required>

        <button type="submit" style="margin-top:15px;">Login</button>
    </form>

    <section style="margin-top: 35px;">
        <h3>Admin Contact</h3>
        <p>If you need help with this website or have trouble signing in, contact the site administrator:</p>

        <p><strong>Administrator:</strong> Mario Lopez Perez</p>

        <p>
            <strong>Email:</strong>
            <a href="mailto:mario.lopezperez@geaerospace" target="_blank">
                mario.lopezperez@geaerospace.com
            </a>
        </p>

        <p>
            <strong>Phone:</strong> 
            <a href="tel:(781)469-6733" target="blank">
              (781)469-6733
        </p>
    </section>

</main>

</body>
</html>
