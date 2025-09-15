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

$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}

if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form2")) {
  $updateSQL = sprintf("UPDATE variable SET var_igv=%s, var_nombre=%s, var_moneda=%s, var_direccion=%s, var_razon=%s, var_tributario=%s, var_telefono=%s  Where var_codigo=1",
          GetSQLValueString($_POST['var_igv'], "int"),
                       GetSQLValueString($_POST['var_nombre'], "text"),
                       GetSQLValueString($_POST['var_moneda'], "text"),
                        GetSQLValueString($_POST['var_direccion'], "text"),
                        GetSQLValueString($_POST['var_razon'], "text"),
                        GetSQLValueString($_POST['var_tributario'], "text"),
                         GetSQLValueString($_POST['var_telefono'], "text"),
                       GetSQLValueString(1, "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());

  $updateGoTo = "configuracion.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}

if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form3")) {
  $updateSQL = sprintf("UPDATE variable SET var_propina_porc=%s, var_propina=%s  Where var_codigo=1",
      GetSQLValueString($_POST['var_propina_porc'], "double"),
                           $var_propina = isset($_POST['var_propina']) ? 1 : 0);

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());
  

 $updateGoTo = "configuracion.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}

if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form4")) {
  $updateSQL = sprintf("UPDATE variable SET  var_impresion=%s  Where var_codigo=1",
 $var_impresion = isset($_POST['var_impresion']) ? 1 : 0);

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());
  

 $updateGoTo = "configuracion.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}

if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form5")) {
  $updateSQL = sprintf("UPDATE variable SET  var_reimpresioncontrolmesa=%s  Where var_codigo=1",
 $var_reimpresioncontrolmesa = isset($_POST['var_reimpresioncontrolmesa']) ? 1 : 0);

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());
  

 $updateGoTo = "configuracion.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}



