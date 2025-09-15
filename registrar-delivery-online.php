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

// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
$hoyd = date("Y/m/d H:i:s");
$hoy = date("Y/m/d H:i:s");     

$hoymuestra = date("d/m/Y H:i"); 
$hoyhora = date("H:i:s"); 


//EMPIEZA CARRITO LISTA DE PLATOS
 mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritoprov = "SELECT * FROM ordenproductomenu WHERE   ordenproductomenu.opm_session_id='".session_id()."'";
$datoscarritoprov = mysql_query($query_datoscarritoprov, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoprov = mysql_fetch_assoc($datoscarritoprov);
$totalRows_datoscarritoprov = mysql_num_rows($datoscarritoprov);



if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form2")) {

if ( ($totalRows_datoscarritoprov>0)) {

$idusu = 0;
$numermesa='Delivery.';
$numermesamostr='Mostrador.';

if($_POST['ord_mostrador'] ==0) 
            { 
 $insertSQL3 = sprintf("INSERT INTO mesa (mes_numero, mes_personas, usu_codigo, mes_estado, cme_codigo, mes_diseno,flg_del) VALUES ( %s,  %s, %s, %s, %s, %s, %s)",
                      

                       GetSQLValueString($numermesa, "text"),
                       GetSQLValueString(1, "int"),
                       GetSQLValueString(0, "int"),
                       GetSQLValueString(0, "int"),
                       GetSQLValueString(99, "int"),
                       GetSQLValueString(1, "int"),
                       GetSQLValueString(0, "int"));


  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result3 = mysql_query($insertSQL3, $conexion_restaurant) or die(mysql_error());
 } 
            else
            
            { 

 $insertSQL3 = sprintf("INSERT INTO mesa (mes_numero, mes_personas, usu_codigo, mes_estado, cme_codigo, mes_diseno,flg_del) VALUES ( %s,  %s, %s, %s, %s, %s, %s)",
                      

                       GetSQLValueString($numermesamostr, "text"),
                       GetSQLValueString(1, "int"),
                       GetSQLValueString(0, "int"),
                       GetSQLValueString(0, "int"),
                       GetSQLValueString(120, "int"),
                       GetSQLValueString(1, "int"),
                       GetSQLValueString(0, "int"));


  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result3 = mysql_query($insertSQL3, $conexion_restaurant) or die(mysql_error());
 } 





$insertSQL1 = sprintf("INSERT INTO cliente ( cli_nombre, cli_direccion, cli_email, cli_telefono, cli_estado,flg_del) VALUES ( %s,  %s, %s, %s, %s, %s)",
                      

                       GetSQLValueString($_POST['cli_nombre'], "text"),
                       GetSQLValueString($_POST['cli_direccion'], "text"),
                       GetSQLValueString($_POST['cli_email'], "text"),
                       GetSQLValueString($_POST['cli_telefono'], "text"),
                       GetSQLValueString(0, "int"),
                       GetSQLValueString(0, "int"));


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

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscostodel = "SELECT var_costoenviomenu FROM variable WHERE var_codigo=1 and var_enviodomicilio=1";
$datoscostodel = mysql_query($query_datoscostodel, $conexion_restaurant) or die(mysql_error());
$row_datoscostodel = mysql_fetch_assoc($datoscostodel);
$totalRows_datoscostodel = mysql_num_rows($datoscostodel);
$costodel=$row_datoscostodel['var_costoenviomenu'];

if($_POST['ord_mostrador'] ==1) 
            { 
  $insertSQL = sprintf("INSERT INTO orden (usu_codigo, ord_fecha,ord_hora, ord_personas, ord_comentario,cli_codigo, ord_estado, mes_codigo, ord_delivery, ord_deliverymenuonline,ord_estadodelivery,ord_mostrador, ord_mostradormenuonline,ord_estadomostrador,ord_session_id,ord_session_name) VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s)",
                       GetSQLValueString(0, "int"),
                       GetSQLValueString($hoyd, "date"),
                       GetSQLValueString($hoyhora, "date"),
                       GetSQLValueString(1, "int"),
                       GetSQLValueString($_POST['cli_comentario'], "text"),
                        GetSQLValueString($idcli, "int"),
                       GetSQLValueString(0, "text"),
                        GetSQLValueString($idmesa, "int"),
                            GetSQLValueString(0, "int"),
                      GetSQLValueString(0, "int"),

                       GetSQLValueString(0, "int"),
                           GetSQLValueString(1, "int"),
                           GetSQLValueString(1, "int"),
                             GetSQLValueString(5, "int"),
                       GetSQLValueString(session_id(), "text"),
                       GetSQLValueString(session_name(), "text"));
    mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($insertSQL, $conexion_restaurant) or die(mysql_error());
 } 
            else
            
            { 

            
  $insertSQL = sprintf("INSERT INTO orden (usu_codigo, ord_fecha,ord_hora, ord_personas, ord_comentario,cli_codigo, ord_estado, mes_codigo, ord_delivery, ord_deliverymenuonline,ord_costoenvio,ord_estadodelivery,ord_mostrador, ord_mostradormenuonline,ord_estadomostrador,ord_session_id,ord_session_name) VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s)",
                       GetSQLValueString(0, "int"),
                       GetSQLValueString($hoyd, "date"),
                       GetSQLValueString($hoyhora, "date"),
                       GetSQLValueString(1, "int"),
                       GetSQLValueString($_POST['cli_comentario'], "text"),
                        GetSQLValueString($idcli, "int"),
                       GetSQLValueString(0, "text"),
                        GetSQLValueString($idmesa, "int"),
                            GetSQLValueString(1, "int"),
                      GetSQLValueString(1, "int"),
                       GetSQLValueString($costodel, "double"),
                       GetSQLValueString(5, "int"),
                           GetSQLValueString(0, "int"),
                           GetSQLValueString(0, "int"),
                             GetSQLValueString(0, "int"),
                       GetSQLValueString(session_id(), "text"),
                       GetSQLValueString(session_name(), "text"));
    mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($insertSQL, $conexion_restaurant) or die(mysql_error());

 } 

//obtengo numero de orden
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosordendel = "SELECT ord_codigo FROM orden ORDER BY orden.ord_codigo DESC ";
$datosordendel = mysql_query($query_datosordendel, $conexion_restaurant) or die(mysql_error());
$row_datosordendel = mysql_fetch_assoc($datosordendel);
$totalRows_datosordendel = mysql_num_rows($datosordendel);

$idord=$row_datosordendel['ord_codigo'];

$sqli=mysql_query("UPDATE ordenproductomenu SET ord_codigo='".$idord."'  WHERE opm_session_id='".session_id()."'");



 $insertGoTo = "success.php?ID=".$idord."&session_id=".session_id()."";

  header(sprintf("Location: %s", $insertGoTo));
  // Borra todas las variables de sesión 
  $_SESSION = array(); 
  // Borra la cookie que almacena la sesión 
  if(isset($_COOKIE[session_name()])) { 
    setcookie(session_name(), '', time() - 42000, '/'); 
  } 
  // Finalmente, destruye la sesión 
  session_destroy(); 

 }
  else
{ 

    $insertGoTo = "menu.php?error";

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
$query_consultausudel = "SELECT * FROM usuario WHERE usu_repartidor=1 ORDER BY usuario.usu_login ASC";
$consultausudel = mysql_query($query_consultausudel, $conexion_restaurant) or die(mysql_error());
$row_consultausudel = mysql_fetch_assoc($consultausudel);
$totalRows_consultausudel = mysql_num_rows($consultausudel);





?>

<div>
   <router-outlet></router-outlet>
   <app-delivery>
      <div class="order-detail">
         <section>
            <h2>Modalidad</h2>
     
     <div class="btn-group">
      <button id="para" onclick="changeColor('blue');" class="btn btn--icon btn--icon--delivery selected"> Delivery </button><!---->
      <button id="para1" onclick="changeColor1('red');" class="btn btn--icon btn--icon--pickup"> Para retirar </button><!----></div>
         </section>
         <section>
            <h2>Medio de pago</h2>

            <form novalidate="" class="ng-untouched ng-pristine ng-valid"><div class="title">Selecciona el medio de pago</div><div class="form-group">


              <div id="deli" style="display: block;"><input checked="checked"  required="" type="radio"  name="paymentMethod" id="cash" class="ng-untouched ng-pristine ng-valid"><label for="cash">Efectivo</label></div>

<div id="mostr" style="display: none"><input required="" type="radio" checked="checked" name="paymentMethod2" id="onsite" class="ng-untouched ng-pristine ng-valid"><label for="onsite" >Pago en el local</label></div>

              <!----></div></form>
            <!----><!----><!---->
         </section>
         <section>
            <h2>Mis datos</h2>
            <form id="form2" name="form2" class="ng-untouched ng-pristine ng-valid" method="post" action="<?php echo $editFormAction; ?>" novalidate="novalidate">
               <div class="form-group">
                  <label for="cli_nombre">Nombre</label><input required="" type="text" minlength="3" maxlength="45"  name="cli_nombre" id="cli_nombre" class="ng-untouched ng-pristine ng-valid">
                
               </div>
               <div class="form-group">
                  <label for="cli_email">Correo Electrónico</label><input required=""  type="text" minlength="3"  id="cli_email" name="cli_email"  class="ng-untouched ng-pristine ng-valid">
                
               </div>
               <div class="form-group">
                  <label for="cli_telefono">Teléfono</label><input required="" type="text"  name="cli_telefono" id="cli_telefono" class="ng-untouched ng-pristine ng-valid">
                 
               </div>
               <div class="form-group" id="dire">
                  <label for="cli_direccion">Dirección</label><input required="" type="text" minlength="3" maxlength="100"  name="cli_direccion"  id="cli_direccion" class="ng-untouched ng-pristine ng-valid">
                
               </div>
               <!---->
               <div class="form-group"><label for="cli_comentario">Comentario</label><textarea appautoheight="" id="cli_comentario" name="cli_comentario" rows="1" maxlength="255" class="ng-untouched ng-pristine ng-valid"></textarea></div>

    <input type="hidden" name="mes_codigo" value="<?php echo $row_datosmesasmxi['mes_codigo']+1; ?>" />
        <input type="hidden"  name="ord_mostrador"  id="mostrador" value="0" />
        
<button class="btn" id="myButton2" type="submit" data-loading-text="Cargando..." autocomplete="on"  style="display:none">Confirmar</button>
   <input type="hidden" class="form-control" id="MM_insert" name="MM_insert" value="form2">
    <input type="hidden" name="MM_insert" value="form2" />
            </form>
         </section>
      </div>
   </app-delivery>
   <!---->
</div>

<script type="text/javascript" language="javascript">
// $(document).ready( function() {   // Esta parte del código se ejecutará automáticamente cuando la página esté lista.
//     $("#myButton").click( function() {     // Con esto establecemos la acción por defecto de nuestro botón de enviar.
//         if(form2()){                               // Primero validará el formulario.
//             $.post("enviar.php",$("#form2").serialize(),function(res){
//                 $("#form2").fadeOut("slow");   // Hacemos desaparecer el div "formulario" con un efecto fadeOut lento.
//                 if(res == 1){
//                     $("#exito").delay(500).fadeIn("slow");      // Si hemos tenido éxito, hacemos aparecer el div "exito" con un efecto fadeIn lento tras un delay de 0,5 segundos.
//                 } else {
//                     $("#fracaso").delay(500).fadeIn("slow");    // Si no, lo mismo, pero haremos aparecer el div "fracaso"
//                 }
//             });
//         }
//     });    
// });




$(document).ready(function(){
function activarBoton() {
    if(verificar()) {
        myButton.disabled=false;          
    }
    else {
        myButton.disabled=true;
               
    }
}
function verificar() {
          if( cli_nombre.value==="" )
        return false;
         if( cli_email.value==="" )
        return false;
      if( cli_telefono.value==="" )    
        return false;



    return true;
}
var myButton = document.getElementById("myButton");
myButton.disabled = true;
var cli_nombre = document.form2.cli_nombre;
var cli_email = document.form2.cli_email;
var cli_telefono = document.form2.cli_telefono;
var cli_direccion = document.form2.cli_direccion;
cli_nombre.onkeyup = cli_email.onkeyup =  activarBoton;
cli_nombre.onkeyup = cli_telefono.onkeyup = activarBoton;
cli_telefono.onkeyup = cli_direccion.onkeyup = activarBoton;
document.form2.cli_nombre.focus();
});
$(function() {
  $("form[name='form2']").validate({
    rules: {
      cli_nombre: {
        required: true,
        minlength: 3,
        maxlength: 45,
      },

      cli_email: {
        required: true,
        email: true, 
        minlength: 3,
        maxlength:45

      },
       cli_telefono: {
        required: true,
        minlength: 3,
        maxlength:45,
        number: true
      },
      cli_direccion: {
        required: true,
        minlength: 3,
        maxlength:45
      }

    },
    messages: {

      cli_nombre: "<app-validate-form-elem name='El nombre'><p class='text--danger'>El nombre debe tener al menos 3 caracteres y maximo 45 caracteres.</p></app-validate-form-elem>",
      cli_email: "<app-validate-form-elem name='El nombre'><p class='text--danger'>El correo electrónico es inválido.</p></app-validate-form-elem>",
      cli_telefono: "<app-validate-form-elem name='El nombre'><p class='text--danger'>El número telefónico es inválido.</p></app-validate-form-elem>",
        cli_direccion: "<app-validate-form-elem name='El nombre'><p class='text--danger'>La dirección debe tener al menos 3 caracteres.</p></app-validate-form-elem>"

    },            
    submitHandler: function(form) {
      form.submit();
    }

  });

});

$( "#myButton" ).click(function() {
  $( "#myButton2" ).click();
});

$(document).ready(function(){
  $("#myButton").click(function(){
    $("#myButton").addClass("loading");
setTimeout(function() {
    $('#myButton').removeClass('loading');
},10000);
  });

});

</script> 