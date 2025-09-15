<?php require_once('Connections/conexion_restaurant.php'); ?>
<?php $_SESSION['MM_Username'] ="";
        $_SESSION['MM_UserGroup'] =""; 
     $_SESSION['MM_IdUsuario'] ="";
     $_SESSION['MM_IdRol'] ="";
      ?>
<html>

<head>
<meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta content="width=device-width,minimum-scale=1,maximum-scale=1" name="viewport">
        <meta content="Cloudrestaurant" name="application-name">
    <meta name="theme-color" content="#005dab">
    <meta name="msapplication-navbutton-color" content="#005dab">
    <link href="imagenes/favicon.ico" rel="shortcut icon" type="image/x-icon">
    <title>Recuperar Contraseña - Cloudrestaurant</title>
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
#login .red-btn {
    background: #ed1c40;
        margin: 1rem 0 0;
}
#login .red-btn:hover {
  background: #bf3928;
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
  if ( document.formusuario.usu_contrasena.value == ""){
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
        <h1><img src="imagenes/turestobaroscuro.png" alt="Cloudrestaurant" class="responsive-img valign profile-image-login"></h1>

  
<?php 
    // incluímos los datos de acceso a la BD 
    if(isset($_POST['enviar'])) { // comprobamos que se han enviado los datos del formulario 
        if(empty($_POST['usu_email'])) { 
            echo "<form class='col s12'><div class='instructions'>No ha ingresado su Email. <a href='javascript:history.back();'>Reintentar</a></div></form>"; 
        }else { 
            $usuario_nombre = mysql_real_escape_string($_POST['usu_email']); 
            $usuario_nombre = trim($usuario_nombre); 
            $sql = mysql_query("SELECT usu_nombre, usu_contrasena2, usu_email,usu_login FROM usuario WHERE usu_email='".$usuario_nombre."'"); 
                $sqli = mysql_query("SELECT var_https, var_subdominio, var_dominio,var_com FROM variable"); 
                $rows = mysql_fetch_assoc($sqli); 
            if(mysql_num_rows($sql)) { 
                $row = mysql_fetch_assoc($sql); 
                $num_caracteres = "10"; // asignamos el número de caracteres que va a tener la nueva contraseña 
                $nueva_clave = substr(md5(rand()),0,$num_caracteres); // generamos una nueva contraseña de forma aleatoria 
                $usuario_nombre = $row['usu_email']; 
                $usuario_clave = $nueva_clave; // la nueva contraseña que se enviará por correo al usuario 
                $usuario_clave2 = $usuario_clave; // encriptamos la nueva contraseña para guardarla en la BD 

                $usuario_email = $row['usu_email']; 
                // actualizamos los datos (contraseña) del usuario que solicitó su contraseña 
                mysql_query("UPDATE usuario SET usu_contrasena2='".$usuario_clave2."' WHERE usu_email='".$usuario_nombre."'"); 
                // Enviamos por email la nueva contraseña 
      

 

// Enviamos  email al aliado el nuevo el mensaje 
    $emailusuario=$row['usu_email'] . ', '; // atención a la coma
               // Asunto
    $asunto = utf8_decode('Cloudrestaurant! - Recuperar contraseña');
               // Cuerpo o mensaje
    $mensaje = utf8_decode('
<html>
<head>
  <title>Mensaje Privado desde Cloudrestaurant!</title>
</head>
<body>
  <table width="100%" cellspacing="0" cellpadding="0" align="center" style="font-family:arial,helvetica,sans-serif; background-color:#e7f5f7; color:#333333">
<tbody>
<tr>
<td width="10px"><img src="'.$rows['var_https'].'://'.$rows['var_subdominio'].'.'.$rows['var_dominio'].'.'.$rows['var_com'].'/imagenes/email_spacer.gif" width="10" border="0" style="display:block"></td>
<td>
<table width="616" cellspacing="0" cellpadding="0" border="0" align="center" style="color:#999999; font-size:10px">
<tbody>
<tr>
<td height="20"><img src="'.$rows['var_https'].'://'.$rows['var_subdominio'].'.'.$rows['var_dominio'].'.'.$rows['var_com'].'/imagenes/email_spacer.gif" height="20"> </td>
<td></td>
<td></td>
<td></td>
</tr>
<tr>
<td width="20" valign="bottom"><img src="'.$rows['var_https'].'://'.$rows['var_subdominio'].'.'.$rows['var_dominio'].'.'.$rows['var_com'].'/imagenes/email_spacer.gif" width="20"> </td>
<td width="288" valign="bottom"><a href="'.$rows['var_https'].'://www.'.$rows['var_dominio'].'.'.$rows['var_com'].'" target="_blank" style="color:#0192b5; text-decoration:none"><img src="'.$rows['var_https'].'://'.$rows['var_subdominio'].'.'.$rows['var_dominio'].'.'.$rows['var_com'].'/imagenes/turestobaroscuro.png" width="129" border="0" style="display:block"> </a></td>
<td width="288" valign="bottom" style="padding-bottom:5px; text-align:right"></td>
<td width="20" valign="bottom"><img src="'.$rows['var_https'].'://'.$rows['var_subdominio'].'.'.$rows['var_dominio'].'.'.$rows['var_com'].'/imagenes/email_spacer.gif" width="20"> </td>
</tr>
<tr>
<td height="12"><img src="'.$rows['var_https'].'://'.$rows['var_subdominio'].'.'.$rows['var_dominio'].'.'.$rows['var_com'].'/imagenes/email_spacer.gif" height="12"> </td>
<td></td>
<td></td>
<td></td>
</tr>
</tbody>
</table>
<table width="616" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td width="616">
<table width="616" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td width="616"><img src="'.$rows['var_https'].'://'.$rows['var_subdominio'].'.'.$rows['var_dominio'].'.'.$rows['var_com'].'/imagenes/corners_top.gif" width="616" border="0" style="display:block"> </td>
</tr>
</tbody>
</table>
<table width="616" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td width="616" bgcolor="white" style="color:#333333; padding:20px; font-size:12px; border-right-color:#eaeae3; border-left-color:#eaeae3; border-right-width:1px; border-left-width:1px; border-right-style:solid; border-left-style:solid; background-color:white">
<table width="574" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td width="574" valign="top">
<div style="font-family:arial,helvetica,sans-serif; color:#333333; line-height:18px; font-size:14px">
<strong>Hola '.$row['usu_login'].',</strong><br>
<div style="font-size:12px">
<p style="font-family:Arial,Helvetica,sans-serif; color:#000">Cloudrestaurant! te envía un mensaje. Por favor, lee con atención.<br>
<br>
Recibimos una solicitud de recuperación de Usuario.<br>
Tu nombre de usuario es <strong>'.$row['usu_login'].'</strong>, puedes ingresar la contraseña generada: <span style="color:#e60e0e;font-weight: bold;">'.$usuario_clave.'</span> en el siguiente enlace <a href="'.$rows['var_https'].'://'.$rows['var_subdominio'].'.'.$rows['var_dominio'].'.'.$rows['var_com'].'/confirmacion-cambiar-contrasena.php" target="_blank">'.$rows['var_https'].'://'.$rows['var_subdominio'].'.'.$rows['var_dominio'].'.'.$rows['var_com'].'/confirmacion-cambiar-contrasena.php</a> </p>
Si tienes problemas para ingresar a tu cuenta envíenos un mail a esta dirección:<br>
<a href="mailto:info@'.$rows['var_dominio'].'.'.$rows['var_com'].'" target="_blank">info@'.$rows['var_dominio'].'.'.$rows['var_com'].'</a> 
<p>Por favor, ignora este mensaje en el caso que no nos hayas enviado un cambio de contraseña de tu cuenta. </p>
<br>
<br>
Saludos<br>
<br>
El equipo de Cloudrestaurant!<br>
<br>
</div>
</div>
</td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
<table width="616" cellspacing="0" cellpadding="0" align="center">
<tbody>
<tr>
<td width="616"><img src="'.$rows['var_https'].'://'.$rows['var_subdominio'].'.'.$rows['var_dominio'].'.'.$rows['var_com'].'/imagenes/corners_bottom.gif" width="616" border="0" style="display:block"> </td>
</tr>
</tbody>
</table>
</td>
</tr>
</tbody>
</table>
<table width="616" cellspacing="0" cellpadding="0" border="0" align="center" style="color:#999999; font-size:10px; text-align:left">
<tbody>
<tr>
<td height="10"><img src="'.$rows['var_https'].'://'.$rows['var_subdominio'].'.'.$rows['var_dominio'].'.'.$rows['var_com'].'/imagenes/email_spacer.gif" height="10"> </td>
<td></td>
<td></td>
</tr>
<tr>
<td width="20"><img src="'.$rows['var_https'].'://'.$rows['var_subdominio'].'.'.$rows['var_dominio'].'.'.$rows['var_com'].'/imagenes/email_spacer.gif" height="20"> </td>
<td width="576" style="text-align:left">© 2017 <span class="highlight" id="0.489881133493588" name="searchHitInReadingPane">Cloudrestaurant</span>! </td>
<td width="20"><img src="'.$rows['var_https'].'://'.$rows['var_subdominio'].'.'.$rows['var_dominio'].'.'.$rows['var_com'].'/imagenes/email_spacer.gif" height="20"> </td>
</tr>
<tr>
<td height="20"><img src="'.$rows['var_https'].'://'.$rows['var_subdominio'].'.'.$rows['var_dominio'].'.'.$rows['var_com'].'/imagenes/email_spacer.gif" height="20"> </td>
<td></td>
<td></td>
</tr>
</tbody>
</table>
</td>
<td width="10px"><img src="'.$rows['var_https'].'://'.$rows['var_subdominio'].'.'.$rows['var_dominio'].'.'.$rows['var_com'].'/imagenes/email_spacer.gif" width="10" border="0" style="display:block"></td>
</tr>
</tbody>
</table>
</body>
</html>
');
           // Cabecera que especifica que es un HMTL
$cabeceras  = 'MIME-Version: 1.0' . "\r\n";
$cabeceras .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
 
// Cabeceras adicionales
$cabeceras .= 'From: Cloudrestaurant <no-reply@'.$rows['var_dominio'].'.'.$rows['var_com'].'>' . "\r\n";
 
// enviamos el correo!
 $enviar_email = mail($emailusuario, $asunto, $mensaje, $cabeceras);

                if($enviar_email) { 
                    echo "<form class='col s12'><div class=''>Te hemos enviado un email con las intrucciones para recuperar su contraseña de Cloudrestaurant a <strong>".$usuario_nombre."</strong>, si no aparece el e-mail en su bandeja de entrar, revise en correo no deseado porque puede haberse filtrado.</p>";  

          echo "<div class='instructions'>Inicia Sesión con la nueva contraseña enviada a tu correo. <a href='confirmacion-cambiar-contrasena.php'>Aqui</a></div></form>";
                }else { 
                    echo "<form class='col s12'><div class='instructions'>No se ha podido enviar el email. <a href='javascript:history.back();'>Reintentar</a></div></form>"; 
                } 
            }else { 
                echo "<form class='col s12'><div class='instructions'>El correo <strong>".$usuario_nombre."</strong> no está registrado. <a href='javascript:history.back();'>Reintentar</a></div></form>"; 
            } 
        } 
    }else { 
?>  


          <form class="col s12" id="formusuario"  name="formusuario"  action="<?=$_SERVER['PHP_SELF']?>" method="post">


<div class="instructions">Ingresa tu correo registrado en <strong>Cloudrestaurant.cl. </strong>Se te enviará un correo a la dirección asociada.</div>


            <div class='row'>
              <div class='input-field col s12'>
                <input class='validate' type='text' name="usu_email" id="usu_email"  autofocus />

                <label for='usu_email'>Email</label>
              </div>
            </div>

           
    
            <center>
              <div class='row'>
                <button  type="submit"  name="enviar" value="Recuperar"  id="botonpruebafade" class='col s12 btn btn-large waves-effect'>Enviar</button>

                       <button  type="button" onclick="window.location.href='/login.php'" class='col s12 btn btn-large waves-effect red-btn'>Cancelar</button>

              </div>
            </center>
          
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
<?php 
    } 
?> 



