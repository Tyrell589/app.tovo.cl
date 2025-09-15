<?php require_once('Connections/conexion_restaurant.php'); ?>
<?php require_once('Connections/conexion_restaurant.php'); 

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

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultausuario = "SELECT * FROM usuario where usu_estado=1  and rol_codigo!=4  ORDER BY usuario.usu_login ASC";
$consultausuario = mysql_query($query_consultausuario, $conexion_restaurant) or die(mysql_error());
$row_consultausuario = mysql_fetch_assoc($consultausuario);
$totalRows_consultausuario = mysql_num_rows($consultausuario);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultacliente = "SELECT * FROM cliente where  cli_estado=1 ORDER BY cliente.cli_nombre ASC";
$consultacliente = mysql_query($query_consultacliente, $conexion_restaurant) or die(mysql_error());
$row_consultacliente = mysql_fetch_assoc($consultacliente);
$totalRows_consultacliente = mysql_num_rows($consultacliente);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultarol = "SELECT * FROM rol";
$consultarol = mysql_query($query_consultacliente, $conexion_restaurant) or die(mysql_error());
$row_consultarol = mysql_fetch_assoc($consultarol);
$totalRows_consultarol = mysql_num_rows($consultarol);

$datosmesasocupados = mysql_query("SELECT * FROM usuario WHERE usu_estado=1 and rol_codigo!=4 and usu_pin!='' and usu_codigo!='".$_SESSION['MM_IdUsuario']."'");
 $numberOfRows=mysql_num_rows($datosmesasocupados);

?>



<?php


                  // 17:16:18
$hoy = date("Y/m/d H:i:s"); 
$hoyhora = date("H:i:s");                    // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
?>

<script type="text/javascript" src="js/jquery.js"></script>
<script type="text/javascript">
$(document).ready(function(){
    //Obtenemos el valor del campo nombre
  
         //get value

    $('#min').click(function(){
        //Solo si el valor del campo es diferente de 0
         
        if ($('#ord_personas').val() >= 2)
            //Decrementamos su valor
            $('#ord_personas').val(Number($('#ord_personas').val()) - 1);

    });

    $('#plus').click(function(){

        //Aumentamos el valor del campo
        $('#ord_personas').val(Number($('#ord_personas').val()) + 1)
        var myButton = document.getElementById("myButton");
myButton.disabled = false;
    });

    
});
</script>
<script type="text/javascript" language="javascript">
$(document).ready(function(){
function activarBoton() {
    if(verificar()) {
        myButton.disabled=false;

        $('#input-error').find('span').remove();
       
    }
    else {
        myButton.disabled=true;
          $( "#input-error" ).append( "<span ng-message='required' class='ng-scope'>Este campo es obligatorio</span>" );
    }
}

function verificar() {
    if( usu_codigo.value==="" )
        return false;
    if( ord_personas.value==="" )
        return false;
        if( ord_personas.value<1 )
        return false;
    return true;


}

var myButton = document.getElementById("myButton");
myButton.disabled = true;
var usu_codigo = document.form1.usu_codigo;
var cli_codigo = document.form1.cli_codigo;
var ord_comentario = document.form1.ord_comentario;
var ord_personas = document.form1.ord_personas;
usu_codigo.onkeyup = ord_personas.onkeyup = activarBoton;


ord_personas.onkeyup     = ord_personas.onkeyup     = activarBoton;
});
</script>
<aside ui-view="" class="ng-scope ">

<!-- ngIf: TablesShowCtrl.currentTable() -->
  <ert-tables-show  class="ng-scope  ng-isolate-scope ">
  <div class="content">
  <!-- ngIf: table.sale && !editingSale --><!-- ngIf: table.sale && editingSale --><!-- ngIf: !table.sale -->
  <div  class="ng-scope ">
  <ert-table-header table="table" class="ng-isolate-scope ">
  <h2  class="status-free ">
  <span class="ng-binding ">Mesa <?php echo $row_datosmesas['mes_numero']; ?></span>
  <ng-transclude></ng-transclude></h2>
  </ert-table-header><ert-new-sale table="table" class="ng-isolate-scope ">
  <section>
    
  <form action="<?php echo $editFormAction; ?>" method="post" name="form1" id="form1" class="ng-pristine   ng-valid-min ng-valid-max ng-invalid ng-invalid-required ng-valid-maxlength  ">
    <ul class="list edit">

    


<li>
   <div class="label required">
      <span>Personas</span>
      <ert-help-tooltip class="ng-isolate-scope ">
         <a class="help-tooltip ng-hide " ng-show="$root.displayHelp">
            <span>
               <ng-transclude>La cantidad de personas es obligatoria porque permite luego obtener el ticket promedio. Siempre conviene completar este campo con un dato verdadero. Puede usar las flechas del teclado y luego ENTER para agilizar la creación de la venta.</ng-transclude>
            </span>
         </a>
      </ert-help-tooltip>
      <div class="incrementer">
         <button   id="min" ng-click="decreasePeople()" type="button">
            <div class="icon icon-minus"></div>
         </button>
         <input name="ord_personas" id="ord_personas"  autofocus ert-focus="focus.onPeople" max="500" min="1"  ng-model="sale.people" required="" type="number" class="ng-pristine    ng-isolate-scope  ng-empty ng-valid-min ng-valid-max ng-invalid ng-invalid-required   ng-touched  "> 
         <button ng-click="increasePeople()" type="button" id="plus" >
            <div class="icon icon-plus"></div>
         </button>
      </div>
   </div>
