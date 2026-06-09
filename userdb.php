<?php
    $conn=mysqli_connect(
        "localhost",
        "root",
        "",
        "chatapp"
    );
    if(!$conn){
        die("data base not connect");
    }
    else{
        echo "database connected";
    }
    $name=$_POST['username'];
    $mail=$_POST['email'];
    $password=$_POST['password'];
    $sql="insert into users(username,email,password) values('$name','$mail','$password')";
    $result=mysqli_query($conn,$sql);
   if($result)
   {
         header("location: login.php");
    }
 ?> 
 
