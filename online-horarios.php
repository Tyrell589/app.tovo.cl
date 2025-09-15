<?php
if (!isset($_SESSION)) {
  session_start();
}
$MM_authorizedUsers = "1";
$MM_donotCheckaccess = "false";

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
    if (($strUsers == "") && false) { 
      $isValid = true; 
    } 
  } 
  return $isValid; 
}

$MM_restrictGoTo = "acceso-prohibido.php";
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
<?php require_once('Connections/conexion_restaurant.php'); include('Connections/conexion.php');?>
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


if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form3")) {
  $updateSQL = sprintf("UPDATE variable SET var_costoenviomenu=%s, var_enviodomicilio=%s  Where var_codigo=1",
      GetSQLValueString($_POST['var_costoenviomenu'], "double"),
      $var_enviodomicilio = isset($_POST['var_enviodomicilio']) ? 1 : 0);

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());
  

  $updateGoTo = "online-costo-envio.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultavariable = "SELECT *  FROM variable where var_codigo=1";
$consultavariable = mysql_query($query_consultavariable, $conexion_restaurant) or die(mysql_error());
$row_consultavariable = mysql_fetch_assoc($consultavariable);
$totalRows_consultavariable = mysql_num_rows($consultavariable);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_listahorarios = "SELECT * FROM horarios_restaurante where tipo_retiro=1 ORDER BY horarios_restaurante.id ASC";
$listahorarios = mysql_query($query_listahorarios, $conexion_restaurant) or die(mysql_error());
$row_listahorarios = mysql_fetch_assoc($listahorarios);
$totalRows_listahorarios = mysql_num_rows($listahorarios);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_listahorarios2 = "SELECT * FROM horarios_restaurante where tipo_retiro=0 ORDER BY horarios_restaurante.id ASC";
$listahorarios2 = mysql_query($query_listahorarios2, $conexion_restaurant) or die(mysql_error());
$row_listahorarios2 = mysql_fetch_assoc($listahorarios2);
$totalRows_listahorarios2 = mysql_num_rows($listahorarios2);


//CODIGO PARA ACTUALIZAR ESTADO Y HORARIOS RETIRO LOCAL
if (isset($_POST['update'])) {
    if (empty($_POST['actualizar'])) {
        echo "No se ha seleccionado ningun horario.";
    } else {
        foreach ($_POST['actualizar'] as $id_actualizar) {
            // Asegúrate de obtener las horas usando el id correspondiente
            $hora_apertura = ($_POST['hora_apertura'][$id_actualizar] === '') ? 'NULL' : "'" . $_POST['hora_apertura'][$id_actualizar] . "'";
            $hora_cierre = ($_POST['hora_cierre'][$id_actualizar] === '') ? 'NULL' : "'" . $_POST['hora_cierre'][$id_actualizar] . "'";

            // Se insertan los valores, y si están vacíos se asigna NULL
            $actualizarProductos = $con->query(
                "UPDATE horarios_restaurante 
                 SET estado = 1, hora_apertura = $hora_apertura, hora_cierre = $hora_cierre 
                 WHERE id = '$id_actualizar' and tipo_retiro=1"
            );
        }
        echo "<script>window.location.href = 'online-horarios.php';</script>";
    }
}

// CÓDIGO PARA ACTUALIZAR ESTADO Y HORARIOS (Desactivar)
if (isset($_POST['updateoff'])) {
    if (empty($_POST['actualizar'])) {
        echo "No se ha seleccionado ningun horario.";
    } else {
        foreach ($_POST['actualizar'] as $id_actualizar) {
            // Asegúrate de obtener las horas usando el id correspondiente
            $hora_apertura = ($_POST['hora_apertura'][$id_actualizar] === '') ? 'NULL' : "'" . $_POST['hora_apertura'][$id_actualizar] . "'";
            $hora_cierre = ($_POST['hora_cierre'][$id_actualizar] === '') ? 'NULL' : "'" . $_POST['hora_cierre'][$id_actualizar] . "'";

            // Se insertan los valores, y si están vacíos se asigna NULL
            $actualizarProductos = $con->query(
                "UPDATE horarios_restaurante 
                 SET estado = 0, hora_apertura = $hora_apertura, hora_cierre = $hora_cierre 
                 WHERE id = '$id_actualizar' and tipo_retiro=1"
            );
        }
        echo "<script>window.location.href = 'online-horarios.php';</script>";
    }
}
//CODIGO PARA ACTUALIZAR ESTADO Y HORARIOS RETIRO LOCAL

