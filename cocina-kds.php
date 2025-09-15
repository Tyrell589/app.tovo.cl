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






if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form8")) {
  $updateSQL = sprintf("UPDATE variable SET  var_retrasapedidos=%s  Where var_codigo=1",
 GetSQLValueString($_POST['var_retrasapedidos'], "text"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());


 $updateGoTo = "cocina-kds.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}


if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form7")) {
  $updateSQL = sprintf("UPDATE variable SET var_sonidokds=%s  Where var_codigo=1",
      $var_sonidokds = isset($_POST['var_sonidokds']) ? 1 : 0);

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result2 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());
  

  $updateGoTo = "cocina-kds.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}

if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form9")) {
  $updateSQL = sprintf("UPDATE variable SET var_estadoscocinakds=%s  Where var_codigo=1",
      $var_estadoscocinakds = isset($_POST['var_estadoscocinakds']) ? 1 : 0);

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result2 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());
  

  $updateGoTo = "cocina-kds.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultavariable = "SELECT *  FROM variable where var_codigo=1";
$consultavariable = mysql_query($query_consultavariable, $conexion_restaurant) or die(mysql_error());
$row_consultavariable = mysql_fetch_assoc($consultavariable);
$totalRows_consultavariable = mysql_num_rows($consultavariable);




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
  $("myButton").click(function() {
    var $btn = $(this);
    $btn.button('loading');
    // simulating a timeout
    setTimeout(function () {
        $btn.button('reset');
    }, 1000);
});

</script>

   <script>
  $("myButton2").click(function() {
    var $btn = $(this);
    $btn.button('loading');
    // simulating a timeout
    setTimeout(function () {
        $btn.button('reset');
    }, 1000);
});
  $("myButton3").click(function() {
    var $btn = $(this);
    $btn.button('loading');
    // simulating a timeout
    setTimeout(function () {
        $btn.button('reset');
    }, 1000);
});

</script>
   <div id="body">
   <ert-admin-kds class="ng-scope  ng-isolate-scope ">
  <main class="admin-kds">
  <div class="wrapper-title"><div class="content"><h1><span>Configuración general</span></h1></div></div>
<div class="wrapper">
  <?php include("includes/sidebar-admin.php"); ?>
 <div class="content"><ert-guests-table guests="guests" class="ng-isolate-scope "><div class="data-wrapper">

   <form action="<?php echo $editFormAction; ?>" name="form8" class="form-horizontal" id="form8" method="post">
   <div class="settings-module">
      <h4>Cocina</h4>
 <div class="settings-wrapper">
      <div class="settings-box">
         <h5>Configurar tiempo de preparación</h5>
         <p class="ng-binding ">Configura los tiempos de preparación de   tus productos de forma individual o según sus respectivas categorías desde la sección <a ui-sref="products" class="ng-binding " href="productoslista.php">Productos.</a></p>
         <p class="ng-binding ">Una vez que se haya cumplido este plazo,   las adiciones en el monitor de cocina pasarán del estado “A tiempo” al estado "Demorado" y se verá resaltado en cada producto con el color rojo.</p>
       <h5 class="ng-binding ">Configurar tiempo de demora</h5>
       <p class="ng-binding ">Configura el tiempo de demora predeterminado para todos tus productos.</p>
       <p class="ng-binding ">Una vez que se haya cumplido este plazo, las adiciones en el monitor   de cocina pasarán del estado “Demorado” al estado "Muy demorado".</p>
         <ul class="list edit">
                  
                  <li><label><span>Minutos de retraso </span><input  min="0" value="<?php echo htmlentities($row_consultavariable['var_retrasapedidos'], ENT_COMPAT, 'utf-8'); ?>" type="number" id="var_retrasapedidos"  name="var_retrasapedidos" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-required ng-valid-minlength ng-valid-maxlength " ></label></li>
               </ul>
          
            <div class="button-container ">
               <ert-button disabled="deliveryAcceptDisabled()" on-click="onAccept()" class="ng-isolate-scope ">
                  <button class="button ng-isolate-scope "  id="myButton"  data-loading-text="Cargando...">
                     <ng-transclude>Guardar</ng-transclude>
                  </button>
               </ert-button>
    

          
            </div>
         </div>
      </div>
   </div>   

      <input type="hidden" name="MM_update" value="form8">
</form>

   <form action="<?php echo $editFormAction; ?>" name="form7" class="form-horizontal" id="form7" method="post">

<div class="settings-module">
   <h4 class="ng-binding ">Alertas</h4>
   <div class="settings-wrapper">
      <div class="settings-box">
   
            <h5 class="ng-binding ">Activar alertas sonoras</h5>
            <p class="ng-binding ">Activa las alertas sonoras para recibir una notificación cada   vez que ingresa un nuevo pedido en el monitor de cocina.</p>
            <ul class="list edit">
               <li><label class="checkbox"><input ng-model="enableTipControl.value" type="checkbox" class="ng-valid ng-dirty ng-valid-parse   ng-touched   ng-not-empty  " name="var_sonidokds" value="1"  id="buttoneli" <?php 
  if ($row_consultavariable['var_sonidokds']==1 )
  echo "checked"; 
else 
  echo ""; ?>> <span class="ng-binding ">Activar alertas sonoras</span></label></li>
            </ul>
            <div class="button-container ">
               <ert-button class="ng-isolate-scope ">
                  <button class="button ng-isolate-scope "  id="myButton2" data-loading-text="Cargando..." >
                     <ng-transclude>Guardar</ng-transclude>
                  </button>
               </ert-button>
               
            </div>
     
      </div>
   </div>
