<?php
 //include function page
 include_once('libr/functions/userFunction.php');

 if(isset($_POST['btnLogin'])){
    $result = Authentication($_POST['userName'],$_POST['userPass']);
    echo($result);
 }

?>
 




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"> 
    <meta name="viewport" conten  t="width=device-width, initial-scale=1.0">
    <title>UMS</title>
    <!--Link Bootstrap --> 
    <link rel="stylesheet" href="CSS/bootstrap/CSS/bootstrap.min.css">
</head>
<body style="background-image:url('images/background.jpg')">

<br> <br>

<div class="container" style="margin: top 80px; ">
<div class="row">
    <div class="col-md-6">
        <div class="card"  style="background-color:rgba(0, 0, 0, 0.4); ">
            <div class="card-header" style="color:white">
                Loging Section
            </div>
            <div class ="card-body">
                <form action ="" method ="post">
                    <div class ="form-group mt-3">
                        <label style="color:white" for=""> Enter Your  User Name </label>
                        <input type="text" name="userName" id="userName" class="form-control">
                    </div>
            
             <div class ="form-group mt-3">
               <label style="color:white" for=""> Enter Your Password</label>
               <input type="password" name="userPass" id="userPass" class="form-control">
             </div>

             <div class ="form-group mt-3">
               <input type="submit" value="login" name="btnLogin"class="btn btn-outline-warning btn-sm">  
            </div>

</form>    
  </div>
 </div>
</div>

   

<div class="col-md-6"> 
    <div class="card" style="background-color:rgba(0, 0, 0, 0.4);">
        <div class="card-header" style="color:white">
            Registration Section
</div>
        
        <div class="card-body">
            <form action="libr/route/user/registration.php" method="post">
            <div class ="form-group mt-3">
                        <label style="color:white"  for=""> Enter Your Name </label>
                        <input type="text" name="userName" id="userName" class="form-control">
                    </div>
                   
                    <div class ="form-group mt-3">
                        <label style="color:white" for=""> Enter Your Email </label>
                        <input type="text" name="userEmail" id="userEmail" class="form-control">
                    </div>

                    <div class ="form-group mt-3">
                        <label  style="color:white" for=""> Enter Your Password </label>
                        <input type="password" name="userPass" id="userPass" class="form-control">
                    </div>

                    <div class ="form-group mt-3">
                        <label style="color:white"for=""> Enter Your Phone </label>
                        <input type="text" name="userPhone" id="userPhone" class="form-control">
                    </div>

                    <div class ="form-group mt-3">
                        <label style="color:white" for=""> Enter Your NIC </label>
                        <input type="text" name="userNic" id="userNic" class="form-control">
                    </div>

                     <div class ="form-group mt-3">
               <input type="submit" name="btnSave" id="btnSave" value="Register"class="btn btn-outline-success btn-sm">
               <input type="reset" value="Clear" class="btn btn-outline-danger btn-sm" > 
</div>

</form>
    </div>
</div>

</div></div>   
</body>
</html>