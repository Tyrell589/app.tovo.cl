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

// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
$hoyd = date("Y/m/d H:i:s");
$hoy = date("Y/m/d H:i:s");     

$hoymuestra = date("d/m/Y H:i"); 
$hoyhora = date("H:i:s"); 


//EMPIEZA CARRITO LISTA DE PLATOS
 mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritoprov = "SELECT * FROM ordenproductomenu WHERE   ordenproductomenu.opm_session_id='".$_SESSION['carrito_id']."'";
$datoscarritoprov = mysql_query($query_datoscarritoprov, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoprov = mysql_fetch_assoc($datoscarritoprov);
$totalRows_datoscarritoprov = mysql_num_rows($datoscarritoprov);



if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form2")) {
// Validación del monto mínimo del lado del servidor
$totalpedido = 0;
$query_valida_total = mysql_query("SELECT SUM(opm_precio * opm_cantidad) AS total FROM ordenproductomenu WHERE opm_session_id = '".$_SESSION['carrito_id']."'", $conexion_restaurant);
if ($row_valida_total = mysql_fetch_assoc($query_valida_total)) {
    $totalpedido = floatval($row_valida_total['total']);
}

// Aplico cupones si existen
if ($cupTipo == 1) {
    $descuento = ($totalpedido * $cupValor) / 100;
} else {
    $descuento = $cupValor;
}

$totalpedidofinal = $totalpedido - $descuento;
// if ($_POST['ord_mostrador'] == 0) {
//     $totalpedidofinal += $costodel; // Solo si es delivery se añade envío
// }

$montominimo = 0;
$query_monto_minimo = mysql_query("SELECT var_montominimo, var_estadomonmin FROM variable WHERE var_codigo = 1", $conexion_restaurant);
if ($row_monto_minimo = mysql_fetch_assoc($query_monto_minimo)) {
    if ($row_monto_minimo['var_estadomonmin'] == 1) {
        $montominimo = floatval($row_monto_minimo['var_montominimo']);
    }
}

// Si no cumple el mínimo, redireccionamos
if ($montominimo > 0 && $totalpedidofinal < $montominimo) {
    header("Location: menu.php?error=monto_minimo");
    exit;
}

if ( ($totalRows_datoscarritoprov>0)) {

$idusu = 0;
$numermesa='Delivery';
$numermesamostr='Mostrador';

if($_POST['ord_mostrador'] ==0) 
            { 
 $insertSQL3 = sprintf("INSERT INTO mesa (mes_numero, mes_personas, usu_codigo,mes_fechamodificacion, mes_estado, cme_codigo, mes_diseno,flg_del) VALUES ( %s,  %s, %s, %s, %s, %s, %s, %s)",
                      

                       GetSQLValueString($numermesa, "text"),
                       GetSQLValueString(1, "int"),
                       GetSQLValueString(0, "int"),
                       GetSQLValueString(date("Y/m/d H:i:s"), "date"),
                       GetSQLValueString(0, "int"),
                       GetSQLValueString(99, "int"),
                       GetSQLValueString(1, "int"),
                       GetSQLValueString(0, "int"));


  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result3 = mysql_query($insertSQL3, $conexion_restaurant) or die(mysql_error());
 } 
            else
            
            { 

 $insertSQL3 = sprintf("INSERT INTO mesa (mes_numero, mes_personas, usu_codigo,mes_fechamodificacion, mes_estado, cme_codigo, mes_diseno,flg_del) VALUES ( %s,  %s, %s, %s, %s, %s, %s, %s)",
                      

                       GetSQLValueString($numermesamostr, "text"),
                       GetSQLValueString(1, "int"),
                       GetSQLValueString(0, "int"),
                         GetSQLValueString(date("Y/m/d H:i:s"), "date"),
                       GetSQLValueString(0, "int"),
                       GetSQLValueString(120, "int"),
                       GetSQLValueString(1, "int"),
                       GetSQLValueString(0, "int"));


  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result3 = mysql_query($insertSQL3, $conexion_restaurant) or die(mysql_error());
 } 

//VALIDA SI ESTA CONFIGURADO PARA GUARDAR CLIENTES

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosregistroclientes = "SELECT var_registroclienteonline FROM variable WHERE var_codigo=1";
$datosregistroclientes = mysql_query($query_datosregistroclientes, $conexion_restaurant) or die(mysql_error());
$row_datosregistroclientes = mysql_fetch_assoc($datosregistroclientes);
$totalRows_datosregistroclientes = mysql_num_rows($datosregistroclientes);

$clienteregistro=$row_datosregistroclientes['var_registroclienteonline'];
//VALIDA SI ESTA CONFIGURADO PARA GUARDAR CLIENTES

$insertSQL1 = sprintf("INSERT INTO cliente ( cli_nombre, cli_direccion, cli_numero, cli_piso, cli_email, cli_telefono, cli_estado,flg_del) VALUES ( %s,  %s, %s, %s, %s, %s, %s, %s)",
                      

                       GetSQLValueString($_POST['cli_nombre'], "text"),
                       GetSQLValueString($_POST['cli_direccion'], "text"),
                       GetSQLValueString($_POST['cli_numero'], "text"),
                       GetSQLValueString($_POST['cli_piso'], "text"),
                       GetSQLValueString($_POST['cli_email'], "text"),
                       GetSQLValueString($_POST['cli_telefono'], "text"),
                       GetSQLValueString($clienteregistro, "int"),
                       GetSQLValueString($clienteregistro, "int"));


  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result2 = mysql_query($insertSQL1, $conexion_restaurant) or die(mysql_error());


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesasmx = "SELECT mes_codigo FROM mesa ORDER BY mesa.mes_codigo DESC ";
$datosmesasmx = mysql_query($query_datosmesasmx, $conexion_restaurant) or die(mysql_error());
$row_datosmesasmx = mysql_fetch_assoc($datosmesasmx);
$totalRows_datosmesasmx = mysql_num_rows($datosmesasmx);

$idmesa=$row_datosmesasmx['mes_codigo'];

//obtengo el cliente
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesasmxcli = "SELECT cli_codigo FROM cliente ORDER BY cliente.cli_codigo DESC ";
$datosmesasmxcli = mysql_query($query_datosmesasmxcli, $conexion_restaurant) or die(mysql_error());
$row_datosmesasmxcli = mysql_fetch_assoc($datosmesasmxcli);
$totalRows_datosmesasmxcli = mysql_num_rows($datosmesasmxcli);

$idcli=$row_datosmesasmxcli['cli_codigo'];

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscostodel = "SELECT var_costoenviomenu FROM variable WHERE var_codigo=1 and var_enviodomicilio=1";
$datoscostodel = mysql_query($query_datoscostodel, $conexion_restaurant) or die(mysql_error());
$row_datoscostodel = mysql_fetch_assoc($datoscostodel);
$totalRows_datoscostodel = mysql_num_rows($datoscostodel);
$costodel=$row_datoscostodel['var_costoenviomenu'];

  //VALIDAR SI EXISTEN CUPONES

$hora = trim($_POST['ord_horaprogramaonline']);

if (!preg_match('/^(2[0-3]|[01]?[0-9]):([0-5][0-9])$/', $hora)) {
    // Hora no válida: muestra error o asigna NULL
    $hora = NULL; // o por ejemplo: $hora = "00:00"; o redirige con mensaje de error
}

  // Total de la orden completa
// 1. Obtener el total del pedido
$query_totalOrden = "SELECT SUM(opm_precio) AS total 
FROM ordenproductomenu  
WHERE opm_session_id = '".$_SESSION['carrito_id']."'";
$res_totalOrden = mysql_query($query_totalOrden, $conexion_restaurant);
$row_totalOrden = mysql_fetch_assoc($res_totalOrden);
$totalOrden = floatval($row_totalOrden['total']); // usa este en adelante

// 2. Obtener el cupón
$query_listacupon = "SELECT cupon.* FROM ordenproductomenu  
INNER JOIN cupon ON ordenproductomenu.cup_codigo = cupon.cup_codigo 
WHERE ordenproductomenu.opm_session_id = '".$_SESSION['carrito_id']."' 
LIMIT 1";
$listacupon = mysql_query($query_listacupon, $conexion_restaurant);
$row_listacupon = mysql_fetch_assoc($listacupon);

$idcupon = $row_listacupon['cup_codigo'];
$cupValor = $row_listacupon['cup_valor'];
$cupTipo = $row_listacupon['cup_tipodescuento'];

// 3. Calcular descuento correctamente
if ($cupTipo == 1) {
    $DescPorcentaje = $cupValor;
    $DescValor = ($totalOrden * $cupValor) / 100;
} else {
    $DescPorcentaje = "";
    $DescValor = $cupValor;
}

// 4. Validar monto mínimo (si aplica)
$totalpedidofinal = $totalOrden - $DescValor;
if ($_POST['ord_mostrador'] == 0) {
    $totalpedidofinal += $costodel;
}

 //VALIDAR SI EXISTEN CUPONES

if($_POST['ord_mostrador'] ==1) 
            { 
  $theValueiTP = ($_POST['opm_tipopagoonline'] > 0) ? $_POST['opm_tipopagoonline'] : "0";
  $insertSQL = sprintf("INSERT INTO orden (usu_codigo, ord_fecha,ord_hora, ord_personas, ord_comentario,cli_codigo, ord_estado, mes_codigo,ord_fechamnodificacion,ord_descuento,ord_porcentaje, ord_delivery, ord_deliverymenuonline,ord_estadodelivery,ord_mostrador, ord_mostradormenuonline,ord_estadomostrador,ord_session_id,ord_session_name,cup_codigo,opm_tipopagoonline,ord_fechaprogramaonline,ord_horaprogramaonline) VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s)",
                       GetSQLValueString(0, "int"),
                       GetSQLValueString($hoyd, "date"),
                       GetSQLValueString($hoyhora, "date"),
                       GetSQLValueString(1, "int"),
                       GetSQLValueString($_POST['cli_comentario'], "text"),
                        GetSQLValueString($idcli, "int"),
                       GetSQLValueString(0, "text"),
                        GetSQLValueString($idmesa, "int"),
                        GetSQLValueString(date("Y/m/d H:i:s"), "date"),
                     GetSQLValueString($DescValor, "double"),
                    GetSQLValueString($DescPorcentaje, "double"),
                            GetSQLValueString(0, "int"),
                      GetSQLValueString(0, "int"),

                       GetSQLValueString(0, "int"),
                           GetSQLValueString(1, "int"),
                           GetSQLValueString(1, "int"),
                             GetSQLValueString(5, "int"),
                       GetSQLValueString($_SESSION['carrito_id'], "text"),
                       GetSQLValueString(session_name(), "text"),
                       GetSQLValueString($idcupon, "int"),
                       GetSQLValueString($theValueiTP, "int"),
                       GetSQLValueString($_POST['ord_fechaprogramaonline'], "date"),
                     GetSQLValueString($hora, "text")); // como tu campo es varchar
    mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($insertSQL, $conexion_restaurant) or die(mysql_error());

$sqli=mysql_query("UPDATE cupon SET cup_usos= cup_usos+ 1  WHERE cup_codigo='".$idcupon."' and cup_estado=1");

 } 
            else
            
            { 
$theValueiTP = ($_POST['opm_tipopagoonline'] > 0) ? $_POST['opm_tipopagoonline'] : "0";
            
  $insertSQL = sprintf("INSERT INTO orden (usu_codigo, ord_fecha,ord_hora, ord_personas, ord_comentario,cli_codigo, ord_estado, mes_codigo,ord_fechamnodificacion,ord_descuento,ord_porcentaje, ord_delivery, ord_deliverymenuonline,ord_costoenvio,ord_estadodelivery,ord_mostrador, ord_mostradormenuonline,ord_estadomostrador,ord_session_id,ord_session_name,cup_codigo,opm_tipopagoonline,ord_fechaprogramaonline,ord_horaprogramaonline) VALUES (%s, %s, %s,%s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s)",
                       GetSQLValueString(0, "int"),
                       GetSQLValueString($hoyd, "date"),
                       GetSQLValueString($hoyhora, "date"),
                       GetSQLValueString(1, "int"),
                       GetSQLValueString($_POST['cli_comentario'], "text"),
                        GetSQLValueString($idcli, "int"),
                       GetSQLValueString(0, "text"),
                        GetSQLValueString($idmesa, "int"),
                          GetSQLValueString(date("Y/m/d H:i:s"), "date"),
                        GetSQLValueString($DescValor, "double"),
                    GetSQLValueString($DescPorcentaje, "double"),
                            GetSQLValueString(1, "int"),
                      GetSQLValueString(1, "int"),
                       GetSQLValueString($costodel, "double"),
                       GetSQLValueString(5, "int"),
                           GetSQLValueString(0, "int"),
                           GetSQLValueString(0, "int"),
                             GetSQLValueString(0, "int"),
                       GetSQLValueString($_SESSION['carrito_id'], "text"),
                       GetSQLValueString(session_name(), "text"),
                          GetSQLValueString($idcupon, "int"),
                       GetSQLValueString($theValueiTP, "int"),
                       GetSQLValueString($_POST['ord_fechaprogramaonline'], "date"),
                      GetSQLValueString($hora, "text")); // como tu campo es varchar
    mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($insertSQL, $conexion_restaurant) or die(mysql_error());

  $sqli=mysql_query("UPDATE cupon SET cup_usos= cup_usos+ 1  WHERE cup_codigo='".$idcupon."' and cup_estado=1");

 } 

//obtengo numero de orden
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosordendel = "SELECT ord_codigo FROM orden ORDER BY orden.ord_codigo DESC ";
$datosordendel = mysql_query($query_datosordendel, $conexion_restaurant) or die(mysql_error());
$row_datosordendel = mysql_fetch_assoc($datosordendel);
$totalRows_datosordendel = mysql_num_rows($datosordendel);

$idord=$row_datosordendel['ord_codigo'];
$idTP=$row_datosordendel['opm_tipopagoonline'];

$sqli=mysql_query("UPDATE ordenproductomenu SET ord_codigo='".$idord."', opm_tipopagoonline='".$idTP."' WHERE opm_session_id='".$_SESSION['carrito_id']."'");



$insertGoTo = "success.php?ID=".$idord."&session_id=".$_SESSION['carrito_id'];

  header(sprintf("Location: %s", $insertGoTo));
  exit;
  // // Borra todas las variables de sesión 
  // $_SESSION = array(); 
  // // Borra la cookie que almacena la sesión 
  // if(isset($_COOKIE[session_name()])) { 
  //   setcookie(session_name(), '', time() - 42000, '/'); 
  // } 
  // // Finalmente, destruye la sesión 
  // session_destroy(); 

 }
  else
{ 

    $insertGoTo = "menu.php?error";

  header(sprintf("Location: %s", $insertGoTo));
}
}



 


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesasmxi = "SELECT mes_codigo FROM mesa ORDER BY mesa.mes_codigo DESC ";
$datosmesasmxi = mysql_query($query_datosmesasmxi, $conexion_restaurant) or die(mysql_error());
$row_datosmesasmxi = mysql_fetch_assoc($datosmesasmxi);
$totalRows_datosmesasmxi = mysql_num_rows($datosmesasmxi);





mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosordendelivery = "SELECT * FROM orden ORDER BY orden.ord_codigo DESC";
$datosordendelivery = mysql_query($query_datosordendelivery, $conexion_restaurant) or die(mysql_error());
$row_datosordendelivery = mysql_fetch_assoc($datosordendelivery);
$totalRows_datosordendelivery = mysql_num_rows($datosordendelivery);




mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultausudel = "SELECT * FROM usuario WHERE usu_repartidor=1 ORDER BY usuario.usu_login ASC";
$consultausudel = mysql_query($query_consultausudel, $conexion_restaurant) or die(mysql_error());
$row_consultausudel = mysql_fetch_assoc($consultausudel);
$totalRows_consultausudel = mysql_num_rows($consultausudel);


$ord_mostrador = $_SESSION['ord_mostrador'];
$ord_fechaprogramaonline =$_SESSION['ord_fechaprogramaonline'];
$ord_horaprogramaonline = $_SESSION['ord_horaprogramaonline'];
//EMPIEZA CARRITO LISTA DE BEBIDAS


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarrito = sprintf("SELECT * FROM ordenproductomenu WHERE ordenproductomenu.beb_codigo != '' and  ordenproductomenu.opm_session_id='".$_SESSION['carrito_id']."'");
$datoscarrito = mysql_query($query_datoscarrito, $conexion_restaurant) or die(mysql_error());
$row_datoscarrito = mysql_fetch_assoc($datoscarrito);
$totalRows_datoscarrito = mysql_num_rows($datoscarrito);


 mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarrito2 = "SELECT * FROM ordenproductomenu WHERE ordenproductomenu.pla_codigo != '' and  ordenproductomenu.opm_session_id='".$_SESSION['carrito_id']."'";
