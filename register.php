<?php

$host = "localhost";
$user = "root";
$pass = "";
$dbName = "storedb";

$conn = new mysqli($host, $user, $pass, $dbName);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

if(isset($_POST["register"])) {

    $username = $_POST["username"];
    $password = $_POST["password"];
    $retype = $_POST["retype_password"];

    $orderID = $_POST["order_id"];
    $address = $_POST["address"];
    $country = $_POST["country"];
    $continent = $_POST["continent"];
    $email = $_POST["email"];

    if($password != $retype) {
        die("Passwords do not match.");
    }

    $sql = "INSERT INTO customer
            (Username, Password, OrderId, Address, Country, Continent, Email)
            VALUES
            ('$username',
             '$password',
             '$orderID',
             '$address',
             '$country',
             '$continent',
             '$email')";

    if($conn->query($sql)) {
        echo "<h2>Registration Successful!</h2>";
    }
    else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();

?>
