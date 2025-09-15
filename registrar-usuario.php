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




// *** Redirect if username exists
$MM_flag="MM_insert";
if (isset($_POST[$MM_flag])) {
  $MM_dupKeyRedirect="alta-email-repetido.php";
  $loginUsername = $_POST['usu_email'];
  $LoginRS__query = sprintf("SELECT usu_email FROM usuario WHERE usu_email=%s", GetSQLValueString($loginUsername, "text"));
  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $LoginRS=mysql_query($LoginRS__query, $conexion_restaurant) or die(mysql_error());
  $loginFoundUser = mysql_num_rows($LoginRS);

  //if there is a row in the database, the username was found - can not add the requested username
  if($loginFoundUser){
    $MM_qsChar = "?";
    //append the username to the redirect page
    if (substr_count($MM_dupKeyRedirect,"?") >=1) $MM_qsChar = "&";
    $MM_dupKeyRedirect = $MM_dupKeyRedirect . $MM_qsChar ."requsername=".$loginUsername;
    header ("Location: $MM_dupKeyRedirect");
    exit;
  }
}
// *** Redirect if username exists
$MM_flag="MM_insert";
if (isset($_POST[$MM_flag])) {
  $MM_dupKeyRedirect="alta-usuario-repetido.php";
  $loginUsername = $_POST['usu_login'];
  $LoginRS__query = sprintf("SELECT usu_login FROM usuario WHERE usu_login=%s", GetSQLValueString($loginUsername, "text"));
  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $LoginRS=mysql_query($LoginRS__query, $conexion_restaurant) or die(mysql_error());
  $loginFoundUser = mysql_num_rows($LoginRS);

  //if there is a row in the database, the username was found - can not add the requested username
  if($loginFoundUser){
    $MM_qsChar = "?";
    //append the username to the redirect page
    if (substr_count($MM_dupKeyRedirect,"?") >=1) $MM_qsChar = "&";
    $MM_dupKeyRedirect = $MM_dupKeyRedirect . $MM_qsChar ."requsername=".$loginUsername;
    header ("Location: $MM_dupKeyRedirect");
    exit;
  }
}

