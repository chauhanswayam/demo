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

    $allowed = ['jpg','jpeg','png'];
    $ext = pathinfo($imageName, PATHINFO_EXTENSION);


    $folder = "uploads/".$imageName;

    if(move_uploaded_file($tmpName, $folder))
    {
        $qry = "INSERT INTO db2 (Username, Email, Password, ProfileImage)
                VALUES ('$username', '$email', '$password', '$imageName')";

        $test = mysqli_query($con, $qry);

        if($test)
        {
            header("location:login.php");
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
