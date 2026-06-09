<!DOCTYPE html>
<?php
    session_start();
    if(empty($_SESSION['username'])){
        header("Location: login.php");
    }
?>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
    <div class="row p-0 m-0">
        <div class="col-md-3 bg-dark vh-100 p-0">
            <div class="d-flex justify-content-between p-4 bg-dark">
                <h4 class="text-white"><?php
                    echo $_SESSION['username'];
                ?></h4>
                <form action="logout.php">
            <button class="" >
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box-arrow-right" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0z"/>
                <path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708z"/>
                </svg>
            </button>
</form>
</div>
<div>
    <?php
    $conn=mysqli_connect(
        "localhost",
        "root",
        "",
        "chatapp"
    );
    // if(!$conn){
    //     die("data base not connect");
    // }
    // else{
    //     echo "database connected";
    // }
    // $name=$_POST['username'];
    // $mail=$_POST['email'];
    // $password=$_POST['password'];
    $sql="select * from users";
    $result=mysqli_query($conn,$sql);

   while($data=mysqli_fetch_assoc($result))
   {
         echo "

         <div><h5><a href='dashboard.php?receiver={$data['username']}' class='text-decoration-none text-white'>{$data['username']}</a></h5> </div>";
    }
 ?> 
 
</div>
        </div>
        <div class="col-md-9 bg-dark vh-100 p-0 position-relative">
            <div class="bg-dark p-4 text-white">
               <h4>
                <?= 
                $_GET['receiver'] ?? "guest"
                ?>
                </h4>
            </div>
            <div class="overflow-auto" style="height:590px;" id="box">
                <?php
                        $sender=$_SESSION['username'];
                        $receiver=$_GET['receiver'];
                        $sql="select * from messages where (sender='$sender' and receiver='$receiver') or (sender='$receiver' and receiver='$sender')";
                        $result=mysqli_query($conn,$sql);
                        while($data=mysqli_fetch_assoc($result)){
                            $time = date("H:i", strtotime($data['time']));
                            if($data['sender']==$_SESSION['username']){
                                echo "<div class='d-flex justify-content-end'>
                                <div class='card bg-secondary text-white'>
                                <div class='card-body'>
                                <h4>".$data['message']."</h4> 
                                <small>".$time."</small> 

                                </div>    
                                 </div>
                                </div>"; 
                            }else{
                                echo"<div class='d-flex justify-content-start'>
                                <div class='card bg-secondary text-white'>
                                <div class='card-body'>
                                <h4>".$data['message']."</h4> 
                                <small>".$time."</small> 

                                </div>
                                </div>
                                </div>";    
                            }
                        }
                ?>

            </div>


            <script> 
                const box=document.getElementById("box");
                box.scrollTop=box.scrollHeight;

                // function openFilePicker() {
                //     const input = document.createElement("input");
                //     input.type = "file";

                //     input.onchange = function () {
                //         const file = input.files[0];

                //         if (file) {
                //             console.log("file name:", file.name);
                //             console.log("file size:", file.size);
                //             console.log("file type:", file.type);
                //         }
                //     };

                // input.click();
                //  }

            </script>


            <form action="sendMessage.php?receiver=<?= $_GET['receiver'] ?? "" ?>"  method="post" class="position-absolute bottom-0 end-0 start-0 p-2 d-flex bg-secondary-transparent text-white">
                    
                    <button onclick="openFilePicker()">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus" viewBox="0 0 16 16">
                        <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/> 
                     </svg>
                    </button>
                    <input type="text" class="form-control" name="msg">
                    
                    <button class="btn btn-success">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-send" viewBox="0 0 16 16">
  <path d="M15.854.146a.5.5 0 0 1 .11.54l-5.819 14.547a.75.75 0 0 1-1.329.124l-3.178-4.995L.643 7.184a.75.75 0 0 1 .124-1.33L15.314.037a.5.5 0 0 1 .54.11ZM6.636 10.07l2.761 4.338L14.13 2.576zm6.787-8.201L1.591 6.602l4.339 2.76z"/>
</svg>
                    </button>

                </form>
           

        </div>


    </div>
    
</body> 
</html>