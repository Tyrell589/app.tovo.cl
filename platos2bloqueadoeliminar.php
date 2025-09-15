<?php
if (!isset($_SESSION)) {
  session_start();
}
$MM_authorizedUsers = "1";
$MM_donotCheckaccess = "false";

// *** Restrict Access To Page: Grant or deny access to this page
function isAuthorized($strUsers, $strGroups, $UserName, $UserGroup) { 
  // For security, start by assuming the visitor is NOT authorized. 
  $isValid = False; 

  // When a visitor has logged into this site, the Session variable MM_Username set equal to their username. 
  // Therefore, we know that a user is NOT logged in if that Session variable is blank. 
  if (!empty($UserName)) { 
    // Besides being logged in, you may restrict access to only certain users based on an ID established when they login. 
    // Parse the strings into arrays. 
    $arrUsers = Explode(",", $strUsers); 
    $arrGroups = Explode(",", $strGroups); 
    if (in_array($UserName, $arrUsers)) { 
      $isValid = true; 
    } 
    // Or, you may restrict access to only certain users based on their username. 
    if (in_array($UserGroup, $arrGroups)) { 
      $isValid = true; 
    } 
    if (($strUsers == "") && false) { 
      $isValid = true; 
    } 
  } 
  return $isValid; 
}

$MM_restrictGoTo = "acceso-prohibido.php";
if (!((isset($_SESSION['MM_Username'])) && (isAuthorized("",$MM_authorizedUsers, $_SESSION['MM_Username'], $_SESSION['MM_UserGroup'])))) {   
  $MM_qsChar = "?";
  $MM_referrer = $_SERVER['PHP_SELF'];
  if (strpos($MM_restrictGoTo, "?")) $MM_qsChar = "&";
  if (isset($_SERVER['QUERY_STRING']) && strlen($_SERVER['QUERY_STRING']) > 0) 
  $MM_referrer .= "?" . $_SERVER['QUERY_STRING'];
  $MM_restrictGoTo = $MM_restrictGoTo. $MM_qsChar . "accesscheck=" . urlencode($MM_referrer);
  header("Location: ". $MM_restrictGoTo); 
  exit;
}
?>
<?php require_once('Connections/conexion_restaurant.php'); 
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

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosplatos = "SELECT * FROM plato ORDER BY plato.pla_nombre ASC";
$datosplatos = mysql_query($query_datosplatos, $conexion_restaurant) or die(mysql_error());
$row_datosplatos = mysql_fetch_assoc($datosplatos);
$totalRows_datosplatos = mysql_num_rows($datosplatos);
?>

<!DOCTYPE html>
<html lang="es"><!-- InstanceBegin template="/Templates/principal.dwt.php" codeOutsideHTMLIsLocked="false" -->
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <!-- InstanceBeginEditable name="doctitle" -->
    <title>Restaurant</title>
    <!-- InstanceEndEditable -->
  <!-- Bootstrap -->
  <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="css/extra.css" rel="stylesheet">
<link href="css/app.css" rel="stylesheet">
<?php include("includes/findehead.php"); ?>
    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
  <!-- InstanceBeginEditable name="head" -->
<!-- InstanceEndEditable -->
</head>
  <body>
  <!-- InstanceBeginEditable name="Contenido" -->
  <?php include("includes/postbody.php"); ?>
  
  <script>
function asegurar()
{
rc=confirm("¿Seguro que desea eliminar?");
return rc;
}
</script>
    <script>
$(document).ready(function() {
    $('a[data-confirm]').click(function(ev) {
        var href = $(this).attr('href');

        if (!$('#dataConfirmModal').length) {
            $('body').append('<div class="modal " id="dataConfirmModal" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="modal-dialog overlay" role="document" style="padding-left: 0!important;"><div class="overlay" ><div class="dialog"><div class="dialog-title"><strong  class="ng-binding  ng-scope ">Eliminar</strong><button class="button-icon button-simple" data-dismiss="modal"><span class="icon icon-x"></span></button></div><form name="form" novalidate="" class="ng-pristine  ng-valid  ng-submitted "><div class="dialog-content"><div class="ng-transclude"><p class="error ng-scope ">La mesa <em class="ng-binding "></em> tiene ventas asociadas.</p><p class="ng-scope ">¿Deseas eliminarla de todas formas?</p><p class="ng-scope ">Todas las ventas asociadas quedarán sin una mesa asignada.</p></div></div><div class="button-container"><a class="button button-action" id="dataConfirmOK">Aceptar</a> <button class="button button-light" data-dismiss="modal" aria-hidden="true">Cancelar</button></div></form></div></div></div></div>');
        } 
        $('#dataConfirmModal').find('.modal-body').text($(this).attr('data-confirm'));
        $('#dataConfirmOK').attr('href', href);
        $('#dataConfirmModal').modal({show:true});
        return false;
    });
});
</script>
  <div class="subtop"><div class="subtop-wrapper"><ul class="subtop-tabs" style="height: 4rem;"><li ui-sref-active="active" class="active"><a ui-sref="payments" href="platos.php"><span>Mantenimiento de Platos</span></a></li><li ui-sref-active="active" class=""><a ui-sref="payments" href="bebidas.php"><span>Mantenimiento de Bebidas</span></a></li></ul></div></div>
  <div id="body">
  
 <main><div class="wrapper-title"><div class="content"><ert-guests-header class="ng-isolate-scope "><h1><span>Platos</span> <button class="button ng-isolate-scope  " ert-can="create_guests" id="div-btnplatos"  ui-sref="guests.new" href="#/guests/new"><span class="icon icon-plus"></span> <span>Nuevo Plato</span></button><div ert-can="export_guests" class="ng-isolate-scope  "><a class="button-icon ng-isolate-scope " ert-download-file="downloadGuests()" filename="clientes.xls" ng-class="{ loading: submitting }" ng-disabled="submitting" title="Exportar"><span class="icon icon-export"></span></a></div></h1></ert-guests-header></div></div><div class="wrapper">
  <?php include("includes/sidebar-admin.php"); ?>
 <div class="content"><ert-guests-table guests="guests" class="ng-isolate-scope "><div class="data-wrapper">
