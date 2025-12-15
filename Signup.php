<?php
$con = mysqli_connect('localhost','root','','db1');

if(isset($_POST['click']))
{
    $username = $_POST['name'];
    $email    = $_POST['email'];
    $password = $_POST['pass'];

    $imageName = $_FILES['profile']['name'];
    $tmpName   = $_FILES['profile']['tmp_name'];

    $password = password_hash($_POST['pass'], PASSWORD_DEFAULT);


    $folder = "uploads/".$imageName;

    if(move_uploaded_file($tmpName, $folder))
    {
        $qry = "INSERT INTO db2 (Username, Email, Password, profile_image)
                VALUES ('$username', '$email', '$password', '$imageName')";

        if(mysqli_query($con, $qry))
        {
            header("location:login.php");
            exit();
        }
        else
        {
            echo "Database error";
        }
    }
    else
    {
        echo "Image upload failed";
    }
}
?>

<form action="" method="POST" enctype="multipart/form-data">
    Username: <input type="text" name="name"><br><br>
    Email: <input type="email" name="email"><br><br>
    Password: <input type="password" name="pass"><br><br>
    Profile Image: <input type="file" name="profile"><br><br>
    <button type="submit" name="click">Submit</button>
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
<h1><a href="login.php">Already have an account?</a></h1>