if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form7")) {
  $updateSQL = sprintf("UPDATE variable SET  var_timezone=%s  Where var_codigo=1",
 GetSQLValueString($_POST['var_timezone'], "text"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());
  

 $updateGoTo = "configuracion.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}



mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultavariable = "SELECT var_codigo, var_igv, var_nombre, var_moneda, var_imagen, var_direccion, var_razon, var_tributario,var_telefono, var_propina, var_propina_porc,var_impresion,var_reimpresioncontrolmesa,var_logomenuonline,var_timezone,var_retrasapedidos  FROM variable";
$consultavariable = mysql_query($query_consultavariable, $conexion_restaurant) or die(mysql_error());
$row_consultavariable = mysql_fetch_assoc($consultavariable);
$totalRows_consultavariable = mysql_num_rows($consultavariable);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultazona = "SELECT * FROM timezones ORDER BY timezones.id ASC";
$consultazona = mysql_query($query_consultazona, $conexion_restaurant) or die(mysql_error());
$row_consultazona = mysql_fetch_assoc($consultazona);
$totalRows_consultazona = mysql_num_rows($consultazona);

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
  
  <div class="subtop"><div class="subtop-wrapper"><ul class="subtop-tabs" style="height: 4rem;"><li ng-class="{ active: !inRoomsState() }" class="active "><a ui-sref="admin" href="#/admin"><span>Configuración general</span></a></li><li ng-class="{ active: inRoomsState() }"><a href="mesas.php"><span>Salas y mesas</span></a></li></ul></div></div>


   <script>
  $("button").click(function() {
    var $btn = $(this);
    $btn.button('loading');
    // simulating a timeout
    setTimeout(function () {
        $btn.button('reset');
    }, 1000);
});

</script>
   <div id="body">
  <main>
  <div class="wrapper-title"><div class="content"><h1><span>Configuración general</span></h1></div></div>
<div class="wrapper">
  <?php include("includes/sidebar-admin.php"); ?>
 <div class="content"><ert-guests-table guests="guests" class="ng-isolate-scope "><div class="data-wrapper">
<form action="<?php echo $editFormAction; ?>" name="form2" class="form-horizontal" id="form2" method="post">
<div class="settings-module">
<h4>Datos</h4>
<div class="settings-wrapper">
<div class="settings-box">
<h5>Configuración del Restaurante</h5>
<p>Elije el nombre de su empresa y símbolo de moneda que deseas utilizar al mostrar valores. Puedes dejarlo en blanco para no mostrar ningún dato. Los datos serviran para la impresión del ticket</p>

<ul class="list edit">
<li>
<label class="item">
<strong class="item-label">Razón Social del Restaurante</strong>
 <input type="text" required value="<?php echo htmlentities($row_consultavariable['var_razon'], ENT_COMPAT, 'utf-8'); ?>" name="var_razon" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty "  id="var_razon" maxlength="150" >
 </label>
 </li>
<li>
<label class="item">
<strong class="item-label">Nombre comercial del Restaurante</strong>
 <input type="text" required value="<?php echo htmlentities($row_consultavariable['var_nombre'], ENT_COMPAT, 'utf-8'); ?>" name="var_nombre" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty "  id="var_nombre" maxlength="150" >
 </label>
 </li>
  <li>
<label class="item">
<strong class="item-label">Dirección del Restaurante</strong>
 <input type="text" required value="<?php echo htmlentities($row_consultavariable['var_direccion'], ENT_COMPAT, 'utf-8'); ?>" name="var_direccion" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty "  id="var_direccion" maxlength="200" >
 </label>
 </li>

  <li>
<label class="item">
<strong class="item-label">Teléfono del Restaurante</strong>
 <input type="text" required value="<?php echo htmlentities($row_consultavariable['var_telefono'], ENT_COMPAT, 'utf-8'); ?>" name="var_telefono" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty "  id="var_telefono" maxlength="20" >
 </label>
 </li>
  <li>
<label class="item">
<strong class="item-label">Nro. Tributario (Opcional)</strong>
 <input type="number" value="<?php echo htmlentities($row_consultavariable['var_tributario'], ENT_COMPAT, 'utf-8'); ?>" name="var_tributario" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty "  id="var_tributario" maxlength="20" placeholder="RUT, CUIT, RFC">
 </label>
 </li>
   <li>
<label class="item">
<strong class="item-label">Símbolo de moneda</strong>
 <input  type="text" required value="<?php echo htmlentities($row_consultavariable['var_moneda'], ENT_COMPAT, 'utf-8'); ?>" name="var_moneda" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty" id="var_moneda" maxlength="6">
 </label>
 </li>
 </ul>
<p></p>
<ul class="list edit items"><li><label class="item"><strong class="item-label">Impuesto</strong> <input type="number" value="<?php echo htmlentities($row_consultavariable['var_igv'], ENT_COMPAT, 'utf-8'); ?>" name="var_igv" class="price ng-pristine  ng-untouched  ng-valid  ng-not-empty " ng-model="tipPercentage.value"  id="var_igv" required maxlength="3"> <span class="symbol">%</span><ert-help-tooltip class="ng-isolate-scope ">
        <a class="help-tooltip" ng-show="$root.displayHelp">
          <ng-transclude>
            <span class="ng-scope ">El porcentaje no influye en los precios de los productos. Esto solo servirá para calcular el monto del impuesto a la hora de elegir el tipo de documento antes de cerrar la mesa. El sistema calculará automaticmente el impuesto y el subtotal la cual servirá al cajero.</span></ng-transclude></a></ert-help-tooltip></label></li></ul>

 <div class="button-container" ><ert-button  class="ng-isolate-scope ">

 <button id="myButton"  data-loading-text="Cargando..." class="button ng-isolate-scope"  autocomplete="on"><ng-transclude>
 <span class="ng-scope ">Guardar</span></ng-transclude>
 </button></ert-button>

 </div></div></div></div>
<input type="hidden" name="MM_update" value="form2">
</form>


<form action="<?php echo $editFormAction; ?>" name="form7" class="form-horizontal" id="form7" method="post">
<div class="settings-module">
   <h4 class="ng-binding ">Zona Horaria</h4>
   <div class="settings-wrapper">
      <div class="settings-box">
         <h5 class="ng-binding ">Manejo de zona horaria</h5>
         <p class="ng-binding ">Selecciona la zona horaria de tu país, el cual te ayudará a tener un mejor control en el horario de tu restaurante.</p>
  <select class="input ng-pristine   ng-valid  ng-not-empty  ng-touched "  name="var_timezone"   id="var_timezone">
                       
                            <?php
do {  
?>
            <option value="<?php echo $row_consultazona['timezone']?>" <?php if (!(strcmp($row_consultazona['timezone'], htmlentities($row_consultavariable['var_timezone'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_consultazona['name']?></option>
        <?php
} while ($row_consultazona = mysql_fetch_assoc($consultazona));
  $rows = mysql_num_rows($consultazona);
  if($rows > 0) {
      mysql_data_seek($consultazona, 0);
    $row_consultazona = mysql_fetch_assoc($consultazona);
  }
?>
                        </select>     


  <div class="button-container        " ng-hide="noTipChanges()"><button  id="myButton"  data-loading-text="Cargando..." class="button ng-isolate-scope"  autocomplete="on">Guardar</button></div>
      </div>
   </div>
</div>
<input type="hidden" name="MM_update" value="form7">
</form>



<form action="<?php echo $editFormAction; ?>" name="form3" class="form-horizontal" id="form3" method="post">
<div class="settings-module">
   <h4>Propina</h4>
   <div class="settings-wrapper">
      <div class="settings-box">
         <h5>Manejo de Propina</h5>
         <p>Marca la opción de 'Imprimir en Control de Mesa' para incluir el monto de la propina al imprimir el Control de Mesa. El monto será calculado automáticamente sobre el total de la venta en base al porcentaje ingresado.</p>
         <ul class="list edit items">
            <li><label class="item"><strong class="item-label">Porcentaje </strong><input class="price ng-pristine  ng-untouched  ng-valid  ng-not-empty " ng-model="tipPercentage.value" name="var_propina_porc"  type="number"   id="var_propina_porc" type="number" value="<?php echo htmlentities($row_consultavariable['var_propina_porc'], ENT_COMPAT, 'utf-8'); ?>"> <span class="symbol">%</span></label></li>
         </ul>
         <ul class="list edit">
            
            <li><label><label class="checkbox"><input ng-model="enableTipControl.value" type="checkbox" class="ng-valid ng-dirty ng-valid-parse   ng-touched   ng-not-empty  "  name="var_propina" value="1"  id="var_propina" <?php 
  if ($row_consultavariable['var_propina']==1 )
  echo "checked"; 
else 
  echo ""; ?>> <span>Habilitar control de propinas</span></label></label></li>
            
         </ul>
         <div class="button-container        " ng-hide="noTipChanges()"><button  id="myButton"  data-loading-text="Cargando..." class="button ng-isolate-scope"  autocomplete="on"">Guardar</button></div>
      </div>
   </div>
</div>
<input type="hidden" name="MM_update" value="form3">

</form>

<!--AQUI PUEDE IR UNA IMAGEN-->
</div></ert-guests-table>

<form action="<?php echo $editFormAction; ?>" name="form4" class="form-horizontal" id="form4" method="post">
<div class="settings-module">
   <h4>COMANDAS</h4>
   <div class="settings-wrapper">
      <div class="settings-box">
         <h5>Habilitar selección de productos para imprimir</h5>
         <p>Determina que productos se imprimirán en la comanda. Si lo deshabilita la comanda imprimirá todos los productos</p>
       
         <ul class="list edit">
            
            <li><label><label class="checkbox"><input ng-model="enableTipControl.value" type="checkbox" class="ng-valid ng-dirty ng-valid-parse   ng-touched   ng-not-empty  "  name="var_impresion" value="1"  id="var_impresion" <?php 
  if ($row_consultavariable['var_impresion']==1 )
  echo "checked"; 
else 
  echo ""; ?>> <span>Habilitar control de impresión en comandas</span></label></label></li>
            
         </ul>
         <div class="button-container        " ng-hide="noTipChanges()"><button  id="myButton"  data-loading-text="Cargando..." class="button ng-isolate-scope"  autocomplete="on">Guardar</button></div>
      </div>
   </div>
</div>
<input type="hidden" name="MM_update" value="form4">

</form>



<form action="<?php echo $editFormAction; ?>" name="form5" class="form-horizontal" id="form5" method="post">
<div class="settings-module">
   <h4>CONTROL MESA</h4>
   <div class="settings-wrapper">
      <div class="settings-box">
         <h5>Habilitar Reimpresion de Control de mesa para cocinas</h5>
         <p>Determina si deseas reimprimir el ticket que fue enviado a las impresoras de las cocinas. Si lo deshabilita el botón reimprimir desaparecerá.</p>
       
         <ul class="list edit">
            
            <li><label><label class="checkbox"><input ng-model="enableTipControl.value" type="checkbox" class="ng-valid ng-dirty ng-valid-parse   ng-touched   ng-not-empty  "  name="var_reimpresioncontrolmesa" value="1"  id="var_reimpresioncontrolmesa" <?php 
  if ($row_consultavariable['var_reimpresioncontrolmesa']==1 )
  echo "checked"; 
else 
  echo ""; ?>> <span>Habilitar reimpresión de control de mesa</span></label></label></li>
            
         </ul>
         <div class="button-container        " ng-hide="noTipChanges()"><button  id="myButton"  data-loading-text="Cargando..." class="button ng-isolate-scope"  autocomplete="on">Guardar</button></div>
      </div>
   </div>
</div>
<input type="hidden" name="MM_update" value="form5">

</form>







</div></main></div>
    <script>

$(document).ready(function(){
   $('#buttoneli').click(function(){
          var button = document.getElementById("buttoneli");
$("#button").removeAttr("disabled");
$('#var_logomenuonline').attr("value", "");
      });
   
});

function subirimagen()
{
  self.name = 'opener';
  remote = open('gestionimagenlogomenuonline.php', 'remote', 'width=700,height=240,location=no,scrollbars=yes,menubars=no,toolbars=no,resizable=yes,fullscreen=no, status=yes');
  remote.focus();
  }
</script>
  <?php include("includes/prepie.php"); ?>

<script src="bootstrap/js/jquery-1.11.3.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
  <?php include("includes/pie.php"); ?>
  <!-- InstanceEndEditable -->
  </body>
<!-- InstanceEnd --></html>