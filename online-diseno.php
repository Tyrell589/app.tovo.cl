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
  $updateSQL = sprintf("UPDATE variable SET  var_logomenuonline=%s  Where var_codigo=1",
 GetSQLValueString($_POST['var_logomenuonline'], "text"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());


  

 $updateGoTo = "online-diseno.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}


if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form7")) {
  $updateSQL = sprintf("UPDATE variable SET  var_portadamenuonline=%s  Where var_codigo=1",
 GetSQLValueString($_POST['var_portadamenuonline'], "text"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());


  

 $updateGoTo = "online-diseno.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}



if ( isset($_GET['categorias'] ) ){
   $categorias = $_GET['categorias'];
} else {
   $categorias = '';
}

if ((isset($_GET["MM_update"])) && ($_GET["MM_update"] == "form1")) {

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);

  // Variables para redirección
  $imo_codigo = $_GET['imo_codigo'];
  $cat_codigo = isset($_GET['cat_codigo']) ? $_GET['cat_codigo'] : null;
  $cbe_codigo = isset($_GET['cbe_codigo']) ? $_GET['cbe_codigo'] : null;

  // Si cat_codigo es válido
  if (!empty($cat_codigo) && is_numeric($cat_codigo)) {
    $updateSQL = sprintf("UPDATE categoriaplato SET imo_codigo=%s WHERE cat_codigo=%s",
                         GetSQLValueString($imo_codigo, "int"),
                         GetSQLValueString($cat_codigo, "int"));
    $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());

  // Si cbe_codigo es válido
  } elseif (!empty($cbe_codigo) && is_numeric($cbe_codigo)) {
    $updateSQL = sprintf("UPDATE categoriabebida SET imo_codigo=%s WHERE cbe_codigo=%s",
                         GetSQLValueString($imo_codigo, "int"),
                         GetSQLValueString($cbe_codigo, "int"));
    $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());
  }

  // Redirección con parámetros deseados (pero SIN MM_update)
  $params = "categorias=$categorias";
  if ($cat_codigo) {
    //$params .= "&categorias=$categorias";
  } elseif ($cbe_codigo) {
    //$params .= "&categorias=$categorias";
  }

  $updateGoTo = "online-diseno.php?$params";
  header("Location: $updateGoTo");
  exit;
}








mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultavariable = "SELECT *  FROM variable where var_codigo=1";
$consultavariable = mysql_query($query_consultavariable, $conexion_restaurant) or die(mysql_error());
$row_consultavariable = mysql_fetch_assoc($consultavariable);
$totalRows_consultavariable = mysql_num_rows($consultavariable);