$datoscarrito2 = mysql_query($query_datoscarrito2, $conexion_restaurant) or die(mysql_error());
$row_datoscarrito2 = mysql_fetch_assoc($datoscarrito2);
$totalRows_datoscarrito2 = mysql_num_rows($datoscarrito2);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscaja = "SELECT  var_nombre,var_moneda,var_correodel,var_telefonodel,var_direcciondel,var_costoenviomenu,var_enviodomicilio,var_estadomenuonline,var_listarproductosmenuonline,var_horario,var_logomenuonline,var_https,var_dominio,var_subdominio,var_com,var_timezone FROM variable where var_codigo=1";
$datoscaja = mysql_query($query_datoscaja, $conexion_restaurant) or die(mysql_error());
$row_datoscaja = mysql_fetch_assoc($datoscaja);
$totalRows_datoscaja = mysql_num_rows($datoscaja);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarrito3 = sprintf("SELECT * FROM ordenproductomenu WHERE ordenproductomenu.beb_codigo != '' and  ordenproductomenu.opm_session_id='".$_SESSION['carrito_id']."'");
$datoscarrito3 = mysql_query($query_datoscarrito3, $conexion_restaurant) or die(mysql_error());
$row_datoscarrito3 = mysql_fetch_assoc($datoscarrito3);
$totalRows_datoscarrito3 = mysql_num_rows($datoscarrito3);


 mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarrito4 = "SELECT * FROM ordenproductomenu WHERE ordenproductomenu.pla_codigo != '' and  ordenproductomenu.opm_session_id='".$_SESSION['carrito_id']."'";
