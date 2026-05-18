<!doctype html>
<html>
    <head></head>
    <body background="">
        <center>
            <form id="reg" action="insert.php" method="post">
                <h1>Registration Form</h1>
                <hr><p><i> fill details</i></p></hr>
                <input type="text" name="name" id="name"
                value="" placeholder="enter name"></br>
                <input type="text" name="contact" id="contact"
                value="" placeholder="enter contact"></br>
                <input type="text" name="email" id="email"
                value="" placeholder="enter email"></br>
                <input type="date" name="birthday" id="birthday"
                value="" placeholder="enter birthday"></br>
                <input type="text" name="bloodgroup" id="bloodgroup"
                value="" placeholder="enter blood group"></br>
                <input type="text" name="address" id="address"
                value="" placeholder="enter address"></br>
                <input type="text" name="occupation" id="occupation"
                value="" placeholder="enter occupation"></br>
                <input type="password" name="password" id="password"
                value="" placeholder="enter password"></br>
                <button type="submit">submit</button>
                <input type="reset" name="reset" value="refresh"></br>
                if already have an account 
                <button><a href="login.php">login here</a></button> 
            </form>
        </center>
    </body>
</html>