$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form1")) {
  $insertSQL = sprintf("INSERT INTO usuario (usu_nombre, usu_estado, rol_codigo, usu_email, usu_login, usu_contrasena, usu_repartidor, usu_telefono,usu_pin) VALUES (%s,  %s, %s, %s, %s, %s, %s, %s, %s)",
                       GetSQLValueString($_POST['usu_nombre'], "text"),
                       GetSQLValueString($_POST['usu_estado'], "text"),
                       GetSQLValueString($_POST['rol_codigo'], "int"),
                       GetSQLValueString($_POST['usu_email'], "text"),
                       GetSQLValueString(replace_specials_characters($_POST['usu_login']), "text"),
                       GetSQLValueString($_POST['usu_contrasena'], "text"),
                      GetSQLValueString($_POST['usu_repartidor'], "int"),
                      GetSQLValueString($_POST['usu_telefono'], "int"),
                      GetSQLValueString($_POST['usu_pin'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($insertSQL, $conexion_restaurant) or die(mysql_error());

  $insertGoTo = "usuario.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $insertGoTo));
}

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultaroles = "SELECT * FROM rol ORDER BY rol.rol_nombre ASC";
$consultaroles = mysql_query($query_consultaroles, $conexion_restaurant) or die(mysql_error());
$row_consultaroles = mysql_fetch_assoc($consultaroles);
$totalRows_consultaroles = mysql_num_rows($consultaroles);
?>


<script type="text/javascript" language="javascript">
$(document).ready(function(){

function activarBoton() {
    if(verificar()) {
        myButton.disabled=false;
              
           $("#usu_login").removeClass("ng-dirty ng-valid-parse ng-empty ng-invalid ng-invalid-required");
     $('#input-error').find('span').remove(); 
    }
    else {
        myButton.disabled=true;
       
   
               
    }
}

function verificar() {

      if( usu_login.value==="" )    
        return false;
          if( usu_contrasena.value==="" )
        return false;
         if( rol_codigo.value==="" )
        return false;
              if( usu_email.value==="" )
        return false;
     if( usu_nombre.value==="" )
        return false;
    return true;
}

var myButton = document.getElementById("myButton");
myButton.disabled = true;
var usu_login = document.form1.usu_login;
var usu_contrasena = document.form1.usu_contrasena;
var rol_codigo = document.form1.rol_codigo;
var usu_email = document.form1.usu_email;
var usu_nombre = document.form1.usu_nombre;

usu_login.onkeyup = usu_contrasena.onkeyup =  activarBoton;
usu_login.onkeyup = rol_codigo.onchange = activarBoton;
usu_login.onkeyup = usu_email.onkeyup = activarBoton;
usu_login.onkeyup = usu_nombre.onkeyup = activarBoton;
document.form1.usu_login.focus();



});


//fisrt function setInputFilter
function setInputFilter(textbox, inputFilter) {
  ["input", "keydown", "keyup", "mousedown", "mouseup", "select", "contextmenu", "drop"].forEach(function(event) {
    textbox.addEventListener(event, function() {
      if (inputFilter(this.value)) {
        this.oldValue = this.value;
        this.oldSelectionStart = this.selectionStart;
        this.oldSelectionEnd = this.selectionEnd;

          
      } else if (this.hasOwnProperty("oldValue")) {
        this.value = this.oldValue;
        this.setSelectionRange(this.oldSelectionStart, this.oldSelectionEnd);

              $( "#input-error2" ).append( "<span ng-message='required' class='ng-scope'>Formato Inválido</span>" );
            $("#usu_pin").addClass("ng-dirty ng-valid-parse ng-empty ng-invalid ng-invalid-required");
      }
    });
  });
}

//aplicando el filtro
setInputFilter(document.getElementById("usu_pin"), function(value) {
  return /^\d*$/.test(value);

});

       function activarBoton() {
    if(verificar()) {
        //dataConfirmOKdeletep.disabled=false;
   $('#input-error2').find('span').remove(); 
               $("#usu_pin").removeClass("ng-dirty ng-valid-parse ng-not-empty ng-valid ng-valid-required");
   
    }
    else {
        dataConfirmOKdeletep.disabled=true;
                    $( "#input-error2" ).append( "<span ng-message='required' class='ng-scope'>Este campo es obligatorio</span>" );
            $("#usu_pin").addClass("ng-dirty ng-valid-parse ng-empty ng-invalid ng-invalid-required"); 


    }
}

var myButton = document.getElementById("myButton");
myButton.disabled = true;
var usu_pin = document.form1.usu_pin;
usu_pin.onkeyup  = activarBoton;


function verificar() {
    if( usu_pin.value==="" )
        return false;
    return true;
}
//end function setInputFilter
</script>

<aside ui-view="" class="ng-scope "><ert-guests-new class="ng-scope  ng-isolate-scope "><div class="content"><h2><span>Nuevo Usuario</span></h2>
<section>
<form action="<?php echo $editFormAction; ?>" name="form1" class="form-horizontal" id="form1" method="post">
      <ul class="list edit">
         <li>
            <label class="required"><span>Usuario </span><input class="input-half ng-pristine    ng-isolate-scope  ng-empty ng-invalid ng-invalid-required ng-valid-pattern   ng-touched  " name="usu_login" name="usu_login" maxlength="20" autocomplete="new-text" required=""> </label><!-- ngIf: form.short_login.$dirty -->
                 <div class="input-error ng-inactive " id="input-error"></div>
         </li>
         <li>
            <label class="required"><span>Clave </span><input name="usu_contrasena" required   id="usu_contrasena" type="password"  autocomplete="new-password" class="ng-pristine  ng-untouched   ng-empty ng-invalid ng-invalid-required  "></label><!-- ngIf: form.password.$dirty -->
         </li>
   
         <li>
            <label ng-class="{ required: !user.admin }" class="required ">
               <span>Rol </span>
     <select name="rol_codigo" required class="ng-pristine   ng-valid  ng-empty  ng-touched  " id="rol_codigo">
      <option value="" class="input ng-pristine  ng-untouched   ng-empty ng-invalid ng-invalid-required  " selected="selected">-- Seleccionar Rol --</option>
        <?php
do {  
?>
        <option value="<?php echo $row_consultaroles['rol_codigo']?>"><?php echo $row_consultaroles['rol_nombre']?></option>
        <?php
} while ($row_consultaroles = mysql_fetch_assoc($consultaroles));
  $rows = mysql_num_rows($consultaroles);
  if($rows > 0) {
      mysql_data_seek($consultaroles, 0);
    $row_consultaroles = mysql_fetch_assoc($consultaroles);
  }
?>
      </select>


            </label>
            <!-- ngIf: form.role_id.$dirty -->
         </li>

                <li>
            <label ><span>PIN </span><input name="usu_pin" required type="text"  id="usu_pin" class="ng-pristine  ng-untouched   ng-empty ng-invalid ng-invalid-required  " autocomplete="off"  maxlength="8" ></label><!-- ngIf: form.name.$dirty -->
            <div class="input-error ng-inactive " id="input-error2"></div>
         </li>
 
         <li>
            <label class="required"><span>E-mail </span><input name="usu_email" required type="email"  id="usu_email" class="ng-pristine  ng-untouched   ng-empty ng-valid-email ng-invalid ng-invalid-required  " autocomplete="off"></label><!-- ngIf: form.email.$dirty -->
         </li>
         <li>
            <label class="required"><span>Nombre </span><input name="usu_nombre" required type="text"  id="usu_nombre" class="ng-pristine  ng-untouched   ng-empty ng-invalid ng-invalid-required  " autocomplete="off"></label><!-- ngIf: form.name.$dirty -->
         </li>
         <li><label><span>Teléfono </span><input name="usu_telefono"  type="text"  id="usu_telefono"  class="ng-pristine  ng-untouched  ng-valid  ng-empty " autocomplete="off"></label></li>
       
        
         <li><label><span>Es repartidor </span><label class="checkbox"><input name="usu_repartidor"  value="0"   id="usu_repartidor"  type="checkbox" class="ng-pristine  ng-untouched  ng-valid  ng-empty "> <span></span></label></label></li>
         <li><label><span>Activo </span><label class="checkbox"><input type="checkbox" value="1"   id="usu_estado"  type="checkbox" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty " checked> <span></span></label></label></li>
      </ul>
      <div class="button-container outdent">

       <button type="submit" id="myButton"  data-loading-text="Cargando..." class="button button-action" autocomplete="on">
  Guardar
</button>
<script>
$(document).ready(function(){
  $("#myButton").click(function(){
    $("#myButton").addClass("loading");
$('#myButton').removeClass(("loading"), 3000);
  });

});



$('#usu_estado').on('change', function(){
   $('#hdncustom8').val(this.checked ? 1 : 0);
});
$('#usu_repartidor').on('change', function(){
   $('#hdncustom9').val(this.checked ? 1 : 0);
});

</script>

       <button class="button button-light"  onclick="window.location.href='usuario.php'" type="button">Cancelar</button></div>
<input type="hidden" value="1" id="hdncustom8" name="usu_estado" />
<input type="hidden" value="0" id="hdncustom9" name="usu_repartidor" />
        <input type="hidden" class="form-control" id="MM_insert" name="MM_insert" value="form1">
  <input type="hidden" name="MM_insert" value="form1" />
   </form>
</section>









</div></ert-guests-new></aside>
<?php
mysql_free_result($consultaroles);
?>
