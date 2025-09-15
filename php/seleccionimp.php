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
error_reporting(E_ERROR | E_WARNING | E_PARSE);
include('../Connections/conexion.php');
$usu_codigo = strip_tags(mysqli_real_escape_string($con,$_POST['usu_codigo']));
$orp_codigo = strip_tags(mysqli_real_escape_string($con,$_POST['orp_codigo']));

//consulta




$VerifPerfil3=mysqli_query($con,"SELECT * FROM ordenproducto WHERE orp_codigo = '$orp_codigo'  and orp_impresion=1");
$PerfilExist3=$VerifPerfil3->num_rows;


//mysql_query($insert);
if ($PerfilExist3 > 0) {

mysqli_query($con,"update ordenproducto set orp_impresion=0 where  orp_codigo = '$orp_codigo'");

}

else if ($PerfilExist3 < 0) {
mysqli_query($con,"update  ordenproducto set orp_impresion=1 where  orp_codigo = '$orp_codigo'");


 
}

else {
mysqli_query($con,"update  ordenproducto set orp_impresion=1 where  orp_codigo = '$orp_codigo'");
}



?>