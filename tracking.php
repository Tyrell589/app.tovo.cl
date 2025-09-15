<?php
if (!isset($_SESSION)) {
    session_start();
}
  //echo 'session_id(): ' . session_id(); 
  // echo "<br />\n"; 
   //echo 'session_name(): ' . session_name(); 
   //echo "<br />\n"; 

//$session_id=session_id();


// Generar un ID aleatorio único para el carrito si aún no existe
if (!isset($_SESSION['carrito_id'])) {
    $_SESSION['carrito_id'] = 'cart_' . uniqid() . '_' . rand(1000, 9999);
}

// Mostrar el ID del carrito
//echo "ID del carrito: " . $_SESSION['carrito_id'];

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


if (isset($_REQUEST['tracking'])) {
$_GET['tracking']; 
} else {
$_GET['tracking']= "";
}



mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscaja = "SELECT * FROM variable where var_codigo=1";
$datoscaja = mysql_query($query_datoscaja, $conexion_restaurant) or die(mysql_error());
$row_datoscaja = mysql_fetch_assoc($datoscaja);
$totalRows_datoscaja = mysql_num_rows($datoscaja);

//EMPIEZA A BUSCAR LA ORDEN
 mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosorden = "SELECT * FROM orden WHERE orden.ord_codigo='".$_GET['tracking']."'";
$datosorden = mysql_query($query_datosorden, $conexion_restaurant) or die(mysql_error());
$row_datosorden = mysql_fetch_assoc($datosorden);
$totalRows_datosorden = mysql_num_rows($datosorden);

//VALIDAR QUE LA ORDEN NO SEA DE LOCAL
 mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosordenlocal = "SELECT * 
FROM orden 
WHERE 
(
    ord_codigo = '".$_GET['tracking']."' 
    AND ord_delivery = 0 
    AND ord_estadodelivery = 0 
    AND ord_deliverymenuonline = 0
)
and 
(
    ord_codigo = '".$_GET['tracking']."' 
    AND ord_mostrador = 0  
    AND ord_estadomostrador = 0 
    AND ord_mostradormenuonline = 0
)";
$datosordenlocal = mysql_query($query_datosordenlocal, $conexion_restaurant) or die(mysql_error());
$row_datosordenlocal = mysql_fetch_assoc($datosordenlocal);
$totalRows_datosordenlocal = mysql_num_rows($datosordenlocal);
//echo $totalRows_datosordenlocal;
//VALIDAR QUE LA ORDEN NO SEA DE LOCAL

//EMPIEZA CARRITO LISTA DE BEBIDAS
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarrito = sprintf("SELECT * FROM ordenproductomenu WHERE ordenproductomenu.beb_codigo != ''  and ordenproductomenu.ord_codigo='".$_GET['tracking']."'");
$datoscarrito = mysql_query($query_datoscarrito, $conexion_restaurant) or die(mysql_error());
$row_datoscarrito = mysql_fetch_assoc($datoscarrito);
$totalRows_datoscarrito = mysql_num_rows($datoscarrito);

//EMPIEZA CARRITO LISTA DE PLATOS
 mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarrito2 = "SELECT * FROM ordenproductomenu WHERE ordenproductomenu.pla_codigo != '' and ordenproductomenu.ord_codigo='".$_GET['tracking']."'";
$datoscarrito2 = mysql_query($query_datoscarrito2, $conexion_restaurant) or die(mysql_error());
$row_datoscarrito2 = mysql_fetch_assoc($datoscarrito2);
$totalRows_datoscarrito2 = mysql_num_rows($datoscarrito2);



  //VALIDAR SI EL CARRITO TIENE CUPONES ACTIVOS APLICADOS
   mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscupon = "SELECT * FROM cupon INNER JOIN ordenproductomenu ON cupon.cup_codigo=ordenproductomenu.cup_codigo where ordenproductomenu.ord_codigo='".$_GET['tracking']."'";
$datoscupon = mysql_query($query_datoscupon, $conexion_restaurant) or die(mysql_error());
$row_datoscupon = mysql_fetch_assoc($datoscupon);
$totalRows_datoscupon = mysql_num_rows($datoscupon);
  //VALIDAR SI EXISTEN CUPONES




?>
<?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
$hoy = date("d/m/Y H:i:s");                   // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
?> 
<?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)


$diactual = date("Y/m/d");
$fechadeventa = $row_datosorden['ord_fecha'];
$fechaventafinal = date("d/m/Y H:i:s", strtotime($fechadeventa));

$fechaActual = date("Y-m-d H:i:s"); 
$fechaRegistro = date("d-m-Y H:i:s", strtotime($fechadeventa));
$segundosFechaActual = strtotime($fechaActual);
$segundosFechaRegistro = strtotime($fechaRegistro);
$segundosTranscurridos = $segundosFechaActual - $segundosFechaRegistro;
$diasTranscurridos = $segundosTranscurridos / 86400;
$diastranscurridosf = round($diasTranscurridos+1);
  $minutostranscurridos = round(($segundosTranscurridos / 60));
                  // 17:16:18
$hoyd = date("Y/m/d H:i:s");                   // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
$originalDate = $row_datosorden['ord_fecha'];
$originalDatetimedelivery = $row_datosorden['ord_timedelivery'];
$newDatev = date("d/m/Y H:i:s", strtotime($originalDate));

//obtener horas de delivery
$newDatevdeliverya = date("H:i", strtotime($originalDate));
$newDatevdelivery = date("H:i", strtotime($originalDatetimedelivery));
// hora para enviar 
$newDatevdeliveryenvio = date("i", strtotime($originalDate))-$originalDatetimedelivery;

 

//hora a convertir a minutos
$horaEntrada = ''.$newDatevdelivery.''; 
 
//realizamos una partición que separe la parte de la hora y la parte de los minutos
$v_HorasPartes = explode(":", $horaEntrada);
 
//la parte de la hora la multiplicamos por 60 para pasarla a minutos y así realizar la suma de los minutos totales
//$minutosTotales=  (($v_HorasPartes[0] * 60))*$diastranscurridos + $v_HorasPartes[1];


//hora a convertir a minutos
$horaEntradass= ''.$newDatevdeliverya.''; 
 
//realizamos una partición que separe la parte de la hora y la parte de los minutos
$v_HorasPartess = explode(":", $horaEntradass);
 
//la parte de la hora la multiplicamos por 60 para pasarla a minutos y así realizar la suma de los minutos totales
$minutosTotaless=(($v_HorasPartess[0] * 60))*$diastranscurridosf + $v_HorasPartess[1];

//devolverá 600 que serán los minutos totales.
$Obtenerdiferenciahora = $minutosTotaless-$originalDatetimedelivery;
$hoydia = date("H:i"); 
//hora a convertir a minutos
$horaEntradasss= ''.$hoydia.''; 
 
//realizamos una partición que separe la parte de la hora y la parte de los minutos
$v_HorasPartesss = explode(":", $horaEntradasss);
 
//la parte de la hora la multiplicamos por 60 para pasarla a minutos y así realizar la suma de los minutos totales
$minutosTotalesss= ($v_HorasPartesss[0] * 60) + $v_HorasPartesss[1];
$Obtenerdiferenciahorafinal = $minutosTotalesss-$minutosTotaless-$originalDatetimedelivery ;
$Obtenerdiferenciahorafinal2 = $minutosTotalesss-$minutosTotaless-$originalDatetimedelivery ;
$Obtenerdiferenciahorafinalef =  $minutostranscurridos;
?>

                                    <?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
          
             // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
$originalDate2 = $row_datosorden['ord_fechamnodificacion'];
$newDatev2 = date("d/m/Y H:i", strtotime($originalDate2));

function estadoPaso($row, $paso) {
    $isCancelado = ($row['flg_del'] == 0);
    $deliveryEstado = intval($row['ord_estadodelivery']);
    $mostradorEstado = intval($row['ord_estadomostrador']);

    // Paso "recibido": se completa a menos que esté cancelado
    // if ($paso === 'recibido') {
    //           if ($deliveryEstado === 5 || $mostradorEstado === 5) return 'current';
    //     if ($deliveryEstado > 5 || $mostradorEstado > 5) return 'pending';

    //     return $isCancelado ? 'canceled' : 'completed';
    // }
    if ($paso === 'recibido') {
    if ($isCancelado) return 'canceled';
    if ($deliveryEstado === 5 || $mostradorEstado === 5) return 'current';
    return 'completed';
}

    // Si está cancelado o en estado 5, todos los siguientes pasos quedan pendientes
    if ($isCancelado || $deliveryEstado === 5 || $mostradorEstado === 5) {
        return 'pending';
    }

    // Paso "preparación"
    if ($paso === 'preparacion') {
        if ($deliveryEstado === 1 || $mostradorEstado === 1) return 'current';
        if ($deliveryEstado > 1 || $mostradorEstado > 1) return 'completed';
        return 'current';
    }

    // Paso "camino"
    if ($paso === 'camino') {
        if ($deliveryEstado === 2 || $mostradorEstado === 2) return 'current';
        if ($deliveryEstado > 2 || $mostradorEstado > 2) return 'completed';
        return 'pending';
    }

    // Paso "entregado"
    if ($paso === 'entregado') {
        if ($deliveryEstado === 3 || $mostradorEstado === 3) return 'completed';
        return 'pending';
    }

    return 'pending'; // fallback por seguridad
}