//MOSTRAR CATEGORIAS LIST
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscategoriaproductos = "SELECT * FROM categoriaplato INNER JOIN plato ON categoriaplato.cat_codigo=plato.cat_codigo WHERE  plato.pla_estado=1 GROUP BY plato.cat_codigo ORDER BY cat_nombre ASC";
$datoscategoriaproductos = mysql_query($query_datoscategoriaproductos, $conexion_restaurant) or die(mysql_error());
$row_datoscategoriaproductos = mysql_fetch_assoc($datoscategoriaproductos);
$totalRows_datoscategoriaproductos = mysql_num_rows($datoscategoriaproductos);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscategoriaproductos2 = "SELECT * FROM categoriaplato INNER JOIN plato ON categoriaplato.cat_codigo=plato.cat_codigo WHERE  plato.pla_estado=1 and categoriaplato.cat_nombre='".$categorias."'  GROUP BY plato.cat_codigo ORDER BY cat_nombre ASC";
$datoscategoriaproductos2 = mysql_query($query_datoscategoriaproductos2, $conexion_restaurant) or die(mysql_error());
$row_datoscategoriaproductos2 = mysql_fetch_assoc($datoscategoriaproductos2);
$totalRows_datoscategoriaproductos2 = mysql_num_rows($datoscategoriaproductos2);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscategoriaproductos2b = "SELECT * FROM categoriabebida INNER JOIN bebida ON categoriabebida.cbe_codigo=bebida.cbe_codigo WHERE  bebida.beb_estado=1 and categoriabebida.cbe_nombre='".$categorias."'  GROUP BY bebida.beb_codigo ORDER BY cbe_nombre ASC";
$datoscategoriaproductos2b = mysql_query($query_datoscategoriaproductos2b, $conexion_restaurant) or die(mysql_error());
$row_datoscategoriaproductos2b = mysql_fetch_assoc($datoscategoriaproductos2b);
$totalRows_datoscategoriaproductos2b = mysql_num_rows($datoscategoriaproductos2b);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscategoriaproductosb = "SELECT * FROM categoriabebida INNER JOIN bebida ON categoriabebida.cbe_codigo=bebida.cbe_codigo WHERE  bebida.beb_estado=1 GROUP BY bebida.cbe_codigo ORDER BY cbe_nombre ASC";
$datoscategoriaproductosb = mysql_query($query_datoscategoriaproductosb, $conexion_restaurant) or die(mysql_error());
$row_datoscategoriaproductosb = mysql_fetch_assoc($datoscategoriaproductosb);
$totalRows_datoscategoriaproductosb = mysql_num_rows($datoscategoriaproductosb);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosiconosb2 = "SELECT * FROM  iconocategoriaonline INNER JOIN iconosonline  ON iconocategoriaonline.icm_codigo=iconosonline.imo_codigo where iconocategoriaonline.icm_codigo=1 GROUP BY iconosonline.imo_codigo  ORDER BY icm_nombre ASC ";
$datosiconosb2 = mysql_query($query_datosiconosb2, $conexion_restaurant) or die(mysql_error());
$row_datosiconosb2 = mysql_fetch_assoc($datosiconosb2);
$totalRows_datosiconosb2 = mysql_num_rows($datosiconosb2);




mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosproductosdetalle = sprintf("SELECT * FROM categoriaplato WHERE cat_nombre='".$categorias."'");
$datosproductosdetalle = mysql_query($query_datosproductosdetalle, $conexion_restaurant) or die(mysql_error());
$row_datosproductosdetalle = mysql_fetch_assoc($datosproductosdetalle);
$totalRows_datosproductosdetalle = mysql_num_rows($datosproductosdetalle);
//echo $row_datosproductosdetalle["cat_nombre"]; 

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosproductosdetalle2 = sprintf("SELECT * FROM categoriabebida WHERE cbe_nombre='".$categorias."'");
$datosproductosdetalle2 = mysql_query($query_datosproductosdetalle2, $conexion_restaurant) or die(mysql_error());
$row_datosproductosdetalle2 = mysql_fetch_assoc($datosproductosdetalle2);
$totalRows_datosproductosdetalle2 = mysql_num_rows($datosproductosdetalle2);
//echo $row_datosproductosdetalle2["cbe_nombre"]; 
?>
<!DOCTYPE html>
<html lang="es"><!-- InstanceBegin template="/Templates/principal.dwt.php" codeOutsideHTMLIsLocked="false" -->
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <!-- InstanceBeginEditable name="doctitle" -->
    <title>Restaurant</title>
    <!-- InstanceEndEditable -->
  <!-- Bootstrap -->
  <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="css/extra.css" rel="stylesheet">
<link href="css/app.css" rel="stylesheet">
<?php include("includes/findehead.php"); ?>
    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
  <!-- InstanceBeginEditable name="head" -->
<!-- InstanceEndEditable -->
</head>
  <body class="ng-scope">
  <!-- InstanceBeginEditable name="Contenido" -->
  <?php include("includes/postbody.php"); ?>
  
  <div class="subtop"><div class="subtop-wrapper"></div></div>





<ert-online-menu class="ng-scope  ng-isolate-scope ">
   <div id="body">
  <main>

  <div class="wrapper-title"><div class="content"><h1><span>Tienda Online</span></h1></div></div>
<div class="wrapper">
  <?php include("includes/sidebar-online.php"); ?>
 <div class="content">


