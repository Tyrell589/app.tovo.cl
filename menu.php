<?php require_once('Connections/conexion_restaurant.php'); ?>
<?php
// if (!isset($_SESSION)) {
//     session_start();
// }
  //echo 'session_id(): ' . session_id(); 
  // echo "<br />\n"; 
   //echo 'session_name(): ' . session_name(); 
   //echo "<br />\n"; 

//$session_id=session_id();


// Generar un ID aleatorio único para el carrito si aún no existe
if (!isset($_SESSION['carrito_id'])) {
    $_SESSION['carrito_id'] = 'cart_' . uniqid() . '_' . rand(1000, 9999);
}
// Verificar si el tipo de pedido ya está en la sesión (0 = Delivery, 1 = Mostrador)
if (!isset($_SESSION['ord_mostrador'])) {
    $_SESSION['ord_mostrador'] = 0; // Por defecto, entrega a domicilio
}
// Si no están definidos, inicializarlos
if (!isset($_SESSION['ord_fechaprogramaonline'])) {
    $_SESSION['ord_fechaprogramaonline'] = "";
}

if (!isset($_SESSION['ord_horaprogramaonline'])) {
    $_SESSION['ord_horaprogramaonline'] = "";
}
// Debug para verificar la sesión
// echo "<pre>";
// echo "Session ID: " . session_id() . "<br>";
// print_r($_SESSION);
// echo "</pre>";
// Mostrar el ID del carrito
//echo "ID del carrito: " . $_SESSION['carrito_id'];
?>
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
$query_datoscaja = "SELECT * FROM variable where var_codigo=1";
$datoscaja = mysql_query($query_datoscaja, $conexion_restaurant) or die(mysql_error());
$row_datoscaja = mysql_fetch_assoc($datoscaja);
$totalRows_datoscaja = mysql_num_rows($datoscaja);

// REGISTRA O ACTUALIZA LOS PRODUCTOS
if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form1") && !isset($_POST['nada_item'])) {

    mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
    $query_datosplatoseleci = "SELECT * FROM plato where pla_estado=1 and pla_menu=1 and pla_codigo='".$_POST['pla_codigo']."'";
    $datosplatoseleci = mysql_query($query_datosplatoseleci, $conexion_restaurant) or die(mysql_error());
    $row_datosplatoseleci = mysql_fetch_assoc($datosplatoseleci);
    $totalRows_datosplatoseleci = mysql_num_rows($datosplatoseleci);

    mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
    $query_datosplatoselecib = "SELECT * FROM bebida where beb_estado=1 and beb_menu=1 and beb_codigo='".$_POST['beb_codigo']."'";
    $datosplatoselecib = mysql_query($query_datosplatoselecib, $conexion_restaurant) or die(mysql_error());
    $row_datosplatoselecib = mysql_fetch_assoc($datosplatoselecib);
    $totalRows_datosplatoselecib = mysql_num_rows($datosplatoselecib);
    $preciosos=$row_datosplatoseleci['pla_precio']+$row_datosplatoselecib['beb_precio'];
    $theValuei = ($_POST['opm_cantidad'] > 0) ? $_POST['opm_cantidad'] : "1";

    if ((isset($row_datosplatoseleci["pla_codigo"])) or (isset($row_datosplatoselecib["beb_codigo"]))) {
        $insertSQL = sprintf("INSERT INTO ordenproductomenu (pla_codigo, beb_codigo, opm_cantidad, opm_precio, opm_descripcion, opm_session_id, opm_session_name) VALUES (%s, %s, %s, %s, %s, %s, %s)",
            GetSQLValueString($_POST['pla_codigo'], "int"),
            GetSQLValueString($_POST['beb_codigo'], "int"),
            GetSQLValueString($theValuei, "int"),
            GetSQLValueString($preciosos * $theValuei, "double"),
            GetSQLValueString($_POST['opm_descripcion'], "text"),
            GetSQLValueString($_SESSION['carrito_id'], "text"),
            GetSQLValueString(session_name(), "text"));

        mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
        $Result1 = mysql_query($insertSQL, $conexion_restaurant) or die(mysql_error());

        $insertGoTo = "menu.php";
        header(sprintf("Location: %s", $insertGoTo));

    } else {
        $insertGoTo = "menu.php?error=productosinvalidos";
        header(sprintf("Location: %s", $insertGoTo));
    }

} elseif ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form1") && isset($_POST['nada_item'])) {
    mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
    $query_datosplatoseleci = "SELECT * FROM plato where pla_estado=1 and pla_menu=1 and pla_codigo='".$_POST['pla_codigo']."'";
    $datosplatoseleci = mysql_query($query_datosplatoseleci, $conexion_restaurant) or die(mysql_error());
    $row_datosplatoseleci = mysql_fetch_assoc($datosplatoseleci);
    $totalRows_datosplatoseleci = mysql_num_rows($datosplatoseleci);

    mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
    $query_datosplatoselecib = "SELECT * FROM bebida where beb_estado=1 and beb_menu=1 and beb_codigo='".$_POST['beb_codigo']."'";
    $datosplatoselecib = mysql_query($query_datosplatoselecib, $conexion_restaurant) or die(mysql_error());
    $row_datosplatoselecib = mysql_fetch_assoc($datosplatoselecib);
    $totalRows_datosplatoselecib = mysql_num_rows($datosplatoselecib);
    $preciosos=$row_datosplatoseleci['pla_precio']+$row_datosplatoselecib['beb_precio'];
    $theValuei = ($_POST['opm_cantidad'] > 0) ? $_POST['opm_cantidad'] : "1";
if ((isset($row_datosplatoseleci["pla_codigo"])) or (isset($row_datosplatoselecib["beb_codigo"]))) {
    // ACTUALIZA ORDEN EXISTENTE
    $updateSQL = sprintf("UPDATE ordenproductomenu SET opm_cantidad=%s, opm_precio=%s, opm_descripcion=%s WHERE opm_session_id='".$_SESSION['carrito_id']."' and opm_codigo='".$_POST['opm_codigo']."'",
        GetSQLValueString($theValuei, "int"),
        GetSQLValueString($preciosos * $theValuei, "double"),
        GetSQLValueString($_POST['opm_descripcion'], "text"));

    mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
    $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());

      $insertGoTo = "menu.php";
        header(sprintf("Location: %s", $insertGoTo));

    } else {
        $insertGoTo = "menu.php?error=productosinvalidos";
        header(sprintf("Location: %s", $insertGoTo));
    }
    // ACTUALIZA ORDEN EXISTENTE

}
// REGISTRA O ACTUALIZA LOS PRODUCTOS

//MOSTRAR CATEGORIAS LIST
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscategoriaproductos = "SELECT * FROM categoriaplato INNER JOIN plato ON categoriaplato.cat_codigo=plato.cat_codigo WHERE  plato.pla_menu=1 GROUP BY plato.cat_codigo ORDER BY cat_nombre ASC";
$datoscategoriaproductos = mysql_query($query_datoscategoriaproductos, $conexion_restaurant) or die(mysql_error());
$row_datoscategoriaproductos = mysql_fetch_assoc($datoscategoriaproductos);
$totalRows_datoscategoriaproductos = mysql_num_rows($datoscategoriaproductos);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscategoriaproductosb = "SELECT * FROM categoriabebida INNER JOIN bebida ON categoriabebida.cbe_codigo=bebida.cbe_codigo WHERE  bebida.beb_menu=1 GROUP BY bebida.cbe_codigo ORDER BY cbe_nombre ASC";
$datoscategoriaproductosb = mysql_query($query_datoscategoriaproductosb, $conexion_restaurant) or die(mysql_error());
$row_datoscategoriaproductosb = mysql_fetch_assoc($datoscategoriaproductosb);
$totalRows_datoscategoriaproductosb = mysql_num_rows($datoscategoriaproductosb);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscategoriaproductosx = "SELECT * FROM categoriaplato INNER JOIN plato ON categoriaplato.cat_codigo=plato.cat_codigo WHERE  plato.pla_menu=1 GROUP BY plato.cat_codigo   ORDER BY cat_nombre ASC";
$datoscategoriaproductosx = mysql_query($query_datoscategoriaproductosx, $conexion_restaurant) or die(mysql_error());
$row_datoscategoriaproductosx = mysql_fetch_assoc($datoscategoriaproductosx);
$totalRows_datoscategoriaproductosx = mysql_num_rows($datoscategoriaproductosx);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscategoriaproductosbx = "SELECT * FROM categoriabebida INNER JOIN bebida ON categoriabebida.cbe_codigo=bebida.cbe_codigo WHERE  bebida.beb_menu=1 GROUP BY bebida.cbe_codigo ORDER BY cbe_nombre ASC";
$datoscategoriaproductosbx = mysql_query($query_datoscategoriaproductosbx, $conexion_restaurant) or die(mysql_error());
$row_datoscategoriaproductosbx = mysql_fetch_assoc($datoscategoriaproductosbx);
$totalRows_datoscategoriaproductosbx = mysql_num_rows($datoscategoriaproductosbx);
// TERMINAR MOSTRAR CATEGORIAS LIST


//MOSTRAR CATEGORIAS CARDS
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscategoriaproductoscards = "SELECT * FROM categoriaplato INNER JOIN plato ON categoriaplato.cat_codigo=plato.cat_codigo WHERE  plato.pla_menu=1 GROUP BY plato.cat_codigo ORDER BY cat_nombre ASC";
$datoscategoriaproductoscards = mysql_query($query_datoscategoriaproductoscards, $conexion_restaurant) or die(mysql_error());
$row_datoscategoriaproductoscards = mysql_fetch_assoc($datoscategoriaproductoscards);
$totalRows_datoscategoriaproductoscards = mysql_num_rows($datoscategoriaproductoscards);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscategoriaproductosbcards = "SELECT * FROM categoriabebida INNER JOIN bebida ON categoriabebida.cbe_codigo=bebida.cbe_codigo WHERE  bebida.beb_menu=1 GROUP BY bebida.cbe_codigo ORDER BY cbe_nombre ASC";
$datoscategoriaproductosbcards = mysql_query($query_datoscategoriaproductosbcards, $conexion_restaurant) or die(mysql_error());
$row_datoscategoriaproductosbcards = mysql_fetch_assoc($datoscategoriaproductosbcards);
$totalRows_datoscategoriaproductosbcards = mysql_num_rows($datoscategoriaproductosbcards);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscategoriaproductosxcards = "SELECT * FROM categoriaplato INNER JOIN plato ON categoriaplato.cat_codigo=plato.cat_codigo WHERE  plato.pla_menu=1 GROUP BY plato.cat_codigo   ORDER BY cat_nombre ASC";
$datoscategoriaproductosxcards = mysql_query($query_datoscategoriaproductosxcards, $conexion_restaurant) or die(mysql_error());
$row_datoscategoriaproductosxcards = mysql_fetch_assoc($datoscategoriaproductosxcards);
$totalRows_datoscategoriaproductosxcards = mysql_num_rows($datoscategoriaproductosxcards);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscategoriaproductosbxcards = "SELECT * FROM categoriabebida INNER JOIN bebida ON categoriabebida.cbe_codigo=bebida.cbe_codigo WHERE  bebida.beb_menu=1 GROUP BY bebida.cbe_codigo ORDER BY cbe_nombre ASC";
$datoscategoriaproductosbxcards = mysql_query($query_datoscategoriaproductosbxcards, $conexion_restaurant) or die(mysql_error());
$row_datoscategoriaproductosbxcards = mysql_fetch_assoc($datoscategoriaproductosbxcards);
$totalRows_datoscategoriaproductosbxcards = mysql_num_rows($datoscategoriaproductosbxcards);
// TERMINAR MOSTRAR CATEGORIAS CARDS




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
//EMPIEZA CARRITO LISTA DE BEBIDAS

