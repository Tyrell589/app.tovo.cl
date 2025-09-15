<?php require_once('Connections/conexion_restaurant.php'); ?>
<?php $_SESSION['MM_Username'] ="";
        $_SESSION['MM_UserGroup'] =""; 
     $_SESSION['MM_IdUsuario'] ="";
     $_SESSION['MM_IdRol'] ="";
      ?>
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
?>
<?php
// *** Validate request to login to this site.
if (!isset($_SESSION)) {
  session_start();
}

$loginFormAction = $_SERVER['PHP_SELF'];
if (isset($_GET['accesscheck'])) {
  $_SESSION['PrevUrl'] = $_GET['accesscheck'];
}

if (isset($_POST['usu_login'])) {
  $loginUsername=$_POST['usu_login'];
  $password2=$_POST['usu_contrasena2'];
  $MM_fldUserAuthorization = "rol_codigo";
  $MM_redirectLoginSuccess = "mi-perfil.php";
  $MM_redirectLoginFailed = "confirmacion-cambiar-contrasena.php?m=false";
  $MM_redirecttoReferrer = false;
  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  
  $LoginRS__query=sprintf("SELECT usu_codigo, usu_login, usu_contrasena2, rol_codigo FROM usuario WHERE usu_login=%s  AND usu_contrasena2=%s AND usu_estado=1",
    GetSQLValueString($loginUsername, "text"),GetSQLValueString($password2, "text")); 
   
  $LoginRS = mysql_query($LoginRS__query, $conexion_restaurant) or die(mysql_error());
    $row_LoginRS = mysql_fetch_assoc($LoginRS);
  $loginFoundUser = mysql_num_rows($LoginRS);
  if ($loginFoundUser) {
     $loginStrGroup  = mysql_result($LoginRS,0,'rol_codigo');
    
  if (PHP_VERSION >= 5.1) {session_regenerate_id(true);} else {session_regenerate_id();}
    //declare two session variables and assign them
    $_SESSION['MM_Username'] = $loginUsername;
    $_SESSION['MM_UserGroup'] = $loginStrGroup;       
$_SESSION['MM_IdUsuario'] =  $row_LoginRS["usu_codigo"];  
$_SESSION['MM_IdRol'] =  $row_LoginRS["rol_codigo"];  
    if (isset($_SESSION['PrevUrl']) && false) {
      $MM_redirectLoginSuccess = $_SESSION['PrevUrl'];  
    }
    header("Location: " . $MM_redirectLoginSuccess );
  }
  else {
    header("Location: ". $MM_redirectLoginFailed );
  }
}
?>
<html>

<head>
<meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta content="width=device-width,minimum-scale=1,maximum-scale=1" name="viewport">
        <meta content="TuRestobar" name="application-name">
    <meta name="theme-color" content="#005dab">
    <meta name="msapplication-navbutton-color" content="#005dab">
    <link href="imagenes/favicon.ico" rel="shortcut icon" type="image/x-icon">
    <title>Iniciar Sesión</title>
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <link rel="stylesheet" type="text/css" href="materialize/materialize.min.css">
    <link href="css/animate.css" rel="stylesheet">
  <style>
    body {
    height: 100%;
    cursor: default;
    }


    body {
      background: #e9e9e9;
    }
    #login {
    display: -webkit-flex;
    display: flex;
    -webkit-align-items: center;
    align-items: center;
    -webkit-justify-content: center;
    justify-content: center;
    position: absolute;
    left: 0;
    top: 0;
    width: 100%;
    min-height: 100%;
}
.capaerrores{
        display: none;
        margin-top: 3px;
        background-repeat: no-repeat;
        background-position: left top;
        padding-top: 5px;
        padding-right: 5px;
        padding-bottom: 5px;
        padding-left: 25px;
        padding: 5px 0;
        animation: 0.3s ease 0s 1 shake;
        -webkit-animation: 0.3s 0s ease 1 shake;
        color: #e44;
        line-height: 1.4;
            font-weight: bold;
    font-size: 0.9rem;
}
#login .box h1 {
    background: #fff;
    border-bottom: 1px solid #f2f2f2;
    padding: 10px 0 8px;
    margin: 0;
    text-align: center;
    border-radius: 5px 5px 0 0;
}
#login .box form {
    padding: 40px 45px 35px;
        margin-bottom: 0em;
}
#login .box h1 img {
    display: block;
    width: 200px;
    margin: 0 auto;
}
#login .instructions {
    color: #666;
    text-align: center;
    font-size: 14px;
    padding-right: 12px;
    padding-bottom: 12px;
    padding-left: 12px;
    width: 17rem;
}
#login .message {
    color: #999;
    background: #eee;
    border-color: #e6e6e6;
    border-style: solid none none;
    border-width: 1px;
    padding: 20px 46px;
    margin: -1px 0 -15px;
    font-size: 1.3rem;
    line-height: 1.5rem;
    transition: .3s;
}
#login .button-submit-black {
    background-color: #444;
    border: 1px solid #222;
}
#login .button-submit-black:hover, #login .button-submit-black:focus {
    background-color: #555;
}


