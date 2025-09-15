<?php
if (!isset($_SESSION)) session_start();

$MM_authorizedUsers = "1";
$MM_donotCheckaccess = "true";

function isAuthorized($strUsers, $strGroups, $UserName, $UserGroup) {
  $isValid = false;
  if (!empty($UserName)) {
    $arrUsers = explode(",", $strUsers);
    $arrGroups = explode(",", $strGroups);
    if (in_array($UserName, $arrUsers)) $isValid = true;
    if (in_array($UserGroup, $arrGroups)) $isValid = true;
    if ($strUsers == "" && true) $isValid = true;
  }
  return $isValid;
}

$MM_restrictGoTo = "login.php";
if (!((isset($_SESSION['MM_Username'])) && (isAuthorized("", $MM_authorizedUsers, $_SESSION['MM_Username'], $_SESSION['MM_UserGroup'])))) {
  $MM_qsChar = "?";
  $MM_referrer = $_SERVER['PHP_SELF'];
  if (strpos($MM_restrictGoTo, "?")) $MM_qsChar = "&";
  if (isset($_SERVER['QUERY_STRING']) && strlen($_SERVER['QUERY_STRING']) > 0)
    $MM_referrer .= "?" . $_SERVER['QUERY_STRING'];
  $MM_restrictGoTo = $MM_restrictGoTo . $MM_qsChar . "accesscheck=" . urlencode($MM_referrer);
  header("Location: " . $MM_restrictGoTo);
  exit;
}
?>

<?php if (!isset($_POST['enviar'])): ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Subir Portada</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/extra.css" rel="stylesheet">
  <link href="css/app.css" rel="stylesheet">
  <style>
    #preview {
      display: none;
      text-align: center;
      margin-top: 15px;
    }
    #preview img {
      max-width: 300px;
      max-height: 300px;
      border: 1px solid #ccc;
      padding: 5px;
    }
  </style>
</head>
<body>
<div class="dialog dialog-alert" style="max-width: 100%;width: 100vw;height: 100vh;box-sizing: border-box;overflow: auto;&quot;&quot;;background: #f2f2f2;">
    <div class="dialog-title">
      <form method="post" action="gestionimagenportadamenuonline.php" enctype="multipart/form-data" id="form1">
        <strong class="ng-binding">Subir Portada</strong>
    </div>
  <div class="dialog-content" style="padding: 29px 36px;background: #f2f2f2;">
      <div class="ng-transclude">
        <table width="100%" border="0" cellspacing="10">
          <tr>
            <td align="center">
              Selecciona la portada<br />
              <input required name="img1" type="file" accept="image/png, image/jpeg" onchange="mostrarVistaPrevia(this)">
            </td>
          </tr>
        </table>
        <div id="preview">
          <p><strong>Vista previa:</strong></p>
          <img id="imagenPreview" src="#" alt="Vista previa" />
        </div>
        <br>
        <div class="button-container" align="center">
          <input class="button button-action" name="enviar" type="submit" value="Subir" />
        </div>
      </div>
    </div>
    </form>
  </div>

  <script>
  function mostrarVistaPrevia(input) {
    const preview = document.getElementById('preview');
    const imgElement = document.getElementById('imagenPreview');

    if (input.files && input.files[0]) {
      const archivo = input.files[0];

      // Validar tamaño: máximo 5MB
      if (archivo.size > 5242880) {
        alert("La imagen supera el límite de 5 MB.");
        input.value = "";
        preview.style.display = 'none';
        return;
      }

      const reader = new FileReader();
      reader.onload = function (e) {
        imgElement.src = e.target.result;
        preview.style.display = 'block';
      };
      reader.readAsDataURL(archivo);
    } else {
      preview.style.display = 'none';
    }
  }
  </script>
</body>
</html>

<?php else: ?>
<?php
if (isset($_FILES['img1']) && is_uploaded_file($_FILES['img1']['tmp_name'])) {

  if ($_FILES['img1']['size'] > 5242880) {
    echo "<p align='center'><span style='color:red;font-size:28px;'>La imagen supera el tamaño máximo permitido (5 MB).</span></p>";
    echo "<p align='center'><a href='gestionimagenportadamenuonline.php'><span style='font-size:28px;'>Volver atrás</span></a></p>";
    exit;
  }

  $nombreOriginal = $_FILES['img1']['name'];
  $extension = strtolower(pathinfo($nombreOriginal, PATHINFO_EXTENSION));

  if (in_array($extension, ['jpg', 'png'])) {
    $nombreNuevo = 'Portada_' . rand(0, 5) . rand(100, 9999) . rand(100, 9999) . "." . $extension;
    $directorio = "imagenes/portadas/";
    $rutaFinal = $directorio . $nombreNuevo;

    if (!file_exists($directorio)) {
      mkdir($directorio, 0777, true);
    }

    if (move_uploaded_file($_FILES['img1']['tmp_name'], $rutaFinal)) {
      chmod($rutaFinal, 0777);

      echo "<script>
        const nombreImagen = '" . $nombreNuevo . "';
        const input = window.opener.document.getElementById('var_portadamenuonline');
        const img = window.opener.document.getElementById('previewPortada');
        if (input && img) {
          input.value = nombreImagen;
          img.src = 'imagenes/portadas/' + nombreImagen + '?v=' + new Date().getTime();
        }
        alert('Imagen subida correctamente');
        window.close();
      </script>";
    } else {
      echo "<p align='center'><span style='color:red;font-size:28px;'>Error al subir la imagen.</span></p>";
    }
  } else {
    echo "<p align='center'><span style='color:red;font-size:28px;'>Solo se permiten imágenes .jpg y .png</span></p>";
    echo "<p align='center'><a href='gestionimagenportadamenuonline.php'><span style='font-size:28px;'>Volver atrás</span></a></p>";
  }
}
?>
<?php endif; ?>
