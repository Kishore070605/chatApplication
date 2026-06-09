<!DOCTYPE html>
<?php
    session_start();
?>
<html lang="en">

<head> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login page</title>
</head>

<body class="vh-100 d-flex justify-content-center align-items-center">
    <div class="card">


        <form method="post" action="" class="card-body">
            <h3>login</h3>
            <p><?= $_GET['msg'] ?? "" ?></p>
            <div>

                <div>
                    <span class="d-block p-2 text-bg-white">
                         <label  class="text-primary fs-4">Username</label>
                        <input type="text" placeholder="enter your username" required name="username"></span>



                </div>

                <div>
                    <span class="d-block p-2 text-bg-white">
                        <label class="text-primary fs-4"> Password </label>
                        <input type="password" placeholder="Enter your password" required name="password"></span>
                </div>
                <div>
                    <div class="d-flex justify-content-end "> <button type="submit" style="border-radius: 100px;">login</button></div>
                </div>

        </form>

    </div>
    <?php
        if($_SERVER["REQUEST_METHOD"]=="POST")
        {
            $conn=mysqli_connect(
            "localhost",
            "root",
            "",
            "chatapp"
            );
            if(!$conn){
                die("data base not connect");
            }
            $username=$_POST['username'];
            $password=$_POST['password'];
            $sql="select * from users where username='$username' and password='$password'";
            $result=mysqli_query($conn,$sql);
            if(mysqli_num_rows($result)>0){
                
                $_SESSION["username"]= $username;
                header("Location: dashboard.php?receiver=$username");
            }else{
                header("Location: login.php?msg=invalid username or password");
            }
        }
    ?>



</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"></script>

</html>