//CODIGO PARA ACTUALIZAR ESTADO Y HORARIOS DELIVERY

if (isset($_POST['update2'])) {
    if (empty($_POST['actualizar'])) {
        echo "No se ha seleccionado ningun horario.";
    } else {
        foreach ($_POST['actualizar'] as $id_actualizar) {
            // Asegúrate de obtener las horas usando el id correspondiente
            $hora_apertura = ($_POST['hora_apertura'][$id_actualizar] === '') ? 'NULL' : "'" . $_POST['hora_apertura'][$id_actualizar] . "'";
            $hora_cierre = ($_POST['hora_cierre'][$id_actualizar] === '') ? 'NULL' : "'" . $_POST['hora_cierre'][$id_actualizar] . "'";

            // Se insertan los valores, y si están vacíos se asigna NULL
            $actualizarProductos2 = $con->query(
                "UPDATE horarios_restaurante 
                 SET estado = 1, hora_apertura = $hora_apertura, hora_cierre = $hora_cierre 
                 WHERE id = '$id_actualizar' and tipo_retiro=0"
            );
        }
      echo "<script>window.location.href = 'online-horarios.php';</script>";
    }
}

// CÓDIGO PARA ACTUALIZAR ESTADO Y HORARIOS (Desactivar)
if (isset($_POST['update2off'])) {
    if (empty($_POST['actualizar'])) {
        echo "No se ha seleccionado ningun horario.";
    } else {
        foreach ($_POST['actualizar'] as $id_actualizar) {
            // Asegúrate de obtener las horas usando el id correspondiente
            $hora_apertura = ($_POST['hora_apertura'][$id_actualizar] === '') ? 'NULL' : "'" . $_POST['hora_apertura'][$id_actualizar] . "'";
            $hora_cierre = ($_POST['hora_cierre'][$id_actualizar] === '') ? 'NULL' : "'" . $_POST['hora_cierre'][$id_actualizar] . "'";

            // Se insertan los valores, y si están vacíos se asigna NULL
            $actualizarProductos2 = $con->query(
                "UPDATE horarios_restaurante 
                 SET estado = 0, hora_apertura = $hora_apertura, hora_cierre = $hora_cierre
                 WHERE id = '$id_actualizar' and tipo_retiro=0"
            );
        }
     echo "<script>window.location.href = 'online-horarios.php';</script>";
    }
}
//CODIGO PARA ACTUALIZAR ESTADO Y HORARIOS DELIVERY

function abreviarDiaSinTilde($texto) {
    // Quitar tildes (sin cambiar mayúsculas/minúsculas originales)
    $sinTilde = strtr($texto, 
        ['á'=>'a', 'é'=>'e', 'í'=>'i', 'ó'=>'o', 'ú'=>'u',
         'Á'=>'A', 'É'=>'E', 'Í'=>'I', 'Ó'=>'O', 'Ú'=>'U',
         'ñ'=>'n', 'Ñ'=>'N']
    );

    // Recortar a 3 caracteres
    return substr($sinTilde, 0, 3);
}


?>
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
  <body class="ng-scope">
  <!-- InstanceBeginEditable name="Contenido" -->
  <?php include("includes/postbody.php"); ?>
  
  <div class="subtop"><div class="subtop-wrapper"></div></div>





<ert-online-menu class="ng-scope  ng-isolate-scope ">
   <div id="body">
  <main>

  <div class="wrapper-title"><div class="content"><h1><span>Tienda Online</span></h1></div></div>
