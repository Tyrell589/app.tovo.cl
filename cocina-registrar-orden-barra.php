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
$varDato_datosmesas = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosmesas = $_GET["recordID"];
}




mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesas = sprintf("SELECT * FROM mesa WHERE mesa.mes_codigo = %s", GetSQLValueString($varDato_datosmesas, "int"));
$datosmesas = mysql_query($query_datosmesas, $conexion_restaurant) or die(mysql_error());
$row_datosmesas = mysql_fetch_assoc($datosmesas);
$totalRows_datosmesas = mysql_num_rows($datosmesas);


$varDato_datosorden = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosorden = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosorden = sprintf("SELECT * FROM orden WHERE  orden.ord_estado!=1  AND orden.mes_codigo= %s",GetSQLValueString($varDato_datosorden, "int"));
$datosorden = mysql_query($query_datosorden, $conexion_restaurant) or die(mysql_error());
$row_datosorden = mysql_fetch_assoc($datosorden);
$totalRows_datosorden = mysql_num_rows($datosorden);

?>
<script type="text/javascript" language="javascript">

function activarBoton() {
    if(verificar()) {
        myButton.disabled=false
    }
    else {
        myButton.disabled=true
    }
}

function verificar() {
    if( mes_personas.value==="" )
        return false;
   
    return true;
}

var myButton = document.getElementById("myButton");
myButton.disabled = true;
var mes_personas = document.form1.mes_personas;

mes_personas.onkeyup =  activarBoton;



</script>

      <?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
          
             // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
$newDate2 = "";
$originalDate = $row_datosorden['ord_fecha'];
$newDate = date("d/m/Y H:i", strtotime($originalDate));

?>
<aside ui-view="" class="ng-scope "><!-- ngIf: TablesShowCtrl.currentTable() -->
<ert-tables-show ng-if="TablesShowCtrl.currentTable()" table="TablesShowCtrl.currentTable()" class="ng-scope  ng-isolate-scope ">
<div class="content"><!-- ngIf: table.sale && !editingSale -->
    <?php if ($totalRows_datosorden > 0) { // Show if recordset not empty ?>
<div ng-if="table.sale &amp;&amp; !editingSale" class="ng-scope ">
<ert-table-header table="table" class="ng-isolate-scope "><h2 ng-class="css()" class=" <?php 
  if ($row_datosmesas['mes_estado']==0 )
  echo "status-occupied "; 
else 
  if ($row_datosmesas['mes_estado']==2 )
  echo "status-payment "; 
  else 
  echo " "; ?>">
<span class="ng-binding ">Mesa <?php echo ObtenerNumeroMesa( $row_datosorden['mes_codigo']); ?></span>
<ng-transclude><div ert-can="print_control" class="ng-scope  ng-isolate-scope  ">
<ert-icon-button class="icon-print-control ng-isolate-scope " on-click="onIconPrintControlClick(table.sale)" title="Pedir Cuenta">

</ert-icon-button></div>
<div ert-can="update_sales" class="ng-scope  ng-isolate-scope  "><ert-icon-edit ng-click="setEditingSale(true)" title="Agregar Cliente" class="ng-isolate-scope ">
</ert-icon-edit></div></ng-transclude></h2></ert-table-header><ert-show-sale sale="table.sale" class="ng-isolate-scope ">
<section><ert-show-sale-info-small sale="sale" class="ng-isolate-scope ">
<ul class="list show">
<li class="sale-info">
<strong ng-show="sale.people" class="ng-binding tags"  title="Personas en mesa"><span class="fa fa-users"></span>  <?php echo $row_datosorden['ord_personas']; ?> personas</strong>
<a class="ng-binding tags" ><span title="Cliente" class="fa fa-id-card"> </span><?php
if ( isset($row_datosorden['cli_codigo']) ) {
  // Utilizamos la variable
  echo ObtenerNombresClient($row_datosorden['cli_codigo']);
 
}else {
  // La variable no existe, si la usamos PHP devuelve un error

 
}
 ?></a>
 <strong ng-show="sale.deliveryData.guestName" class="ng-binding  ng-hide tags"  title="Usuario"><span class="comanda-icon-top icon-linecons-user"> </span> <?php  echo ObtenerNombreUsuario($row_datosorden['usu_codigo']); ?></a></strong>
  <span><ert-datetime date="sale.createdAt" class="ng-binding  ng-isolate-scope tags" title="Fecha y hora de Pedido"><span title="Fecha de Pedido" class="comanda-icon-top icon-linecons-calendar"> </span><?php echo $newDate; ?></ert-datetime></span></li><li ng-show="sale.comment"><em class="ng-binding "><?php echo $row_datosorden['ord_comentario']; ?></em></li></ul></ert-show-sale-info-small></section><h3><span>Adicionar</span></h3><section><ert-product-autocomplete after-click="focusOnAdder()" focus="focus.onAdder" sale="sale" class="ng-isolate-scope "></ert-product-autocomplete>
  <?php include("cocina-carrito-lista-barra.php"); ?>
  </section></ert-show-sale></div><!-- end ngIf: table.sale && !editingSale --><!-- ngIf: table.sale && editingSale --><!-- ngIf: !table.sale -->
        <?php }
else{
?> 
<div class="stats-wrapper" style="margin: 20px;"><div class="stats-content"><!-- ngIf: showStats() --><!-- ngIf: !showStats() --><p ng-if="!showStats()" class="ng-scope "><span>Oops!</span> <em>La mesa que solicistaste no existe o se desactivó desde administración. Por favor verifique nuevamente mas tarde</em></p><!-- end ngIf: !showStats() --></div></div>
  <?php }?></div></ert-tables-show><!-- end ngIf: TablesShowCtrl.currentTable() --></aside>

<?php
/*mysql_free_result($datosorden);*/
?>
