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
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosordenes = "SELECT * FROM impresoras WHERE  impresoras.imp_isdefault=1";
$datosordenes = mysql_query($query_datosordenes, $conexion_restaurant) or die(mysql_error());
$row_datosordenes = mysql_fetch_assoc($datosordenes);
$totalRows_datosordenes = mysql_num_rows($datosordenes);

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form1")) {

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosordene = "SELECT * FROM impresoras WHERE coc_codigo='".$_POST['coc_codigo']."' and  impresoras.imp_estado=1";
$datosordene = mysql_query($query_datosordene, $conexion_restaurant) or die(mysql_error());
$row_datosordene = mysql_fetch_assoc($datosordene);
$totalRows_datosordene = mysql_num_rows($datosordene);



//VALIDO SI EXISTE EN LA TABLA IMPRESORAS LAS COCINAS REGISTRADAS
  if($totalRows_datosordene==0 && $totalRows_datosordenes<=0) {


  $insertSQL = sprintf("INSERT INTO impresoras (imp_nombre, imp_estado,coc_codigo,imp_isdefault) VALUES (%s,  %s,  %s,  %s)",
                       GetSQLValueString($_POST['imp_nombre'], "text"),
                    GetSQLValueString(1, "int"),
                    GetSQLValueString($_POST['coc_codigo'], "int"),
                    GetSQLValueString($_POST['imp_isdefault'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($insertSQL, $conexion_restaurant) or die(mysql_error());

  $insertGoTo = "impresoras.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $insertGoTo));

}
  else if($totalRows_datosordene==0 && $totalRows_datosordenes>=0) {


  $insertSQL = sprintf("INSERT INTO impresoras (imp_nombre, imp_estado,coc_codigo,imp_isdefault) VALUES (%s,  %s,  %s,  %s)",
                       GetSQLValueString($_POST['imp_nombre'], "text"),
                    GetSQLValueString(1, "int"),
                    GetSQLValueString($_POST['coc_codigo'], "int"),
                    GetSQLValueString(0, "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($insertSQL, $conexion_restaurant) or die(mysql_error());

  $insertGoTo = "impresoras.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $insertGoTo));

}
  else
{ 
  $insertGoTo = "impresoras.php?noreply";
  if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $insertGoTo));
}
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultaimpresoritas = "SELECT * FROM cocinas INNER JOIN impresoras ON cocinas.coc_codigo=impresoras.coc_codigo where cocinas.coc_estado=1 ORDER BY cocinas.coc_nombre ASC";
$consultaimpresoritas  = mysql_query($query_consultaimpresoritas , $conexion_restaurant) or die(mysql_error());
$row_consultaimpresoritas  = mysql_fetch_assoc($consultaimpresoritas );
$totalRows_consultaimpresoritas  = mysql_num_rows($consultaimpresoritas );


?>


<script type="text/javascript" language="javascript">
$(document).ready(function(){

function activarBoton() {
    if(verificar()) {
        myButton.disabled=false;
              
           $("#imp_nombre").removeClass("ng-dirty ng-valid-parse ng-empty ng-invalid ng-invalid-required");
     $('#input-error').find('span').remove(); 
    }
    else {
        myButton.disabled=true;
       
   
               
    }
}

function verificar() {

      if( imp_nombre.value==="" )    
        return false;
      if( coc_codigo.value==="" )    
        return false;
    return true;
}

var myButton = document.getElementById("myButton");
myButton.disabled = true;
var imp_nombre = document.form1.imp_nombre;
var coc_codigo = document.form1.coc_codigo;

imp_nombre.onchange = coc_codigo.onchange = activarBoton;



document.form1.imp_nombre.focus();



});
</script>

<aside ui-view="" class="ng-scope "><ert-guests-new class="ng-scope  ng-isolate-scope "><div class="content"><h2><span>NUEVA IMPRESORA</span> <ert-icon-button class="icon-reload ng-isolate-scope " on-click="loadDevices()" title="Refrescar dispositivos"><button class="button-icon" id="btnRefrescarLista"><span class="icon"></span></button></ert-icon-button></h2>
<section>
<form action="<?php echo $editFormAction; ?>" name="form1" class="form-horizontal" id="form1" method="post">
      <ul class="list edit">

       <p id="impresoraSeleccionada" style="display: none!important"></p>
 <li  class="ng-scope "><label class="required"><span>Impresora </span>
        <select required class="ng-pristine    ng-empty ng-invalid ng-invalid-required   ng-touched  " id="listaDeImpresoras"  name="imp_nombre" ></select>

<ert-help-tooltip class="ng-isolate-scope "><a class="help-tooltip" ng-show="$root.displayHelp"><ng-transclude><span class="ng-scope ">Si no se muestran las impresoras debe verificar que el plugin se encuentre ejecutandose.</span></ng-transclude></a></ert-help-tooltip>

      </label></li>


         <li>
            <label ng-class="{ required: !user.admin }" class="required ">
               <span>Cocina </span>
  <?php 




 if($row_consultaimpresoritas) { do {

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultacocinitass = "SELECT * FROM cocinas where coc_estado=1 and coc_codigo='".$row_consultaimpresoritas['coc_codigo']."' ORDER BY cocinas.coc_nombre ASC";
$consultacocinitass = mysql_query($query_consultacocinitass, $conexion_restaurant) or die(mysql_error());
$row_consultacocinitass = mysql_fetch_assoc($consultacocinitass);
$totalRows_consultacocinitass = mysql_num_rows($consultacocinitass);


$datosmesasocupados = mysql_query("SELECT * FROM impresoras WHERE imp_estado=1 ");
 $numberOfRows=mysql_num_rows($datosmesasocupados);

  ?>

<script type="text/javascript" language="javascript">
$(document).ready(function() {
    $('button[data-confirm]').click(function(ev) {
        var href = $(this).attr('href');


        if (!$('#dataConfirmModal').length) {
            $('body').append('<ert-dialog caption="Unir mesas" class="confirm ng-isolate-scope   " focus="confirmDialogFocus" ng-show="" on-cancel="onCancelConfirmDialog()"><div class="modal " id="dataConfirmModal" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="overlay" role="document" style="padding-left: 0!important;"><div class="dialog dialog-alert"><div class="dialog-title"><strong class="ng-binding ">Impresora Registrada</strong></div><form name="form" novalidate="" class="ng-pristine  ng-valid  ng-submitted "><div class="dialog-content"><div class="ng-transclude">La cocina seleccionada ya se encuentra asociada a una impresora.<p class="error ng-scope ">AVISO: Para asociar nuevamente una impresora con una cocina, por favor elimine el registro correspondiente y vuelva a registrarla.</p></div></div><div class="button-container"><button name="cancel" class="button  button-light" data-dismiss="modal" aria-hidden="true" >Cerrar</button></div></form></div></div></div></div></ert-dialog>');
        } 
        $('#dataConfirmModal').find('.modal-body').text($(this).attr('data-confirm'));
        $('#dataConfirmOK').attr('href', href);
         $("button[name=aceptas]").click(function(){
        $( "#myButton" ).click();
      $(".button").removeClass('loading');
        
    });
          $("button[name=cancel]").click(function(){
       
      $(".button").removeClass('loading');
      
        
    });

        $('#dataConfirmModal').modal({show:true});

        return false;
    });
});


$(function() {

 var p = <?php 


//OBTENGO LOS DATOS DE LAS MESAS OCUPADAS

echo '[';
    for ($i=0; $i<$numberOfRows; $i++){
        $mesaocupadita=mysql_fetch_assoc($datosmesasocupados);
   $mesaocupadita['coc_codigo'];
        $a = (($i!=0)?',':'') . json_encode($mesaocupadita['coc_codigo']);
        echo $a;
    }
    echo '];';

?>

//MUESTRO ID PARA MODAL CUANDO LA MESA ESTA OCUPADA
    $('#coc_codigo').change(function(){
               if( p.includes($('#coc_codigo').val())) {
            $('#myButtonmesamostrar').show();
              $('#myButton').hide();  

        } else {
          $('#myButtonmesamostrar').hide();
           $('#myButton').show();  
        } 
    });
});

//CODIGO PARA DESACTIVAR BOTON CUANDO LA MESA A CAMBIAR ES IGUAL AL DE LA ORDEN
   codmes = "<?php echo $row_consultacocinitass['coc_codigo']; ?>";//Obtenemos el valor de la mesa
    
    var coc_cod = codmes;
       $('#coc_codigo').change(function(){ 
if( coc_codigo.value===coc_cod ){

myButton.disabled = true;

}
else if( coc_codigo.value==="" )    
 myButton.disabled = true;
else {
        myButton.disabled=false;
         
    }
});


</script>



        <?php } while ($row_consultaimpresoritas = mysql_fetch_assoc($consultaimpresoritas)); }
    else  echo  "" ?>



     <select name="coc_codigo" required class="ng-pristine   ng-valid  ng-empty  ng-touched  " id="coc_codigo"  onchange="ValidateDropDwon(this)">
      <option value="" class="input ng-pristine  ng-untouched   ng-empty ng-invalid ng-invalid-required  " selected="selected">-- seleccionar cocina --</option>


        <?php

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultacocinitas = "SELECT * FROM cocinas WHERE coc_estado=1 ORDER BY cocinas.coc_nombre ASC";
$consultacocinitas = mysql_query($query_consultacocinitas, $conexion_restaurant) or die(mysql_error());
$row_consultacocinitas = mysql_fetch_assoc($consultacocinitas);
$totalRows_consultacocinitas = mysql_num_rows($consultacocinitas);


do {  
?>
        <option value="<?php echo $row_consultacocinitas['coc_codigo']?>" ><?php echo $row_consultacocinitas['coc_nombre']?></option>
        <?php
} while ($row_consultacocinitas = mysql_fetch_assoc($consultacocinitas));
  $rows = mysql_num_rows($consultacocinitas);
  if($rows > 0) {
      mysql_data_seek($consultacocinitas, 0);
    $row_consultacocinitas = mysql_fetch_assoc($consultacocinitas);
  }
?>
      </select>

<ert-help-tooltip class="ng-isolate-scope "><a class="help-tooltip" ng-show="$root.displayHelp"><ng-transclude><span class="ng-scope ">Si la cocina ya se encuentra relacionado con alguna impresora no podrá asociarlo dos o mas veces. Para volver a asignar una nueva cocina a una impresora, borre primero la impresora.</span></ng-transclude></a></ert-help-tooltip>


            </label>
            <!-- ngIf: form.role_id.$dirty -->
         </li>

<li><label><span>Impresora por defecto </span><label class="checkbox"><input name="imp_isdefault" value="0"  id="imp_isdefault" type="checkbox" class="ng-pristine ng-untouched ng-valid ng-empty"  <?php if ($totalRows_datosordenes<=0 ) { echo "";}else {echo "disabled";} ?>> <span></span></label>

<ert-help-tooltip class="ng-isolate-scope "><a class="help-tooltip" ng-show="$root.displayHelp"><ng-transclude><span class="ng-scope ">Impresora por defecto para la impresión de la Comanda Completa. Para volver a asignar una nueva impresora para la impresion de la Comanda Completa, borre el registro y vuelva a asignarla.</span></ng-transclude></a></ert-help-tooltip>

</label></li>

      </ul>




      <div class="button-container outdent">

       <button type="submit" id="myButton"  data-loading-text="Cargando..." class="button button-action" autocomplete="on">
  Guardar
</button>

<button style="display:none" id="myButtonmesamostrar" data-confirm="Are you sure you want to delete?" class="button button-action" ><ng-transclude><span class="ng-scope ">Guardar</span></ng-transclude></button>

<script>
$(document).ready(function(){
  $("#myButton").click(function(){
    $("#myButton").addClass("loading");

  });

});

$('#imp_isdefault').on('change', function(){
   $('#hdncustom8').val(this.checked ? 1 : 0);
});


$(document).ready(function () {   
    $('body').on('change','#coc_codigo', function() {
         $('#div-resultsdispococinas').val(this.value);
    });
}); 
function ValidateDropDwon(dd){
  var input = document.getElementById('div-resultsdispococinas')
  if(dd.value ==="1" ) myButton.disabled = true; else myButton.disabled = false;
}




</script>

       <button class="button button-light"  onclick="window.location.href='impresoras.php'"  type="button">Cancelar</button></div>
<input type="hidden" value="0" id="hdncustom8" name="imp_isdefault" />
        <input type="hidden" class="form-control" id="MM_insert" name="MM_insert" value="form1">
  <input type="hidden" name="MM_insert" value="form1" />
   </form>
 
 <input type="text" id="div-resultsdispococinas" style="display: none;">
          
                <h3>Ticket de prueba</h3>
                <p>Utiliza el siguiente botón para imprimir un recibo de prueba en la impresora predeterminada:</p>
                


                <div class="button-container outdent">


  <button id="btnEstablecerImpresora"   class="button button-action">
 Establecer como predeterminada
</button>
<button class="button button-light"   id="btnImprimir">Imprimir prueba</button>

                </div>

  <h3>Log</h3>
           

                    <div class="button-container indent"><ert-button class="button-light ng-isolate-scope " on-click="printTest()"><button class="button ng-isolate-scope "id="btnLimpiarLog">Limpiar log</button></ert-button></div>
                <pre id="estado"></pre>

</section>

</section>









</div></ert-guests-new></aside>

    <script src="js/scriptimpresoras.js"></script>
<?php
mysql_free_result($consultacocinitas);
?>
