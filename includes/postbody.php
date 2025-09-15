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

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosstocknoti = "SELECT * FROM bebida WHERE bebida.beb_stocktotal<= bebida.beb_stockminimo and bebida.beb_estado=1 and beb_control=1";
$datosstocknoti = mysql_query($query_datosstocknoti, $conexion_restaurant) or die(mysql_error());
$row_datosstocknoti = mysql_fetch_assoc($datosstocknoti);
$totalRows_datosstocknoti = mysql_num_rows($datosstocknoti);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosstocknotipla = "SELECT * FROM plato WHERE plato.pla_stocktotal<= plato.pla_stockminimo and plato.pla_estado=1 and pla_control=1";
$datosstocknotipla = mysql_query($query_datosstocknotipla, $conexion_restaurant) or die(mysql_error());
$row_datosstocknotipla = mysql_fetch_assoc($datosstocknotipla);
$totalRows_datosstocknotipla = mysql_num_rows($datosstocknotipla);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmensajesnoti = "SELECT * FROM mensaje where men_leido='no' order by men_codigo  desc";
$datosmensajesnoti = mysql_query($query_datosmensajesnoti, $conexion_restaurant) or die(mysql_error());
$row_datosmensajesnoti = mysql_fetch_assoc($datosmensajesnoti);
$totalRows_datosmensajesnoti = mysql_num_rows($datosmensajesnoti);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmensajesnoti2 = "SELECT * FROM mensaje  order by men_codigo  desc LIMIT 5";
$datosmensajesnoti2 = mysql_query($query_datosmensajesnoti2, $conexion_restaurant) or die(mysql_error());
$row_datosmensajesnoti2 = mysql_fetch_assoc($datosmensajesnoti2);
$totalRows_datosmensajesnoti2 = mysql_num_rows($datosmensajesnoti2);