function iconoPaso($row, $paso) {
    $estado = estadoPaso($row, $paso);

    $iconos = [
        'recibido'    => 'status',
        'preparacion' => 'plate',
        'camino'      => 'delivery',
        'entregado'   => 'home',
    ];

    // Si es cancelado, y estamos en "recibido", ícono de cancelación
    if ($paso === 'recibido' && $estado === 'canceled') {
        return 'close-white';
    }

    // Si el paso está completo, usar ícono con -white
    if ($estado === 'completed') {
        return $iconos[$paso] . '-white';
    }

    // Para pasos "current" o "pending", ícono normal
    return $iconos[$paso];
}




function mensajePaso($row, $paso, $tipo = 'titulo') {
    $estado = estadoPaso($row, $paso);

    if ($estado === 'canceled') {
        return $tipo === 'titulo' ? 'Pedido fue cancelado.' : '';
    }

    // Paso RECIBIDO
    if ($paso === 'recibido' && ($row['ord_estadodelivery'] == 5 || $row['ord_estadomostrador'] == 5)) {
        return $tipo === 'titulo'
            ? 'Tu pedido está siendo verificado 🕵️‍♂️'
            : 'Te avisaremos cuando tu pedido esté confirmado.';
    }
    if ($paso === 'recibido' && ($row['ord_estadodelivery'] == 0 || $row['ord_estadomostrador'] == 0 &&
      $row['ord_estadodelivery'] != 5 || $row['ord_estadomostrador'] != 5)) {
    // if ($paso === 'recibido') {
        return $tipo === 'titulo'
            ? 'Hemos recibido tu pedido 🎉'
            : 'Te avisaremos cuando tu pedido esté en preparación.';
    }

    // Paso PREPARACIÓN
    if ($paso === 'preparacion') {
        return $tipo === 'titulo'
            ? 'Estamos preparando tu pedido 🥣'
            : 'Te avisaremos cuando tu pedido esté en camino.';
    }

    // Paso CAMINO
    if ($paso === 'camino') {
        return $tipo === 'titulo'
            ? 'Tu pedido está en camino 🚀'
            : 'Prepará la mesa, en minutos recibirás tu pedido.';
    }

    // Paso ENTREGADO
    if ($paso === 'entregado') {
        return $tipo === 'titulo'
            ? 'Tu pedido fue entregado 🎁'
            : 'Recibiste tu pedido, ¡que lo disfrutes!';
    }

    return '';
}



?>

<html lang="es" class="notranslate" translate="no" data-critters-container="" data-appearance-color-palette="<?php echo $row_datoscaja['var_coloronline']; ?>" style="--typography-font-family: <?php echo $row_datoscaja['var_tipografiaonline']; ?>;"><head>
  <meta charset="utf-8">
    <meta content="<?php if (isset($row_datoscaja["var_nombreonline"])) { ?><?php echo $row_datoscaja['var_nombreonline']; ?><?php } else{?><?php echo $row_datoscaja['var_nombre']; ?><?php }?>" name="application-name">
    <link href="imagenes/favicon.ico" rel="shortcut icon" type="image/x-icon">
  <title><?php if (isset($row_datoscaja["var_nombreonline"])) { ?><?php echo $row_datoscaja['var_nombreonline']; ?><?php } else{?><?php echo $row_datoscaja['var_nombre']; ?><?php }?> - Menú Online</title>
<!--   <base href="/"> -->
  <meta name="viewport" content="width=device-width, initial-scale=1">



