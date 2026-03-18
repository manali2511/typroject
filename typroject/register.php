<?php
include "config/db.php";

if(isset($_POST['register']))
{
$username=$_POST['username'];
$email=$_POST['email'];
$password=md5($_POST['password']);

$query="INSERT INTO users(username,email,password)
VALUES('$username','$email','$password')";

mysqli_query($conn,$query);

$msg="Registration Successful! Please login.";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register - Donut Shop</title>
<link rel="stylesheet" href="style1.css">
</head>

<body>

<div class="login-container">

<div class="login-box">

<h2>🍩Create Account</h2>

<?php if(isset($error)){ ?>
<p class="error"><?php echo $error; ?></p>
<?php } ?>

<?php if(isset($msg)){ ?>
<p class="success"><?php echo $msg; ?></p>
<?php } ?>

<form method="POST">

<input type="text" name="username" placeholder="Username" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button name="register">Register</button>

</form>

<p class="register-link">
Already have an account? <a href="login.php">Login</a>
</p>

</div>

</div>

</body>
</html>