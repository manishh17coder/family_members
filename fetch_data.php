<?php
include("config.php");
$qry=mysqli_query("SELECT * FROM relatives");
while($row=mysqli_fetch_array($qry))
    {
        echo $row['r_name']."</br>";
        echo $row['r_cont']."/br";
        echo $row['r_email']."/br";
        echo $row['r_birthday']."/br";
        echo $row['r_blood']."/br";
        echo $row['r_address']."/br";
        echo $row['r_occupation']."/br";
    }
?>