<?php
include('conexion.php');


$cod = $_POST['codigo'];
$codigo = substr($cod,1,-1);

$resultado = mysql_query("SELECT * FROM cupon WHERE cup_codigo = '$codigo'  and cup_estado=1");


if(mysql_num_rows($resultado)>0){
    while($registro2 = mysql_fetch_array($resultado)){
  mysql_query("UPDATE cupon set cup_estado=0 where  cup_codigo = '$codigo'");
  }
}else{
    mysql_query("UPDATE cupon set cup_estado=1 where  cup_codigo = '$codigo'");
    
}
?>

