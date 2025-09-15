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
<?php
require_once('Connections/conexion_restaurant.php');

$id = intval($_POST['id']);
$nombre = trim($_POST['nombre']);

// Validación: no permitir nombre vacío o mayor a 4 caracteres
if (empty($nombre) || strlen($nombre) > 4) {
  http_response_code(400);
  echo "Nombre inválido.";
  exit;
}

// Verificar si el nombre ya existe en otra mesa
$verificar = sprintf(
  "SELECT COUNT(*) AS total FROM mesa WHERE mes_numero = %s AND mes_codigo != %s",
  GetSQLValueString($nombre, "text"),
  GetSQLValueString($id, "int")
);
$res_verificar = mysql_query($verificar, $conexion_restaurant);
$row = mysql_fetch_assoc($res_verificar);

if ($row['total'] > 0) {
  echo "DUPLICADO";
  exit;
}

// Si no existe duplicado, actualiza
$query = sprintf(
  "UPDATE mesa SET mes_numero = %s WHERE mes_codigo = %s",
  GetSQLValueString($nombre, "text"),
  GetSQLValueString($id, "int")
);
$result = mysql_query($query, $conexion_restaurant);

echo $result ? "OK" : "ERROR";
?>
