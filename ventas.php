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
$varDato_datosturnosi = "0";
if (isset($_GET["turnos"])) {
  $varDato_datosturnosi = $_GET["turnos"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosturnosi = sprintf("SELECT * FROM turno WHERE turno.tur_codigo= %s", GetSQLValueString($varDato_datosturnosi, "int"));
$datosturnosi = mysql_query($query_datosturnosi, $conexion_restaurant) or die(mysql_error());
$row_datosturnosi = mysql_fetch_assoc($datosturnosi);
$totalRows_datosturnosi = mysql_num_rows($datosturnosi);





if ( isset($_GET['desde'] ) ){
 if (isset( $row_datosturnosi['tur_inicio'])) {  $inicio=$row_datosturnosi['tur_inicio']; }else {   $inicio='00:00:00';}
  if (isset( $row_datosturnosi['tur_fin'])) {   $fin=$row_datosturnosi['tur_fin']; }else {   $fin='23:59:00';}

} else {
$inicio = '00:00:00'; 
$fin = '23:59:59';


}







$desde=date("Y-m-d");

$usuario=0;
$turnos=0;
$fecha = date('Y-m-j');
$hasta = strtotime ( '+1 day' , strtotime ( $fecha ) ) ;
$hasta = date ( 'Y-m-d' , $hasta );
$fechaorden="";
$hoydia = "";
$hoyd = date("Y/m/d H:i:s");   
$hoydia = date("Y-m-d"); 
$nuevafecha = strtotime ( '+1 day' , strtotime ( $hasta ) ) ;
$nuevafecha = date ( 'd/m/y 00:00:00' , $nuevafecha );

$inicios =  date ( 'H:i' , strtotime($inicio ));
$fins = date ( 'H:i' , strtotime($fin ));

if(isset($_GET["f"])){
    
    $desde = $_GET['desde'];
$hasta = $_GET['hasta'];
 //   $inicio = $_GET['inicio'];
//$fin = $_GET['fin'];

}


if (isset($_REQUEST['desde'])) {
$_GET['desde']; 
} else {
$_GET['desde']= "";
}
if (isset($_REQUEST['hasta'])) {
$_GET['hasta']; 
} else {
$_GET['hasta']= "";
}
if (isset($_REQUEST['usuario'])) {
$_GET['usuario']; 
} else {
$_GET['usuario']= "";
}
if ( isset($_GET['usuario'] ) ){
   $usuario = $_GET['usuario'];
} else {
   $usuario = '';
}

if (isset($_REQUEST['turnos'])) {
$_GET['turnos']; 
} else {
$_GET['turnos']= "";
}
if ( isset($_GET['turnos'] ) ){
   $turnos = $_GET['turnos'];
} else {
   $turnos = '';
}
if (isset($_REQUEST['inicio'])) {
$_GET['inicio']; 
} else {
$_GET['inicio']= "";
}
if (isset($_REQUEST['fin'])) {
$_GET['fin']; 
} else {
$_GET['fin']= "";
}
//COMPROBAMOS QUE LAS FECHAS EXISTAN
if(isset($desde)==false){
  $desde = $hasta;
}

if(isset($hasta)==false){
  $hasta = $desde;
}
if(isset($inicio)==false){
  $inicio = $fin;
}

if(isset($fin)==false){
  $fin = $inicio;
}
//orden.usu_codigo  like '%$usuario%' and ord_hora BETWEEN '$inicio' AND '$fin'
//orden.usu_codigo  like '%$usuario%' and ord_hora >= '$inicio' <= '$fin'
//ord_hora BETWEEN '$inic' and '$fina' 
//if($inicio<=ord_hora AND ord_hora<=$fin){
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventas = "SELECT * FROM orden where  orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta'  and  ord_hora BETWEEN '$inicio' AND '$fin' or ord_fecha BETWEEN '$desde' AND '$hasta' and    ord_hora BETWEEN '$inicio' AND '$fin'   and orden.usu_codigo  like '%$usuario%'   ORDER BY orden.ord_fecha DESC";
$datosventas = mysql_query($query_datosventas, $conexion_restaurant) or die(mysql_error());
$row_datosventas = mysql_fetch_assoc($datosventas);
$totalRows_datosventas = mysql_num_rows($datosventas);



mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventasregistros = "SELECT * FROM orden where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta'  and  ord_hora BETWEEN '$inicio' AND '$fin' and flg_del=1 or ord_fecha BETWEEN '$desde' AND '$hasta'  and  ord_hora BETWEEN '$inicio' AND '$fin'  and orden.usu_codigo  like '%$usuario%' and  flg_del=1 ORDER BY orden.ord_fecha DESC";
$datosventasregistros = mysql_query($query_datosventasregistros, $conexion_restaurant) or die(mysql_error());
$row_datosventasregistros = mysql_fetch_assoc($datosventasregistros);
$totalRows_datosventasregistros = mysql_num_rows($datosventasregistros);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventas2 = "SELECT * FROM orden where  orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' or ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%' ORDER BY orden.ord_fecha ASC";
$datosventas2 = mysql_query($query_datosventas2, $conexion_restaurant) or die(mysql_error());
$row_datosventas2 = mysql_fetch_assoc($datosventas2);
$totalRows_datosventas2 = mysql_num_rows($datosventas2);
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosestadomesas = "SELECT * FROM mesa";
$datosestadomesas = mysql_query($query_datosestadomesas, $conexion_restaurant) or die(mysql_error());
$row_datosestadomesas = mysql_fetch_assoc($datosestadomesas);
$totalRows_datosestadomesas = mysql_num_rows($datosestadomesas);



mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventasper = "SELECT sum(ord_personas) as suma from orden where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and flg_del=1    or ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo like '%$usuario%' and flg_del=1 ";
$datosventasper = mysql_query($query_datosventasper, $conexion_restaurant) or die(mysql_error());
$row_datosventasper = mysql_fetch_assoc($datosventasper);
$totalRows_datosventasper = mysql_num_rows($datosventasper);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotal = "SELECT sum(ord_total) as suma1 from orden  where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta'  and  ord_hora BETWEEN '$inicio' AND '$fin' and flg_del=1  or ord_fecha BETWEEN '$desde' AND '$hasta'  and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%'  and flg_del=1";
$datosventastotal = mysql_query($query_datosventastotal, $conexion_restaurant) or die(mysql_error());
$row_datosventastotal = mysql_fetch_assoc($datosventastotal);
$totalRows_datosventastotal = mysql_num_rows($datosventastotal);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalpro = "SELECT sum(ord_propina) as suma1 from orden  where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and flg_del=1 and ord_estado=1 or ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%' and flg_del=1 and ord_estado=1";
$datosventastotalpro = mysql_query($query_datosventastotalpro, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalpro = mysql_fetch_assoc($datosventastotalpro);
$totalRows_datosventastotalpro = mysql_num_rows($datosventastotalpro);




//calculo de costo envio 
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotaleproenvio = "SELECT sum(ord_costoenvio) as suma1 from orden  where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and flg_del=1 and ord_estado=1 and ord_delivery=1 or flg_del=1  and ord_fecha='$desde' or ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%' and flg_del=1  and ord_estado=1";
$datosventastotaleproenvio = mysql_query($query_datosventastotaleproenvio, $conexion_restaurant) or die(mysql_error());
$row_datosventastotaleproenvio = mysql_fetch_assoc($datosventastotaleproenvio);
$totalRows_datosventastotaleproenvio = mysql_num_rows($datosventastotaleproenvio);


//termina calculo de costo envio

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultausuario = "SELECT * FROM usuario where rol_codigo!=4 ORDER BY usuario.usu_nombre ASC";
$consultausuario = mysql_query($query_consultausuario, $conexion_restaurant) or die(mysql_error());
$row_consultausuario = mysql_fetch_assoc($consultausuario);
$totalRows_consultausuario = mysql_num_rows($consultausuario);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultacliente = "SELECT * FROM cliente ORDER BY cliente.cli_nombre ASC";
$consultacliente = mysql_query($query_consultacliente, $conexion_restaurant) or die(mysql_error());
$row_consultacliente = mysql_fetch_assoc($consultacliente);
$totalRows_consultacliente = mysql_num_rows($consultacliente);


//CONSULTA TURNOS

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultaturnos = "SELECT * FROM turno ORDER BY turno.tur_nombre ASC";
$consultaturnos = mysql_query($query_consultaturnos, $conexion_restaurant) or die(mysql_error());
$row_consultaturnos = mysql_fetch_assoc($consultaturnos);
$totalRows_consultaturnos = mysql_num_rows($consultaturnos);

//CONSULTA DE ADICIONES CANCELADAS 16/04/2024

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventascancel = "SELECT sum(orp_cantidad) as suma,sum(orp_precio) as suma1 from orden INNER JOIN ordenproducto ON orden.ord_codigo=ordenproducto.ord_codigo  where orden.usu_codigo  like '%$usuario%' and  orden.ord_fecha BETWEEN '$desde' AND '$hasta' and  orden.ord_hora BETWEEN '$inicio' AND '$fin' and orden.flg_del=1 AND ordenproducto.orp_eliminadoporusuario=1   or orden.ord_fecha BETWEEN '$desde' AND '$hasta' and  orden.ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo like '%$usuario%' and orden.flg_del=1 AND ordenproducto.orp_eliminadoporusuario=1";
$datosventascancel = mysql_query($query_datosventascancel, $conexion_restaurant) or die(mysql_error());
$row_datosventascancel = mysql_fetch_assoc($datosventascancel);
$totalRows_datosventascancel = mysql_num_rows($datosventascancel);


// mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
// $query_datosventascancelord = "SELECT sum(orp_cantidad) as suma2,sum(orp_precio) as suma3 from orden INNER JOIN ordenproducto ON orden.ord_codigo=ordenproducto.ord_codigo  where orden.usu_codigo  like '%$usuario%' and  orden.ord_fecha BETWEEN '$desde' AND '$hasta' and  orden.ord_hora BETWEEN '$inicio' AND '$fin' and orden.flg_del=0    or orden.ord_fecha BETWEEN '$desde' AND '$hasta' and  orden.ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo like '%$usuario%' and orden.flg_del=0 ";
// $datosventascancelord = mysql_query($query_datosventascancelord, $conexion_restaurant) or die(mysql_error());
// $row_datosventascancelord = mysql_fetch_assoc($datosventascancelord);
// $totalRows_datosventascancelord = mysql_num_rows($datosventascancelord);
//CONSULTA DE ADICIONES CANCELADAS 16/04/2024
?>
<?php


 if(ObtenerRolListarVentas($_SESSION['MM_IdRol']) == "0" ) 
            { 
             header ("Location: acceso-prohibido.php");
            } 
            else
            { 
                
            } 
?>
<!DOCTYPE html>
<html lang="es"><!-- InstanceBegin template="/Templates/principal.dwt.php" codeOutsideHTMLIsLocked="false" -->
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
 <meta content="width=device-width,minimum-scale=1,maximum-scale=1" name="viewport">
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
rc=confirm("?Seguro que desea eliminar?");
return rc;
}
// function mostrar(id) {

//       if (id == "0") {
        
//           window.location = "ventas.php";
//     }
//       if (id != "0") {
// $("select option[value=0]").text("Todos");
//      //  $('#turnos0').val("0")
//     }

// }
</script>
  <div class="subtop"><div class="subtop-wrapper"><ul class="subtop-tabs" style="height: 4rem;"><li ert-can="list_stock" ui-sref-active="active" class="ng-isolate-scope  active   "><a ui-sref="ventas" href="ventas.php"><span>Ventas</span></a></li>
<li ert-can-state="cashMovements" ui-sref-active="active" class="ng-isolate-scope"><a ui-sref="cashMovements" href="movimientos-dinero.php"><span>Movimientos de Caja</span></a></li>
<li ert-can-state="cashMovements" ui-sref-active="active" class="ng-isolate-scope"><a ui-sref="cashMovements" href="arqueo-dinero.php"><span>Arqueos de Caja</span></a></li>
<li ert-can-state="cashMovements" ui-sref-active="active" class="ng-isolate-scope"><a ui-sref="cashMovements" href="propinas.php"><span>Propinas</span></a></li>


  </ul></div></div>
  
  
  
  <div id="body">
  
  <?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
$hoy = date("d/m/Y");                   // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
?>
<?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
          
$row_datosventas2 = isset($row_datosventas2) && is_array($row_datosventas2) ? $row_datosventas2['ord_fecha'] : null;

$newDate = date("d/m/y 00:00", strtotime($desde));    
$newDate2 = date("d/m/y 00:00", strtotime($hasta));      
$hoyd = date("Y/m/d H:i:s");   
$hoydia = date("Y-m-d 00:00"); 
$nuevafecha = strtotime ( '+1 day' , strtotime ( $hasta ) ) ;
$nuevafecha = date ( 'd/m/y 00:00' , $nuevafecha );
 
$nuevafecha;                  // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
?>
  <?php $row_ticketpromedio  =0; ?>
<?php 
if(($row_datosventasper!=0) && isset($row_datosventasper['suma']) && $row_datosventasper['suma'] != 0) { 

$row_ticketpromedio  = ($row_ticketpromedio + $row_datosventastotal['suma1'])/$row_datosventasper['suma'];


}
else{
//do something else if it is zero
} ?>
<main ert-infinite-scroll="" when-scrolled="addNextPageData()" class="ng-isolate-scope "><div class="content"><h1><span>Ventas</span><!-- <a target="_blank" href="javascript:reportePDF();" class="btn btn-s-md btn-danger btn-sm"><i class="fa fa-external-link"></i>  Exportar</a> --><div ert-can="export_sales" class="ng-isolate-scope  "><a class="button-icon ng-isolate-scope "  href="javascript:reportePDF();" title="Exportar"><span class="icon icon-export"></span></a></div></h1><div class="data-header"><div ert-can="list_sales" class="ng-isolate-scope  "><ert-select-date date-columns="dateColumns" ng-model="dateFilter" on-change="loadData()" class="ng-pristine  ng-untouched  ng-valid  ng-isolate-scope "><div class="data-filter"><div class="data-filter-icon"><div class="icon icon-linecons-calendar"></div></div><div class="data-filter-controls"><!-- ngIf: dateColumns -->


<!-- end ngIf: dateColumns --><div class="data-filter-options"><div class="label-wrapper"><form  name="form1" id="form1" method="get"  action=""><label  class="ng-hide "><span>Desde:</span> <input  name="desde" id="bd-desde" value="<?php echo $desde;?>" class="input ng-pristine  ng-untouched  ng-valid "   type="date"></label>


<label  class="ng-hide "><span>Hasta:</span> <input name="hasta"  id="bd-hasta"   class="input ng-pristine  ng-untouched  ng-valid "  value="<?php echo $hasta;?>" ng-change="refreshDate()" ng-model="model.t1"  type="date"></label>

<label><select  name="turnos" id="turnos" onChange="mostrar(this.value);" class="input ng-pristine   ng-valid  ng-empty  ng-touched  " ><option  value="0" id="turnos0"  class="input ng-pristine   ng-valid  ng-empty  ng-touched "  ><?php if ($_GET['turnos']==0)  { echo "Turno"; }else {echo "Todos";}?></option>

<?php
do {  
?>
        

<option value="<?php echo $row_consultaturnos['tur_codigo']?>" <?php if ($turnos==$row_consultaturnos['tur_codigo']) {echo "SELECTED";} ?>><?php echo $row_consultaturnos['tur_nombre']?></option>

              <?php
} while ($row_consultaturnos = mysql_fetch_assoc($consultaturnos));
  $rows = mysql_num_rows($consultaturnos);
  if($rows > 0) {
      mysql_data_seek($consultaturnos, 0);
    $row_consultaturnos = mysql_fetch_assoc($consultaturnos);
  }
?>

</select></label>

<label class="ng-hide ">
<select  name="usuario" id="bs-prod" class="input ng-pristine  ng-untouched  ng-valid " ><option  value="" class="ng-binding    ng-hide "  >Cam / Rep</option>

<?php
do {  
?>
        

<option value="<?php echo $row_consultausuario['usu_codigo']?>" <?php if ($usuario==$row_consultausuario['usu_codigo']) {echo "SELECTED";} ?>><?php echo $row_consultausuario['usu_login']?></option>

              <?php
} while ($row_consultausuario = mysql_fetch_assoc($consultausuario));
  $rows = mysql_num_rows($consultausuario);
  if($rows > 0) {
      mysql_data_seek($consultausuario, 0);
    $row_consultausuario = mysql_fetch_assoc($consultausuario);
  }
?>

</select>
</label>

</div>

<ert-button   class="button-light ng-isolate-scope ">

               <button class="button ng-isolate-scope " type="submit"  name="f"  id="f" data-loading-text="Cargando...">
                  <ng-transclude>Consultar Ventas</ng-transclude>
               </button>
            </ert-button>

</form>



</div></div></div></ert-select-date></div>


<div ert-can="view_sales_summary" class="ng-isolate-scope  "><ert-sales-summary date-filter="::dateFilter" options-filter="::optionsFilter" sales-summary="salesSummary" class="ng-isolate-scope "><div class="data-summary extended " ng-class="{ extended: extended }"><p><em><i ng-show="dateFilter.t1" class="">Del <ert-datetime date="dateFilter.t1" class="ng-binding  ng-isolate-scope "><?php echo $newDate; ?> hs</ert-datetime></i> <i ng-show="dateFilter.t2" class="">al <ert-datetime date="dateFilter.t2" class="ng-binding  ng-isolate-scope "><?php echo $newDate2; ?> hs</ert-datetime></i></em><?php
if (isset($row_datosturnosi['tur_inicio']) )
{
?>
 <em ng-show="dateFilter.s1" class=""><i class="ng-binding ">Entre las </i><i class="ng-binding "><?php if (isset( $row_datosturnosi['tur_inicio'])) { echo $inicios; }else { echo '00:00';}?> hs </i><i class="ng-binding ">y las <?php if (isset( $row_datosturnosi['tur_fin'])) { echo $fins; }else { echo '00:00';}?> hs </i></em>
<?php
  }
  else 
 { ?>
<?php }?> <em class="ng-binding "><?php echo $totalRows_datosventasregistros;?> registros</em></p><p><span>Personas</span> <strong class="ng-binding "><?php echo $row_datosventasper['suma']; ?></strong></p><p><span>Ticket promedio</span> <strong class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_ticketpromedio, 2, ',', '.'); ?></strong></p><p><span>Total</span> <strong class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventastotal['suma1'], 2, ',', '.'); ?> </strong></p>
<button type="button" data-toggle="collapse" data-target="#collapseExample" aria-expanded="false" aria-controls="collapseExample" class="button-extend" ng-click="toggleExtension()"><span>Más información</span> <span class="glyphicon glyphicon-chevron-down"></span></button>

