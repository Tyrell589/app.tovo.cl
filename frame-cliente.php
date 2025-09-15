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
<?php require_once('Connections/conexion_restaurant.php'); 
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



if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form6")) {
  $updateSQL = sprintf("UPDATE variable SET  var_registroclienteonline=%s  Where var_codigo=1",
 GetSQLValueString($_POST['var_registroclienteonline'], "text"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());


  

 $updateGoTo = "";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultavariable = "SELECT *  FROM variable where var_codigo=1";
$consultavariable = mysql_query($query_consultavariable, $conexion_restaurant) or die(mysql_error());
$row_consultavariable = mysql_fetch_assoc($consultavariable);
$totalRows_consultavariable = mysql_num_rows($consultavariable);
?>

<html lang="en"><head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TuRestobar</title>
<link href="css/appframe.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Barlow:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;family=BioRhyme:wght@200..800&amp;family=Commissioner:wght@100..900&amp;family=Montserrat:ital,wght@0,100..900;1,100..900&amp;family=Nunito:ital,wght@0,200..1000;1,200..1000&amp;family=Open+Sans:ital,wght@0,300..800;1,300..800&amp;display=swap" rel="stylesheet">

    <link rel="stylesheet" crossorigin="" href="css/appframe.css">
    <script type="module">import.meta.url;import("_").catch(()=>1);(async function*(){})().next();if(location.protocol!="file:"){window.__vite_is_modern_browser=true}</script>
    <script type="module">!function(){if(window.__vite_is_modern_browser)return;console.warn("vite: loading legacy chunks, syntax error above and the same error below should be ignored");var e=document.getElementById("vite-legacy-polyfill"),n=document.createElement("script");n.src=e.src,n.onload=function(){System.import(document.getElementById('vite-legacy-entry').getAttribute('data-src'))},document.body.appendChild(n)}();</script>
  </head>
  <body>
   <div id="root">
   <div class="fudo-bottom-sheet">
      <div class="fudo-bottom-sheet__backdrop "></div>
      <div class="fudo-bottom-sheet__sheet  fudo-bottom-sheet__sheet--fit-content">
         <div class="fudo-bottom-sheet__sheet__header">
            <div class="flex flex--justify-center flex--align-center flex--direction--row fudo-bottom-sheet__sheet__close-button">
               <div class="fudo-icon fudo-icon--close md">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" id="close">
                     <path d="M10 11.278l-4.471 4.471a.865.865 0 01-.64.251.865.865 0 01-.638-.251A.865.865 0 014 15.11c0-.258.084-.471.25-.638L8.723 10 4.251 5.529A.865.865 0 014 4.889c0-.258.084-.47.25-.638A.865.865 0 014.89 4c.258 0 .471.084.639.25L10 8.723l4.472-4.471A.865.865 0 0115.11 4c.259 0 .472.084.639.25.167.168.251.381.251.64a.865.865 0 01-.251.639L11.278 10l4.471 4.472c.167.167.251.38.251.638a.865.865 0 01-.251.639.865.865 0 01-.639.251.865.865 0 01-.638-.251L10 11.278z"></path>
                  </svg>
               </div>
            </div>
            <span></span>
         </div>
         <div class="flex flex--direction--row flex--p-7 flex--gap-6">
            <div class="flex flex--grow flex--direction--column"><button disabled="" type="button" class="fudo-button fudo-button--secondary"> Cancelar</button></div>
            <div class="flex flex--grow flex--direction--column"><button disabled="" type="button" class="fudo-button fudo-button--primary"> Aceptar</button></div>
         </div>
      </div>
   </div>
   <div class="modal">
      <div class="modal__backdrop "></div>
      <div class="flex flex--direction--column flex--pt-7 flex--pr-8 flex--pb-7 flex--pl-8 modal__content  modal__content--large">
         <div class="flex flex--direction--row flex--justify-between">
            <div class="flex flex--direction--row flex--pointer">
               <div class="fudo-icon fudo-icon--close lg">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" id="close">
                     <path d="M10 11.278l-4.471 4.471a.865.865 0 01-.64.251.865.865 0 01-.638-.251A.865.865 0 014 15.11c0-.258.084-.471.25-.638L8.723 10 4.251 5.529A.865.865 0 014 4.889c0-.258.084-.47.25-.638A.865.865 0 014.89 4c.258 0 .471.084.639.25L10 8.723l4.472-4.471A.865.865 0 0115.11 4c.259 0 .472.084.639.25.167.168.251.381.251.64a.865.865 0 01-.251.639L11.278 10l4.471 4.472c.167.167.251.38.251.638a.865.865 0 01-.251.639.865.865 0 01-.639.251.865.865 0 01-.638-.251L10 11.278z"></path>
                  </svg>
               </div>
            </div>
         </div>
      </div>
   </div>
   <div class="homepage">
      <div class="flex flex--direction--row flex--pt-9 flex--pr-12 flex--pb-12 flex--pl-12">
         <div class="flex flex--grow flex--direction--column flex--gap-10 online-menu__header">
            <div class="flex flex--direction--row">
               <div class="fudo-banner fudo-banner--informative  fudo-banner--default" role="alert" aria-live="polite">
                  <div class="fudo-banner__content">
                     <div class="fudo-icon fudo-icon--informative md">
                        <svg fill="none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" id="informative">
                           <path d="M16 12.8c.453 0 .833.153 1.14.46.307.307.46.687.46 1.14v11.2c0 .453-.153.833-.46 1.14-.307.307-.687.46-1.14.46-.453 0-.833-.153-1.14-.46a1.548 1.548 0 01-.46-1.14V14.4c0-.453.153-.833.46-1.14.307-.307.687-.46 1.14-.46zm0-8c.453 0 .833.153 1.14.46.307.307.46.687.46 1.14 0 .453-.153.833-.46 1.14-.307.307-.687.46-1.14.46-.453 0-.833-.153-1.14-.46a1.548 1.548 0 01-.46-1.14c0-.453.153-.833.46-1.14.307-.307.687-.46 1.14-.46z"></path>
                        </svg>
                     </div>
               <div class="flex flex--direction--column flex--ml-4 flex--gap-2"><span class="fudo-text fudo-text-font-weight--semi-bold fudo-text-font-size--xs">¡Prueba la Tienda Online Plus gratis!</span><span class="fudo-text fudo-text-font-weight--regular fudo-text-font-size--xs">Disfruta de funcionalidades exclusivas sin costo. Te avisaremos cuando esta versión pase a ser paga y podrás elegir si continuar o cambiar a la versión gratuita de Tienda Online.</span></div>
                  </div>
               </div>
            </div>
           <form action="<?php echo $editFormAction; ?>" name="form6" class="form-horizontal" id="form6" method="post">
      <div class="flex flex--direction--column flex--gap-2 fudo-card-configuration ">
      <span class="fudo-text fudo-text-font-weight--bold fudo-text-font-size--md">Registro de clientes</span><span class="fudo-text fudo-text-font-weight--regular fudo-text-font-size--xs fudo-text-color--color-neutral--600 fudo-card-configuration__description">Guarda el nombre, correo electrónico y teléfono de los clientes que compran en tu Tienda Online. Esta información estará disponible en la sección "Clientes".</span>
      <div class="flex flex--direction--column flex--mt-6">
         <div class="flex flex--align-center flex--direction--row flex--justify-end flex--gap-7 fudo-checkbox online-menu__checkbox-container fudo-checkbox--align-left">
             <input tabindex="0"  name="var_registroclienteonline" value="1"  id="buttoneli" <?php 
  if ($row_consultavariable['var_registroclienteonline']==1 )
  echo "checked"; 
else 
  echo ""; ?> type="checkbox" >
            <div><label for="registerCustomers" class="online-menu__checkbox-label">Registrar clientes de Tienda Online</label></div>
         </div>
         <div class="fudo-banner fudo-banner--warning  fudo-banner--default" role="alert" aria-live="assertive">
            <div class="fudo-banner__content">
               <div class="fudo-icon fudo-icon--warning md">
                  <svg fill="none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" id="warning">
                     <path d="M16 19.2c-.453 0-.833-.153-1.14-.46a1.548 1.548 0 01-.46-1.14V6.4c0-.453.153-.833.46-1.14.307-.307.687-.46 1.14-.46.453 0 .833.153 1.14.46.307.307.46.687.46 1.14v11.2c0 .453-.153.833-.46 1.14-.307.307-.687.46-1.14.46zm0 8c-.453 0-.833-.153-1.14-.46a1.548 1.548 0 01-.46-1.14c0-.453.153-.833.46-1.14.307-.307.687-.46 1.14-.46.453 0 .833.153 1.14.46.307.307.46.687.46 1.14 0 .453-.153.833-.46 1.14-.307.307-.687.46-1.14.46z"></path>
                  </svg>
               </div>
               <span class="fudo-banner__description">Al activar esta funcionalidad, tus clientes deberán ingresar un correo electrónico de manera obligatoria.</span>
            </div>
         </div>
      </div>
      <div class="flex flex--direction--row flex--mt-6 flex--mb-6 fudo-divider"></div>
      <div class="flex flex--direction--row flex--justify-end flex--gap-4"><button class="fudo-button fudo-button--primary" id="myButton"  data-loading-text="Cargando..."> Guardar</button></div>
   </div>
     <input type="hidden" name="MM_update" value="form6">
</form>




         </div>
      </div>
   </div>
</div></html>