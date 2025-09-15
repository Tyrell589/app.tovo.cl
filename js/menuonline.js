function verDetalle(codigo){
		$.ajax({
				type: 'POST',
				data: 'codigo='+codigo,
				url: 'menuonline/verDetalle.php',
				 success: function(datos){
      $('#vista-productos').html(datos);
  $( "#parrafodel" ).remove();
				}
			});
		return false;
}
function verDetalle2(codigo){
		$.ajax({
				type: 'POST',
				data: 'codigo='+codigo,
				url: 'menuonline/verDetalle2.php',
				 success: function(datos){
      $('#vista-productos').html(datos);
  $( "#parrafodel" ).remove();
				}
			});
		return false;
}
function verDetalleEliminar(codigo){
	   // var ord_codigo = $( "input[name*='ord_codigo']" ).val();
	  //  var view = $( "input[name*='view']" ).val();
	  	   var session_id = $( "input[name*='opm_session_id']" ).val();
		$.ajax({
				type: 'POST',
				data: 'codigo='+codigo+'&session_id='+session_id,
			//	data: 'codigo='+codigo+'&ord_codigo='+ord_codigo+'&usu_codigo='+usu_codigo,
				url: 'menuonline/verDetalleEliminar.php',
				 success: function(datos){
    // $('#vista-productosElimina').html(datos);
    //$('#div_resultcarro').hide(); //oculto mediante id
 window.location.reload(true);
//location.assign("menu.php?view="+view+"");
				}
			});
		
		return false;

}
	$('#bs-prods').on('keyup',function(){
		var dato = $('#bs-prods').val();
		var url = 'menuonline/busca_productos.php';
		$.ajax({
		type:'POST',
		url:url,
		data:'dato='+dato,
		success: function(datos){
			$('#agrega-registros').html(datos);
		}
	});
	return false;
	});

	$('#bs-prodscat').on('change',function(){
		var dato = $('#bs-prodscat').val();
		var url = 'menuonline/busca_productoscategorias.php';
		$.ajax({
		type:'POST',
		url:url,
		data:'dato='+dato,
		success: function(datos){
			$('#agrega-registros').html(datos);
		}
	});
	return false;
	});

	$('#bs-prodscatcards').on('change',function(){
		var dato = $('#bs-prodscatcards').val();
		var url = 'menuonline/busca_productoscards.php';
		$.ajax({
		type:'POST',
		url:url,
		data:'dato='+dato,
		success: function(datos){
			$('#agrega-registros').html(datos);
		}
	});
	return false;
	});

	$('#bs-prodscards').on('click',function(){
		var dato = $('#bs-prodscards').val();
		var url = 'menuonline/busca_productoscards.php';
		$.ajax({
		type:'POST',
		url:url,
		data:'dato='+dato,
		success: function(datos){
			$('#agrega-registros').html(datos);
			$("#bs-prodscards").addClass("selected");
			$("#bs-prodslist").removeClass("selected");
		}
	});
	return false;
	});

	$('#bs-prodscardssearch').on('keyup',function(){
		var dato = $('#bs-prodscardssearch').val();
		var url = 'menuonline/busca_productoscardssearch.php';
		$.ajax({
		type:'POST',
		url:url,
		data:'dato='+dato,
		success: function(datos){
			$('#agrega-registros').html(datos);
		}
	});
	return false;
	});


	$('#bs-prodslist').on('click',function(){
		var dato = $('#bs-prodslist').val();
		var url = 'menuonline/busca_productoscategorias.php';
		$.ajax({
		type:'POST',
		url:url,
		data:'dato='+dato,
		success: function(datos){
			$('#agrega-registros').html(datos);
			$("#bs-prodslist").addClass("selected");
				$("#bs-prodscards").removeClass("selected");
			//	$('#bs-prodscardssearch').attr('id','bs-prods');
		}
	});
	return false;
	});

