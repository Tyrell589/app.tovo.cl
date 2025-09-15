<?php
if (!isset($_SESSION)) {
  session_start();
}
$MM_authorizedUsers = "1";
$MM_donotCheckaccess = "true";

// *** Restrict Access To Page: Grant or deny access to this page
function isAuthorized($strUsers, $strGroups, $UserName, $UserGroup) {
  $isValid = false;

  if (!empty($UserName)) {
    $arrUsers = explode(",", $strUsers);
    $arrGroups = explode(",", $strGroups);
    if (in_array($UserName, $arrUsers) || in_array($UserGroup, $arrGroups) || $strUsers == "") {
      $isValid = true;
    }
  }
  return $isValid;
}

$MM_restrictGoTo = "login.php";
if (!((isset($_SESSION['MM_Username'])) && (isAuthorized("", $MM_authorizedUsers, $_SESSION['MM_Username'], $_SESSION['MM_UserGroup'])))) {
  $MM_qsChar = "?";
  $MM_referrer = $_SERVER['PHP_SELF'];
  if (strpos($MM_restrictGoTo, "?")) $MM_qsChar = "&";
  if (isset($_SERVER['QUERY_STRING']) && strlen($_SERVER['QUERY_STRING']) > 0)
    $MM_referrer .= "?" . $_SERVER['QUERY_STRING'];
  $MM_restrictGoTo = $MM_restrictGoTo . $MM_qsChar . "accesscheck=" . urlencode($MM_referrer);
  header("Location: " . $MM_restrictGoTo);
  exit;
}

require_once('Connections/conexion_restaurant.php');

if (!isset($_POST['mes_codigo'])) {
  echo "datos_incompletos";
  exit;
}

$mes_codigo = intval($_POST['mes_codigo']);
$usuario_kds = intval($_SESSION['MM_IdUsuario']);
$hoy = date("Y/m/d H:i:s"); // Formato DATETIME de MySQL

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);

// Obtener configuraciиоn barra/cocina del usuario
$query_kds = "SELECT barra, cocina FROM kdscocina WHERE kds_codigo = $usuario_kds LIMIT 1";
$res_kds = mysql_query($query_kds, $conexion_restaurant);
$row_kds = mysql_fetch_assoc($res_kds);

$barra = intval($row_kds['barra']);
$cocina = intval($row_kds['cocina']);

// 1. Marcar como despachado (flg_del = 1) todos los productos activos de la mesa
$condiciones = [];

if ($cocina === 1) {
    $condiciones[] = "(pla_codigo IS NOT NULL AND pla_codigo != '' AND pla_codigo IN (SELECT pla_codigo FROM plato WHERE pla_cocina = 1))";
}
if ($barra === 1) {
    $condiciones[] = "(beb_codigo IS NOT NULL AND beb_codigo != '' AND beb_codigo IN (SELECT beb_codigo FROM bebida WHERE beb_cocina = 1))";
}

// Armar condiciиоn final (vacикa si no hay filtros)
$filtro = !empty($condiciones) ? "AND (" . implode(" OR ", $condiciones) . ")" : "";

// Query final
$updateSQL = sprintf(
    "UPDATE ordenproducto 
     SET orp_preparacion = 1, flg_del = 1, orp_entregado=0, orp_fechadespachado = '%s'
     WHERE mes_codigo = %s 
       AND orp_estado = 0 
       AND orp_eliminadoporusuario = 0 
       %s",
    $hoy,
    GetSQLValueString($mes_codigo, "int"),
    $filtro
);

$resultado = mysql_query($updateSQL, $conexion_restaurant);

echo $resultado ? "ok" : "error_db_query";
?>