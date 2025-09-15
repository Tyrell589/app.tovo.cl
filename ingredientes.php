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

if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form1")) {
  $updateSQL = sprintf("UPDATE ingrediente SET ing_nombre=%s, cin_codigo=%s, uni_codigo=%s, ing_costo=%s, ing_control=%s, ing_adicion=%s,ing_mostrarcosto=%s  WHERE ing_codigo=%s",
                       GetSQLValueString($_POST['ing_nombre'], "text"),
                       GetSQLValueString($_POST['cin_codigo'], "int"),
                       GetSQLValueString($_POST['uni_codigo'], "int"),
                       GetSQLValueString($_POST['ing_costo'], "double"),
                       GetSQLValueString($_POST['ing_control'], "int"),
                       GetSQLValueString($_POST['ing_adicion'], "int"),
                       GetSQLValueString($_POST['ing_mostrarcosto'], "int"),
                       GetSQLValueString($_POST['ing_codigo'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());

$sqli=mysql_query("UPDATE categoriaingrediente SET cin_estado= 1  WHERE cin_codigo='".$_POST['cin_codigo']."'");
  $updateGoTo = "ingredientes.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}




$varDato_datosingredientes = "0";
if (isset($_GET["categoriaingrediente"])) {
  $varDato_datosingredientes = $_GET["categoriaingrediente"];
}

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientes = sprintf("SELECT * FROM ingrediente INNER JOIN categoriaingrediente ON ingrediente.cin_codigo=categoriaingrediente.cin_codigo WHERE ingrediente.cin_codigo=%s   ORDER BY ingrediente.ing_nombre ASC", GetSQLValueString($varDato_datosingredientes, "int"));
$datosingredientes = mysql_query($query_datosingredientes, $conexion_restaurant) or die(mysql_error());
$row_datosingredientes = mysql_fetch_assoc($datosingredientes);
$totalRows_datosingredientes = mysql_num_rows($datosingredientes);



$varDato_datosingredientess = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosingredientess = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientess = sprintf("SELECT * FROM ingrediente INNER JOIN categoriaingrediente ON ingrediente.cin_codigo=categoriaingrediente.cin_codigo WHERE ingrediente.ing_codigo=%s   ORDER BY ingrediente.ing_nombre ASC", GetSQLValueString($varDato_datosingredientess, "int"));
$datosingredientess = mysql_query($query_datosingredientess, $conexion_restaurant) or die(mysql_error());
$row_datosingredientess = mysql_fetch_assoc($datosingredientess);
$totalRows_datosingredientess = mysql_num_rows($datosingredientess);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscategoriaingredientes = "SELECT * FROM categoriaingrediente ORDER BY cin_nombre ASC";
$datoscategoriaingredientes = mysql_query($query_datoscategoriaingredientes, $conexion_restaurant) or die(mysql_error());
$row_datoscategoriaingredientes = mysql_fetch_assoc($datoscategoriaingredientes);
$totalRows_datoscategoriaingredientes = mysql_num_rows($datoscategoriaingredientes);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesselec = "SELECT * FROM ingrediente ORDER BY ing_nombre ASC";
$datosingredientesselec = mysql_query($query_datosingredientesselec, $conexion_restaurant) or die(mysql_error());
$row_datosingredientesselec = mysql_fetch_assoc($datosingredientesselec);
$totalRows_datosingredientesselec = mysql_num_rows($datosingredientesselec);

//ACTUALIZACION 21/04/2024
$categorias=0;
$categoriaingrediente=0;
if ( isset($_GET['categoriaingrediente'] ) ){
   $categorias = $_GET['categoriaingrediente'];
} else {
   $categorias = '';
}

//MOSTRAR CATEGORIAS LIST
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscategoriaproductos1 = "SELECT * FROM categoriaingrediente INNER JOIN ingrediente ON categoriaingrediente.cin_codigo=ingrediente.ing_codigo WHERE  ingrediente.ing_estado=1 and categoriaingrediente.cin_codigo='".$categorias."' GROUP BY ingrediente.ing_codigo ORDER BY cin_nombre ASC";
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
            $('body').append('<div class="modal " id="dataConfirmModal" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="confirm  overlay" role="document" style="padding-left: 0!important;"><div class="overlay" ><div class="dialog"><div class="dialog-title"><strong class="ng-binding ">Confirmación </strong><button class="button-icon button-simple" ng-click="onCancel()"><span class="icon icon-x"></span></button></div><form name="form" novalidate="" class="ng-pristine  ng-valid  ng-submitted "><div class="dialog-content"><div class="ng-transclude">¿Seguro?</div></div><div class="button-container"><a class="button button-action" id="dataConfirmOK">Aceptar</a> <button class="button button-light" data-dismiss="modal" aria-hidden="true">Cancelar</button></div></form></div></div></div></div>');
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
            $('body').append('<div class="modal " id="dataConfirmModal" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="modal-dialog overlay confirm" role="document" style="padding-left: 0!important;"><div class="overlay" ><div class="dialog"><div class="dialog-title"><strong class="ng-binding ">Eliminar Ingrediente </strong><button class="button-icon button-simple" ng-click="onCancel()"><span class="icon icon-x"></span></button></div><form name="form" novalidate="" class="ng-pristine  ng-valid  ng-submitted "><div class="dialog-content"><div class="ng-transclude"><p class="error ng-scope ">El ingrediente está siendo utilizado en recetas o es sub-ingrediente de otro.</p><p class="ng-scope ">¿Deseas eliminarlo de todas formas?</p><p class="ng-scope ">Las proporciones de las recetas o de los ingredientes serán eliminadas.</p></div></div><div class="button-container"><a class="button button-action" id="dataConfirmOK">Aceptar</a> <button class="button button-light ng-isolate-scope " data-dismiss="modal" aria-hidden="true">Cancelar</button></div></form></div></div></div>');
        } 
        $('#dataConfirmModal').find('.modal-body').text($(this).attr('data-confirmm'));
        $('#dataConfirmOK').attr('href', href);
        $('#dataConfirmModal').modal({show:true});
        return false;
    });
});
</script>
  <div class="subtop"><div class="subtop-wrapper"><ul class="subtop-tabs" style="height: 4rem;">

  <li ert-can="list_products" ui-sref-active="active" class="ng-isolate-scope"><a ng-click="resetSearch()" ui-sref="products" href="productoslista.php"><span>Platos</span></a></li>
    <li ert-can="list_products" ui-sref-active="active" class="ng-isolate-scope "><a ng-click="resetSearch()" ui-sref="products" href="productoslistabebidas.php"><span>Bebidas</span></a></li>
    <li  class="ng-isolate-scope "><a ng-click="resetSearch()" ui-sref="products" href="categorias.php"><span>Cat. de Productos</span></a></li>
