<?php
include('conexion.php');


$cod = $_POST['codigo'];
$codigo = substr($cod,1,-1);

$resultado = mysql_query("SELECT * FROM tipopago WHERE tpa_codigo = '$codigo'  and tpa_estadodelivery=1 and tpa_delivery=0 and tpa_codigo!=0");


if(mysql_num_rows($resultado)>0){
    while($registro2 = mysql_fetch_array($resultado)){
  mysql_query("UPDATE tipopago set tpa_estadodelivery=0 where  tpa_codigo = '$codigo'");
  }
}else{
    mysql_query("UPDATE tipopago set tpa_estadodelivery=1 where  tpa_codigo = '$codigo'");
    
}
?>

