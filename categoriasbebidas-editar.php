<?php
if (!isset($_SESSION)) {
  session_start();
}
$MM_authorizedUsers = "1";
$MM_donotCheckaccess = "true";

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
    if (($strUsers == "") && true) { 
      $isValid = true; 
    } 
  } 
  return $isValid; 
}

$MM_restrictGoTo = "login.php";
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

$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}

if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form2")) {
  $updateSQL = sprintf("UPDATE categoriabebida SET cbe_nombre=%s, cbe_imagen=%s WHERE cbe_codigo=%s",
                       GetSQLValueString($_POST['cbe_nombre'], "text"),
                       GetSQLValueString($_POST['cbe_imagen'], "text"),
                       GetSQLValueString($_POST['cbe_codigo'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());

  $updateGoTo = "categorias-bebidas.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}

$varDato_datoscategoriasbebidas = "0";
if (isset($_GET["recordID"])) {
  $varDato_datoscategoriasbebidas = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscategoriasbebidas = sprintf("SELECT * FROM categoriabebida WHERE categoriabebida.cbe_codigo = %s", GetSQLValueString($varDato_datoscategoriasbebidas, "int"));
$datoscategoriasbebidas = mysql_query($query_datoscategoriasbebidas, $conexion_restaurant) or die(mysql_error());
$row_datoscategoriasbebidas = mysql_fetch_assoc($datoscategoriasbebidas);
$totalRows_datoscategoriasbebidas = mysql_num_rows($datoscategoriasbebidas);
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
function subirimagencategoriabebida()
{
	self.name = 'opener';
	remote = open('gestionimagencategoriabebida.php', 'remote', 'width=700,height=350,location=no,scrollbars=yes,menubars=no,toolbars=no,resizable=yes,fullscreen=no, status=yes');
 	remote.focus();
	}

</script>
  
  <div class="subtop"><div class="subtop-wrapper"><ul class="subtop-tabs" style="height: 4rem;"><li ui-sref-active="active" class=""><a ui-sref="payments" href="categorias.php"><span>Mantenimiento de Categorias de Platos</span></a></li><li ui-sref-active="active" class="active"><a ui-sref="payments" href="categorias-bebidas.php"><span>Mantenimiento de Categorias de Bebidas</span></a></li></ul></div></div>
  <div id="body">
  
 <main><div class="wrapper-title"><div class="content"><ert-guests-header class="ng-isolate-scope "><h1><span>Editar Bebidas</span> <button class="button ng-isolate-scope  " ert-can="create_guests" id="div-btnbebidas"  ui-sref="guests.new" href="#/guests/new"><span class="icon icon-plus"></span> <span>Nueva Bebida</span></button><div ert-can="export_guests" class="ng-isolate-scope  "><a class="button-icon ng-isolate-scope " ert-download-file="downloadGuests()" filename="clientes.xls" ng-class="{ loading: submitting }" ng-disabled="submitting" title="Exportar"><span class="icon icon-export"></span></a></div></h1></ert-guests-header></div></div><div class="wrapper">
  <?php include("includes/sidebar-admin.php"); ?>
 <div class="content"><ert-guests-table guests="guests" class="ng-isolate-scope "><div class="data-wrapper">

  <form action="<?php echo $editFormAction; ?>" name="form2" class="form-horizontal" id="form2" method="post" >
  
  
  
  
  
    <div class="form-group">
      <label for="cbe_nombre" class="col-sm-2 control-label">Nombre</label>
      
      <div class="col-sm-8">
        <input name="cbe_nombre" value="<?php echo htmlentities($row_datoscategoriasbebidas['cbe_nombre'], ENT_COMPAT, 'utf-8'); ?>" type="text" class="form-control" id="cbe_nombre" >
        </div>
      
      </div>
    
    <div class="form-group">
      <label for="cbe_imagen"  class="col-sm-2 control-label">Imágen</label>
      
      <div class="col-sm-8">
        <input name="cbe_imagen" value="<?php echo htmlentities($row_datoscategoriasbebidas['cbe_imagen'], ENT_COMPAT, 'utf-8'); ?>" readonly required type="text" class="form-control" id="cbe_imagen" >
       
        </div>
       
      </div>
    

<div class="form-group">
    
      <div class="col-sm-offset-2 col-sm-10">
       
              <input name="button" type="button" class="btn btn-success" id="button" onclick= "javascript:subirimagencategoriabebida();" value="Subir Imagen" /> 
      <a class="link" title="Eliminar Imagen" id="buttoneli"  ><span>Eliminar</span></a>
        </div>
      </div>
    
     <div class="form-group">
      <div class="col-sm-offset-2 col-sm-10">
        <button type="submit" id="myButton"  data-loading-text="Cargando..." class="button button-action" autocomplete="on">
  Guardar
</button>
<script>
  $("button").click(function() {
    var $btn = $(this);
    $btn.button('loading');
    // simulating a timeout
    setTimeout(function () {
        $btn.button('reset');
    }, 1000);
});
$(document).ready(function(){
   $('#buttoneli').click(function(){
          var button = document.getElementById("buttoneli");
$("#myButton").removeAttr("disabled");
$('#cbe_imagen').attr("value", "");
      });
   
});
</script>
        </div>
      </div>
     <input type="hidden" name="MM_update" value="form2">
    <input type="hidden" name="cbe_codigo" value="<?php echo $row_datoscategoriasbebidas['cbe_codigo']; ?>">
    </form>
  
 </div></ert-guests-table></div></div></main>

  <div id="div-resultsbebidas"><aside ui-view="" class="ng-scope "><ert-select-item-clarification class="ng-isolate-scope "><div class="content"><p class="help-select-item"><span class="icon icon-caret-left"></span> <span class="ng-binding ">Selecciona un ítem del listado</span></p></div></ert-select-item-clarification></aside></div></div>



  
  <?php include("includes/prepie.php"); ?>

<script src="bootstrap/js/jquery-1.11.3.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
  <?php include("includes/pie.php"); ?>
  <!-- InstanceEndEditable -->
  </body>
<!-- InstanceEnd --></html>
<?php
mysql_free_result($datoscategoriasbebidas);
?>
