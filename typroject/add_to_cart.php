<?php
session_start();
include "config/db.php";

$product_id=$_GET['id'];
$user_id=$_SESSION['user_id'];

$query="INSERT INTO cart(product_id,user_id)
VALUES('$product_id','$user_id')";

mysqli_query($conn,$query);

header("Location:cart.php");

?>