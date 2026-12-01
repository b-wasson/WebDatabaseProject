<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Lookup</title>
</head>
<body>

  <?php
$host = "localhost";
$user = "root";
$pass = "";
$dbName = "storedb";

$conn = new mysqli($host, $user, $pass, $dbName);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>

<h1>Order Lookup</h1>

<?php

if(isset($_GET["orderID"])) {

    $id = $_GET["orderID"];

    $sql = "SELECT * FROM orders WHERE OrderId='$id'";

    $result = $conn->query($sql);

    if($result && $result->num_rows > 0) {

        echo "<table border='1'>";
        echo "<tr>";
        echo "<th>Order ID</th>";
        echo "<th>Customer ID</th>";
        echo "<th>Order Date</th>";
        echo "</tr>";

        while($row = $result->fetch_assoc()) {

            echo "<tr>";
            echo "<td>".$row["OrderId"]."</td>";
            echo "<td>".$row["CustomerId"]."</td>";
            echo "<td>".$row["OrderDate"]."</td>";
            echo "</tr>";
        }

        echo "</table>";
    }
    else {
        echo "<p>No order found.</p>";
    }
}
else {
?>

<form action="orders.php" method="GET">

    <label for="orderID">Select Order:</label>

    <select name="orderID" id="orderID">

    <?php

    $result = $conn->query(
        "SELECT OrderId FROM orders ORDER BY OrderId"
    );

    while($row = $result->fetch_assoc()) {

        $id = $row["OrderId"];

        echo "<option value='$id'>$id</option>";
    }

    ?>

    </select>

    <input type="submit" value="Get Details">

</form>

<?php
}

$conn->close();
?>

</body>
</html>
