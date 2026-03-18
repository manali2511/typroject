<?php
session_start();
include "config/db.php";

if(isset($_POST['login']))
{
$email=$_POST['email'];
$password=md5($_POST['password']);

$query="SELECT * FROM users WHERE email='$email' AND password='$password'";
$result=mysqli_query($conn,$query);

if(mysqli_num_rows($result)>0)
{
$user=mysqli_fetch_assoc($result);
$_SESSION['user_id']=$user['id'];
header("Location:index.php");
}
else{
$error="Invalid Email or Password";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login - Donut Shop</title>
<link rel="stylesheet" href="style1.css">
</head>

<body>

<div class="login-container">

<div class="login-box">

<h2>🍩Welcome Back</h2>

<?php if(isset($error)){ ?>
<p class="error"><?php echo $error; ?></p>
<?php } ?>

<form method="POST">

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button name="login">Login</button>

</form>

<p class="register-link">
Don't have an account? <a href="register.php">Register</a>
</p>

</div>

</div>

</body>
</html>