<li ert-can="list_ingredients" ui-sref-active="active" class="ng-isolate-scope active"><a ng-click="resetIngredientSearch()" ui-sref="ingredients" href="ingredientes.php"><span>Ingredientes</span></a></li>
<li ert-can="list_product_categories" ui-sref-active="active" class="ng-isolate-scope"><a ui-sref="ingredientCategories" href="categoriaingredientes.php"><span>Cat. de Ingredientes</span></a></li>
  <li ert-can="list_stock" ui-sref-active="active" class="ng-isolate-scope"><a ui-sref="stock" href="control-stock.php"><span>Control de Stock</span></a></li><li ert-can-state="cashMovements" ui-sref-active="active" class="ng-isolate-scope"><a ui-sref="cashMovements" href="movimientos-stock.php"><span>Movimientos de Stock</span></a></li></ul></div></div>
  
  
  
  <div id="body">
  




<main><div class="wrapper-title"><div class="content"><ert-ingredients-header class="ng-isolate-scope "><h1><span>Ingredientes </span><button class="button ng-isolate-scope " ert-can="create_ingredients" <?php if (isset($_GET["recordID"]) ) { echo "disabled";}else {} ?> id="div-btningredientes" href="#!/ingredients/new"><span class="icon icon-plus"></span> <span>Nuevo Ingrediente</span></button><div ert-can="export_ingredients" class="ng-isolate-scope "></div></h1></ert-ingredients-header></div></div><div class="wrapper"><div class="sidebar"><ert-ingredients-sidebar ingredient-search="ingredientSearch" items="ingredientCategories" model="ingredientCategory" class="ng-isolate-scope "><ul><!-- ngRepeat: item in items | object2Array | orderBy:"name" -->

      <?php do { ?>
<li  class="ng-scope <?php


if($url=="http://$host/ingredientes.php?categoriaingrediente=".(isset($row_datoscategoriaingredientes['cin_codigo']) ? $row_datoscategoriaingredientes['cin_codigo'] : '')."" || $url=="http://$host/ingredientes.php?categoriaingrediente=".(isset($row_datoscategoriaingredientes['cin_codigo']) ? $row_datoscategoriaingredientes['cin_codigo'] : '')."&recordID=".(isset($row_datosingredientess['ing_codigo']) ? $row_datosingredientess['ing_codigo'] : '')."")
{
  echo "active"; 
}else{
  echo ""; 
}
?>"><a href="ingredientes.php?categoriaingrediente=<?php echo isset($row_datoscategoriaingredientes['cin_codigo']) ? $row_datoscategoriaingredientes['cin_codigo'] : ''; ?>"><span class="ng-binding "><?php echo isset($row_datoscategoriaingredientes['cin_nombre']) ? $row_datoscategoriaingredientes['cin_nombre'] : ''; ?></span></a></li>

  <?php } while ($row_datoscategoriaingredientes = mysql_fetch_assoc($datoscategoriaingredientes)); ?>
