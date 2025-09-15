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

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form2")) {
  $insertSQL = sprintf("INSERT INTO plato (cat_codigo, pla_nombre, pla_descripcion, pla_imagen, pla_precio, pla_estado) VALUES (%s, %s, %s, %s, %s, %s)",
                       GetSQLValueString($_POST['cat_codigo'], "int"),
                       GetSQLValueString($_POST['pla_nombre'], "text"),
                       GetSQLValueString($_POST['pla_descripcion'], "text"),
                       GetSQLValueString($_POST['pla_imagen'], "text"),
                       GetSQLValueString($_POST['pla_precio'], "double"),
                       GetSQLValueString($_POST['pla_estado'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($insertSQL, $conexion_restaurant) or die(mysql_error());

  $insertGoTo = "platos.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $insertGoTo));
}

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultacategoriaplato = "SELECT * FROM categoriaplato ORDER BY categoriaplato.cat_nombre ASC";
$consultacategoriaplato = mysql_query($query_consultacategoriaplato, $conexion_restaurant) or die(mysql_error());
$row_consultacategoriaplato = mysql_fetch_assoc($consultacategoriaplato);
$totalRows_consultacategoriaplato = mysql_num_rows($consultacategoriaplato);
?>


  <script>
function subirimagenplato()
{
  self.name = 'opener';
  remote = open('gestionimagenplato.php', 'remote', 'width=700,height=350,location=no,scrollbars=yes,menubars=no,toolbars=no,resizable=yes,fullscreen=no, status=yes');
  remote.focus();
  }

</script>


<aside ui-view="" class="ng-scope "><ert-guests-new class="ng-scope  ng-isolate-scope "><div class="content"><h2><span>Nuevo Plato</span></h2>
     
<form action="<?php echo $editFormAction; ?>" name="form2" class="form-horizontal" id="form2" method="post" onsubmit="javascript:return validaralta();">





<div class="form-group">
      <label for="cat_codigo" class="col-sm-3 control-label required"style="text-align: inherit;">Categoria<span></span></label>
    
    <div class="col-sm-8">
      <select name="cat_codigo" required=""  class="form-control" id="cat_codigo"><option value="" class="" selected="selected">-- elegir --</option>
        <?php
do {  
?>
        <option value="<?php echo $row_consultacategoriaplato['cat_codigo']?>"><?php echo $row_consultacategoriaplato['cat_nombre']?></option>
        <?php
} while ($row_consultacategoriaplato = mysql_fetch_assoc($consultacategoriaplato));
  $rows = mysql_num_rows($consultacategoriaplato);
  if($rows > 0) {
      mysql_data_seek($consultacategoriaplato, 0);
	  $row_consultacategoriaplato = mysql_fetch_assoc($consultacategoriaplato);
  }
?>
      </select>
      
    </div>
    
  </div>
  <div class="alert alert-danger oculto" role="alert" id="aviso1"><span class="glyphicon glyphicon-remove"></span> Necesitamos saber tu nombre.</div>


    <div class="form-group">
    <label for="pla_nombre" class="col-sm-3 control-label required" style="text-align: inherit;"><span>Nombre</span></label>
    
    <div class="col-sm-8">
      <input name="pla_nombre" required="" type="text" class="form-control" id="pla_nombre" >
    </div>
    
  </div>
  <div class="form-group">
    <label for="pla_descripcion" class="col-sm-3 control-label" style="text-align: inherit;">Descripción</label>
    <div class="col-sm-8">
      <input name="pla_descripcion" type="text" class="form-control" id="pla_descripcion" >
    </div>
  </div>
       <div class="form-group">
      <label for="pla_imagen"  class="col-sm-3 control-label required" style="text-align: inherit;">Imágen<span></span></label>
      
      <div class="col-sm-8">
        <input name="pla_imagen"  readonly="readonly" required="" type="text" class="form-control" id="pla_imagen" >
       
        </div>
       
      </div>

      <div class="form-group">
    
      <div class="col-sm-offset-3 col-sm-8">
       
              <input name="button" type="button" class="btn btn-success" id="button" onclick= "javascript:subirimagenplato();" value="Subir Imagen" /> 

        </div>
      </div>
  
  <div class="form-group">
    <label  for="pla_precio" class="col-sm-3 control-label required" style="text-align: inherit;">Precio<span></span></label>
    
    <div class="col-sm-8">
      

      <div class="input-group">
  <span class="input-group-addon">S/.</span>
  <input  min="0" name="pla_precio" step="any" required="" type="number" id="pla_precio" type="text" class="form-control" aria-label="Amount (to the nearest dollar)">
  <span class="input-group-addon">.00</span>
</div>
    </div>
    
  </div>
      <div class="form-group">
    <label for="pla_estado" class="col-sm-3 control-label required" style="text-align: inherit;">Estado<span></span></label>
    
    <div class="col-sm-8">
      <select name="pla_estado" class="form-control" id="pla_estado" >
            <option value="1" <?php if (!(strcmp(1, ""))) {echo "SELECTED";} ?>>Activo</option>
            <option value="0" <?php if (!(strcmp(0, ""))) {echo "SELECTED";} ?>>Inactivo</option>
          </select>
    </div>
    
  </div>
 
  
  
  
  
   <div class="form-group">
      <div class="col-sm-offset-3 col-sm-8">
        <button type="submit" id="myButton"  data-loading-text="Cargando..." class="button button-action" autocomplete="on">
  Guardar
</button>
<script>
  $("button").click(function() {
    var $btn = $(this);
    $btn.button('loading');
    // simulating a timeout
    setTimeout(function () {
        $btn.button('reset');
    }, 1000);
});

</script>
    </div>
  </div>
  <input type="hidden" class="form-control" id="MM_insert" name="MM_insert" value="form2">
  <input type="hidden" name="MM_insert" value="form2" />
</form>
</section></div></ert-guests-new></aside>
<?php
mysql_free_result($consultacategoriaplato);
?>