//EMPIEZA CARRITO LISTA DE BEBIDAS PARA OCULAT BOTONES
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritoN1 = sprintf("SELECT * FROM ordenproductomenu WHERE ordenproductomenu.beb_codigo != '' and  ordenproductomenu.opm_session_id='".$_SESSION['carrito_id']."'");
$datoscarritoN1 = mysql_query($query_datoscarritoN1, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoN1 = mysql_fetch_assoc($datoscarritoN1);
$totalRows_datoscarritoN1 = mysql_num_rows($datoscarritoN1);


 mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritoN2 = "SELECT * FROM ordenproductomenu WHERE ordenproductomenu.pla_codigo != '' and  ordenproductomenu.opm_session_id='".$_SESSION['carrito_id']."'";
$datoscarritoN2 = mysql_query($query_datoscarritoN2, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoN2 = mysql_fetch_assoc($datoscarritoN2);
$totalRows_datoscarritoN2 = mysql_num_rows($datoscarritoN2);
//EMPIEZA CARRITO LISTA DE BEBIDAS PARA OCULAT BOTONES

//EMPIEZA HORARIOS DELIVERY
 mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoshorarios = "SELECT * FROM horarios_restaurante where tipo_retiro= 0 ORDER BY id  DESC";
$datoshorarios = mysql_query($query_datoshorarios, $conexion_restaurant) or die(mysql_error());
$row_datoshorarios = mysql_fetch_assoc($datoshorarios);
$totalRows_datoshorarios = mysql_num_rows($datoshorarios);


$dias = [
    'Monday'    => 'LU',
    'Tuesday'   => 'MA',
    'Wednesday' => 'MI',
    'Thursday'  => 'JU',
    'Friday'    => 'VI',
    'Saturday'  => 'SA',
    'Sunday'    => 'DO'
];

$diaActual = $dias[date('l')];

 mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoshorariosdisp = "SELECT * FROM horarios_restaurante where tipo_retiro= 0 and abreviatura_dia='$diaActual' ORDER BY id  DESC";
$datoshorariosdisp = mysql_query($query_datoshorariosdisp, $conexion_restaurant) or die(mysql_error());
$row_datoshorariosdisp = mysql_fetch_assoc($datoshorariosdisp);
$totalRows_datoshorariosdisp = mysql_num_rows($datoshorariosdisp);



//VALIDA HORA ACTUAL

$dias2 = [ 
    'Monday'    => 'LU',
    'Tuesday'   => 'MA',
    'Wednesday' => 'MI',
    'Thursday'  => 'JU',
    'Friday'    => 'VI',
    'Saturday'  => 'SA',
    'Sunday'    => 'DO'
];

// Obtén el día actual
$diaActual2 = $dias2[date('l')];

// Obtén la hora actual en formato 24 horas (por ejemplo, '15:30')
$horaActual2 = date('H:i');

// Conéctate a la base de datos
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
// Consulta SQL con validación de hora
$query_datoshorariosdisp2 = "SELECT * FROM horarios_restaurante 
                            WHERE tipo_retiro = 0 AND estado=1
                            AND abreviatura_dia = '$diaActual2' 
                            AND '$horaActual2' BETWEEN hora_apertura AND hora_cierre 
                            ORDER BY id DESC";

// Ejecuta la consulta
$datoshorariosdisp2 = mysql_query($query_datoshorariosdisp2, $conexion_restaurant) or die(mysql_error());
$row_datoshorariosdisp2 = mysql_fetch_assoc($datoshorariosdisp2);
$totalRows_datoshorariosdisp2 = mysql_num_rows($datoshorariosdisp2);


//EMPIEZA HORARIOS DELIVERY


//EMPIEZA HORARIOS LOCAL
 mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoshorariosL = "SELECT * FROM horarios_restaurante where tipo_retiro= 1 ORDER BY id  DESC";
$datoshorariosL = mysql_query($query_datoshorariosL, $conexion_restaurant) or die(mysql_error());
$row_datoshorariosL = mysql_fetch_assoc($datoshorariosL);
$totalRows_datoshorariosL = mysql_num_rows($datoshorariosL);


$diasL = [
    'Monday'    => 'LU',
    'Tuesday'   => 'MA',
    'Wednesday' => 'MI',
    'Thursday'  => 'JU',
    'Friday'    => 'VI',
    'Saturday'  => 'SA',
    'Sunday'    => 'DO'
];

$diaActualL = $diasL[date('l')];

 mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoshorariosdispL = "SELECT * FROM horarios_restaurante where tipo_retiro= 1 and abreviatura_dia='$diaActualL' ORDER BY id  DESC";
$datoshorariosdispL = mysql_query($query_datoshorariosdispL, $conexion_restaurant) or die(mysql_error());
$row_datoshorariosdispL = mysql_fetch_assoc($datoshorariosdispL);
$totalRows_datoshorariosdispL = mysql_num_rows($datoshorariosdispL);



//VALIDA HORA ACTUAL

$dias2L = [ 
    'Monday'    => 'LU',
    'Tuesday'   => 'MA',
    'Wednesday' => 'MI',
    'Thursday'  => 'JU',
    'Friday'    => 'VI',
    'Saturday'  => 'SA',
    'Sunday'    => 'DO'
];

// Obtén el día actual
$diaActual2L = $dias2L[date('l')];

// Obtén la hora actual en formato 24 horas (por ejemplo, '15:30')
$horaActual2L = date('H:i');

// Conéctate a la base de datos
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
// Consulta SQL con validación de hora
$query_datoshorariosdisp2L = "SELECT * FROM horarios_restaurante 
                            WHERE tipo_retiro = 1 AND estado=1
                            AND abreviatura_dia = '$diaActual2L' 
                            AND '$horaActual2L' BETWEEN hora_apertura AND hora_cierre 
                            ORDER BY id DESC";

// Ejecuta la consulta
$datoshorariosdisp2L = mysql_query($query_datoshorariosdisp2L, $conexion_restaurant) or die(mysql_error());
$row_datoshorariosdisp2L = mysql_fetch_assoc($datoshorariosdisp2L);
$totalRows_datoshorariosdisp2L = mysql_num_rows($datoshorariosdisp2L);


//EMPIEZA HORARIOS LOCAL

  //VALIDAR SI EXISTEN CUPONES

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $query_listacupon = "SELECT * FROM cupon where flg_del=1 and cup_estado=1";
  $listacupon = mysql_query($query_listacupon, $conexion_restaurant) or die(mysql_error());
  $row_listacupon = mysql_fetch_assoc($listacupon);
  $totalRows_listacupon = mysql_num_rows($listacupon);
  //VALIDAR SI EXISTEN CUPONES

  //VALIDAR GET PARA QUE MUESTRE CUANDO EL CUPON NO ES VALIDO
  $editFormAction = $_SERVER['PHP_SELF'];
  if (isset($_SERVER['QUERY_STRING'])) {
    $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
  }
  //VALIDAR GET PARA QUE MUESTRE CUANDO EL CUPON NO ES VALIDO


// VALIDAR SI EXISTEN CUPONES

if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "formcupon")) {

  // Valor ingresado desde el formulario
  $cup_numcodigo = isset($_POST['cup_numcodigo']) ? $_POST['cup_numcodigo'] : '';

  // Obtener el día actual y la hora actual
  $diasCampos = [ 
      'Monday'    => 'cup_estadolunes',
      'Tuesday'   => 'cup_estadomartes',
      'Wednesday' => 'cup_estadomiercoles',
      'Thursday'  => 'cup_estadojueves',
      'Friday'    => 'cup_estadoviernes',
      'Saturday'  => 'cup_estadosabado',
      'Sunday'    => 'cup_estadodomingo'
  ];

  $diaActualCampo = $diasCampos[date('l')]; // Ej: cup_estadomartes
  $horaActual = date('H:i');

  // Consulta para buscar un cupón válido
  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $query = sprintf(
    "SELECT cup_codigo, cup_montominimo 
     FROM cupon 
     WHERE flg_del = 1 
       AND cup_estado = 1 
       AND cup_numcodigo = '%s' 
       AND STR_TO_DATE('%s', '%%H:%%i') BETWEEN STR_TO_DATE(cup_horaapertura, '%%H:%%i') AND STR_TO_DATE(cup_horacierre, '%%H:%%i')
       AND %s = 1",
    mysql_real_escape_string($cup_numcodigo),
    mysql_real_escape_string($horaActual),
    mysql_real_escape_string($diaActualCampo)
  );
  $result = mysql_query($query, $conexion_restaurant) or die(mysql_error());
  $row = mysql_fetch_assoc($result);
  $totalRows = mysql_num_rows($result);

  if ($totalRows > 0) {
    $cup_codigo = $row['cup_codigo'];
    $cup_montominimo = $row['cup_montominimo'];

    // Obtener el total de productos para esa sesión
    $query_total = sprintf(
      "SELECT SUM(opm_precio * opm_cantidad) AS total 
       FROM ordenproductomenu 
       WHERE opm_session_id = '%s'",
      mysql_real_escape_string($_SESSION['carrito_id'])
    );
    $result_total = mysql_query($query_total, $conexion_restaurant) or die(mysql_error());
    $row_total = mysql_fetch_assoc($result_total);
    $total_producto = $row_total['total'];

    // Validar contra el monto mínimo del cupón
    if ($total_producto >= $cup_montominimo) {
// Obtener el valor y tipo de descuento del cupón
$query_desc = sprintf(
  "SELECT cup_valor, cup_tipodescuento FROM cupon WHERE cup_codigo = %s",
  mysql_real_escape_string($cup_codigo)
);
$result_desc = mysql_query($query_desc, $conexion_restaurant) or die(mysql_error());
$row_desc = mysql_fetch_assoc($result_desc);

$cup_valor = floatval($row_desc['cup_valor']);
$cup_tipodescuento = intval($row_desc['cup_tipodescuento']);

// Calcular descuento aplicado según el tipo
if ($cup_tipodescuento === 0) {
    // Monto fijo
    $descuento_aplicado = $cup_valor;
} else {
    // Porcentaje
    $descuento_aplicado = $total_producto * ($cup_valor / 100);
}

// Validar que el total con descuento no sea negativo
if ($total_producto - $descuento_aplicado < 0) {
    header("Location: menu.php?cupon-negativo");
    exit;
}



      // ✅ Monto válido, aplicar cupón
      $updateSQL = sprintf(
        "UPDATE ordenproductomenu 
         SET cup_codigo = %s 
         WHERE opm_session_id = '%s'",
        GetSQLValueString($cup_codigo, "int"),
        mysql_real_escape_string($_SESSION['carrito_id'])
      );
      mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
      $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());

      header("Location: menu.php?cupon-ok");
      exit;
    } else {
      // ❌ Monto insuficiente
      header("Location: menu.php?cupon-fail");
      exit;
    }
  } else {
    // ❌ Cupón no válido o fuera de horario/día
    header("Location: menu.php?cupon-fail");
    exit;
  }
}
  //VALIDAR SI EXISTEN CUPONES

  //VALIDAR SI EL CARRITO TIENE CUPONES ACTIVOS APLICADOS
   mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscupon = "SELECT * FROM cupon INNER JOIN ordenproductomenu ON cupon.cup_codigo=ordenproductomenu.cup_codigo where cupon.flg_del = 1 AND cupon.cup_estado = 1 and  ordenproductomenu.opm_session_id='".$_SESSION['carrito_id']."'";