</div>

<div class="collapse" id="collapseExample">

<div class="data-summary-extension " style="
    max-height: 40rem;
    border-bottom-width: 1px;
"><div class="data-summary-extension-options">
<ul>
<li  class="active "><a  data-toggle="tab" href="#ventas" >Medios de pago</a></li>
<li  class=""><a data-toggle="tab" href="#cancelaciones">Cancelaciones</a></li>
<li  class=""><a data-toggle="tab" href="#propinas">Propinas</a></li>
<li  class=""><a data-toggle="tab" href="#costoenvio">Costos de envío</a></li>

</ul></div>

   <div class="tab-content" style="
    width: 83%;
">
  <div id="ventas" class="tab-pane fade in active">
<div class="data-summary-extension-content" >
  <ul  class="list show">
  <?php
//MUESTRA MEDIOS DE PAGO QUE SOLO EXISTEN EN VENTAS
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultatipopagosv = "SELECT * FROM tipopago WHERE 
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago=tipopago.tpa_codigo and ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin') OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago2=tipopago.tpa_codigo  and ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin') OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago3=tipopago.tpa_codigo and ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin') OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago4=tipopago.tpa_codigo and ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin') OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago5=tipopago.tpa_codigo and ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin') OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago6=tipopago.tpa_codigo and ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin') OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago7=tipopago.tpa_codigo and ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin') OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago8=tipopago.tpa_codigo and ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin') OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago9=tipopago.tpa_codigo and ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin') OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago10=tipopago.tpa_codigo and ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin') OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago11=tipopago.tpa_codigo and ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin') OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago12=tipopago.tpa_codigo and ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin') OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago13=tipopago.tpa_codigo and ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin') OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago14=tipopago.tpa_codigo and ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin') OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago15=tipopago.tpa_codigo and ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin')

 ORDER BY tipopago.tpa_codigo ASC";