<style>*{box-sizing:border-box}body{font-family:var(--typography-font-family);margin:0;padding:0;color:#3d3d3d}:root{--color-primary:#ff5023;--color-primary--extra-light:#fde9e9;--typography-font-family:"Barlow", sans-serif}@-webkit-keyframes fa-spin{0%{-webkit-transform:rotate(0deg);transform:rotate(0)}to{-webkit-transform:rotate(359deg);transform:rotate(359deg)}}:root{font-family:-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,Helvetica,Arial,sans-serif,"Apple Color Emoji","Segoe UI Emoji",Segoe UI Symbol;--font-family:-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol";--surface-a:#ffffff;--surface-b:#f8f9fa;--surface-c:#e9ecef;--surface-d:#dee2e6;--surface-e:#ffffff;--surface-f:#ffffff;--text-color:#495057;--text-color-secondary:#6c757d;--primary-color:#2196F3;--primary-color-text:#ffffff;--surface-0:#ffffff;--surface-50:#fafafa;--surface-100:#f5f5f5;--surface-200:#eeeeee;--surface-300:#e0e0e0;--surface-400:#bdbdbd;--surface-500:#9e9e9e;--surface-600:#757575;--surface-700:#616161;--surface-800:#424242;--surface-900:#212121;--gray-50:#fafafa;--gray-100:#f5f5f5;--gray-200:#eeeeee;--gray-300:#e0e0e0;--gray-400:#bdbdbd;--gray-500:#9e9e9e;--gray-600:#757575;--gray-700:#616161;--gray-800:#424242;--gray-900:#212121;--content-padding:1rem;--inline-spacing:.5rem;--border-radius:3px;--surface-ground:#f8f9fa;--surface-section:#ffffff;--surface-card:#ffffff;--surface-overlay:#ffffff;--surface-border:#dee2e6;--surface-hover:#e9ecef;--maskbg:rgba(0, 0, 0, .4);--highlight-bg:#E3F2FD;--highlight-text-color:#495057;--focus-ring:0 0 0 .2rem #a6d5fa;color-scheme:light}:root{--blue-50:#f4fafe;--blue-100:#cae6fc;--blue-200:#a0d2fa;--blue-300:#75bef8;--blue-400:#4baaf5;--blue-500:#2196f3;--blue-600:#1c80cf;--blue-700:#1769aa;--blue-800:#125386;--blue-900:#0d3c61;--green-50:#f6fbf6;--green-100:#d4ecd5;--green-200:#b2ddb4;--green-300:#90cd93;--green-400:#6ebe71;--green-500:#4caf50;--green-600:#419544;--green-700:#357b38;--green-800:#2a602c;--green-900:#1e4620;--yellow-50:#fffcf5;--yellow-100:#fef0cd;--yellow-200:#fde4a5;--yellow-300:#fdd87d;--yellow-400:#fccc55;--yellow-500:#fbc02d;--yellow-600:#d5a326;--yellow-700:#b08620;--yellow-800:#8a6a19;--yellow-900:#644d12;--cyan-50:#f2fcfd;--cyan-100:#c2eff5;--cyan-200:#91e2ed;--cyan-300:#61d5e4;--cyan-400:#30c9dc;--cyan-500:#00bcd4;--cyan-600:#00a0b4;--cyan-700:#008494;--cyan-800:#006775;--cyan-900:#004b55;--pink-50:#fef4f7;--pink-100:#fac9da;--pink-200:#f69ebc;--pink-300:#f1749e;--pink-400:#ed4981;--pink-500:#e91e63;--pink-600:#c61a54;--pink-700:#a31545;--pink-800:#801136;--pink-900:#5d0c28;--indigo-50:#f5f6fb;--indigo-100:#d1d5ed;--indigo-200:#acb4df;--indigo-300:#8893d1;--indigo-400:#6372c3;--indigo-500:#3f51b5;--indigo-600:#36459a;--indigo-700:#2c397f;--indigo-800:#232d64;--indigo-900:#192048;--teal-50:#f2faf9;--teal-100:#c2e6e2;--teal-200:#91d2cc;--teal-300:#61beb5;--teal-400:#30aa9f;--teal-500:#009688;--teal-600:#008074;--teal-700:#00695f;--teal-800:#00534b;--teal-900:#003c36;--orange-50:#fff8f2;--orange-100:#fde0c2;--orange-200:#fbc791;--orange-300:#f9ae61;--orange-400:#f79530;--orange-500:#f57c00;--orange-600:#d06900;--orange-700:#ac5700;--orange-800:#874400;--orange-900:#623200;--bluegray-50:#f7f9f9;--bluegray-100:#d9e0e3;--bluegray-200:#bbc7cd;--bluegray-300:#9caeb7;--bluegray-400:#7e96a1;--bluegray-500:#607d8b;--bluegray-600:#526a76;--bluegray-700:#435861;--bluegray-800:#35454c;--bluegray-900:#263238;--purple-50:#faf4fb;--purple-100:#e7cbec;--purple-200:#d4a2dd;--purple-300:#c279ce;--purple-400:#af50bf;--purple-500:#9c27b0;--purple-600:#852196;--purple-700:#6d1b7b;--purple-800:#561561;--purple-900:#3e1046;--red-50:#fff5f5;--red-100:#ffd1ce;--red-200:#ffada7;--red-300:#ff8980;--red-400:#ff6459;--red-500:#ff4032;--red-600:#d9362b;--red-700:#b32d23;--red-800:#8c231c;--red-900:#661a14;--primary-50:#f4fafe;--primary-100:#cae6fc;--primary-200:#a0d2fa;--primary-300:#75bef8;--primary-400:#4baaf5;--primary-500:#2196f3;--primary-600:#1c80cf;--primary-700:#1769aa;--primary-800:#125386;--primary-900:#0d3c61}@layer primeng{*{box-sizing:border-box}}@layer primeng{@-webkit-keyframes p-fadein{0%{opacity:0}to{opacity:1}}}@-webkit-keyframes p-icon-spin{0%{-webkit-transform:rotate(0);transform:rotate(0)}to{-webkit-transform:rotate(359deg);transform:rotate(359deg)}}</style>

<link rel="stylesheet" href="css/menu-v2.css" media="all" onload="this.media='all'"><noscript><link rel="stylesheet" href="css/menu-v2.css"></noscript>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap">

<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap">


<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Commissioner:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap">


<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=BioRhyme:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap">

<meta name="description" content="Realiza tu pedido a través de nuestro Menú Digital para take away o delivery. Encuentra toda la información de <?php if (isset($row_datoscaja["var_nombreonline"])) { ?><?php echo $row_datoscaja['var_nombreonline']; ?><?php } else{?><?php echo $row_datoscaja['var_nombre']; ?><?php }?>: carta de productos, precios, dirección y teléfonos y horarios.">

<link rel="canonical" href="<?php echo $row_datoscaja['var_https']; ?>://<?php echo $row_datoscaja['var_subdominio']; ?>.<?php echo $row_datoscaja['var_dominio']; ?>.<?php echo $row_datoscaja['var_com']; ?>">

<style>@layer primeng{.p-sidebar{position:fixed;transition:transform .3s;display:flex;flex-direction:column}.p-sidebar-content{position:relative;overflow-y:auto;flex-grow:1}.p-sidebar-header{display:flex;align-items:center}.p-sidebar-footer{margin-top:auto}.p-sidebar-icon{display:flex;align-items:center;justify-content:center;margin-left:auto}.p-sidebar-left{top:0;left:0;width:20rem;height:100%}.p-sidebar-right{top:0;right:0;width:20rem;height:100%}.p-sidebar-top{top:0;left:0;width:100%;height:10rem}.p-sidebar-bottom{bottom:0;left:0;width:100%;height:10rem}.p-sidebar-full{width:100%;height:100%;top:0;left:0;-webkit-transition:none;transition:none}.p-sidebar-left.p-sidebar-sm,.p-sidebar-right.p-sidebar-sm{width:20rem}.p-sidebar-left.p-sidebar-md,.p-sidebar-right.p-sidebar-md{width:40rem}.p-sidebar-left.p-sidebar-lg,.p-sidebar-right.p-sidebar-lg{width:60rem}.p-sidebar-top.p-sidebar-sm,.p-sidebar-bottom.p-sidebar-sm{height:10rem}.p-sidebar-top.p-sidebar-md,.p-sidebar-bottom.p-sidebar-md{height:20rem}.p-sidebar-top.p-sidebar-lg,.p-sidebar-bottom.p-sidebar-lg{height:30rem}@media screen and (max-width: 64em){.p-sidebar-left.p-sidebar-lg,.p-sidebar-left.p-sidebar-md,.p-sidebar-right.p-sidebar-lg,.p-sidebar-right.p-sidebar-md{width:20rem}}}
</style></head>
<body style="overflow-y: auto;">
 <app-root ng-version="18.0.3"><router-outlet></router-outlet>

   <?php if ($totalRows_datosordenlocal > 0) { // SI ES DE RESTURANTE NO MUESTRA ?>

<app-not-found><div class="not-found"><a href="<?php echo $row_datoscaja['var_https']; ?>://www.<?php echo $row_datoscaja['var_dominio']; ?>.<?php echo $row_datoscaja['var_com']; ?>" target="_blank"><img class="brand-icon" src="imagenes/turestobaroscuro.png" alt="<?php if (isset($row_datoscaja["var_nombreonline"])) { ?><?php echo $row_datoscaja['var_nombreonline']; ?><?php } else{?><?php echo $row_datoscaja['var_nombre']; ?><?php }?>"></a><h1>Orden <strong>no encontrada</strong></h1><img src="imagenes/assets/img/icons/not-found.svg" alt="Tienda no encontrada"></div></app-not-found>


<?php } else{ ?>
<?php
if ($row_datoscaja['var_seguimientoonline']==1) 
{
?>



<app-tracking>
   <app-header-tracking>
      <div class="header-tracking">
         
          <?php if (isset($row_datoscaja["var_portadamenuonline"]) ) { ?>
            <div class="background-image">
                     <img alt="Background Image" src="imagenes/portadas/<?php echo $row_datoscaja['var_portadamenuonline']; ?>" class="ng-star-inserted">
                     </div>
                  <?php }
else{
?>
 <div class="background-image no-image">
 </div>
<?php }?>
         
         <div class="logo">
          <?php if (isset($row_datoscaja["var_logomenuonline"]) ) { ?>
                       <div class="image-wrapper"><img  alt="<?php if (isset($row_datoscaja["var_nombreonline"])) { ?><?php echo $row_datoscaja['var_nombreonline']; ?><?php } else{?><?php echo $row_datoscaja['var_nombre']; ?><?php }?>"  src="imagenes/logos/<?php echo $row_datoscaja['var_logomenuonline']; ?>"></div>
                  <?php }
else{
?>
<?php }?>
       
            <!---->
            <div>
               <h1>Panchita</h1>
            </div>
         </div>
         <app-header-contact>
            <div class="header-contact">
               <a target="_blank" rel="noopener nofollow" title="Escribir al WhatsApp" href="https://api.whatsapp.com/send?phone=95889899">
                  <app-appearance-icon iconname="whatsapp">
                     <div>
                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <g clip-path="url(#clip0_20_907)">
                              <g clip-path="url(#clip1_20_907)">
                                 <path d="M0.77002 31.3072C1.01346 30.4179 1.24143 29.5834 1.46939 28.7475C1.92954 27.0631 2.39391 25.3787 2.8414 23.6901C2.87939 23.5466 2.85547 23.351 2.78371 23.2215C1.32727 20.5619 0.672924 17.7095 0.948732 14.701C1.42436 9.51548 3.92494 5.53173 8.37024 2.81586C11.0566 1.17507 14.0131 0.493995 17.1412 0.744475C22.0974 1.1413 25.9826 3.45331 28.7506 7.57356C30.6812 10.447 31.4369 13.6625 31.1822 17.1044C30.6995 23.6437 25.8067 29.2668 19.3885 30.6796C15.7692 31.4761 12.3132 31.0032 9.01474 29.3188C8.89794 29.2597 8.72908 29.2414 8.60243 29.2738C6.11311 29.9169 3.62661 30.5712 1.1387 31.2228C1.03739 31.2495 0.934661 31.2706 0.77002 31.3072ZM4.43293 27.6851C4.57928 27.6499 4.68904 27.626 4.79739 27.5964C6.13844 27.2461 7.48231 26.9013 8.81914 26.5368C9.08932 26.4637 9.29477 26.5045 9.53117 26.6438C12.4539 28.376 15.5807 28.8897 18.8974 28.1424C25.9868 26.5467 30.2774 19.0745 28.0906 12.1441C26.0994 5.83428 19.8022 2.17699 13.3221 3.58559C7.98186 4.74793 3.74904 9.42823 3.48167 15.3342C3.37191 17.7757 3.90946 20.0877 5.18578 22.1774C5.58964 22.8387 5.66141 23.3918 5.42359 24.1108C5.04084 25.2718 4.76362 26.4679 4.43152 27.6851H4.43293Z" id="colorScheme" fill="white"></path>
                                 <path d="M8.32514 12.4687C8.34484 11.1895 8.8458 10.1384 9.75343 9.26449C10.0349 8.99431 10.3684 8.85641 10.7596 8.86204C10.9721 8.86485 11.1874 8.84656 11.3956 8.8747C11.7967 8.92818 12.0626 9.03231 12.2132 9.39255C12.6438 10.4184 13.0857 11.44 13.4867 12.4757C13.5543 12.6516 13.5106 12.9344 13.4079 13.0991C13.1335 13.5395 12.8155 13.9532 12.4848 14.3543C12.2653 14.6217 12.2315 14.8538 12.413 15.1578C13.6485 17.2221 15.3597 18.7278 17.6055 19.6116C17.9531 19.748 18.1445 19.7044 18.3879 19.4089C18.7651 18.9502 19.1394 18.4872 19.5067 18.02C19.7656 17.6907 19.919 17.6091 20.2989 17.7822C21.3768 18.2761 22.4449 18.7926 23.5059 19.3231C23.6241 19.3822 23.7325 19.5862 23.7367 19.7283C23.7775 20.871 23.4257 21.8152 22.4027 22.4653C21.1531 23.2604 19.8514 23.3153 18.4682 22.9255C14.8869 21.9165 12.2343 19.6707 10.1024 16.7142C9.40304 15.7446 8.76559 14.7469 8.494 13.5649C8.41098 13.2046 8.38002 12.8345 8.32373 12.4687H8.32514Z" id="colorScheme" fill="white"></path>
                              </g>
                           </g>
                           <defs>
                              <clipPath id="clip0_20_907">
                                 <rect width="32" height="32" id="colorScheme" fill="white"></rect>
                              </clipPath>
                              <clipPath id="clip1_20_907">
                                 <rect width="30.46" height="30.6134" id="colorScheme" fill="white" transform="translate(0.77002 0.693314)"></rect>
                              </clipPath>
                           </defs>
                        </svg>
                     </div>
                  </app-appearance-icon>
               </a>
               <!---->
               <a target="_blank" rel="noopener nofollow" title="Llamar" href="tel:95889899">
                  <app-appearance-icon iconname="phone">
                     <div>
                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <g clip-path="url(#clip0_20_891)">
                              <g clip-path="url(#clip1_20_891)">
                                 <path d="M10.5912 13.7003C12.3231 17.1263 14.8678 19.6724 18.2798 21.3959C18.6575 20.8335 19.0227 20.2838 19.3934 19.7382C20.3083 18.391 21.58 17.7069 23.2097 17.7307C23.982 17.7419 24.6954 17.9937 25.3571 18.3896C26.6567 19.1688 27.962 19.9396 29.2602 20.7216C30.6927 21.5862 31.3446 23.0733 30.9151 24.6793C30.0002 28.1067 27.7941 30.2135 24.3121 30.9186C22.8278 31.2193 21.3729 30.941 19.9474 30.4667C11.8237 27.7667 5.98866 22.5221 2.51506 14.6991C1.91491 13.3464 1.3959 11.9166 1.12031 10.4687C0.475393 7.06229 1.73025 4.33154 4.50857 2.30726C5.61234 1.50426 6.8644 0.985251 8.25216 0.954474C9.47064 0.927894 10.4695 1.4581 11.1172 2.48213C12.0489 3.95522 12.947 5.45349 13.7794 6.98534C14.7741 8.81377 14.2061 11.1206 12.5204 12.3769C11.9999 12.7644 11.4446 13.1071 10.9074 13.4709C10.8094 13.5366 10.7157 13.6108 10.5912 13.7003ZM23.2097 28.7082C25.6369 28.7068 28.0683 26.7539 28.6349 24.177C28.7887 23.4734 28.6167 23.0635 27.9969 22.6913C26.7281 21.9303 25.4578 21.1707 24.1848 20.4167C23.0922 19.7703 22.008 20.0166 21.2974 21.0686C20.7784 21.8366 20.2677 22.6102 19.7487 23.3782C19.3053 24.0343 18.7946 24.1896 18.07 23.8665C13.473 21.8156 10.1519 18.4861 8.11226 13.8836C7.7891 13.1547 7.94299 12.6511 8.60189 12.2062C9.42867 11.6466 10.2694 11.1052 11.085 10.5289C11.9006 9.95391 12.186 8.89071 11.7006 8.02756C10.8934 6.59084 10.0358 5.1821 9.17966 3.77476C8.93484 3.37326 8.52775 3.19 8.0591 3.29072C5.89353 3.75377 4.39525 5.01702 3.60205 7.09166C3.05226 8.52839 3.25651 9.94412 3.73495 11.3599C6.46989 19.4598 11.8433 24.9996 19.8495 27.9766C20.8609 28.3529 21.8905 28.704 23.2097 28.7096V28.7082Z" id="colorScheme" fill="white"></path>
                              </g>
                           </g>
                           <defs>
                              <clipPath id="clip0_20_891">
                                 <rect width="32" height="32" id="colorScheme" fill="white"></rect>
                              </clipPath>
                              <clipPath id="clip1_20_891">
                                 <rect width="30.09" height="30.0914" id="colorScheme" fill="white" transform="translate(0.954956 0.9543)"></rect>
                              </clipPath>
                           </defs>
                        </svg>
                     </div>
                  </app-appearance-icon>
               </a>
               <!---->
               <a title="Instagram" target="_blank" rel="noopener nofollow" href="panchitaresto">
                  <app-appearance-icon iconname="instagram">
                     <div>
                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <g clip-path="url(#clip0_20_878)">
                              <path d="M8.50445 1.00998C13.5011 1.00998 18.4978 1.00998 23.4945 1.00998C23.7613 1.05885 24.0281 1.10376 24.2936 1.15659C28.2164 1.94512 30.9835 5.31718 30.9875 9.32323C30.9928 13.7718 30.9928 18.2203 30.9822 22.6688C30.9822 23.2024 30.9386 23.744 30.8422 24.267C30.2359 27.5242 27.6749 30.1315 24.4111 30.8051C23.8339 30.9239 23.2329 30.9781 22.6412 30.9794C18.2125 30.9939 13.7825 30.9834 9.35374 30.9887C8.16764 30.99 7.02513 30.7787 5.94998 30.2807C3.48137 29.1395 1.89506 27.2507 1.23465 24.6038C1.14351 24.2379 1.08408 23.8628 1.00879 23.4917C1.00879 18.495 1.00879 13.4983 1.00879 8.503C1.02992 8.41847 1.05898 8.33658 1.06955 8.25072C1.17521 7.43578 1.37994 6.64725 1.72996 5.90494C2.88568 3.46407 4.7652 1.88965 7.39628 1.23452C7.76215 1.14338 8.13462 1.08395 8.50445 1.00998ZM16.0001 28.3008V28.3127C18.1755 28.3127 20.3522 28.3114 22.5276 28.3127C23.1946 28.3127 23.8471 28.24 24.4837 28.03C26.6565 27.3102 28.3366 25.214 28.3207 22.5843C28.2943 18.1939 28.3247 13.8021 28.3009 9.41172C28.297 8.77905 28.2045 8.1226 28.0156 7.51899C27.3341 5.32642 25.2049 3.66087 22.5844 3.67672C18.194 3.70313 13.8023 3.67276 9.41186 3.69653C8.77918 3.70049 8.12273 3.79427 7.51912 3.98183C5.34769 4.6528 3.661 6.77272 3.67685 9.41172C3.70327 13.8021 3.68742 18.1939 3.68213 22.5856C3.68213 23.5287 3.84591 24.4334 4.29631 25.2616C5.3107 27.1226 6.87059 28.2189 9.0024 28.2849C11.3323 28.3576 13.6662 28.3008 15.9975 28.3008H16.0001Z" id="colorScheme" fill="white"></path>
                              <path d="M23.7268 15.9868C23.7334 20.2491 20.2583 23.7281 15.9973 23.7268C11.7469 23.7268 8.27846 20.2623 8.27186 16.0119C8.26526 11.7496 11.7403 8.27058 16.0013 8.2719C20.2517 8.2719 23.7202 11.7377 23.7268 15.9868ZM10.9518 15.971C10.9307 18.7658 13.1721 21.031 15.9775 21.0469C18.7618 21.0627 21.0138 18.8398 21.0455 16.0423C21.0772 13.2487 18.8424 10.9783 16.0343 10.9518C13.2408 10.9254 10.9729 13.1642 10.9518 15.9696V15.971Z" id="colorScheme" fill="white"></path>
                              <path d="M24.0413 9.91761C22.9648 9.91365 22.0878 9.03266 22.093 7.96279C22.0983 6.89953 23.0031 6.00269 24.0571 6.01458C25.127 6.02647 26.0119 6.91802 26.008 7.97864C26.0027 9.04983 25.1177 9.92289 24.0426 9.91761H24.0413Z" id="colorScheme" fill="white"></path>
                           </g>
                           <defs>
                              <clipPath id="clip0_20_878">
                                 <rect width="29.98" height="29.98" id="colorScheme" fill="white" transform="translate(1.01001 1.00999)"></rect>
                              </clipPath>
                           </defs>
                        </svg>
                     </div>
                  </app-appearance-icon>
               </a>
               <!---->
               <a title="Facebook" target="_blank" rel="noopener nofollow" href="panchitaresto">
                  <app-appearance-icon iconname="facebook">
                     <div>
                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <g clip-path="url(#clip0_20_901)">
                              <g clip-path="url(#clip1_20_901)">
                                 <path d="M31.025 4.02726V27.9718C31.0059 28.0265 30.9792 28.08 30.969 28.136C30.6596 29.8037 29.2262 31.0207 27.5432 31.022C19.8465 31.0258 12.1497 31.0258 4.45293 31.022C2.55101 31.022 0.981362 29.451 0.980089 27.5479C0.974997 19.8511 0.972451 12.1543 0.981362 4.45627C0.982635 3.17687 1.56441 2.17372 2.65158 1.51301C3.06659 1.26095 3.56562 1.1502 4.02774 0.974518C12.0097 0.974518 19.9903 0.974518 27.9723 0.974518C28.0168 0.99234 28.0601 1.01907 28.1059 1.02799C29.1893 1.22149 30.018 1.7969 30.5502 2.75168C30.7678 3.14377 30.8697 3.59952 31.0237 4.02726H31.025ZM20.8242 28.677C20.954 28.677 21.0508 28.677 21.1488 28.677C23.1933 28.677 25.2365 28.677 27.281 28.677C28.2218 28.677 28.6775 28.2175 28.6775 27.2665C28.6775 19.7556 28.6775 12.2447 28.6775 4.73379C28.6775 3.77138 28.2243 3.32327 27.253 3.32327C19.7523 3.32327 12.2503 3.32327 4.74955 3.32327C3.77822 3.32327 3.32502 3.77138 3.32502 4.73379C3.32502 12.2447 3.32502 19.7556 3.32502 27.2665C3.32502 28.2162 3.78077 28.677 4.72154 28.677C8.76088 28.677 12.8002 28.677 16.8383 28.677C16.9427 28.677 17.0471 28.677 17.1565 28.677V19.0962H13.671V15.4642H17.1756C17.1756 14.9448 17.168 14.456 17.1769 13.9684C17.1884 13.3726 17.1553 12.7692 17.2444 12.1849C17.5588 10.1225 18.7186 8.70057 20.6408 7.90492C22.0399 7.32569 23.5103 7.62485 24.9603 7.53829V11.1868C24.1901 11.1868 23.4377 11.1804 22.6866 11.1881C21.5549 11.1983 20.8305 11.9124 20.814 13.0365C20.8038 13.7889 20.8114 14.5425 20.814 15.2962C20.814 15.3509 20.8293 15.4056 20.8433 15.4884H25.0443C24.8419 16.7118 24.6445 17.9021 24.4434 19.1191H20.8254V28.677H20.8242Z" id="colorScheme" fill="white"></path>
                              </g>
                           </g>
                           <defs>
                              <clipPath id="clip0_20_901">
                                 <rect width="32" height="32" id="colorScheme" fill="white"></rect>
                              </clipPath>
                              <clipPath id="clip1_20_901">
                                 <rect width="30.05" height="30.0487" id="colorScheme" fill="white" transform="translate(0.974976 0.975632)"></rect>
                              </clipPath>
                           </defs>
                        </svg>
                     </div>
                  </app-appearance-icon>
               </a>
               <!---->
            </div>
         </app-header-contact>
      </div>
   </app-header-tracking>
   <!---->
            <!-- Obtener provisoriamente los datos de todos los productos -->
         <?php   $preciototal = 0;?>
 <?php   $preciocarro = 0;?>                                    
     <?php do  { ?>
   <?php if ($totalRows_datoscarrito2 > 0) { // Show if recordset not empty ?>
<?php  if  ($row_datoscarrito2['pla_codigo']!="") { $preciototal =  $preciototal +  $row_datoscarrito2['opm_precio'];} else{$preciototal =  $preciototal +  $row_datoscarrito2['opm_precio']; }?>
<?php } else{ ?><?php }?><?php } while ($row_datoscarrito2 = mysql_fetch_assoc($datoscarrito2)); ?>
 <?php do  { ?>
   <?php if ($totalRows_datoscarrito > 0) { // Show if recordset not empty ?>
<?php  if  ($row_datoscarrito['pla_codigo']!="") { $preciototal =  $preciototal +  $row_datoscarrito['opm_precio'];} else{$preciototal =  $preciototal +  $row_datoscarrito['opm_precio']; }?>
<?php } else{ ?><?php }?><?php } while ($row_datoscarrito = mysql_fetch_assoc($datoscarrito)); ?>
 <?php if ($totalRows_datoscarrito > 0 or $totalRows_datoscarrito2 > 0)  { ?>
<!-- Obtener provisoriamente los datos de todos los productos -->


<?php if ($totalRows_datoscupon > 0) { // Si hay un cupón activo ?>   

      <?php
    // Siempre inicializamos
$costodescuento = 0;
$costodescuentoporc = 0;
// Si hay un cupón válido
if ($totalRows_datoscupon > 0 && isset($row_datoscupon["cup_codigo"])) {
  if ($row_datoscupon["cup_tipodescuento"] == 0) {
    // Cupón con valor fijo
   $costodescuento = $row_datoscupon['cup_valor'];
    number_format($costodescuento, 2, ',', '.');; 
  } else {
    // Cupón en porcentaje
    $costodescuentoporc = $preciototal * $row_datoscupon['cup_valor'] / 100;
        number_format($costodescuentoporc, 2, ',', '.'); 
  }
}
      ?>


<?php } else { // Si no hay cupón ?>

  <?php
  $costodescuento = 0;
  $costodescuentoporc = 0;
  ?>

<?php } ?>


    <?php if (($row_datoscaja["var_enviodomicilio"]==1) && isset($row_datoscaja["var_costoenviomenu"]))  { ?>
        
<?php }
else{
?>  <?php }?>
<?php if (isset($row_datoscaja["var_costoenviomenu"]) && ($row_datoscaja["var_enviodomicilio"]==1) ) { ?>
<?php  $costoenvio=$row_datoscaja['var_costoenviomenu']; ?>
<?php }
else{
?>  <?php  $costoenvio=0; ?><?php }?>

   <div class="tracking-container">
      <div class="content">
         <div class="title">Datos de tu pedido</div>



         <div class="info-row"><img src="imagenes/assets/img/icons/tracking/plate.svg" alt="plate" class="info-icon"><span class="info-text">ORDEN #<?php echo $row_datosorden['ord_codigo']; ?></span></div>
         <div class="info-row"><img src="imagenes/assets/img/icons/tracking/<?php if ($row_datosorden['ord_deliverymenuonline']==1 ) echo "delivery"; else echo "home"; ?>.svg" alt="<?php if ($row_datosorden['ord_deliverymenuonline']==1 ) echo "delivery"; else echo "home"; ?>" class="info-icon"><span class="info-text"><?php if ($row_datosorden['ord_deliverymenuonline']==1 ) echo "Envío a domicilio"; else echo "Retiro por restaurante"; ?>: <span id="address"> <?php
if ($row_datosorden['ord_delivery']==1)
{
?>

 <?php if ( isset($row_datosorden['cli_codigo']) ) {echo ObtenerNombresClient($row_datosorden['cli_codigo']);}else {}?>
<?php }
else{
?> <?php if (isset($row_datoscaja["var_direcciondel"])) { ?><?php echo $row_datoscaja['var_direcciondel']; ?><?php } else{?>Envio por delivery.<?php }?> <?php }?>  </span></span></div>
         <!----><!----><!---->
         

 <?php
if ($row_datosorden['ord_delivery']==1)
{
?>         
<div class="info-row"><img src="imagenes/assets/img/icons/tracking/money.svg" alt="money" class="info-icon"><span class="info-text">Total: <?php echo $row_datoscaja['var_moneda']; ?>&nbsp;<?php echo number_format($preciototal+$costoenvio-$costodescuento-$costodescuentoporc, 2, ',', '.'); ?></span></div>




      <?php }
else {
?> 
<div class="info-row"><img src="imagenes/assets/img/icons/tracking/money.svg" alt="money" class="info-icon"><span class="info-text">Total: <?php echo $row_datoscaja['var_moneda']; ?>&nbsp;<?php echo number_format($preciototal-$costodescuento-$costodescuentoporc, 2, ',', '.'); ?></span></div>
 <?php }?>


         <div class="info-row">
            <img src="imagenes/assets/img/icons/tracking/clock.svg" alt="clock" class="info-icon">
            <span class="info-text">
               Tiempo estimado: <?php
// Si el pedido fue cancelado
if ($row_datosorden['flg_del'] == 0) {
    echo "Cancelado";
}
// Si el pedido fue entregado
elseif ($row_datosorden['ord_estadodelivery'] == 3 || $row_datosorden['ord_estadomostrador'] == 3) {
    echo "Entregado";
}
// Caso normal: mostrar tiempo de entrega estimado y posibles retrasos
elseif (isset($row_datosorden['ord_timedelivery'])) {
    echo $row_datosorden['ord_timedelivery'] . " minutos ";
    ?>
    <span class="span-muted ng-binding  ng-hide ">
        <?php
        if ($Obtenerdiferenciahorafinal > 0) {
            echo "(Retraso de " . $Obtenerdiferenciahorafinal . " minutos)";
        } elseif ($row_datosorden['ord_timedelivery'] < $Obtenerdiferenciahorafinalef) {
            echo "(Retraso de " . ($Obtenerdiferenciahorafinalef - $row_datosorden['ord_timedelivery']) . " minutos)";
        }
        ?>
    </span>
    <?php
} else {
    echo "no definido";
}
?>

               <div class="last-updated">Últ. vez actualizado <?php if (isset($row_datosorden['ord_fechamnodificacion']) ) { echo $newDatev2; }else {}?> hs</div>
            </span>
         </div>
      </div>
      <div class="steps-container">
         <app-stepper>
            <div class="stepper">
               <div>
                  <app-step>
                     <div class="step">
                        <div class="step-header">
                           <div class="step-icon-container <?= estadoPaso($row_datosorden, 'recibido') ?>">
                              <img class="step-icon" alt="<?= estadoPaso($row_datosorden, 'recibido') ?>
 icon" src="imagenes/assets/img/icons/tracking/<?= iconoPaso($row_datosorden, 'recibido') ?>.svg">
                              <div class="step-line"></div>
                              <!---->
                           </div>

                           <p class="step-title <?= estadoPaso($row_datosorden, 'recibido') ?>-step">

                           <span class="step-title--visible-mobile"><?php
if (
    ($row_datosorden['ord_delivery'] == 1 && $row_datosorden['flg_del'] == 1) ||
    ($row_datosorden['ord_mostrador'] == 1 && $row_datosorden['flg_del'] == 1)
) {
    echo "Pedido confirmado";
} else {
    echo "Pedido cancelado";
}
?>
</span>

                           <span class="step-title--visible-desktop"><?php
if (
    ($row_datosorden['ord_delivery'] == 1 && $row_datosorden['flg_del'] == 1) ||
    ($row_datosorden['ord_mostrador'] == 1 && $row_datosorden['flg_del'] == 1)
) {
    echo "Pedido confirmado";
} else {
    echo "Pedido cancelado";
}
?>
</span>

                           </p>

                        </div>


<?php if (estadoPaso($row_datosorden, 'recibido') === 'current' || estadoPaso($row_datosorden, 'recibido') === 'canceled') { ?>

    <p class="step-current step-title <?= estadoPaso($row_datosorden, 'recibido') ?>"><?= mensajePaso($row_datosorden, 'recibido', 'titulo'); ?></p>

    <?php if (estadoPaso($row_datosorden, 'recibido') !== 'canceled') { ?>
        <p class="step-current step-description"><?= mensajePaso($row_datosorden, 'recibido', 'descripcion'); ?></p>


    <?php } ?>
        <p class="step-current last-updated">Últ. vez actualizado <?php if (isset($row_datosorden['ord_fechamnodificacion'])) { echo $newDatev2; } ?> hs</p>
<?php } ?>




                        <!----><!---->
                     </div>
                  </app-step>
               </div>
               <div>
                  <app-step>
                     <div class="step">
                        <div class="step-header">
                           <div class="step-icon-container <?= estadoPaso($row_datosorden, 'preparacion') ?>">
                              <img class="step-icon" alt="<?= estadoPaso($row_datosorden, 'preparacion') ?> icon" src="imagenes/assets/img/icons/tracking/<?= iconoPaso($row_datosorden, 'preparacion') ?>.svg">
                              <div class="step-line"></div>
                              <!---->
                           </div>
                           <p class="step-title <?= estadoPaso($row_datosorden, 'preparacion') ?>-step">

                           <span class="step-title--visible-mobile"><?php if ($row_datosorden['ord_deliverymenuonline']==1 && $row_datosorden['ord_delivery']==1 && $row_datosorden['ord_estado']==0 || $row_datosorden['ord_mostradormenuonline']==1 && $row_datosorden['ord_mostrador']==1 && $row_datosorden['ord_estado']==0) {?>En preparación<?php } else  { ?>En preparación<?php }?></span>


                           <span class="step-title--visible-desktop"><?php if ($row_datosorden['ord_deliverymenuonline']==1 && $row_datosorden['ord_delivery']==1 && $row_datosorden['ord_estado']==0 || $row_datosorden['ord_mostradormenuonline']==1 && $row_datosorden['ord_mostrador']==1 && $row_datosorden['ord_estado']==0) {?>En preparación<?php } else  { ?>En preparación<?php }?></span>
                           </p>
                        </div>
                        <!---->
<?php if (estadoPaso($row_datosorden, 'preparacion') === 'current' ) { ?>

                        <p class="step-current step-title <?= estadoPaso($row_datosorden, 'preparacion') ?>"><?= mensajePaso($row_datosorden, 'preparacion', 'titulo'); ?></p>


                        <p class="step-current step-description"><?= mensajePaso($row_datosorden, 'preparacion', 'descripcion'); ?></p>
                        <!---->

                        <p class="step-current last-updated"> Últ. vez actualizado <?php if (isset($row_datosorden['ord_fechamnodificacion']) ) { echo $newDatev2; }else {}?> hs </p>
<?php } ?>


                     </div>
                  </app-step>
               </div>
               <div>
                  <app-step>
                     <div class="step">
                        <div class="step-header">
                           <div class="step-icon-container <?= estadoPaso($row_datosorden, 'camino') ?>">
<?php
$paso = ($row_datosorden['ord_delivery'] == 1) ? 'camino' : 'entregado';
?>

<img class="step-icon"
     alt="<?= estadoPaso($row_datosorden, $paso) ?> icon"
     src="imagenes/assets/img/icons/tracking/<?= iconoPaso($row_datosorden, $paso) ?>.svg">

                          


                              <div class="step-line"></div>
                              <!---->
                           </div>
                           <p class="step-title <?= estadoPaso($row_datosorden, 'camino') ?>-step">
<?php
$texto = ($row_datosorden['ord_delivery'] == 1) ? 'En camino' : 'Listo para retirar';
?>

<span class="step-title--visible-mobile"><?= $texto ?></span>
<span class="step-title--visible-desktop"><?= $texto ?></span>

                        


                           </p>
                        </div>
                        <!---->

<?php
if (estadoPaso($row_datosorden, 'camino') === 'current') {

    // Definir el título y descripción dependiendo si es delivery o mostrador
    if ($row_datosorden['ord_delivery'] == 1) {
        $titulo = mensajePaso($row_datosorden, 'camino', 'titulo');
        $descripcion = mensajePaso($row_datosorden, 'camino', 'descripcion');
    } else {
        $titulo = "Ya puedes retirar tu pedido 🎁";
        $descripcion = "Te estamos esperando con tu pedido listo.";
    }
    ?>

    <p class="step-current step-title camino"><?= $titulo ?></p>
    <p class="step-current step-description"><?= $descripcion ?></p>
    <p class="step-current last-updated">
        Últ. vez actualizado <?php if (isset($row_datosorden['ord_fechamnodificacion'])) echo $newDatev2; ?> hs
    </p>

<?php } ?>



                     </div>
                  </app-step>
               </div>
               <div>
                  <app-step>
                     <div class="step">
                        <div class="step-header">
                           <div class="step-icon-container <?= estadoPaso($row_datosorden, 'entregado') ?> last-step">

<?php
if ($row_datosorden['ord_delivery'] == 1) {
    // Delivery → usar lógica normal (icono dinámico de entregado)
    ?>
    <img class="step-icon"
         alt="<?= estadoPaso($row_datosorden, 'entregado') ?> icon"
         src="imagenes/assets/img/icons/tracking/<?= iconoPaso($row_datosorden, 'entregado') ?>.svg">
    <?php
} else {
    // Mostrador → solo mostrar 1 ícono según estado
    $img = (estadoPaso($row_datosorden, 'entregado') === 'completed') ? 'user-white' : 'user';
    ?>
    <img class="step-icon"
         alt="<?= estadoPaso($row_datosorden, 'entregado') ?> icon"
         src="imagenes/assets/img/icons/tracking/<?= $img ?>.svg">
    <?php
}
?>


                           



                           </div>
                           <p class="step-title <?= estadoPaso($row_datosorden, 'entregado') ?>-step"><span class="step-title--visible-mobile">Entregado</span><span class="step-title--visible-desktop">Entregado</span></p>
                        </div>
                        <!---->
                <?php if (estadoPaso($row_datosorden, 'entregado') === 'completed') { ?>

                        <p class="step-current step-title <?= estadoPaso($row_datosorden, 'entregado') ?>"><?= mensajePaso($row_datosorden, 'entregado', 'titulo'); ?></p>


                        <p class="step-current step-description"><?= mensajePaso($row_datosorden, 'entregado', 'descripcion'); ?></p>
                        <!---->

                        <p class="step-current last-updated"> Últ. vez actualizado <?php if (isset($row_datosorden['ord_fechamnodificacion']) ) { echo $newDatev2; }else {}?> hs </p>
<?php } ?>
                     </div>
                  </app-step>
               </div>
               <!---->
            </div>
         </app-stepper>
      </div>
      <div class="logo-container"><img src="imagenes/turestobaroscuro.png" alt="<?php if (isset($row_datoscaja["var_nombreonline"])) { ?><?php echo $row_datoscaja['var_nombreonline']; ?><?php } else{?><?php echo $row_datoscaja['var_nombre']; ?><?php }?>"></div>
   </div>

<?php }
else{
?> 

 <!-- MUESTRA QUE LA ORDEN SE GENERO POR EL LOCAL RESTAURANTE -- >
            <!-- Obtener provisoriamente los datos de todos los productos -->
<?php
//////VALIDA CUANDO LA ORDEN DE DELIVERY FUE GENERADO POR EL MODULO DEL SISTEMA INTERNO

//EMPIEZA CARRITO LISTA DE BEBIDAS
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarrito = sprintf("SELECT * FROM ordenproducto WHERE ordenproducto.beb_codigo != ''  and ordenproducto.ord_codigo='".$_GET['tracking']."' and ordenproducto.orp_eliminadoporusuario=0");
$datoscarrito = mysql_query($query_datoscarrito, $conexion_restaurant) or die(mysql_error());
$row_datoscarrito= mysql_fetch_assoc($datoscarrito);
$totalRows_datoscarrito = mysql_num_rows($datoscarrito);

//EMPIEZA CARRITO LISTA DE PLATOS
 mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarrito2 = "SELECT * FROM ordenproducto WHERE ordenproducto.pla_codigo != ''  and ordenproducto.ord_codigo='".$_GET['tracking']."' and ordenproducto.orp_eliminadoporusuario=0";
$datoscarrito2 = mysql_query($query_datoscarrito2, $conexion_restaurant) or die(mysql_error());
$row_datoscarrito2 = mysql_fetch_assoc($datoscarrito2);
$totalRows_datoscarrito2 = mysql_num_rows($datoscarrito2);



  //VALIDAR SI EL CARRITO TIENE CUPONES ACTIVOS APLICADOS
   mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscupon = "SELECT * FROM cupon INNER JOIN orden ON cupon.cup_codigo=orden.cup_codigo where orden.ord_codigo='".$_GET['tracking']."'";
$datoscupon = mysql_query($query_datoscupon, $conexion_restaurant) or die(mysql_error());
$row_datoscupon = mysql_fetch_assoc($datoscupon);
$totalRows_datoscupon = mysql_num_rows($datoscupon);
  //VALIDAR SI EXISTEN CUPONES
//////VALIDA CUANDO LA ORDEN DE DELIVERY FUE GENERADO POR EL MODULO DEL SISTEMA INTERNO
 ?>            
         <?php   $preciototal = 0;?>
 <?php   $preciocarro = 0;?>                                    
     <?php do  { ?>
   <?php if ($totalRows_datoscarrito2 > 0) { // Show if recordset not empty ?>
<?php  if  ($row_datoscarrito2['pla_codigo']!="") { $preciototal =  $preciototal +  $row_datoscarrito2['orp_precio'];} else{$preciototal =  $preciototal +  $row_datoscarrito2['orp_precio']; }?>
<?php } else{ ?><?php }?><?php } while ($row_datoscarrito2 = mysql_fetch_assoc($datoscarrito2)); ?>
 <?php do  { ?>
   <?php if ($totalRows_datoscarrito > 0) { // Show if recordset not empty ?>
<?php  if  ($row_datoscarrito['pla_codigo']!="") { $preciototal =  $preciototal +  $row_datoscarrito['orp_precio'];} else{$preciototal =  $preciototal +  $row_datoscarrito['orp_precio']; }?>
<?php } else{ ?><?php }?><?php } while ($row_datoscarrito = mysql_fetch_assoc($datoscarrito)); ?>
 <?php if ($totalRows_datoscarrito > 0 or $totalRows_datoscarrito2 > 0)  { ?>
<!-- Obtener provisoriamente los datos de todos los productos -->


<?php if ($totalRows_datoscupon > 0) { // Si hay un cupón activo ?>   

      <?php
    // Siempre inicializamos
$costodescuento = 0;
$costodescuentoporc = 0;
// Si hay un cupón válido
if ($totalRows_datoscupon > 0 && isset($row_datoscupon["cup_codigo"])) {
  if ($row_datoscupon["cup_tipodescuento"] == 0) {
    // Cupón con valor fijo
   $costodescuento = $row_datoscupon['cup_valor'];
    number_format($costodescuento, 2, ',', '.');; 
  } else {
    // Cupón en porcentaje
    $costodescuentoporc = $preciototal * $row_datoscupon['cup_valor'] / 100;
        number_format($costodescuentoporc, 2, ',', '.'); 
  }
}
      ?>


<?php } else { // Si no hay cupón ?>

  <?php
  $costodescuento = 0;
  $costodescuentoporc = 0;
  ?>

<?php } ?>


    <?php if ( isset($row_datosorden['ord_costoenvio']))  { ?>
        
<?php }
else{
?>  <?php }?>
<?php if (isset($row_datosorden['ord_costoenvio']) ) { ?>
<?php  $costoenvio=$row_datosorden['ord_costoenvio']; ?>
<?php }
else{
?>  <?php  $costoenvio=0; ?><?php }?>

   <div class="tracking-container">
      <div class="content">
         <div class="title">Datos de tu pedido</div>



         <div class="info-row"><img src="imagenes/assets/img/icons/tracking/plate.svg" alt="plate" class="info-icon"><span class="info-text">ORDEN #<?php echo $row_datosorden['ord_codigo']; ?></span></div>
         <div class="info-row"><img src="imagenes/assets/img/icons/tracking/<?php if ($row_datosorden['ord_deliverymenuonline']==1 ) echo "delivery"; else echo "home"; ?>.svg" alt="<?php if ($row_datosorden['ord_deliverymenuonline']==1 ) echo "delivery"; else echo "home"; ?>" class="info-icon"><span class="info-text"><?php if ($row_datosorden['ord_deliverymenuonline']==1 ) echo "Envío a domicilio"; else echo "Retiro por restaurante"; ?>: <span id="address"> <?php
if ($row_datosorden['ord_delivery']==1)
{
?>

 <?php if ( isset($row_datosorden['cli_codigo']) ) {echo ObtenerNombresClient($row_datosorden['cli_codigo']);}else {}?>
<?php }
else{
?> <?php if (isset($row_datoscaja["var_direcciondel"])) { ?><?php echo $row_datoscaja['var_direcciondel']; ?><?php } else{?>Envio por delivery.<?php }?> <?php }?>  </span></span></div>
         <!----><!----><!---->
         

 <?php
if ($row_datosorden['ord_delivery']==1)
{
?>         
<div class="info-row"><img src="imagenes/assets/img/icons/tracking/money.svg" alt="money" class="info-icon"><span class="info-text">Total: <?php echo $row_datoscaja['var_moneda']; ?>&nbsp;<?php echo number_format($preciototal+$costoenvio-$costodescuento-$costodescuentoporc, 2, ',', '.'); ?></span></div>




      <?php }
else {
?> 
<div class="info-row"><img src="imagenes/assets/img/icons/tracking/money.svg" alt="money" class="info-icon"><span class="info-text">Total: <?php echo $row_datoscaja['var_moneda']; ?>&nbsp;<?php echo number_format($preciototal-$costodescuento-$costodescuentoporc, 2, ',', '.'); ?></span></div>
 <?php }?>


         <div class="info-row">
            <img src="imagenes/assets/img/icons/tracking/clock.svg" alt="clock" class="info-icon">
            <span class="info-text">
               Tiempo estimado: <?php
// Si el pedido fue cancelado
if ($row_datosorden['flg_del'] == 0) {
    echo "Cancelado";
}
// Si el pedido fue entregado
elseif ($row_datosorden['ord_estadodelivery'] == 3 || $row_datosorden['ord_estadomostrador'] == 3) {
    echo "Entregado";
}
// Caso normal: mostrar tiempo de entrega estimado y posibles retrasos
elseif (isset($row_datosorden['ord_timedelivery'])) {
    echo $row_datosorden['ord_timedelivery'] . " minutos ";
    ?>
    <span class="span-muted ng-binding  ng-hide ">
        <?php
        if ($Obtenerdiferenciahorafinal > 0) {
            echo "(Retraso de " . $Obtenerdiferenciahorafinal . " minutos)";
        } elseif ($row_datosorden['ord_timedelivery'] < $Obtenerdiferenciahorafinalef) {
            echo "(Retraso de " . ($Obtenerdiferenciahorafinalef - $row_datosorden['ord_timedelivery']) . " minutos)";
        }
        ?>
    </span>
    <?php
} else {
    echo "no definido";
}
?>

               <div class="last-updated">Últ. vez actualizado <?php if (isset($row_datosorden['ord_fechamnodificacion']) ) { echo $newDatev2; }else {}?> hs</div>
            </span>
         </div>
      </div>
      <div class="steps-container">
         <app-stepper>
            <div class="stepper">
               <div>
                  <app-step>
                     <div class="step">
                        <div class="step-header">
                           <div class="step-icon-container <?= estadoPaso($row_datosorden, 'recibido') ?>">
                              <img class="step-icon" alt="<?= estadoPaso($row_datosorden, 'recibido') ?>
 icon" src="imagenes/assets/img/icons/tracking/<?= iconoPaso($row_datosorden, 'recibido') ?>.svg">
                              <div class="step-line"></div>
                              <!---->
                           </div>

                           <p class="step-title <?= estadoPaso($row_datosorden, 'recibido') ?>-step">

                           <span class="step-title--visible-mobile"><?php
if (
    ($row_datosorden['ord_delivery'] == 1 && $row_datosorden['flg_del'] == 1) ||
    ($row_datosorden['ord_mostrador'] == 1 && $row_datosorden['flg_del'] == 1)
) {
    echo "Pedido confirmado";
} else {
    echo "Pedido cancelado";
}
?>
</span>

                           <span class="step-title--visible-desktop"><?php
if (
    ($row_datosorden['ord_delivery'] == 1 && $row_datosorden['flg_del'] == 1) ||
    ($row_datosorden['ord_mostrador'] == 1 && $row_datosorden['flg_del'] == 1)
) {
    echo "Pedido confirmado";
} else {
    echo "Pedido cancelado";
}
?>
</span>

                           </p>

                        </div>


<?php if (estadoPaso($row_datosorden, 'recibido') === 'current' || estadoPaso($row_datosorden, 'recibido') === 'canceled') { ?>

    <p class="step-current step-title <?= estadoPaso($row_datosorden, 'recibido') ?>"><?= mensajePaso($row_datosorden, 'recibido', 'titulo'); ?></p>

    <?php if (estadoPaso($row_datosorden, 'recibido') !== 'canceled') { ?>
        <p class="step-current step-description"><?= mensajePaso($row_datosorden, 'recibido', 'descripcion'); ?></p>


    <?php } ?>
        <p class="step-current last-updated">Últ. vez actualizado <?php if (isset($row_datosorden['ord_fechamnodificacion'])) { echo $newDatev2; } ?> hs</p>
<?php } ?>




                        <!----><!---->
                     </div>
                  </app-step>
               </div>
               <div>
                  <app-step>
                     <div class="step">
                        <div class="step-header">
                           <div class="step-icon-container <?= estadoPaso($row_datosorden, 'preparacion') ?>">
                              <img class="step-icon" alt="<?= estadoPaso($row_datosorden, 'preparacion') ?> icon" src="imagenes/assets/img/icons/tracking/<?= iconoPaso($row_datosorden, 'preparacion') ?>.svg">
                              <div class="step-line"></div>
                              <!---->
                           </div>
                           <p class="step-title <?= estadoPaso($row_datosorden, 'preparacion') ?>-step">

                           <span class="step-title--visible-mobile"><?php if ($row_datosorden['ord_deliverymenuonline']==1 && $row_datosorden['ord_delivery']==1 && $row_datosorden['ord_estado']==0 || $row_datosorden['ord_mostradormenuonline']==1 && $row_datosorden['ord_mostrador']==1 && $row_datosorden['ord_estado']==0) {?>En preparación<?php } else  { ?>En preparación<?php }?></span>


                           <span class="step-title--visible-desktop"><?php if ($row_datosorden['ord_deliverymenuonline']==1 && $row_datosorden['ord_delivery']==1 && $row_datosorden['ord_estado']==0 || $row_datosorden['ord_mostradormenuonline']==1 && $row_datosorden['ord_mostrador']==1 && $row_datosorden['ord_estado']==0) {?>En preparación<?php } else  { ?>En preparación<?php }?></span>
                           </p>
                        </div>
                        <!---->
<?php if (estadoPaso($row_datosorden, 'preparacion') === 'current' ) { ?>

                        <p class="step-current step-title <?= estadoPaso($row_datosorden, 'preparacion') ?>"><?= mensajePaso($row_datosorden, 'preparacion', 'titulo'); ?></p>


                        <p class="step-current step-description"><?= mensajePaso($row_datosorden, 'preparacion', 'descripcion'); ?></p>
                        <!---->

                        <p class="step-current last-updated"> Últ. vez actualizado <?php if (isset($row_datosorden['ord_fechamnodificacion']) ) { echo $newDatev2; }else {}?> hs </p>
<?php } ?>


                     </div>
                  </app-step>
               </div>
               <div>
                  <app-step>
                     <div class="step">
                        <div class="step-header">
                           <div class="step-icon-container <?= estadoPaso($row_datosorden, 'camino') ?>">
<?php
$paso = ($row_datosorden['ord_delivery'] == 1) ? 'camino' : 'entregado';
?>

<img class="step-icon"
     alt="<?= estadoPaso($row_datosorden, $paso) ?> icon"
     src="imagenes/assets/img/icons/tracking/<?= iconoPaso($row_datosorden, $paso) ?>.svg">

                          


                              <div class="step-line"></div>
                              <!---->
                           </div>
                           <p class="step-title <?= estadoPaso($row_datosorden, 'camino') ?>-step">
<?php
$texto = ($row_datosorden['ord_delivery'] == 1) ? 'En camino' : 'Listo para retirar';
?>

<span class="step-title--visible-mobile"><?= $texto ?></span>
<span class="step-title--visible-desktop"><?= $texto ?></span>

                        


                           </p>
                        </div>
                        <!---->

<?php
if (estadoPaso($row_datosorden, 'camino') === 'current') {

    // Definir el título y descripción dependiendo si es delivery o mostrador
    if ($row_datosorden['ord_delivery'] == 1) {
        $titulo = mensajePaso($row_datosorden, 'camino', 'titulo');
        $descripcion = mensajePaso($row_datosorden, 'camino', 'descripcion');
    } else {
        $titulo = "Ya puedes retirar tu pedido 🎁";
        $descripcion = "Te estamos esperando con tu pedido listo.";
    }
    ?>

    <p class="step-current step-title camino"><?= $titulo ?></p>
    <p class="step-current step-description"><?= $descripcion ?></p>
    <p class="step-current last-updated">
        Últ. vez actualizado <?php if (isset($row_datosorden['ord_fechamnodificacion'])) echo $newDatev2; ?> hs
    </p>

<?php } ?>



                     </div>
                  </app-step>
               </div>
               <div>
                  <app-step>
                     <div class="step">
                        <div class="step-header">
                           <div class="step-icon-container <?= estadoPaso($row_datosorden, 'entregado') ?> last-step">

<?php
if ($row_datosorden['ord_delivery'] == 1) {
    // Delivery → usar lógica normal (icono dinámico de entregado)
    ?>
    <img class="step-icon"
         alt="<?= estadoPaso($row_datosorden, 'entregado') ?> icon"
         src="imagenes/assets/img/icons/tracking/<?= iconoPaso($row_datosorden, 'entregado') ?>.svg">
    <?php
} else {
    // Mostrador → solo mostrar 1 ícono según estado
    $img = (estadoPaso($row_datosorden, 'entregado') === 'completed') ? 'user-white' : 'user';
    ?>
    <img class="step-icon"
         alt="<?= estadoPaso($row_datosorden, 'entregado') ?> icon"
         src="imagenes/assets/img/icons/tracking/<?= $img ?>.svg">
    <?php
}
?>


                           



                           </div>
                           <p class="step-title <?= estadoPaso($row_datosorden, 'entregado') ?>-step"><span class="step-title--visible-mobile">Entregado</span><span class="step-title--visible-desktop">Entregado</span></p>
                        </div>
                        <!---->
                <?php if (estadoPaso($row_datosorden, 'entregado') === 'completed') { ?>

                        <p class="step-current step-title <?= estadoPaso($row_datosorden, 'entregado') ?>"><?= mensajePaso($row_datosorden, 'entregado', 'titulo'); ?></p>


                        <p class="step-current step-description"><?= mensajePaso($row_datosorden, 'entregado', 'descripcion'); ?></p>
                        <!---->

                        <p class="step-current last-updated"> Últ. vez actualizado <?php if (isset($row_datosorden['ord_fechamnodificacion']) ) { echo $newDatev2; }else {}?> hs </p>
<?php } ?>
                     </div>
                  </app-step>
               </div>
               <!---->
            </div>
         </app-stepper>
      </div>
      <div class="logo-container"><img src="imagenes/turestobaroscuro.png" alt="<?php if (isset($row_datoscaja["var_nombreonline"])) { ?><?php echo $row_datoscaja['var_nombreonline']; ?><?php } else{?><?php echo $row_datoscaja['var_nombre']; ?><?php }?>>"></div>
   </div>
 <!-- MUESTRA QUE LA ORDEN SE GENERO POR EL LOCAL RESTAURANTE -- >
<?php }
else{
?> 
<app-not-found><div class="not-found"><a href="<?php echo $row_datoscaja['var_https']; ?>://www.<?php echo $row_datoscaja['var_dominio']; ?>.<?php echo $row_datoscaja['var_com']; ?>" target="_blank"><img class="brand-icon" src="imagenes/turestobaroscuro.png" alt="<?php if (isset($row_datoscaja["var_nombreonline"])) { ?><?php echo $row_datoscaja['var_nombreonline']; ?><?php } else{?><?php echo $row_datoscaja['var_nombre']; ?><?php }?>"></a><h1>Orden <strong>no encontrada</strong></h1><img src="imagenes/assets/img/icons/not-found.svg" alt="Tienda no encontrada"></div></app-not-found>


<?php }?>

<?php }?>

</app-tracking>

<?php
  }
  else 
 { ?>

<app-not-found><div class="not-found"><a href="<?php echo $row_datoscaja['var_https']; ?>://www.<?php echo $row_datoscaja['var_dominio']; ?>.<?php echo $row_datoscaja['var_com']; ?>" target="_blank"><img class="brand-icon" src="imagenes/turestobaroscuro.png" alt="<?php if (isset($row_datoscaja["var_nombreonline"])) { ?><?php echo $row_datoscaja['var_nombreonline']; ?><?php } else{?><?php echo $row_datoscaja['var_nombre']; ?><?php }?>"></a><h1>Orden <strong>no encontrada</strong></h1><img src="imagenes/assets/img/icons/not-found.svg" alt="Tienda no encontrada"></div></app-not-found>

<?php }?>

<?php }?>
</app-root>


<script type="text/javascript">

$(document).ready(function()
  {
    $('#esmobile').click(function() {
   $('#mobile').addClass(this.click ? 'showContactMobile' : '');

  });   
});
</script>
<script>

</script>

    <!-- <div id="mensaje"></div> -->
   <script src="js/jquery.js"></script>
  <script src="bootstrap/js/jquery-1.11.3.min.js"></script>
  <script src="bootstrap/js/bootstrap.min.js"></script>
  <script type="text/javascript" src="js/jquery.validate.min.js"></script>
  <script src="js/menuonline-v2.js"></script>
<script src="//ajax.googleapis.com/ajax/libs/angularjs/1.0.4/angular.min.js"></script>
<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
</body></html>


<?php
//mysql_free_result($datosmesas);


?>