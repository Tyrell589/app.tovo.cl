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
?>
<?php
$varDato_datosbebidas = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosbebidas = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosbebidas = sprintf("SELECT * FROM bebida WHERE bebida.beb_codigo=%s", GetSQLValueString($varDato_datosbebidas, "int"));
$datosbebidas = mysql_query($query_datosbebidas, $conexion_restaurant) or die(mysql_error());
$row_datosbebidas = mysql_fetch_assoc($datosbebidas);
$totalRows_datosbebidas = mysql_num_rows($datosbebidas);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultabebidas = "SELECT * FROM categoriabebida ORDER BY categoriabebida.cbe_nombre ASC";
$consultabebidas = mysql_query($query_consultabebidas, $conexion_restaurant) or die(mysql_error());
$row_consultabebidas = mysql_fetch_assoc($consultabebidas);
$totalRows_consultabebidas = mysql_num_rows($consultabebidas);
?>
<?php
$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}
?>
<?php
if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form1")) {
  $updateSQL = sprintf("UPDATE bebida SET beb_nombre=%s, beb_descripcion=%s, beb_imagen=%s, cbe_codigo=%s, beb_fechavencimiento=%s, beb_stockminimo=%s, beb_stocktotal=%s, beb_precio=%s, beb_estado=%s, beb_vender=%s, beb_control=%s WHERE beb_codigo=%s",
                       GetSQLValueString($_POST['beb_nombre'], "text"),
                       GetSQLValueString($_POST['beb_descripcion'], "text"),
                       GetSQLValueString($_POST['beb_imagen'], "text"),
                       GetSQLValueString($_POST['cbe_codigo'], "int"),
                       GetSQLValueString($_POST['beb_fechavencimiento'], "date"),
                       GetSQLValueString($_POST['beb_stockminimo'], "int"),
                       GetSQLValueString($_POST['beb_stocktotal'], "int"),
                       GetSQLValueString($_POST['beb_precio'], "double"),
                       GetSQLValueString($_POST['beb_estado'], "int"),
                         GetSQLValueString($_POST['beb_vender'], "int"),
                       GetSQLValueString($_POST['beb_control'], "int"),
                       GetSQLValueString($_POST['beb_codigo'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());

  $updateGoTo = "bebidas.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}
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
function subirimagenbebida()
{
  self.name = 'opener';
  remote = open('gestionimagenbebida.php', 'remote', 'width=700,height=350,location=no,scrollbars=yes,menubars=no,toolbars=no,resizable=yes,fullscreen=no, status=yes');
  remote.focus();
  }

</script>
  <script>

function pagoOnChange(sel) {
      if (sel.value=="1"){
           divC = document.getElementById("nCuenta");
           divC.style.display = "";

           divT = document.getElementById("nTargeta");
           divT.style.display = "none";

      }else{

           divC = document.getElementById("nCuenta");
           divC.style.display="none";

           divT = document.getElementById("nTargeta");
           divT.style.display = "";
      }
}
</script>
  <div class="subtop"><div class="subtop-wrapper"><ul class="subtop-tabs" style="height: 4rem;"><li ui-sref-active="active" class=""><a ui-sref="payments" href="platos.php"><span>Mantenimiento de Platos</span></a></li><li ui-sref-active="active" class="active"><a ui-sref="payments" href="bebidas.php"><span>Mantenimiento de Bebidas</span></a></li></ul></div></div>
  <div id="body">
  
 <main><div class="wrapper-title"><div class="content"><ert-guests-header class="ng-isolate-scope "><h1><span>Editar Bebidas</span> <button class="button ng-isolate-scope  " ert-can="create_guests" id="div-btnbebidas"  ui-sref="guests.new" href="#/guests/new"><span class="icon icon-plus"></span> <span>Nueva Bebida</span></button><div ert-can="export_guests" class="ng-isolate-scope  "><a class="button-icon ng-isolate-scope " ert-download-file="downloadGuests()" filename="clientes.xls" ng-class="{ loading: submitting }" ng-disabled="submitting" title="Exportar"><span class="icon icon-export"></span></a></div></h1></ert-guests-header></div></div><div class="wrapper">
  <?php include("includes/sidebar-admin.php"); ?>
 <div class="content"><ert-guests-table guests="guests" class="ng-isolate-scope "><div class="data-wrapper">

        
        
        
        
<form action="<?php echo $editFormAction; ?>" name="form1" class="form-horizontal" id="form1" method="post">
  
  
  <div class="form-group">
    
    <label for="cbe_codigo" class="col-sm-2 control-label required"><span>Categoria</span></label>
    
    <div class="col-sm-8">
     <select name="cbe_codigo"   class="form-control" id="cbe_codigo"> 
        <?php
do {  
?>

            <option value="<?php echo $row_consultabebidas['cbe_codigo']?>" <?php if (!(strcmp($row_consultabebidas['cbe_codigo'], htmlentities($row_datosbebidas['cbe_codigo'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_consultabebidas['cbe_nombre']?></option>

        <?php
} while ($row_consultabebidas = mysql_fetch_assoc($consultabebidas));
  $rows = mysql_num_rows($consultabebidas);
  if($rows > 0) {
      mysql_data_seek($consultabebidas, 0);
	  $row_consultabebidas = mysql_fetch_assoc($consultabebidas);
  }
?>
        </select>
      
      </div>
    
    </div>
  
  <div class="form-group">
    <label for="beb_nombre" class="col-sm-2 control-label required">Nombre<span></span></label>
    
    <div class="col-sm-8">
      <input name="beb_nombre" value="<?php echo htmlentities($row_datosbebidas['beb_nombre'], ENT_COMPAT, ''); ?>"  required="" type="text" class="form-control" id="beb_nombre" >
      </div>
    
    </div>
  <div class="form-group">
    <label for="beb_descripcion" class="col-sm-2 control-label">Descripción</label>
    <div class="col-sm-8">
      <input name="beb_descripcion" value="<?php echo htmlentities($row_datosbebidas['beb_descripcion'], ENT_COMPAT, ''); ?>"  type="text" class="form-control" id="beb_descripcion" >
      </div>
    </div>
  <div class="form-group">
    <label for="beb_imagen"  class="col-sm-2 control-label">Imágen</label>
    
    <div class="col-sm-8">
      <input name="beb_imagen"  value="<?php echo htmlentities($row_datosbebidas['beb_imagen'], ENT_COMPAT, ''); ?>" readonly required type="text" class="form-control" id="beb_imagen" >
      
      </div>
    
    </div>
  
  <div class="form-group">
    
    <div class="col-sm-offset-2 col-sm-10">
      
      <input name="button" type="button" class="btn btn-success" id="button" onclick= "javascript:subirimagenbebida();" value="Subir Imagen" /> 
      
      </div>
    </div>
  
  <div class="form-group">
    <label  for="beb_precio" class="col-sm-2 control-label">Precio</label>
    
    <div class="col-sm-8">
      
      
      <div class="input-group">
        <span class="input-group-addon">$</span>
        <input  min="0" name="beb_precio" step="any"  value="<?php echo htmlentities($row_datosbebidas['beb_precio'], ENT_COMPAT, ''); ?>" required type="number" id="beb_precio" type="number" class="form-control" aria-label="Amount (to the nearest dollar)">
        <span class="input-group-addon">.00</span>
  </div>
      </div>
    
    </div>
  <div class="form-group">
    <label for="beb_estado" class="col-sm-2 control-label required"><span>Estado</span></label>
    
    <div class="col-sm-8">
      <select name="beb_estado" required="" class="form-control" id="beb_estado">
        <option value="1" <?php if (!(strcmp(1, htmlentities($row_datosbebidas['beb_estado'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>Activo</option>
        <option value="0" <?php if (!(strcmp(0, htmlentities($row_datosbebidas['beb_estado'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>Inactivo</option>
        </select>
      </div>
    
    </div>


      <div class="form-group">
    <label for="beb_vender" class="col-sm-2 control-label required" ><span>Permitir vender sin disponibilidad</span></label>
    
    <div class="col-sm-8">
        <select name="beb_control" required="" class="form-control" id="beb_vender">
            <option value="1" <?php if (!(strcmp(1, htmlentities($row_datosbebidas['beb_vender'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>Si</option>
            <option value="0" <?php if (!(strcmp(0, htmlentities($row_datosbebidas['beb_vender'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>No</option>
          </select>
    </div>
    
  </div>

      <div class="form-group">
    <label for="beb_stocktotal" class="col-sm-2 control-label required" ><span>Control de Stock</span></label>
    
    <div class="col-sm-8">
        <select name="beb_control" onChange="pagoOnChange(this)" required="" class="form-control" id="beb_control">
            <option value="1" <?php if (!(strcmp(1, htmlentities($row_datosbebidas['beb_control'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>Si</option>
            <option value="0" <?php if (!(strcmp(0, htmlentities($row_datosbebidas['beb_control'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>No</option>
          </select>
    </div>
    
  </div>
<div id="nCuenta" style="display:<?php 

  if($row_datosbebidas['beb_control']==0 )
  echo "none"; 
  else 
  echo "block"; 
  ?>;">
  <div class="form-group">
    <label for="beb_fechavencimiento"   class="col-sm-2 control-label"><span>F. Vencimiento</span></label>
    
    <div class="col-sm-8">
      <input name="beb_fechavencimiento"   value="<?php echo htmlentities($row_datosbebidas['beb_fechavencimiento'], ENT_COMPAT, ''); ?>"   type="date" class="form-control" id="beb_fechavencimiento" >
      </div>
    
    </div>
  
  
  <div class="form-group">
    <label for="beb_stockminimo" class="col-sm-2 control-label required"><span>Stock Minimo</span></label>
    
    <div class="col-sm-8">
      <input name="beb_stockminimo"  value="<?php echo htmlentities($row_datosbebidas['beb_stockminimo'], ENT_COMPAT, ''); ?>"  min="0"   type="number" class="form-control" id="beb_stockminimo" >
      </div>
    
    </div>
  
  <div class="form-group">
    <label for="beb_stocktotal" class="col-sm-2 control-label required"><span>Stock Total</span></label>
    
    <div class="col-sm-8">
      <input name="beb_stocktotal"  value="<?php echo htmlentities($row_datosbebidas['beb_stocktotal'], ENT_COMPAT, ''); ?>" min="0"   type="number" class="form-control" id="beb_stocktotal" >
      </div>
    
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

</script>
      </div>
    </div>
 <input type="hidden" name="MM_update" value="form1" />
          <input type="hidden" name="beb_codigo" value="<?php echo $row_datosbebidas['beb_codigo']; ?>" />
</form></div></ert-guests-table></div></div></main>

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