$datoscupon = mysql_query($query_datoscupon, $conexion_restaurant) or die(mysql_error());
$row_datoscupon = mysql_fetch_assoc($datoscupon);
$totalRows_datoscupon = mysql_num_rows($datoscupon);
 //VALIDAR SI EL CARRITO TIENE CUPONES ACTIVOS APLICADOS

  //VALIDAR SI EL CARRITO TIENE CUPONES ACTIVOS APLICADOS
   mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscuponTotal = "SELECT * FROM cupon where cupon.flg_del = 1 AND cupon.cup_estado = 1";
$datoscuponTotal = mysql_query($query_datoscuponTotal, $conexion_restaurant) or die(mysql_error());
$row_datoscuponTotal = mysql_fetch_assoc($datoscuponTotal);
$totalRows_datoscuponTotal = mysql_num_rows($datoscuponTotal);
 //VALIDAR SI EL CARRITO TIENE CUPONES ACTIVOS APLICADOS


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
 


<app-root ng-version="18.0.3">
   <router-outlet></router-outlet>
<?php
if ($row_datoscaja['var_estadomenuonline']==1) 
{
?>

   <app-main class="ng-star-inserted">
      <div class="menu-page ng-star-inserted">
         <app-header>
            <div class="header">
               <div class="background-image">
<?php if (isset($row_datoscaja["var_portadamenuonline"]) ) { ?>
                     <img alt="Background" src="imagenes/portadas/<?php echo $row_datoscaja['var_portadamenuonline']; ?>" class="ng-star-inserted">
                  <?php }
else{
?>
<?php }?>
               </div>

               <div class="logo">
               <?php if (isset($row_datoscaja["var_logomenuonline"]) ) { ?>
                  <div class="image-wrapper ng-star-inserted"><img alt="<?php if (isset($row_datoscaja["var_nombreonline"])) { ?><?php echo $row_datoscaja['var_nombreonline']; ?><?php } else{?><?php echo $row_datoscaja['var_nombre']; ?><?php }?>"  src="imagenes/logos/<?php echo $row_datoscaja['var_logomenuonline']; ?>"></div>
                  <?php }
else{
?>
<?php }?>
                  <!---->
                  <div>
                     <h1><?php if (isset($row_datoscaja["var_nombreonline"])) { ?><?php echo $row_datoscaja['var_nombreonline']; ?><?php } else{?><?php echo $row_datoscaja['var_nombre']; ?><?php }?></h1>
                     <button class="see-more" id="openModal" >Ver más</button>
                  </div>
               </div>
<?php if (isset($row_datoscaja["var_direcciondel"]) || isset($row_datoscaja["var_horario"])) { ?><div class="ng-star-inserted"><?php } else{?><?php }?>
<?php if (isset($row_datoscaja["var_direcciondel"]) ) { ?>
                  <p class="ng-star-inserted"><img src="imagenes/assets/img/icons/location.svg" alt="Dirección"><span><?php echo $row_datoscaja['var_direcciondel']; ?></span></p>
                                       <?php }
else{
?>   <?php }?>
                  <!---->
             <?php if (isset($row_datoscaja["var_horario"]) ) { ?>
                  <p class="ng-star-inserted"><img src="imagenes/assets/img/icons/time.svg" alt="Horario"><span><?php echo $row_datoscaja['var_horario']; ?></span></p>
                  <?php }
else{
?>   <?php }?>
                  <!---->
<?php if (isset($row_datoscaja["var_direcciondel"]) || isset($row_datoscaja["var_horario"])) { ?></div><?php } else{?><?php }?>
               <!---->

<?php if (isset($row_datoscaja["var_telefonodel"]) || isset($row_datoscaja["var_correodel"])) { ?><div class="ng-star-inserted"><?php } else{?><?php }?>
  <?php if (isset($row_datoscaja["var_telefonodel"]) ) { ?>
                  <p class="ng-star-inserted"><img src="imagenes/assets/img/icons/phone.svg" alt="Teléfono"><span><?php echo $row_datoscaja['var_telefonodel']; ?></span></p>
 <?php }
else{
?>   <?php }?>
                  <!---->
              <?php if (isset($row_datoscaja["var_correodel"]) ) { ?>
                  <p class="ng-star-inserted"><img src="imagenes/assets/img/icons/mail.svg" alt="Email"><span><?php echo $row_datoscaja['var_correodel']; ?></span></p>
                   <?php }
else{
?>   <?php }?>
                  <!---->
<?php if (isset($row_datoscaja["var_telefonodel"]) || isset($row_datoscaja["var_correodel"])) { ?></div><?php } else{?><?php }?>
               <!---->

  <?php if (isset($row_datoscaja["var_whatsapponline"]) || isset($row_datoscaja["var_facebookonline"]) || isset($row_datoscaja["var_instagramonline"])) { ?>
               <div class="social ng-star-inserted">
                  <h3>Nuestros canales de contacto</h3>
                  <div class="icons">
                   <?php if (isset($row_datoscaja["var_whatsapponline"]) ) { ?>
               

                     <a target="_blank" title="Escribir por WhatsApp" rel="noopener nofollow" href="https://api.whatsapp.com/send?phone=<?php echo $row_datoscaja['var_whatsapponline']; ?>" class="ng-star-inserted">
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
                      <?php }
else{
?>   <?php }?>
                     <!---->

             <?php if (isset($row_datoscaja["var_facebookonline"]) ) { ?>
                     <a title="Facebook" target="_blank" rel="noopener nofollow" href="https://www.facebook.com/<?php echo $row_datoscaja['var_facebookonline']; ?>/" class="ng-star-inserted">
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

                                  <?php }
else{
?>   <?php }?>
                     <!---->
                  <?php if (isset($row_datoscaja["var_instagramonline"]) ) { ?>
                     <a title="Instagram" target="_blank" rel="noopener nofollow" href="https://www.instagram.com/<?php echo $row_datoscaja['var_instagramonline']; ?>/?hl=es-la" class="ng-star-inserted">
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
                                  <?php }
else{
?>   <?php }?>
                     <!---->
                  </div>
               </div>
                                  <?php }
else{
?>   <?php }?>
               <!---->
            </div>

       <!--  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">   -->    
<app-header-menu>
<!-- <div class="p-component-overlay p-sidebar-mask p-component-overlay-enter ng-tns-c4029148367-0" style="z-index: 1101;"></div> -->
   <p-sidebar id="footerModal"  style="
    display: none;text-align: justify!important;
" position="bottom" styleclass="headerMenu" class="p-element ng-tns-c4029148367-0 ng-star-inserted">
      <div role="complementary" class="ng-trigger ng-trigger-panelState ng-tns-c4029148367-0 headerMenu p-sidebar p-sidebar-active p-sidebar-bottom ng-star-inserted" data-pc-name="sidebar" data-pc-section="root" style="z-index: 1102;">
         <div class="p-sidebar-header ng-tns-c4029148367-0 ng-star-inserted" data-pc-section="header" style="">
            <!---->
            <button id="closeModal" type="button" pripple="" class="p-ripple p-element p-sidebar-close p-sidebar-icon p-link ng-tns-c4029148367-0 ng-star-inserted" data-pc-section="closebutton" data-pc-group-section="iconcontainer">
               <timesicon class="p-element p-icon-wrapper ng-tns-c4029148367-0 ng-star-inserted" data-pc-section="closeicon">
                  <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg" class="p-icon p-sidebar-close-icon" aria-hidden="true">
                     <path d="M8.01186 7.00933L12.27 2.75116C12.341 2.68501 12.398 2.60524 12.4375 2.51661C12.4769 2.42798 12.4982 2.3323 12.4999 2.23529C12.5016 2.13827 12.4838 2.0419 12.4474 1.95194C12.4111 1.86197 12.357 1.78024 12.2884 1.71163C12.2198 1.64302 12.138 1.58893 12.0481 1.55259C11.9581 1.51625 11.8617 1.4984 11.7647 1.50011C11.6677 1.50182 11.572 1.52306 11.4834 1.56255C11.3948 1.60204 11.315 1.65898 11.2488 1.72997L6.99067 5.98814L2.7325 1.72997C2.59553 1.60234 2.41437 1.53286 2.22718 1.53616C2.03999 1.53946 1.8614 1.61529 1.72901 1.74767C1.59663 1.88006 1.5208 2.05865 1.5175 2.24584C1.5142 2.43303 1.58368 2.61419 1.71131 2.75116L5.96948 7.00933L1.71131 11.2675C1.576 11.403 1.5 11.5866 1.5 11.7781C1.5 11.9696 1.576 12.1532 1.71131 12.2887C1.84679 12.424 2.03043 12.5 2.2219 12.5C2.41338 12.5 2.59702 12.424 2.7325 12.2887L6.99067 8.03052L11.2488 12.2887C11.3843 12.424 11.568 12.5 11.7594 12.5C11.9509 12.5 12.1346 12.424 12.27 12.2887C12.4053 12.1532 12.4813 11.9696 12.4813 11.7781C12.4813 11.5866 12.4053 11.403 12.27 11.2675L8.01186 7.00933Z" fill="currentColor"></path>
                  </svg>
               </timesicon>
               <!----><!---->
            </button>
            <!---->
         </div>
         <div class="p-sidebar-content ng-tns-c4029148367-0 ng-star-inserted" data-pc-section="content" style="">
            <h2 class="ng-tns-c4029148367-0"><?php if (isset($row_datoscaja["var_nombreonline"])) { ?><?php echo $row_datoscaja['var_nombreonline']; ?><?php } else{?><?php echo $row_datoscaja['var_nombre']; ?><?php }?></h2>
            <div class="ng-tns-c4029148367-0 ng-star-inserted">
            <?php if (isset($row_datoscaja["var_direcciondel"]) ) { ?>
               <p class="ng-star-inserted"><img src="imagenes/assets/img/icons/location.svg" alt="Dirección"><span><?php echo $row_datoscaja['var_direcciondel']; ?></span></p>
                 <?php }
else{
?>   <?php }?>
               <!---->
                      <?php if (isset($row_datoscaja["var_horario"]) ) { ?>
               <p class="ng-star-inserted"><img src="imagenes/assets/img/icons/time.svg" alt="Horario"><span>Delivery de <?php echo $row_datoscaja['var_horario']; ?></span></p>
                                <?php }
else{
?>   <?php }?>
               <!---->
            </div>
            <!---->
            <div class="ng-tns-c4029148367-0 ng-star-inserted">
              <?php if (isset($row_datoscaja["var_telefonodel"]) ) { ?>
               <p class="ng-star-inserted"><img src="imagenes/assets/img/icons/phone.svg" alt="Teléfono"><span><?php echo $row_datoscaja['var_telefonodel']; ?></span></p>
                                               <?php }
else{
?>   <?php }?>
               <!---->
                 <?php if (isset($row_datoscaja["var_correodel"]) ) { ?>
               <p class="ng-star-inserted"><img src="imagenes/assets/img/icons/mail.svg" alt="Email"><span><?php echo $row_datoscaja['var_correodel']; ?></span></p>
                                                              <?php }
else{
?>   <?php }?>
               <!---->
            </div>
            <!---->
            <?php if (isset($row_datoscaja["var_whatsapponline"]) || isset($row_datoscaja["var_facebookonline"]) || isset($row_datoscaja["var_instagramonline"])) { ?>
            <div class="social ng-tns-c4029148367-0 ng-star-inserted">
               <h3>Nuestros canales de contacto</h3>
               <div class="icons">
             <?php if (isset($row_datoscaja["var_whatsapponline"]) ) { ?>
                  <a target="_blank" title="Escribir por WhatsApp" rel="noopener nofollow" href="https://api.whatsapp.com/send?phone=2914465466" class="ng-star-inserted">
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
                                      <?php }
else{
?>   <?php }?>
                  <!---->
               <?php if (isset($row_datoscaja["var_facebookonline"]) ) { ?>
                  <a title="Facebook" target="_blank" rel="noopener nofollow" href="https://www.facebook.com/jardinzensushi/" class="ng-star-inserted">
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

                                                <?php }
else{
?>   <?php }?>
                  <!---->

                      <?php if (isset($row_datoscaja["var_instagramonline"]) ) { ?>
                  <a title="Instagram" target="_blank" rel="noopener nofollow" href="https://www.instagram.com/jardinzensushi/?hl=es-la" class="ng-star-inserted">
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

                                                        <?php }
else{
?>   <?php }?>
                  <!---->
               </div>
            </div>
                                                                          <?php }
else{
?>   <?php }?>
            <!----><!---->
         </div>
         <!----><!----><!---->
      </div>
      <!---->
   </p-sidebar>
</app-header-menu>
         </app-header>
         <app-schedule>
            <div class="schedule ng-star-inserted">
               <div class="card">
                  <div class="buttons">
<button id="para" 
        onclick="setOrderType(0); changeColor('blue');"  
        class="btn ng-star-inserted <?php echo ($_SESSION['ord_mostrador'] == 0) ? 'active' : ''; ?>">
    Entrega a domicilio
</button>

<button id="para1" 
        onclick="setOrderType(1); changeColor1('red');" 
        class="btn ng-star-inserted <?php echo ($_SESSION['ord_mostrador'] == 1) ? 'active' : ''; ?>">
    Para retirar
</button>
                  </div>
<app-schedule-order class="ng-star-inserted">
  <div class="schedule-order">
    <div class="type">
      <label for="schedule">Horario de entrega:</label>
      <select id="schedule" onchange="toggleDateTime(this.value);" class="ng-valid ng-touched ng-dirty">
        <option value="inmediate" <?php echo empty($_SESSION['ord_fechaprogramaonline']) ? 'selected' : ''; ?>>Lo antes posible</option>
        <option value="schedule"  <?php echo !empty($_SESSION['ord_fechaprogramaonline']) ? 'selected' : ''; ?>>Programar pedido</option>
      </select>
    </div>

    <div class="date" id="dateTimeSection" >
      <div>
        <select id="day" class="ng-valid ng-dirty ng-touched">
         <!-- <option disabled selected value="">Elegir día</option>-->
        </select>
      </div>
      <div>
        <select id="time" class="ng-valid ng-dirty ng-touched">
          <option value="" disabled selected>Elegir hora</option>
        </select>
      </div>
    </div>
  </div>
</app-schedule-order>







                  <!---->
                   <!-- inicia delivery-->
                  <div class="detaildelivery" <?php echo ($_SESSION['ord_mostrador'] == 1) ? 'style="display: none;"' : ''; ?>>
                  <div class="detail">
                     <div>
   <?php if ($totalRows_datoshorariosdisp > 0) { // Show if recordset not empty ?>  
       <?php if ($totalRows_datoshorariosdisp2 > 0) { // Show if recordset not empty ?>  
                        <span class="badge badge--<?php if (
    !empty($row_datoshorariosdisp2['hora_apertura']) &&
    !empty($row_datoshorariosdisp2['hora_cierre']) &&
    $row_datoshorariosdisp2['estado'] == 1
) { ?>success<?php } else{ ?>danger<?php }?> ng-star-inserted"><?php if (
    !empty($row_datoshorariosdisp2['hora_apertura']) &&
    !empty($row_datoshorariosdisp2['hora_cierre']) &&
    $row_datoshorariosdisp2['estado'] == 1
) { ?>Disponible<?php } else{ ?>No disponible<?php }?></span>
<?php } else{ ?><span class="badge badge--danger ng-star-inserted">No disponible</span><?php }?>
                     </div>
                     <div class="day-schedule ng-star-inserted">
                        <div class="day-schedule__times">
                           <!---->
                           <div class="item ng-star-inserted"><img src="imagenes/assets/img/icons/clock.svg" alt="Horario"><span><?php if ($totalRows_datoshorariosdisp > 0) { // Show if recordset not empty ?> <?php if (
    !empty($row_datoshorariosdisp['hora_apertura']) &&
    !empty($row_datoshorariosdisp['hora_cierre']) &&
    $row_datoshorariosdisp['estado'] == 1
) { ?><?php echo date('H:i', strtotime($row_datoshorariosdisp['hora_apertura'])); ?> a <?php echo date('H:i', strtotime($row_datoshorariosdisp['hora_cierre'])); ?><?php } else{ ?>Cerrado<?php }?></span><?php } else{ ?>Cerrado<?php }?><span class="closed" style="display:none"><?php if ($totalRows_datoshorariosdisp2 > 0) { // Show if recordset not empty ?> <?php if (
    !empty($row_datoshorariosdisp2['hora_apertura']) &&
    !empty($row_datoshorariosdisp2['hora_cierre']) &&
    $row_datoshorariosdisp2['estado'] == 1
) { ?><?php echo date('H:i', strtotime($row_datoshorariosdisp2['hora_apertura'])); ?> a <?php echo date('H:i', strtotime($row_datoshorariosdisp2['hora_cierre'])); ?><?php } else{ ?>Cerrado<?php }?></span><?php } else{ ?>Cerrado<?php }?></div>
                           <!----><!----><!----><!----><!---->
                        </div>
                        <img src="imagenes/assets/img/icons/caret-down.svg" class="caret" alt="Mostrar horarios">
                     </div>
                     <!---->
                  </div>
 <?php } else{ ?><?php }?>
                  <div class="opening-hours">
                     <ul>
 <?php do  { ?>
   <?php if ($totalRows_datoshorarios > 0) { // Show if recordset not empty ?>   
   
                        <li class="ng-star-inserted">
                           <span class="day"><?php echo $row_datoshorarios['abreviatura_dia']; ?></span><!---->
<?php if (
    !empty($row_datoshorarios['hora_apertura']) &&
    !empty($row_datoshorarios['hora_cierre']) &&
    $row_datoshorarios['estado'] == 1
) { ?>
                           <img src="imagenes/assets/img/icons/clock.svg" alt="Horario" class="ng-star-inserted"><span class="ng-star-inserted"><?php echo date('H:i', strtotime($row_datoshorarios['hora_apertura'])); ?> a <?php echo date('H:i', strtotime($row_datoshorarios['hora_cierre'])); ?></span><!----><!----><!----><!----><!---->
                        </li>
<?php } else { ?>
    <span class="ng-star-inserted">Cerrado</span>
<?php } ?>  


<?php } else{ ?><?php }?><?php } while ($row_datoshorarios = mysql_fetch_assoc($datoshorarios)); ?>                     
                        <!---->
                     </ul>
                  </div>
 </div>
   <!-- Termina delivery-->
 <!-- inicia reito local-->
                  <div class="detailretiro" <?php echo ($_SESSION['ord_mostrador'] == 0) ? 'style="display: none;"' : ''; ?>>
                  <div class="detail">
                     <div>
   <?php if ($totalRows_datoshorariosdispL > 0) { // Show if recordset not empty ?>  
       <?php if ($totalRows_datoshorariosdisp2L > 0) { // Show if recordset not empty ?>  
                        <span class="badge badge--<?php if (
    !empty($row_datoshorariosdisp2L['hora_apertura']) &&
    !empty($row_datoshorariosdisp2L['hora_cierre']) &&
    $row_datoshorariosdisp2L['estado'] == 1
) { ?>success<?php } else{ ?>danger<?php }?> ng-star-inserted"><?php if (
    !empty($row_datoshorariosdisp2L['hora_apertura']) &&
    !empty($row_datoshorariosdisp2L['hora_cierre']) &&
    $row_datoshorariosdisp2L['estado'] == 1 
) { ?>Disponible<?php } else{ ?>No disponible<?php }?></span>
<?php } else{ ?><span class="badge badge--danger ng-star-inserted">No disponible</span><?php }?>
                     </div>
                     <div class="day-schedule ng-star-inserted">
                        <div class="day-schedule__times">
                           <!---->
                           <div class="item ng-star-inserted"><img src="imagenes/assets/img/icons/clock.svg" alt="Horario"><span><?php if ($totalRows_datoshorariosdispL > 0) { // Show if recordset not empty ?> <?php if (
    !empty($row_datoshorariosdispL['hora_apertura']) &&
    !empty($row_datoshorariosdispL['hora_cierre']) &&
    $row_datoshorariosdispL['estado'] == 1
) { ?><?php echo date('H:i', strtotime($row_datoshorariosdispL['hora_apertura'])); ?> a <?php echo date('H:i', strtotime($row_datoshorariosdispL['hora_cierre'])); ?><?php } else{ ?>Cerrado<?php }?></span><?php } else{ ?>Cerrado<?php }?><span class="closed" style="display:none"><?php if ($totalRows_datoshorariosdisp2L > 0) { // Show if recordset not empty ?> <?php if (
    !empty($row_datoshorariosdisp2L['hora_apertura']) &&
    !empty($row_datoshorariosdisp2L['hora_cierre']) &&
    $row_datoshorariosdisp2L['estado'] == 1
) { ?><?php echo date('H:i', strtotime($row_datoshorariosdisp2L['hora_apertura'])); ?> a <?php echo date('H:i', strtotime($row_datoshorariosdisp2L['hora_cierre'])); ?><?php } else{ ?>Cerrado<?php }?></span><?php } else{ ?>Cerrado<?php }?></div>
                           <!----><!----><!----><!----><!---->
                        </div>
                        <img src="imagenes/assets/img/icons/caret-down.svg" class="caret" alt="Mostrar horarios">
                     </div>
                     <!---->
                  </div>
 <?php } else{ ?><?php }?>
                  <div class="opening-hours">
                     <ul>
 <?php do  { ?>
   <?php if ($totalRows_datoshorariosL > 0) { // Show if recordset not empty ?>   
   
                        <li class="ng-star-inserted">
                           <span class="day"><?php echo $row_datoshorariosL['abreviatura_dia']; ?></span><!---->
<?php if (
    !empty($row_datoshorariosL['hora_apertura']) &&
    !empty($row_datoshorariosL['hora_cierre']) &&
    $row_datoshorariosL['estado'] == 1
) { ?>
                           <img src="imagenes/assets/img/icons/clock.svg" alt="Horario" class="ng-star-inserted"><span class="ng-star-inserted"><?php echo date('H:i', strtotime($row_datoshorariosL['hora_apertura'])); ?> a <?php echo date('H:i', strtotime($row_datoshorariosL['hora_cierre'])); ?></span><!----><!----><!----><!----><!---->
                        </li>
<?php } else { ?>
    <span class="ng-star-inserted">Cerrado</span>
<?php } ?>  


<?php } else{ ?><?php }?><?php } while ($row_datoshorariosL = mysql_fetch_assoc($datoshorariosL)); ?>                     
                        <!---->
                     </ul>
                  </div>
 </div>
   <!-- Termina retiro local-->
               </div>
            </div>
            <!---->
         </app-schedule>
         <div class="content">
            <div class="content__view" id="agrega-registros-cliente">
               <router-outlet></router-outlet>
               <app-menu class="ng-star-inserted">
                  <app-search-bar>
                     <div class="search-bar">
                        <input type="text"  id="<?php 
  if ($row_datoscaja['var_listarproductosmenuonline']==0)
  echo "bs-prodscardssearch"; 
