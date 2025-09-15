<?php

if (isset($_POST['codigo'])){
include('../php/conexion.php');


$cod = $_POST['codigo'];
$_POST['opm_cantidad']=0;
$codigo = substr($cod,1,-1);
$session_id = $_POST['session_id'];
$resultado = mysql_query("SELECT * FROM plato INNER JOIN ordenproductomenu ON plato.pla_codigo=ordenproductomenu.pla_codigo  INNER JOIN variable WHERE plato.pla_menu=1 and ordenproductomenu.opm_codigo = '$codigo'  and ordenproductomenu.opm_session_id='$session_id'");


$row_datoscaja = mysql_query("SELECT  var_nombre,var_moneda,var_correodel,var_telefonodel,var_direcciondel,var_costoenviomenu,var_enviodomicilio,var_estadomenuonline,var_listarproductosmenuonline,var_horario,var_logomenuonline FROM variable where var_codigo=1");

                  // 17:16:18
$hoy = date("Y/m/d H:i:s"); 

if(mysql_num_rows($resultado)>0){
while($mostrar = mysql_fetch_array($resultado)){
    echo '<style>
    /* Hacer que el input se vea como texto y reducir su tamaño */
    .input {
border: none;
    background: none;
    outline: none;
    padding: 0;
    margin: 0;
    width: 90px;
    text-align: left;
    display: inline-block;
    box-shadow: 0 2px 11px #a1999900;
    color: #fff;
    font-weight: 700;
    font-family: inherit;
    font-size: 1em;
    cursor: pointer;
    }

    /* Alineamos el contenido del botón */
    .btn {
        display: flex;         /* Usamos flexbox para alinear los elementos dentro del botón */
        align-items: center;   /* Centra verticalmente los elementos dentro del botón */
        justify-content: center;
    }
    .modal {
    text-align: center!important;
}
</style>
<div class="product-select ng-star-inserted">
   <div class="modal">
      <div class="modal__content">
         <a class="back" onclick="verDetalle2Update(/cancel/)" id="cierrasup"><img src="imagenes/assets/img/icons/chevron-left--black.svg" alt="Atrás"></a>
         '.((isset($mostrar['pla_imagen']) && $mostrar['pla_imagen']!=NULL && Obtenerlistarproductosonline($row_datoscaja['var_listarproductosmenuonline'])==1)?('<img  class="image ng-star-inserted" src="imagenes/platos/'.$mostrar['pla_imagen'].'" alt="'.$mostrar['pla_nombre'].'"/>'):((isset($mostrar['ico_codigo']) && $mostrar['ico_codigo']!=NULL)?(''):(''))).'

         <div class="content">
       
               <div class="title">
                  <h3>'.$mostrar['pla_nombre'].'</h3>
                  <app-product-price>
                     <div class="product-price">
                        <div class="ng-star-inserted">
                           <!----><span>'.$mostrar['var_moneda'].'&nbsp;'.number_format($mostrar['pla_precio'], 2, ',', '.').'</span>
                        </div>
                        <!----><!----><!---->
                     </div>
                  </app-product-price>
               </div>
               <p class="description ng-star-inserted"> '.$mostrar['pla_descripcion'].' </p>
               <!---->
               <div class="adder"><a class="minus"  id="min">-</a><input onKeyUp="sumatetodo();"   name="opm_cantidad"  id="opm_cantidad"  value="'.$mostrar['opm_cantidad'].'" size="4"  max="99" min="1"  required type="number" class="ng-untouched ng-pristine ng-valid"><a class="plus" id="plus">+</a></div>
               <hr>
               <h4>Comentarios</h4>
               <textarea name="opm_descripcion" id="opm_descripcion" rows="2" maxlength="255" placeholder="Agrega comentarios" class="ng-untouched ng-pristine ng-valid">'.$mostrar['opm_descripcion'].'</textarea>
               <app-minimum-amount>
                  <!---->
               </app-minimum-amount>
               <!---->

     

               <div class="action addAddition ng-star-inserted">
          

    <button  class="btn" id="myButtonU" disabled>
     <span>Confirmar</span>
        <span>'.$mostrar['var_moneda'].'&nbsp;<input id="totalprecio"  readonly="readonly" name="opm_precio"  step="any" class="input price shy ng-pristine   ng-valid  ng-not-empty ng-valid-min ng-valid-max ng-valid-required  ng-touched  " max="999999999.99" min="0"  value="'.$mostrar['opm_precio'].'" required="" type="number"></span>
        
    </button>
</div>
               <!----><!---->
       
         </div>
      </div>
   </div>
</div>

<input type="hidden" name="nada_item" value="0">
<input name="preciazo"  id="preciazo" value="'.$mostrar['pla_precio'].'"  type="hidden">
<input type="hidden" name="beb_codigo" value="">
<input type="hidden" name="opm_codigo" value="'.$mostrar['opm_codigo'].'">
   <input type="hidden" name="pla_codigo" id="pla_codigo" value="'.$mostrar['pla_codigo'].'">
              <input type="hidden" name="MM_insert" value="form1">
';
}
}else{
  echo '';
}
echo '';
}
?>

        <script>