</ul></ert-ingredients-sidebar></div><div class="content"><ert-ingredients-table ingredient-category="ingredientCategory" ingredient-search="ingredientSearch" ingredients="ingredients" class="ng-isolate-scope ">





<div class="data-header">
<!-- MUESTRA BUSCADOR POR CATEGORIA O PRODUCTOS 18/04/2024-->
<?php
 if ($_SERVER['REQUEST_URI']=='/ingredientes.php')
{
?>
   <ert-products-search focus="focus.onProductsSearch" ng-show="!productCategory" search-string="search" class="ng-isolate-scope     ">
      <div class="data-filter">
         <div class="data-filter-search"><label ng-class="{ active: searchString }"><span class="icon icon-search"></span> <span class="ng-binding ">Buscar en todas las categorías: </span><input class="input ng-pristine   ng-valid  ng-isolate-scope  ng-empty  ng-touched  " name="productoall"  type="text" autofocus id="bs-prodsproductosalling" autocomplete="off" type="search"><input type="hidden" name="categorias" id="bs-prodscating" value="" /></label></div>
      </div>

   </ert-products-search>

<?php
  }
  else 
 { ?>

<?php }?>

  <?php
 if ($_SERVER['REQUEST_URI']=='/ingredientes.php?categoriaingrediente='.(isset($row_datosingredientes['cin_codigo']) ? $row_datosingredientes['cin_codigo'] : '').''  || $_SERVER['REQUEST_URI']=='/ingredientes.php?categoriaingrediente='.(isset($row_datosingredientes['cin_codigo']) ? $row_datosingredientes['cin_codigo'] : '').'&recordID='.(isset($row_datosingredientess['ing_codigo']) ? $row_datosingredientess['ing_codigo'] : '').'')
{
?>
    <ert-products-filter filter-string="search" focus="focus.onProductsFilter" ng-show="productCategory" class="ng-isolate-scope      ng-hide ">
      <div class="data-filter">
         <div class="data-filter-icon">
            <div class="icon icon-filter"></div>
         </div>
         <div class="data-filter-controls">
            <div class="data-filter-search"><label ng-class="{ active: filterString }"><span class="icon icon-search"></span> <span class="ng-binding ">Filtrar por ingrediente: </span><input class="input ng-pristine   ng-valid  ng-isolate-scope  ng-empty  ng-touched  " name="productoall"  type="text" autofocus id="bs-prodsproductosalling" autocomplete="off" type="search"></label><label style="display: none!important;"><select  name="categorias" id="bs-prodscating" class="input ng-pristine   ng-valid  ng-empty  ng-touched  " ><option  value="" id="catpro"  class="input ng-pristine   ng-valid  ng-empty  ng-touched "  ><?php if ($_GET['categoriaingrediente']==0)  { echo "Todas las categorías"; }else {echo "Todos";}?></option>

        
 <optgroup label="Categorías">


                           <!----><!----><!----><!---->
                                                    <?php do  { ?>
   <?php if ($totalRows_datoscategoriaproductos1 > 0) { // Show if recordset not empty ?>
            

                       <option value="<?php echo $row_datoscategoriaproductos1['cin_nombre']?>" <?php if ($categorias==$_GET['categoriaingrediente']) {echo "SELECTED";} ?>><?php echo $row_datoscategoriaproductos1['cin_nombre']?></option>
<?php } else{ ?><?php }?><?php } while ($row_datoscategoriaproductos1 = mysql_fetch_assoc($datoscategoriaproductos1)); ?>
                        </optgroup>

</select></label></div>
         </div>
      </div>
   </ert-products-filter>

<?php
  }
  else 
 { ?>
<?php }?>  
<!-- MUESTRA BUSCADOR POR CATEGORIA O PRODUCTOS 18/04/2024-->

