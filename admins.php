<?php
// Choose whatever password you want to use to log in:
$plainPassword = "Admin123";

$hash = password_hash($plainPassword, PASSWORD_DEFAULT);

echo "Username: admin<br>";
echo "Password: " . $plainPassword . "<br><br>";
echo "Use this hash in the admins table:<br>";
echo $hash;