$(document).ready(function(){
  $("#myButtonU").click(function(){
    $("#myButtonU").addClass("loading");
  });

});
// Se cierra modales y despeja el overflow
 document.getElementById('cierrasup').addEventListener('click', function() {
            document.body.style.overflowY = "auto";
        });
// Se cierra modales y despeja el overflow

//VALIDAMOS QUE NO INGRESE NUMEROS MENORES DE 0 Y MAYORES A 999
 // Escuchar el evento 'input' en el campo de cantidad con id="opm_cantidad"
  document.getElementById("opm_cantidad").addEventListener("input", function() {
    var cantidad = this.value.trim(); // Obtiene el valor del input (cantidad) y elimina los espacios en blanco
    var boton = document.getElementById("myButtonU"); // Obtiene el botón

    // Validación para verificar si el valor contiene solo números enteros positivos
    var isPositiveInteger = /^[1-9][0-9]*$/.test(cantidad); // Expresión regular que valida solo números enteros positivos

    // Si la cantidad es vacía, igual a 0, mayor a 999, no es un número válido o es negativo, desactiva el botón
    if (cantidad === "" || cantidad === "0" || !isPositiveInteger || parseInt(cantidad) > 999) {
      boton.disabled = true; // Desactiva el botón
    } else {
      boton.disabled = false; // Activa el botón cuando la cantidad es válida
    }
  });
//VALIDAMOS QUE NO INGRESE NUMEROS MENORES DE 0 Y MAYORES A 999
</script>
<script type="text/javascript">



function sumatetodo(){


var opm_cantidad = document.getElementById("opm_cantidad");
var preciazo = document.getElementById("preciazo");

totalprecio =   parseFloat(opm_cantidad.value) * parseFloat(preciazo.value);
div= parseFloat(totalprecio).toFixed(2);
var div = document.getElementById("totalprecio").setAttribute('value', parseFloat(totalprecio).toFixed(2));



}



$(document).ready(function(){
    $('#min').click(function(){
        //Solo si el valor del campo es diferente de 0
        if ($('#opm_cantidad').val() != 1)
            //Decrementamos su valor
            $('#opm_cantidad').val(parseInt($('#opm_cantidad').val()) - 1);
          
    var boton = document.getElementById("myButtonU"); // Obtiene el botón


totalprecio =   parseFloat(opm_cantidad.value) * parseFloat(preciazo.value);
div= parseFloat(totalprecio).toFixed(2);
var div = document.getElementById("totalprecio").setAttribute('value', parseFloat(totalprecio).toFixed(2));
     boton.disabled = false; // Activa el botón cuando la cantidad es entre 1 y 999 (excluyendo 0)
 $("#myButtonU").removeClass("loading");
    });

    $('#plus').click(function(){
        //Aumentamos el valor del campo
        $('#opm_cantidad').val(parseInt($('#opm_cantidad').val()) + 1);


    var boton = document.getElementById("myButtonU"); // Obtiene el botón


totalprecio =   parseFloat(opm_cantidad.value) * parseFloat(preciazo.value);
div= parseFloat(totalprecio).toFixed(2);
var div = document.getElementById("totalprecio").setAttribute('value', parseFloat(totalprecio).toFixed(2));

     boton.disabled = false; // Activa el botón cuando la cantidad es entre 1 y 999 (excluyendo 0)
 $("#myButtonU").removeClass("loading");


    });

// Escuchar cambios en el textarea para activar o desactivar el botón
    $('#opm_descripcion').on('input', function() {
        var boton = document.getElementById("myButtonU");
        var descripcion = $('#opm_descripcion').val().trim();

        if (descripcion.length > 0) {
            boton.disabled = false;  // Activa el botón si hay texto en el textarea
        } else {
            boton.disabled = true;   // Desactiva el botón si el textarea está vacío
        }
    });


    $('#enviar').click(function(){    

        var quantity = $('#opm_cantidad').val();        
        var dataString = 'opm_cantidad='+quantity;

        $.ajax({
            type: "POST",
            url: "quantity.php",
            data: dataString,
            success: function(data) {
                $('#result').fadeIn(1000).html(data);
            }
        });
    });    
});
</script>
<script type="text/javascript">
// jQuery
$(document).ready(function(){ 
   $('#alternar-respuesta-ej2').on('click',function(){
      $('#respuesta-ej2').toggle();
   });
});
</script>