else 
  echo "bs-prodscardssearch"; ?>"  autocomplete="off" appautofocus="" placeholder="Buscar productos por nombre" class="ng-pristine ng-valid ng-touched" oninput="toggleClearButton()"><button class="btn btn--clear ng-star-inserted clear-btn" id="clearButton" onclick="clearInput()" style="display:none"><img src="imagenes/assets/img/icons/times.svg" alt="Limpiar búsqueda"></button>
                     </div>
                  </app-search-bar>


                  <app-product-categories class="carousel-container">
                     <div class="product-categories" >
                        <!-- <button class="navigation-btn navigation-btn--left ng-star-inserted disabled" id="prevBtn"><img src="imagenes/assets/img/icons/chevron-left.svg" alt="Navegar a la izquierda"  disabled></button> -->
               <button class="btn-nav navigation-btn--left ng-star-inserted " id="prevBtn" >&#10094;</button>
                        <!---->
                                    <div class="categories-wrapper" id="categoryWrapper"> 
                                             <div class="categories" id="categoryContainer">
                        <div class="product-categories__items" >

  <?php do  { ?>
   <?php if ($totalRows_datoscategoriaproductos > 0) { // Show if recordset not empty ?>
                           <div class="item ng-star-inserted" onclick="scrollToSection('<?php echo $row_datoscategoriaproductos['cat_codigo']; ?>-<?php echo $row_datoscategoriaproductos['cat_nombre']; ?>')">
                              <div class="icon">
                                 <app-appearance-icon>
                                    <div>
                                    <?php if (isset($row_datoscategoriaproductos["imo_codigo"]) ) { ?>
                                  <?php echo ObtenertextoOnlineSVG2($row_datoscategoriaproductos["imo_codigo"]); ?>
                                                                                      <?php }
else{
?>  
     <svg width="92px" height="92px" viewBox="0 0 92 92" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                          <title></title>
                                          <defs>
                                             <path d="M0,37 C0,57.434 16.566,74 37,74 L37,74 C57.435,74 74,57.434 74,37 L74,37 C74,16.565 57.435,0 37,0 L37,0 C16.566,0 0,16.565 0,37 L0,37 Z" id="path-1"></path>
                                          </defs>
                                          <g id="Artboard" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                             <g id="bebidas_vinos" transform="translate(-7.000000, -7.000000)">
                                                <g id="colorScheme" transform="translate(34.000000, 32.000000)" fill="#E9522F">
                                                   <path d="M33.8320192,2.22712934 C33.5278631,1.92429022 33.1223217,1.92429022 32.919551,2.22712934 L26.2281171,8.88958991 C25.923961,9.19242902 25.923961,9.59621451 26.2281171,9.79810726 C26.3295024,9.89905363 26.5322732,10 26.7350439,10 C26.8364292,10 27.0392,9.89905363 27.2419707,9.79810726 L33.9334046,3.13564669 C34.03479,2.93375394 34.03479,2.52996845 33.8320192,2.22712934" id="Fill-1"></path>
                                                   <path d="M35.7625236,4.22429907 C35.4649189,3.92523364 35.0681126,3.92523364 34.8697094,4.22429907 L28.2232036,10.9034268 C27.9255988,11.2024922 27.9255988,11.6012461 28.2232036,11.8006231 C28.3224051,11.9003115 28.5208083,12 28.7192115,12 C28.818413,12 29.0168162,11.9003115 29.2152194,11.8006231 L35.8617252,5.12149533 C36.0601284,4.92211838 36.0601284,4.52336449 35.7625236,4.22429907" id="Fill-3"></path>
                                                   <path d="M28.9535741,16.0175285 L37.761238,7.18317266 C38.0795873,6.86765995 38.0795873,6.44697634 37.761238,6.23663453 C37.4428887,5.92112182 37.018423,5.92112182 36.8061901,6.23663453 L27.9985262,15.0709904 C26.9373618,16.1226994 25.2394989,16.4382121 23.8599853,15.8071867 C23.541636,15.7020158 23.2232867,15.7020158 23.0110538,15.9123576 L20.0397937,19.2778265 L7.0935888,33.8965819 L6.98747237,34.0017528 C6.1385409,34.8431201 4.75902727,34.8431201 3.9100958,34.0017528 C3.48563007,33.5810692 3.2733972,33.0552147 3.2733972,32.4241893 C3.2733972,31.7931639 3.48563007,31.2673094 3.9100958,30.8466258 L4.01621223,30.7414549 L12.1871776,23.5898335 C12.5055269,23.3794917 12.5055269,22.9588081 12.293294,22.6432954 C12.0810612,22.3277826 11.6565954,22.3277826 11.3382461,22.5381245 L3.2733972,29.6897458 C3.16728077,29.7949167 3.16728077,29.7949167 3.06116433,29.9000876 C2.42446573,30.5311131 2,31.4776512 2,32.4241893 C2,33.3707274 2.3183493,34.2120947 3.06116433,34.948291 C3.69786293,35.6844873 4.65291083,36 5.60795873,36 C6.4568902,36 7.4119381,35.6844873 8.15475313,34.948291 C8.26086957,34.8431201 8.26086957,34.8431201 8.366986,34.7379492 L18.2358143,23.6950044 L28.1046426,34.7379492 L28.3168755,34.948291 C28.9535741,35.6844873 29.908622,36 30.8636699,36 C31.7126013,36 32.6676492,35.6844873 33.4104643,34.948291 C34.7899779,33.5810692 34.7899779,31.2673094 33.4104643,29.9000876 L33.1982314,29.6897458 L21.6315402,19.5933392 L23.8599853,17.0692375 C25.5578482,17.9106047 27.5740604,17.3847502 28.9535741,16.0175285 L28.9535741,16.0175285 Z M32.2431835,30.8466258 L32.2431835,30.8466258 C32.3492999,30.9517967 32.3492999,30.9517967 32.2431835,30.8466258 C33.1982314,31.7931639 33.1982314,33.1603856 32.3492999,34.0017528 C31.5003685,34.8431201 30.1208548,34.8431201 29.2719234,34.0017528 L29.1658069,33.8965819 L19.1908622,22.6432954 L20.8887251,20.7502191 L32.2431835,30.8466258 Z" id="Fill-5"></path>
                                                   <path d="M31.8736419,0.241997439 C31.5567305,-0.0806658131 31.1341819,-0.0806658131 30.9229077,0.241997439 L22.1550255,9.2765685 C20.7817428,10.6747759 20.3591942,12.8258643 20.993017,14.546735 L18.2464515,17.0204866 L15.6055232,14.6542894 C16.8731688,11.9654289 16.4506202,8.73879641 14.3378775,6.48015365 C12.2251348,4.3290653 9.68984362,2.71574904 7.36582666,2.17797695 C4.93617256,1.53265045 2.82342987,1.96286812 1.45014712,3.36107554 C0.0768643668,4.75928297 -0.345684172,6.91037132 0.288138636,9.38412292 C0.921961444,11.7503201 2.29524419,14.3316261 4.40798689,16.4827145 C6.52072958,18.6338028 9.79548075,19.1715749 12.330772,17.7733675 L14.8660632,20.7848912 C14.8660632,20.7848912 14.9717003,21 15.2886118,21 C15.6055232,21 15.8167974,20.8924456 15.8167974,20.8924456 L21.8381141,15.4071703 C22.0493884,15.1920615 22.1550255,14.8693982 21.9437512,14.546735 C21.3099284,13.1485275 21.6268398,11.4276569 22.6832112,10.3521127 L31.4510933,1.31754161 C32.0849162,0.887323944 32.0849162,0.457106274 31.8736419,0.241997439 L31.8736419,0.241997439 Z M15.7111603,19.2791293 L13.1758691,16.4827145 C12.9645948,16.2676056 12.5420463,16.1600512 12.330772,16.3751601 C10.1123922,17.7733675 7.36582666,17.4507042 5.56999537,15.5147247 C3.56288981,13.4711908 2.29524419,11.3201024 1.66142139,9.06145967 C1.13323571,7.01792574 1.45014712,5.40460948 2.50651846,4.3290653 C3.56288981,3.25352113 5.14744683,3.03841229 7.15455239,3.46862996 C9.26729508,4.00640205 11.4856749,5.40460948 13.4927805,7.44814341 C15.2886118,9.2765685 15.6055232,12.1805378 14.3378775,14.4391805 C14.2322404,14.7618438 14.2322404,15.084507 14.4435147,15.2996159 L17.4013544,17.8809219 L15.7111603,19.2791293 Z" id="Fill-7"></path>
                                                </g>
                                             </g>
                                          </g>
                                       </svg>
 <?php }?>
                                    </div>
                                 </app-appearance-icon>
                              </div>
                              <p><?php echo $row_datoscategoriaproductos['cat_nombre']; ?></p>
                           </div>

<?php } else{ ?><?php }?><?php } while ($row_datoscategoriaproductos = mysql_fetch_assoc($datoscategoriaproductos)); ?>


                                        <?php do  { ?>
   <?php if ($totalRows_datoscategoriaproductosb > 0) { // Show if recordset not empty ?>
                           <div class="item ng-star-inserted" onclick="scrollToSection('<?php echo $row_datoscategoriaproductosb['cbe_codigo']; ?>-<?php echo $row_datoscategoriaproductosb['cbe_nombre']; ?>')">
                              <div class="icon">
                                 <app-appearance-icon>
                                    <div>
                 <?php if (isset($row_datoscategoriaproductosb["imo_codigo"]) ) { ?>
                                  <?php echo ObtenertextoOnlineSVG2($row_datoscategoriaproductosb["imo_codigo"]); ?>
                                                                                      <?php }
else{
?>  
                                           <svg width="92px" height="92px" viewBox="0 0 92 92" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                          <title></title>
                                          <defs>
                                             <path d="M0,37 C0,57.434 16.566,74 37,74 L37,74 C57.435,74 74,57.434 74,37 L74,37 C74,16.565 57.435,0 37,0 L37,0 C16.566,0 0,16.565 0,37 L0,37 Z" id="path-1"></path>
                                          </defs>
                                          <g id="Artboard" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                             <g id="bebidas_vinos" transform="translate(-7.000000, -7.000000)">
                                                <g id="colorScheme" transform="translate(34.000000, 32.000000)" fill="#E9522F">
                                                   <path d="M33.8320192,2.22712934 C33.5278631,1.92429022 33.1223217,1.92429022 32.919551,2.22712934 L26.2281171,8.88958991 C25.923961,9.19242902 25.923961,9.59621451 26.2281171,9.79810726 C26.3295024,9.89905363 26.5322732,10 26.7350439,10 C26.8364292,10 27.0392,9.89905363 27.2419707,9.79810726 L33.9334046,3.13564669 C34.03479,2.93375394 34.03479,2.52996845 33.8320192,2.22712934" id="Fill-1"></path>
                                                   <path d="M35.7625236,4.22429907 C35.4649189,3.92523364 35.0681126,3.92523364 34.8697094,4.22429907 L28.2232036,10.9034268 C27.9255988,11.2024922 27.9255988,11.6012461 28.2232036,11.8006231 C28.3224051,11.9003115 28.5208083,12 28.7192115,12 C28.818413,12 29.0168162,11.9003115 29.2152194,11.8006231 L35.8617252,5.12149533 C36.0601284,4.92211838 36.0601284,4.52336449 35.7625236,4.22429907" id="Fill-3"></path>
                                                   <path d="M28.9535741,16.0175285 L37.761238,7.18317266 C38.0795873,6.86765995 38.0795873,6.44697634 37.761238,6.23663453 C37.4428887,5.92112182 37.018423,5.92112182 36.8061901,6.23663453 L27.9985262,15.0709904 C26.9373618,16.1226994 25.2394989,16.4382121 23.8599853,15.8071867 C23.541636,15.7020158 23.2232867,15.7020158 23.0110538,15.9123576 L20.0397937,19.2778265 L7.0935888,33.8965819 L6.98747237,34.0017528 C6.1385409,34.8431201 4.75902727,34.8431201 3.9100958,34.0017528 C3.48563007,33.5810692 3.2733972,33.0552147 3.2733972,32.4241893 C3.2733972,31.7931639 3.48563007,31.2673094 3.9100958,30.8466258 L4.01621223,30.7414549 L12.1871776,23.5898335 C12.5055269,23.3794917 12.5055269,22.9588081 12.293294,22.6432954 C12.0810612,22.3277826 11.6565954,22.3277826 11.3382461,22.5381245 L3.2733972,29.6897458 C3.16728077,29.7949167 3.16728077,29.7949167 3.06116433,29.9000876 C2.42446573,30.5311131 2,31.4776512 2,32.4241893 C2,33.3707274 2.3183493,34.2120947 3.06116433,34.948291 C3.69786293,35.6844873 4.65291083,36 5.60795873,36 C6.4568902,36 7.4119381,35.6844873 8.15475313,34.948291 C8.26086957,34.8431201 8.26086957,34.8431201 8.366986,34.7379492 L18.2358143,23.6950044 L28.1046426,34.7379492 L28.3168755,34.948291 C28.9535741,35.6844873 29.908622,36 30.8636699,36 C31.7126013,36 32.6676492,35.6844873 33.4104643,34.948291 C34.7899779,33.5810692 34.7899779,31.2673094 33.4104643,29.9000876 L33.1982314,29.6897458 L21.6315402,19.5933392 L23.8599853,17.0692375 C25.5578482,17.9106047 27.5740604,17.3847502 28.9535741,16.0175285 L28.9535741,16.0175285 Z M32.2431835,30.8466258 L32.2431835,30.8466258 C32.3492999,30.9517967 32.3492999,30.9517967 32.2431835,30.8466258 C33.1982314,31.7931639 33.1982314,33.1603856 32.3492999,34.0017528 C31.5003685,34.8431201 30.1208548,34.8431201 29.2719234,34.0017528 L29.1658069,33.8965819 L19.1908622,22.6432954 L20.8887251,20.7502191 L32.2431835,30.8466258 Z" id="Fill-5"></path>
                                                   <path d="M31.8736419,0.241997439 C31.5567305,-0.0806658131 31.1341819,-0.0806658131 30.9229077,0.241997439 L22.1550255,9.2765685 C20.7817428,10.6747759 20.3591942,12.8258643 20.993017,14.546735 L18.2464515,17.0204866 L15.6055232,14.6542894 C16.8731688,11.9654289 16.4506202,8.73879641 14.3378775,6.48015365 C12.2251348,4.3290653 9.68984362,2.71574904 7.36582666,2.17797695 C4.93617256,1.53265045 2.82342987,1.96286812 1.45014712,3.36107554 C0.0768643668,4.75928297 -0.345684172,6.91037132 0.288138636,9.38412292 C0.921961444,11.7503201 2.29524419,14.3316261 4.40798689,16.4827145 C6.52072958,18.6338028 9.79548075,19.1715749 12.330772,17.7733675 L14.8660632,20.7848912 C14.8660632,20.7848912 14.9717003,21 15.2886118,21 C15.6055232,21 15.8167974,20.8924456 15.8167974,20.8924456 L21.8381141,15.4071703 C22.0493884,15.1920615 22.1550255,14.8693982 21.9437512,14.546735 C21.3099284,13.1485275 21.6268398,11.4276569 22.6832112,10.3521127 L31.4510933,1.31754161 C32.0849162,0.887323944 32.0849162,0.457106274 31.8736419,0.241997439 L31.8736419,0.241997439 Z M15.7111603,19.2791293 L13.1758691,16.4827145 C12.9645948,16.2676056 12.5420463,16.1600512 12.330772,16.3751601 C10.1123922,17.7733675 7.36582666,17.4507042 5.56999537,15.5147247 C3.56288981,13.4711908 2.29524419,11.3201024 1.66142139,9.06145967 C1.13323571,7.01792574 1.45014712,5.40460948 2.50651846,4.3290653 C3.56288981,3.25352113 5.14744683,3.03841229 7.15455239,3.46862996 C9.26729508,4.00640205 11.4856749,5.40460948 13.4927805,7.44814341 C15.2886118,9.2765685 15.6055232,12.1805378 14.3378775,14.4391805 C14.2322404,14.7618438 14.2322404,15.084507 14.4435147,15.2996159 L17.4013544,17.8809219 L15.7111603,19.2791293 Z" id="Fill-7"></path>
                                                </g>
                                             </g>
                                          </g>
                                       </svg>
                                        <?php }?>
                                    </div>
                                 </app-appearance-icon>
                              </div>
                              <p><?php echo $row_datoscategoriaproductosb['cbe_nombre']; ?></p>
                           </div>
<?php } else{ ?><?php }?><?php } while ($row_datoscategoriaproductosb = mysql_fetch_assoc($datoscategoriaproductosb)); ?>
                           <!----><!----><!----><!---->
                           <!---->
                        </div>
                             </div>
                               </div>
                  <!--       <button class="navigation-btn navigation-btn--right ng-star-inserted" id="nextBtn"><img src="imagenes/assets/img/icons/chevron-right.svg" alt="Navegar a la derecha" ></button> -->
                            <button class="btn-nav  navigation-btn--right ng-star-inserted" id="nextBtn">&#10095;</button>
                     </div>
                  </app-product-categories>
                  <app-products  id="agrega-registros">