$datoscarrito4 = mysql_query($query_datoscarrito4, $conexion_restaurant) or die(mysql_error());
$row_datoscarrito4 = mysql_fetch_assoc($datoscarrito4);
$totalRows_datoscarrito4 = mysql_num_rows($datoscarrito4);
//EMPIEZA CARRITO LISTA DE BEBIDAS

  //VALIDAR SI EL CARRITO TIENE CUPONES ACTIVOS APLICADOS
   mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscupon = "SELECT * FROM cupon INNER JOIN ordenproductomenu ON cupon.cup_codigo=ordenproductomenu.cup_codigo where cupon.flg_del = 1 AND cupon.cup_estado = 1 and  ordenproductomenu.opm_session_id='".$_SESSION['carrito_id']."'";
$datoscupon = mysql_query($query_datoscupon, $conexion_restaurant) or die(mysql_error());
$row_datoscupon = mysql_fetch_assoc($datoscupon);
$totalRows_datoscupon = mysql_num_rows($datoscupon);
 //VALIDAR SI EL CARRITO TIENE CUPONES ACTIVOS APLICADOS


  //MUESTRA MEDIOS DE PAGO DELIVERY 0 Y MOSTRADOR 1
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_listatipopago = "SELECT * FROM tipopago where tpa_delivery=0 and tpa_estadodelivery=1 ORDER BY tipopago.tpa_codigo ASC";
$listatipopago = mysql_query($query_listatipopago, $conexion_restaurant) or die(mysql_error());
$row_listatipopago = mysql_fetch_assoc($listatipopago);
$totalRows_listatipopago = mysql_num_rows($listatipopago);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_listatipopago2 = "SELECT * FROM tipopago where tpa_mostrador=1  and tpa_estadomostrador=1 ORDER BY tipopago.tpa_codigo ASC";
$listatipopago2 = mysql_query($query_listatipopago2, $conexion_restaurant) or die(mysql_error());
$row_listatipopago2 = mysql_fetch_assoc($listatipopago2);
$totalRows_listatipopago2 = mysql_num_rows($listatipopago2);
  //MUESTRA MEDIOS DE PAGO DELIVERY 0 Y MOSTRADOR 1

?>

<div>
   <router-outlet></router-outlet>
<app-order-details class="ng-star-inserted">
   <div class="order-details-page ng-star-inserted">
      <form id="form2" name="form2" class="ng-invalid ng-dirty ng-touched" method="post" action="<?php echo $editFormAction; ?>" novalidate="novalidate">
         <div class="contact">
            <h2 id="title" class="title">Datos generales</h2>
            <div id="email" class="form-group required email" >
               <label  for="cli_email">Correo electrónico</label><input type="text"   minlength="3"  id="cli_email" name="cli_email" appautofocus="" class="line ng-dirty ng-touched" placeholder="ejemplo@gmail.com">
            
            </div>
            <div id="name" class="form-group required" >
               <label  for="cli_nombre">Nombre y apellido</label><input required="" type="text" minlength="3" maxlength="45"  name="cli_nombre" id="cli_nombre" class="line ng-dirty ng-touched">
   
            </div>
            <div id="phone" class="form-group required" >


<app-phone-number>  <?php
$paisDetectado = ObtenerPaisZona($row_datoscaja['var_timezone']);

// Mapeo: país => código bandera
$banderas = [
  "Perú" => "pe",
  "Brasil" => "br",
  "México" => "mx",
  "Colombia" => "co",
  "Argentina" => "ar",
  "Chile" => "cl",
  "Paraguay" => "py",
  "Uruguay" => "uy",
  "Estados Unidos" => "us",
  "Reino Unido" => "gb",
  "Francia" => "fr",
  "Alemania" => "de",
  "Australia" => "au",
  "Japón" => "jp",
  "Italia" => "it",
  "España" => "es"
];

// Obtener código bandera o usar uno por defecto
$codigo_bandera = isset($banderas[$paisDetectado]) ? $banderas[$paisDetectado] : "us";

// Asignar título con prefijo telefónico (solo si tienes un array de prefijos)
$prefijos = [
  "pe" => "+51", "br" => "+55", "mx" => "+52", "co" => "+57", "ar" => "+54",
  "cl" => "+56", "py" => "+595", "uy" => "+598", "us" => "+1", "gb" => "+44",
  "fr" => "+33", "de" => "+49", "au" => "+61", "jp" => "+81", "it" => "+39", "es" => "+34"
];

$title = isset($prefijos[$codigo_bandera]) ? "$paisDetectado: {$prefijos[$codigo_bandera]}" : $paisDetectado;

