<?php
session_start();
include "config/db.php";

$user_id=$_SESSION['user_id'];

$query="SELECT products.name,products.price
FROM cart
JOIN products ON cart.product_id=products.id
WHERE cart.user_id='$user_id'";

$result=mysqli_query($conn,$query);

?>

<h2>Your Cart</h2>

<?php

$total=0;

while($row=mysqli_fetch_assoc($result))
{

echo $row['name']." - ₹".$row['price']."<br>";

$total+=$row['price'];

}

echo "<h3>Total: ₹".$total."</h3>";

?>