<?php
// Define a password to be hashed
$password = 'Godisgr8!';

// Hash the password using the default algorithm (BCRYPT)
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Display the hashed password on the browser
echo "Hashed Password: " . $hashed_password;
?>