<div class="input-error ng-inactive " id="input-error"></div>
</li>

<li>



<label><span>Cliente</span><ert-select-items items="::guests" model="sale.guestId" class="ng-isolate-scope "><select  name="cli_codigo" id="cli_codigo" class="input ng-pristine  ng-untouched  ng-valid "><option ng-show="model" value="" class="ng-binding    ng-hide " selected="selected" ></option>

<?php
do {  
?>
              <option value="<?php echo $row_consultacliente['cli_codigo']?>"><?php echo $row_consultacliente['cli_nombre']?> <?php echo $row_consultacliente['cli_apellidopat']?> <?php echo $row_consultacliente['cli_apellidomat']?></option>
              <?php
} while ($row_consultacliente = mysql_fetch_assoc($consultacliente));
  $rows = mysql_num_rows($consultacliente);
  if($rows > 0) {
      mysql_data_seek($consultacliente, 0);
    $row_consultacliente = mysql_fetch_assoc($consultacliente);
  }
?>

</select></ert-select-items></label></li>


<li><label><span>Mozo</span><ert-select-items  class="ng-isolate-scope "><select  name="usu_codigo" id="usu_codigo" class="input ng-pristine  ng-untouched  ng-valid " <?php if($_SESSION['MM_IdRol'] == "1" or $_SESSION['MM_IdRol'] == "2")  {  }else { echo 'readonly="readonly"'; }?>><option  value="<?php  echo ($_SESSION['MM_IdUsuario']); ?>" class="ng-binding    ng-hide " selected="selected" required="" ><?php echo ObtenerNombreUsuario ($_SESSION['MM_IdUsuario']);?></option>

<?php if($_SESSION['MM_IdRol'] == "1" or $_SESSION['MM_IdRol'] == "2"){ 
?>
 <?php
do {  
?>
              <option value="<?php echo $row_consultausuario['usu_codigo']?>"><?php echo $row_consultausuario['usu_login']?></option>
              <?php
} while ($row_consultausuario = mysql_fetch_assoc($consultausuario));
  $rows = mysql_num_rows($consultausuario);
  if($rows > 0) {
      mysql_data_seek($consultausuario, 0);
    $row_consultausuario = mysql_fetch_assoc($consultausuario);
  }
?>

<?php
  }
  else 
 { ?>

<?php }?>






</select></ert-select-items></label></li>


<li>
      <label><span>Comentario</span><textarea name="ord_comentario" ng-maxlength="100" ng-model="sale.comment" class="ng-pristine  ng-untouched  ng-valid  ng-valid-maxlength "></textarea></label><!-- ngIf: newSaleForm.comment.$dirty --></li></ul>
    <div class="button-container outdent">
      <button style="display:none" id="myButtonmesamostrar" data-confirm="Are you sure you want to delete?" class="button button-action" ><ng-transclude><span class="ng-scope ">Abrir Mesa</span></ng-transclude></button>
      <button type="submit" id="myButton"   class="button button-action" autocomplete="on" disabled="disabled">
        Abrir Mesa
        </button>

<!-- VALIDACION DE PIN -->
<script>
$(document).ready(function(){
  $("#myButton").click(function(){
    $("#myButton").addClass("loading");
  });

});
$(document).ready(function(){
  $("#myButtonmesamostrar").click(function(){
    $("#myButtonmesamostrar").addClass("loading");
  });

});


$(document).ready(function() {
    $('button[data-confirm]').click(function(ev) {
        var href = $(this).attr('href');
        if (!$('#dataConfirmModal').length) {
            $('body').append('<ert-dialog caption="PIN de Autorización" class="confirm ng-isolate-scope   " focus="confirmDialogFocus" ng-show="" ><div class="modal " id="dataConfirmModal" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="overlay" role="document" style="padding-left: 0!important;"><div class="dialog"><div class="dialog-title"><strong class="ng-binding ">PIN de Autorización </strong></div><form name="form1" novalidate="" class="ng-pristine  ng-valid  ng-submitted "><div class="dialog-content"><div class="ng-transclude"><p class="ng-binding  ng-scope ">Ingrese PIN:</p><ul class="list edit ng-scope "><li><input autofocus class="secure-text ng-pristine    ng-isolate-scope  ng-empty ng-invalid ng-invalid-required   ng-touched  "  required="" type="number" name="usu_pin2" id="usu_pin2" onInput="validarInput()"  pattern="/^-?\d+\.?\d*$/" onKeyPress="if(this.value.length==8) return false;"></li></ul></div></div><div class="button-container"><button  name="aceptas" id="aceptas" class="button button-action ng-isolate-scope "  data-dismiss="modal" disabled>Aceptar</button><button name="cancel" id="cancel" class="button  button-light" data-dismiss="modal" aria-hidden="true" >Cancelar</button></div></form></div></div></div></div></ert-dialog>');
        } 
        $('#dataConfirmModal').find('.modal-body').text($(this).attr('data-confirm'));
        $('#dataConfirmOK').attr('href', href);
          $('#usu_pin').val('');
      $('#usu_pin2').val('');
         $("button[name=aceptas]").click(function(){
        $( "#myButton" ).click();
      $(".button").removeClass('loading');
        
    });
          $("button[name=cancel]").click(function(){
       
      $(".button").removeClass('loading');
      $('#usu_pin').val('');
      $('#usu_pin2').val('');
            $('.modal').remove();
$('.modal-backdrop').remove();
$('body').removeClass( "modal-open" );
        
    });

        $('#dataConfirmModal').modal({show:true});

        return false;
    });
});