<!--  ESTO ES LISTA DE PRODUCTOS PLATOS LIST CARDS-->

                     <div class="products ng-star-inserted ">
                   <!--      <div class="no-products">
                           <img src="imagenes/assets/img/icons/not-found.svg" alt="No encontramos ningún producto">
                           <p>No encontramos ningún producto</p>
                        </div>
 -->        
                                                <?php do  { ?>
   <?php if ($totalRows_datoscategoriaproductosxcards > 0) { // Show if recordset not empty ?>   
                        <h3 id="<?php echo $row_datoscategoriaproductosxcards['cat_codigo']; ?>-<?php echo $row_datoscategoriaproductosxcards['cat_nombre']; ?>" class="ng-star-inserted"><?php echo $row_datoscategoriaproductosxcards['cat_nombre']; ?></h3>
                        <!----><!----><!----><!----><!---->


                        <div class="items ng-star-inserted" >
         
                          <!---->
                           <?php
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosplatoseleccards = "SELECT * FROM plato where pla_estado=1 and pla_menu=1 and cat_codigo='".$row_datoscategoriaproductosxcards['cat_codigo']."'  ORDER BY pla_nombre ASC";
$datosplatoseleccards = mysql_query($query_datosplatoseleccards, $conexion_restaurant) or die(mysql_error());
$row_datosplatoseleccards = mysql_fetch_assoc($datosplatoseleccards);
$totalRows_datosplatoseleccards = mysql_num_rows($datosplatoseleccards);
                            do  { ?>
   <?php if ($totalRows_datosplatoseleccards > 0) { // Show if recordset not empty ?>
                           <div class="product ng-star-inserted" onclick="verDetalle2(/<?php echo $row_datosplatoseleccards['pla_codigo']; ?>/)" >
                              <div>
                                 <span class="badge badge--noStock">Sin Stock</span>
                                 <h4><?php echo $row_datosplatoseleccards['pla_nombre']; ?></h4>
                                 <p><?php echo $row_datosplatoseleccards['pla_descripcion']; ?></p>
                                 <app-product-price>
                                    <div class="product-price">
                                       <span class="ng-star-inserted"><?php echo $row_datoscaja['var_moneda']; ?>&nbsp;<?php echo number_format($row_datosplatoseleccards['pla_precio'], 2, ',', '.'); ?></span><!----><!----><!---->
                                    </div>
                                 </app-product-price>
                              </div>

<?php if (isset ($row_datosplatoseleccards['pla_imagen']) && ($row_datosplatoseleccards['pla_imagen']!="") && $row_datoscaja['var_listarproductosmenuonline']==1)
{   ?>

<img src="imagenes/platos/<?php echo $row_datosplatoseleccards['pla_imagen']; ?>" alt="<?php echo $row_datosplatoseleccards['pla_nombre']; ?>" class="ng-star-inserted"><!---->
  <?php
  }
  else if ((isset ($row_datosplatoseleccards['ico_codigo'])) && ($row_datosplatoseleccards['ico_codigo']!=""))
 { ?>
<img src="imagenes/assets/img/icons/product-default.svg" alt="<?php echo $row_datosplatoseleccards['pla_nombre']; ?>" class="ng-star-inserted"><!---->

          <?php
  }
  else 
 { ?>
<img src="imagenes/assets/img/icons/product-default.svg" alt="<?php echo $row_datosplatoseleccards['pla_nombre']; ?>" class="ng-star-inserted">
 <?php }?>


                   </div>
<?php } else{ ?><?php }?><?php } while ($row_datosplatoseleccards = mysql_fetch_assoc($datosplatoseleccards)); ?>

             </div>

<?php } else{ ?><?php }?><?php } while ($row_datoscategoriaproductosxcards = mysql_fetch_assoc($datoscategoriaproductosxcards)); ?>
<!--  ESTO ES LISTA DE PRODUCTOS PLATOS LIST CARDS-->   
 
