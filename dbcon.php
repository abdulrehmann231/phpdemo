
<?php
try{
  $server = "mysql:host=localhost;dbname=lab8";
  $user="root";
  $pass="";
  $pdo = new PDO($server,$user,$pass);
  $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
  echo "connected successfully";

}
catch(PDO_EXCEPTION $ex) {
    echo "error". $ex.getMessage();


}
?>