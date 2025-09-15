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
<?php require_once('Connections/conexion_restaurant.php'); include('Connections/conexion.php');?>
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

if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form1")) {
  $updateSQL = sprintf("UPDATE plato SET  cat_codigo=%s,pla_nombre=%s, pla_descripcion=%s, pla_imagen=%s, pla_precio=%s,pla_costo=%s, pla_control=%s, pla_vender=%s, pla_estado=%s, ico_codigo=%s, col_codigo=%s, pla_menu=%s, coc_codigo=%s, pla_cocina=%s,pla_menuqr=%s,pla_timepreparacion=%s  WHERE pla_codigo=%s",
                       GetSQLValueString($_POST['cat_codigo'], "int"),
                         GetSQLValueString($_POST['pla_nombre'], "text"),
                       GetSQLValueString($_POST['pla_descripcion'], "text"),
                       GetSQLValueString($_POST['pla_imagen'], "text"),
                       GetSQLValueString($_POST['pla_precio'], "double"),
                       GetSQLValueString($_POST['pla_costo'], "double"),   
                       GetSQLValueString($_POST['pla_control'], "int"),
                        GetSQLValueString($_POST['pla_vender'], "int"),
                       GetSQLValueString($_POST['pla_estado'], "int"),
                       GetSQLValueString($_POST['ico_codigo'], "int"),
                       GetSQLValueString($_POST['col_codigo'], "int"),
                       GetSQLValueString($_POST['pla_menu'], "int"),
                       GetSQLValueString($_POST['coc_codigo'], "int"),
                       GetSQLValueString($_POST['pla_cocina'], "int"),
                       GetSQLValueString($_POST['pla_menuqr'], "int"),
                       GetSQLValueString($_POST['pla_timepreparacion'], "int"),
                       GetSQLValueString($_POST['pla_codigo'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());

  $updateGoTo = "productoslista.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}


if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form2")) {
  $insertSQL = sprintf("INSERT INTO ingredienteproducto (ing_codigo, pla_codigo, ipr_cantidad) VALUES (%s, %s, %s)",
                       GetSQLValueString($_POST['ing_codigo'], "int"),
                       GetSQLValueString($_POST['pla_codigo'], "int"),
                       GetSQLValueString($_POST['ipr_cantidad'], "double"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($insertSQL, $conexion_restaurant) or die(mysql_error());


$sqli=mysql_query("UPDATE ingrediente SET flg_del= 1  WHERE ing_codigo='".$_POST['ing_codigo']."'");
  $insertGoTo = "productoslista.php?categoriaproducto=".$_GET["categoriaproducto"]."&recordID=".$_GET['recordID']."";
  
  
  header(sprintf("Location: %s", $insertGoTo));
}

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosvariablesproact = sprintf("SELECT var_listarproinactivos FROM variable WHERE var_codigo = 1");
$datosvariablesproact = mysql_query($query_datosvariablesproact, $conexion_restaurant) or die(mysql_error());
$row_datosvariablesproact = mysql_fetch_assoc($datosvariablesproact);
$totalRows_datosvariablesproact = mysql_num_rows($datosvariablesproact);



//CODIGO PARA ACTUALIZAR ESTADO PRODUTOS
if(isset($_POST['update']))
{
if(empty($_POST['actualizar']))
  {
    echo "No se ha seleccionado ningun ";
  }
  else
  {
    foreach ($_POST['actualizar'] as $id_actualizar )
     {
    $actualizarProductos=$con->query("UPDATE plato SET pla_estado = 1 where pla_codigo='$id_actualizar'");  
//echo("<script>location.href = 'productoslista.php?categoriaproducto=".$row_datosplatoscat['cat_codigo']."';</script>");
 //header("Content-Type: text/html; charset=UTF-8");
 // print "<meta http-equiv=Refresh content=\"2 ; url=tu_pagina.php\">";  window.location.reload(true);
    }

  } 
}
//CODIGO PARA ACTUALIZAR ESTADO PRODUTOS
if(isset($_POST['updateoff']))
{
if(empty($_POST['actualizar']))
  {
    echo "No se ha seleccionado ningun ";
  }
  else
  {
    foreach ($_POST['actualizar'] as $id_actualizar )
     {
    $actualizarProductos=$con->query("UPDATE plato SET pla_estado = 0 where pla_codigo='$id_actualizar'");  
//echo("<script>location.href = 'productoslista.php?categoriaproducto=".$row_datosplatoscat['cat_codigo']."';</script>");
 //header("Content-Type: text/html; charset=UTF-8");
 // print "<meta http-equiv=Refresh content=\"2 ; url=tu_pagina.php\">";  window.location.reload(true);
    }

  } 
}
//CODIGO PARA ACTUALIZAR ESTADO PRODUTOS

$varDato_datosplatoscat = "0";
if (isset($_GET["categoriaproducto"])) {
  $varDato_datosplatoscat = $_GET["categoriaproducto"];
}

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosplatoscat = sprintf("SELECT * FROM plato INNER JOIN categoriaplato ON plato.cat_codigo=categoriaplato.cat_codigo WHERE plato.cat_codigo=%s and plato.pla_estado=1 ORDER BY plato.pla_estado=0, plato.pla_nombre ASC", GetSQLValueString($varDato_datosplatoscat, "int"));
$datosplatoscat = mysql_query($query_datosplatoscat, $conexion_restaurant) or die(mysql_error());
$row_datosplatoscat = mysql_fetch_assoc($datosplatoscat);
$totalRows_datosplatoscat = mysql_num_rows($datosplatoscat);

//MOSTRAR PLATOS ACTIVOS UNICAMENTE
$varDato_datosplatoscatact = "0";
if (isset($_GET["categoriaproducto"])) {
  $varDato_datosplatoscatact = $_GET["categoriaproducto"];
}

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosplatoscatact = sprintf("SELECT * FROM plato INNER JOIN categoriaplato ON plato.cat_codigo=categoriaplato.cat_codigo WHERE plato.cat_codigo=%s  ORDER BY plato.pla_estado=0, plato.pla_nombre ASC", GetSQLValueString($varDato_datosplatoscatact, "int"));
$datosplatoscatact = mysql_query($query_datosplatoscatact, $conexion_restaurant) or die(mysql_error());
$row_datosplatoscatact = mysql_fetch_assoc($datosplatoscatact);
$totalRows_datosplatoscatact = mysql_num_rows($datosplatoscatact);



$varDato_datosplatos = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosplatos = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosplatos = sprintf("SELECT * FROM plato INNER JOIN categoriaplato ON plato.cat_codigo=categoriaplato.cat_codigo WHERE plato.pla_codigo=%s", GetSQLValueString($varDato_datosplatos, "int"));
$datosplatos = mysql_query($query_datosplatos, $conexion_restaurant) or die(mysql_error());
$row_datosplatos = mysql_fetch_assoc($datosplatos);
$totalRows_datosplatos = mysql_num_rows($datosplatos);







mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscategoriaproductos = "SELECT * FROM categoriaplato ORDER BY cat_nombre ASC";
$datoscategoriaproductos = mysql_query($query_datoscategoriaproductos, $conexion_restaurant) or die(mysql_error());
$row_datoscategoriaproductos = mysql_fetch_assoc($datoscategoriaproductos);
$totalRows_datoscategoriaproductos = mysql_num_rows($datoscategoriaproductos);




mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosplatoselec = "SELECT * FROM plato ORDER BY pla_nombre ASC";
$datosplatoselec = mysql_query($query_datosplatoselec, $conexion_restaurant) or die(mysql_error());
$row_datosplatoselec = mysql_fetch_assoc($datosplatoselec);
$totalRows_datosplatoselec = mysql_num_rows($datosplatoselec);

$productos = "SELECT * FROM plato ORDER BY pla_nombre ASC";
$queryProductos =$con->query($productos);


//ACTUALIZACION 21/04/2024
$categorias=0;
$categoriaproducto=0;
if ( isset($_GET['categoriaproducto'] ) ){
   $categorias = $_GET['categoriaproducto'];
} else {
   $categorias = '';
}

//MOSTRAR CATEGORIAS LIST
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscategoriaproductos1 = "SELECT * FROM categoriaplato INNER JOIN plato ON categoriaplato.cat_codigo=plato.cat_codigo WHERE  plato.pla_estado=1 and categoriaplato.cat_codigo='".$categorias."' GROUP BY plato.cat_codigo ORDER BY cat_nombre ASC";
$datoscategoriaproductos1 = mysql_query($query_datoscategoriaproductos1, $conexion_restaurant) or die(mysql_error());
$row_datoscategoriaproductos1 = mysql_fetch_assoc($datoscategoriaproductos1);
$totalRows_datoscategoriaproductos1 = mysql_num_rows($datoscategoriaproductos1);


?>

<?php


 if($_SESSION['MM_IdRol'] == "3" or $_SESSION['MM_IdRol'] == "4") 
            { 
             header ("Location: acceso-prohibido.php");
            } 
            else
            { 
                
            } 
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
  <body>
  <!-- InstanceBeginEditable name="Contenido" -->
  <?php include("includes/postbody.php"); ?>
  
  <script>
$(document).ready(function() {
    $('a[data-confirm]').click(function(ev) {
        var href = $(this).attr('href');

        if (!$('#dataConfirmModal').length) {
            $('body').append('<div class="modal " id="dataConfirmModal" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="confirm  overlay" role="document" style="padding-left: 0!important;"><div class="overlay" ><div class="dialog"><div class="dialog-title"><strong class="ng-binding ">Confirmación </strong><button class="button-icon button-simple" ng-click="onCancel()"><span class="icon icon-x"></span></button></div><form name="form" novalidate="" class="ng-pristine  ng-valid  ng-submitted "><div class="dialog-content"><div class="ng-transclude">¿Seguro desea eliminar este producto?</div></div><div class="button-container"><a class="button button-action" id="dataConfirmOK">Aceptar</a> <button class="button button-light" data-dismiss="modal" aria-hidden="true">Cancelar</button></div></form></div></div></div></div>');
        } 
        $('#dataConfirmModal').find('.modal-body').text($(this).attr('data-confirm'));
        $('#dataConfirmOK').attr('href', href);
        $('#dataConfirmModal').modal({show:true});
        return false;
    });
});
</script>

 <script>
$(document).ready(function() {
    $('a[data-confirmm]').click(function(ev) {
        var href = $(this).attr('href');

        if (!$('#dataConfirmModal').length) {
            $('body').append('<div class="modal " id="dataConfirmModal" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="modal-dialog overlay" role="document" style="padding-left: 0!important;"><div class="overlay" ><div class="dialog dialog-alert"><div class="dialog-title"><strong  class="ng-binding  ng-scope ">ELIMINAR PRODUCTO</strong><button class="button-icon button-simple" data-dismiss="modal"></button></div><form name="form" novalidate="" class="ng-pristine  ng-valid  ng-submitted "><div class="dialog-content"><div class="icon icon-x" ng-class="{ &quot;icon-x&quot;: isError, &quot;icon-alert&quot;: !isError}"></div><div class="ng-transclude"><p class="error ng-scope ">El producto no puede ser eliminado, es posible que esté añadido como producto de un combo o bien ya ha sido adicionado en ventas.</p></div></div><div class="button-container"><button class="button button-action"  data-dismiss="modal">Aceptar</button></div></form></div></div></div></div>');
        } 
        $('#dataConfirmModal').find('.modal-body').text($(this).attr('data-confirm'));
        $('#dataConfirmOK').attr('href', href);
        $('#dataConfirmModal').modal({show:true});
        return false;
    });
});
</script>
  <!-- MUESTRA MODAL PARA CONFIRMACIONES 06/04/2024-->
<?php
$cat_codigo = isset($row_datosplatoscat['cat_codigo']) ? $row_datosplatoscat['cat_codigo'] : '';
if (
  strpos($fullUrl, "productoslista.php?categoriaproducto=$cat_codigo?confirm-fail") === 0
) {
?>
<ert-alert-dialog caption="Error" icon-class="icon-x" ng-show="errorDialog" on-accept="errorDialog = false" class="ng-isolate-scope">
  <div class="overlay">
    <div class="dialog dialog-alert">
      <div class="dialog-title"><strong class="ng-binding">Error</strong></div>
      <form method="post" action="productoslista.php?categoriaproducto=<?php echo $cat_codigo ?>" class="ng-pristine ng-valid">
        <div class="dialog-content">
          <div class="icon icon-x" ng-class="iconClass || 'icon-alert'"></div>
          <div class="ng-transclude">
            <ng-messages for="errors" class="ng-scope">
              <p>En la hoja de Productos (Posibles errores):</p>
              <p class="error ng-binding ng-scope"><strong>- La categoría del producto no puede estar en blanco.</strong></p>
              <p class="error ng-binding ng-scope"><strong>- El nombre del producto no puede estar en blanco.</strong></p>
              <p class="error ng-binding ng-scope"><strong>- Los nombres de los productos y categoría no pueden ser iguales.</strong></p>
            </ng-messages>
          </div>
        </div>
        <div class="button-container">
          <button class="button button-action ng-isolate-scope" data-dismiss="modal" aria-hidden="true">Aceptar</button>
        </div>
      </form>
    </div>
  </div>
</ert-alert-dialog>
<?php } else { ?>
<!-- Aquí tu contenido alternativo del else si aplica -->
<?php } ?>


<?php
$cat_codigo = isset($row_datosplatoscat['cat_codigo']) ? $row_datosplatoscat['cat_codigo'] : '';
if (
  strpos($fullUrl, "productoslista.php?categoriaproducto=$cat_codigo?confirm-ok") !== false
) {
?>
<ert-alert-dialog caption="¡Eliminación exitosa!" icon-class="icon-check" class="ng-isolate-scope">
  <div class="modal-dialog overlay" role="document" aria-labelledby="myModalLabel">
    <div class="dialog dialog-alert">
      <div class="dialog-title"><strong class="ng-binding">Importación exitosa!</strong></div>
      <form method="post" action="productoslista.php?categoriaproducto=<?php echo $cat_codigo ?>" class="ng-pristine ng-valid">
        <div class="dialog-content">
          <div class="icon icon-check" ng-class="iconClass || 'icon-alert'"></div>
          <div class="ng-transclude">
            <p class="ng-scope">¡El archivo se ha importado correctamente!</p>
          </div>
        </div>
        <div class="button-container">
          <button class="button button-action ng-isolate-scope" data-dismiss="modal" onclick="CerrarModal('/cancel/')">Aceptar</button>
        </div>
      </form>
    </div>
  </div>
</ert-alert-dialog>
<?php } else { ?>
<!-- Aquí puedes colocar contenido alternativo si deseas -->
<?php } ?>

  <!-- MUESTRA MODAL PARA CONFIRMACIONES 06/04/2024-->

  <div class="subtop"><div class="subtop-wrapper"><ul class="subtop-tabs" style="height: 4rem;">

  <li ert-can="list_products" ui-sref-active="active" class="ng-isolate-scope active"><a ng-click="resetSearch()" ui-sref="products" href="productoslista.php"><span>Platos</span></a></li>
  <li ert-can="list_products" ui-sref-active="active" class="ng-isolate-scope "><a ng-click="resetSearch()" ui-sref="products" href="productoslistabebidas.php"><span>Bebidas</span></a></li>
    <li  class="ng-isolate-scope "><a ng-click="resetSearch()" ui-sref="products" href="categorias.php"><span>Cat. de Productos</span></a></li>
<li ert-can="list_ingredients" ui-sref-active="active" class="ng-isolate-scope "><a ng-click="resetIngredientSearch()" ui-sref="ingredients" href="ingredientes.php"><span>Ingredientes</span></a></li>
<li ert-can="list_product_categories" ui-sref-active="active" class="ng-isolate-scope"><a ui-sref="ingredientCategories" href="categoriaingredientes.php"><span>Cat. de Ingredientes</span></a></li>
  <li ert-can="list_stock" ui-sref-active="active" class="ng-isolate-scope"><a ui-sref="stock" href="control-stock.php"><span>Control de Stock</span></a></li><li ert-can-state="cashMovements" ui-sref-active="active" class="ng-isolate-scope"><a ui-sref="cashMovements" href="movimientos-stock.php"><span>Movimientos de Stock</span></a></li></ul></div></div>
  
  <ert-products-v2 class="ng-scope  ng-isolate-scope ">
  
  <div id="body">
  




<main><div class="wrapper-title"><div class="content"><ert-ingredients-header class="ng-isolate-scope "><h1><span>Platos </span><button class="button button-action"  data-toggle="modal" data-target="#myModalimport" ><span class="ng-binding ">Importar menú</span></button>
<button class="button ng-isolate-scope " ert-can="create_ingredients" <?php if (isset($_GET["recordID"]) ) { echo "disabled";}else {} ?> id="div-btnproductoslista" ><span class="icon icon-plus"></span> <span>Nuevo Plato</span></button><form method="post"><div class="registros" id="ocultarBotonProductos"><button class="button ng-isolate-scope " type="submit" name="update"  disabled id="divbtnproductoslistaoncheck" ><span class="icon icon-check"></span> <span>Activar Productos</span></button><button class="button ng-isolate-scope " type="submit" name="updateoff" disabled id="divbtnproductoslistaoffcheck" ><span class="icon icon-x"></span> <span>Desactivar Productos</span></button></div><div class="registros" id="mostrarBotonProductos"></div><div ert-can="export_ingredients" class="ng-isolate-scope "></div></h1></ert-ingredients-header></div></div><div class="wrapper"><div class="sidebar"><ert-ingredients-sidebar ingredient-search="ingredientSearch" items="ingredientCategories" model="ingredientCategory" class="ng-isolate-scope "><ul><!-- ngRepeat: item in items | object2Array | orderBy:"name" -->

      <?php do { ?>




<li  class="ng-scope <?php
$cat_codigo = $row_datoscategoriaproductos['cat_codigo'];
$pla_codigo = $row_datosplatos['pla_codigo'];

if (
  strpos($fullUrl, "productoslista.php?categoriaproducto=$cat_codigo") !== false ||
  strpos($fullUrl, "productoslista.php?categoriaproducto=$cat_codigo&recordID=$pla_codigo") !== false
) {
  echo "active";
} else {
  echo "";
}
?>
"><a href="productoslista.php?categoriaproducto=<?php echo $row_datoscategoriaproductos['cat_codigo']; ?>"><span class="ng-binding "><?php echo $row_datoscategoriaproductos['cat_nombre']; ?></span></a></li>

  <?php } while ($row_datoscategoriaproductos = mysql_fetch_assoc($datoscategoriaproductos)); ?>

</ul></ert-ingredients-sidebar></div><div class="content"><ert-ingredients-table ingredient-category="ingredientCategory" ingredient-search="ingredientSearch" ingredients="ingredients" class="ng-isolate-scope ">





<div class="data-header">
<!-- MUESTRA BUSCADOR POR CATEGORIA O PRODUCTOS 18/04/2024-->
<?php
$fullUrl = $_SERVER['REQUEST_URI'];
$currentPage = basename(parse_url($fullUrl, PHP_URL_PATH));

// Definir condiciones para mostrar buscadores
$esPaginaGeneral = ($currentPage == 'productoslista.php') && (strpos($fullUrl, '?') === false);
$esPaginaPorCategoria = isset($_GET['categoriaproducto']) || isset($_GET['recordID']);
?>

<!-- MUESTRA BUSCADOR GENERAL -->
<?php if ($esPaginaGeneral) { ?>
<ert-products-search focus="focus.onProductsSearch" ng-show="!productCategory" search-string="search" class="ng-isolate-scope">
  <div class="data-filter">
    <div class="data-filter-search">
      <label ng-class="{ active: searchString }">
        <span class="icon icon-search"></span>
        <span class="ng-binding">Buscar en todas las categorías: </span>
        <input class="input ng-pristine ng-valid ng-isolate-scope ng-empty ng-touched" name="productoall" type="text" autofocus id="bs-prodsproductosall" autocomplete="off">
        <input type="hidden" name="categorias" id="bs-prodscat" value="" />
      </label>
    </div>
  </div>
</ert-products-search>
<?php } ?>

<!-- MUESTRA BUSCADOR POR CATEGORÍA -->
<?php if ($esPaginaPorCategoria) { ?>
<ert-products-filter filter-string="search" focus="focus.onProductsFilter" ng-show="productCategory" class="ng-isolate-scope ng-hide">
  <div class="data-filter">
    <div class="data-filter-icon">
      <div class="icon icon-filter"></div>
    </div>
    <div class="data-filter-controls">
      <div class="data-filter-search">
        <label ng-class="{ active: filterString }">
          <span class="icon icon-search"></span>
          <span class="ng-binding">Filtrar por producto: </span>
          <input class="input ng-pristine ng-valid ng-isolate-scope ng-empty ng-touched" name="productoall" type="text" autofocus id="bs-prodsproductosall" autocomplete="off">
        </label>

        <label style="display: none!important;">
          <select name="categorias" id="bs-prodscat" class="input ng-pristine ng-valid ng-empty ng-touched">
            <option value="" id="catpro">
              <?php if ($_GET['categoriaproducto'] == 0) {
                echo "Todas las categorías";
              } else {
                echo "Todos";
              } ?>
            </option>
            <optgroup label="Categorías">
              <?php if ($totalRows_datoscategoriaproductos1 > 0) {
                do { ?>
                  <option value="<?php echo $row_datoscategoriaproductos1['cat_nombre'] ?>" <?php if ($categorias == $_GET['categoriaproducto']) {
                                                                                              echo "SELECTED";
                                                                                            } ?>>
                    <?php echo $row_datoscategoriaproductos1['cat_nombre'] ?>
                  </option>
              <?php } while ($row_datoscategoriaproductos1 = mysql_fetch_assoc($datoscategoriaproductos1));
              } ?>
            </optgroup>
          </select>
        </label>
      </div>
    </div>
  </div>
</ert-products-filter>
<?php } ?>

<!-- MUESTRA BUSCADOR POR CATEGORIA O PRODUCTOS 18/04/2024-->

</div>

<!-- MUESTRA DATOS POR AJAX POR CATEGORIA O PRODUCTOS 18/04/2024-->


<div class="data-wrapper table-options-menu" >
<div class="registros" id="agrega-registrosproductosmasall"></div>
     <div class="registros" id="ocultarProductos">
 
<table class="data    " ng-show="showTable()"><thead><tr><th>Cód.</th><th>Platos</th><th class="col-numeric ng-isolate-scope " ert-can="view_products_cost">Costo</th><th class="col-numeric ng-isolate-scope " ert-can="view_products_cost">Margen</th><th class="col-numeric">Precio</th><th class="col-numeric">Fav.</th><th class="col-icon"><ert-table-options-menu class="ng-isolate-scope "><div class="data-menu    " ng-class="{ open: active }"><button class="button-icon button-simple dropdown-toggle" data-toggle="dropdown" aria-expanded="true"><span class="icon icon-menu"></span></button><ng-transclude><dl class="ng-scope "><dt>Opciones</dt><dd><label class="checkbox"><input onclick="verDetalleAllProd(/1/)" <?php 
  if ($row_datosvariablesproact['var_listarproinactivos']==1 )
  echo "checked"; 
else 
  echo ""; ?> type="checkbox" class="ng-untouched  ng-valid   ng-dirty ng-valid-parse   ng-empty  "> <span>Mostrar productos inactivos</span></label></dd><dd><label class="checkbox"><input   type="checkbox" class="check ng-untouched  ng-valid   ng-dirty ng-valid-parse   ng-empty  "> <span>Seleccionar todos</span></label></dd></dl></ng-transclude></div></ert-table-options-menu></th></tr></thead><tbody><!-- ngRepeat: ingredient in filteredIngredients -->


<?php
if ($row_datosvariablesproact['var_listarproinactivos']==0)
{
?>
<!-- 1. VALIDO QUE SE MUESTRE PRODUCTOS ACTIVOS-->
  <?php if($row_datosplatoscat) { do { ?>
<tr  class="ng-scope <?php 
  if ($row_datosplatoscat['pla_estado']==1 )
  echo ""; 
  else 
  echo "inactive"; ?> <?php
if (
  isset($_GET['categoriaproducto'], $_GET['recordID']) &&
  $_GET['categoriaproducto'] == $row_datosplatoscat['cat_codigo'] &&
  $_GET['recordID'] == $row_datosplatoscat['pla_codigo']
) {
  echo "active";
} else {
  echo "";
}
?>
" ><th onClick=" window.location.href='productoslista.php?categoriaproducto=<?php echo $row_datosplatoscat['cat_codigo']; ?>&recordID=<?php echo $row_datosplatoscat['pla_codigo']; ?>'" class="ng-binding "><?php echo $row_datosplatoscat['pla_codigo']; ?></th><td onClick=" window.location.href='productoslista.php?categoriaproducto=<?php echo $row_datosplatoscat['cat_codigo']; ?>&recordID=<?php echo $row_datosplatoscat['pla_codigo']; ?>'"><p class="ng-binding "><?php echo $row_datosplatoscat['pla_nombre']; ?></p></td><td onClick=" window.location.href='productoslista.php?categoriaproducto=<?php echo $row_datosplatoscat['cat_codigo']; ?>&recordID=<?php echo $row_datosplatoscat['pla_codigo']; ?>'" class="col-numeric ng-binding  ng-isolate-scope " ert-can="view_products_cost"><?php
if (isset($row_datosplatoscat['pla_costo']) )
{
?><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosplatoscat['pla_costo'], 2, ',', '.'); ?><?php }
else{
?> 


<?php  

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproductos = "SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE pla_codigo=".$row_datosplatoscat['pla_codigo']."";
$datosingredientesproductos = mysql_query($query_datosingredientesproductos, $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproductos = mysql_fetch_assoc($datosingredientesproductos);
$totalRows_datosingredientesproductos = mysql_num_rows($datosingredientesproductos);

 $sumita = 0;?>
<?php if($row_datosingredientesproductos) { do { ?>
<?php 

$sumita =  $sumita + $row_datosingredientesproductos['ipr_cantidad']*$row_datosingredientesproductos['ing_costo'];
 ?>
<?php } while ($row_datosingredientesproductos = mysql_fetch_assoc($datosingredientesproductos)); }
    else  echo  "" ?>
<?php
if ( $sumita==0 )
{
?>

<?php }
else{
?><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($sumita, 2, ',', '.'); ?>
 <?php }?>


 <?php }?>


 </td><td onClick=" window.location.href='productoslista.php?categoriaproducto=<?php echo $row_datosplatoscat['cat_codigo']; ?>&recordID=<?php echo $row_datosplatoscat['pla_codigo']; ?>'" class="col-numeric ng-binding  ng-isolate-scope " ert-can="view_products_cost"><?php
if (isset($row_datosplatoscat['pla_costo']) )
{
?><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosplatoscat['pla_precio']-$row_datosplatoscat['pla_costo'], 2, ',', '.'); ?><?php }
else{
?> 

<?php  

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproductos = "SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE pla_codigo=".$row_datosplatoscat['pla_codigo']."";
$datosingredientesproductos = mysql_query($query_datosingredientesproductos, $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproductos = mysql_fetch_assoc($datosingredientesproductos);
$totalRows_datosingredientesproductos = mysql_num_rows($datosingredientesproductos);

 $sumita = 0;?>
<?php if($row_datosingredientesproductos) { do { ?>
<?php 

$sumita =  $sumita + $row_datosingredientesproductos['ipr_cantidad']*$row_datosingredientesproductos['ing_costo'];
 ?>
<?php } while ($row_datosingredientesproductos = mysql_fetch_assoc($datosingredientesproductos)); }
    else  echo  "" ?>  
<?php echo $row_obtenervariable['var_moneda']; ?>
<?php echo number_format($row_datosplatoscat['pla_precio']-$sumita, 2, ',', '.'); ?>
 <?php }?></td><td onClick=" window.location.href='productoslista.php?categoriaproducto=<?php echo $row_datosplatoscat['cat_codigo']; ?>&recordID=<?php echo $row_datosplatoscat['pla_codigo']; ?>'" class="col-numeric"><strong class="ng-binding "><?php
if (isset($row_datosplatoscat['pla_precio']) )
{
?><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosplatoscat['pla_precio'], 2, ',', '.'); ?><?php
}

?></strong></td><td onClick=" window.location.href='productoslista.php?categoriaproducto=<?php echo $row_datosplatoscat['cat_codigo']; ?>&recordID=<?php echo $row_datosplatoscat['pla_codigo']; ?>'" class="col-numeric"><button class="button-icon button-simple" data-toggle="tab" onclick="verDetalleAddFavoritop(/<?php echo $row_datosplatoscat['pla_codigo']; ?>/)" id="cambiarcssgrillap" title="Agregar a Favoritos"><span class="icon icon-star <?php 
  if ($row_datosplatoscat['pla_favorito']==1 )
  echo "full active"; 
  else 
  echo ""; ?>"></span></button></td><td class="col-icon"><label class="checkbox"><input type="checkbox" value="<?php echo $row_datosplatoscat['pla_codigo']; ?>" name="actualizar[]" id="selecionall" class="seleccion ng-pristine  ng-untouched  ng-valid  ng-not-empty selecta" > <span></span></label></td></tr>

<?php } while ($row_datosplatoscat = mysql_fetch_assoc($datosplatoscat)); }
    else  echo  "" ?>
<!-- 2. TERMINA VALIDACION QUE SE MUESTRE PRODUCTOS ACTIVOS -->
<?php }
else{
?>
<!-- 3. VALIDO QUE SE MUESTRE PRODUCTOS ACTIVOS E INACTIVOS -->
  <?php if($row_datosplatoscatact) { do { ?>
<tr  class="ng-scope <?php 
  if ($row_datosplatoscatact['pla_estado']==1 )
  echo ""; 
  else 
  echo "inactive"; ?> <?php
if (
  isset($_GET['categoriaproducto'], $_GET['recordID']) &&
  $_GET['categoriaproducto'] == $row_datosplatoscatact['cat_codigo'] &&
  $_GET['recordID'] == $row_datosplatoscatact['pla_codigo']
) {
  echo "active";
} else {
  echo "";
}
?>
" ><th onClick=" window.location.href='productoslista.php?categoriaproducto=<?php echo $row_datosplatoscatact['cat_codigo']; ?>&recordID=<?php echo $row_datosplatoscatact['pla_codigo']; ?>'" class="ng-binding "><?php echo $row_datosplatoscatact['pla_codigo']; ?></th><td onClick=" window.location.href='productoslista.php?categoriaproducto=<?php echo $row_datosplatoscatact['cat_codigo']; ?>&recordID=<?php echo $row_datosplatoscatact['pla_codigo']; ?>'"><p class="ng-binding "><?php echo $row_datosplatoscatact['pla_nombre']; ?></p></td><td onClick=" window.location.href='productoslista.php?categoriaproducto=<?php echo $row_datosplatoscatact['cat_codigo']; ?>&recordID=<?php echo $row_datosplatoscatact['pla_codigo']; ?>'" class="col-numeric ng-binding  ng-isolate-scope " ert-can="view_products_cost"><?php
if (isset($row_datosplatoscatact['pla_costo']) )
{
?><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosplatoscatact['pla_costo'], 2, ',', '.'); ?><?php }
else{
?> 


<?php  

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproductos = "SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE pla_codigo=".$row_datosplatoscatact['pla_codigo']."";
$datosingredientesproductos = mysql_query($query_datosingredientesproductos, $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproductos = mysql_fetch_assoc($datosingredientesproductos);
$totalRows_datosingredientesproductos = mysql_num_rows($datosingredientesproductos);

 $sumita = 0;?>
<?php if($row_datosingredientesproductos) { do { ?>
<?php 

$sumita =  $sumita + $row_datosingredientesproductos['ipr_cantidad']*$row_datosingredientesproductos['ing_costo'];
 ?>
<?php } while ($row_datosingredientesproductos = mysql_fetch_assoc($datosingredientesproductos)); }
    else  echo  "" ?>
<?php
if ( $sumita==0 )
{
?>

<?php }
else{
?><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($sumita, 2, ',', '.'); ?>
 <?php }?>


 <?php }?>


 </td><td onClick=" window.location.href='productoslista.php?categoriaproducto=<?php echo $row_datosplatoscatact['cat_codigo']; ?>&recordID=<?php echo $row_datosplatoscatact['pla_codigo']; ?>'" class="col-numeric ng-binding  ng-isolate-scope " ert-can="view_products_cost"><?php
if (isset($row_datosplatoscatact['pla_costo']) )
{
?><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosplatoscatact['pla_precio']-$row_datosplatoscatact['pla_costo'], 2, ',', '.'); ?><?php }
else{
?> 

<?php  

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproductos = "SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE pla_codigo=".$row_datosplatoscatact['pla_codigo']."";
$datosingredientesproductos = mysql_query($query_datosingredientesproductos, $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproductos = mysql_fetch_assoc($datosingredientesproductos);
$totalRows_datosingredientesproductos = mysql_num_rows($datosingredientesproductos);

 $sumita = 0;?>
<?php if($row_datosingredientesproductos) { do { ?>
<?php 

$sumita =  $sumita + $row_datosingredientesproductos['ipr_cantidad']*$row_datosingredientesproductos['ing_costo'];
 ?>
<?php } while ($row_datosingredientesproductos = mysql_fetch_assoc($datosingredientesproductos)); }
    else  echo  "" ?>  
<?php echo $row_obtenervariable['var_moneda']; ?>
<?php echo number_format($row_datosplatoscatact['pla_precio']-$sumita, 2, ',', '.'); ?>
 <?php }?></td><td onClick=" window.location.href='productoslista.php?categoriaproducto=<?php echo $row_datosplatoscatact['cat_codigo']; ?>&recordID=<?php echo $row_datosplatoscatact['pla_codigo']; ?>'" class="col-numeric"><strong class="ng-binding "><?php
if (isset($row_datosplatoscatact['pla_precio']) )
{
?><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosplatoscatact['pla_precio'], 2, ',', '.'); ?><?php
}

?></strong></td><td onClick=" window.location.href='productoslista.php?categoriaproducto=<?php echo $row_datosplatoscatact['cat_codigo']; ?>&recordID=<?php echo $row_datosplatoscatact['pla_codigo']; ?>'" class="col-numeric"><button class="button-icon button-simple" data-toggle="tab" onclick="verDetalleAddFavoritop(/<?php echo $row_datosplatoscatact['pla_codigo']; ?>/)" id="cambiarcssgrillap" title="Agregar a Favoritos"><span class="icon icon-star <?php 
  if ($row_datosplatoscatact['pla_favorito']==1 )
  echo "full active"; 
  else 
  echo ""; ?>"></span></button></td><td class="col-icon"><label class="checkbox"><input type="checkbox" value="<?php echo $row_datosplatoscatact['pla_codigo']; ?>" name="actualizar[]" id="selecionall" class="seleccion ng-pristine  ng-untouched  ng-valid  ng-not-empty selecta" > <span></span></label></td></tr>

<?php } while ($row_datosplatoscatact = mysql_fetch_assoc($datosplatoscatact)); }
    else  echo  "" ?>   
<!-- 4. TERMINA VALIDACION QUE SE MUESTRE PRODUCTOS ACTIVOS E INACTIVOS -->  
<?php }?>
<!-- end ngRepeat: ingredient in filteredIngredients --><!-- end ngRepeat: ingredient in filteredIngredients --></tbody></table>
</div>

</form>
</div>

<!--  MODAL PARA MOSTRAR IMPORT MENU -->
<div class="modal confirm ng-isolate-scope    " id="myModalimport" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" style="padding-left: 0!important;">
  <div class="modal-dialog overlay" role="document" style="padding-left: 0!important;">
    
    <?php include("generar-vista-import.php"); ?>
       

     
    </div>
  </div>
<!--  MODAL PARA MOSTRAR IMPORT MENU -->
</ert-ingredients-table></div></div></main>

  <ert-products-v2>
<script type="text/javascript">



//para modal de productos
function CerrarModal(codigo){

   verDetalle(/cancel/);
  verDetalle2(/cancel/);


}
</script>

<?php 
if (isset($_REQUEST['recordID'])) {
$_GET['recordID']; 
} else {
$_GET['recordID']= "";
}
?>

  <?php
 if ($_GET["recordID"]=="")
{
?>
  <div id="div-resultsproductoslista"><aside ui-view="" class="ng-scope "><ert-select-item-clarification class="ng-isolate-scope "><div class="content"><p class="help-select-item"><span class="icon icon-caret-left"></span> <span class="ng-binding ">Selecciona un ítem del listado</span></p></div></ert-select-item-clarification></aside></div></div>
<?php
}
?>
  <?php
 if ($_GET["recordID"]!="")
{
?>
  <?php include("productoslista-editar.php"); ?>
  <?php
}
?>
<script>


$('.check:checkbox').click(function () {
    var checked = !$(this).data('checked');
    $('.seleccion:checkbox').prop('checked', checked);
   // $('.delete:button').prop('disabled', !checked)
    $(this).data('checked', checked);
    if (checked == true) {
        $(this).val('Uncheck All');
        $('#divbtnproductoslistaoncheck').prop('disabled', $('.seleccion:checkbox:checked').length == 0)
     $('#divbtnproductoslistaoffcheck').prop('disabled', $('.seleccion:checkbox:checked').length == 0)
    } else if (checked == false) {
        $(this).val('Check All');
        $('#divbtnproductoslistaoncheck').prop('disabled', $('.seleccion:checkbox:checked').length == 0)
     $('#divbtnproductoslistaoffcheck').prop('disabled', $('.seleccion:checkbox:checked').length == 0)
    }
});


$('.seleccion:checkbox').change(function () {
    $('#divbtnproductoslistaoncheck').prop('disabled', $('.seleccion:checkbox:checked').length == 0)
     $('#divbtnproductoslistaoffcheck').prop('disabled', $('.seleccion:checkbox:checked').length == 0)
})

//PARA ACTIVAR O DESACTVAR TODOS
// $('.check:button').click(function () {
//     var checked = !$(this).data('checked');
//     $('input:checkbox').prop('checked', checked);
//     $('.delete:button').prop('disabled', !checked)
//     $(this).data('checked', checked);
//     if (checked == true) {
//         $(this).val('Uncheck All');
//     } else if (checked == false) {
//         $(this).val('Check All');
//     }
// });


</script>
  <?php include("includes/prepie.php"); ?>
   <script src="js/jquery.js"></script>
  <script src="bootstrap/js/jquery-1.11.3.min.js"></script>
  <script src="bootstrap/js/bootstrap.min.js"></script>
  <script src="js/myjava.js"></script>
<script src="//ajax.googleapis.com/ajax/libs/angularjs/1.0.4/angular.min.js"></script>
  <?php include("includes/pie.php"); ?>
  <!-- InstanceEndEditable -->
  </body>
<!-- InstanceEnd --></html>
<?php
mysql_free_result($datosplatoscat);
?>
