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

<?php

####
## Eliminar una imagen
####
if(isset($_GET['eliminar'])){
    $archivo = $_GET['eliminar'];
    $directorio = dirname(__FILE__);
    if(unlink($directorio.'/'.$archivo)){
        header("Location: cargarImagen.php?accion=eliminado");
        exit;
    }
    
}

##
## RECIBIR FORMULARIO
## Aqui pueden ir los campos que uno quiera
##


if(isset($_POST['submit'])){ // comprobamos que se ha enviado el formulario
    
    // comprobar que han seleccionado una foto
    if($_FILES['foto']['name'] != ""){ // El campo foto contiene una imagen...
        
        // Primero, hay que validar que se trata de un JPG/GIF/PNG
        $allowedExts = array("jpg", "jpeg", "gif", "png", "JPG", "GIF", "PNG");
      // cualquier cosa descomentar y borrar lo de abajo  $extension = end(explode(".", $_FILES["foto"]["name"]));
         $extension = explode(".", $_FILES["foto"]["name"]);
        $extension = end( $extension); 
        if ((($_FILES["foto"]["type"] == "image/gif")
                || ($_FILES["foto"]["type"] == "image/jpeg")
                || ($_FILES["foto"]["type"] == "image/png")
                || ($_FILES["foto"]["type"] == "image/pjpeg"))
                && in_array($extension, $allowedExts)) {
            // el archivo es un JPG/GIF/PNG, entonces...
            
          // cualquier cosa descomentar y borrar lo de abajo   $extension = end(explode('.', $_FILES['foto']['name']));
           $extension = explode(".", $_FILES["foto"]["name"]);
        $extension = end( $extension); 
            $foto = substr(md5(uniqid(rand())),0,3).".".$extension;
            $directorio = dirname(__FILE__); // directorio de tu elección
            
            // almacenar imagen en el servidor
            move_uploaded_file($_FILES['foto']['tmp_name'], $directorio.'/imagenes/bebidas/'.$foto);
            $resFoto = 'Icono_'.$foto;
            resizeImagen($directorio.'/imagenes/bebidas/', $foto, 800, 800,$resFoto,$extension);
            unlink($directorio.'/imagenes/bebidas/'.$foto);
                  //MANDAMOS LA URL AL FORMULARIO
            echo "<script>
                  window.opener.document.form1.beb_imagen.value = '".$resFoto."';
                   window.opener.document.form1.ico_codigo.value = '';
                    window.opener.document.form1.col_codigo.value = '';
                    alert('Imagen subida correctamente');
                  window.close();
                  </script>";
            
        } else { // El archivo no es JPG/GIF/PNG
            $malformato = $_FILES["foto"]["type"];
            echo "<br><br><p align='center'><span style='color:red;font-size:28px;'>Solo se permiten fotograf&iacute;as .jpg, .gif y .png</span></p>";
                  echo "<p align='center'><a href='gestionimagenproductoslistabebidas.php'><span style='font-size:28px;'>Volver atr&aacute;s</span></a></p>";
            exit;
          }
        
    } else { // El campo foto NO contiene una imagen
       echo "<br><br><p align='center'><span style='color:red;font-size:28px;'>El campo no contiene ninguna imagen</span></p>";
                  echo "<p align='center'><a href='gestionimagenproductoslistabebidas.php'><span style='font-size:28px;'>Volver atr&aacute;s</span></a></p>";
        exit;
    }
        
} // fin del submit

####
## Función para redimencionar las imágenes
## utilizando las liberías de GD de PHP
####