<form action="<?php echo $editFormAction; ?>" name="form6" class="form-horizontal" id="form6" method="post">
<div class="settings-module">
   <h4>LOGO MENU ONLINE Y MENU QR</h4>
   <div class="settings-wrapper">
      <div class="settings-box">
         <h5>Logo para Menú Online y Menú QR</h5>
         <p>Elije el logo  que deseas utilizar para mostrar en la tienda online. Puedes dejarlo en blanco para no mostrar ningún logo, por defecto se mostrará el nombre del Restaurante.</p>
 

   <div class="logo-settings">
      
      <ul class="list edit">
 
         <li class="">
            <!-- ngIf: valueOnlineMenu.logo.url --> <!-- ngIf: valueOnlineMenu.logo.url && !newLogo.preview --> <!-- ngIf: newLogo.preview --><img id="previewLogo"  class="ng-scope   " src="<?php
        if (!empty($row_consultavariable['var_logomenuonline'])) {
            echo 'imagenes/logos/' . $row_consultavariable['var_logomenuonline'];
        } else {
            echo 'imagenes/no-image.png';
        }
     ?>"><!-- end ngIf: newLogo.preview -->
         </li>

      </ul>

   </div>



         <ul class="list edit">

            <li><label class="item">

 <input  type="text" required value="<?php echo htmlentities($row_consultavariable['var_logomenuonline'], ENT_COMPAT, 'utf-8'); ?>" name="var_logomenuonline" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty" id="var_logomenuonline" size="50" readonly="readonly">
<button class="button-icon ng-isolate-scope" style="margin-left: 2.2rem;padding-right: 6px;padding-left: 8px;" title="" id="button" type="button" onclick="javascript:subirimagen();"><span class="icon icon-plus"></span></button>
 <a class="link" title="Eliminar Imagen" id="buttoneli"><span>Eliminar</span></a>
 </label></li>
       
  <div class="panel-body photos-section">
    <div class="row">
      <div class="col-lg-4 text-center">
      </div>
         </ul>


         <div class="button-container        " ><button  id="myButtonmenu"  data-loading-text="Cargando..." class="button ng-isolate-scope"  autocomplete="on" disabled="">Guardar</button></div>
      </div>
   </div>
</div>
<input type="hidden" name="MM_update" value="form6">

</form>



<form action="<?php echo $editFormAction; ?>" name="form7" class="form-horizontal" id="form7" method="post">
<div class="settings-module">
   <h4>Foto de portada MENU ONLINE Y MENU QR</h4>
   <div class="settings-wrapper">
      <div class="settings-box">
         <h5>Foto de Portada para Menú Online y Menú QR</h5>
         <p>Elije la foto de portada que deseas utilizar para mostrar en la tienda online. Puedes dejarlo en blanco para no mostrar ningúna foto</p>

<div class="background-image-settings"><ul class="list"><li class=""><!-- ngIf: valueOnlineMenu.backgroundImage.url && !newBackgroundImage.preview --> <!-- ngIf: newBackgroundImage.preview --><img id="previewPortada"  class="ng-scope " src="<?php if ((isset($row_consultavariable['var_portadamenuonline'])) && ($row_consultavariable['var_portadamenuonline']!="")) { ?>imagenes/portadas/<?php echo $row_consultavariable['var_portadamenuonline']; ?><?php } ?>"><!-- end ngIf: newBackgroundImage.preview --> <!-- ngIf: valueOnlineMenu.backgroundImage.url --></li></ul></div>

       
         <ul class="list edit">
            
            <li><label class="item">

 <input  type="text" required value="<?php echo htmlentities($row_consultavariable['var_portadamenuonline'], ENT_COMPAT, 'utf-8'); ?>" name="var_portadamenuonline" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty" id="var_portadamenuonline" size="50" readonly="readonly">
