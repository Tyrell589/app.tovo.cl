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


$varDato_datosmesas = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosmesas = $_GET["recordID"];
}







mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesas = sprintf("SELECT * FROM mesa WHERE mesa.mes_codigo = %s", GetSQLValueString($varDato_datosmesas, "int"));
$datosmesas = mysql_query($query_datosmesas, $conexion_restaurant) or die(mysql_error());
$row_datosmesas = mysql_fetch_assoc($datosmesas);
$totalRows_datosmesas = mysql_num_rows($datosmesas);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesas = "SELECT * FROM mesa ORDER BY mesa.mes_numero ASC";
$datosmesas = mysql_query($query_datosmesas, $conexion_restaurant) or die(mysql_error());
$row_datosmesas = mysql_fetch_assoc($datosmesas);
$totalRows_datosmesas = mysql_num_rows($datosmesas);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesasestado = "SELECT * FROM mesa WHERE mesa.mes_estado =0";
$datosmesasestado = mysql_query($query_datosmesasestado, $conexion_restaurant) or die(mysql_error());
$row_datosmesasestado = mysql_fetch_assoc($datosmesasestado);
$totalRows_datosmesasestado = mysql_num_rows($datosmesasestado);
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosorden = "SELECT * FROM orden";
$datosorden = mysql_query($query_datosorden, $conexion_restaurant) or die(mysql_error());
$row_datosorden = mysql_fetch_assoc($datosorden);
$totalRows_datosorden = mysql_num_rows($datosorden);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscategoriaplato = "SELECT * FROM categoriaplato ORDER BY categoriaplato.cat_nombre";
$datoscategoriaplato = mysql_query($query_datoscategoriaplato, $conexion_restaurant) or die(mysql_error());
$row_datoscategoriaplato = mysql_fetch_assoc($datoscategoriaplato);
$totalRows_datoscategoriaplato = mysql_num_rows($datoscategoriaplato);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscategoriabebidas = "SELECT * FROM categoriabebida ORDER BY categoriabebida.cbe_nombre ASC";
$datoscategoriabebidas = mysql_query($query_datoscategoriabebidas, $conexion_restaurant) or die(mysql_error());
$row_datoscategoriabebidas = mysql_fetch_assoc($datoscategoriabebidas);
$totalRows_datoscategoriabebidas = mysql_num_rows($datoscategoriabebidas);

