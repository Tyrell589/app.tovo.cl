<?php

if (isset($_POST['codigo'])){
include('../php/conexion.php');


$cod = $_POST['codigo'];
$codigo = substr($cod,1,-1);
$session_id = $_POST['session_id'];
//$view = $_POST['view'];
$resultado = mysql_query("SELECT * FROM ordenproductomenu WHERE ordenproductomenu.opm_codigo='$codigo' and ordenproductomenu.opm_session_id='$session_id'");




if(mysql_num_rows($resultado)>0){
    while($registro2 = mysql_fetch_array($resultado)){
  mysql_query("DELETE FROM ordenproductomenu WHERE ordenproductomenu.opm_codigo='$codigo' and ordenproductomenu.opm_session_id='$session_id'");
  
  }
}else{

    
}
}
?>
<?php
$totalpedido = $preciototal + $costoenvio - $costodescuento - $costodescuentoporc;
?>
<!-- Input oculto con el nuevo total -->
<input type="hidden" id="var_totalpedido_valor" value="<?php echo floatval($totalpedido); ?>">

<!-- Divs de valores con/sin envío (según lo que ya usas en el HTML principal) -->
<div class="valueConEnv" id="costoconenv" style="display: <?php echo ($tipoenvio == 'delivery') ? 'block' : 'none'; ?>">
  <?php echo $row_datoscaja['var_moneda']; ?>&nbsp;<?php echo number_format($totalpedido, 2, ',', '.'); ?>
</div>

<div class="valueSinEnv" id="costosinenv" style="display: <?php echo ($tipoenvio == 'retiro') ? 'block' : 'none'; ?>">
  <?php echo $row_datoscaja['var_moneda']; ?>&nbsp;<?php echo number_format($preciototal - $costodescuento - $costodescuentoporc, 2, ',', '.'); ?>
</div>
