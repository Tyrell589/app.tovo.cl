<?php
include('../Connections/conexion.php');




$sqli = "SELECT * FROM ordenproducto where orp_eliminadoporusuario=0 and ordenproducto.orp_estado=0 and ordenproducto.orp_sonido=1 and beb_codigo!=''";
$resulti = mysqli_query($con,$sqli) or die(mysqli_error($con));
$num_rowsi = mysqli_num_rows($resulti);


if ( $num_rowsi>0)
{
//SOLO EMITIRA SONIDO UNA SOLA VEZ 
$sql = "UPDATE ordenproducto set orp_sonido=0 where orp_sonido=1 and  beb_codigo!=''";
$result = mysqli_query($con,$sql) or die(mysqli_error($con));
//$num_rows = mysqli_num_rows($result);


echo "<script type='text/javascript'>

function onclick(){

}
window.onload = function(){
  document.getElementById('presionar').click();
}</script><input type='button' value='PLAY' onclick='play()' hidden='true'  id='presionar'>
<div class='toast '   ><p>Se adicionaron nuevos productos.</p></div>
 <audio  id='clicked' autoplay hidden='true'>
<source src='sounds/ding_dong.mp3' type='audio/ogg'>
</audio>";exit;
} else {

} 	
?>