<div class="wrapper">
  <?php include("includes/sidebar-online.php"); ?>
 <div class="content">







   
    <form method="post" >
<div class="settings-module " ng-show="showScheduleConfig">
   <h4 class="ng-binding">Retiro en local</h4>
   <div class="settings-wrapper">
      <div class="settings-box">
         <h5 class="ng-binding">Habilitar retiro en el local</h5>
         <p class="ng-binding">Al habilitar esta configuración, tu menú permitirá  elegir la opción de realizar un pedido para retirar en el local.</p>
         <p><strong class="ng-binding">Los pedidos ingresarán a la  sección de "mostrador".</strong></p>
 
         <ul class="list edit">
            <li><label class="checkbox"><input  type="checkbox" class="check  ng-pristine ng-untouched ng-valid ng-not-empty"> <span class="ng-binding">Habilitar</span></label></li>
         </ul>

            <ul class="list items edit">
               <?php if($row_listahorarios) { do { ?>
               <li ng-repeat="weekday in weekdays" class="ng-scope">
                  <div class="item">
                     <span class="item-label schedules">
                        <span class="days">
                           <label class="checkbox">
                              <input value="<?php echo $row_listahorarios['id']; ?>" name="actualizar[]"  type="checkbox" class="seleccion ng-valid ng-dirty ng-valid-parse ng-touched ng-not-empty selecta">
                              <span class="ng-binding"><?php echo abreviarDiaSinTilde($row_listahorarios['dia']); ?>
</span>
                           </label>
                        </span>
                        <span class="times">
                           <label class="ng-scope">
                               <!-- Usa el id como índice para obtener los valores correctos -->
                            <input <?php if ($row_listahorarios['estado'] == 0) echo "readonly"; ?> name="hora_apertura[<?php echo $row_listahorarios['id']; ?>]" id="hora_apertura" class="input-half ng-pristine ng-valid ng-not-empty ng-valid-required ng-touched" type="time"  value="<?php echo $row_listahorarios['hora_apertura']; ?>">
                            <input <?php if ($row_listahorarios['estado'] == 0) echo "readonly"; ?> name="hora_cierre[<?php echo $row_listahorarios['id']; ?>]" id="hora_cierre" class="input-half ng-pristine ng-valid ng-not-empty ng-valid-required ng-touched" type="time"  value="<?php echo $row_listahorarios['hora_cierre']; ?>">
                              <button class="button-icon button-simple" title="Eliminar" type="button" id="EliminaHoras"><span class="icon icon-x"></span></button>
                           </label>
                        </span>
                     </span>
                     <label class="checkbox setting" id="form55"> 
<input value="<?php echo $row_listahorarios['estado']; ?>" name="estado[<?php echo $row_listahorarios['id']; ?>]" type="checkbox" <?php if ($row_listahorarios['estado']==1 ) echo "checked"; ?> id="miCheckbox" <?php if ($row_listahorarios['estado']==0 ) echo "disabled"; ?>><span class="ng-binding "></span>
</label>
                  </div>
               </li>
               <?php } while ($row_listahorarios = mysql_fetch_assoc($listahorarios)); }
               else  echo "" ?>
            </ul>

   

<div class="button-container"><ert-button  class="ng-isolate-scope">
<button class="button ng-isolate-scope" type="submit" name="update" disabled id="divbtnproductoslistaoncheck"><span>Activar seleccionados</span></button></ert-button><ert-button class="button-light ng-isolate-scope" ><button class="button ng-isolate-scope" type="submit" name="updateoff" disabled id="divbtnproductoslistaoffcheck"><span>Desactivar seleccionados</span></button></ert-button></div>

      </div>
   </div>
</div>
         </form>

    <form method="post" >
