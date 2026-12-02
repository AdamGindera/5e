<?php
$link=new mysqli ("localhost", "root", "", "w3schools");

$sql = "SELECT ProductID, ProductName, Price
FROM products";
$result = $link->query($sql);
$products = $result->fetch_all(1);

$sql = "SELECT ProductID, ProductName, Price
FROM products
WHERE price BETWEEN 10 AND 100";
$result = $link->query($sql);
$products_10_100 = $result->fetch_all(1);

$id_g = $_GET['product_id'] ?? NULL;
$name_g = $_GET['pruduct_name'] ?? NULL;
$price_g = $_GET['price'] ?? NULL;

if ($id_g){
    $sql = "SELECT ProductID, OrderDate, Quantity
        FROM order_details INNER JOIN orders ON order_details.OrderID=orders.OrderID
        WHERE ProductID = $id_g";
    $result = $link->query($sql);
    $orders = $result->fetch_all(1);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <aside>
        <ul>
            <!-- <li>
        <a href='?product_id={ProductID}&pruduct_name={ProductName}&price={Price}'>{ProductName} {Price}</a></li> -->
        <?php
        foreach ($products as $product){
        echo "<li>
        <a href='?product_id={$product['ProductID']}&pruduct_name={$product['ProductName']}&price={$product['Price']}'>{$product['ProductName']} {$product['Price']}</a></li>";
        }
        ?>
        </ul>
    </aside>

    <main>
        <!-- SELECT ProductID, OrderDate, Quantity -->
        <!-- <div class="data">
            <h4>Data:{OrderDate}</h4>
            <h4>Ilość:{Quantity}</h4>
        </div> -->
        <?php
        if ($id_g){
            echo"
            <div class='data'>
            <h4>Nazwa:$name_g </h4>
            <h4>Cena:$price_g </h4>
            </div>";
        foreach ($orders as $order){
            echo "
            <div class='data'>
            <h4>Data:{$order['OrderDate']}</h4>
            <h4>Ilość:{$order['Quantity']}</h4>
            </div>";
        }}
        ?>
    </main>

</body>
</html>