<button class="button-icon ng-isolate-scope" style="margin-left: 2.2rem;padding-right: 6px;padding-left: 8px;" title="" id="button2" type="button" onclick="javascript:subirimagen2();"><span class="icon icon-plus"></span></button>
 <a class="link" title="Eliminar Imagen" id="buttoneli2"><span>Eliminar</span></a>
 </label></li>
       
  <div class="panel-body photos-section">
    <div class="row">
      <div class="col-lg-4 text-center">
        <div class="profile_pic_container picture-main space-sm-2 space-md-2">
          <div class="media-photo profile-pic-background">


          </div>

         
        </div>
      </div>

         </ul>



         <div class="button-container        " ><button  id="myButtonmenu2"  data-loading-text="Cargando..." class="button ng-isolate-scope"  autocomplete="on" disabled="">Guardar</button></div>
      </div>
   </div>
</div>
<input type="hidden" name="MM_update" value="form7">

</form>


<form action="<?php echo $editFormAction; ?>" name="form1"  id="form1" method="get" class="ng-pristine  ng-valid  ng-valid-required " autocomplete="off"  >
<div class="settings-module      " ng-show="showDesignConfig">
   <h4 id="select-category" class="ng-binding ">ICONOS DE CATEGORIAS</h4>
   <div class="settings-wrapper">
      <div class="settings-box">
         <h5 class="ng-binding ">Cambiar íconos de las categorías</h5>
         <p class="ng-binding " <?php if ($categorias==$row_datoscategoriaproductosb['cbe_nombre']) {echo "SELECTED";} ?>>Elige un ícono representativo para las categorías de productos de tu tienda.</p>
         <form name="settingsOnlineMenuCategoryIconForm" class="ng-pristine  ng-valid ">
            <ul class="list">
               <li>
                  <select class="wide ng-valid ng-not-empty ng-dirty ng-valid-parse   ng-touched  "  name="categorias" id="bs-prodscatonline">
                 <optgroup label="Categorías"> </optgroup>
                     <option value="Nada" class="ng-binding   " selected="selected">-- elegir --</option>
                     <?php do  { ?>
   <?php if ($totalRows_datoscategoriaproductosb > 0) { // Show if recordset not empty ?>
             
                       <option value="<?php echo $row_datoscategoriaproductosb['cbe_nombre']?>"  <?php if ($categorias==$row_datoscategoriaproductosb['cbe_nombre']) {echo "SELECTED";} ?>><?php echo $row_datoscategoriaproductosb['cbe_nombre']?></option>
<?php } else{ ?><?php }?><?php } while ($row_datoscategoriaproductosb = mysql_fetch_assoc($datoscategoriaproductosb)); ?>
                           <!----><!----><!----><!---->
                                                    <?php do  { ?>
   <?php if ($totalRows_datoscategoriaproductos > 0) { // Show if recordset not empty ?>
            

                       <option value="<?php echo $row_datoscategoriaproductos['cat_nombre']?>" <?php if ($categorias==$row_datoscategoriaproductos['cat_nombre']) {echo "SELECTED";} ?>><?php echo $row_datoscategoriaproductos['cat_nombre']?></option>
<?php } else{ ?><?php }?><?php } while ($row_datoscategoriaproductos = mysql_fetch_assoc($datoscategoriaproductos)); ?>
                       

                  </select>
               </li>


               <li class="ng-scope " id="contenedoriconos"><label class="category-label"><span ><ert-category-icon  class="ng-isolate-scope "><span class="category-icon"><div class="registros" id="agrega-registrosparaonline"></div><div id="ocultate">  
<?php 
// Si hay datos en categoriaplato
if ($totalRows_datoscategoriaproductos2 > 0) {
    echo ($categorias == $row_datoscategoriaproductos2['cat_nombre']) 
        ? ObtenertextoOnlineSVG2($row_datoscategoriaproductos2['imo_codigo'])
        : $row_datosiconosb2['imo_text'];

// Si no hay datos en categoriaplato pero sí en categoriabebida
} elseif ($totalRows_datoscategoriaproductos2b > 0) {
    echo ($categorias == $row_datoscategoriaproductos2b['cbe_nombre']) 
        ? ObtenertextoOnlineSVG2($row_datoscategoriaproductos2b['imo_codigo']) 
        : $row_datosiconosb2['imo_text'];

// Si no hay ningún dato GET enviado (ni cat_codigo ni cbe_codigo)
} elseif (empty($_GET['cat_codigo']) && empty($_GET['cbe_codigo'])) {
    echo $row_datosiconosb2['imo_text'];
}
?>


                       
</div></span></ert-category-icon></span>

               <span><a class="link"  data-toggle="modal" data-target="#myModalicon" id="bs-prodscatonline2">Cambiar ícono</a></span></label></li>
               <!-- ngIf: productCategory -->
            </ul>





      </div>

 