<div class="settings-module " ng-show="showScheduleConfig">
   <h4 class="ng-binding">Delivery</h4>
   <div class="settings-wrapper">
      <div class="settings-box">
         <h5 class="ng-binding">Habilitar entrega a domicilio</h5>
         <p class="ng-binding">AAl habilitar esta configuración, tu menú permitirá   elegir la opción de realizar un pedido para ser entregado en el domicilio de quien   realice el pedido.</p>
         <p><strong class="ng-binding">Los pedidos ingresarán a la  sección de "delivery".</strong></p>
 
         <ul class="list edit">
            <li><label class="checkbox"><input  type="checkbox" class="check2  ng-pristine ng-untouched ng-valid ng-not-empty"> <span class="ng-binding">Habilitar</span></label></li>
         </ul>

 
            <ul class="list items edit">
               <?php if($row_listahorarios2) { do { ?>
               <li  class="ng-scope del" >
                  <div class="item">
                     <span class="item-label schedules">
                        <span class="days daysd">
                           <label class="checkbox">
                              <input value="<?php echo $row_listahorarios2['id']; ?>" name="actualizar[]" type="checkbox" class="seleccion2 ng-valid ng-dirty ng-valid-parse ng-touched ng-not-empty selecta2">
                              <span class="ng-binding"><?php

// Mostrar el resultado
echo abreviarDiaSinTilde($row_listahorarios2['dia']);
?>
</span>
                           </label>
                        </span>
                        <span class="times">
                           <label class="ng-scope">
                               <!-- Usa el id como índice para obtener los valores correctos -->
                            <input <?php if ($row_listahorarios2['estado'] == 0) echo "readonly"; ?> name="hora_apertura[<?php echo $row_listahorarios2['id']; ?>]" id="hora_apertura2" class="input-half ng-pristine ng-valid ng-not-empty ng-valid-required ng-touched" type="time"  value="<?php echo $row_listahorarios2['hora_apertura']; ?>">
                            <input <?php if ($row_listahorarios2['estado'] == 0) echo "readonly"; ?> name="hora_cierre[<?php echo $row_listahorarios2['id']; ?>]" id="hora_cierre2" class="input-half ng-pristine ng-valid ng-not-empty ng-valid-required ng-touched" type="time"  value="<?php echo $row_listahorarios2['hora_cierre']; ?>">
                              <button class="button-icon button-simple" title="Eliminar" type="button" id="EliminaHoras2"><span class="icon icon-x"></span></button>
                           </label>
                        </span>
                     </span>
                     <label class="checkbox setting" id="form56"> 
<input value="<?php echo $row_listahorarios2['estado']; ?>" name="estado[<?php echo $row_listahorarios2['id']; ?>]" type="checkbox" <?php if ($row_listahorarios2['estado']==1 ) echo "checked"; ?> id="miCheckbox2" <?php if ($row_listahorarios2['estado']==0 ) echo "disabled"; ?>><span class="ng-binding "></span>
</label>
                  </div>
               </li>
               <?php } while ($row_listahorarios2 = mysql_fetch_assoc($listahorarios2)); }
               else  echo "" ?>
            </ul>

   

<div class="button-container"><ert-button  class="ng-isolate-scope">
<button class="button ng-isolate-scope" type="submit" name="update2" disabled id="divbtnproductoslistaoncheck2"><span id="textDel">Activar seleccionados</span></button></ert-button><ert-button class="button-light ng-isolate-scope" ><button class="button ng-isolate-scope" type="submit" name="update2off" disabled id="divbtnproductoslistaoffcheck2"><span>Desactivar seleccionados</span></button></ert-button></div>

      </div>
   </div>
</div>
         </form>


<script>
//PARA ACTIVAR O DESACTVAR PARA RETIRO LOCAL
$('.check:checkbox').click(function () {
    var checked = !$(this).data('checked');
    $('.seleccion:checkbox').prop('checked', checked);
   // $('.delete:button').prop('disabled', !checked)
    $(this).data('checked', checked);
    if (checked == true) {
        $(this).val('Uncheck All');
        $('#divbtnproductoslistaoncheck').prop('disabled', $('.seleccion:checkbox:checked').length == 0)
     $('#divbtnproductoslistaoffcheck').prop('disabled', $('.seleccion:checkbox:checked').length == 0)
    } else if (checked == false) {
        $(this).val('Check All');
        $('#divbtnproductoslistaoncheck').prop('disabled', $('.seleccion:checkbox:checked').length == 0)
     $('#divbtnproductoslistaoffcheck').prop('disabled', $('.seleccion:checkbox:checked').length == 0)
    }
});