$formatos_telefono = [
  "Perú" => "9 234 5678",
  "Brasil" => "(11) 2345-6789",
  "México" => "55 2345 6789",
  "Colombia" => "300 2345678",
  "Argentina" => "(15) 2345-6789",
  "Chile" => "9 2345 6789",
  "Paraguay" => "0971 234 567",
  "Uruguay" => "091 234 567",
  "Estados Unidos" => "(555) 234-5678",
  "Reino Unido" => "020 7946 0958",
  "Francia" => "01 70 18 99 98",
  "Alemania" => "0171 2345678",
  "Australia" => "0412 345 678",
  "Japón" => "090-2345-6789",
  "Italia" => "333 2345678",
  "España" => "612 345 678"
];
$placeholder = isset($formatos_telefono[$paisDetectado]) ? $formatos_telefono[$paisDetectado] : "123 456 789";
?>
  <label for="cli_telefono">Número de teléfono <?php echo ObtenerPaisZona($row_datoscaja['var_timezone']); ?></label>
  <div class="iti iti--allow-dropdown iti--show-flags">
    <div class="iti__flag-container">
      <div 
        class="iti__selected-flag" 
        role="combobox" 
        aria-haspopup="listbox" 
        aria-expanded="false" 
        aria-label="Telephone country code" 
        tabindex="0" 
        title="<?php echo $title; ?>"
        onclick="toggleDropdown()"
      >
        <div class="iti__flag iti__<?php echo $codigo_bandera; ?>"></div>
        <div class="iti__arrow iti__arrow--up"></div>
      </div>
      <div class="iti__dropdown-content iti--flexible-dropdown-width iti__hide" id="iti-0__country-listbox">
        <ul class="iti__country-list">
 


          <!-- Aquí agrego más países, además de los que ya tienes -->
          <li class="iti__country iti__preferred <?php if ($paisDetectado === 'Argentina') echo 'iti__active'; ?>" data-dial-code="54" data-country-code="ar" data-phone-format="(15) 2345-6789">
            <div class="iti__flag-box"><div class="iti__flag iti__ar"></div></div>
            <span class="iti__country-name">Argentina</span>
            <span class="iti__dial-code">+54</span>
          </li>
          <li class="iti__country iti__preferred <?php if ($paisDetectado === 'Brasil') echo 'iti__active'; ?>" data-dial-code="55" data-country-code="br" data-phone-format="(11) 2345-6789">
            <div class="iti__flag-box"><div class="iti__flag iti__br"></div></div>
            <span class="iti__country-name">Brasil</span>
            <span class="iti__dial-code">+55</span>
          </li>
          <li class="iti__country iti__preferred <?php if ($paisDetectado === 'Chile') echo 'iti__active'; ?>" data-dial-code="56" data-country-code="cl" data-phone-format="9 2345 6789">
            <div class="iti__flag-box"><div class="iti__flag iti__cl"></div></div>
            <span class="iti__country-name">Chile</span>
            <span class="iti__dial-code">+56</span>
          </li>
          <li class="iti__country iti__preferred <?php if ($paisDetectado === 'Colombia') echo 'iti__active'; ?>" data-dial-code="57" data-country-code="co" data-phone-format="300 2345678">
            <div class="iti__flag-box"><div class="iti__flag iti__co"></div></div>
            <span class="iti__country-name">Colombia</span>
            <span class="iti__dial-code">+57</span>
          </li>
          <li class="iti__country iti__preferred <?php if ($paisDetectado === 'México') echo 'iti__active'; ?>" data-dial-code="52" data-country-code="mx" data-phone-format="55 2345 6789">
            <div class="iti__flag-box"><div class="iti__flag iti__mx"></div></div>
            <span class="iti__country-name">México</span>
            <span class="iti__dial-code">+52</span>
          </li>
          <li class="iti__country iti__preferred <?php if ($paisDetectado === 'Perú') echo 'iti__active'; ?>" data-dial-code="51" data-country-code="pe" data-phone-format="9 234 5678">
            <div class="iti__flag-box"><div class="iti__flag iti__pe"></div></div>
            <span class="iti__country-name">Perú</span>
            <span class="iti__dial-code">+51</span>
          </li>
          <li class="iti__country iti__preferred <?php if ($paisDetectado === 'Paraguay') echo 'iti__active'; ?>" data-dial-code="595" data-country-code="py" data-phone-format="0971 234 567">
            <div class="iti__flag-box"><div class="iti__flag iti__py"></div></div>
            <span class="iti__country-name">Paraguay</span>
            <span class="iti__dial-code">+595</span>
          </li>
          <li class="iti__country iti__preferred <?php if ($paisDetectado === 'Uruguay') echo 'iti__active'; ?>" data-dial-code="598" data-country-code="uy" data-phone-format="091 234 567">
            <div class="iti__flag-box"><div class="iti__flag iti__uy"></div></div>
            <span class="iti__country-name">Uruguay</span>
            <span class="iti__dial-code">+598</span>
          </li>
          <li class="iti__divider" aria-hidden="true"></li>
          <!-- Países adicionales -->
          <li class="iti__country iti__preferred <?php if ($paisDetectado === 'Estados Unidos') echo 'iti__active'; ?>" data-dial-code="1" data-country-code="us" data-phone-format="(555) 234-5678">
            <div class="iti__flag-box"><div class="iti__flag iti__us"></div></div>
            <span class="iti__country-name">Estados Unidos</span>
            <span class="iti__dial-code">+1</span>
          </li>
          <li class="iti__country iti__preferred <?php if ($paisDetectado === 'Reino Unido') echo 'iti__active'; ?>" data-dial-code="44" data-country-code="gb" data-phone-format="020 7946 0958">
            <div class="iti__flag-box"><div class="iti__flag iti__gb"></div></div>
            <span class="iti__country-name">Reino Unido</span>
            <span class="iti__dial-code">+44</span>
          </li>
          <li class="iti__country iti__preferred <?php if ($paisDetectado === 'Francia') echo 'iti__active'; ?>" data-dial-code="33" data-country-code="fr" data-phone-format="01 70 18 99 98">
            <div class="iti__flag-box"><div class="iti__flag iti__fr"></div></div>
            <span class="iti__country-name">Francia</span>
            <span class="iti__dial-code">+33</span>
          </li>
          <li class="iti__country iti__preferred <?php if ($paisDetectado === 'Alemania') echo 'iti__active'; ?>" data-dial-code="49" data-country-code="de" data-phone-format="0171 2345678">
            <div class="iti__flag-box"><div class="iti__flag iti__de"></div></div>
            <span class="iti__country-name">Alemania</span>
            <span class="iti__dial-code">+49</span>
          </li>
          <li class="iti__country iti__preferred <?php if ($paisDetectado === 'Australia') echo 'iti__active'; ?>" data-dial-code="61" data-country-code="au" data-phone-format="0412 345 678">
            <div class="iti__flag-box"><div class="iti__flag iti__au"></div></div>
            <span class="iti__country-name">Australia</span>
            <span class="iti__dial-code">+61</span>
          </li>
          <li class="iti__country iti__preferred <?php if ($paisDetectado === 'Japón') echo 'iti__active'; ?>" data-dial-code="81" data-country-code="jp" data-phone-format="090-2345-6789">
            <div class="iti__flag-box"><div class="iti__flag iti__jp"></div></div>
            <span class="iti__country-name">Japón</span>
            <span class="iti__dial-code">+81</span>
          </li>
          <li class="iti__country iti__preferred <?php if ($paisDetectado === 'Italia') echo 'iti__active'; ?>" data-dial-code="39" data-country-code="it" data-phone-format="333 2345678">
            <div class="iti__flag-box"><div class="iti__flag iti__it"></div></div>
            <span class="iti__country-name">Italia</span>
            <span class="iti__dial-code">+39</span>
          </li>
          <li class="iti__country iti__preferred <?php if ($paisDetectado === 'España') echo 'iti__active'; ?>" data-dial-code="34" data-country-code="es" data-phone-format="612 345 678">
            <div class="iti__flag-box"><div class="iti__flag iti__es"></div></div>
            <span class="iti__country-name">España</span>
            <span class="iti__dial-code">+34</span>
          </li>
        </ul>
      </div>
    </div>
    <input required="" type="text" name="cli_telefono" id="cli_telefono" class="line iti__tel-input  ng-dirty ng-touched" autocomplete="off" placeholder="<?php echo $placeholder; ?>">
  </div>
