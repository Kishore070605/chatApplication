 <?php
    session_start();
     $conn=mysqli_connect(
        "localhost",
        "root",
        "",
        "chatapp"
    );
            if($_SERVER['REQUEST_METHOD']=="POST")
                {
                $sender=$_SESSION['username'];
                $receiver=$_GET['receiver'];
                $message=$_POST['msg'];
                $date=date("Y-m-d H:i:s");
                $sql="insert into messages(sender,receiver,message,time) values ('$sender','$receiver','$message','$date')";
                $result=mysqli_query($conn,$sql);
                if($result){

                    header("Location: dashboard.php?receiver=$receiver");
                }
            }
            // function $file() : Returntype {
                
            // }
                
?>