$('.seleccion:checkbox').change(function () {
    $('#divbtnproductoslistaoncheck').prop('disabled', $('.seleccion:checkbox:checked').length == 0)
     $('#divbtnproductoslistaoffcheck').prop('disabled', $('.seleccion:checkbox:checked').length == 0)
})


 // Espera a que el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    // Captura el evento de clic en el botón "Eliminar"
    const eliminarBotones = document.querySelectorAll('#EliminaHoras');

    eliminarBotones.forEach(button => {
        button.addEventListener('click', function() {
            // Encuentra los campos hora_apertura y hora_cierre dentro del li correspondiente
            const liElement = button.closest('li');
            const horaApertura = liElement.querySelector('#hora_apertura');
            const horaCierre = liElement.querySelector('#hora_cierre');
            const checkbox = liElement.querySelector('input[type="checkbox"]');

            // Limpia los valores de los inputs
            if (horaApertura) horaApertura.value = '';
            if (horaCierre) horaCierre.value = '';

            // Asegura que los botones se mantengan deshabilitados inicialmente
            const btnActivar = document.getElementById('divbtnproductoslistaoncheck');
            const btnDesactivar = document.getElementById('divbtnproductoslistaoffcheck');

            if (btnActivar) btnActivar.disabled = true;  // Deshabilitar el botón Activar
            if (btnDesactivar) btnDesactivar.disabled = true;  // Deshabilitar el botón Desactivar

            // Verifica si los campos hora_apertura y hora_cierre están vacíos
            if (!horaApertura.value && !horaCierre.value) {
                // Deselecciona el checkbox si las horas están vacías
                if (checkbox) checkbox.checked = true;
            } else {
                // Marca el checkbox si las horas tienen valor
                if (checkbox) checkbox.checked = false;
            }

            // Modifica el texto del botón "Activar seleccionados" a "Modificar seleccionados"
            updateButtonText();

            // Habilita los botones de Activar y Desactivar
            updateButtonsState();
        });
    });

    // Detecta los cambios en los inputs de hora_apertura y hora_cierre
    const horasInputs = document.querySelectorAll('#hora_apertura, #hora_cierre');

    horasInputs.forEach(input => {
        input.addEventListener('change', function() {
            const liElement = input.closest('li');
            const checkbox = liElement.querySelector('input[type="checkbox"]');

            // Si la hora tiene valor, marca el checkbox; si no, desmárcalo
            if (checkbox) {
                if (input.value !== '') {
                    checkbox.checked = true;  // Marca el checkbox si la hora tiene valor
                } else {
                    checkbox.checked = false; // Desmarca el checkbox si la hora no tiene valor
                }
            }

            // Modificar el texto de los botones cuando se cambia la hora
            updateButtonText();

            // Habilita los botones de Activar y Desactivar en función de los checkboxes seleccionados
            updateButtonsState();
        });
    });

    // Seleccionamos todos los checkboxes dentro del contenedor con la clase .days
    const checkboxes = document.querySelectorAll('.days input[type="checkbox"]');

    // No bloquear los inputs de hora_apertura y hora_cierre, solo los checkboxes
    checkboxes.forEach(function(checkbox) {
        checkbox.addEventListener('click', function(event) {
            // Solo evitamos el cambio de estado para los checkboxes dentro de .days, no para #selecionall
            if (!checkbox.closest('.days')) {
                event.preventDefault();  // Previene el cambio de estado solo para checkboxes dentro de .days
            }
        });
    });

    // Función para habilitar/deshabilitar botones según los checkboxes seleccionados dentro de .days
    function updateButtonsState() {
        const btnActivar = document.getElementById('divbtnproductoslistaoncheck');
        const btnDesactivar = document.getElementById('divbtnproductoslistaoffcheck');

        // Verifica si algún checkbox dentro del contenedor con la clase .days está seleccionado
        const anyChecked = document.querySelectorAll('.days input[type="checkbox"]:checked').length > 0;

        if (btnActivar) {
            btnActivar.disabled = !anyChecked;  // Deshabilitar si no hay checkboxes seleccionados
        }
        if (btnDesactivar) {
            btnDesactivar.disabled = !anyChecked;  // Deshabilitar si no hay checkboxes seleccionados
        }
    }

    // Función para modificar el texto de los botones
    function updateButtonText() {
        const btnActivar = document.getElementById('divbtnproductoslistaoncheck');
        
        if (btnActivar) {
            const transclude = btnActivar.querySelector('span');
            if (transclude) {
                transclude.innerHTML = 'Modificar seleccionados';  // Cambia el texto del botón
            }
        }
    }

    // Inicializa el estado de los botones cuando se carga la página
    updateButtonsState();
});
// Bloquear la interactividad para cada uno de los checkboxes dentro de #form55
    const checkboxes = document.querySelectorAll('#form55 input[type="checkbox"]');
    checkboxes.forEach(function(checkbox) {
        checkbox.addEventListener('click', function(event) {
            event.preventDefault();  // Previene que el estado cambie
        });
  });
