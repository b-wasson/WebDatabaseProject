<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration</title>
</head>
<body>

<?php

if (isset($_POST['register'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];
    $retype_password = $_POST['retype_password'];
    $email = $_POST['email'];

    // Check passwords
    if ($password != $retype_password) {

        echo "<h2>Registration Error</h2>";
        echo "<p>Passwords do not match. Please go back and try again.</p>";

    } else {   

        echo "<h2>Registration Successful</h2>";

        echo "<ul>";
        echo "<li><strong>Username:</strong> $username</li>";
        echo "<li><strong>Password:</strong> $password</li>";
        echo "<li><strong>Re-type Password:</strong> $retype_password</li>";
        echo "<li><strong>Email:</strong> $email</li>";
        echo "</ul>";
    }

} else {
    echo "<p>Form has not been submitted.</p>";
}

?>

</body>
</html>
