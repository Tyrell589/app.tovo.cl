<?php
include('conexion.php');


$cod = $_POST['codigo'];
$codigo = substr($cod,1,-1);

$resultado = mysql_query("SELECT * FROM bebida WHERE beb_codigo = '$codigo' and beb_favorito=1");



if(mysql_num_rows($resultado)>0){
    while($registro2 = mysql_fetch_array($resultado)){
  mysql_query("UPDATE bebida set beb_favorito=0 where  beb_codigo = '$codigo'");
  }
}else{
    mysql_query("UPDATE bebida set beb_favorito=1 where  beb_codigo = '$codigo'");
    
}
?>