///JS DE CARTA ONLINE QR
	$('#bs-prodsqr').on('keyup',function(){
		var dato = $('#bs-prodsqr').val();
		var url = 'menuonline/busca_productosqr.php';
		$.ajax({
		type:'POST',
		url:url,
		data:'dato='+dato,
		success: function(datos){
			$('#agrega-registros').html(datos);
		}
	});
	return false;
	});

	$('#bs-prodscatqr').on('change',function(){
		var dato = $('#bs-prodscatqr').val();
		var url = 'menuonline/busca_productoscategoriasqr.php';
		$.ajax({
		type:'POST',
		url:url,
		data:'dato='+dato,
		success: function(datos){
			$('#agrega-registros').html(datos);
		}
	});
	return false;
	});

	$('#bs-prodscatcardsqr').on('change',function(){
		var dato = $('#bs-prodscatcardsqr').val();
		var url = 'menuonline/busca_productoscardsqr.php';
		$.ajax({
		type:'POST',
		url:url,
		data:'dato='+dato,
		success: function(datos){
			$('#agrega-registros').html(datos);
		}
	});
	return false;
	});

	$('#bs-prodscardsqr').on('click',function(){
		var dato = $('#bs-prodscardsqr').val();
		var url = 'menuonline/busca_productoscardsqr.php';
		$.ajax({
		type:'POST',
		url:url,
		data:'dato='+dato,
		success: function(datos){
			$('#agrega-registros').html(datos);
			$("#bs-prodscardsqr").addClass("selected");
			$("#bs-prodslistqr").removeClass("selected");
		}
	});
	return false;
	});

	$('#bs-prodscardssearchqr').on('keyup',function(){
		var dato = $('#bs-prodscardssearchqr').val();
		var url = 'menuonline/busca_productoscardssearchqr.php';
		$.ajax({
		type:'POST',
		url:url,
		data:'dato='+dato,
		success: function(datos){
			$('#agrega-registros').html(datos);
		}
	});
	return false;
	});


	$('#bs-prodslistqr').on('click',function(){
		var dato = $('#bs-prodslistqr').val();
		var url = 'menuonline/busca_productoscategoriasqr.php';
		$.ajax({
		type:'POST',
		url:url,
		data:'dato='+dato,
		success: function(datos){
			$('#agrega-registros').html(datos);
			$("#bs-prodslistqr").addClass("selected");
				$("#bs-prodscardsqr").removeClass("selected");
			//	$('#bs-prodscardssearch').attr('id','bs-prods');
		}
	});
	return false;
	});


///TERMINA JS DE CARTA ONLINE QR



$(document).ready(function() {
   $('#div-btnregitrardelivery').click(function(){
  $('#vista-productos').remove();
 $('<button class="btn" id="myButton" type="submit"  data-loading-text="Cargando..."  autocomplete="on">Confirmar</button>').appendTo('.navigation').prop( "disabled", true );
$('.btn--close').hide();
  $(".btn--outline").removeClass("ng-hide");
  $( "#div-btnregitrardelivery" ).remove();
      $.ajax({
      type: "POST",
      url: "registrar-delivery-online.php",
      success: function(a) {
                $('#agrega-registros-cliente').html(a);

      }
       });
   });
});

$(document).ready(function() {
   $('#div-volver').click(function(){

    window.location.reload(true);
   });
});
$(document).ready(function() {
   $('#div-volverpedir').click(function(){

 location.href = 'menu.php';
   });
});

//REGISTRAR DELIVERY ONLINE - VALIDACIONES FORM

function form2(){
    // Campos de texto
    if($("#cli_nombre").val() == ""){
        alert("El campo Nombre no puede estar vacío.");
        $("#cli_nombre").focus();       // Esta función coloca el foco de escritura del usuario en el campo Nombre directamente.
        return false;
    }
    if($("#cli_email").val() == ""){
        alert("El campo email no puede estar vacío.");
        $("#cli_email").focus();
        return false;
    }
    if($("#cli_telefono").val() == ""){
        alert("El campo Telefono no puede estar vacío.");
        $("#cli_telefono").focus();
        return false;
    }
  if($("#cli_direccion").val() == ""){
        alert("El campo Dirección no puede estar vacío.");
        $("#cli_direccion").focus();
        return false;
    }
    // Checkbox
    return true; // Si todo está correcto
}


function changeColor(newColor) {
  // var elem = document.getElementById('para');
  // elem.style.color = newColor;
 document.getElementById("para").classList.add("selected");
  document.getElementById("para1").classList.remove("selected");

   $("#mostrador").val("0");
     document.getElementById( 'mostr' ).style.display = 'none';
          document.getElementById( 'deli' ).style.display = 'block';
          	$('#shippingCost').show();
          	 	$('#costoconenv').show();
          	 	$('#costosinenv').hide();
          	 	 document.getElementById("cli_direccion").disabled = false;
          	 	 			    document.getElementById( 'dire' ).style.display = 'block';
     // $("#delivery").val("1");
     //   $("#deliverymenuonline").val("1");
      //   $("#estadodelivery").val("5");
     //      $("#mostradormenuonline").val("0");
    //     $("#estadomostrador").val("0");
}
function changeColor1(newColor) {
 //  var elem = document.getElementById('para1');
//   elem.style.color = newColor;
 document.getElementById("para1").classList.add("selected");
  document.getElementById("para").classList.remove("selected");
  // $( "#delivery" ).remove();
    $("#mostrador").val("1");
         document.getElementById( 'deli' ).style.display = 'none';
              document.getElementById( 'mostr' ).style.display = 'block';
                    	$('#shippingCost').hide();
                    		$('#costoconenv').hide();
                    			$('#costosinenv').show();
                  
                    			 document.getElementById("cli_direccion").disabled = true;
                    			    document.getElementById( 'dire' ).style.display = 'none';

                    			// document.getElementById("myButton").disabled = false;
 //     $("#delivery").val("0");
 //     $("#deliverymenuonline").val("0");
  //         $("#estadodelivery").val("0");
  //              $("#mostradormenuonline").val("1");
   //      $("#estadomostrador").val("5");
}
