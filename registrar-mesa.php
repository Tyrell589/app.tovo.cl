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

$numero = $_POST['mes_numero'];
$personas = $_POST['mes_personas'];
$estado = $_POST['mes_estado'];
$diseno = $_POST['mes_diseno'];
$categoria = $_POST['cme_codigo'];

// Validar si el nombre de la mesa ya existe
$verificar = sprintf(
  "SELECT COUNT(*) AS total FROM mesa WHERE mes_numero = %s",
  GetSQLValueString($numero, "text")
);
$res_verificar = mysql_query($verificar, $conexion_restaurant);
$row = mysql_fetch_assoc($res_verificar);

if ($row['total'] > 0) {
  // Si ya existe, devuelve un mensaje de error
  echo "DUPLICADO";
  exit;
}

// Si no existe, inserta la nueva mesa
$query = sprintf(
  "INSERT INTO mesa (mes_numero, mes_personas, mes_estado, mes_diseno, cme_codigo) VALUES (%s, %s, %s, %s, %s)",
  GetSQLValueString($numero, "text"),
  GetSQLValueString($personas, "int"),
  GetSQLValueString($estado, "int"),
  GetSQLValueString($diseno, "int"),
  GetSQLValueString($categoria, "int")
);

$result = mysql_query($query, $conexion_restaurant);

if ($result) {
  echo mysql_insert_id(); // Devuelve el ID real de la mesa recién insertada
} else {
  echo "ERROR";
}
?>
