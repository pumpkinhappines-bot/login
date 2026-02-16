<?php 
error_reporting(0);
if($_POST['btn']){
$Emai = "user@gmail.com";
$password = "user123";
$em = $_POST['Email'];
$pw = $_POST['pass'];

if($em == ""){
  echo " digita tu email";
}
elseif($pw == ""){
 echo " digita tu password";
}
else{
 
   if($Emai == $em && $password == $pw){
      echo "Bienvenido ".$em;
   }
   else{
     echo "no eres usuario";
   }

}





}




?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
</head>
<body>
    <form action="<?php $_SERVER['PHP_SELF']; ?>" method="post">
        <input type="text" name="Email" placeholder="Email"/>
        <input type="password" name="pass" placeholder="Password">
        <input type="submit" value="ingresar" name="btn">
    </form>
</body>
</html>