<!--  ESTO ES LISTA DE PRODUCTOS BEBIDAS LIST CARDS-->                    
                        <!----><!----><!----><!----><!----><!----><!---->

                                                        <?php do  { ?>
   <?php if ($totalRows_datoscategoriaproductosbxcards > 0) { // Show if recordset not empty ?>
                        <h3 id="<?php echo $row_datoscategoriaproductosbxcards['cbe_codigo']; ?>-<?php echo $row_datoscategoriaproductosbxcards['cbe_nombre']; ?>" class="ng-star-inserted"><?php echo $row_datoscategoriaproductosbxcards['cbe_nombre']; ?></h3>
                        <!----><!----><!----><!----><!----><!----><!----><!----><!---->
                        <div class="items ng-star-inserted">
<?php 

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosplatoselecbcards = "SELECT * FROM bebida where beb_estado=1 and beb_menu=1  and cbe_codigo='".$row_datoscategoriaproductosbxcards['cbe_codigo']."' ORDER BY beb_nombre ASC";
$datosplatoselecbcards = mysql_query($query_datosplatoselecbcards, $conexion_restaurant) or die(mysql_error());
$row_datosplatoselecbcards = mysql_fetch_assoc($datosplatoselecbcards);
$totalRows_datosplatoselecbcards = mysql_num_rows($datosplatoselecbcards);
 do  { ?>
   <?php if ($totalRows_datosplatoselecbcards > 0) { // Show if recordset not empty ?>

                           <div class="product ng-star-inserted"  onclick="verDetalle(/<?php echo $row_datosplatoselecbcards['beb_codigo']; ?>/)">
                              <div>
                                 <span class="badge badge--noStock">Sin Stock</span>
                                 <h4><?php echo $row_datosplatoselecbcards['beb_nombre']; ?></h4>
                                 <p><?php echo $row_datosplatoselecbcards['beb_descripcion']; ?></p>
                                 <app-product-price>
                                    <div class="product-price">
                                       <span class="ng-star-inserted"><?php echo $row_datoscaja['var_moneda']; ?>&nbsp;<?php echo number_format($row_datosplatoselecbcards['beb_precio'], 2, ',', '.'); ?></span><!----><!----><!---->
                                    </div>
                                 </app-product-price>
                              </div>

<?php if (isset ($row_datosplatoselecbcards['beb_imagen']) && ($row_datosplatoselecbcards['beb_imagen']!="") && $row_datoscaja['var_listarproductosmenuonline']==1)
{   ?>

<img src="imagenes/bebidas/<?php echo $row_datosplatoselecbcards['beb_imagen']; ?>" alt="<?php echo $row_datosplatoselecbcards['beb_nombre']; ?>" class="ng-star-inserted"><!---->
  <?php
  }
  else if ((isset ($row_datosplatoselecbcards['ico_codigo'])) && ($row_datosplatoselecbcards['ico_codigo']!=""))
 { ?>
<img src="imagenes/assets/img/icons/product-default.svg" alt="<?php echo $row_datosplatoselecbcards['beb_nombre']; ?>" class="ng-star-inserted"><!---->

          <?php
  }
  else 
 { ?>
<img src="imagenes/assets/img/icons/product-default.svg" alt="<?php echo $row_datosplatoselecbcards['beb_nombre']; ?>" class="ng-star-inserted">
 <?php }?>

                           </div>


<?php } else{ ?><?php }?><?php } while ($row_datosplatoselecbcards = mysql_fetch_assoc($datosplatoselecbcards)); ?>
 </div>
<?php } else{ ?><?php }?><?php } while ($row_datoscategoriaproductosbxcards = mysql_fetch_assoc($datoscategoriaproductosbxcards)); ?>

