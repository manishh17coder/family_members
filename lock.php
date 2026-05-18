<?php
session_start();
if(!isset($_SESSION['login']))
    {
        header("location:login.php");
    }
    include('config.php');
    $user_check=$_SESSION['login'];
    $ses_sql=mysqli_query($con,"SELECT * FROM relatives WHERE  r_cont='$user_check'");
    $row=mysqli_fetch_array($ses_sql);
    if($row)
    { 
    echo "WELCOME " . $data = $row['r_name'];
    }
    else
    {
        echo"not found";
    }
?>