</app-phone-number>

           
            </div>
         </div>
         <div class="address ng-star-inserted"  id="dire" style="display: <?php 
  if ($_SESSION['ord_mostrador']==0 )
  echo "grid"; 
  else 
  echo "none"; ?>;">
            <h2 id="title" class="title">Dirección</h2>
            <div id="street" class="form-group required">
               <label  for="cli_direccion">Calle y número</label><input required="" type="text" minlength="3" maxlength="100"  name="cli_direccion"  id="cli_direccion" autocomplete="off"  class="line ng-dirty ng-touched" placeholder="Av. Angamos" <?php 
  if ($_SESSION['ord_mostrador']==0 )
  echo ""; 
  else 
  echo "disabled"; ?>><input type="text"  maxlength="100"  name="cli_numero"  id="cli_numero" autocomplete="off"  class="line ng-dirty ng-touched" placeholder="1234">
  
            </div>
            <div id="details" class="form-group" ><label for="cli_piso">Piso y departamento</label><input type="text" id="cli_piso" name="cli_piso" class="line ng-dirty ng-touched" placeholder="Por ejemplo: 1B"></div>
            <div id="comments" class="form-group" ><label for="cli_comentario">Comentarios</label><input type="text" appautoheight="" id="cli_comentario" name="cli_comentario" rows="1" maxlength="255" class="line ng-dirty ng-touched"></div>
         </div>
         <!---->
<div class="required">
  <h2 id="payment-method-title" class="title">Forma de pago</h2>
</div>
<div class="payment-methods">

 <?php
do {  
?>
  <div class="form-group form-group--radio ng-star-inserted deli" style="display: <?php 
  if ($_SESSION['ord_mostrador']==0 )
  echo "inherit"; 
  else 
  echo "none"; ?>;">


    <label for="<?php echo $row_listatipopago2['tpa_nombre']?>"> <?php echo $row_listatipopago2['tpa_nombre']?> </label>
    <div class="radio">
      <input type="radio"  name="opm_tipopagoonline" value="<?php echo $row_listatipopago2['tpa_codigo']?>" class="ng-untouched ng-pristine ng-invalid">
      <span class="dot"></span>
    </div>
  </div>
<?php } while ($row_listatipopago2 = mysql_fetch_assoc($listatipopago2));
  $rows = mysql_num_rows($listatipopago2);
  if($rows > 0) {
      mysql_data_seek($listatipopago2, 0);
    $row_listatipopago2 = mysql_fetch_assoc($listatipopago2);
  }
?>  

 <?php
do {  
?>
  <div class="form-group form-group--radio ng-star-inserted mostr" style="display: <?php 
  if ($_SESSION['ord_mostrador']==0 )
  echo "none"; 
  else 
  echo "inherit"; ?>">
    <label for="<?php echo $row_listatipopago2['tpa_nombre']?>"><?php echo $row_listatipopago['tpa_nombre']?></label>
    <div class="radio">
      <input type="radio"  name="opm_tipopagoonline" value="<?php echo $row_listatipopago['tpa_codigo']?>" class="ng-untouched ng-pristine ng-invalid">
      <span class="dot"></span>
    </div>
  </div>
<?php } while ($row_listatipopago = mysql_fetch_assoc($listatipopago));
  $rows2 = mysql_num_rows($listatipopago);
  if($rows2 > 0) {
      mysql_data_seek($listatipopago, 0);
    $row_listatipopago = mysql_fetch_assoc($listatipopago);
  }
?>  


<!--   <div class="form-group form-group--radio ng-star-inserted">
    <label for="Transferencia electronica">PayPal <span class="badge ng-star-inserted"> Online </span></label>
    <div class="radio">
      <input type="radio" id="Transferencia electronica" value="" name="opm_tipopagoonline" class="ng-untouched ng-pristine ng-invalid">
      <span class="dot"></span>
    </div>
  </div> -->

  
</div>
    <input type="hidden" name="mes_codigo" value="<?php echo $row_datosmesasmxi['mes_codigo']+1; ?>" />
        <input type="hidden"  name="ord_mostrador"  id="mostrador" value="<?php echo $_SESSION['ord_mostrador']; ?>" />

     <input type="hidden"  name="ord_fechaprogramaonline"  id="fechaprogramada" value="<?php echo $_SESSION['ord_fechaprogramaonline'] ; ?>" />

     <input type="hidden"  name="ord_horaprogramaonline"  id="horaprogramada" value="<?php echo $_SESSION['ord_horaprogramaonline']; ?>" />
        
<button class="btn" id="myButton2" type="submit" data-loading-text="Cargando..." autocomplete="on"  style="display:none">Confirmar</button>
   <input type="hidden" class="form-control" id="MM_insert" name="MM_insert" value="form2">
    <input type="hidden" name="MM_insert" value="form2" />
      </form>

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

   <app-order-summary class="ng-star-inserted">
      <div class="order-summary ng-star-inserted">
         <h3>Resumen</h3>
         <div class="item subtotal">
            <p>Subtotal</p>
            <span id="subtotal"><?php echo $row_datoscaja['var_moneda']; ?>&nbsp;<?php echo number_format($preciototal, 2, ',', '.'); ?></span>
         </div>
         <!---->

