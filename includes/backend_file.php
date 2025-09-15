<?php
include('../Connections/conexion.php');

$sqlis = "SELECT var_menusonido FROM variable where var_codigo=1 and var_menusonido=1";
$resultis = mysqli_query($con,$sqlis) or die(mysqli_error($con));
$num_rowsis = mysqli_num_rows($resultis);


$sqli = "SELECT * FROM orden where ord_delivery=1 and ord_deliverymenuonline=1 and ord_estado=0 and ord_estadodelivery=5 or ord_mostrador=1 and ord_mostradormenuonline=1 and ord_estado=0 and ord_estadomostrador=5";
$resulti = mysqli_query($con,$sqli) or die(mysqli_error($con));
$num_rowsi = mysqli_num_rows($resulti);


if ($num_rowsis>0 && $num_rowsi>0)
{
$sql = "SELECT * FROM orden where ord_delivery=1 and ord_deliverymenuonline=1 and ord_estado=0 and ord_estadodelivery=5 or ord_mostrador=1 and ord_mostradormenuonline=1 and ord_estado=0 and ord_estadomostrador=5";
$result = mysqli_query($con,$sql) or die(mysqli_error($con));
$num_rows = mysqli_num_rows($result);

echo "<script type='text/javascript'>

function onclick(){

}
window.onload = function(){
  document.getElementById('presionar').click();
}</script><input type='button' value='PLAY' onclick='play()' hidden='true'  id='presionar'>
 <audio  id='clicked' autoplay hidden='true'>
<source src='sounds/ding_dong.mp3' type='audio/ogg'>
</audio>";exit;
} else {

} 	
?>