function validarInput() {
  document.getElementById("aceptas").disabled = !document.getElementById("usu_pin2").value.length;
// valida texto de pin y lo coloca en el texto pin original
  var txtAltura = document.getElementById('usu_pin2');
txtAltura.addEventListener('keyup', () =>{
    var txtValor = txtAltura.value;
    document.getElementById('usu_pin').value = txtValor;
// valida texto de pin y lo coloca en el texto pin original
});

}
</script>
<script>
$(document).ready(function(){
  $("#myButton").click(function(){
    $("#myButton").addClass("loading");
  });

});
</script>


<script type="text/javascript"> 
$(function() {
 var p = <?php 
//OBTENGO LOS DATOS DE LAS USUARIOS CON PIN
//echo ObtenerNombreUsuarioPin(3);
echo '[';
    for ($i=0; $i<$numberOfRows; $i++){
        $mesaocupadita=mysql_fetch_assoc($datosmesasocupados);
   $mesaocupadita['usu_codigo'];
        $a = (($i!=0)?',':'') . json_encode($mesaocupadita['usu_codigo']);
        echo $a;
    }
    echo '];';

?>
//MUESTRO ID PARA MODAL CUANDO LA MESA ESTA OCUPADA
    $('#usu_codigo').change(function(){
               if( p.includes($('#usu_codigo').val())) {
            $('#myButtonmesamostrar').show();
              $('#myButton').hide();  
              //$('#usu_pin').val(this.checked ? 1 : 'puto');
               $('#usu_pin').val($('#usu_codigo').val());
        } else {
          $('#myButtonmesamostrar').hide();
           $('#myButton').show();  
            $('#usu_pin').val('');

        } 
    });
    //MUESTRO VALIDA PERSONAS
    $('#ord_personas').keyup(function(){
               if( p.includes($('#usu_codigo').val())) {
            $('#myButtonmesamostrar').show();
              $('#myButton').hide();  
              //$('#usu_pin').val(this.checked ? 1 : 'puto');
               $('#usu_pin').val($('#usu_codigo').val());
        } else {
          $('#myButtonmesamostrar').hide();
           $('#myButton').show();  
            $('#usu_pin').val('');

        } 
    });
        //MUESTRO VALIDA CLICK MIN Y PLUS
    $('#min').click(function(){
               if( p.includes($('#usu_codigo').val())) {
            $('#myButtonmesamostrar').show();
              $('#myButton').hide();  
              //$('#usu_pin').val(this.checked ? 1 : 'puto');
               $('#usu_pin').val($('#usu_codigo').val());
        } else {
          $('#myButtonmesamostrar').hide();
           $('#myButton').show();  
            $('#usu_pin').val('');

        } 
    });
    $('#plus').click(function(){
               if( p.includes($('#usu_codigo').val())) {
            $('#myButtonmesamostrar').show();
              $('#myButton').hide();  
              //$('#usu_pin').val(this.checked ? 1 : 'puto');
               $('#usu_pin').val($('#usu_codigo').val());
        } else {
          $('#myButtonmesamostrar').hide();
           $('#myButton').show();  
            $('#usu_pin').val('');

        } 
    });
//MUESTRO ID PARA MODAL CUANDO LA MESA ESTA OCUPADA
});
</script>
<!-- VALIDACION DE PIN -->
</div>
    <input type="hidden" name="ord_fecha" value="<?php  echo $hoy; ?>" />
        <input type="hidden" name="ord_hora" value="<?php  echo $hoyhora; ?>" />
    <input type="hidden" name="ord_estado" value="0" />
    <input type="hidden" name="mes_codigo" value="<?php echo $row_datosmesas['mes_codigo']; ?>" />
    <input type="hidden" name="usu_pin" id="usu_pin" value="" />
    <input type="hidden" name="MM_insert" id="MM_insert" value="form1" />
  </form>
  
</section></ert-new-sale></div><!-- end ngIf: !table.sale --></div></ert-tables-show><!-- end ngIf: TablesShowCtrl.currentTable() --></aside>
<?php
mysql_free_result($datosmesas);
?>
