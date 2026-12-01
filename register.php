<?php

$conn = new mysqli("localhost", "root", "", "storedb");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST["register"])) {

    $name = $_POST["username"];
    $email = $_POST["email"];

    $sql = "INSERT INTO customer (Name, Email)
            VALUES ('$name', '$email')";

    if ($conn->query($sql) === TRUE) {
        echo "<h2>Registration successful!</h2>";
    } else {
        echo "<h2>Error: " . $conn->error . "</h2>";
    }
}

$conn->close();

?>

$conn->close();

?>
