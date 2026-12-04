
<!DOCTYPE html>
<html lang ="en"> 
    <head>
        <link rel="stylesheet" href="style.css">
        <meta charset="UTF-8">
        <title> Groups 13 Store - Order Lookups </title>
    </head> 
        
    <body style="background-color: black;">
        <h1 style="color: navy;">Look Up Orders !!!</h1>
        <?php
            $host = "localhost";
            $user = "root";
            $pass = "";
            $dbName = "StoreDB";

            $conn = new mysqli( $host, $user, $pass, $dbName );
            if($conn->connect_errno > 0) {
                die( "Unable to access DBMS and/or DB.<br />" );
            }

            if( isset ( $_GET["orderID"])) { 
                $id = $_GET["orderID"];
                $sql = "SELECT * FROM Orders WHERE OrderId = '$id';";
            

            if( !$result = $conn->query($sql) ) {
                die( "Unable to process your SQL command.<br />" );
            }

            echo "<table><tr><th>Order ID</th><th>Customer ID</th><th>Order Date</th></tr>"; 
        
            while($row = $result->fetch_assoc()) {
                $id = $row["OrderId"];
                $customer = $row["CustomerId"];
                $date = $row["OrderDate"];

                echo "<tr><td>$id</td><td>$customer</td><td>$date</td></tr>";
            }

            echo "</table>";
          }  else{
        ?>
            <h1 style="color: navy;">Please select your order ID from the drop-down list below:</h1> 
            <form action="page4.php" method="GET">
            <select name="orderID" id="orderID" tabindex="1" autofocus="autofocus"> 
            <option value=""></option>
        <?php
            $formSQL = "SELECT OrderId FROM Orders ORDER BY OrderId;"; 
            
            if( !$result = $conn->query($formSQL) ) {
                die( "Unable to process your SQL command.<br />" );
            }
            while($row = $result->fetch_assoc()) {
                $id = $row["OrderId"]; 
        
                echo "<option value=\"$id\">$id</option>"; 
            }
        ?>
            </select>
            <input type="submit" tabindex="2" value="Get Details" />
            </form>
        <?php
            }
            $result->free();
            $conn->close();
        ?>     
    </body>

</html>