<?php if ($totalRows_datoscupon > 0) { // Si hay un cupón activo ?>   

  <div class="item ng-star-inserted">
    <p><span>Descuento</span></p>
    <span>-<?php echo $row_datoscaja['var_moneda']; ?>
      <?php
    // Siempre inicializamos
$costodescuento = 0;
$costodescuentoporc = 0;
// Si hay un cupón válido
if ($totalRows_datoscupon > 0 && isset($row_datoscupon["cup_codigo"])) {
  if ($row_datoscupon["cup_tipodescuento"] == 0) {
    // Cupón con valor fijo
   $costodescuento = $row_datoscupon['cup_valor'];
   echo number_format($costodescuento, 2, ',', '.');; 
  } else {
    // Cupón en porcentaje
    $costodescuentoporc = $preciototal * $row_datoscupon['cup_valor'] / 100;
       echo number_format($costodescuentoporc, 2, ',', '.'); 
  }
}
      ?>
    </span>
  </div>

<?php } else { // Si no hay cupón ?>

  <?php
  $costodescuento = 0;
  $costodescuentoporc = 0;
  ?>

<?php } ?>
<!-- VALIDA SI ES DELIVERY = 0  -->
<?php if ($_SESSION['ord_mostrador'] == 0) { ?>
    <?php if (($row_datoscaja["var_enviodomicilio"]==1) && isset($row_datoscaja["var_costoenviomenu"]) && $_SESSION['ord_mostrador'] ==0)  { ?>
         <div class="item ng-star-inserted" id="shippingCost2" style="display: <?php 
  if ($_SESSION['ord_mostrador']==0 )
  echo "grid"; 
  else 
  echo "none"; ?>">
            <p>
               <span>Costo de envío</span><!---->
            </p>
            <span><?php echo $row_datoscaja['var_moneda']; ?>&nbsp;<?php echo number_format($row_datoscaja['var_costoenviomenu'], 2, ',', '.'); ?></span>
         </div>
<?php }
else{
?>  <?php }?>
<?php if (isset($row_datoscaja["var_costoenviomenu"]) && ($row_datoscaja["var_enviodomicilio"]==1) && $_SESSION['ord_mostrador'] ==0) { ?>
<?php  $costoenvio=$row_datoscaja['var_costoenviomenu']; ?>
<?php }
else{
?>  <?php  $costoenvio=0; ?><?php }?>
         <!---->
         <hr>
         <div class="item total">
            <p>Total</p>
            <span><div class="valueConEnv2"  id="costoconenv2"  style="display: <?php 
  if ($_SESSION['ord_mostrador']==0 )
  echo "inherit"; 
  else 
  echo "none"; ?>"><?php echo $row_datoscaja['var_moneda']; ?>&nbsp;<?php echo number_format($preciototal+$costoenvio-$costodescuento-$costodescuentoporc, 2, ',', '.'); ?></div><div class="valueSinEnv2" id="costosinenv2" style="display: <?php 
  if ($_SESSION['ord_mostrador']==0 )
  echo "none"; 
  else 
  echo "inherit"; ?>"><?php echo $row_datoscaja['var_moneda']; ?>&nbsp;<?php echo number_format($preciototal-$costodescuento-$costodescuentoporc, 2, ',', '.'); ?></div></span>
         </div>
<?php }?>
<!-- VALIDA SI ES DELIVERY = 0  -->
<!-- VALIDA SI ES RETIRO EN TIENDA = 1  -->
<?php if ($_SESSION['ord_mostrador'] == 1) { ?>
    <?php if (($row_datoscaja["var_enviodomicilio"]==1) && isset($row_datoscaja["var_costoenviomenu"]) && $_SESSION['ord_mostrador'] ==1)  { ?>
         <div class="item ng-star-inserted" id="shippingCost2" style="display: <?php 
  if ($_SESSION['ord_mostrador']==0 )
  echo "grid"; 
  else 
  echo "none"; ?>">
            <p>
               <span>Costo de envío</span><!---->
            </p>
            <span><?php echo $row_datoscaja['var_moneda']; ?>&nbsp;<?php echo number_format($row_datoscaja['var_costoenviomenu'], 2, ',', '.'); ?></span>
         </div>
<?php }
else{
?>  <?php }?>
<?php if (isset($row_datoscaja["var_costoenviomenu"]) && ($row_datoscaja["var_enviodomicilio"]==1) && $_SESSION['ord_mostrador'] ==1) { ?>
<?php  $costoenvio=$row_datoscaja['var_costoenviomenu']; ?>
<?php }
else{
?>  <?php  $costoenvio=0; ?><?php }?>
         <!---->
         <hr>
         <div class="item total">
            <p>Total</p>
            <span><div class="valueConEnv2"  id="costoconenv2"  style="display: <?php 
  if ($_SESSION['ord_mostrador']==0 )
  echo "inherit"; 
  else 
  echo "none"; ?>"><?php echo $row_datoscaja['var_moneda']; ?>&nbsp;<?php echo number_format($preciototal+$costoenvio-$costodescuento-$costodescuentoporc, 2, ',', '.'); ?></div><div class="valueSinEnv2" id="costosinenv2" style="display: <?php 
  if ($_SESSION['ord_mostrador']==0 )
  echo "none"; 
  else 
  echo "inherit"; ?>"><?php echo $row_datoscaja['var_moneda']; ?>&nbsp;<?php echo number_format($preciototal-$costodescuento-$costodescuentoporc, 2, ',', '.'); ?></div></span>
         </div>
<?php }?>
<!-- VALIDA SI ES RETIRO EN TIENDA = 1  -->

              <!---->
      </div>
       <!---->
   </app-order-summary>

<?php }
else{
?> 


<?php }?>
      <div class="terms-container">
         <app-terms-and-conditions>
            <!---->
         </app-terms-and-conditions>
      </div>
      <div class="navigation">
         <button class="btn btn--outline"  id="div-volver"><span>Atrás</span></button><button class="btn ng-star-inserted" <?php if ($totalRows_datoscarrito3 > 0 or $totalRows_datoscarrito4 > 0){?>  <?php }else{?> disabled="disabled" <?php }?> id="myButton" type="submit"  data-loading-text="Cargando..."  autocomplete="on" ><span>Confirmar pedido</span></button><!----><!----><!---->
      </div>
 
   </div>
   <!---->
</app-order-details>


   <!---->
</div>

<script type="text/javascript" language="javascript">
// Función para alternar la visibilidad del dropdown
function toggleDropdown() {
  const dropdown = document.getElementById('iti-0__country-listbox');
  const selectedFlag = document.querySelector('.iti__selected-flag');
  const isHidden = dropdown.classList.contains('iti__hide');

  // Alternar visibilidad
  dropdown.classList.toggle('iti__hide', !isHidden);
  selectedFlag.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
}

