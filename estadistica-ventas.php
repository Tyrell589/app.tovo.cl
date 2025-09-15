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
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmensajesnotisonidoh = "SELECT var_moneda FROM variable where var_codigo=1";
$datosmensajesnotisonidoh = mysql_query($query_datosmensajesnotisonidoh, $conexion_restaurant) or die(mysql_error());
$row_datosmensajesnotisonidoh = mysql_fetch_assoc($datosmensajesnotisonidoh);
$totalRows_datosmensajesnotisonidoh = mysql_num_rows($datosmensajesnotisonidoh);



?>
<?php


 if($_SESSION['MM_IdRol'] == "3" or $_SESSION['MM_IdRol'] == "4") 
            { 
             header ("Location: acceso-prohibido.php");
            } 
            else
            { 
                
            } 
?>
<!DOCTYPE html>
<html lang="es" ng-app="app" ng-class="$root.fontSize" class="ng-scope  s2 "><!-- InstanceBegin template="/Templates/principal.dwt.php" codeOutsideHTMLIsLocked="false" -->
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
 <script type="text/javascript" src="js/jquery.js"></script>
        <script type="text/javascript" src="js/chartJS/Chart.min.js"></script>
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
function asegurar()
{
rc=confirm("¿Seguro que desea eliminar?");
return rc;
}
</script>
<script>
$(document).ready(function(){
    $('[data-toggle="tooltip"]').tooltip(); 
});
</script>

  
   <?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
$hoy = date("d/m/Y");                   // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
?>
<?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
          
?>

<style>
        .caja{
            margin: auto;
            max-width: 250px;
            padding: 20px;
            border: 1px solid #BDBDBD;
        }
        .caja select{
            width: 100%;
            font-size: 16px;
            padding: 5px;
        }
        .resultados{
            margin: auto;
            margin-top: 0px;
            width: 900px;
        }
    </style>
  <div id="body" class="ng-scope "><!-- uiView: undefined --><ui-view name="modal" class="ng-scope "></ui-view><main><div class="wrapper-title"><div class="content"><h1><span>Reportes</span>
  </h1></div></div><div class="wrapper"><div class="sidebar"><ert-stats-sidebar class="ng-isolate-scope "><ul>
   <li ui-sref-active="active" class="  "><a ui-sref="stats.products" href="documentos.php"><span>Documentos</span></a></li>
   <li ui-sref-active="active" class=""><a ui-sref="stats.products" href="productos.php"><span>Productos</span></a></li>
  <li ui-sref-active="active" class="active"><a ui-sref="stats.products" href="estadistica-ventas.php"><span>Ventas</span></a></li>
    </ul></ert-stats-sidebar></div><div class="content"><!-- uiView: undefined --><ui-view class="ng-scope "> 


<div class="data-header wide"><ert-select-date ng-model="dateFilter" on-change="loadData()" class="ng-pristine  ng-untouched  ng-valid  ng-isolate-scope  ng-not-empty "><div class="data-filter"><div class="data-filter-icon"><div class="icon icon-linecons-calendar"></div></div><div class="data-filter-controls"><!-- ngIf: dateColumns --><div class="data-filter-type"><label><select class="input ng-pristine  ng-untouched  ng-valid  ng-not-empty " onChange="mostrarResultados(this.value);">
    <option value="y">Anual</option>
    <option value="m">Mensual</option>
    <option value="d">Diario</option>
</select>
</label></div><div class="data-filter-options">
<label ng-show="type == 'd' || type == 'm' || type == 'y'">

 <select class="input ng-pristine  ng-untouched  ng-valid  ng-not-empty " onChange="mostrarResultados(this.value);">
                <?php
      
                  // 17:16:18
$hoy = date("Y");     
                    for($i=2018;$i<2050;$i++){
                        if($i == $hoy ){
                            echo '<option value="'.$i.'" selected>'.$i.'</option>';
                        }else{
                            echo '<option value="'.$i.'">'.$i.'</option>';
                        }
                    }
                ?>
            </select>

</label></div><!-- ngIf: groupable --></div></div></ert-select-date></div>
<div class="stats-wrapper">
<div class="stats-content"><div class="data-wrapper">
        <div class="resultados"><canvas id="grafico" height="330" width="1000"></canvas></div>

    <script>
  
<?php        
                  // 17:16:18
$hoy = date("Y"); ?>   
ano = "<?php echo  $hoy; ?>";
moneda = "<?php echo  $row_datosmensajesnotisonidoh["var_moneda"]; ?>";
            $(document).ready(mostrarResultados(ano));  
                function mostrarResultados(año){
                    $.ajax({
                        type:'POST',
                        url:'controlador/procesar.php',
                        data:'año='+año,
                        success:function(data){

                            var valores = eval(data);

                            var e   = valores[0];
                            var f   = valores[1];
                            var m   = valores[2];
                            var a   = valores[3];
                            var ma  = valores[4];
                            var j   = valores[5];
                            var jl  = valores[6];
                            var ag  = valores[7];
                            var s   = valores[8];
                            var o   = valores[9];
                            var n   = valores[10];
                            var d   = valores[11];
                                
                            var Datos = {
                                    labels : ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
                                    datasets : [
                                        {

                                            fillColor : '#38AE93', //COLOR DE LAS BARRAS
                                            strokeColor : '#38AE93', //COLOR DEL BORDE DE LAS BARRAS
                                            highlightFill : 'rgba(73,206,180,0.6)', //COLOR "HOVER" DE LAS BARRAS
                                            highlightStroke : 'rgba(66,196,157,0.7)', //COLOR "HOVER" DEL BORDE DE LAS BARRAS
                                            
                                            data : [e, f, m, a, ma, j, jl, ag, s, o, n, d]
                                        }
                                    ]
                                }
                                
                            var contexto = document.getElementById('grafico').getContext('2d');
                            window.Barra = new Chart(contexto).Bar(Datos, { responsive : true,tooltipTemplate: "<%= moneda %> <%= value %>" });
                        }
                    });
                    return false;
                }
    </script></div></ui-view></div></div></div></main></div>

  <?php include("includes/prepie.php"); ?>

<script src="bootstrap/js/jquery-1.11.3.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
  <?php include("includes/pie.php"); ?>
  <!-- InstanceEndEditable -->
  </body>
<!-- InstanceEnd --></html>