</div>

<!-- MUESTRA DATOS POR AJAX POR CATEGORIA O PRODUCTOS 18/04/2024-->


<div class="data-wrapper table-options-menu" >
<div class="registros" id="agrega-registrosproductosmasalling"></div>
     <div class="registros" id="ocultarProductos"><table class="data  " ng-show="showTable()"><thead>
<tr><th>Nombre</th><th>Unidad</th><th class="col-numeric ng-isolate-scope " ert-can="view_ingredients_cost">Costo</th><th class="col-icon"></th></tr></thead><tbody><!-- ngRepeat: ingredient in filteredIngredients -->
  <?php if($row_datosingredientes) { do { ?>
<tr ng-repeat="ingredient in filteredIngredients" ui-sref-active="active" ui-sref="ingredients.show({ ingredientId: ingredient.id })" class="ng-scope <?php


if($url=="http://$host/ingredientes.php?categoriaingrediente=".(isset($row_datosingredientes['cin_codigo']) ? $row_datosingredientes['cin_codigo'] : '')."&recordID=".(isset($row_datosingredientes['ing_codigo']) ? $row_datosingredientes['ing_codigo'] : '')."")
{
  echo "active"; 
}else{
  echo ""; 
}
?>" onClick=" window.location.href='ingredientes.php?categoriaingrediente=<?php echo isset($row_datosingredientes['cin_codigo']) ? $row_datosingredientes['cin_codigo'] : ''; ?>&recordID=<?php echo isset($row_datosingredientes['ing_codigo']) ? $row_datosingredientes['ing_codigo'] : ''; ?>'"><th class="ng-binding "><?php echo isset($row_datosingredientes['ing_nombre']) ? $row_datosingredientes['ing_nombre'] : ''; ?></th><td class="ng-binding "><?php echo isset($row_datosingredientes['uni_codigo']) ? ObtenerNombreUnidad($row_datosingredientes['uni_codigo']) : ''; ?></td><td class="col-numeric ng-binding  ng-isolate-scope " ert-can="view_ingredients_cost"><?php
if (isset($row_datosingredientes['ing_costo']) )
{
?><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosingredientes['ing_costo'], 2, ',', '.'); ?><?php
}

?></td><td class="col-icon"></td></tr>

<?php } while ($row_datosingredientes = mysql_fetch_assoc($datosingredientes)); }
    else  echo  "" ?>
<!-- end ngRepeat: ingredient in filteredIngredients --><!-- end ngRepeat: ingredient in filteredIngredients --></tbody></table>
</div>

</form>
</div>

</ert-ingredients-table></div></div></main>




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
  <div id="div-resultsingredientes"><aside ui-view="" class="ng-scope "><ert-select-item-clarification class="ng-isolate-scope "><div class="content"><p class="help-select-item"><span class="icon icon-caret-left"></span> <span class="ng-binding ">Selecciona un ítem del listado</span></p></div></ert-select-item-clarification></aside></div></div>
<?php
}
?>
  <?php
 if ($_GET["recordID"]!="")
{
?>
  <?php include("ingredientes-editar.php"); ?>
  <?php
}
?>
  <?php include("includes/prepie.php"); ?>
   <script src="js/jquery.js"></script>
<script src="bootstrap/js/jquery-1.11.3.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
  <?php include("includes/pie.php"); ?>
    <script src="js/myjava.js"></script>
<script src="//ajax.googleapis.com/ajax/libs/angularjs/1.0.4/angular.min.js"></script>
  <!-- InstanceEndEditable -->
  </body>
<!-- InstanceEnd --></html>
<?php
mysql_free_result($datosingredientes);
?>
