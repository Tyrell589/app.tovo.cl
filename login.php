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
  $password=$_POST['usu_contrasena'];
  $MM_fldUserAuthorization = "rol_codigo";
  $MM_redirectLoginSuccess = "./";
  $MM_redirectLoginFailed = "login.php?m=false";
  $MM_redirecttoReferrer = false;
  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  
  $LoginRS__query=sprintf("SELECT usu_codigo, usu_login, usu_contrasena, rol_codigo FROM usuario WHERE usu_login=%s AND usu_contrasena=%s AND usu_estado=1",
    GetSQLValueString($loginUsername, "text"), GetSQLValueString($password, "text")); 
   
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

// Dentro del login luego de asignar $_SESSION['MM_IdUsuario']
$usuarioId = $_SESSION['MM_IdUsuario'];
$query = "SELECT COUNT(*) as total FROM kdscocina WHERE kds_codigo = $usuarioId";
$result = mysql_query($query);
$row = mysql_fetch_assoc($result);
if ($row['total'] == 0) {
    mysql_query("INSERT INTO kdscocina (kds_codigo) VALUES ($usuarioId)");
}


    if (isset($_SESSION['PrevUrl']) && true) {
      $MM_redirectLoginSuccess = $_SESSION['PrevUrl'];  
    //  date_default_timezone_set("America/Lima");
                  // 17:16:18
$hoyd = date("Y/m/d H:i:s");
$sqli=mysql_query("UPDATE usuario SET usu_lastlogin='".$hoyd."'   WHERE usu_codigo='".$_SESSION['MM_IdUsuario']."'");
    }
  //  date_default_timezone_set("America/Lima");
                  // 17:16:18
$hoyd = date("Y/m/d H:i:s");
$sqli=mysql_query("UPDATE usuario SET usu_lastlogin='".$hoyd."'   WHERE usu_codigo='".$_SESSION['MM_IdUsuario']."'");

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
    width: 70%!important;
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
     $('#botonpruebafade').html('Iniciar sesión');
     valid = false;

  }
  if ( document.formusuario.usu_contrasena.value == ""){
    $("#aviso1").slideDown("fast");
 $('#botonpruebafade').html('Iniciar sesión');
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
        <h1><img src="imagenes/turestobaroscuro.png" alt="TuRestobar" class="responsive-img valign profile-image-login">



        </h1>

<div><div class="_12j61cy"><span class="_1ish1khj"><span class="_8b6uza1">Ingresa con</span></span></div></div>



          <form class="col s12" id="formusuario" method="post" name="formusuario" action="<?php echo $loginFormAction; ?>" onsubmit="return validateformusuario();">
 <div class="capaerrores animated fadeInDown" id="aviso1" style="
">Ingresa tu usuario o contraseña.</div>  

<?php
$fullUrl = $_SERVER['REQUEST_URI'];

// Obtener solo el nombre del archivo (ej: login.php)
$path = parse_url($fullUrl, PHP_URL_PATH);
$currentPage = basename($path);

// Obtener los parámetros (ej: m=false)
parse_str(parse_url($fullUrl, PHP_URL_QUERY), $queryParams);

// Condición: estamos en login.php y el parámetro m está definido como 'false'
$esPaginaGeneral = ($currentPage == 'login.php') && (isset($queryParams['m']) && $queryParams['m'] === 'false');

?>

<?php if ($esPaginaGeneral) { ?>
  <!-- Mostrar mensaje de error -->
  <div style="margin-bottom: 16px;">
    <div class="_7t0a7a">
      <div class="_1vx4gysb">
        <svg viewBox="0 0 24 24" role="presentation" aria-hidden="true" focusable="false" style="height: 24px; width: 24px; display: block; fill: rgb(255, 255, 255);">
          <path d="..."></path>
        </svg>
      </div>
      <div class="_1n9nq7g">
        <div class="_hgs47m">
          <div class="_n5lh69r">
            <div class="_121z06r2">
              <span></span>
            </div>
            <div style="margin-top: 4px;">
              <div class="_1jlnvra2">
                <div class="_36rlri" style="margin-right: 4px;">
                  El usuario y contraseña no coinciden. Inténtalo de nuevo o prueba iniciando sesión de otra manera.
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php } ?>


            <div class='row'>
              <div class='input-field col s12'>
                <input class='validate' type='text' name="usu_login" id="usu_login"  autofocus />

                <label for='usu_login'>Usuario</label>
              </div>
            </div>

            <div class='row'>
              <div class='input-field col s12'>
                <input class='validate' type='password' name="usu_contrasena" id="usu_contrasena"  />
               <span id="showPassword"><svg  id="si" viewBox="0 0 24 24" class="_2Oscw _337Ip" style="width: 20px; height: 20px;"><path d="M12,9A3,3 0 0,0 9,12A3,3 0 0,0 12,15A3,3 0 0,0 15,12A3,3 0 0,0 12,9M12,17A5,5 0 0,1 7,12A5,5 0 0,1 12,7A5,5 0 0,1 17,12A5,5 0 0,1 12,17M12,4.5C7,4.5 2.73,7.61 1,12C2.73,16.39 7,19.5 12,19.5C17,19.5 21.27,16.39 23,12C21.27,7.61 17,4.5 12,4.5Z"></path>

<svg id="no" viewBox="0 0 24 24" class="_2Oscw _2Vo6J" style="width: 20px; height: 20px;display:none"><path d="M11.83,9L15,12.16C15,12.11 15,12.05 15,12A3,3 0 0,0 12,9C11.94,9 11.89,9 11.83,9M7.53,9.8L9.08,11.35C9.03,11.56 9,11.77 9,12A3,3 0 0,0 12,15C12.22,15 12.44,14.97 12.65,14.92L14.2,16.47C13.53,16.8 12.79,17 12,17A5,5 0 0,1 7,12C7,11.21 7.2,10.47 7.53,9.8M2,4.27L4.28,6.55L4.73,7C3.08,8.3 1.78,10 1,12C2.73,16.39 7,19.5 12,19.5C13.55,19.5 15.03,19.2 16.38,18.66L16.81,19.08L19.73,22L21,20.73L3.27,3M12,7A5,5 0 0,1 17,12C17,12.64 16.87,13.26 16.64,13.82L19.57,16.75C21.07,15.5 22.27,13.86 23,12C21.27,7.61 17,4.5 12,4.5C10.6,4.5 9.26,4.75 8,5.2L10.17,7.35C10.74,7.13 11.35,7 12,7Z"></path></svg>

</svg></span>
<span></span>
                <label for='usu_contrasena'>Contraseña</label>
              </div>
              <label style='float: right;    width: 100px;'>
              </label>
            </div>

    
            <center>
              <div class='row'>
                <button type="submit"  id="botonpruebafade" class='col s12 btn btn-large waves-effect'>Iniciar sesión

                </button>
              </div>
            </center>
            <a href="<?php if ($currentPage == 'login.php' || strpos($fullUrl, 'login?') === 0) echo 'recuperacion-de-contrasena.php'; ?>">¿Olvidaste tu contraseña?</a>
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
$('#span').hide();
$('#botonpruebafade').html('<svg  viewBox="0 0 24 24" width="24" height="24" class="_1biT2 _36dwb"><circle r="10" cx="12" cy="12" fill="none" stroke-width="2" stroke-linecap="round" class="Ix4Er"></circle></svg>');
});
});
</script>
<script>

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
  <script type="text/javascript" src="materialize/jquery.min.js"></script>
  <script type="text/javascript" src="materialize/materialize.min.js"></script>

</body>

</html>