$consultatipopagosv = mysql_query($query_consultatipopagosv, $conexion_restaurant) or die(mysql_error());
$row_consultatipopagosv = mysql_fetch_assoc($consultatipopagosv);
$totalRows_consultatipopagosv = mysql_num_rows($consultatipopagosv);


    if($row_consultatipopagosv) { do { 


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotale = "SELECT  sum(ord_totalpago1)  as suma1 from orden  where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin'  and flg_del=1 and ord_tipopago='".$row_consultatipopagosv['tpa_codigo']."' and ord_estado=1 or flg_del=1 and ord_fecha='$desde' or ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%' and flg_del=1 and ord_tipopago='".$row_consultatipopagosv['tpa_codigo']."' and ord_estado=1";
$datosventastotale = mysql_query($query_datosventastotale, $conexion_restaurant) or die(mysql_error());
$row_datosventastotale = mysql_fetch_assoc($datosventastotale);
$totalRows_datosventastotale = mysql_num_rows($datosventastotale);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex = "SELECT  sum( (ord_totalpago2) ) as suma1 from orden  where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin'  and flg_del=1 and ord_tipopago2='".$row_consultatipopagosv['tpa_codigo']."' and ord_estado=1 or flg_del=1 and ord_fecha='$desde' or ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%' and flg_del=1 and ord_tipopago2='".$row_consultatipopagosv['tpa_codigo']."' and ord_estado=1";
$datosventastotalex = mysql_query($query_datosventastotalex, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex = mysql_fetch_assoc($datosventastotalex);
$totalRows_datosventastotalex = mysql_num_rows($datosventastotalex);

//PAGO 3
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex3 = "SELECT  sum( (ord_totalpago3) ) as suma1 from orden  where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta'  and  ord_hora BETWEEN '$inicio' AND '$fin' and flg_del=1 and ord_tipopago3='".$row_consultatipopagosv['tpa_codigo']."' and ord_estado=1 or flg_del=1 and ord_fecha='$desde' or ord_fecha BETWEEN '$desde' AND '$hasta'  and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%' and flg_del=1 and ord_tipopago3='".$row_consultatipopagosv['tpa_codigo']."' and ord_estado=1";
$datosventastotalex3 = mysql_query($query_datosventastotalex3, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex3 = mysql_fetch_assoc($datosventastotalex3);
$totalRows_datosventastotalex3 = mysql_num_rows($datosventastotalex3);

//PAGO 4
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex4 = "SELECT  sum( (ord_totalpago4) ) as suma1 from orden  where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta'  and  ord_hora BETWEEN '$inicio' AND '$fin'  and flg_del=1 and ord_tipopago4='".$row_consultatipopagosv['tpa_codigo']."' and ord_estado=1 or flg_del=1 and ord_fecha='$desde' or ord_fecha BETWEEN '$desde' AND '$hasta'  and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%' and flg_del=1 and ord_tipopago4='".$row_consultatipopagosv['tpa_codigo']."' and ord_estado=1";
$datosventastotalex4 = mysql_query($query_datosventastotalex4, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex4 = mysql_fetch_assoc($datosventastotalex4);
$totalRows_datosventastotalex4 = mysql_num_rows($datosventastotalex4);

//PAGO 5
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex5 = "SELECT  sum( (ord_totalpago5) ) as suma1 from orden  where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta'  and  ord_hora BETWEEN '$inicio' AND '$fin' and flg_del=1 and ord_tipopago5='".$row_consultatipopagosv['tpa_codigo']."' and ord_estado=1 or flg_del=1 and ord_fecha='$desde' or ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%' and flg_del=1 and ord_tipopago5='".$row_consultatipopagosv['tpa_codigo']."' and ord_estado=1";
$datosventastotalex5 = mysql_query($query_datosventastotalex5, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex5 = mysql_fetch_assoc($datosventastotalex5);
$totalRows_datosventastotalex5 = mysql_num_rows($datosventastotalex5);

//PAGO 6
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex6 = "SELECT  sum( (ord_totalpago6) ) as suma1 from orden  where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin'  and flg_del=1 and ord_tipopago6='".$row_consultatipopagosv['tpa_codigo']."' and ord_estado=1 or flg_del=1 and ord_fecha='$desde' or ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%' and flg_del=1 and ord_tipopago6='".$row_consultatipopagosv['tpa_codigo']."' and ord_estado=1";
$datosventastotalex6 = mysql_query($query_datosventastotalex6, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex6 = mysql_fetch_assoc($datosventastotalex6);
$totalRows_datosventastotalex6 = mysql_num_rows($datosventastotalex6); 

//PAGO 7
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex7 = "SELECT  sum( (ord_totalpago7) ) as suma1 from orden  where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta'  and  ord_hora BETWEEN '$inicio' AND '$fin' and flg_del=1 and ord_tipopago7='".$row_consultatipopagosv['tpa_codigo']."' and ord_estado=1 or flg_del=1 and ord_fecha='$desde' or ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%' and flg_del=1 and ord_tipopago7='".$row_consultatipopagosv['tpa_codigo']."' and ord_estado=1";
$datosventastotalex7 = mysql_query($query_datosventastotalex7, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex7 = mysql_fetch_assoc($datosventastotalex7);
$totalRows_datosventastotalex7 = mysql_num_rows($datosventastotalex7); 

//PAGO 8
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex8 = "SELECT  sum( (ord_totalpago8) ) as suma1 from orden  where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin'  and flg_del=1 and ord_tipopago8='".$row_consultatipopagosv['tpa_codigo']."' and ord_estado=1 or flg_del=1 and ord_fecha='$desde' or ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%' and flg_del=1 and ord_tipopago8='".$row_consultatipopagosv['tpa_codigo']."' and ord_estado=1";
$datosventastotalex8 = mysql_query($query_datosventastotalex8, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex8 = mysql_fetch_assoc($datosventastotalex8);
$totalRows_datosventastotalex8 = mysql_num_rows($datosventastotalex8);


//PAGO 9
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex9 = "SELECT  sum( (ord_totalpago9) ) as suma1 from orden  where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin'  and flg_del=1 and ord_tipopago9='".$row_consultatipopagosv['tpa_codigo']."' and ord_estado=1 or flg_del=1 and ord_fecha='$desde' or ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%' and flg_del=1 and ord_tipopago9='".$row_consultatipopagosv['tpa_codigo']."' and ord_estado=1";
$datosventastotalex9 = mysql_query($query_datosventastotalex9, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex9= mysql_fetch_assoc($datosventastotalex9);
$totalRows_datosventastotalex9 = mysql_num_rows($datosventastotalex9);

//PAGO 3
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex10 = "SELECT  sum( (ord_totalpago10) ) as suma1 from orden  where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta'  and  ord_hora BETWEEN '$inicio' AND '$fin' and flg_del=1 and ord_tipopago10='".$row_consultatipopagosv['tpa_codigo']."' and ord_estado=1 or flg_del=1 and ord_fecha='$desde' or ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%' and flg_del=1 and ord_tipopago10='".$row_consultatipopagosv['tpa_codigo']."' and ord_estado=1";
$datosventastotalex10 = mysql_query($query_datosventastotalex10, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex10 = mysql_fetch_assoc($datosventastotalex10);
$totalRows_datosventastotalex10 = mysql_num_rows($datosventastotalex10);


//PAGO 11
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex11 = "SELECT  sum( (ord_totalpago11) ) as suma1 from orden  where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta'  and  ord_hora BETWEEN '$inicio' AND '$fin' and flg_del=1 and ord_tipopago11='".$row_consultatipopagosv['tpa_codigo']."' and ord_estado=1 or flg_del=1 and ord_fecha='$desde' or ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%' and flg_del=1 and ord_tipopago11='".$row_consultatipopagosv['tpa_codigo']."' and ord_estado=1";
$datosventastotalex11 = mysql_query($query_datosventastotalex11, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex11 = mysql_fetch_assoc($datosventastotalex11);
$totalRows_datosventastotalex11= mysql_num_rows($datosventastotalex11);


//PAGO 12
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex12 = "SELECT  sum( (ord_totalpago12) ) as suma1 from orden  where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin'  and flg_del=1 and ord_tipopago12='".$row_consultatipopagosv['tpa_codigo']."' and ord_estado=1 or flg_del=1 and ord_fecha='$desde' or ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%' and flg_del=1 and ord_tipopago12='".$row_consultatipopagosv['tpa_codigo']."' and ord_estado=1";
$datosventastotalex12 = mysql_query($query_datosventastotalex12, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex12 = mysql_fetch_assoc($datosventastotalex12);
$totalRows_datosventastotalex12 = mysql_num_rows($datosventastotalex12);


//PAGO 13
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex13 = "SELECT  sum( (ord_totalpago13) ) as suma1 from orden  where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin'  and flg_del=1 and ord_tipopago13='".$row_consultatipopagosv['tpa_codigo']."' and ord_estado=1 or flg_del=1 and ord_fecha='$desde' or ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%' and flg_del=1 and ord_tipopago13='".$row_consultatipopagosv['tpa_codigo']."' and ord_estado=1";
$datosventastotalex13 = mysql_query($query_datosventastotalex13, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex13 = mysql_fetch_assoc($datosventastotalex13);
$totalRows_datosventastotalex13 = mysql_num_rows($datosventastotalex13); 

//PAGO 14
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex14 = "SELECT  sum( (ord_totalpago14) ) as suma1 from orden  where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin'  and flg_del=1 and ord_tipopago14='".$row_consultatipopagosv['tpa_codigo']."' and ord_estado=1 or flg_del=1 and ord_fecha='$desde' or ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%' and flg_del=1 and ord_tipopago14='".$row_consultatipopagosv['tpa_codigo']."' and ord_estado=1";
$datosventastotalex14 = mysql_query($query_datosventastotalex14, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex14 = mysql_fetch_assoc($datosventastotalex14);
$totalRows_datosventastotalex14 = mysql_num_rows($datosventastotalex14);

//PAGO 15
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex15 = "SELECT  sum( (ord_totalpago15) ) as suma1 from orden  where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin'  and flg_del=1 and ord_tipopago15='".$row_consultatipopagosv['tpa_codigo']."' and ord_estado=1 or flg_del=1 and ord_fecha='$desde' or ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%' and flg_del=1 and ord_tipopago15='".$row_consultatipopagosv['tpa_codigo']."' and ord_estado=1";
$datosventastotalex15 = mysql_query($query_datosventastotalex15, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex15 = mysql_fetch_assoc($datosventastotalex15);
$totalRows_datosventastotalex15 = mysql_num_rows($datosventastotalex15);
   ?>

    <li class="ng-scope "><label><span class="ng-binding "><?php echo $row_consultatipopagosv['tpa_nombre']?></span> <strong class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventastotale['suma1']+$row_datosventastotalex['suma1']+$row_datosventastotalex3['suma1']+$row_datosventastotalex4['suma1']+$row_datosventastotalex5['suma1']+$row_datosventastotalex6['suma1']+$row_datosventastotalex7['suma1']+$row_datosventastotalex8['suma1']+$row_datosventastotalex9['suma1']+$row_datosventastotalex10['suma1']+$row_datosventastotalex11['suma1']+$row_datosventastotalex12['suma1']+$row_datosventastotalex13['suma1']+$row_datosventastotalex14['suma1']+$row_datosventastotalex15['suma1'], 2, ',', '.'); ?></strong></label></li>

  <?php } while ($row_consultatipopagosv = mysql_fetch_assoc($consultatipopagosv)); }
    else  echo  "<p  class='ng-scope'><em>No hay datos para mostrar</em></p>" ?>

  </ul>

  <ul class="data-summary-graph"><!-- ngRepeat: payment in salesSummary.payments -->
 <?php

//MUESTRA MEDIOS DE PAGO QUE SOLO EXISTEN EN VENTAS PARA GRAFT
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultatipopagosvg = "SELECT * FROM tipopago WHERE 
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago=tipopago.tpa_codigo and ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin') OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago2=tipopago.tpa_codigo  and ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin') OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago3=tipopago.tpa_codigo and ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin') OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago4=tipopago.tpa_codigo and ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin') OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago5=tipopago.tpa_codigo and ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin') OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago6=tipopago.tpa_codigo and ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin') OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago7=tipopago.tpa_codigo and ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin') OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago8=tipopago.tpa_codigo and ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin') OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago9=tipopago.tpa_codigo and ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin') OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago10=tipopago.tpa_codigo and ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin') OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago11=tipopago.tpa_codigo and ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin') OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago12=tipopago.tpa_codigo and ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin') OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago13=tipopago.tpa_codigo and ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin') OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago14=tipopago.tpa_codigo and ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin') OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago15=tipopago.tpa_codigo and ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin')

 ORDER BY tipopago.tpa_codigo ASC";
$consultatipopagosvg = mysql_query($query_consultatipopagosvg, $conexion_restaurant) or die(mysql_error());
$row_consultatipopagosvg = mysql_fetch_assoc($consultatipopagosvg);
$totalRows_consultatipopagosvg = mysql_num_rows($consultatipopagosvg);

  if($row_consultatipopagosvg) { do { 

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotaleg = "SELECT  sum(ord_totalpago1)  as suma1 from orden  where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta'  and  ord_hora BETWEEN '$inicio' AND '$fin' and flg_del=1 and ord_tipopago='".$row_consultatipopagosvg['tpa_codigo']."' and ord_estado=1 or flg_del=1 and ord_fecha='$desde' or ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%' and flg_del=1 and ord_tipopago='".$row_consultatipopagosvg['tpa_codigo']."' and ord_estado=1";
$datosventastotaleg = mysql_query($query_datosventastotaleg, $conexion_restaurant) or die(mysql_error());
$row_datosventastotaleg = mysql_fetch_assoc($datosventastotaleg);
$totalRows_datosventastotaleg = mysql_num_rows($datosventastotaleg);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalexg = "SELECT  sum( (ord_totalpago2) ) as suma1 from orden  where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin'  and flg_del=1 and ord_tipopago2='".$row_consultatipopagosvg['tpa_codigo']."' and ord_estado=1 or flg_del=1 and ord_fecha='$desde' or ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%' and flg_del=1 and ord_tipopago2='".$row_consultatipopagosvg['tpa_codigo']."' and ord_estado=1";
$datosventastotalexg = mysql_query($query_datosventastotalexg, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalexg = mysql_fetch_assoc($datosventastotalexg);
$totalRows_datosventastotalexg = mysql_num_rows($datosventastotalexg);

//PAGO 3
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex3g = "SELECT  sum( (ord_totalpago3) ) as suma1 from orden  where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin'  and flg_del=1 and ord_tipopago3='".$row_consultatipopagosvg['tpa_codigo']."' and ord_estado=1 or flg_del=1 and ord_fecha='$desde' or ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%' and flg_del=1 and ord_tipopago3='".$row_consultatipopagosvg['tpa_codigo']."' and ord_estado=1";
$datosventastotalex3g = mysql_query($query_datosventastotalex3g, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex3g = mysql_fetch_assoc($datosventastotalex3g);
$totalRows_datosventastotalex3g = mysql_num_rows($datosventastotalex3g);

//PAGO 4
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex4g = "SELECT  sum( (ord_totalpago4) ) as suma1 from orden  where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta'  and  ord_hora BETWEEN '$inicio' AND '$fin' and flg_del=1 and ord_tipopago4='".$row_consultatipopagosvg['tpa_codigo']."' and ord_estado=1 or flg_del=1 and ord_fecha='$desde' or ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%' and flg_del=1 and ord_tipopago4='".$row_consultatipopagosvg['tpa_codigo']."' and ord_estado=1";
$datosventastotalex4g = mysql_query($query_datosventastotalex4g, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex4g = mysql_fetch_assoc($datosventastotalex4g);
$totalRows_datosventastotalex4g = mysql_num_rows($datosventastotalex4g);

//PAGO 5
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex5g = "SELECT  sum( (ord_totalpago5) ) as suma1 from orden  where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta'  and  ord_hora BETWEEN '$inicio' AND '$fin' and flg_del=1 and ord_tipopago5='".$row_consultatipopagosvg['tpa_codigo']."' and ord_estado=1 or flg_del=1 and ord_fecha='$desde' or ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%' and flg_del=1 and ord_tipopago5='".$row_consultatipopagosvg['tpa_codigo']."' and ord_estado=1";
$datosventastotalex5g = mysql_query($query_datosventastotalex5g, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex5g = mysql_fetch_assoc($datosventastotalex5g);
$totalRows_datosventastotalex5g = mysql_num_rows($datosventastotalex5g);

//PAGO 6
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex6g = "SELECT  sum( (ord_totalpago6) ) as suma1 from orden  where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin'  and flg_del=1 and ord_tipopago6='".$row_consultatipopagosvg['tpa_codigo']."' and ord_estado=1 or flg_del=1 and ord_fecha='$desde' or ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%' and flg_del=1 and ord_tipopago6='".$row_consultatipopagosvg['tpa_codigo']."' and ord_estado=1";
$datosventastotalex6g = mysql_query($query_datosventastotalex6g, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex6g = mysql_fetch_assoc($datosventastotalex6g);
$totalRows_datosventastotalex6g = mysql_num_rows($datosventastotalex6g); 

//PAGO 7
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex7g = "SELECT  sum( (ord_totalpago7) ) as suma1 from orden  where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta'  and  ord_hora BETWEEN '$inicio' AND '$fin' and flg_del=1 and ord_tipopago7='".$row_consultatipopagosvg['tpa_codigo']."' and ord_estado=1 or flg_del=1 and ord_fecha='$desde' or ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%' and flg_del=1 and ord_tipopago7='".$row_consultatipopagosvg['tpa_codigo']."' and ord_estado=1";
$datosventastotalex7g = mysql_query($query_datosventastotalex7g, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex7g = mysql_fetch_assoc($datosventastotalex7g);
$totalRows_datosventastotalex7g = mysql_num_rows($datosventastotalex7g); 

//PAGO 8
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex8g = "SELECT  sum( (ord_totalpago8) ) as suma1 from orden  where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin'  and flg_del=1 and ord_tipopago8='".$row_consultatipopagosvg['tpa_codigo']."' and ord_estado=1 or flg_del=1 and ord_fecha='$desde' or ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%' and flg_del=1 and ord_tipopago8='".$row_consultatipopagosvg['tpa_codigo']."' and ord_estado=1";
$datosventastotalex8g = mysql_query($query_datosventastotalex8g, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex8g = mysql_fetch_assoc($datosventastotalex8g);
$totalRows_datosventastotalex8g = mysql_num_rows($datosventastotalex8g);


//PAGO 9
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex9g = "SELECT  sum( (ord_totalpago9) ) as suma1 from orden  where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin'  and flg_del=1 and ord_tipopago9='".$row_consultatipopagosvg['tpa_codigo']."' and ord_estado=1 or flg_del=1 and ord_fecha='$desde' or ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%' and flg_del=1 and ord_tipopago9='".$row_consultatipopagosvg['tpa_codigo']."' and ord_estado=1";
$datosventastotalex9g = mysql_query($query_datosventastotalex9g, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex9g= mysql_fetch_assoc($datosventastotalex9g);
$totalRows_datosventastotalex9g = mysql_num_rows($datosventastotalex9g);

//PAGO 3
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex10g = "SELECT  sum( (ord_totalpago10) ) as suma1 from orden  where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin'  and flg_del=1 and ord_tipopago10='".$row_consultatipopagosvg['tpa_codigo']."' and ord_estado=1 or flg_del=1 and ord_fecha='$desde' or ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%' and flg_del=1 and ord_tipopago10='".$row_consultatipopagosvg['tpa_codigo']."' and ord_estado=1";
$datosventastotalex10g = mysql_query($query_datosventastotalex10g, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex10g = mysql_fetch_assoc($datosventastotalex10g);
$totalRows_datosventastotalex10g = mysql_num_rows($datosventastotalex10g);


//PAGO 11
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex11g = "SELECT  sum( (ord_totalpago11) ) as suma1 from orden  where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin'  and flg_del=1 and ord_tipopago11='".$row_consultatipopagosvg['tpa_codigo']."' and ord_estado=1 or flg_del=1 and ord_fecha='$desde' or ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%' and flg_del=1 and ord_tipopago11='".$row_consultatipopagosvg['tpa_codigo']."' and ord_estado=1";
$datosventastotalex11g = mysql_query($query_datosventastotalex11g, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex11g = mysql_fetch_assoc($datosventastotalex11g);
$totalRows_datosventastotalex11g= mysql_num_rows($datosventastotalex11g);


//PAGO 12
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex12g = "SELECT  sum( (ord_totalpago12) ) as suma1 from orden  where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta'  and  ord_hora BETWEEN '$inicio' AND '$fin' and flg_del=1 and ord_tipopago12='".$row_consultatipopagosvg['tpa_codigo']."' and ord_estado=1 or flg_del=1 and ord_fecha='$desde' or ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%' and flg_del=1 and ord_tipopago12='".$row_consultatipopagosvg['tpa_codigo']."' and ord_estado=1";
$datosventastotalex12g = mysql_query($query_datosventastotalex12g, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex12g = mysql_fetch_assoc($datosventastotalex12g);
$totalRows_datosventastotalex12g = mysql_num_rows($datosventastotalex12g);


//PAGO 13
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex13g = "SELECT  sum( (ord_totalpago13) ) as suma1 from orden  where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin'  and flg_del=1 and ord_tipopago13='".$row_consultatipopagosvg['tpa_codigo']."' and ord_estado=1 or flg_del=1 and ord_fecha='$desde' or ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%' and flg_del=1 and ord_tipopago13='".$row_consultatipopagosvg['tpa_codigo']."' and ord_estado=1";
$datosventastotalex13g = mysql_query($query_datosventastotalex13g, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex13g = mysql_fetch_assoc($datosventastotalex13g);
$totalRows_datosventastotalex13g = mysql_num_rows($datosventastotalex13g); 

//PAGO 14
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex14g = "SELECT  sum( (ord_totalpago14) ) as suma1 from orden  where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin'  and flg_del=1 and ord_tipopago14='".$row_consultatipopagosvg['tpa_codigo']."' and ord_estado=1 or flg_del=1 and ord_fecha='$desde' or ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%' and flg_del=1 and ord_tipopago14='".$row_consultatipopagosvg['tpa_codigo']."' and ord_estado=1";
$datosventastotalex14g = mysql_query($query_datosventastotalex14g, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex14g = mysql_fetch_assoc($datosventastotalex14g);
$totalRows_datosventastotalex14g = mysql_num_rows($datosventastotalex14g);

//PAGO 15
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex15g = "SELECT  sum( (ord_totalpago15) ) as suma1 from orden  where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta'  and  ord_hora BETWEEN '$inicio' AND '$fin' and flg_del=1 and ord_tipopago15='".$row_consultatipopagosvg['tpa_codigo']."' and ord_estado=1 or flg_del=1 and ord_fecha='$desde' or ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%' and flg_del=1 and ord_tipopago15='".$row_consultatipopagosvg['tpa_codigo']."' and ord_estado=1";
$datosventastotalex15g = mysql_query($query_datosventastotalex15g, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex15g = mysql_fetch_assoc($datosventastotalex15g);
$totalRows_datosventastotalex15g = mysql_num_rows($datosventastotalex15g);




  ?>
 <li ng-repeat="payment in salesSummary.payments" class="ng-scope "><div><span style="width: <?php echo ($row_datosventastotaleg['suma1']+$row_datosventastotalexg['suma1']+$row_datosventastotalex3g['suma1']+$row_datosventastotalex4g['suma1']+$row_datosventastotalex5g['suma1']+$row_datosventastotalex6g['suma1']+$row_datosventastotalex7g['suma1']+$row_datosventastotalex8g['suma1']+$row_datosventastotalex9g['suma1']+$row_datosventastotalex10g['suma1']+$row_datosventastotalex11g['suma1']+$row_datosventastotalex12g['suma1']+$row_datosventastotalex13g['suma1']+$row_datosventastotalex14g['suma1']+$row_datosventastotalex15g['suma1'])*100/$row_datosventastotal['suma1']; ?>%; background: #1cc4be;"></span></div></li>


  <?php } while ($row_consultatipopagosvg = mysql_fetch_assoc($consultatipopagosvg)); }
    else  echo  "" ?>
  </ul>


</div>
</div>

  <div id="propinas" class="tab-pane fade">
<div class="data-summary-extension-content" >
<ul class="list show">

<?php
//MUESTRA MEDIOS DE PAGO QUE SOLO EXISTEN EN VENTAS
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultatipopagosvp = "SELECT * FROM tipopago WHERE 
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopagoprop=tipopago.tpa_codigo and ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.flg_del=1)
 ORDER BY tipopago.tpa_codigo ASC";
$consultatipopagosvp = mysql_query($query_consultatipopagosvp, $conexion_restaurant) or die(mysql_error());
$row_consultatipopagosvp = mysql_fetch_assoc($consultatipopagosvp);
$totalRows_consultatipopagosvp = mysql_num_rows($consultatipopagosvp);


    if($row_consultatipopagosvp) { do { 


//calculo de propinas 
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalepro = "SELECT sum(ord_propina) as suma1 from orden  where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and flg_del=1 and ord_tipopagoprop='".$row_consultatipopagosvp['tpa_codigo']."' and ord_estado=1 or flg_del=1 and ord_fecha='$desde' or ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%' and flg_del=1 and ord_estado=1 and ord_tipopagoprop='".$row_consultatipopagosvp['tpa_codigo']."'";
$datosventastotalepro = mysql_query($query_datosventastotalepro, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalepro = mysql_fetch_assoc($datosventastotalepro);
$totalRows_datosventastotalepro = mysql_num_rows($datosventastotalepro);



//termina calculo de propinas
   ?>
  <li ng-repeat="payment in salesSummary.payments" class="ng-scope "><label><span class="ng-binding "><?php echo $row_consultatipopagosvp['tpa_nombre']?></span> <strong class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventastotalepro['suma1'], 2, ',', '.'); ?></strong></label></li>

  <?php } while ($row_consultatipopagosvp = mysql_fetch_assoc($consultatipopagosvp)); }
    else  echo  "<p  class='ng-scope'><em>No hay datos para mostrar</em></p>" ?>



</ul>




<ul class="data-summary-graph"><!-- ngRepeat: payment in salesSummary.payments -->

<?php

//MUESTRA MEDIOS DE PAGO QUE SOLO EXISTEN EN VENTAS PARA GRAFT
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultatipopagosvgp = "SELECT * FROM tipopago WHERE 
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopagoprop=tipopago.tpa_codigo and ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.flg_del=1)
 ORDER BY tipopago.tpa_codigo ASC";
$consultatipopagosvgp = mysql_query($query_consultatipopagosvgp, $conexion_restaurant) or die(mysql_error());
$row_consultatipopagosvgp = mysql_fetch_assoc($consultatipopagosvgp);
$totalRows_consultatipopagosvgp = mysql_num_rows($consultatipopagosvgp);

  if($row_consultatipopagosvgp) { do { 


//calculo de propinas 
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotaleprop = "SELECT sum(ord_propina) as suma1 from orden  where orden.usu_codigo  like '%$usuario%' and  ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and flg_del=1 and ord_tipopagoprop='".$row_consultatipopagosvgp['tpa_codigo']."' and ord_estado=1 or flg_del=1 and ord_fecha='$desde' or ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and orden.usu_codigo  like '%$usuario%' and flg_del=1 and ord_estado=1 and ord_tipopagoprop='".$row_consultatipopagosvgp['tpa_codigo']."'";
$datosventastotaleprop = mysql_query($query_datosventastotaleprop, $conexion_restaurant) or die(mysql_error());
$row_datosventastotaleprop = mysql_fetch_assoc($datosventastotaleprop);
$totalRows_datosventastotaleprop = mysql_num_rows($datosventastotaleprop);

?>
  <li ng-repeat="payment in salesSummary.payments" class="ng-scope "><div><span style="width: <?php echo ($row_datosventastotaleprop['suma1'])*100/$row_datosventastotalpro['suma1']; ?>%;background: #FF5023;"></span></div></li>


  <?php } while ($row_consultatipopagosvgp = mysql_fetch_assoc($consultatipopagosvgp)); }
    else  echo  "" ?>



</ul>


</div>
</div>



  <div id="costoenvio" class="tab-pane fade">
<div class="data-summary-extension-content" >


<ul class="list show"><li ng-repeat="payment in salesSummary.payments" class="ng-scope "><label><span class="ng-binding ">Total</span> <strong class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventastotaleproenvio['suma1'], 2, ',', '.'); ?></strong></label></li><!-- end ngRepeat: payment in salesSummary.payments --></ul><ul class="data-summary-graph"><!-- ngRepeat: payment in salesSummary.payments --><li ng-repeat="payment in salesSummary.payments" class="ng-scope "><div><span style="width: 100%;background: #bbb;"></span></div></li><!-- end ngRepeat: payment in salesSummary.payments --></ul></div>
</div>
<!-- GRAF CANCELACIONES 16/04/2024 -->
  <div id="cancelaciones" class="tab-pane fade">
<div class="data-summary-extension-content" >

<div class="data-summary-extension-content-group"><h5 class="ng-binding">Adiciones canceladas</h5><ul class="list show"><li><label><span class="ng-binding">Cantidad </span><strong class="ng-binding"><?php if (isset($row_datosventascancel['suma']) ) { echo $row_datosventascancel['suma']; }else { echo '0'; }?></strong></label></li><li><label><span class="ng-binding">Monto </span><strong class="price ng-binding"><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventascancel['suma1'], 2, ',', '.'); ?></strong></label></li></ul></div></div>
</div>
<!-- GRAF CANCELACIONES 16/04/2024 -->

</div>


</div></div>

</ert-sales-summary></div></div>

<ert-sales-table sales="sales" class="ng-isolate-scope "><div class="data-wrapper">
<div class="registros" id="agrega-registros"></div>




    <table class="data stated" ><thead><tr><th>Hora Inicio</th>
      <th>Hora Cierre</th>
      <th>Estado</th>
      <th>Mesa</th>
      <th>Camar / Repar</th>
      <th>Cliente</th>
      <th class="col-numeric">Total</th><th class="col-icon"></th></tr></thead>
      <tbody><!-- ngRepeat: sale in sales | object2Array | orderBy:"createdAt":true --> 
     <?php do  { ?>
   <?php if ($totalRows_datosventas > 0) { // Show if recordset not empty ?>
      <tr onClick=" window.location.href='ventas.php?recordID=<?php echo $row_datosventas['ord_codigo']; ?>&desde=<?php echo $desde; ?>&hasta=<?php echo $hasta; ?>&turnos=<?php echo $turnos; ?>&usuario=<?php echo $usuario; ?>&f='" class="<?php 
if ($row_datosventas['ord_estado']==1 and $row_datosventas['flg_del']==0)
   echo "status-canceled  canceled"; 
  else if ($row_datosventas['ord_estado']==2 )
  echo "status-payment_process"; 
  else if  ($row_datosventas['ord_estado']==1 and $row_datosventas['flg_del']==0)
  echo "status-canceled canceled "; 
else if ($row_datosventas['ord_estado']==1 )
  echo "status-closed"; 
else if ($row_datosventas['ord_estado']==0 )
  echo "status-in_course"; 
  ?> <?php


if(  $url=="http://$host/ventas.php?recordID=".$row_datosventas['ord_codigo']."&desde=".$desde."&hasta=".$hasta."&turnos=".$turnos."&usuario=".$usuario."&f=" || $url=="http://$host/ventas.php?recordID=".$row_datosventas['ord_codigo'].""  ||  $url=="http://$host/ventas.php?desde=".$desde."&f=&hasta=".$hasta."&turnos=".$turnos."&usuario=".$usuario."&recordID=".$row_datosventas['ord_codigo']."")
{
  echo "active"; 
}else{
  echo ""; 
}
?>">
        <?php 
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18

             // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
$originalDate = $row_datosventas['ord_fecha'];
$originalDate2 = $row_datosventas['ord_fechacierre'];
$newDatev = date("d/m/Y H:i:s", strtotime($originalDate));
$newDatev2 = date("d/m/Y H:i:s", strtotime($originalDate2));
?>
<th>

  <ert-datetime date="sale.createdAt" class="ng-binding  ng-isolate-scope ">
  <?php echo $newDatev; ?></ert-datetime></th
><td><ert-datetime date="sale.closedAt" class="ng-binding  ng-isolate-scope "><?php if (isset($row_datosventas['ord_fechacierre']) ) { echo $newDatev2; }else {}?></ert-datetime></td>


        <td><span class="status-label ng-binding "><?php 

  if($row_datosventas['ord_estado']==0 )
  echo "En Curso"; 
  else if ($row_datosventas['ord_estado']==2 )
  echo "Pagando"; 
  else if ($row_datosventas['ord_estado']==1 and $row_datosventas['flg_del']==0)
  echo "Eliminada"; 
else if ($row_datosventas['ord_estado']==1 )
  echo "cerrada"; 
  ?> </span></td>
        <td class="ng-binding "><?php echo ObtenerNumeroMesa($row_datosventas['mes_codigo']); ?></td>
        <td class="ng-binding "><?php echo ObtenerNombreUsuario( $row_datosventas['usu_codigo']); ?></td>
        <td class="ng-binding "><?php if (isset($row_datosventas['cli_codigo']) ) { echo ObtenerNombresClient($row_datosventas['cli_codigo']); }else {}?></td>
        <td class="col-numeric"><strong class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventas['ord_total'], 2, ',', '.'); ?></strong></td>
        <td class="col-icon"></td></tr><!-- end ngRepeat: sale in sales | object2Array | orderBy:"createdAt":true -->  
<?php }
else{
  
?> 

        <?php }?>
    <?php } while ($row_datosventas = mysql_fetch_assoc($datosventas)); ?>
        </tbody>
    </table>
  
</div></ert-sales-table></div></main>


<?php 
if (isset($_REQUEST['recordID'])) {
$_GET['recordID']; 
} else {
$_GET['recordID']= "";
}
?>

  <?php
 if ($_GET["recordID"]=="")
{
?>
  <div id="div-resultsstock"><aside ui-view="" class="ng-scope "><ert-select-item-clarification class="ng-isolate-scope "><div class="content"><p class="help-select-item"><span class="icon icon-caret-left"></span> <span class="ng-binding ">Selecciona un ítem del listado</span></p></div></ert-select-item-clarification></aside></div></div>
<?php
}
?>
  <?php
 if ($_GET["recordID"]!="")
{
?>
  <?php include("ventas-detalle.php"); ?>
  <?php
}
?>
  <?php include("includes/prepie.php"); ?>

<script src="bootstrap/js/jquery-1.11.3.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
<script src="js/myjava.js"></script>
  <?php include("includes/pie.php"); ?>
  <!-- InstanceEndEditable -->
  </body>
<!-- InstanceEnd --></html>
<?php
/*mysql_free_result($datosventas);*/

mysql_free_result($datosestadomesas);
?>
