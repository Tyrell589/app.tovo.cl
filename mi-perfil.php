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
require_once('Connections/conexion_restaurant.php'); 
$varDato_datosusuario = "0";
if (isset($_SESSION["MM_IdUsuario"])) {
  $varDato_datosusuario = $_SESSION["MM_IdUsuario"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosusuario = sprintf("SELECT * FROM usuario WHERE usuario.usu_codigo = %s", GetSQLValueString($varDato_datosusuario, "int"));
$datosusuario = mysql_query($query_datosusuario, $conexion_restaurant) or die(mysql_error());
$row_datosusuario = mysql_fetch_assoc($datosusuario);
$totalRows_datosusuario = mysql_num_rows($datosusuario);


$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}

if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form1")) {
  $updateSQL = sprintf("UPDATE usuario SET  usu_nombre=%s, usu_contrasena=%s, usu_imagenperfil=%s WHERE usu_codigo='".$_SESSION['MM_IdUsuario']."'",
                            GetSQLValueString($_POST['usu_nombre'], "text"),
                       GetSQLValueString($_POST['usu_contrasena'], "text"),
                       GetSQLValueString($_POST['usu_imagenperfil'], "text"),
                      
                       GetSQLValueString($row_datosusuario['usu_codigo'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());

  $updateGoTo = "mi-perfil.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}
?>
<?php require_once('Connections/conexion_restaurant.php'); ?>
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
<link href="css/edit-user.css" rel="stylesheet">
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
function subirimagen()
{
  self.name = 'opener';
  remote = open('gestionimagenuser.php', 'remote', 'width=700,height=350,location=no,scrollbars=yes,menubars=no,toolbars=no,resizable=yes,fullscreen=no, status=yes');
  remote.focus();
  }
  // Check javascript has loaded
$(document).ready(function(){
 
  // Click event of the showPassword button
  $('#showPassword').on('click', function(){
     
    // Get the password field
    var passwordField = $('#usu_contrasena');
 
    // Get the current type of the password field will be password or text
    var passwordFieldType = passwordField.attr('type');
 
    // Check to see if the type is a password field
    if(passwordFieldType == 'password')
    {
        // Change the password field to text
        passwordField.attr('type', 'text');

      $('#no').show(); //oculto mediante id
        // Change the Text on the show password button to Hide
        $(this).val('Ocultar');
    } else {
        // If the password field type is not a password field then set it to password
        passwordField.attr('type', 'password');
    $('#si').show(); //oculto mediante id
    $('#no').hide(); //oculto mediante id
        // Change the value of the show password button to Show
        $(this).val('Mostrar');
    }
  });
});


</script>
<script type="text/javascript" language="javascript">
$(document).ready(function(){

function activarBoton() {
    if(verificar()) {
        myButton.disabled=false;
             //  $('#input-error').find('span').remove(); 
              // $("#cli_nombre").removeClass("ng-dirty ng-valid-parse ng-not-empty ng-valid ng-valid-required");
             
    }
    else {
        myButton.disabled=true;
       //  $( "#input-error" ).append( "<span ng-message='required' class='ng-scope'>Este campo es obligatorio</span>" );
       //     $("#cli_nombre").addClass("ng-dirty ng-valid-parse ng-empty ng-invalid ng-invalid-required");
          
               
    }
}

function verificar() {
    if( cli_nombre.value==="" )
        return false;
         if( usu_contrasena.value==="" )
        return false;
    return true;
}

var myButton = document.getElementById("myButton");
myButton.disabled = true;
var cli_nombre = document.form1.usu_nombre;
var usu_contrasena = document.form1.usu_contrasena;
usu_nombre.onkeyup = activarBoton;
usu_contrasena.onkeyup = activarBoton;

});

$(document).ready(function(){
   $('#button').click(function(){
          var button = document.getElementById("myButton");
$("#myButton").removeAttr("disabled");
      });
   
});
</script>
  
  <div class="subtop"><div class="subtop-wrapper"></div></div>



   <div id="body">
<main><div class="wrapper"> 
 <?php include("includes/sidebar-cuenta.php"); ?>



<div class="content">




<!-- uiView:  --><ui-view class="ng-scope "><ert-account-info class="ng-scope  ng-isolate-scope "><h1>Información de Cuenta</h1>




<div class="settings-module">
  
  <form action="<?php echo $editFormAction; ?>" method="post" name="form1" id="form1"  onsubmit="return validateformusuario();">

<div class="panel space-4">
  <div class="panel-header">
Modificar mis datos
  </div>
  <div class="panel-body">

<div class="line line-dashed line-lg pull-in"></div>
 <div class="form-group pull-in clearfix">
                    <label class="col-sm-2 control-label">Rol de Usuario</label>
                      <div class="col-sm-10">
                        <input class="form-control" type="text" placeholder="<?php echo htmlentities(ObtenerNombreRoles($row_datosusuario['rol_codigo']), ENT_COMPAT, 'utf-8'); ?>" disabled=""><div class="_1q2kH"><div id="disable-tooltip" data-for="tooltip-element" data-tip="true"><svg class="mdi-icon Ra4YQ" width="24" height="24" fill="currentColor" viewBox="0 0 24 24"><path d="M12,17A2,2 0 0,0 14,15C14,13.89 13.1,13 12,13A2,2 0 0,0 10,15A2,2 0 0,0 12,17M18,8A2,2 0 0,1 20,10V20A2,2 0 0,1 18,22H6A2,2 0 0,1 4,20V10C4,8.89 4.9,8 6,8H7V6A5,5 0 0,1 12,1A5,5 0 0,1 17,6V8H18M12,3A3,3 0 0,0 9,6V8H15V6A3,3 0 0,0 12,3Z"></path></svg></div></div>
                      </div>
                    </div>



<div class="line line-dashed line-lg pull-in"></div>
 <div class="form-group pull-in clearfix _228zX">
                    <label class="col-sm-2 control-label">Nombres</label>
                      <div class="col-sm-10">
<input type="text" class="campo" required="" name="usu_nombre" id="usu_nombre" value="<?php echo htmlentities($row_datosusuario['usu_nombre'], ENT_COMPAT, 'utf-8'); ?>" data-required="true" aria-required="true">
<span class="help-block"></span>
</div>
 

</div>


<div class="line line-dashed line-lg pull-in"></div>
 <div class="form-group pull-in clearfix _228zX">
                    <label class="col-sm-2 control-label">Contraseña</label>
                      <div class="col-sm-10">
                        <input  required=""  class="campo" name="usu_contrasena" id="usu_contrasena" type="password" value="<?php echo htmlentities($row_datosusuario['usu_contrasena'], ENT_COMPAT, 'utf-8'); ?>" >

<span id="showPassword"><svg  id="si" viewBox="0 0 24 24" class="_2Oscw _337Ip" style="width: 20px; height: 20px;"><path d="M12,9A3,3 0 0,0 9,12A3,3 0 0,0 12,15A3,3 0 0,0 15,12A3,3 0 0,0 12,9M12,17A5,5 0 0,1 7,12A5,5 0 0,1 12,7A5,5 0 0,1 17,12A5,5 0 0,1 12,17M12,4.5C7,4.5 2.73,7.61 1,12C2.73,16.39 7,19.5 12,19.5C17,19.5 21.27,16.39 23,12C21.27,7.61 17,4.5 12,4.5Z"></path>

<svg id="no" viewBox="0 0 24 24" class="_2Oscw _2Vo6J" style="width: 20px; height: 20px;display:none"><path d="M11.83,9L15,12.16C15,12.11 15,12.05 15,12A3,3 0 0,0 12,9C11.94,9 11.89,9 11.83,9M7.53,9.8L9.08,11.35C9.03,11.56 9,11.77 9,12A3,3 0 0,0 12,15C12.22,15 12.44,14.97 12.65,14.92L14.2,16.47C13.53,16.8 12.79,17 12,17A5,5 0 0,1 7,12C7,11.21 7.2,10.47 7.53,9.8M2,4.27L4.28,6.55L4.73,7C3.08,8.3 1.78,10 1,12C2.73,16.39 7,19.5 12,19.5C13.55,19.5 15.03,19.2 16.38,18.66L16.81,19.08L19.73,22L21,20.73L3.27,3M12,7A5,5 0 0,1 17,12C17,12.64 16.87,13.26 16.64,13.82L19.57,16.75C21.07,15.5 22.27,13.86 23,12C21.27,7.61 17,4.5 12,4.5C10.6,4.5 9.26,4.75 8,5.2L10.17,7.35C10.74,7.13 11.35,7 12,7Z"></path></svg>

</svg></span>
<span></span>


                      </div>
                    </div>


<div class="line line-dashed line-lg pull-in"></div>


</div>





  <div class="panel-body photos-section">
    <div class="row">
      <div class="col-lg-4 text-center">
        <div class="profile_pic_container picture-main space-sm-2 space-md-2">
          <div class="media-photo profile-pic-background">
            <img alt="<?php echo ObtenerNombreUsuario ($_SESSION['MM_IdUsuario']); ?>" height="225" src="<?php if ((isset ( $row_datosusuario['usu_imagenperfil'])) && ( $row_datosusuario['usu_imagenperfil']!="")) {   ?>imagenes/usuarios/<?php echo ObtenerfotoUsuario ($_SESSION['MM_IdUsuario']); ?><?php  } else  { ?>imagenes/usuarios/man.svg<?php }?>?v=2" title="<?php echo ObtenerNombreUsuario ($_SESSION['MM_IdUsuario']); ?>" width="225">
          </div>
          <div class="media-photo media-round">
            <img alt="<?php echo ObtenerNombreUsuario ($_SESSION['MM_IdUsuario']); ?>" height="225" src="<?php if ((isset ( $row_datosusuario['usu_imagenperfil'])) && ( $row_datosusuario['usu_imagenperfil']!="")) {   ?>imagenes/usuarios/<?php echo ObtenerfotoUsuario ($_SESSION['MM_IdUsuario']); ?><?php  } else  { ?>imagenes/usuarios/man.svg<?php }?>?v=2" title="<?php echo ObtenerNombreUsuario ($_SESSION['MM_IdUsuario']); ?>" width="225">
          </div>
         
        </div>
      </div>
      <div class="col-lg-8">
        <ul class="list-layout picture-tiles clearfix ui-sortable"></ul>

        <p>
         La foto te identificará dentro del sistema, sube una foto en la que se vea claramente tu cara.
        </p>

        <div class="row row-condensed">
            <div class="col-md-6 space-sm-2 js-take-photo">
              <td><p>
          <input name="usu_imagenperfil"  type="text" class="campo" value="<?php echo htmlentities($row_datosusuario['usu_imagenperfil'], ENT_COMPAT, 'utf-8'); ?>" size="32" readonly="readonly" id="usu_imagenperfil"/>
        </p>
          <p>
            <input name="button" type="button" class="button button-action ng-binding " id="button" onclick= "javascript:subirimagen();" value="Subir Imagen" />
                <a class="link" title="Eliminar Imagen" id="buttoneli"  ><span>Eliminar</span></a> </p></td>
            </div>
          
        </div>
      </div>
    </div>
  </div>
<footer class="panel-footer text-right bg-light lter">
<button type="submit" id="myButton" class="btn btn-success btn-s-xs"><i class="fa fa-save"></i> Actualizar mis datos</button>
</footer>


</div>


     
      <input type="hidden" name="MM_update" value="form1" />
  
 
    </p>
  </form>


</div></ert-account-info></ui-view></div></div></main></div>
  <script>

$(document).ready(function(){
   $('#buttoneli').click(function(){
          var button = document.getElementById("buttoneli");
$("#myButton").removeAttr("disabled");
$('#usu_imagenperfil').attr("value", "");
      });
   
});
</script>
  



  
  <?php include("includes/prepie.php"); ?>

<script src="bootstrap/js/jquery-1.11.3.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
  <?php include("includes/pie.php"); ?>
  <!-- InstanceEndEditable -->
  </body>
<!-- InstanceEnd --></html>