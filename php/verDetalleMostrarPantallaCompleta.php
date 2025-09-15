<?php
include('conexion.php');


$cod = $_POST['codigo'];
$codigo = substr($cod,1,-1);

$resultado = mysql_query("SELECT * FROM variable WHERE var_codigo = '$codigo'  and  var_listatablaprodcocina=1");




if(mysql_num_rows($resultado)>0){
    while($registro2 = mysql_fetch_array($resultado)){
  mysql_query("UPDATE variable set var_listatablaprodcocina=0 where   var_codigo = '$codigo'");
  }
}else{
    mysql_query("UPDATE variable set var_listatablaprodcocina=1 where   var_codigo = '$codigo'");
    
}
?>

