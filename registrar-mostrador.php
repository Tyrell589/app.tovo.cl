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

$varDato_datosmesas = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosmesas = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesas = sprintf("SELECT * FROM mesa WHERE mesa.mes_codigo = %s", GetSQLValueString($varDato_datosmesas, "int"));
$datosmesas = mysql_query($query_datosmesas, $conexion_restaurant) or die(mysql_error());
$row_datosmesas = mysql_fetch_assoc($datosmesas);
$totalRows_datosmesas = mysql_num_rows($datosmesas);


if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form1")) {



$idusu = $_POST['usu_codigo'];
$numermesa='Mostrador';


 $insertSQL3 = sprintf("INSERT INTO mesa (mes_numero, mes_personas, usu_codigo,mes_fechamodificacion, mes_estado, cme_codigo, mes_diseno,flg_del) VALUES ( %s,  %s, %s, %s, %s, %s, %s, %s)",
                      

                       GetSQLValueString($numermesa, "text"),
                       GetSQLValueString(1, "int"),
                       GetSQLValueString($idusu, "int"),
                       GetSQLValueString(date("Y/m/d H:i:s"), "date"),
                       GetSQLValueString(0, "int"),
                       GetSQLValueString(120, "int"),
                       GetSQLValueString(1, "int"),
                       GetSQLValueString(0, "int"));


  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result3 = mysql_query($insertSQL3, $conexion_restaurant) or die(mysql_error());



