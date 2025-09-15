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

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form1")) {
  $insertSQL = sprintf("INSERT INTO ingrediente (ing_nombre,cin_codigo,uni_codigo,ing_costo,ing_estado,ing_control,ing_adicion,ing_mostrarcosto) VALUES (%s,%s,%s,%s,%s,%s,%s,%s)",
                       GetSQLValueString($_POST['ing_nombre'], "text"),
                       GetSQLValueString($_POST['cin_codigo'], "int"),
                      GetSQLValueString($_POST['uni_codigo'], "int"),
                      GetSQLValueString($_POST['ing_costo'], "double"),
                      GetSQLValueString(1, "int"),
                      GetSQLValueString($_POST['ing_control'], "int"),
                      GetSQLValueString($_POST['ing_adicion'], "int"),
                      GetSQLValueString($_POST['ing_mostrarcosto'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($insertSQL, $conexion_restaurant) or die(mysql_error());

$sqli=mysql_query("UPDATE categoriaingrediente SET cin_estado= 1  WHERE cin_codigo='".$_POST['cin_codigo']."'");

  $insertGoTo = "ingredientes.php?categoriaingrediente=".$_POST['cin_codigo']."";

  header(sprintf("Location: %s", $insertGoTo));
}


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultacategoriaingrediente = "SELECT * FROM categoriaingrediente ORDER BY categoriaingrediente.cin_nombre ASC";
$consultacategoriaingrediente = mysql_query($query_consultacategoriaingrediente, $conexion_restaurant) or die(mysql_error());
$row_consultacategoriaingrediente = mysql_fetch_assoc($consultacategoriaingrediente);
$totalRows_consultacategoriaingrediente = mysql_num_rows($consultacategoriaingrediente);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultaunidad = "SELECT * FROM unidad ORDER BY unidad.uni_nombre ASC";
$consultaunidad = mysql_query($query_consultaunidad, $conexion_restaurant) or die(mysql_error());
$row_consultaunidad = mysql_fetch_assoc($consultaunidad);
$totalRows_consultaunidad = mysql_num_rows($consultaunidad);

?>

<script type="text/javascript" language="javascript">

function activarBoton() {
    if(verificar()) {
        myButton.disabled=false
    }
    else {
        myButton.disabled=true
    }
}

function verificar() {
    if( ing_nombre.value==="" )
        return false;
    if( cin_codigo.value==="" )
        return false;
        if( uni_codigo.value==="" )
        return false;
    return true;


}

var myButton = document.getElementById("myButton");
myButton.disabled = true;
var ing_nombre = document.form1.ing_nombre;
var cin_codigo = document.form1.cin_codigo;
var uni_codigo = document.form1.uni_codigo;
var ing_mostrarcosto = document.form1.ing_mostrarcosto;


ing_nombre.onkeyup = cin_codigo.onchange  = activarBoton;
ing_nombre.onkeyup = uni_codigo.onchange  = activarBoton;
ing_costo.onkeyup  = activarBoton;
ing_control.onclick  = activarBoton;
ing_adicion.onclick  = activarBoton;
ing_mostrarcosto.onclick  = activarBoton;
</script>
<form autocomplete="off"  action="<?php echo $editFormAction; ?>" name="form1"  id="form1" method="post" onsubmit="javascript:return validaralta();" class="ng-pristine   ng-invalid ng-invalid-required  ">
<aside ui-view="" class="ng-scope "><ert-ingredients-new class="ng-scope  ng-isolate-scope "><div class="sticky-wrapper"><div class="content ng-scope"><h2><span>Nuevo Ingrediente</span></h2>






<ul class="list edit">

<li id="ocultateadic"><label><span>Es adición</span><label class="checkbox"><input  type="checkbox" value="0"   id="ing_adicion"  class="ng-pristine  ng-untouched  ng-valid  ng-empty "  onchange="javascript:showContent()"> <span></span></label></label></li>

<li><label class="required"><span>Nombre </span><input ert-focus="focus.onName" name="ing_nombre" id="ing_nombre" required="" class="ng-pristine    ng-isolate-scope  ng-empty ng-invalid ng-invalid-required   ng-touched  "></label><!-- ngIf: form.name.$dirty --></li>
<li><label class="required"><span>Categoría:</span><ert-select-items items="ingredientCategories" label="-- elegir --" model="ingredient.ingredientCategoryId" required="" class="ng-isolate-scope ">

<select class="input ng-pristine  ng-untouched   ng-empty ng-invalid ng-invalid-required  " name="cin_codigo" id="cin_codigo" required="required">

<option value="" class="ng-binding   " selected="selected">-- elegir --</option>
<?php
do {  
?>
<option value="<?php echo $row_consultacategoriaingrediente['cin_codigo']?>"><?php echo $row_consultacategoriaingrediente['cin_nombre']?></option>

        <?php
} while ($row_consultacategoriaingrediente = mysql_fetch_assoc($consultacategoriaingrediente));
  $rows = mysql_num_rows($consultacategoriaingrediente);
  if($rows > 0) {
      mysql_data_seek($consultacategoriaingrediente, 0);
    $row_consultacategoriaingrediente = mysql_fetch_assoc($consultacategoriaingrediente);
  }
?>
</select></ert-select-items></label></li>


<li><label class="required"><span>Unidad</span><ert-select-items items="units" model="ingredient.unitId" required="" class="ng-isolate-scope ">

<select class="input ng-pristine  ng-untouched   ng-empty ng-invalid ng-invalid-required  " name="uni_codigo" id="uni_codigo" required="required"><option value="" class="ng-binding   " selected="selected"></option>
<?php
do {  
?>
<option  value="<?php echo $row_consultaunidad['uni_codigo']?>"><?php echo $row_consultaunidad['uni_nombre']?></option>
  <?php
} while ($row_consultaunidad = mysql_fetch_assoc($consultaunidad));
  $rows = mysql_num_rows($consultaunidad);
  if($rows > 0) {
      mysql_data_seek($consultaunidad, 0);
    $row_consultaunidad = mysql_fetch_assoc($consultaunidad);
  }
?>
</select></ert-select-items></label></li>

<li><label><span>Costo </span><input name="ing_costo" id="ing_costo" ng-model="ingredient.cost" type="number" class="ng-pristine  ng-untouched  ng-valid  ng-empty "></label><div class="input-error ng-inactive " ng-messages="form.cost.$error">
</div></li>

<li style="display:none"><label><span>Proveedor</span><ert-select-items items="providers" model="ingredient.providerId" class="ng-isolate-scope "><select class="input ng-pristine  ng-untouched  ng-valid  ng-empty ng-valid-required " name="" ng-change="onChange()" ng-disabled="disabled" ng-model="model" ng-options="item.id as (item.label || item.name) for item in (items | object2Array | filter: { active: &quot;!false&quot; }) | orderBy:&quot;name&quot;" ng-required="required"><option value="" class="ng-binding   " selected="selected"></option><option label="Proveedor Ejemplo" value="number:2">Proveedor Ejemplo</option></select></ert-select-items></label></li>



<li id="ocultate"><label><span>Control de Stock</span><label class="checkbox"><input  type="checkbox" value="0"   id="ing_control"  class="ng-pristine  ng-untouched  ng-valid  ng-empty " onchange="javascript:showContentc()"> <span></span></label></label></li>
</ul>



 <h3 class="margined"><span class="ng-binding ">Configuración avanzada</span></h3>
<section><h4 class="ng-binding ">Añadir costo del Ingrediente a la "Orden"</h4><ul class="list edit"><li><label class="checkbox setting"><input  type="checkbox" class="ng-pristine  ng-untouched  ng-valid  ng-empty " value="0"  id="ing_mostrarcosto"> <span class="ng-binding ">Añadir costo</span></label></li><li class="ng-hide "><!-- <p><em class="ng-binding ">Este es un medio de pago del sistema. No se puede cambiar  el nombre.</em></p>--></li>

<li class="clarification"><p class="ng-binding ">Si activa la opción, el costo de este ingrediente será agregado como adición al precio del producto y se sumara al precio final de la "Orden", siempre y cuando sea una adición. De lo contrario sólo mostrara el costo.</p></li>

</ul></section>
      
      </div>
<div class="button-container"><button class="button button-action"  type="submit" id="myButton"  data-loading-text="Cargando...""  autocomplete="on">Guardar</button> <button class="button button-light" onclick="window.location.href='ingredientes.php'">Cancelar</button></div>



  <script>
$(document).ready(function(){
  $("#myButton").click(function(){
    $("#myButton").addClass("loading");
  });

//VALIDO QUE CUANDO SE SELCCIONA CONTROL STOCK, TODO LOS DEMAS SE DESACTIVE Y SE COLOQUE 1
$('#ing_control').on('change', function(){
   $('#hdncustom7').val(this.checked ? 1 : 0); // input control se activa o desactiva 
   $("#hdncustom8").prop('checked', false); // checkbox de adicion se deselcciona
   $("#ing_mostrarcosto").prop('checked', false); // checkbox de añadir costo se desacativa
   $('#hdncustom9').val(this.checked ? 0 : 0); // input de mostrar costo se pone en 0 desactivado
   $("#ing_adicion").prop('checked', false); // checkbox de adicion se deselcciona
  //$("#ing_mostrarcosto").prop('disabled', true);
   $('#hdncustom8').val(this.checked ? 0 : 0); //input adicion se desactiva totalmente
     document.getElementById('ing_mostrarcosto').disabled = document.getElementById('ing_control').checked; //  checkbox de mostrar costo se descativa y se vuelve a
     //$("#ing_mostrarcosto").children().prop('disabled', true);
});
$('#ing_mostrarcosto').on('change', function(){
   $('#hdncustom9').val(this.checked ? 1 : 0);
});

$('#ing_adicion').on('change', function(){
   $('#hdncustom8').val(this.checked ? 1 : 0);
  $('#hdncustom7').val(this.checked ? 0 : 0);
     $("#ing_control").prop('checked', false);
     $("#ing_mostrarcosto").prop('checked', false); // checkbox de añadir costo se desacativa
   $('#hdncustom9').val(this.checked ? 0 : 0); // input de mostrar costo se pone en 0 desactivado
    document.getElementById('ing_mostrarcosto').disabled = document.getElementById('ing_control').checked; //  checkbox de mostrar costo se descativa y se vuelve a
    // document.getElementById('ing_mostrarcosto').disabled = document.getElementById('ing_adicion').checked;
});

});

   function showContent() {
        element = document.getElementById("ocultate");
        check = document.getElementById("ing_adicion");
        if (check.checked) {
            element.style.display='none';


        }
        else {
            element.style.display='block';
               
        }
    }

$('#ing_adicion').on('change', function(){
   $('#hdncustom8').val(this.checked ? 1 : 0);
  $('#hdncustom7').val(this.checked ? 0 : 0);
     $("#hdncustom8").prop('checked', false);
});

   function showContentc() {
        element = document.getElementById("ocultateadic");
        check = document.getElementById("ing_control");
        if (check.checked) {
            element.style.display='none';


        }
        else {
            element.style.display='block';
               
        }
    }


</script>
<input type="hidden" value="0" id="hdncustom7" name="ing_control" />
<input type="hidden" value="0" id="hdncustom8" name="ing_adicion" />
<input type="hidden" value="0" id="hdncustom9" name="ing_mostrarcosto" />
   <input type="hidden" class="form-control" id="MM_insert" name="MM_insert" value="form1">
    <input type="hidden" name="MM_insert" value="form1" />
</div></ert-ingredients-new></aside></form>