#login .button-submit-black:active {
    background-color: #666;
    box-shadow: 0 2px 5px #222 inset
}
  </style>
  <script>
function validateformusuario()
{
    valid = true;
  $("#aviso1").hide("fast");
  $("#aviso2").hide("fast");

  //COLORES
  if ( document.formusuario.usu_login.value == ""){
    $("#aviso1").slideDown("fast");
    
     valid = false;

  }
  if ( document.formusuario.usu_contrasena2.value == ""){
    $("#aviso1").slideDown("fast");

     valid = false;

  }
  return valid;
  }
  </script>
</head>

<body>

  <main >
    <center>
<div id="login">
      <div class="container">
        <div class="z-depth-1 grey lighten-4 row" style="display: inline-block;">
  <div class="box">
        <h1><img src="imagenes/turestobaroscuro.png" alt="TuRestobar" class="responsive-img valign profile-image-login "></h1>

          <form class="col s12" id="formusuario" method="post" name="formusuario" action="<?php echo $loginFormAction; ?>" onsubmit="return validateformusuario();">

<div class="instructions">Ingresa tu usuario y la <strong>contraseña</strong> enviado a tu correo.</div>
        <div id="divquesemuestra" style="display:none; margin: -15px 0 20px;" class="">Ingresando...  <div class="progress">


      <div class="indeterminate"></div> 
    
  </div> </div> <div class="capaerrores animated fadeInDown" id="aviso1" style="
    margin: -15px 0 20px;
">Ingresa tu usuario o contraseña.</div>  
  <?php
 if ($_SERVER['REQUEST_URI']=='/confirmacion-cambiar-contrasena.php?m=false')
{
?>
<div class="capaerrores animated fadeInDown" style="display:block!important;margin: -12px 0 20px;">El usuario y la contraseña no coinciden</div>

<?php
  }
  else 
 { ?>

<?php }?>

            <div class='row'>
              <div class='input-field col s12'>
                <input class='validate' type='text' name="usu_login" id="usu_login"  autofocus />

                <label for='usu_login'>Usuario</label>
              </div>
            </div>

            <div class='row'>
              <div class='input-field col s12'>
                <input class='validate' type='password' name="usu_contrasena2" id="usu_contrasena2"  />
               
                <label for='usu_contrasena2'>Contraseña</label>
              </div>
              <label style='float: right;    width: 100px;'>
              </label>
            </div>

    
            <center>
              <div class='row'>
                <button type="submit"  id="botonpruebafade" class='col s12 btn btn-large waves-effect button-submit-black'>Ingresar</button>
              </div>
            </center>
            <a href="/recuperacion-de-contrasena.php">¿Olvidaste tu contraseña?</a>
          </form>
        </div>
      </div>
 </div>
    </center>

</div>

  </main>

<script src="bootstrap/js/jquery-1.11.3.min.js"></script>
  <script src="bootstrap/js/bootstrap.min.js"></script>
  <script type="text/javascript">
$(document).ready(function() {
$('#botonpruebafade').click(function(evento) {
$('#divquesemuestra').toggle();
});
});
</script>

  <script type="text/javascript" src="materialize/jquery.min.js"></script>
  <script type="text/javascript" src="materialize/materialize.min.js"></script>

</body>

</html>
