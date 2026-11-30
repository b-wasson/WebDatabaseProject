<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Registration Form for Website</title>
</head>
<body>
<!-- PHP File for Form Submission -->
<!-- Basic Structure -->
<?php

if (isset($_POST['register'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];
    $retype_password = $_POST['retype_password'];
  } else {
    echo "<p>Form has not been submitted to the database.</p>";
}

?>

</body>
</html>