<table class="data stated">
<thead><tr>
<th>Nombre</th>
<th>Categoria</th>
<th>Imágen</th>
<th>Estado</th>
<th class="col-numeric">Precio</th>
<th>Acciones</th>
<!--<th class="col-numeric">Total</th-->
</thead><tbody>
  <?php if($row_datosplatos) { do { ?>
    <tr class="<?php 
	if ($row_datosplatos['pla_estado']==1 )
	echo "status-closed"; 
	else 
	echo "status-in_course"; ?>" ng-class="{ canceled: isSaleCanceled(sale) }" ng-repeat="sale in sales | object2Array | orderBy:&quot;createdAt&quot;:true" ui-sref-active="active" ui-sref="sales.show({ saleId: sale.id })" href="#/sales/9">
    
    <th><ert-datetime date="sale.createdAt" class="ng-binding  ng-isolate-scope "><?php echo $row_datosplatos['pla_nombre']; ?></ert-datetime></th>
    <td><?php echo ObtenerNombreCategoriaPlato ($row_datosplatos['cat_codigo']); ?></td>
      <td class="ng-binding "><?php
if (isset($row_datosplatos['pla_imagen']) )
{
?>
 <img src="imagenes/platos/<?php echo $row_datosplatos['pla_imagen']; ?>" width="40" height="30" />
<?php
  }
  else 
 { ?>
  <img class="img-rounded" src="imagenes/categoriaplatos/rice.svg" width="40" height="30">

<?php }?></td>
   
   <td><span class="status-label ng-binding "><?php 
  if ($row_datosplatos['pla_estado']==1 )
  echo "Activo"; 
  else 
  echo "Inactivo"; ?></span></td>
    
    <td class="col-numeric"><strong class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo $row_datosplatos['pla_precio']; ?></strong></td>
    
     
    
  <td class="ng-binding "><div ert-can="update_guests" class="ng-isolate-scope   ">
<ert-icon-edit title="Editar plato" ui-sref="admin.kitchens.show.edit" class="ng-isolate-scope " >
<a ui-sref="payments" href="plato-editar.php?recordID=<?php echo $row_datosplatos['pla_codigo']; ?>">
  <button class="button-icon button-simple ng-scope  ng-isolate-scope" ng-click="onClick()" ng-disabled="disabled">
    <span class="icon icon-linecons-pencil"></span></button></a></ert-icon-edit>
<a <?php 

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosplatos2 = "SELECT * FROM ordenproducto where pla_codigo='".$row_datosplatos['pla_codigo']."'";
$datosplatos2 = mysql_query($query_datosplatos2, $conexion_restaurant) or die(mysql_error());
$row_datosplatos2 = mysql_fetch_assoc($datosplatos2);
$totalRows_datosplatos2 = mysql_num_rows($datosplatos2);


if ($row_datosplatos['pla_codigo']==$row_datosplatos2['pla_codigo'])
  echo ""; 
else 
 
  echo "href='plato-eliminar.php?recordID=".$row_datosplatos['pla_codigo']."'"; ?> <?php 
if ($row_datosplatos['pla_codigo']==$row_datosplatos2['pla_codigo'])
  echo ""; 
else 
 
  echo "data-confirm='Are you sure you want to delete?'"; ?>><button    <?php 
if ($row_datosplatos['pla_codigo']==$row_datosplatos2['pla_codigo'])
  echo "disabled"; 
else 
 
  echo ""; ?> class="button-icon button-simple ng-scope  ng-isolate-scope" onclick="javascript:return asegurar(); " ng-click="destroyKitchen(kitchen)" title="Eliminar plato"><span class="icon icon-linecons-trash"></span></button></a>

</button>

        </td>
    <!--<td class="col-numeric"><strong class="ng-binding ">$25,00</strong></td>--></tr>
    <?php } while ($row_datosplatos = mysql_fetch_assoc($datosplatos)); }
    else  echo  "No hay Registros de Platos aún" ?>
</tbody>
</table></div></ert-guests-table></div></div></main>

  <div id="div-resultsplatos"><aside ui-view="" class="ng-scope "><ert-select-item-clarification class="ng-isolate-scope "><div class="content"><p class="help-select-item"><span class="icon icon-caret-left"></span> <span class="ng-binding ">Selecciona un ítem del listado</span></p></div></ert-select-item-clarification></aside></div></div>



  
  <?php include("includes/prepie.php"); ?>

<script src="bootstrap/js/jquery-1.11.3.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
  <?php include("includes/pie.php"); ?>
  <!-- InstanceEndEditable -->
  </body>
<!-- InstanceEnd --></html>
<?php
mysql_free_result($datosplatos);
?>