function resizeImagen($ruta, $nombre, $alto, $ancho,$nombreN,$extension){
    $rutaImagenOriginal = $ruta.$nombre;
    if($extension == 'GIF' || $extension == 'gif'){
    $img_original = imagecreatefromgif($rutaImagenOriginal);
    }
    if($extension == 'jpg' || $extension == 'JPG'){
    $img_original = imagecreatefromjpeg($rutaImagenOriginal);
    }
    if($extension == 'png' || $extension == 'PNG'){
    $img_original = imagecreatefrompng($rutaImagenOriginal);
    }
    $max_ancho = $ancho;
    $max_alto = $alto;
    list($ancho,$alto)=getimagesize($rutaImagenOriginal);
    $x_ratio = $max_ancho / $ancho;
    $y_ratio = $max_alto / $alto;
    if( ($ancho <= $max_ancho) && ($alto <= $max_alto) ){//Si ancho 
    $ancho_final = $ancho;
    $alto_final = $alto;
  } elseif (($x_ratio * $alto) < $max_alto){
    $alto_final = ceil($x_ratio * $alto);
    $ancho_final = $max_ancho;
  } else{
    $ancho_final = ceil($y_ratio * $ancho);
    $alto_final = $max_alto;
  }
    $tmp=imagecreatetruecolor($ancho_final,$alto_final);
    imagecopyresampled($tmp,$img_original,0,0,0,0,$ancho_final, $alto_final,$ancho,$alto);
    imagedestroy($img_original);
    $calidad=80;
    imagejpeg($tmp,$ruta.$nombreN,$calidad);
    
}

?>
<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <title>Cargar imagen producto</title>
 <meta name="author" content="" />
        <meta name="history" content="16 mayo 2016" />
        <meta name="email" content="" />
        <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">     
        <style>
            body {
                background-color: rgb(250,250,250);
                color: rgb(50,50,50);
               font-family: sans-serif;
                font-size: 100%;
                width: 90%;
                margin: auto;
            }
            :focus {
                outline: none;
            }
            a {
                text-decoration: none;
                color: red;
            }
            a:hover {
                text-decoration: underline;
            }
            header {
                border-bottom: 1px gray dotted;
                padding: 25px;
                margin-bottom: 25px;
             
            }
            header h1 {
                font-size: xx-large;
                
            }
            header em {
                color: gray;
            }
            section form {
                font-size: small;
            }
            section form fieldset {
                padding: 10px 25px;
                background-color: white;
                border: 1px gray solid;
                border-radius: .5em;
            }
            section form fieldset legend {
                padding: 5px 10px;
                border: 1px gray solid;
                border-radius: .5em;
                   margin: 15px;
            }
            footer {
                border-top: 1px gray dotted;
                padding-top: 25px;
                margin-top: 25px;
                position: relative;
            }
            .msg {
                margin-bottom: 20px;
                padding: 10px;
                background-color: rgb(255,250,250);
                border: 1px red dotted;
            }
            .elimina {
                color: blue;
            }
        </style>
        
    </head>
    
    <!-- Página demostrativa que permite reducir las imágenes cargadas -->
    <!-- desde un formulario y almacenarlas en el servidor -->
    <!-- utilizando las librerías GD de PHP.  -->
    <!-- CREADO POR: Fernando Magrosoto V. -->
    <!-- HISTORIA: Noviembre 2012 -->
    <!-- CONTACTO: fmagrosoto@gmail.com -->
    <!-- DESCARGAR CÓDIGO: https://gist.github.com/4687238 -->

    <body>
        <!-- HEADER -->
        <header>
            <h1>Sube una foto del producto</h1>

        </header>
        
        <!-- SECCION -->
        <section>
            
            <?php if(isset($_POST['submit'])) { ?>
            <div class="msg">El archivo ha sido cargado satisfactoriamente.</div>
            <?php } ?>
            
            <form action="<?php echo $_SERVER['PHP_SELF']; ?>"
                  method="POST"
                  enctype="multipart/form-data">
                <fieldset>
                    <legend>Seleccionar una imagen</legend>
                    <div><input type="file" name="foto" /></div>
                    <div style="margin-top: 10px;"><input type="submit" name="submit" />
                    <a href="<?php echo $_SERVER['PHP_SELF']; ?>">Reiniciar</a></div>
                </fieldset>
            </form>
       
            
        </section>
        <!-- FOOTER -->
       
        
        <!-- FIN DE LA PÁGINA -->
        <!-- EOF -->
    </body>
</html>