// Agregar evento de selección para actualizar el número telefónico, bandera y formato
const countryItems = document.querySelectorAll('.iti__country');
countryItems.forEach(item => {
  item.addEventListener('click', function() {
    const dropdown = document.getElementById('iti-0__country-listbox');
    const selectedFlag = document.querySelector('.iti__selected-flag');
    const inputField = document.getElementById('cli_telefono');
    
    // Obtener el código del país, la bandera y el formato del teléfono
    const dialCode = item.getAttribute('data-dial-code');
    const phoneFormat = item.getAttribute('data-phone-format');
    const countryCode = item.getAttribute('data-country-code');
    
    // Actualizar el título, la clase de la bandera y el atributo aria-label del flag seleccionado
    selectedFlag.setAttribute('title', `${item.querySelector('.iti__country-name').textContent}: +${dialCode}`);
    selectedFlag.querySelector('.iti__flag').className = `iti__flag iti__${countryCode}`;  // Cambiar la clase de la bandera

    // Actualizar el placeholder del campo de entrada con el formato de teléfono correspondiente
    inputField.setAttribute('placeholder', `${dialCode} ${phoneFormat}`);
    
    // Cerrar el dropdown
    dropdown.classList.add('iti__hide');
    selectedFlag.setAttribute('aria-expanded', 'false');
  });
});

// Agregar un evento para cerrar el dropdown si se hace clic fuera de él
document.addEventListener('click', function(event) {
  const dropdown = document.getElementById('iti-0__country-listbox');
  const selectedFlag = document.querySelector('.iti__selected-flag');
  const dropdownContent = document.querySelector('.iti__dropdown-content'); // Aquí asumimos que este es el contenedor del dropdown

  // Verificar si el clic fue fuera del dropdown o del botón de selección
  if (!dropdownContent.contains(event.target) && !selectedFlag.contains(event.target)) {
    // Cerrar el dropdown
    dropdown.classList.add('iti__hide');
    selectedFlag.setAttribute('aria-expanded', 'false');
  }
});

 function toggleDropdown() {
    const arrow = document.querySelector('.iti__arrow');
    const dropdown = document.getElementById('iti-0__country-listbox');

    // Toggle visibilidad del dropdown
    dropdown.classList.toggle('iti__hide');

    // Cambia la flecha
    if (arrow.classList.contains('iti__arrow--up')) {
      arrow.classList.remove('iti__arrow--up');
      arrow.classList.add('iti__arrow--down');
    } else {
      arrow.classList.remove('iti__arrow--down');
      arrow.classList.add('iti__arrow--up');
    }
  }
// Función para alternar la visibilidad del dropdown

//SELCCIONA LOS RADIO BOTON
document.addEventListener("DOMContentLoaded", function() {
  // Obtener todos los inputs de tipo radio
  var radios = document.querySelectorAll('input[type="radio"]');
  
  // Agregar evento de cambio (change) a cada uno de los radios
  radios.forEach(function(radio) {
    radio.addEventListener("change", function() {
      // Cuando un radio es seleccionado, deseleccionar los demás
      radios.forEach(function(otherRadio) {
        if (otherRadio !== radio) {
          otherRadio.checked = false; // Desmarcar los demás
        }
      });
    });
  });
});
//SELCCIONA LOS RADIO BOTON



$(document).ready(function() {
   $('#div-volver').click(function(){

    window.location.reload(true);
   });
});

$(document).ready(function(){
  function activarBoton() {
    if(verificar()) {
        myButton.disabled = false;          
    } else {
        myButton.disabled = true;
    }
  }

  function verificar() {
    if( cli_nombre.value === "" ) return false;
    if( cli_email.value === "" ) return false;
    if( cli_telefono.value === "" ) return false;
     if (!opm_tipopagoonline.value) return false; // Verifica que se haya seleccionado un radio button


    return true;
  }

  var myButton = document.getElementById("myButton");
  myButton.disabled = true;
  var cli_nombre = document.form2.cli_nombre;
  var cli_email = document.form2.cli_email;
  var cli_telefono = document.form2.cli_telefono;
  var cli_direccion = document.form2.cli_direccion;
var opm_tipopagoonline = document.form2.opm_tipopagoonline;
  cli_nombre.onkeyup = cli_email.onkeyup = cli_telefono.onkeyup = cli_direccion.onkeyup  = activarBoton;
  document.form2.cli_email.focus();
   // Agregar el evento 'change' para los radio buttons
  $('input[name="opm_tipopagoonline"]').change(activarBoton);
});

$(function() {
  $("form[name='form2']").validate({
    rules: {
      cli_nombre: {
        required: true,
        minlength: 3,
        maxlength: 45,
      },
      cli_email: {
        required: true,
        email: true, 
        minlength: 3,
        maxlength:45
      },
      cli_telefono: {
        required: true,
        minlength: 3,
        maxlength:45,
        number: true
      },
      cli_direccion: {
        required: true,
        minlength: 3,
        maxlength:45
      }
    },
    messages: {
      cli_nombre: "<app-validate-form-control><p class='ng-star-inserted'>El nombre debe tener al menos 3 caracteres y máximo 45 caracteres.</p></app-validate-form-control>",
      cli_email: "<app-validate-form-control><p class='ng-star-inserted'>Ingresa un correo electrónico válido.</p></app-validate-form-control>",
      cli_telefono: "<app-validate-form-control><p class='ng-star-inserted'>El número telefónico es inválido.</p></app-validate-form-control>",
      cli_direccion: "<app-validate-form-control><p class='ng-star-inserted'>La dirección debe tener al menos 3 caracteres.</p></app-validate-form-control>"
    },            
    submitHandler: function(form) {
      form.submit();
    },
    errorElement: "p",  // Cambia el contenedor de error a <p> en lugar de <label>
    errorPlacement: function(error, element) {
      // Coloca el error directamente después del elemento
      error.insertAfter(element);
    }
  });
});


$( "#myButton" ).click(function() {
  $( "#myButton2" ).click();
});

$(document).ready(function(){
  $("#myButton").click(function(){
    $("#myButton").addClass("loading");
setTimeout(function() {
    $('#myButton').removeClass('loading');
},5000);
  });

});

</script> 