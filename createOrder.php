<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create New Order</title>
</head>
<body>

<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "storedb"
);

// Connection Failed
if (!$conn)
{
    die("Connection failed: " . mysqli_connect_error());
}

$customerID = $_POST['customerID'];
$itemID = $_POST['itemID'];
$quantity = $_POST['quantity'];

$date = date("Y-m-d H:i:s");

// Create order 
$sql = "INSERT INTO orders
        (CustomerId, OrderDate)
        VALUES
        ('$customerID', '$date')";

mysqli_query($conn, $sql);

// Creates new orderID
$orderID = mysqli_insert_id($conn);

// Use Insert to add more items (into table)
$sql = "INSERT INTO orderitems
        (OrderId, ItemId, Quantity)
        VALUES
        ('$orderID', '$itemID', '$quantity')";

mysqli_query($conn, $sql);

echo "Order created successfully.<br>";
echo "Order ID: " . $orderID;

mysqli_close($conn);

?>

</body>
</html>
