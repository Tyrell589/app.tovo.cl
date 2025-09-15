<?php

if (isset($_POST['codigo'])){
include('../php/conexion.php');


$cod = $_POST['codigo'];
$codigo = substr($cod,1,-1);
$session_id = $_POST['session_id'];
$view = $_POST['view'];
$resultado = mysql_query("SELECT * FROM ordenproductomenu WHERE ordenproductomenu.cup_codigo='$codigo' and ordenproductomenu.opm_session_id='$session_id'");




if(mysql_num_rows($resultado)>0){
    while($registro2 = mysql_fetch_array($resultado)){
  mysql_query("UPDATE  ordenproductomenu SET cup_codigo=NULL WHERE ordenproductomenu.cup_codigo='$codigo' and ordenproductomenu.opm_session_id='$session_id'");
  
  }
}else{

    
}
}
?>