<!--  ESTO ES LISTA DE PRODUCTOS BEBIDAS LIST CARDS-->        
                        <!----><!----><!----><!----><!----><!----><!----><!---->
                     </div>

                     <!---->
                  </app-products>

<app-menu-navigation-button>

   <?php if ($totalRows_datoscarritoN1 > 0 or $totalRows_datoscarritoN2 > 0)  { ?>                  
<div class="menu-navigation-button ng-star-inserted" id="refrescardatostotal"><div class="mobile"><button id="obtenerDatosBoton"  class="btn"><span>Mi pedido</span><span><div id="mostrarConEnvio0" style="display: block"></div><div id="mostrarSinEnvio0" style="display: none"></div></span></button></div><div class="desktop"><button routerlink="order-details" id="div-btnregitrardelivery" class="btn" tabindex="0"><span>Continuar</span><span><div id="mostrarConEnvio" style="display: block"></div><div id="mostrarSinEnvio" style="display: none"></div></span></button></div></div>
</app-menu-navigation-button>
<?php }
else{
?> 


<?php }?>
</app-menu-navigation-button>
               </app-menu>
               <!---->
            </div>
            <app-order>
   <div class="order ng-star-inserted" id="refrescadatoscarro">
   <h2>Mi pedido</h2>
    
  <div class="additions ng-star-inserted">
              <?php   $preciototal = 0;?>
 <?php   $preciocarro = 0;?>                                    


     <?php do  { ?>
   <?php if ($totalRows_datoscarrito2 > 0) { // Show if recordset not empty ?>
      <div class="ng-star-inserted">
         <div class="addition">
            <div>
               <h3><?php  if ($row_datoscarrito2['pla_codigo']!="" && $row_datoscarrito2['beb_codigo']=="") echo ObtenerNombreProducto ($row_datoscarrito2['pla_codigo']);?>
    <?php   if ($row_datoscarrito2['beb_codigo']!="" && $row_datoscarrito2['pla_codigo']=="") echo  ObtenerNombreBebida($row_datoscarrito2['beb_codigo']);?></h3>
               <p class="comment"><?php echo $row_datoscarrito2['opm_descripcion']; ?></p>
            </div>
            <a class="edit" onclick="verDetalle2Update(/<?php echo $row_datoscarrito2['opm_codigo']; ?>/)" > Editar </a>
            <div>
               <!---->
               <div class="pricing"><span class="quantity">(x<?php echo $row_datoscarrito2['opm_cantidad']; ?>)</span><span class="price"> <?php echo $row_obtenervariable['var_moneda']; ?>&nbsp;<?php if  ($row_datoscarrito2['beb_codigo']!="") {  $preciocarro =$row_datoscarrito2['opm_precio'];} else  $preciocarro = $row_datoscarrito2['opm_precio'];?>
<?php echo number_format($preciocarro, 2, ',', '.'); ?></span></div>
            </div>
            <button  value="<?php  if ($row_datoscarrito2['pla_codigo']!="" && $row_datoscarrito2['beb_codigo']=="") echo ObtenerNombreProducto ($row_datoscarrito2['pla_codigo']);?>
    <?php   if ($row_datoscarrito2['beb_codigo']!="" && $row_datoscarrito2['pla_codigo']=="") echo  ObtenerNombreBebida($row_datoscarrito2['beb_codigo']);?>" class="miBoton btn btn--icon btn--light" title="Eliminar" onclick="mostrarModal(/<?php echo $row_datoscarrito2['opm_codigo']; ?>/)"><img src="imagenes/assets/img/icons/trash.svg" alt="Eliminar"></button>
         </div>
    </div>
<?php  if  ($row_datoscarrito2['pla_codigo']!="") { $preciototal =  $preciototal +  $row_datoscarrito2['opm_precio'];} else{$preciototal =  $preciototal +  $row_datoscarrito2['opm_precio']; }?>
<?php } else{ ?><?php }?><?php } while ($row_datoscarrito2 = mysql_fetch_assoc($datoscarrito2)); ?>

 <?php do  { ?>
   <?php if ($totalRows_datoscarrito > 0) { // Show if recordset not empty ?>
 
      <div class="ng-star-inserted">
         <div class="addition">
            <div>
               <h3><?php  if ($row_datoscarrito['pla_codigo']!="") { echo ObtenerNombreProducto ($row_datoscarrito['pla_codigo']);} else{ echo  ObtenerNombreBebida($row_datoscarrito['beb_codigo']);}?></h3>
               <p class="comment"><?php echo $row_datoscarrito['opm_descripcion']; ?></p>
            </div>
            <a class="edit" onclick="verDetalleUpdate(/<?php echo $row_datoscarrito['opm_codigo']; ?>/)"> Editar </a>
            <div>
               <!---->
               <div class="pricing"><span class="quantity">(x<?php echo $row_datoscarrito['opm_cantidad']; ?>)</span><span class="price"> <?php echo $row_obtenervariable['var_moneda']; ?>&nbsp;<?php if  ($row_datoscarrito['pla_codigo']!="") {  $preciocarro =$row_datoscarrito['opm_precio'];} else  $preciocarro = $row_datoscarrito['opm_precio'];?><?php echo number_format($preciocarro, 2, ',', '.'); ?></span></div>
            </div>
            <button  value="<?php  if ($row_datoscarrito['pla_codigo']!="") { echo ObtenerNombreProducto ($row_datoscarrito['pla_codigo']);} else{ echo  ObtenerNombreBebida($row_datoscarrito['beb_codigo']);}?>" class="miBoton btn btn--icon btn--light" title="Eliminar" onclick="mostrarModal(/<?php echo $row_datoscarrito['opm_codigo']; ?>/)"><img src="imagenes/assets/img/icons/trash.svg" alt="Eliminar"></button>
         </div>
     </div>

<?php  if  ($row_datoscarrito['pla_codigo']!="") { $preciototal =  $preciototal +  $row_datoscarrito['opm_precio'];} else{$preciototal =  $preciototal +  $row_datoscarrito['opm_precio']; }?>
<?php } else{ ?><?php }?><?php } while ($row_datoscarrito = mysql_fetch_assoc($datoscarrito)); ?>

      <!---->
   </div>
   <!---->


  <?php if ($totalRows_datoscarrito > 0 or $totalRows_datoscarrito2 > 0)  { ?>

      <?php if ($totalRows_datoscuponTotal > 0) { // Show if recordset not empty ?>
<form action="<?php echo $editFormAction; ?>" name="formcupon"  id="formcupon" method="post">
  <app-coupon class="ng-star-inserted">
    <div class="coupon-container">
      <p>¿Tienes un cupón de descuento?</p>
      <div class="coupon">
        <p>Cupón</p>
        <input type="text" name="cup_numcodigo" id="cup_numcodigo" value="<?php echo $row_datoscupon['cup_numcodigo']; ?>" placeholder="Ingresa tu código" class="ng-untouched ng-pristine ng-valid">
        <?php if ($totalRows_datoscupon > 0) { // Show if recordset not empty ?><button type="button"  class="btn btn--clear ng-star-inserted"  onclick="verDetalleEliminarCupon(/<?php echo $row_datoscupon['cup_codigo']; ?>/)" ><img src="imagenes/assets/img/icons/times.svg" alt="Borrar"></button>
        <?php } else { ?>
<?php } ?>
        <button class="btn btn--apply"><span>Aplicar</span></button>
      </div>


      <?php if ($totalRows_datoscupon > 0) { // Show if recordset not empty ?>
  <!-- Mostrar el mensaje de éxito si el cupón es válido -->
  <div class="badge success ng-star-inserted">
    <p><img src="imagenes/assets/img/icons/check-circle.svg" alt="Cupón válido"><span>Cupón <?php echo $row_datoscupon['cup_numcodigo']; ?> válido.</span></p>
  </div>
<?php } else { ?>

  
<?php } ?>

      <!-- Mostrar el mensaje de error si el cupón no es válido -->
      <?php if (isset($_GET['cupon-fail'])) { ?>
        <div class="badge error ng-star-inserted">
          <p><img src="imagenes/assets/img/icons/times-circle-red.svg" alt="Cupón inválido"><span>Ingresa un cupón de descuento válido.</span></p>
        </div>
      <?php } ?>
<?php if (isset($_GET['cupon-negativo'])) { ?>
  <div class="badge error ng-star-inserted" style="
    white-space: normal;       /* permite saltos de línea */
    word-wrap: break-word;     /* permite cortar palabras largas si es necesario */
    overflow-wrap: break-word; /* recomendado para compatibilidad moderna */
    display: block;            /* asegura que ocupe línea completa */
">
    <p>
      <img src="imagenes/assets/img/icons/times-circle-red.svg" alt="Error en el cupón">
      <span>No se puede aplicar el cupón: el descuento excede el monto total del pedido.</span>
    </p>
  </div>
<?php } ?>

      <!-- Mostrar el mensaje de éxito si el cupón es válido -->
      <?php if (isset($_GET['cupon-ok'])) { ?>

      <?php } ?>

    </div>
  </app-coupon>

  <input type="hidden" name="MM_update" value="formcupon">
</form>
<?php } else { ?>

  
<?php } ?>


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
         <div class="item ng-star-inserted" id="shippingCost" style="display: <?php 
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
            <span><div class="valueConEnv"  id="costoconenv"  style="display: <?php 
  if ($_SESSION['ord_mostrador']==0 )
  echo "block"; 
  else 
  echo "none"; ?>"><?php echo $row_datoscaja['var_moneda']; ?>&nbsp;<?php echo number_format($preciototal+$costoenvio-$costodescuento-$costodescuentoporc, 2, ',', '.'); ?></div><div class="valueSinEnv" id="costosinenv" style="display: <?php 
  if ($_SESSION['ord_mostrador']==0 )
  echo "none"; 
  else 
  echo "block"; ?>"><?php echo $row_datoscaja['var_moneda']; ?>&nbsp;<?php echo number_format($preciototal-$costodescuento-$costodescuentoporc, 2, ',', '.'); ?></div></span>
         </div>

<?php }?>
<!-- VALIDA SI ES DELIVERY = 0  -->
<!-- VALIDA SI ES RETIRO EN TIENDA = 1  -->
<?php if ($_SESSION['ord_mostrador'] == 1) { ?>
<?php if (($row_datoscaja["var_enviodomicilio"]==1) && isset($row_datoscaja["var_costoenviomenu"]) && $_SESSION['ord_mostrador'] ==1)  { ?>
         <div class="item ng-star-inserted" id="shippingCost" style="display: <?php 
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
            <span><div class="valueConEnv"  id="costoconenv"  style="display: <?php 
  if ($_SESSION['ord_mostrador']==0 )
  echo "block"; 
  else 
  echo "none"; ?>"><?php echo $row_datoscaja['var_moneda']; ?>&nbsp;<?php echo number_format($preciototal+$costoenvio-$costodescuento-$costodescuentoporc, 2, ',', '.'); ?></div><div class="valueSinEnv" id="costosinenv" style="display: <?php 
  if ($_SESSION['ord_mostrador']==0 )
  echo "none"; 
  else 
  echo "block"; ?>"><?php echo $row_datoscaja['var_moneda']; ?>&nbsp;<?php echo number_format($preciototal-$costodescuento-$costodescuentoporc, 2, ',', '.'); ?></div></span>
         </div>

<?php }?>
<!-- VALIDA SI ES RETIRO EN TIENDA = 1  -->
              <!---->
      </div>
       <!---->
   </app-order-summary>
<app-minimum-amount class="ng-star-inserted">
<!-- COSTO MINIMO - NO CONSIDERA  $costoenvio -->
 <?php
$totalpedido = $preciototal  - $costodescuento - $costodescuentoporc;
$montominimo = isset($row_datoscaja["var_montominimo"]) ? floatval($row_datoscaja["var_montominimo"]) : 0;

?>
<?php

if ($row_datoscaja["var_estadomonmin"] == 1 && $montominimo > 0 && $totalpedido < $montominimo) {
    $faltante = number_format($montominimo - $totalpedido, 2, ',', '.');
?>
<input type="hidden" id="var_montominimo_valor" value="<?php echo floatval($row_datoscaja["var_montominimo"]); ?>">
<input type="hidden" id="var_totalpedido_valor" value="<?php echo floatval($preciototal - $costodescuento - $costodescuentoporc); ?>">

    <div class="minimum-amount ng-star-inserted">
        <p>Monto mínimo para realizar pedido: <?php echo $row_datoscaja['var_moneda']; ?>&nbsp;<?php echo number_format($montominimo, 2, ',', '.'); ?></p>
        <p>Faltan <?php echo $row_datoscaja['var_moneda']; ?>&nbsp;<?php echo $faltante; ?></p>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const botones = [
                document.getElementById("div-btnregitrardelivery"),
                document.getElementById("div-btnregitrardelivery2"),
                document.getElementById("obtenerDatosBoton")
            ];
            botones.forEach(boton => {
                if (boton) {
                    boton.classList.add("disabled-btn");
                    boton.disabled = true;
                }
            });
        });



    </script>
