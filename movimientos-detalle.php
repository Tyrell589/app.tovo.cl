<?php require_once('Connections/conexion_restaurant.php'); ?>
<?php
if (!function_exists("GetSQLValueString")) {
function GetSQLValueString($theValue, $theType, $theDefinedValue = "", $theNotDefinedValue = "") 
{
  if (PHP_VERSION < 6) {
    $theValue = get_magic_quotes_gpc() ? stripslashes($theValue) : $theValue;
  }

  $theValue = function_exists("mysql_real_escape_string") ? mysql_real_escape_string($theValue) : mysql_escape_string($theValue);

  switch ($theType) {
    case "text":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;    
    case "long":
    case "int":
      $theValue = ($theValue != "") ? intval($theValue) : "NULL";
      break;
    case "double":
      $theValue = ($theValue != "") ? doubleval($theValue) : "NULL";
      break;
    case "date":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;
    case "defined":
      $theValue = ($theValue != "") ? $theDefinedValue : $theNotDefinedValue;
      break;
  }
  return $theValue;
}
}

$varDato_datosmovimientos = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosmovimientos = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmovimientos = sprintf("SELECT * FROM movimientodinero WHERE movimientodinero.mov_codigo = %s", GetSQLValueString($varDato_datosmovimientos, "int"));
$datosmovimientos = mysql_query($query_datosmovimientos, $conexion_restaurant) or die(mysql_error());
$row_datosmovimientos = mysql_fetch_assoc($datosmovimientos);
$totalRows_datosvmovimientos = mysql_num_rows($datosmovimientos);





?>

        <?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
           $hoy = date("Y/m/d H:i:s");      
             // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
$originalDate = $row_datosmovimientos['mov_fecha'];
$newDatev = date("d/m/Y H:i:s", strtotime($originalDate));

?>
<aside ui-view="" class="ng-scope "><ert-sales-show sale="SalesShowCtrl.currentSale()" class="ng-scope  ng-isolate-scope ">

<div class="content">
<h2><span>Movimiento de Caja</span><div ert-can="cancel_cash_movements" class="ng-isolate-scope  "><a  

<?php 

  if ($row_datosmovimientos['mov_estado']==1 and $row_datosmovimientos['flg_del']==0) 
  echo ""; 

else 
  echo " data-confirm='Are you sure you want to delete?' href='movimientos-eliminar.php?recordID=".$row_datosmovimientos['mov_codigo']."'"; 
?>
><button class="button-icon" <?php 
  if ($row_datosmovimientos['mov_estado']==1 and $row_datosmovimientos['flg_del']==1 ) 
  echo ""; 
else 
 
  echo "disabled"; ?>  title="Eliminar Movimiento"><span class="icon icon-trash"></span></button></a></div></h2>


  <?php if ($totalRows_datosvmovimientos > 0) { // Show if recordset not empty ?>

<section><ul class="list show"><li><label><span>Fecha</span> <strong><ert-datetime date="cashMovement.createdAt" class="ng-binding  ng-isolate-scope "><?php echo $newDatev; ?></ert-datetime></strong></label></li>

<li><label><span>Creado por </span><strong class="ng-binding "><?php if (isset($row_datosmovimientos['usu_codigo']) ) { echo ObtenerNombresUsuarios($row_datosmovimientos['usu_codigo']); }else {}?></strong></label></li>



  <li><label><span>Monto</span> <strong class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosmovimientos['mov_monto'], 2, ',', '.'); ?></strong></label></li><li><label><span>Tipo</span> <strong class="ng-binding "><?php 

  if($row_datosmovimientos['mov_tipo']==1 )
  echo "Ingreso"; 
  else if ($row_datosmovimientos['mov_tipo']==0 )
  echo "Egreso"; 


  ?></strong></label></li>


<li><label><span>Medio de pago </span><strong class="ng-binding "><?php 
     if ($row_datosmovimientos['tpa_codigo']==NULL )
        echo "-"; 
  else 
      echo ObtenerNombreMpago($row_datosmovimientos['tpa_codigo']);

  ?></strong></label></li>
  <li ng-show="cashMovement.comment"><label><span>Comentario</span> <strong class="ng-binding "><?php echo $row_datosmovimientos['mov_comentario']; ?></strong></label></li></ul></section>
    
    
    </div></ert-sales-show>



 <?php }
else{
?> 
<div class="stats-wrapper" style="margin: 20px;"><div class="stats-content"><!-- ngIf: showStats() --><!-- ngIf: !showStats() --><p ng-if="!showStats()" class="ng-scope "><span>Oops!</span> <em>Al parecer no existe el movimiento o se eliminó definitivamente.</em></p><!-- end ngIf: !showStats() --></div></div>


        <?php }?>

  </aside>

<?php
// mysql_free_result($datosventas);

// mysql_free_result($datosdetalleventas);

// mysql_free_result($datosdocumento);
?>
