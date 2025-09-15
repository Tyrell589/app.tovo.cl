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
<?php
require_once('Connections/conexion_restaurant.php');

if (!isset($_POST['orp_codigo']) || !isset($_POST['estado_actual'])) {
    echo "datos_incompletos";
    exit;
}
$hoy = date("Y/m/d H:i:s");                   // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
$orp_codigo = intval($_POST['orp_codigo']);
$estado_actual = intval($_POST['estado_actual']);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);

// Definir nuevos valores
if ($estado_actual == 2) {
    $nuevo_estado = 0;
    $nuevo_flg_del = 1; // Volver a marcar como pendiente
} else {
    $nuevo_estado = $estado_actual + 1;
    // Si pasa a 2 (Terminado), flg_del debe ser 0
    if ($nuevo_estado == 2) {
        $nuevo_flg_del = 0;
    } else {
        $nuevo_flg_del = null; // No cambiar flg_del en otros casos
    }
}

// Crear el SQL dinámico
if ($nuevo_flg_del !== null) {
    // Si tenemos que actualizar también flg_del
    $updateSQL = sprintf(
        "UPDATE ordenproducto SET orp_preparacion = %s, flg_del = %s, orp_fechadespachado='".$hoy."', orp_entregado=0 WHERE orp_codigo = %s",
        GetSQLValueString($nuevo_estado, "int"),
        GetSQLValueString($nuevo_flg_del, "int"),
        GetSQLValueString($orp_codigo, "int")
    );
} else {
    // Solo actualizamos orp_preparacion
    $updateSQL = sprintf(
        "UPDATE ordenproducto SET orp_preparacion = %s, orp_entregado=0 WHERE orp_codigo = %s",
        GetSQLValueString($nuevo_estado, "int"),
        GetSQLValueString($orp_codigo, "int")
    );
}

$resultado = mysql_query($updateSQL, $conexion_restaurant);

if ($resultado) {
    echo "ok";
} else {
    echo "error_db";
}
?>




