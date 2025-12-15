<?php
session_start();

if(!isset($_SESSION['username'])){
    header("location:login.php");
    exit();
}

$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html>
<body>

<h1>Welcome, <?php echo $username; ?>!</h1>

</body>
</html>



<button><a href="Signup.php">Logout</a></button>