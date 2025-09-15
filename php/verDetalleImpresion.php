<?php
include('conexion.php');


$cod = $_POST['codigo'];
$codigo = substr($cod,1,-1);

$resultado = mysql_query("SELECT * FROM ordenproducto WHERE orp_codigo = '$codigo'  and orp_impresion=1");


if(mysql_num_rows($resultado)>0){
    while($registro2 = mysql_fetch_array($resultado)){
  mysql_query("UPDATE ordenproducto set orp_impresion=0 where  orp_codigo = '$codigo'");
  }
}else{
    mysql_query("UPDATE ordenproducto set orp_impresion=1 where  orp_codigo = '$codigo'");
    
}
?>

