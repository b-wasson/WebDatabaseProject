<?php

$conn = new mysqli("localhost", "root", "", "storedb");

if($conn->connect_error)
{
    die("Connection failed");
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Lookup</title>
</head>
<body>

<h1>Order Lookup</h1>

<form method="GET">
    Order ID:
    <input type="number" name="orderID">
    <input type="submit" value="Search">
</form>

<?php

if(isset($_GET["orderID"]))
{
    $orderID = $_GET["orderID"];

    $sql = "SELECT * FROM orders WHERE OrderId = $orderID";

    $result = $conn->query($sql);

    if($result && $result->num_rows > 0)
    {
        echo "<table border='1'>";
        echo "<tr>
                <th>Order ID</th>
                <th>Customer ID</th>
                <th>Order Date</th>
              </tr>";

        while($row = $result->fetch_assoc())
        {
            echo "<tr>";
            echo "<td>".$row["OrderId"]."</td>";
            echo "<td>".$row["CustomerId"]."</td>";
            echo "<td>".$row["OrderDate"]."</td>";
            echo "</tr>";
        }

        echo "</table>";
    }
    else
    {
        echo "No order found.";
    }
}

$conn->close();

?>

</body>
</html>
