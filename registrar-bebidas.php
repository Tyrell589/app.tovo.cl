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

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form1")) {
  $insertSQL = sprintf("INSERT INTO bebida (beb_nombre, beb_descripcion, beb_imagen, cbe_codigo, beb_stockminimo, beb_stocktotal, beb_precio, beb_estado, beb_vender, beb_control) VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s)",
                       GetSQLValueString($_POST['beb_nombre'], "text"),
                       GetSQLValueString($_POST['beb_descripcion'], "text"),
                       GetSQLValueString($_POST['beb_imagen'], "text"),
                       GetSQLValueString($_POST['cbe_codigo'], "int"),
                       GetSQLValueString($_POST['beb_stockminimo'], "int"),
                       GetSQLValueString($_POST['beb_stocktotal'], "int"),
                       GetSQLValueString($_POST['beb_precio'], "double"),
                       GetSQLValueString($_POST['beb_estado'], "int"),
                        GetSQLValueString($_POST['beb_vender'], "int"),
                       GetSQLValueString($_POST['beb_control'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($insertSQL, $conexion_restaurant) or die(mysql_error());

  $insertGoTo = "bebidas.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $insertGoTo));
}

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultabebidas = "SELECT * FROM categoriabebida ORDER BY categoriabebida.cbe_nombre ASC";
$consultabebidas = mysql_query($query_consultabebidas, $conexion_restaurant) or die(mysql_error());
$row_consultabebidas = mysql_fetch_assoc($consultabebidas);
$totalRows_consultabebidas = mysql_num_rows($consultabebidas);
?>


  <script>
function subirimagenbebida()
{
  self.name = 'opener';
  remote = open('gestionimagenbebida.php', 'remote', 'width=700,height=350,location=no,scrollbars=yes,menubars=no,toolbars=no,resizable=yes,fullscreen=no, status=yes');
  remote.focus();
  }

</script>
<script>

function pagoOnChange(sel) {
      if (sel.value=="1"){
           divC = document.getElementById("nCuenta");
           divC.style.display = "";

           divT = document.getElementById("nTargeta");
           divT.style.display = "none";

      }else{

           divC = document.getElementById("nCuenta");
           divC.style.display="none";

           divT = document.getElementById("nTargeta");
           divT.style.display = "";
      }
}
</script>

<aside ui-view="" class="ng-scope "><ert-guests-new class="ng-scope  ng-isolate-scope "><div class="content"><h2><span>Nueva Bebida</span></h2>
      <section>
<form action="<?php echo $editFormAction; ?>" name="form1" class="form-horizontal" id="form1" method="post" onsubmit="javascript:return validaralta();">
  
 
  <div class="form-group">
 
      <label for="cbe_codigo" class="col-sm-3 control-label required" style="text-align: inherit;"><span>Categoria</span></label>
    
    <div class="col-sm-8">
      <select name="cbe_codigo" required="" class="form-control" id="cbe_codigo"><option value="" class="" selected="selected">-- elegir --</option>
        <?php
do {  
?>
        <option value="<?php echo $row_consultabebidas['cbe_codigo']?>"><?php echo $row_consultabebidas['cbe_nombre']?></option>
        <?php
} while ($row_consultabebidas = mysql_fetch_assoc($consultabebidas));
  $rows = mysql_num_rows($consultabebidas);
  if($rows > 0) {
      mysql_data_seek($consultabebidas, 0);
	  $row_consultabebidas = mysql_fetch_assoc($consultabebidas);
  }
?>
      </select>
      
    </div>
    
  </div>

    <div class="form-group">
    <label for="beb_nombre" class="col-sm-3 control-label required" style="text-align: inherit;">Nombre<span></span></label>
    
    <div class="col-sm-8">
      <input name="beb_nombre"  required="" type="text" class="form-control" id="beb_nombre" >
    </div>
    
  </div>
  <div class="form-group">
    <label for="beb_descripcion" class="col-sm-3 control-label" style="text-align: inherit;">Descripción</label>
    <div class="col-sm-8">
      <input name="beb_descripcion" type="text" class="form-control" id="beb_descripcion" >
    </div>
  </div>
       <div class="form-group">
      <label for="beb_imagen"  class="col-sm-3 control-label" style="text-align: inherit;">Imágen</label>
      
      <div class="col-sm-8">
        <input name="beb_imagen" readonly="readonly" required="" type="text" class="form-control" id="beb_imagen" >
       
        </div>
       
      </div>

      <div class="form-group">
    
      <div class="col-sm-offset-3 col-sm-8">
       
              <input name="button" type="button" class="btn btn-success" id="button" onclick= "javascript:subirimagenbebida();" value="Subir Imagen" /> 

        </div>
      </div>
  
  <div class="form-group">
    <label  for="beb_precio" class="col-sm-3 control-label required" style="text-align: inherit;"><span>Precio</span></label>
    
    <div class="col-sm-8">
      

      <div class="input-group">
  <span class="input-group-addon">$</span>
  <input  min="0" name="beb_precio" required="" type="number"  step="any" id="beb_precio" type="text" class="form-control" aria-label="Amount (to the nearest dollar)">
  <span class="input-group-addon">.00</span>
</div>
    </div>
    
  </div>
      <div class="form-group">
    <label for="beb_estado" class="col-sm-3 control-label required" style="text-align: inherit;"><span>Estado</span></label>
    
    <div class="col-sm-8">
      <select name="beb_estado" required="" class="form-control" id="beb_estado">
            <option value="1" <?php if (!(strcmp(1, ""))) {echo "SELECTED";} ?>>Activo</option>
            <option value="0" <?php if (!(strcmp(0, ""))) {echo "SELECTED";} ?>>Inactivo</option>
          </select>
    </div>
    
  </div>


   <div class="form-group">
    <label for="beb_vender" class="col-sm-3 control-label required" style="text-align: inherit;"><span>Permitir vender sin disponibilidad</span></label>
    
    <div class="col-sm-8">
        <select name="beb_vender"  required="" class="form-control" id="beb_vender"><option value="" class="" selected="selected">-- elegir --</option>
            <option value="1" <?php if (!(strcmp(1, ""))) {echo "SELECTED";} ?>>Si</option>
            <option value="0" <?php if (!(strcmp(0, ""))) {echo "SELECTED";} ?>>No</option>
          </select>
    </div>
    
  </div>

      <div class="form-group">
    <label for="beb_control" class="col-sm-3 control-label required" style="text-align: inherit;"><span>Control de Stock</span></label>
    
    <div class="col-sm-8">
        <select name="beb_control" onChange="pagoOnChange(this)" required="" class="form-control" id="beb_control"><option value="" class="" selected="selected">-- elegir --</option>
            <option value="1" <?php if (!(strcmp(1, ""))) {echo "SELECTED";} ?>>Si</option>
            <option value="0" <?php if (!(strcmp(0, ""))) {echo "SELECTED";} ?>>No</option>
          </select>
    </div>
    
  </div>
<div id="nCuenta" style="display:none;">

  
    <div class="form-group">
    <label for="beb_stockminimo" class="col-sm-3 control-label required" style="text-align: inherit;"><span>Stock Minimo</span></label>
    
    <div class="col-sm-8">
      <input name="beb_stockminimo" min="0"   type="number" class="form-control" id="beb_stockminimo" >
    </div>
    
  </div>
  
    <div class="form-group">
    <label for="beb_stocktotal" class="col-sm-3 control-label required" style="text-align: inherit;"><span>Stock Total</span></label>
    
    <div class="col-sm-8">
      <input name="beb_stocktotal" min="0"   type="number" class="form-control" id="beb_stocktotal" >
    </div>
    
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
  <input type="hidden" class="form-control" id="MM_insert" name="MM_insert" value="form1">
  <input type="hidden" name="MM_insert" value="form1" />
</form>
</section></div></ert-guests-new></aside>

<?php
mysql_free_result($consultabebidas);
?>
