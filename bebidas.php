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
$query_datosbebidas = "SELECT * FROM bebida ORDER BY bebida.beb_nombre ASC";
$datosbebidas = mysql_query($query_datosbebidas, $conexion_restaurant) or die(mysql_error());
$row_datosbebidas = mysql_fetch_assoc($datosbebidas);
$totalRows_datosbebidas = mysql_num_rows($datosbebidas);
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
  </script>
    <script>
$(document).ready(function() {
    $('a[data-confirm]').click(function(ev) {
        var href = $(this).attr('href');

        if (!$('#dataConfirmModal').length) {
            $('body').append('<div class="modal " id="dataConfirmModal" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="modal-dialog overlay" role="document" style="padding-left: 0!important;"><div class="overlay" ><div class="dialog dialog-alert"><div class="dialog-title"><strong  class="ng-binding  ng-scope ">Eliminar</strong><button class="button-icon button-simple" data-dismiss="modal"></button></div><form name="form" novalidate="" class="ng-pristine  ng-valid  ng-submitted "><div class="dialog-content"><div class="icon icon-alert " ng-class="{ &quot;icon-x&quot;: isError, &quot;icon-alert&quot;: !isError}"></div><div class="ng-transclude"><p class="error ng-scope ">La bebida ha sido adicionado en ventas y no puede ser eliminado.</p></div></div><div class="button-container"><button class="button button-action"  data-dismiss="modal">Aceptar</button></div></form></div></div></div></div>');
        } 
        $('#dataConfirmModal').find('.modal-body').text($(this).attr('data-confirm'));
        $('#dataConfirmOK').attr('href', href);
        $('#dataConfirmModal').modal({show:true});
        return false;
    });
});
</script>
  <div class="subtop"><div class="subtop-wrapper"><ul class="subtop-tabs" style="height: 4rem;"><li ui-sref-active="active" class=""><a ui-sref="payments" href="platos.php"><span>Mantenimiento de Platos</span></a></li><li ui-sref-active="active" class="active"><a ui-sref="payments" href="bebidas.php" ><span>Mantenimiento de Bebidas</span></a></li></ul></div></div>
  <div id="body">
  
 <main><div class="wrapper-title"><div class="content"><ert-guests-header class="ng-isolate-scope "><h1><span>Bebidas</span> <button class="button ng-isolate-scope  " ert-can="create_guests" id="div-btnbebidas"  ui-sref="guests.new" href="#/guests/new"><span class="icon icon-plus"></span> <span>Nueva Bebida</span></button><div ert-can="export_guests" class="ng-isolate-scope  "><a class="button-icon ng-isolate-scope " ert-download-file="downloadGuests()" filename="clientes.xls" ng-class="{ loading: submitting }" ng-disabled="submitting" title="Exportar"><span class="icon icon-export"></span></a></div></h1></ert-guests-header></div></div><div class="wrapper">
  <?php include("includes/sidebar-admin.php"); ?>
 <div class="content"><ert-guests-table guests="guests" class="ng-isolate-scope "><div class="data-wrapper">