<?php } ?>
</app-minimum-amount>

     <div class="action ng-star-inserted"><button class="accionbt btn">Continuar</button></div>
   <!----><!----><!---->
</div>
<!---->
</app-order>
<?php }
else{
?> 
 <div class="empty-order ng-star-inserted">
                     <img src="imagenes/assets/img/icons/empty-order.svg" alt="Pedido vacío">
                     <p id="parrafodel">Pedido vacío</p>
                  </div> </div>

<?php }?>
</div>

         <app-branding class="ng-star-inserted">
            <div class="branding">
               <div class="branding__order"><span>Esta tienda online fue creada con</span><img src="imagenes/turestobaroscuro.png" alt="<?php if (isset($row_datoscaja["var_nombreonline"])) { ?><?php echo $row_datoscaja['var_nombreonline']; ?><?php } else{?><?php echo $row_datoscaja['var_nombre']; ?><?php }?>"></div>
               <div class="branding__order-success">
                  <img src="imagenes/turestobaroscuro.png" alt="<?php if (isset($row_datoscaja["var_nombreonline"])) { ?><?php echo $row_datoscaja['var_nombreonline']; ?><?php } else{?><?php echo $row_datoscaja['var_nombre']; ?><?php }?>">
                  <p><a target="_blank" href="<?php echo $row_datoscaja['var_https']; ?>://www.<?php echo $row_datoscaja['var_dominio']; ?>.<?php echo $row_datoscaja['var_com']; ?>"> Crea tu propia Tienda Online </a></p>
               </div>
            </div>
         </app-branding>
         <!---->
      </div>
      <!---->
      <app-order-errors>
         <!---->
      </app-order-errors>
    
      <app-order-modal >
   <div id="muestra-productos">
   </div>
   <button class="btn" id="div-btnregitrardelivery2" style="display:none">Continuar</button><div id="boton-ajax-container">
  <!-- El nuevo botón se insertará aquí mediante AJAX -->
</div>
      </app-order-modal>
      
   <!----><!----><!---->

      </div>
      <app-order-success>
         <!---->
      </app-order-success>
      <form method="post" name="form1" action="menu.php">
      <app-product-select id="vista-productos">
    
      </app-product-select  >
        <input name="opm_session_id"   value="<?php echo $_SESSION['carrito_id']; ?>"  type="hidden">
<input name="view"   value="<?php echo $row_datoscaja['var_listarproductosmenuonline']; ?>"  type="hidden">
       </form>

<div id="contenedorModalbackground"></div>
      <app-order-address>
         <!---->
      </app-order-address>
      <app-product-remove id="eliminar-productos">
    <div class="product-remove ng-star-inserted" id="confirmModal" style="display:none;"><div class="modal" ><div class="modal__content content"><h4>¿Quieres eliminar <strong><span id="valorBoton"></span></strong> <span id="valorBoton2"></span>?</h4><img src="imagenes/assets/img/icons/product-delete.svg" alt="Eliminar"><div class="buttons"><button id="cancelarBtn" class="btn btn--outline btn--outline--black">Cancelar</button><button class="btn" id="confirmarBtn" >Eliminar</button></div></div></div></div> 
      </app-product-remove>
     
      <app-schedule-availability id="eliminar-productos2">
      <div class="schedule-availability ng-star-inserted" id="confirmModal2" style="display:none;"><div class="modal"><div class="modal__content"><app-modal-close-button><button class="modal-close-button" id="cancelarBtn2"><img src="imagenes/assets/img/icons/times-circle.svg" alt="Cerrar"></button></app-modal-close-button><p>Ahora <strong>no estamos disponibles</strong> para recibir pedidos.</p><img src="imagenes/assets/img/icons/business-closed.svg" alt="Cerrado"><button class="btn" id="cancelarBtn3">Consulta nuestros horarios de atención</button></div></div></div>
      </app-schedule-availability>
   </app-main>

<?php
  }
  else 
 { ?>

<app-not-found><div class="not-found"><a href="<?php echo $row_datoscaja['var_https']; ?>://www.<?php echo $row_datoscaja['var_dominio']; ?>.<?php echo $row_datoscaja['var_com']; ?>" target="_blank"><img class="brand-icon" src="imagenes/turestobaroscuro.png" alt="<?php if (isset($row_datoscaja["var_nombreonline"])) { ?><?php echo $row_datoscaja['var_nombreonline']; ?><?php } else{?><?php echo $row_datoscaja['var_nombre']; ?><?php }?>"></a><h1>Tienda <strong>no encontrada</strong></h1><img src="imagenes/assets/img/icons/not-found.svg" alt="Tienda no encontrada"></div></app-not-found>

<?php }?>
</app-root>
<div id="resultadoOculto" style="display:none;">
<!-- Inputs ocultos para guardar fecha y hora programadas -->
<input type="hidden" name="ord_fechaprogramaonline" id="fechaprogramada" value="<?php echo $_SESSION['ord_fechaprogramaonline'] ; ?>" />
<input type="hidden" name="ord_horaprogramaonline" id="horaprogramaonline" value="<?php echo $_SESSION['ord_horaprogramaonline']; ?>" />


<input type="hidden" name="ord_mostrador" id="mostrador" value="<?php echo $_SESSION['ord_mostrador']; ?>" />

   <div id="deli" style="display: block;"><input checked="checked"  required="" type="radio"  name="opm_tipopagoonline" id="cash" class="ng-untouched ng-pristine ng-valid"><label for="cash">Efectivo</label></div>

<div id="mostr" style="display: none"><input required="" type="radio" checked="checked" name="opm_tipopagoonline" id="onsite" class="ng-untouched ng-pristine ng-valid"><label for="onsite" >Pago en el local</label></div>
 <div class="form-group" id="dire">
                  <label for="cli_direccion">Dirección</label><input required="" type="text" minlength="3" maxlength="100"  name="cli_direccion"  id="cli_direccion" class="ng-untouched ng-pristine ng-valid">
                
               </div>
  <!-- Otros elementos que quieras ocultar o manejar después de la acción -->
</div>
<script type="text/javascript">

// ✅ Ejecutar automáticamente al cargar la página
document.addEventListener("DOMContentLoaded", function() {
    const ordMostrador = parseInt("<?php echo $_SESSION['ord_mostrador']; ?>");
    
    // ✅ Verificar si es Delivery o Mostrador
    if (ordMostrador === 0) {
        changeColor('blue'); // ✅ Delivery
        document.getElementById("para").classList.add("active");
        document.getElementById("para1").classList.remove("active");
    } else if (ordMostrador === 1) {
        changeColor1('red'); // ✅ Mostrador
        document.getElementById("para1").classList.add("active");
        document.getElementById("para").classList.remove("active");
    }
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