$varDato_datosusuario2 = "0";
if (isset($_SESSION["MM_IdUsuario"])) {
  $varDato_datosusuario2 = $_SESSION["MM_IdUsuario"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosusuario2 = sprintf("SELECT usu_codigo,usu_imagenperfil FROM usuario WHERE usuario.usu_codigo = %s", GetSQLValueString($varDato_datosusuario2, "int"));
$datosusuario2 = mysql_query($query_datosusuario2, $conexion_restaurant) or die(mysql_error());
$row_datosusuario2 = mysql_fetch_assoc($datosusuario2);
$totalRows_datosusuario2 = mysql_num_rows($datosusuario2);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmensajesnotisonido = "SELECT var_menusonido FROM variable where var_codigo=1";
$datosmensajesnotisonido = mysql_query($query_datosmensajesnotisonido, $conexion_restaurant) or die(mysql_error());
$row_datosmensajesnotisonido = mysql_fetch_assoc($datosmensajesnotisonido);
$totalRows_datosmensajesnotisonido = mysql_num_rows($datosmensajesnotisonido);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmensajesnotisonidopro = "SELECT * FROM orden where ord_delivery=1 and ord_deliverymenuonline=1 and ord_estado=0 and ord_estadodelivery=5";
$datosmensajesnotisonidopro = mysql_query($query_datosmensajesnotisonidopro, $conexion_restaurant) or die(mysql_error());
$row_datosmensajesnotisonidopro = mysql_fetch_assoc($datosmensajesnotisonidopro);
$totalRows_datosmensajesnotisonidopro = mysql_num_rows($datosmensajesnotisonidopro);





//December 25, 1995 23:15:30
    //preguntamos la zona horaria
    $zonahoraria = date_default_timezone_get();
   // echo 'Zona horaria predeterminada: ' . $zonahoraria;
   //print "<p>Ejemplo 1: " . date("d/m/y H:i:s") . "</p>\n";
//print date("Y-m-d H:i:s");  

   //print "<p>Ejemplo 2: " . date("F, l jS Y ") . "</p>\n";
?>
<?php 
$host = $_SERVER['HTTP_HOST'];
$self = $_SERVER['PHP_SELF'];
$query = !empty($_SERVER['QUERY_STRING']) ? $_SERVER['QUERY_STRING'] : null;
$url = !empty($query) ? "http://$host$self?$query" : "http://$host$self";
$url;
?>

<?php
function dameURL(){
$url="http://".$_SERVER['HTTP_HOST'].":".$_SERVER['SERVER_PORT'].$_SERVER['REQUEST_URI'];
return $url;
}
?>
<script type="text/javascript" src="js/date.js"></script>
<script type="text/javascript">
$(document).ready(function () {
    ajax_callm = function() {
url = "<?php echo $url;?>";
hos = "<?php echo $host;?>";
fullUrl = "<?php echo $fullUrl;?>";
  //Obtenemos el valor de la la url y el host
    var urlnew = url;
    var hostnew = hos;
           var fullUrlnew = fullUrl;
  var dataString = 'urlnew=' + urlnew + '&hostnew=' + hostnew  + '&fullUrlnew=' + fullUrlnew;
        $.ajax({ //create an ajax request to load_page.php
            type: "GET",
            url: "reload-mesas.php",
             data: dataString,
              
            success: function (data) {
                $("#recargado").html(data);

            }
        });
    };
    var interval = 10000;
    setInterval(ajax_callm, interval);
});
</script>
<script type="text/javascript">
$(document).ready(function () {
    function recargarDelivery() {
        $.ajax({
            url: "includes/backend_filenotired.php", // ruta a tu nuevo archivo PHP
            type: "GET",
            success: function (data) {
                $("#recargadodeliveryonline").html(data);
            },
            error: function () {
                console.error("Error al cargar el estado de Delivery");
            }
        });
    }

    // Cargar al inicio
    recargarDelivery();

    // Repetir cada 10 segundos
    setInterval(recargarDelivery, 10000);
});
</script>
<script type="text/javascript">
$(document).ready(function () {
    function recargarMostrador() {
        $.ajax({
            url: "includes/backend_filenotiredmostrador.php", // ruta a tu nuevo archivo PHP
            type: "GET",
            success: function (data) {
                $("#recargadodeliveryonlinemostrador").html(data);
            },
            error: function () {
                console.error("Error al cargar el estado de Mostrador");
            }
        });
    }

    // Cargar al inicio
    recargarMostrador();

    // Repetir cada 10 segundos
    setInterval(recargarMostrador, 10000);
});
</script>

    <?php if ($row_datosmensajesnotisonido["var_menusonido"]==1)  { ?>

<script>

var audio = new Audio();
audio.src='sounds/ding_dong.mp3';
// when the sound has been loaded, execute your code
 setInterval(
    function()
    {
    $('#orderjum').load('includes/backend_file.php');}, 15000);
   </script>


      <script>


    </script>

    <script type='text/javascript'>

function onclick(){

}
window.onload = function(){
  document.getElementById('presionar').click();
}</script>
        <div id="orderjum"></div>
<?php }
else{
?> <?php }?>


<nav class="navbar navbar-default" role="navigation">
  <!-- El logotipo y el icono que despliega el menú se agrupan
       para mostrarlos mejor en los dispositivos móviles -->
  <div class="navbar-header">
    <button type="button" class="navbar-toggle" data-toggle="collapse"
            data-target=".navbar-ex1-collapse">
      <span class="sr-only">Desplegar navegación</span>
      <span class="icon-bar"></span>
      <span class="icon-bar"></span>
      <span class="icon-bar"></span>
    </button>
    <a class="brand" href="./"></a>

    <ul class="_1cEyI"><li class="">
  <a aria-current="true" title="Inicio" href="./" class="<?php
    if (
      strpos($_SERVER['PHP_SELF'], 'ventas.php') !== false ||
      strpos($_SERVER['PHP_SELF'], 'movimientos-dinero.php') !== false ||
      strpos($_SERVER['PHP_SELF'], 'arqueo-dinero.php') !== false ||
      strpos($_SERVER['PHP_SELF'], 'notificaciones.php') !== false ||
      strpos($_SERVER['PHP_SELF'], 'mensajes.php') !== false
    ) {
      echo "";
    } else {
      echo "MUBXO";
    }
  ?>">
    <svg style="width:18px;height:18px" viewBox="0 0 24 24">
      <path d="M10,20V14H14V20H19V12H22L12,3L2,12H5V20H10Z"></path>
    </svg>
  </a>
</li>

<li>
  <a aria-current="false" title="Global" href="ventas.php" class="<?php
    if (
      strpos($_SERVER['PHP_SELF'], 'ventas.php') !== false ||
      strpos($_SERVER['PHP_SELF'], 'movimientos-dinero.php') !== false ||
      strpos($_SERVER['PHP_SELF'], 'arqueo-dinero.php') !== false
    ) {
      echo 'MUBXO';
    }
  ?>">
    <svg style="width:18px;height:18px" viewBox="0 0 24 24">
      <path d="M17.9,17.39C17.64,16.59 16.89,16 16,16H15V13A1,1 0 0,0 14,12H8V10H10A1,1 0 0,0 11,9V7H13A2,2 0 0,0 15,5V4.59C17.93,5.77 20,8.64 20,12C20,14.08 19.2,15.97 17.9,17.39M11,19.93C7.05,19.44 4,16.08 4,12C4,11.38 4.08,10.78 4.21,10.21L9,15V16A2,2 0 0,0 11,18M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2Z"></path>
    </svg>
  </a>
</li>

<li class="_16Tn4">
  <a aria-current="false" href="notificaciones.php" class="<?php
    if (strpos($_SERVER['PHP_SELF'], 'notificaciones.php') !== false) {
      echo 'MUBXO';
    }
  ?>">
    <svg style="width:18px;height:18px" viewBox="0 0 24 24">
      <path d="M14,20A2,2 0 0,1 12,22A2,2 0 0,1 10,20H14M12,2A1,1 0 0,1 13,3V4.08C15.84,4.56 18,7.03 18,10V16L21,19H3L6,16V10C6,7.03 8.16,4.56 11,4.08V3A1,1 0 0,1 12,2Z"></path>
    </svg>
    <div style="display: <?php 
      if ($row_datosstocknoti['beb_stocktotal'] != NULL || $row_datosstocknotipla['pla_stocktotal'] != NULL)
        echo 'block!important'; 
      else 
        echo 'none!important';
    ?>;" class="_2zXlY _2vCzL"><?php echo $totalRows_datosstocknoti + $totalRows_datosstocknotipla; ?></div>
  </a>
</li>



<li class="_16Tn4">
  <a aria-current="false" href="mensajes.php" class="<?php
    if (strpos($_SERVER['PHP_SELF'], 'mensajes.php') !== false) {
      echo 'MUBXO';
    }
  ?>">
    <svg class="mdi-icon" width="18px" height="18px" fill="currentColor" viewBox="0 0 24 24">
      <path d="M18,8H6V6H18V8M18,11H6V9H18V11M18,14H6V12H18V14M22,4C22,2.9 21.1,2 20,2H4C2.9,2 2,2.9 2,4V16C2,17.1 2.9,18 4,18H18L22,22V4Z"></path>
    </svg>
    <div style="display: <?php 
      if ($totalRows_datosmensajesnoti != 0)
        echo 'block!important'; 
      else 
        echo 'none!important';
    ?>;" class="_2zXlYM _2vCzM"><?php echo $totalRows_datosmensajesnoti; ?></div>
  </a>
</li>



    </ul>
  </div>
 
  <!-- Agrupar los enlaces de navegación, los formularios y cualquier
       otro elemento que se pueda ocultar al minimizar la barra -->
  <div class="collapse navbar-collapse navbar-ex1-collapse">
    <ul class="nav navbar-nav ">

                 <?php if($_SESSION['MM_IdRol'] == "1" or $_SESSION['MM_IdRol'] == "2" or $_SESSION['MM_IdRol'] == "3" ){ 
?>

     <li class="<?php
  if (
    $currentPage == 'index.php' ||
    strpos($fullUrl, 'seleccionarmesa.php') !== false ||
    strpos($fullUrl, 'generar-orden.php') !== false ||
    strpos($fullUrl, 'ver-categoria.php') !== false ||
    strpos($fullUrl, 'ver-producto.php') !== false ||
    strpos($fullUrl, 'ver-categoriabebida.php') !== false ||
    strpos($fullUrl, 'ver-productobebida.php') !== false ||
    strpos($fullUrl, 'mis-ventas.php') !== false ||
    strpos($fullUrl, 'notificaciones.php') !== false ||
    strpos($fullUrl, 'delivery.php') !== false ||
    strpos($fullUrl, 'mostrador.php') !== false
  ) echo 'active';
?>">
  <a title="Restaurant" href="./">
    <span class="glyph-icon icon-linecons-shop"></span>
    <span style="vertical-align: text-top;">Restaurant</span>
  </a>
</li>

<?php
} 
?>

<!-- PERMISOS DE ROLES  -->
<?php if(ObtenerRolListarVentas($_SESSION['MM_IdRol']) == "1"){ 
?>



<li class="<?php
  if (
    $currentPage == 'ventas.php' ||
    strpos($fullUrl, 'movimientos-dinero.php') !== false ||
    strpos($fullUrl, 'arqueo-dinero.php') !== false ||
    strpos($fullUrl, 'propinas.php') !== false
  ) echo 'active';
?>">
  <a title="Ventas" href="ventas.php">
    <span class="nav-icon icon-section-sales" style="
      margin: 2px 4px 0px;
      font-size: 3.3rem;
    "></span>
    <span style="vertical-align: super;"></span>
    <span style="vertical-align: super;">Ventas</span>
  </a>
</li>

<?php
} 
?>
<!-- PERMISOS DE ROLES  -->
      <!--  <li><a title="Gastos" href="#"><span class="nav-icon icon-section-expenses"></span></a></li>-->




      <?php if($_SESSION['MM_IdRol'] == "1" or $_SESSION['MM_IdRol'] == "2"){ 
?>
 <li class="<?php
  if (
    $currentPage == 'control-stock.php' ||
    strpos($fullUrl, 'movimientos-stock.php') !== false ||
    strpos($fullUrl, 'categoriaingredientes.php') !== false ||
    strpos($fullUrl, 'ingredientes.php') !== false ||
    strpos($fullUrl, 'productoslista.php') !== false ||
    strpos($fullUrl, 'productoslistabebidas.php') !== false
  ) echo 'active';
?>">
  <a title="Productos" href="productoslista.php">
    <span class="nav-icon icon-section-products" style="
      margin: 2px 4px 0px;
      font-size: 3.3rem;
    "></span>
    <span style="vertical-align: super;"></span>
    <span style="vertical-align: super;">Productos</span>
  </a>
</li>

<?php
} 
?>
                 <?php if($_SESSION['MM_IdRol'] == "1" or $_SESSION['MM_IdRol'] == "2" or $_SESSION['MM_IdRol'] == "3"){ 
?>
     
<li class="<?php
  if (
    strpos($_SERVER['PHP_SELF'], 'clientes.php') !== false ||
    strpos($_SERVER['PHP_SELF'], 'clientes-editar.php') !== false
  ) echo 'active';
?>">
  <a title="Clientes" href="clientes.php">
    <span class="nav-icon icon-section-guests" style="margin: 2px 4px 0px; font-size: 3.3rem;"></span>
    <span style="vertical-align: super;"></span>
    <span style="vertical-align: super;">Clientes</span>
  </a>
</li>



<?php
} 
?>

            <?php if($_SESSION['MM_IdRol'] == "1" or $_SESSION['MM_IdRol'] == "2"){ 
?>
      <li class="<?php
  if (
    strpos($_SERVER['PHP_SELF'], 'documentos.php') !== false ||
    strpos($_SERVER['PHP_SELF'], 'productos.php') !== false ||
    strpos($_SERVER['PHP_SELF'], 'estadistica-ventas.php') !== false
  ) echo 'active';
?>">
  <a title="Reportes" href="documentos.php">
    <span class="nav-icon icon-section-charts" style="margin: 2px 4px 0px;"></span>
        <span style="vertical-align: super;"></span>
     <span style="vertical-align: super;">Reportes</span>
  </a>
</li>

<?php
} 
?>


            <?php if($_SESSION['MM_IdRol'] == "1" or $_SESSION['MM_IdRol'] == "2" or $_SESSION['MM_IdRol'] == "4"){ 
?>
<li class="<?php
  if (
    strpos($_SERVER['PHP_SELF'], 'cocina.php') !== false ||
    strpos($_SERVER['PHP_SELF'], 'cocina-ver-productos.php') !== false ||
    strpos($_SERVER['PHP_SELF'], 'cocina-barra.php') !== false ||
    strpos($_SERVER['PHP_SELF'], 'cocina-ver-productos-barra.php') !== false
  ) echo 'active';
?>">
  <a title="Cocina" href="cocina.php">
    <span class="nav-icon icon-section-kds" style="margin: 2px 7px 0px; font-size: 3.3rem;"></span>
    <span style="vertical-align: super;"></span>
    <span style="vertical-align: super;">Cocina</span>
  </a>
</li>

<?php
} 
?>



               <?php if($_SESSION['MM_IdRol'] == "1"){ 
?>
<li class="<?php
  if (
    strpos($_SERVER['PHP_SELF'], 'online-menu.php') !== false ||
    strpos($_SERVER['PHP_SELF'], 'online-diseno.php') !== false ||
    strpos($_SERVER['PHP_SELF'], 'online-apariencia.php') !== false ||
    strpos($_SERVER['PHP_SELF'], 'online-horarios.php') !== false ||
    strpos($_SERVER['PHP_SELF'], 'online-costo-envio.php') !== false ||
    strpos($_SERVER['PHP_SELF'], 'online-ordenes.php') !== false ||
    strpos($_SERVER['PHP_SELF'], 'online-seguimiento.php') !== false ||
    strpos($_SERVER['PHP_SELF'], 'online-cupones.php') !== false ||
    strpos($_SERVER['PHP_SELF'], 'online-medio-pago.php') !== false ||
    strpos($_SERVER['PHP_SELF'], 'online-registro-cliente.php') !== false
  ) echo 'active';
?>">
  <a title="Tienda Online" href="online-menu.php">
    <span class="nav-icon icon-online-menu-phone" style="margin: 2px 9px 0px; font-size: 3.3rem;"></span>
    <span style="vertical-align: super;">Tienda Online</span>
  </a>
</li>

<?php
} 
?>  



               <?php if($_SESSION['MM_IdRol'] == "1"){ 
?>
 <li class="<?php
  if (
    strpos($_SERVER['PHP_SELF'], 'administracion.php') !== false ||
    strpos($_SERVER['PHP_SELF'], 'mesas.php') !== false ||
    strpos($_SERVER['PHP_SELF'], 'mesas-editar.php') !== false ||
    strpos($_SERVER['PHP_SELF'], 'platos.php') !== false ||
    strpos($_SERVER['PHP_SELF'], 'plato-editar.php') !== false ||
  
    strpos($_SERVER['PHP_SELF'], 'bebida-editar.php') !== false ||
    strpos($_SERVER['PHP_SELF'], 'usuario.php') !== false ||
    strpos($_SERVER['PHP_SELF'], 'usuario-editar.php') !== false ||
    strpos($_SERVER['PHP_SELF'], 'qr-menu.php') !== false ||
    strpos($_SERVER['PHP_SELF'], 'medios-pago.php') !== false ||
    strpos($_SERVER['PHP_SELF'], 'roles.php') !== false ||
    strpos($_SERVER['PHP_SELF'], 'roles-editar.php') !== false ||
    strpos($_SERVER['PHP_SELF'], 'categorias.php') !== false ||
    strpos($_SERVER['PHP_SELF'], 'categorias-bebidas.php') !== false ||
    strpos($_SERVER['PHP_SELF'], 'categorias-editar.php') !== false ||
    strpos($_SERVER['PHP_SELF'], 'categoriasbebidas-editar.php') !== false ||
    strpos($_SERVER['PHP_SELF'], 'configuracion.php') !== false ||
    strpos($_SERVER['PHP_SELF'], 'cocinas.php') !== false ||
    strpos($_SERVER['PHP_SELF'], 'impresoras.php') !== false ||
    strpos($_SERVER['PHP_SELF'], 'instalador.php') !== false ||
    strpos($_SERVER['PHP_SELF'], 'turnos.php') !== false ||
    strpos($_SERVER['PHP_SELF'], 'cocina-kds.php') !== false
  ) echo 'active';
?>">
  <a title="Administración" href="administracion.php">
    <span class="glyph-icon icon-linecons-cog"></span>
    <span style="vertical-align: text-top;">Administración</span>
  </a>
</li>

<?php
} 
?>  
     
        </ul>
      </li>
    </ul>
 
    
 
    <ul class="nav navbar-nav navbar-right">
      <li>

     <?php include("includes/reloj.php"); ?>
      </li>
      <li class="dropdown">
        <a href="#" class="nav-button dropdown-toggle" data-toggle="dropdown">
          <?php if ((isset ($row_datosusuario2['usu_imagenperfil'])) && ($row_datosusuario2['usu_imagenperfil']!=""))
{   ?><img src="imagenes/usuarios/<?php echo ObtenerfotoUsuario ($_SESSION['MM_IdUsuario']); ?>" class="user-picture"><?php
  }
  else 
 { ?>
<i class="nav-icons fas fa-user-circle-o"></i> 
 <?php }?><?php if ((isset ($_SESSION['MM_Username'])) && ($_SESSION['MM_Username']!=""))
{   ?><span class="nav-label ng-binding "><?php echo ObtenerNombreUsuario ($_SESSION['MM_IdUsuario']);?></span><?php
  } else { ?><?php }?></a>
        <ul class="dropdown-menu" id="tool-profile">
          <li><a href="mis-ventas.php">Mis Pedidos</a></li>
          <li><a href="mi-cuenta.php">Mi cuenta</a></li>
         

          <li><a href="login.php">Salir</a></li>
        </ul>
      </li>

<li class="dropdown nav-dropdown">


<a href="#" data-toggle="dropdown" class="nav-button dropdown-toggle" ng-class="{ active: getNotViewedCount() }" ng-click="toggleMenu()">
<span class="nav-icons icon-linecons-megaphone"></span> 

<span class="nav-notifications-count ng-binding "  style="display: <?php 
  if (  $row_datosstocknoti['beb_stocktotal']!=NULL or $row_datosstocknotipla['pla_stocktotal']!=NULL)
  echo "block!important"; 
else 
 
  echo "none!important";
   ?>;"><?php echo $totalRows_datosstocknoti+$totalRows_datosstocknotipla;?></span>
<div class="nav-notifications-bubble ng-hide " ng-show="getNotViewedCount()"  style="display: <?php 
  if (  $row_datosstocknoti['beb_stocktotal']!=NULL or $row_datosstocknotipla['pla_stocktotal']!=NULL)
  echo "block!important"; 
else 
 
  echo "none!important";
   ?>;">¡Tienes nuevos mensajes!</div>


</a>
       
        <ul class="dropdown-menu nav-notifications-menu" id="tool-alertas">
        <li class="empty ng-scope " ng-if="!notViewed.length" style="padding: 2;line-height: 0.7rem;border-top: none;font-style: initial;color: #575757;font-weight: lighter;text-align: initial;border-bottom: none;"><p >Notificaciones</p></li>
         <li class="empty ng-scope " ng-if="!notViewed.length"  style="display: <?php 
  if (  $row_datosstocknoti['beb_stocktotal']!=NULL or $row_datosstocknotipla['pla_stocktotal']!=NULL)
  echo "none!important"; 
else 
 
  echo "block!important";
   ?>;">No hay nuevas notificaciones</li>
   <div id="tool-notificaciones">
<?php if($row_datosstocknoti) { do { ?>
        <li style="display: <?php 
  if (  $row_datosstocknoti['beb_stocktotal']!=NULL)
  echo "block!important"; 
else 
 
  echo "none!important";
   ?>;" class="unread ng-scope  status-notification-stock "><a ui-sref="notifications.show({ notificationId: notification.id })" href="notificaciones.php?recordID=<?php echo $row_datosstocknoti['beb_codigo']; ?>"><div class="notification-icon icon"></div><div class="notification-content"><h5 class="ng-binding ">Se está agotando "<?php echo substr($row_datosstocknoti['beb_nombre'], 0, 10); ?>..."</h5><p ng-bind-html="notification.previewText" class="ng-binding ">¡Hola! Queremos comunicarte que el producto <?php echo $row_datosstocknoti['beb_nombre']; ?> está...</p></div></a></li>


      <?php } while ($row_datosstocknoti = mysql_fetch_assoc($datosstocknoti));}
    else  echo  "" ?>

<?php if($row_datosstocknotipla) { do { ?>
        <li style="display: <?php 
  if (  $row_datosstocknotipla['pla_stocktotal']!=NULL)
  echo "block!important"; 
else 
 
  echo "none!important";
   ?>;" class="unread ng-scope  status-notification-stock "><a ui-sref="notifications.show({ notificationId: notification.id })" href="notificaciones.php?recordIDs=<?php echo $row_datosstocknotipla['pla_codigo']; ?>"><div class="notification-icon icon"></div><div class="notification-content"><h5 class="ng-binding ">Se está agotando "<?php echo substr($row_datosstocknotipla['pla_nombre'], 0, 10); ?>..."</h5><p ng-bind-html="notification.previewText" class="ng-binding ">¡Hola! Queremos comunicarte que el producto <?php echo $row_datosstocknotipla['pla_nombre']; ?> está...</p></div></a></li>


      <?php } while ($row_datosstocknotipla = mysql_fetch_assoc($datosstocknotipla));}
    else  echo  "" ?>


      </div>
          <li class="notifications-see-all"><a href="notificaciones.php">Más</a></li>

        </ul>
      </li>


<li class="dropdown nav-dropdown">


<a href="#" data-toggle="dropdown" class="nav-button dropdown-toggle" ng-class="{ active: getNotViewedCount() }" ng-click="toggleMenu()">
<span class="nav-icons icon-linecons-mail"></span> 

<span class="nav-notifications-count ng-binding "  style="display: <?php 
  if (  $totalRows_datosmensajesnoti!=0)
  echo "block!important"; 
else 
 
  echo "none!important";
   ?>;"><?php echo $totalRows_datosmensajesnoti;?></span>



</a>
       
        <ul class="dropdown-menu nav-notifications-menu" id="tool-mensajeria">
        <li class="empty ng-scope " ng-if="!notViewed.length" style="padding: 2;line-height: 0.7rem;border-top: none;font-style: initial;    color: #575757;;font-weight: lighter;text-align: initial;border-bottom: none;    display: flex;
    justify-content: space-between;"><p >Mis Mensajes</p><div class="YKrXO"><a id="esme" href="actualizar-estadomensajes.php?recordID=1&redirect=<?php echo $url;?>">Marcar todas como leídas</a></div></li>
         <li class="empty ng-scope " ng-if="!notViewed.length"  style="display: <?php 
  if (  $totalRows_datosmensajesnoti2!=0)
  echo "none!important"; 
else 
 
  echo "block!important";
   ?>;">No hay nuevos mensajes</li>
   <div id="tool-mensajes">
<?php if($row_datosmensajesnoti2) { do { ?>
        <?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18

$originalDate2 = $row_datosmensajesnoti2['men_fecha'];
$newDatev2 = date("d/m/Y", strtotime($originalDate2));


?>
        <li  class="<?php 
  if (  $row_datosmensajesnoti2['men_leido']=='no')
  echo "un"; 
else 
 
  echo "";
   ?>read ng-scope  status-notification-stock "><a ui-sref="notifications.show({ notificationId: notification.id })" href="mensajes.php?recordID=<?php echo $row_datosmensajesnoti2['men_codigo']; ?>"><img src="imagenes/turestobarlogo.png" alt="aslv1224"><span class="noti-icon ico-point<?php 
  if (  $row_datosmensajesnoti2['men_leido']=='no')
  echo "no"; 
else 
 
  echo "";
   ?>"></span><div class="notification-content"><h5 class="ng-binding "><?php echo strip_tags(substr($row_datosmensajesnoti2['men_asunto'], 0, 30)); ?>...</h5><p ng-bind-html="notification.previewText" class="ng-binding "><?php echo strip_tags(substr($row_datosmensajesnoti2['men_texto'], 0, 32)); ?>...</p>
<span class="amp tiempo timeago" style="color: #999!important;
font-size: 0.9rem!important;"><span class="icon-linecons-clock"></span> <?php if (isset($row_datosmensajesnoti2['men_fecha']) ) { echo $newDatev2; }else {}?></span>
        </div></a></li>


      <?php } while ($row_datosmensajesnoti2 = mysql_fetch_assoc($datosmensajesnoti2));}
    else  echo  "" ?>
      </div>
          <li class="notifications-see-all"><a href="mensajes.php">Más</a></li>

        </ul>
      </li>

     <li class="dropdown" >
        <a href="#" class="nav-button dropdown-toggle btn-svg" data-toggle="dropdown">
        <svg viewBox="0 0 24 24" style="width: 24px;height: 24px;"><path d="M16,12A2,2 0 0,1 18,10A2,2 0 0,1 20,12A2,2 0 0,1 18,14A2,2 0 0,1 16,12M10,12A2,2 0 0,1 12,10A2,2 0 0,1 14,12A2,2 0 0,1 12,14A2,2 0 0,1 10,12M4,12A2,2 0 0,1 6,10A2,2 0 0,1 8,12A2,2 0 0,1 6,14A2,2 0 0,1 4,12Z"></path></svg>
        </a>
        <ul class="dropdown-menu" id="tool-soporte">
          <li><a href="http://blog.turestobar.com/#contact" target="_blank">Soporte</a></li>
            <li class="divider"></li>
          <li><a href="http://help-center.turestobar.com" target="_blank">Tutorial</a></li>
         
        </ul>
      </li>
    </ul>
  </div>
</nav>
<?php
mysql_free_result($datosstocknoti);
?>
