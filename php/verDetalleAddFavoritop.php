<?php
include('conexion.php');


$cod = $_POST['codigo'];
$codigo = substr($cod,1,-1);

$resultado = mysql_query("SELECT * FROM plato WHERE pla_codigo = '$codigo' and pla_favorito=1");



if(mysql_num_rows($resultado)>0){
    while($registro2 = mysql_fetch_array($resultado)){
  mysql_query("UPDATE plato set pla_favorito=0 where  pla_codigo = '$codigo'");
  }
}else{
    mysql_query("UPDATE plato set pla_favorito=1 where  pla_codigo = '$codigo'");
    
}
?>
