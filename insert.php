<?php
include("config.php");
if($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $a=$_POST['name'];
        $b=$_POST['contact'];
        $c=$_POST['email'];
        $d=$_POST['birthday'];
        $e=$_POST['bloodgroup'];
        $f=$_POST['address'];
        $g=$_POST['occupation'];
        $h=md5($_POST['password']);
        $qry=mysqli_query($con,"INSERT INTO family.relatives(r_name,r_cont,r_email,r_birthday,r_blood,r_address,r_occupation,r_pass) 
        VALUES ('$a','$b','$c','$d','$e','$f','$g','$h')");
        if($qry==true)
        {
            echo "inserted";
        }
        else
        {
            echo "not ";
        }
    }
?>