</div>
      <input type="hidden" name="MM_update" value="form7">
</form>

   <form action="<?php echo $editFormAction; ?>" name="form9" class="form-horizontal" id="form9" method="post">
<div class="settings-module ng-scope " ng-if="kdsStatusOrdersEnabledFeature">
   <h4 class="ng-binding ">Estados de pedidos</h4>
   <div class="settings-wrapper">
      <div class="settings-box">

            <h5 class="ng-binding ">Activar estados de pedidos</h5>
            <p class="ng-binding ">Permite a tus camareros conocer en tiempo real cuál es el estado   de sus pedidos. Luego podrán registrarlos como entregados.</p>
            <ul class="list edit status-orders-references-settings">
               <!-- ngRepeat: statusOrder in statusOrders -->
               <li ng-repeat="statusOrder in statusOrders" class="ng-scope ">
                  <!-- ngIf: statusOrder === STATUS_OPTIONS.PENDING --><img alt="Pendiente de preparación" class="icon ng-scope " title="Pendiente de preparación" src="imagenes/cocinakds/icon-status-pending-87676206a9.svg"><!-- end ngIf: statusOrder === STATUS_OPTIONS.PENDING --> <!-- ngIf: statusOrder === STATUS_OPTIONS.IN_COURSE --> <!-- ngIf: statusOrder === STATUS_OPTIONS.READY --><!-- ngIf: statusOrder === STATUS_OPTIONS.SERVED --> <span class="status-orders-label ng-scope  ng-binding " translate="">Pendiente de preparación</span>
               </li>
               <!-- end ngRepeat: statusOrder in statusOrders -->
               <li ng-repeat="statusOrder in statusOrders" class="ng-scope ">
                  <!-- ngIf: statusOrder === STATUS_OPTIONS.PENDING --> <!-- ngIf: statusOrder === STATUS_OPTIONS.IN_COURSE --><img alt="En preparación" class="icon ng-scope " title="En preparación" src="imagenes/cocinakds/icon-status-in-course-c7e55ce7c9.svg"><!-- end ngIf: statusOrder === STATUS_OPTIONS.IN_COURSE --> <!-- ngIf: statusOrder === STATUS_OPTIONS.READY --><!-- ngIf: statusOrder === STATUS_OPTIONS.SERVED --> <span class="status-orders-label ng-scope  ng-binding " translate="">En preparación</span>
               </li>
               <!-- end ngRepeat: statusOrder in statusOrders -->
               <li ng-repeat="statusOrder in statusOrders" class="ng-scope ">
                  <!-- ngIf: statusOrder === STATUS_OPTIONS.PENDING --> <!-- ngIf: statusOrder === STATUS_OPTIONS.IN_COURSE --> <!-- ngIf: statusOrder === STATUS_OPTIONS.READY --><span class="button-icon button-stated item-status-ready ng-scope " ><img alt="Terminado" class="icon"  title="Terminado" src="imagenes/cocinakds/icon-status-ready-simple-acd41fda5e.svg"> </span><!-- end ngIf: statusOrder === STATUS_OPTIONS.READY --><!-- ngIf: statusOrder === STATUS_OPTIONS.SERVED --> <span class="status-orders-label ng-scope  ng-binding " translate="">Terminado. Listo para servir por tus camareros</span>
               </li>
               <!-- end ngRepeat: statusOrder in statusOrders -->
               <li ng-repeat="statusOrder in statusOrders" class="ng-scope ">
                  <!-- ngIf: statusOrder === STATUS_OPTIONS.PENDING --> <!-- ngIf: statusOrder === STATUS_OPTIONS.IN_COURSE --> <!-- ngIf: statusOrder === STATUS_OPTIONS.READY --><!-- ngIf: statusOrder === STATUS_OPTIONS.SERVED --><img alt="Entregado" class="icon ng-scope "  title="Entregado" src="imagenes/cocinakds/icon-status-served-9ec5e6bec8.svg"><!-- end ngIf: statusOrder === STATUS_OPTIONS.SERVED --> <span class="status-orders-label ng-scope  ng-binding " translate="">Entregado</span>
               </li>
               <!-- end ngRepeat: statusOrder in statusOrders -->
            </ul>
            <ul class="list edit">
               <li><label class="checkbox"><input  name="var_estadoscocinakds" value="1"  type="checkbox" class="ng-valid   ng-dirty ng-valid-parse   ng-touched                           ng-not-empty  " <?php 
  if ($row_consultavariable['var_estadoscocinakds']==1 )
  echo "checked"; 
else 
  echo ""; ?>> <span class="ng-binding ">Activar estados de pedidos</span></label></li>
            </ul>
            <div class="button-container">
               <ert-button class="ng-isolate-scope ">
                  <button class="button ng-isolate-scope "  id="myButton3">
                     <ng-transclude>Guardar</ng-transclude>
                  </button>
               </ert-button>
              
            </div>
         
      </div>
   </div>
</div>
      <input type="hidden" name="MM_update" value="form9">
</form>



</div></main>
   </ert-admin-kds">

</div>

  <?php include("includes/prepie.php"); ?>

<script src="bootstrap/js/jquery-1.11.3.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
  <?php include("includes/pie.php"); ?>
  <!-- InstanceEndEditable -->
  </body>
<!-- InstanceEnd --></html>