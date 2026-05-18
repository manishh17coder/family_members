<?php
session_start();
include('config.php');
if(isset($_SESSION['login']))
    {
    header("location:home.php");
    }
    if($_SERVER['REQUEST_METHOD']=='POST')
        {
            $mycontact=$_POST['contact'];
            $mypassword=md5($_POST['password']);
            $sql="SELECT r_id FROM relatives WHERE r_cont='$mycontact' AND r_pass='$mypassword'";
            $result=mysqli_query($con,$sql);
            $row=mysqli_fetch_array($result);
            $count=mysqli_num_rows($result);
            if($count==1){
                $_SESSION["login"]=$mycontact;
                header("location:home.php");
            }else{
                echo"invalid";
            }
        }
?>
<html>
    <head></head>
    <body>
        <form action="" method="post">
            <input type="text" name="contact" id="contact"
            placeholder="contact"></br>
            <input type="password" name="password" id="password"
            placeholder="password"></br>
            <button type="login">login</button></br>
            if dosen't have account </br>
            <button><a href="registration.php">register here</a></button> 
</form>
</body>
    </html>