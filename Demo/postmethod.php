<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <title> Document</title>
    <form method = "post" action="insert.php"> 
        <p>Username:<input type="text" name="user"></p>
        <p>Password:<input type="password" name="pass"></p>
        <p><input type="submit" value="login" name="sub"></p>
    </form>

</body>
</html>
<?php
//get md post method: we use the method to get user input using html forms 
// yntax : $_GET['variable name']; & _POST['VARIABLE NAME ']
if(isset($_POST["sub"])){
$username=$_POST['user']; print"Hi $username<br";
$password =$_POST['pass']; print  "pass:".password_hash($password,PASSWORD_DEFAULT);
}
?>