//PARA ACTIVAR O DESACTVAR PARA RETIRO LOCAL

//PARA ACTIVAR O DESACTVAR PARA DELIVERY

$('.check2:checkbox').click(function () {
    var checked = !$(this).data('checked');
    $('.seleccion2:checkbox').prop('checked', checked);
   // $('.delete:button').prop('disabled', !checked)
    $(this).data('checked', checked);
    if (checked == true) {
        $(this).val('Uncheck All2');
        $('#divbtnproductoslistaoncheck2').prop('disabled', $('.seleccion2:checkbox:checked').length == 0)
     $('#divbtnproductoslistaoffcheck2').prop('disabled', $('.seleccion2:checkbox:checked').length == 0)
    } else if (checked == false) {
        $(this).val('Check All2');
        $('#divbtnproductoslistaoncheck2').prop('disabled', $('.seleccion2:checkbox:checked').length == 0)
     $('#divbtnproductoslistaoffcheck2').prop('disabled', $('.seleccion2:checkbox:checked').length == 0)
    }
});


$('.seleccion2:checkbox').change(function () {
    $('#divbtnproductoslistaoncheck2').prop('disabled', $('.seleccion2:checkbox:checked').length == 0)
     $('#divbtnproductoslistaoffcheck2').prop('disabled', $('.seleccion2:checkbox:checked').length == 0)
})


 // Espera a que el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    // Captura el evento de clic en el botón "Eliminar"
    const eliminarBotones2 = document.querySelectorAll('#EliminaHoras2');

    eliminarBotones2.forEach(button => {
        button.addEventListener('click', function() {
            // Encuentra los campos hora_apertura y hora_cierre dentro del li correspondiente
            const liElement = button.closest('.del');
            const horaApertura2 = liElement.querySelector('#hora_apertura2');
            const horaCierre2 = liElement.querySelector('#hora_cierre2');
            const checkbox = liElement.querySelector('input[type="checkbox"]');

            // Limpia los valores de los inputs
            if (horaApertura2) horaApertura2.value = '';
            if (horaCierre2) horaCierre2.value = '';

            // Asegura que los botones se mantengan deshabilitados inicialmente
            const btnActivar2 = document.getElementById('divbtnproductoslistaoncheck2');
            const btnDesactivar2 = document.getElementById('divbtnproductoslistaoffcheck2');

            if (btnActivar2) btnActivar2.disabled = true;  // Deshabilitar el botón Activar
            if (btnDesactivar2) btnDesactivar2.disabled = true;  // Deshabilitar el botón Desactivar

            // Verifica si los campos hora_apertura y hora_cierre están vacíos
            if (!horaApertura2.value && !horaCierre2.value) {
                // Deselecciona el checkbox si las horas están vacías
                if (checkbox) checkbox.checked = true;
            } else {
                // Marca el checkbox si las horas tienen valor
                if (checkbox) checkbox.checked = false;
            }

            // Modifica el texto del botón "Activar seleccionados" a "Modificar seleccionados"
            updateButtonText2();

            // Habilita los botones de Activar y Desactivar
            updateButtonsState2();
        });
    });

    // Detecta los cambios en los inputs de hora_apertura y hora_cierre
    const horasInputs2 = document.querySelectorAll('#hora_apertura2, #hora_cierre2');

    horasInputs2.forEach(input => {
        input.addEventListener('change', function() {
            const liElement = input.closest('.del');
            const checkbox = liElement.querySelector('input[type="checkbox"]');

            // Si la hora tiene valor, marca el checkbox; si no, desmárcalo
            if (checkbox) {
                if (input.value !== '') {
                    checkbox.checked = true;  // Marca el checkbox si la hora tiene valor
                } else {
                    checkbox.checked = false; // Desmarca el checkbox si la hora no tiene valor
                }
            }

            // Modificar el texto de los botones cuando se cambia la hora
            updateButtonText2();

            // Habilita los botones de Activar y Desactivar en función de los checkboxes seleccionados
            updateButtonsState2();
        });
    });

    // Seleccionamos todos los checkboxes dentro del contenedor con la clase .days
    const checkboxes2 = document.querySelectorAll('.days d input[type="checkbox"]');

    // No bloquear los inputs de hora_apertura y hora_cierre, solo los checkboxes
    checkboxes2.forEach(function(checkbox) {
        checkbox.addEventListener('click', function(event) {
            // Solo evitamos el cambio de estado para los checkboxes dentro de .days, no para #selecionall
            if (!checkbox.closest('.days d')) {
                event.preventDefault();  // Previene el cambio de estado solo para checkboxes dentro de .days
            }
        });
    });

    // Función para habilitar/deshabilitar botones según los checkboxes seleccionados dentro de .days
    function updateButtonsState2() {
        const btnActivar2 = document.getElementById('divbtnproductoslistaoncheck2');
        const btnDesactivar2 = document.getElementById('divbtnproductoslistaoffcheck2');

        // Verifica si algún checkbox dentro del contenedor con la clase .days está seleccionado
        const anyChecked2 = document.querySelectorAll('.daysd input[type="checkbox"]:checked').length > 0;

        if (btnActivar2) {
            btnActivar2.disabled = !anyChecked2;  // Deshabilitar si no hay checkboxes seleccionados
        }
        if (btnDesactivar2) {
            btnDesactivar2.disabled = !anyChecked2;  // Deshabilitar si no hay checkboxes seleccionados
        }
    }

    // Función para modificar el texto de los botones
    function updateButtonText2() {
        const btnActivar2 = document.getElementById('divbtnproductoslistaoncheck2');
        
        if (btnActivar2) {
            const transclude2 = btnActivar2.querySelector('span');
            if (transclude2) {
                transclude2.innerHTML = 'Modificar seleccionados';  // Cambia el texto del botón
            }
        }
    }

    // Inicializa el estado de los botones cuando se carga la página
    updateButtonsState2();
});
// Bloquear la interactividad para cada uno de los checkboxes dentro de #form55
    const checkboxes2 = document.querySelectorAll('#form56 input[type="checkbox"]');
    checkboxes2.forEach(function(checkbox) {
        checkbox.addEventListener('click', function(event) {
            event.preventDefault();  // Previene que el estado cambie
        });
  });

//PARA ACTIVAR O DESACTVAR PARA DELIVERY

</script>


</div></main></div></ert-online-menu>
  
  <?php include("includes/prepie.php"); ?>

<script src="bootstrap/js/jquery-1.11.3.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>

  <?php include("includes/pie.php"); ?>
  <!-- InstanceEndEditable -->
  </body>
<!-- InstanceEnd --></html>