//BUSCAR SI YA EXISTE CLIENTE CON EL CODIGO PARA NO DUPLICAR
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosdatosclientesexi= "SELECT * FROM cliente WHERE  cliente.cli_estado=1 and cliente.flg_del=1  AND cliente.cli_codigo= '".$_POST['cli_codigo']."'";
$datosdatosclientesexi = mysql_query($query_datosdatosclientesexi, $conexion_restaurant) or die(mysql_error());
$row_datosdatosclientesexi = mysql_fetch_assoc($datosdatosclientesexi);
$totalRows_datosdatosclientesexi = mysql_num_rows($datosdatosclientesexi);

  if(($_POST["cli_codigo"]!=NULL) && ($_POST["cli_codigo"] == $row_datosdatosclientesexi["cli_codigo"])) {



mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesasmx = "SELECT mes_codigo FROM mesa ORDER BY mesa.mes_codigo DESC ";
$datosmesasmx = mysql_query($query_datosmesasmx, $conexion_restaurant) or die(mysql_error());
$row_datosmesasmx = mysql_fetch_assoc($datosmesasmx);
$totalRows_datosmesasmx = mysql_num_rows($datosmesasmx);

$idmesa=$row_datosmesasmx['mes_codigo'];

//obtengo el cliente
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesasmxcli = "SELECT cli_codigo FROM cliente ORDER BY cliente.cli_codigo DESC ";
$datosmesasmxcli = mysql_query($query_datosmesasmxcli, $conexion_restaurant) or die(mysql_error());
$row_datosmesasmxcli = mysql_fetch_assoc($datosmesasmxcli);
$totalRows_datosmesasmxcli = mysql_num_rows($datosmesasmxcli);

$idclii=$_POST["cli_codigo"];


 $updateSQL2 = sprintf("UPDATE cliente SET cli_nombre=%s WHERE cli_codigo='".$idclii."'",
                       GetSQLValueString($_POST['cli_nombre'], "text"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result2 = mysql_query($updateSQL2, $conexion_restaurant) or die(mysql_error());

  $insertSQL = sprintf("INSERT INTO orden (usu_codigo, ord_fecha, ord_personas, ord_comentario,cli_codigo, ord_estado, mes_codigo,ord_fechamnodificacion, ord_mostrador) VALUES (%s,%s, %s, %s, %s, %s, %s, %s, %s)",
                       GetSQLValueString($_POST['usu_codigo'], "int"),
                       GetSQLValueString($_POST['ord_fecha'], "date"),
                       GetSQLValueString(1, "int"),
                       GetSQLValueString($_POST['ord_comentario'], "text"),
                        GetSQLValueString($idclii, "int"),
                       GetSQLValueString(0, "text"),
                       GetSQLValueString($idmesa, "int"),
                        GetSQLValueString($_POST['ord_fecha'], "date"),
                       GetSQLValueString(1, "int"));
    mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($insertSQL, $conexion_restaurant) or die(mysql_error());




 $insertGoTo = "generar-orden.php?recordID=".$idmesa."";

  header(sprintf("Location: %s", $insertGoTo));



}
  else
{ 

$insertSQL1 = sprintf("INSERT INTO cliente ( cli_nombre, cli_estado,flg_del) VALUES ( %s,  %s, %s)",
                      

                       GetSQLValueString($_POST['cli_nombre'], "text"),
                       GetSQLValueString($_POST['cli_estado'], "int"),
                       GetSQLValueString($_POST['flg_del'], "int"));


  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result2 = mysql_query($insertSQL1, $conexion_restaurant) or die(mysql_error());


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesasmx = "SELECT mes_codigo FROM mesa ORDER BY mesa.mes_codigo DESC ";
$datosmesasmx = mysql_query($query_datosmesasmx, $conexion_restaurant) or die(mysql_error());
$row_datosmesasmx = mysql_fetch_assoc($datosmesasmx);
$totalRows_datosmesasmx = mysql_num_rows($datosmesasmx);

$idmesa=$row_datosmesasmx['mes_codigo'];

//obtengo el cliente
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesasmxcli = "SELECT cli_codigo FROM cliente ORDER BY cliente.cli_codigo DESC ";
$datosmesasmxcli = mysql_query($query_datosmesasmxcli, $conexion_restaurant) or die(mysql_error());
$row_datosmesasmxcli = mysql_fetch_assoc($datosmesasmxcli);
$totalRows_datosmesasmxcli = mysql_num_rows($datosmesasmxcli);

$idcli=$row_datosmesasmxcli['cli_codigo'];


  $insertSQL = sprintf("INSERT INTO orden (usu_codigo, ord_fecha, ord_hora, ord_personas, ord_comentario,cli_codigo, ord_estado, mes_codigo,ord_fechamnodificacion, ord_mostrador) VALUES (%s,%s, %s, %s, %s, %s, %s, %s, %s, %s)",
                       GetSQLValueString($_POST['usu_codigo'], "int"),
                       GetSQLValueString($_POST['ord_fecha'], "date"),
                       GetSQLValueString($_POST['ord_hora'], "date"),
                       GetSQLValueString(1, "int"),
                       GetSQLValueString($_POST['ord_comentario'], "text"),
                        GetSQLValueString($idcli, "int"),
                       GetSQLValueString(0, "text"),
                       GetSQLValueString($idmesa, "int"),
                        GetSQLValueString($_POST['ord_fecha'], "date"),
                       GetSQLValueString(1, "int"));
    mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($insertSQL, $conexion_restaurant) or die(mysql_error());




 $insertGoTo = "generar-orden.php?recordID=".$idmesa."";

  header(sprintf("Location: %s", $insertGoTo));
}


  } 



 


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesasmxi = "SELECT mes_codigo FROM mesa ORDER BY mesa.mes_codigo DESC ";
$datosmesasmxi = mysql_query($query_datosmesasmxi, $conexion_restaurant) or die(mysql_error());
$row_datosmesasmxi = mysql_fetch_assoc($datosmesasmxi);
$totalRows_datosmesasmxi = mysql_num_rows($datosmesasmxi);





mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosordendelivery = "SELECT * FROM orden ORDER BY orden.ord_codigo DESC";
$datosordendelivery = mysql_query($query_datosordendelivery, $conexion_restaurant) or die(mysql_error());
$row_datosordendelivery = mysql_fetch_assoc($datosordendelivery);
$totalRows_datosordendelivery = mysql_num_rows($datosordendelivery);




mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultausudel = "SELECT * FROM usuario WHERE usu_estado=1 ORDER BY usuario.usu_login ASC";
$consultausudel = mysql_query($query_consultausudel, $conexion_restaurant) or die(mysql_error());
$row_consultausudel = mysql_fetch_assoc($consultausudel);
$totalRows_consultausudel = mysql_num_rows($consultausudel);




// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
$hoyd = date("Y/m/d H:i:s");
$hoy = date("Y/m/d H:i:s");     

$hoymuestra = date("d/m/Y H:i"); 
$hoyhora = date("H:i:s"); 
?>


<script type="text/javascript" language="javascript">
$(document).ready(function(){

function activarBoton() {
    if(verificar()) {
        myButton.disabled=false;
              
           $("#codigo").removeClass("ng-dirty ng-valid-parse ng-empty ng-invalid ng-invalid-required");
     $('#input-error').find('span').remove(); 
    }
    else {
        myButton.disabled=true;
       
   
               
    }
}

function verificar() {


          if( cli_nombre.value==="" )
        return false;
      
    return true;
}

var myButton = document.getElementById("myButton");
myButton.disabled = true;

var cli_nombre = document.form1.cli_nombre;

cli_nombre.onkeyup =  activarBoton;

document.form1.cli_nombre.focus();



});
</script>
<link rel="stylesheet" href="css/jquery-ui.css">   
<script src="js/jquery-1.12.4.min.js"></script> 
  <script src="js/jquery-ui.js"></script>


 <script type="text/javascript">
 $(document).ready(function () {
            $("#codigo").autocomplete({
                source: "php/buscar-clientes-mostrador.php",
                minLength: 2,
                select: function(event, ui) {
          event.preventDefault();
                    $('#codigo').val(ui.item.codigo);
          $('#cli_nombre').val(ui.item.cli_nombre);
          $('#cli_direccion').val(ui.item.cli_direccion);
          $('#cli_numero').val(ui.item.cli_numero);
          $('#cli_piso').val(ui.item.cli_piso);
          $('#cli_barrio').val(ui.item.cli_barrio);
          $('#cli_codigo').val(ui.item.cli_codigo);
          $('#muestracampito').val(ui.item.codigo);
          myButton.disabled = false;
          $('#hdncustom8').val(this.checked ? 1 : 0);
          $('#hdncustom9').val(this.checked ? 1 : 0);
            $('#ocultatemen').hide(); //oculto mediante id
              $( "#muestramemen" ).show( );
$("#muestracampito").text(ui.item.codigo);
$("#hdncustom10").val(ui.item.cli_codigo);
          $("#codigo").removeClass("ng-dirty ng-valid-parse ng-empty ng-invalid ng-invalid-required");
     $('#input-error').find('span').remove(); 
           }
            });
     });
$(document).ready(function(){
  $("#cancelabusquedacliente").click(function(){
$('#muestramemen').hide(); //oculto mediante id
$('#codigo').val("");
 $('#cli_nombre').val("");
          $('#cli_direccion').val("");
          $('#cli_numero').val("");
          $('#cli_piso').val("");
          $('#cli_barrio').val("");
            myButton.disabled = true;
                 $('#hdncustom8').val(this.checked ? 0 : 1);
          $('#hdncustom9').val(this.checked ? 0 : 1);
          $("#hdncustom10").val("");
            $('#ocultatemen').show(); //muestro mediante id
             $( "#input-error" ).append( "<span ng-message='required' class='ng-scope'>Este campo es obligatorio</span>" );
             $("#codigo").addClass("ng-dirty ng-valid-parse ng-empty ng-invalid ng-invalid-required");
  });
});
</script>
<aside ui-view="" class="ng-scope ">
   <div class="content ng-scope ">
      <h2><span>Nuevo Pedido</span></h2>
      <section>
         <ert-delivery-new>
<form name="form1"  id="form1"  class="ng-pristine   ng-invalid ng-invalid-required" method="post" action="<?php echo $editFormAction; ?>" >
               <ul class="list edit">
              

                  <li>
                     <label class="required">
                        <span >Cliente</span>
                        <ert-guest-autocomplete class="adder-product autocomplete ng-pristine  ng-untouched   ng-isolate-scope  ng-empty ng-invalid ng-invalid-required  " focus="" input-name="phone" ng-model="sale.guest.phone" on-discard-item="onDiscardGuest()" on-select-item="onSelectGuest(selectedItem)" required="" selected-prop="phone">
                          <input autocomplete="off" name="cli_nombre" type="text" id="codigo" class="ng-pristine  ng-untouched  ng-valid  ng-empty " required="required">
     <div class="tag-phone-autocomplete  " style="
    display: none;" id="muestramemen" ng-show="selectedItem"><span class='ng-binding' id='muestracampito'> </span><button class="button-icon button-simple"   type="button" id="cancelabusquedacliente"><span class="icon icon-x"></span></button></div>               
                     </label>



                      <div class="input-error ng-inactive " id="input-error"></div>
                  </li>

                  <li>
                     <label>
                        <span>Camarero</span>
                        <ert-select-items items="::deliverymen" model="sale.userId" class="ng-isolate-scope ">
                    <select class="input ng-pristine   ng-valid  ng-empty ng-valid-required  ng-touched  " name="usu_codigo"  ng-required="required"><option value="0" class="ng-binding   " selected="selected">

<?php
do {  
?>
<option value="<?php echo $row_consultausudel['usu_codigo']?>"><?php echo $row_consultausudel['usu_login']?></option>

        <?php
} while ($row_consultausudel = mysql_fetch_assoc($consultausudel));
  $rows = mysql_num_rows($consultausudel);
  if($rows > 0) {
      mysql_data_seek($consultausudel, 0);
    $row_consultausudel = mysql_fetch_assoc($consultausudel);
  }
?>
                    </select>
                        </ert-select-items>
                     </label>
                  </li>


      <li>
                     <label><span>Comentario</span><textarea name="ord_comentario" ng-maxlength="255" ng-model="sale.comment" class="ng-pristine  ng-untouched  ng-valid  ng-empty ng-valid-maxlength "></textarea></label><!-- ngIf: form.comment.$dirty -->
                  </li>
               </ul>
               <div class="button-container outdent">
                  <div class="opposite" ng-show="!sale.guestId"  id="ocultatemen"><label class="checkbox"><input ng-model="saveGuest" type="checkbox" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty "  id="cli_estado" > <span>Guardar cliente</span></label></div>
                  <ert-button class="button-action ng-isolate-scope " disabled="saveDeliveryDisabled()" focus="focus.onSubmit" on-click="saveDelivery(sale)">
                     <button class="button ng-isolate-scope " type="submit" id="myButton"  data-loading-text="Cargando..."  autocomplete="on" >
                        <ng-transclude>Crear</ng-transclude>
                     </button>

<script>
$(document).ready(function(){
  $("#myButton").click(function(){
    $("#myButton").addClass("loading");
$('#myButton').removeClass(("loading"), 3000);
  });

});

$('#cli_estado').on('change', function(){
   $('#hdncustom8').val(this.checked ? 1 : 0);
});
$('#cli_estado').on('change', function(){
   $('#hdncustom9').val(this.checked ? 1 : 0);
});

</script>
             

                  </ert-button>

    <input type="hidden" name="ord_fecha" value="<?php  echo $hoy; ?>" />
    <input type="hidden" name="ord_estado" value="0" />
    <input type="hidden" name="mes_codigo" value="<?php echo $row_datosmesasmxi['mes_codigo']+1; ?>" />
        <input type="hidden" name="ord_hora" value="<?php  echo $hoyhora; ?>" />
 <input type="hidden" value="" id="hdncustom10" name="cli_codigo" />
  <input type="hidden" value="0" id="hdncustom8" name="cli_estado" />
  <input type="hidden" value="0" id="hdncustom9" name="flg_del" />
   <input type="hidden" class="form-control" id="MM_insert" name="MM_insert" value="form1">
    <input type="hidden" name="MM_insert" value="form1" />
               </div>
            </form>
         </ert-delivery-new>
      </section>
   </div>
</aside>