<table class="data stated">
<thead><tr>
<th>Nombre</th>
<th>Categoria</th>
<th>Imágen</th>
<!--<th>Descripción</th>-->
<th>Precio</th>
<th>Estado</th>
<!-- <th>Vencimiento</th> -->
<th>Stock Min</th>
<th>Stock Total</th>
<th>Acciones</th>
<!--<th class="col-numeric">Total</th-->
</tr></thead
><tbody>
  <?php  if($row_datosbebidas) {  do { ?>
    <tr class="<?php 
	if ($row_datosbebidas['beb_estado']==1 )
	echo "status-closed"; 
	else 
	echo "status-in_course"; ?>" ng-class="{ canceled: isSaleCanceled(sale) }" ng-repeat="sale in sales | object2Array | orderBy:&quot;createdAt&quot;:true" ui-sref-active="active" ui-sref="sales.show({ saleId: sale.id })" href="#/sales/9">
    
    <th class="extract"><p class="ng-binding "><ert-datetime date="sale.createdAt" class="ng-binding  ng-isolate-scope "><?php echo $row_datosbebidas['beb_nombre']; ?></ert-datetime></p></th>
    <td><?php echo ObtenerNombreCategoriaBebida($row_datosbebidas['cbe_codigo']); ?></td>
      <td class="ng-binding "><?php
if (isset($row_datosbebidas['beb_imagen']) )
{
?>
 <img src="imagenes/categoriabebidas/<?php echo $row_datosbebidas['beb_imagen']; ?>" width="40" height="30" />
<?php
  }
  else 
 { ?>
  <img class="img-rounded" src="imagenes/categoriabebidas/soda.svg" width="40" height="30">

<?php }?></td>
   

    <td class="col-numeric"><strong class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo $row_datosbebidas['beb_precio']; ?></strong></td>
    
     <td><span class="status-label ng-binding "><?php 
	if ($row_datosbebidas['beb_estado']==1 )
	echo "Activo"; 
	else 
	echo "Inactivo"; ?></span></td>

    <td><?php echo $row_datosbebidas['beb_stockminimo']; ?> unid.</td>
    <td><?php echo $row_datosbebidas['beb_stocktotal']; ?> unid.</td>
   <td class="ng-binding "><div ert-can="update_guests" class="ng-isolate-scope   ">
<ert-icon-edit title="Editar Bebida" ui-sref="admin.kitchens.show.edit" class="ng-isolate-scope " >
<a ui-sref="payments" href="bebida-editar.php?recordID=<?php echo $row_datosbebidas['beb_codigo']; ?>">
  <button class="button-icon button-simple ng-scope  ng-isolate-scope" ng-click="onClick()" ng-disabled="disabled">
    <span class="icon icon-linecons-pencil"></span></button></a></ert-icon-edit>
<a <?php 

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosplatos2 = "SELECT * FROM ordenproducto where beb_codigo='".$row_datosbebidas['beb_codigo']."'";
$datosplatos2 = mysql_query($query_datosplatos2, $conexion_restaurant) or die(mysql_error());
$row_datosplatos2 = mysql_fetch_assoc($datosplatos2);
$totalRows_datosplatos2 = mysql_num_rows($datosplatos2);


if ($row_datosbebidas['beb_codigo']==$row_datosplatos2['beb_codigo'])
  echo ""; 
else 
 
  echo "href='bebida-eliminar.php?recordID=".$row_datosbebidas['beb_codigo']."'"; ?> <?php 
if ($row_datosbebidas['beb_codigo']==$row_datosplatos2['beb_codigo'])
  echo "data-confirm='Are you sure you want to delete?'"; 
else 
 
  echo ""; ?>>
  <button class="button-icon button-simple ng-scope  ng-isolate-scope" onclick="javascript:return asegurar(); " ng-click="destroyKitchen(kitchen)" title="Eliminar Bebida"><span class="icon icon-linecons-trash"></span></button></a>

</button>

        </td>
</tr>
    <?php } while ($row_datosbebidas = mysql_fetch_assoc($datosbebidas));}
    else  echo  "No hay Registros de Bebidas aún"  ?>
</tbody>
</table></div></ert-guests-table></div></div></main>

  <div id="div-resultsbebidas"><aside ui-view="" class="ng-scope "><ert-select-item-clarification class="ng-isolate-scope "><div class="content"><p class="help-select-item"><span class="icon icon-caret-left"></span> <span class="ng-binding ">Selecciona un ítem del listado</span></p></div></ert-select-item-clarification></aside></div></div>



  
  <?php include("includes/prepie.php"); ?>

<script src="bootstrap/js/jquery-1.11.3.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
  <?php include("includes/pie.php"); ?>
  <!-- InstanceEndEditable -->
  </body>
<!-- InstanceEnd --></html>
<?php
mysql_free_result($datosbebidas);
?>