<div class="modal " id="myModalicon" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" style="padding-left: 0!important;">
  <div class="modal-dialog overlay" role="document" style="padding-left: 0!important;">
    
    <?php include("generar-vista-iconos-online.php"); ?>
       

     
    </div>
  </div>
</div>
<input type="hidden" name="MM_update" value="form1">
         </form>

 

</div></main></div></ert-online-menu>
<script>
    // Esperar a que el DOM esté listo
    document.addEventListener('DOMContentLoaded', function () {
        // Obtener el elemento select y el div a ocultar
        var selectElement = document.getElementById('bs-prodscatonline');
        var contenedorIconos = document.getElementById('contenedoriconos');

        // Función que oculta o muestra el div según la opción seleccionada
        selectElement.addEventListener('change', function () {
            if (selectElement.value === "Nada") {
                contenedorIconos.style.display = 'none'; // Ocultar
            } else {
                contenedorIconos.style.display = 'block'; // Mostrar
            }
        });

        // Verificar el estado inicial del select al cargar la página
        if (selectElement.value === "Nada") {
            contenedorIconos.style.display = 'none'; // Si la opción es "Nada", ocultar
        } else {
            contenedorIconos.style.display = 'block'; // Si no, mostrar
        }
    });
</script>



      <script>
document.getElementById('bs-prodscatonline').addEventListener('change', function () {
  const valor = this.value;
  const liMostrar = document.getElementById('mostrar');

  if (valor === "") {
    liMostrar.style.display = "none";
  } else {
    liMostrar.style.display = "";
  }
});


$(document).ready(function () {
  function activarBotonMenu() {
    $('#myButtonmenu').removeAttr('disabled');
  }

  function activarBotonMenu2() {
    $('#myButtonmenu2').removeAttr('disabled');
  }

  $('#buttoneli').click(function () {
    $('#button').removeAttr('disabled');
    $('#var_logomenuonline').val('');
    activarBotonMenu();
  });

  $('#buttoneli2').click(function () {
    $('#button2').removeAttr('disabled');
    $('#var_portadamenuonline').val('');
    activarBotonMenu2();
  });

  // Subida de imagen: logo
  window.subirimagen = function () {
    const w = 700, h = 480;
    const left = (screen.width - w) / 2;
    const top = (screen.height - h) / 2;
    const opts = `width=${w},height=${h},left=${left},top=${top},scrollbars=yes,resizable=yes`;

    const popup = window.open('gestionimagenlogomenuonline.php', 'remote', opts);
    if (popup) popup.focus();

    activarBotonMenu(); // Solo activa myButtonmenu
  };

  // Subida de imagen: portada
  window.subirimagen2 = function () {
    const w = 700, h = 480;
    const left = (screen.width - w) / 2;
    const top = (screen.height - h) / 2;
    const opts = `width=${w},height=${h},left=${left},top=${top},scrollbars=yes,resizable=yes`;

    const popup = window.open('gestionimagenportadamenuonline.php', 'remote', opts);
    if (popup) popup.focus();

    activarBotonMenu2(); // Solo activa myButtonmenu2
  };
});


    
</script>
  <?php include("includes/prepie.php"); ?>

<script src="bootstrap/js/jquery-1.11.3.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>

     <script src="js/myjava.js"></script>
  <?php include("includes/pie.php"); ?>
  <!-- InstanceEndEditable -->
  </body>
<!-- InstanceEnd --></html>