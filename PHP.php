<?php
$mysqli = new Mysqli("localhost", "root", "root", "base");
if($_POST)
{
$result = $mysqli-> query ("INSERT INTO   base   (pseudo, mdp, mail) VALUES ('$_POST[pseudo]' ,  
'$_POST[mdp]' , '$_POST[mdp]')");

}
header("Location: Conexion.html");
exit();
?>