$varCategoria_datosplatos = "0";
if (isset($_GET["cat"])) {
  $varCategoria_datosplatos = $_GET["cat"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosplatos = sprintf("SELECT * FROM plato WHERE plato.cat_codigo = %s", GetSQLValueString($varCategoria_datosplatos, "int"));
$datosplatos = mysql_query($query_datosplatos, $conexion_restaurant) or die(mysql_error());
$row_datosplatos = mysql_fetch_assoc($datosplatos);
$totalRows_datosplatos = mysql_num_rows($datosplatos);

$varCategoria_datosbebidas = "0";
if (isset($_GET["cat"])) {
  $varCategoria_datosbebidas = $_GET["cat"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosbebidas = sprintf("SELECT * FROM bebida WHERE bebida.beb_estado=1 and bebida.cbe_codigo= %s", GetSQLValueString($varCategoria_datosbebidas, "int"));
$datosbebidas = mysql_query($query_datosbebidas, $conexion_restaurant) or die(mysql_error());
$row_datosbebidas = mysql_fetch_assoc($datosbebidas);
$totalRows_datosbebidas = mysql_num_rows($datosbebidas);

$varUsuario_datosorden = "0";
if (isset($_SESSION["MM_IdUsuario"])) {
  $varUsuario_datosorden = $_SESSION["MM_IdUsuario"];
}
$varDato_datosorden = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosorden = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosorden = sprintf("SELECT * FROM orden WHERE orden.usu_codigo = %s  AND orden.ord_estado=0 AND orden.mes_codigo= %s", GetSQLValueString($varUsuario_datosorden, "int"),GetSQLValueString($varDato_datosorden, "int"));
$datosorden = mysql_query($query_datosorden, $conexion_restaurant) or die(mysql_error());
$row_datosorden = mysql_fetch_assoc($datosorden);
$totalRows_datosorden = mysql_num_rows($datosorden);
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
$(document).ready(function(){
    $('[data-toggle="tooltip"]').tooltip(); 
});
</script>

  <div class="subtop"><div class="subtop-wrapper"><ul class="subtop-tabs"><li ui-sref-active="active" class=""><a style="
    font-size: 1.1rem;
    /* line-height: 12rem; */
    text-align: center;
" href="generar-orden.php?recordID=<?php echo $_GET['mes_codigo']?>"><span class="icon icon-caret-left" style="
    font-size: 1.5rem;
    vertical-align: middle;
"></span><span  style="
    vertical-align: middle;
"s>Volver</span></a></li></ul></div></div>
  <div >
      <?php 
if (isset($_REQUEST['cat']) && isset($_REQUEST['ord_codigo']) && isset($_REQUEST['mes_codigo'])) {
$_GET['cat']; 
$_GET['ord_codigo'];
$_GET['mes_codigo']; 
} else {
$_GET['cat']= "";
$_GET['ord_codigo']="";
$_GET['mes_codigo']="";
}
?>
 <?php
 if ($_GET["cat"]!="" && $_GET["ord_codigo"]!="" && $_GET["mes_codigo"]!="")
{
?>
<div class="wrapper-title"><div class="content">
  <h1><ert-tables-tabs class="title-tabs-wrapper ng-isolate-scope " current-room-id="currentRoomId">
    <ul class="title-tabs "><!-- ngRepeat: room in rooms -->
      <li  class="ng-scope  active ">
        <a ng-click="setCurrentRoomId(room.id)" data-toggle="tab" href="#home" data-placement="right" title="Total de categoria Platos"><span class="room-label ng-binding ">Bebidas</span> <!--<span class="room-count status-payment ng-binding  ng-hide " ng-show="statusCount[room.id].payment">0</span>--> <span class="room-count status-occupied ng-binding " ng-show="statusCount[room.id].occupied" ><?php echo $totalRows_datosbebidas; ?></span></a></li>

       
        
        </ul></ert-tables-tabs></h1>
        

</div></div>

<?php 
$ord_codigo = $_GET['ord_codigo']; 
$mes_codigo = $_GET['mes_codigo']; 
?>
<?php   $row_datosorden['ord_codigo'];?>

<ul id="js_imgBox" class="clearfix cateList mt5">
  <?php do { ?>
     <?php if ($totalRows_datosbebidas > 0) { // Show if recordset not empty ?>
    <li>
      <div class="proBox"><div class="all_proImg">
        <a href="ver-productobebida.php?recordID=<?php echo $row_datosbebidas['beb_codigo']; ?>&ord_codigo=<?php echo $ord_codigo; ?>&mes_codigo=<?php echo $mes_codigo; ?>" class="proImg_a">
  <?php if ((isset ($row_datosbebidas['beb_imagen'])) && ($row_datosbebidas['beb_imagen']!=""))
{   ?>
 <img class="img-rounded" src="imagenes/bebidas/<?php echo $row_datosbebidas['beb_imagen']; ?>"  style="display: inline;width: 100%;/* height: 50%; */">
  <?php
  }
  else if ((isset ($row_datosbebidas['ico_codigo'])) && ($row_datosbebidas['ico_codigo']!=""))
 { ?>
 <span><ert-product-icon icon-name="product.iconName" class="ng-isolate-scope "><span class="product-icon product-color-<?php if (isset($row_datosbebidas['col_codigo']) ){?><?php echo ObtenertextColor($row_datosbebidas['col_codigo']); ?><?php } else { ?><?php echo "0"; ?><?php }?>"  style="
    font-size: 9.8rem;
">
     <?php echo ObtenertextIcono($row_datosbebidas['ico_codigo']); ?>

</span></ert-product-icon></span>

          <?php
  }
  else 
 { ?>
 <span><ert-product-icon icon-name="product.iconName" class="ng-isolate-scope "><span class="product-icon product-color-0 " ng-class="iconClass()" style="
    font-size: 9.8rem;
"><svg id="product-icon-00-00" viewBox="0 0 80 80"><g opacity="0.3"><path fill="#2F2F2F" d="M40,17.832c-12.224,0-22.168,9.946-22.168,22.17c0,12.222,9.945,22.166,22.168,22.166
          s22.168-9.943,22.168-22.166C62.168,27.778,52.224,17.832,40,17.832z M40,60.168c-11.121,0-20.168-9.046-20.168-20.166
          c0-11.122,9.047-20.17,20.168-20.17s20.168,9.048,20.168,20.17C60.168,51.122,51.121,60.168,40,60.168z"></path><path fill="#2F2F2F" d="M56.934,39.446c0-3.211-1.926-6.055-4.837-7.309c-0.525-3.899-3.866-6.918-7.907-6.918
          c-1.289,0-2.541,0.329-3.678,0.922c-1.347-1.035-3.025-1.657-4.851-1.657c-4.22,0-7.678,3.291-7.961,7.439
          c-1.58,2.4-2.415,5.193-2.415,8.079c0,1.185,0.141,2.362,0.418,3.5c0.014,0.058,0.045,0.105,0.068,0.158
          c-0.057,0.256-0.097,0.518-0.097,0.789c0,0.792,0.264,1.555,0.742,2.179c-0.143,0.392-0.216,0.805-0.216,1.223
          c0,1.163,0.56,2.238,1.475,2.911c-0.002,0.047-0.003,0.094-0.003,0.141c0,1.995,1.624,3.618,3.62,3.618
          c0.568,0,1.117-0.134,1.619-0.391c0.689,0.353,1.487,0.472,2.249,0.333c0.597,1.195,1.83,2.003,3.225,2.003
          c0.966,0,1.89-0.394,2.565-1.074c0.654-0.032,1.281-0.243,1.82-0.604c1.167,0.78,2.778,0.771,3.975-0.005
          c0.256,0.025,0.515,0.04,0.777,0.04c4.403,0,7.986-3.583,7.986-7.986c0-0.803-0.125-1.594-0.364-2.359
          C56.26,43.104,56.934,41.353,56.934,39.446z M54.934,39.446c0,3.301-2.687,5.986-5.988,5.986c-2.483,0-4.617-1.519-5.517-3.696
          c-0.021-0.076-0.049-0.146-0.088-0.215c-0.048-0.13-0.087-0.263-0.126-0.397c0.322,0.04,0.647,0.067,0.976,0.067
          c4.008,0,7.326-2.97,7.893-6.822C53.822,35.443,54.934,37.338,54.934,39.446z M50.161,32.895c0,0.002,0,0.005,0,0.007
          c0.005,0.102,0.015,0.202,0.015,0.304c0,3.301-2.686,5.986-5.987,5.986c-0.634,0-1.251-0.122-1.843-0.316
          c-0.019-0.007-0.039-0.011-0.058-0.017c-0.417-0.142-0.822-0.316-1.201-0.548c1.568-1.459,2.557-3.535,2.557-5.841
          c0-1.813-0.614-3.48-1.634-4.821c0.693-0.273,1.428-0.429,2.18-0.429C47.385,27.219,49.997,29.739,50.161,32.895z M35.66,26.484
          c3.299,0,5.983,2.685,5.983,5.985c0,3.301-2.684,5.987-5.983,5.987c-3.302,0-5.989-2.686-5.989-5.987
          C29.671,29.169,32.358,26.484,35.66,26.484z M27.367,41.392c-0.05-0.46-0.083-0.923-0.083-1.389c0-1.632,0.314-3.227,0.909-4.716
          c0.279,0.735,0.661,1.418,1.132,2.032c-0.064,0.271-0.105,0.548-0.105,0.833c0,0.222,0.021,0.442,0.063,0.66
          c-0.756,0.558-1.277,1.395-1.433,2.325C27.682,41.208,27.521,41.295,27.367,41.392z M42.002,52.814
          c-0.311,0.37-0.761,0.586-1.275,0.575c-0.01-0.001-0.108-0.013-0.118-0.014c-0.362-0.037-0.706,0.121-0.915,0.412
          c-0.31,0.432-0.788,0.68-1.312,0.68c-0.805,0-1.489-0.608-1.592-1.414c-0.042-0.33-0.245-0.617-0.542-0.767
          c-0.297-0.149-0.649-0.143-0.938,0.021c-0.69,0.384-1.453,0.114-1.781-0.145c-0.364-0.289-0.879-0.288-1.243,0.001
          c-0.206,0.164-0.545,0.358-0.996,0.358c-0.893,0-1.62-0.726-1.62-1.618c0-0.115,0.02-0.245,0.062-0.408
          c0.123-0.475-0.117-0.968-0.565-1.166C28.58,49.07,28.2,48.49,28.2,47.851c0-0.303,0.089-0.603,0.258-0.867
          c0.271-0.423,0.186-0.981-0.198-1.304c-0.372-0.313-0.585-0.762-0.585-1.23c0-0.778,0.557-1.445,1.325-1.586
          c0.491-0.09,0.841-0.529,0.818-1.028c-0.002-0.057-0.009-0.113-0.015-0.117c0-0.66,0.419-1.265,1.042-1.504
          c0.261-0.1,0.468-0.305,0.571-0.564c0.049-0.124,0.069-0.255,0.067-0.385c1.217,0.751,2.645,1.192,4.177,1.192
          c1.331,0,2.583-0.332,3.688-0.91c0.526,0.403,1.099,0.73,1.7,0.989c0.06,0.436,0.158,0.857,0.284,1.268
          c-1.162,1.423-1.799,3.185-1.799,5.033c0,2.327,1.006,4.417,2.6,5.878C42.09,52.751,42.039,52.772,42.002,52.814z M47.52,52.823
          c-3.301,0-5.987-2.685-5.987-5.986c0-1.044,0.291-2.044,0.798-2.936c1.436,2.134,3.864,3.531,6.614,3.531
          c1.662,0,3.206-0.511,4.485-1.382c0.035,0.261,0.075,0.521,0.075,0.787C53.506,50.138,50.821,52.823,47.52,52.823z"></path></g></svg></span></ert-product-icon></span>


<?php }?></a>
        <p class="addFav"><a href="javascript:void(0);" class="js_addFav icon " gid="1107162"></a></p></div>
        <div class="all_proNam"><a href="ver-productobebida.php?recordID=<?php echo $row_datosbebidas['beb_codigo']; ?>&ord_codigo=<?php echo $ord_codigo; ?>&mes_codigo=<?php echo $mes_codigo; ?>"><?php echo $row_datosbebidas['beb_nombre']; ?></a></div>
        <div class="all_price"><span class="bizhong"></span><span class="bz_icon"><?php echo $row_obtenervariable['var_moneda']; ?></span><span class="my_shop_price" orgp="<?php echo $row_datosbebidas['beb_precio']; ?>"><?php echo number_format($row_datosbebidas['beb_precio'], 2, ',', '.'); ?></span></div></div></li>
    

<?php }
else{
?> 
<div class="stats-wrapper" style="
    margin: 15px;
"><div class="stats-content"><!-- ngIf: showStats() --><!-- ngIf: !showStats() --><p ng-if="!showStats()" class="ng-scope "><span>No hay Productos para esta Categoría.</span> <em>Los productos serán agregados por el administrador.</em></p><!-- end ngIf: !showStats() --></div></div>


        <?php }?>
    <?php } while ($row_datosbebidas = mysql_fetch_assoc($datosbebidas)); ?>
</ul>
  </div>

  </div>
  



</div>
     <?php }
else{
?> 
<div class="stats-wrapper" style="margin: 20px;"><div class="stats-content"><!-- ngIf: showStats() --><!-- ngIf: !showStats() --><p ng-if="!showStats()" class="ng-scope "><span>Error Fatal!</span> <em>Debe selecionar la mesa para tener acceso a esta página.</em></p><!-- end ngIf: !showStats() --></div></div>


        <?php }?>
  
  <?php include("includes/prepie.php"); ?>
  
  <script src="bootstrap/js/jquery-1.11.3.min.js"></script>
  <script src="bootstrap/js/bootstrap.min.js"></script>
<script src="//ajax.googleapis.com/ajax/libs/angularjs/1.0.4/angular.min.js"></script>
  <?php include("includes/pie.php"); ?>
  <!-- InstanceEndEditable -->
  </body>
<!-- InstanceEnd --></html>
<?php
/*mysql_free_result($datosmesas);*/

mysql_free_result($datosmesasestado);

mysql_free_result($datoscategoriaplato);

mysql_free_result($datoscategoriabebidas);

mysql_free_result($datosmesas);

mysql_free_result($datosplatos);

mysql_free_result($datosbebidas);
?>
