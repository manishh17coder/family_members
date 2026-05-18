<?php
include("lock.php");
?>
<html>
    <head>
        <title>
            <?php
            echo "WELCOME " . $data = $row['r_name'];
            ?>
</title>
</head>
<h1>welcome home</h1>
<button><a href="logout.php">logout</a></button>

    <form action="" method="POST">
    search by user value:<br>
    <input type="text" name="searchname"
    placeholder="name"></br>
    <input type="submit" name="search"
    value="search">
</form>


<?php
require_once("config.php");
if($_SERVER["REQUEST_METHOD"]=="POST")
    {
        $search=$_POST["searchname"];
        $qry=mysqli_query($con,"SELECT * FROM relatives WHERE r_name
        LIKE '%$search%' OR r_cont LIKE'$search'");
        while($row = mysqli_fetch_array($qry))
            {
                echo $row['r_name']."</br>";
                echo $row['r_cont']."</br>";
                echo $row['r_email']."</br>";
                echo $row['r_birthday']."</br>";
                echo $row['r_blood']."</br>";
                echo $row['r_address']."</br>";
                echo $row['r_occupation']."</br>";
            }
    }
?>
</html>