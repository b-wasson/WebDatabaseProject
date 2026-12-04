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

    // Check passwords if they match
    if ($password != $retype_password) {

        // Prints Error
        echo "<h2>Registration Error</h2>";
        echo "<p>Passwords do not match. Please try again.</p>";

    } else {

        // Connects to database
        $conn = mysqli_connect("localhost", "root", "", "storedb");

        // Does not Connect
        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // Inserts Data into customer table
        $sql = "INSERT INTO customer (Name, Email, Password)
                VALUES ('$username', '$email', '$password')";

        if (mysqli_query($conn, $sql)) {

            echo "<h2>Registration Successful</h2>";

            echo "<ul>";
            $result = mysqli_query(
                $conn,
                    "SELECT CustomerId FROM customer WHERE Email='$email'"
                );

            $row = mysqli_fetch_assoc($result);
            $customerID = $row['CustomerId'];
            echo "<li><strong>Username:</strong> $username</li>";
            echo "<li><strong>Password:</strong> $password</li>";
            echo "<li><strong>Re-type Password:</strong> $retype_password</li>";
            echo "<li><strong>Email:</strong> $email</li>";
            echo "</ul>";

        } else {

            echo "<h2>Database Error</h2>";
            echo "<p>" . mysqli_error($conn) . "</p>";
        }

        mysqli_close($conn);
    }

} else {

    echo "<p>Form has not been submitted.</p>";
}

?>

</body>
</html>
