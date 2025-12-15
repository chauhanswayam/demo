<?php
session_start();

$con = mysqli_connect('localhost','root','','db1');

if(isset($_POST['onclick']))
{
    $email = $_POST['email'];
    $password = $_POST['password'];

$qry = "INSERT INTO `tb1` (`email` , `password`) VALUES ('$email' , '$password')";
$test = mysqli_query($con , $qry);


if($test)
{
    $_SESSION['username'] = $email;
    header("location:Welcome.php");
    exit();
}
else
{
    echo "error";
}
}

?>

<form action="" method="POST">
    Email: <input type="text" name= "email"><br><br>
    Password: <input type="text" name= "password"><br><br>
    <button type="submit" name="onclick">Login</button>
</form>

<style>
    <style>
    body {
        font-family: Arial, sans-seri   
        background: #ffffffff;
        padding: 30px;
    }

    form {
        background: grey;
        width: 280px;
        padding: 15px;
        margin: auto;
        border-radius: 5px;
        box-shadow: 0 0 5px rgba(0,0,0,0.2);
    }

    input {
        width: 100%;
        padding: 5px;
        margin-top: 5px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 3px;
    }

    button {
        width: 100%;
        padding: 8px;
        background: #010c13ff;
        color: white;
        border: none;
        border-radius: 3px;
        cursor: pointer;
    }

    h1 {
        color: #333;
        text-align: center;
        background: grey;
    }


    button:hover {
        background: #000000ff;
    }
</style>

<h1><a href="Signup.php">Create Account</a></h1>