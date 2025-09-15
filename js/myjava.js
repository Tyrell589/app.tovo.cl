$(function(){
	$('#nuevo-producto').on('click',function(){
		$('#formulario')[0].reset();
		$('#pro').val('Registro');
		$('#edi').hide();
		$('#reg').show();
		$('#registra-producto').modal({
			show:true,
			backdrop:'static'
		});
	});
	$('#bs-prods').on('keyup',function(){
		var dato = $('#bs-prods').val();
		var url = 'php/busca_productos.php';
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


$('#bs-prodsingredientes').on('keyup',function(){
		var dato = $('#bs-prodsingredientes').val();
		var url = 'php/busca_ingredientes.php';
		$.ajax({
		type:'POST',
		url:url,
		data:'dato='+dato,
		success: function(datos){
			$('#agrega-registrosingredientes').html(datos);
			$('#agrega-registrosingredientes').show();
		}
	});
		return false;
	});


$('#bs-prodsproductosmasvendidos').on('keyup',function(){

	//	$("#bs-prodscat option").attr("selected", false); 
		var dato = $('#bs-prodsproductosmasvendidos').val();
		var datos = $('#bs-prodscat').val();
    var desde = $('#bd-desde').val();
		var turnos = $('#turnos').val();
				var hasta = $('#bd-hasta').val();
		var url = 'php/busca_productosmasvendidos.php';
		$.ajax({
		type:'POST',
		url:url,
    data:'dato='+dato+'&desde='+desde+'&hasta='+hasta+'&turnos='+turnos+'&datos='+datos,
		success: function(datos){
			$('#agrega-registrosproductosmasvendidos').html(datos);
		//	$('#agrega-registrosproductosmasvendidos').show();

		   document.getElementById( 'ocultate' ).style.display = 'none';
		}
	});
		return false;
	});

//BUSCAR CATEGORIA DE PRODUCTOS PARA ONLINE 13/11/2025
	$('#bs-prodscatonline').on('change',function(){
	//	$('input[name="producto"]').val('');
		var datos = $('#bs-prodscatonline').val();
			//var dato = $('#bs-prodsproductosmasvendidos').val();
		//var desde = $('#bd-desde').val();
		//var turnos = $('#turnos').val();
		//		var hasta = $('#bd-hasta').val();
		var url = 'php/busca_categoriasparaonline.php';

		$.ajax({
		type:'POST',
		url:url,
		data:'datos='+datos,
		success: function(datos){

			$('#agrega-registrosparaonline').html(datos);
   $('#div-resultsiconosmodal').html(datos);
		   document.getElementById( 'ocultate' ).style.display = 'none';
	
		}
	});
	return false;
	});
//BUSCAR CATEGORIA DE PRODUCTOS PARA ONLINE 13/11/2025


//BUSCAR CATEGORIA DE PRODUCTOS PARA ONLINE 13/11/2025
   // Ejecutar al hacer clic en el enlace
$('#bs-prodscatonline2').on('click', function (e) {
    // No cancelamos el comportamiento, dejamos que el modal se abra
    var datos = $('#bs-prodscatonline').val();
    var url = 'php/busca_categoriasparaonline.php';

    $.ajax({
        type: 'POST',
        url: url,
        data: 'datos=' + datos,
        success: function (datos) {
            $('#agrega-registrosparaonline').html(datos);
            $('#div-resultsiconosmodal').html(datos);
            document.getElementById('ocultate').style.display = 'none';
        }
    });

    // ❌ NO usamos return false; así Bootstrap puede abrir el modal
    // ❌ NO usamos e.preventDefault();
});

//BUSCAR CATEGORIA DE PRODUCTOS PARA ONLINE 13/11/2025

//BUSCAR CATEGORIA DE PRODUCTOS 20/01/2022
	$('#bs-prodscat').on('change',function(){
	//	$('input[name="producto"]').val('');
		var datos = $('#bs-prodscat').val();
			var dato = $('#bs-prodsproductosmasvendidos').val();
		var desde = $('#bd-desde').val();
		var turnos = $('#turnos').val();
				var hasta = $('#bd-hasta').val();
		var url = 'php/busca_productosmasvendidos.php';

		$.ajax({
		type:'POST',
		url:url,
		data:'datos='+datos+'&desde='+desde+'&hasta='+hasta+'&turnos='+turnos+'&dato='+dato,
		success: function(datos){

			$('#agrega-registrosproductosmasvendidos').html(datos);

		   document.getElementById( 'ocultate' ).style.display = 'none';
	
		}
	});
	return false;
	});

		$('#turnos').on('change',function(){
		//$('input[name="producto"]').val('');
		var datos = $('#bs-prodscat').val();
			var dato = $('#bs-prodsproductosmasvendidos').val();
		var desde = $('#bd-desde').val();
		var turnos = $('#turnos').val();
				var hasta = $('#bd-hasta').val();
		var url = 'php/busca_productosmasvendidos.php';

		$.ajax({
		type:'POST',
		url:url,
		data:'datos='+datos+'&desde='+desde+'&hasta='+hasta+'&turnos='+turnos+'&dato='+dato,
		success: function(datos){

			$('#agrega-registrosproductosmasvendidos').html(datos);

		   document.getElementById( 'ocultate' ).style.display = 'none';
	
		}
	});
	return false;
	});

		$('#bd-desde').on('change',function(){
	//	$('input[name="producto"]').val('');
		var datos = $('#bs-prodscat').val();
			var dato = $('#bs-prodsproductosmasvendidos').val();
		var desde = $('#bd-desde').val();
		var turnos = $('#turnos').val();
				var hasta = $('#bd-hasta').val();
		var url = 'php/busca_productosmasvendidos.php';

		$.ajax({
		type:'POST',
		url:url,
		data:'datos='+datos+'&desde='+desde+'&hasta='+hasta+'&turnos='+turnos+'&dato='+dato,
		success: function(datos){

			$('#agrega-registrosproductosmasvendidos').html(datos);

		   document.getElementById( 'ocultate' ).style.display = 'none';
	
		}
	});
	return false;
	});

				$('#bd-hasta').on('change',function(){
	//	$('input[name="producto"]').val('');
		var datos = $('#bs-prodscat').val();
			var dato = $('#bs-prodsproductosmasvendidos').val();
		var desde = $('#bd-desde').val();
		var turnos = $('#turnos').val();
				var hasta = $('#bd-hasta').val();
		var url = 'php/busca_productosmasvendidos.php';

		$.ajax({
		type:'POST',
		url:url,
		data:'datos='+datos+'&desde='+desde+'&hasta='+hasta+'&turnos='+turnos+'&dato='+dato,
		success: function(datos){

			$('#agrega-registrosproductosmasvendidos').html(datos);

		   document.getElementById( 'ocultate' ).style.display = 'none';
	
		}
	});
	return false;
	});
//BUSCAR CATEGORIA DE PRODUCTOS 20/01/2022

$('#bs-prodsproductosmasvendidosbeb').on('keyup',function(){
		var dato = $('#bs-prodsproductosmasvendidosbeb').val();
    var desde = $('#bd-desde').val();
		var hasta = $('#bd-hasta').val();
		var url = 'php/busca_productosmasvendidosbeb.php';
		$.ajax({
		type:'POST',
		url:url,
    data:'dato='+dato+'&desde='+desde+'&hasta='+hasta,
		success: function(datos){
			$('#agrega-registrosproductosmasvendidosbeb').html(datos);
			$('#agrega-registrosproductosmasvendidos').hide();
			$('#agrega-registrosproductosmasvendidosbeb').show();
			
			//   document.getElementById( 'ocultate' ).style.display = 'none';
		}
	});
		return false;
	});





	$('#bs-prodss').on('keyup',function(){

		var dato = $('#bs-prodss').val();
		var url = 'php/busca_productos_bebida.php';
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


//BUSCAR PRODUCTOS ALL 19/04/2024
$('#bs-prodsproductosall').on('keyup',function(){

	//	$("#bs-prodscat option").attr("selected", false); 
		var dato = $('#bs-prodsproductosall').val();
		var categorias = $('#bs-prodscat').val();

		var url = 'php/busca_productosmasall.php';
		$.ajax({
		type:'POST',
		url:url,
    data:'dato='+dato+'&categorias='+categorias,
		success: function(datos){
			$('#ocultarProductos').html(datos);
		//	$('#agrega-registrosproductosmasvendidos').show();
    //$('#ocultarProductos').empty();
   // $( "#agrega-registrosproductosmasall" ).load(window.location.href + " #agrega-registrosproductosmasall" );
   $('#ocultarBotonProductos').empty();
   // $( "#mostrarBotonProductos" ).click();
    //$('#mostrarBotonProductos').load('php/verBotonesActDesac.php').html(datos);
   // $('#mostrarBotonProductos').html('<form method="post"><button class="button ng-isolate-scope " type="submit" name="update"  disabled id="divbtnproductoslistaoncheck" ><span class="icon icon-check"></span> <span>Activar Productos</span></button><button class="button ng-isolate-scope " type="submit" name="updateoff" disabled id="divbtnproductoslistaoffcheck" ><span class="icon icon-x"></span> <span>Desactivar Productos</span></button>');
   // $('#ocultarBotonProductos').empty();
	//	   document.getElementById( 'ocultarProductos' ).style.display = 'none';
		}
	});
		return false;
	});
//BUSCAR PRODUCTOS ALL BEBIDAS 19/04/2024
$('#bs-prodsproductosallbeb').on('keyup',function(){

	//	$("#bs-prodscat option").attr("selected", false); 
		var dato = $('#bs-prodsproductosallbeb').val();
		var categorias = $('#bs-prodscatbeb').val();

		var url = 'php/busca_productosmasallbeb.php';
		$.ajax({
		type:'POST',
		url:url,
    data:'dato='+dato+'&categorias='+categorias,
		success: function(datos){
			$('#ocultarProductos').html(datos);

   $('#ocultarBotonProductos').empty();

		}
	});
		return false;
	});
//BUSCAR PRODUCTOS ALL INGREDIENYTES 19/04/2024
$('#bs-prodsproductosalling').on('keyup',function(){

	//	$("#bs-prodscat option").attr("selected", false); 
		var dato = $('#bs-prodsproductosalling').val();
		var categorias = $('#bs-prodscating').val();

		var url = 'php/busca_ingredientesmasall.php';
		$.ajax({
		type:'POST',
		url:url,
    data:'dato='+dato+'&categorias='+categorias,
		success: function(datos){
			$('#ocultarProductos').html(datos);

   $('#ocultarBotonProductos').empty();
 
		}
	});
		return false;
	});
//BUSCAR PRODUCTOS ALL 19/04/2024




// CAMBIA AUTOATICAMENTE LOS DATOS
// $('#bs-prod').on('change', function(){
//     var dato = $('#bs-prod').val();
//     var desde = $('#bd-desde').val();
// 		var hasta = $('#bd-hasta').val();
//     var url = 'php/busca_producto.php';
//     $.ajax({
//     type:'POST',
//     url:url,
//     data:'dato='+dato+'&desde='+desde+'&hasta='+hasta,
//     success: function(datos){
//       $('#agrega-registros').html(datos);
//       document.getElementById( 'ocultate' ).style.display = 'none';
//     }
//   });
//   return false;
//   });
  
});

function verDetalle(codigo){
		$.ajax({
				type: 'POST',
				data: 'codigo='+codigo,
				url: 'php/verDetalle.php',
				 success: function(datos){
      $('#agrega-registros2').html(datos);
 //$('#agrega-registros3').empty();/hay error con el modal de pproductos
				}
			});
		return false;
}

function verDetalle4(codigo){
		$.ajax({

				type: 'POST',
				data: 'codigo='+codigo,
				url: 'php/verDetalle4.php',
				 success: function(datos){
      $('#agrega-registrosingredientes2').html(datos);
      	$('#agrega-registrosingredientes').hide();
      	$('input[name="ipr_cantidad"]').focus();
    
				}
			});
		return false;
}
function verDetalle5(codigo){
		$.ajax({

				type: 'POST',
				data: 'codigo='+codigo,
				url: 'php/verDetalle5.php',
				 success: function(datos){
      $('#agrega-registrosproductosmasvendidos2').html(datos);
      	$('#agrega-registrosproductosmasvendidos').hide();
      	$('input[name="producto"]').focus();
          	 document.getElementById( 'ocultate' ).style.display = 'none';
          	 		verDetalle6(codigo); 
				}
			});
		return false;


}

function verDetalle7(codigo){
		$.ajax({

				type: 'POST',
				data: 'codigo='+codigo,
				url: 'php/verDetalle7.php',
				 success: function(datos){
      $('#agrega-registrosproductosmasvendidosbeb2').html(datos);
      	$('#agrega-registrosproductosmasvendidosbeb').hide();
      	$('input[name="productobeb"]').focus();
          	 document.getElementById( 'ocultate' ).style.display = 'none';
          	 		verDetalle8(codigo); 
				}
			});
		return false;


}

function verDetalle6(codigo){

    var desde = $('#bd-desde').val();
		var hasta = $('#bd-hasta').val();
		$.ajax({
				type: 'POST',
			    data:'codigo='+codigo+'&desde='+desde+'&hasta='+hasta,
				url: 'php/verDetalle6.php',
				 success: function(datos){
      $('#agrega-registrosproductosmasvendidostabla').html(datos);
      	$('#agrega-registrosproductosmasvendidos').hide();
      	 document.getElementById( 'ocultate' ).style.display = 'none';
      	$('input[name="producto"]').focus();
      	        $('input[name="producto"]').val("");

				}
			});
		return false;
}
function verDetalle8(codigo){

    var desde = $('#bd-desde').val();
		var hasta = $('#bd-hasta').val();
		$.ajax({
				type: 'POST',
			    data:'codigo='+codigo+'&desde='+desde+'&hasta='+hasta,
				url: 'php/verDetalle8.php',
				 success: function(datos){
      $('#agrega-registrosproductosmasvendidostablabeb').html(datos);
      	$('#agrega-registrosproductosmasvendidosbeb').hide();
      	      	$('#agrega-registrosproductosmasvendidostabla').hide();
      	 document.getElementById( 'ocultate' ).style.display = 'none';
      	$('input[name="productobeb"]').focus();
        $('input[name="productobeb"]').val("");

				}

			});
		return false;

}



function verDetalle2(codigo){
		$.ajax({
				type: 'POST',
				data: 'codigo='+codigo,
				url: 'php/verDetalle2.php',
				 success: function(datos){
      $('#agrega-registros3').html(datos);
       // $('#agrega-registros2').empty(); //hay error con el modal de pproductos
				}
			});
		return false;
}
//EMPIEZA CODIGO DE RECEPCION DELIVERY ONLINE

function verDetallePedidosOnline(codigo){
	var ord_codigo = $( "input[name*='ord_codigo']" ).val();
		$.ajax({
				type: 'POST',
				data: 'codigo='+codigo+'&ord_codigo='+ord_codigo,
				url: 'php/verDetallePedidosOnline.php',
				 success: function(datos){
      $('#agrega-registros3').html(datos);
    $('#agrega-registros2').empty();
				}
			});
		return false;
}
function verDetallePedidosOnlinep(codigo){

	var ord_codigo = $( "input[name*='ord_codigo']" ).val();
		$.ajax({
				type: 'POST',
				data: 'codigo='+codigo+'&ord_codigo='+ord_codigo,
				url: 'php/verDetallePedidosOnlinep.php',
				 success: function(datos){
      $('#agrega-registros2').html(datos);
 $('#agrega-registros3').empty();
				}
			});
		return false;
}


function verDetalleEliminarDeliverMenu(codigo){
	   // var ord_codigo = $( "input[name*='ord_codigo']" ).val();
	    // var usu_codigo = $( "input[name*='usu_codigo']" ).val();
		$.ajax({
				type: 'POST',
				data: 'codigo='+codigo,
			//	data: 'codigo='+codigo+'&ord_codigo='+ord_codigo+'&usu_codigo='+usu_codigo,
				url: 'php/verDetalleEliminarDeliverMenu.php',
				 success: function(datos){
     $('#div-resultseliminarmenu').html(datos);
       $( "a[data-confirmdelete]" ).click();
    //$('#div_resultcarro').hide(); //oculto mediante id
				}
			});
		
		return false;

}


function verDetalleAceptaDeliverMenu(codigo){
	   // var ord_codigo = $( "input[name*='ord_codigo']" ).val();
	    // var usu_codigo = $( "input[name*='usu_codigo']" ).val();
		$.ajax({
				type: 'POST',
				data: 'codigo='+codigo,
			//	data: 'codigo='+codigo+'&ord_codigo='+ord_codigo+'&usu_codigo='+usu_codigo,
				url: 'php/verDetalleAceptaDeliverMenu.php',
				 success: function(datos){
     $('#div-resultsaceptarmenu').html(datos);
       $( "a[data-confirmacepta]" ).click();
    //$('#div_resultcarro').hide(); //oculto mediante id
				}
			});
		
		return false;

}


function verDetalleEliminarMostraMenu(codigo){
	   // var ord_codigo = $( "input[name*='ord_codigo']" ).val();
	    // var usu_codigo = $( "input[name*='usu_codigo']" ).val();
		$.ajax({
				type: 'POST',
				data: 'codigo='+codigo,
			//	data: 'codigo='+codigo+'&ord_codigo='+ord_codigo+'&usu_codigo='+usu_codigo,
				url: 'php/verDetalleEliminarMostraMenu.php',
				 success: function(datos){
     $('#div-resultseliminarmenu').html(datos);
       $( "a[data-confirmdelete]" ).click();
    //$('#div_resultcarro').hide(); //oculto mediante id
				}
			});
		
		return false;

}


function verDetalleAceptaMostraMenu(codigo){
	   // var ord_codigo = $( "input[name*='ord_codigo']" ).val();
	    // var usu_codigo = $( "input[name*='usu_codigo']" ).val();
		$.ajax({
				type: 'POST',
				data: 'codigo='+codigo,
			//	data: 'codigo='+codigo+'&ord_codigo='+ord_codigo+'&usu_codigo='+usu_codigo,
				url: 'php/verDetalleAceptaMostraMenu.php',
				 success: function(datos){
     $('#div-resultsaceptarmenu').html(datos);
       $( "a[data-confirmacepta]" ).click();
    //$('#div_resultcarro').hide(); //oculto mediante id
				}
			});
		
		return false;

}

//EMPIEZA CODIGO DE RECEPCION DELIVERY ONLINE
function verDetalleEditOrden(codigo){
	    var ord_codigo = $( "input[name*='ord_codigo']" ).val();
	     var usu_codigo = $( "input[name*='usu_codigo']" ).val();
		$.ajax({
				type: 'POST',
				data: 'codigo='+codigo+'&ord_codigo='+ord_codigo+'&usu_codigo='+usu_codigo,
				url: 'php/verDetalleEditOrden.php',
				 success: function(datos){
      $('#div-resultseditaorden').html(datos);
    $('#div_resultcarro').hide(); //oculto mediante id
     $("#myButtonedit").removeClass("loading");
				}
			});
		
		return false;

}
//CODIGO PARA MOSTRAR FAVORITOS
function verDetalleMostrarFav(codigo){
		$.ajax({

				type: 'POST',
				data: 'codigo='+codigo,
				url: 'php/verDetalleMostrarFav.php',
				 success: function(datos){
      $('#agrega-registros4').html(datos);
      //	$('#agrega-registrosingredientes').hide();
        $("#mantenermenu").addClass("open");
    
				}
			});

}
function verDetalleMostrarFavIcon(codigo){
		$.ajax({

				type: 'POST',
				data: 'codigo='+codigo,
				url: 'php/verDetalleMostrarFavIcon.php',
				 success: function(datos){
      $('#agrega-registros4').html(datos);
      //	$('#agrega-registrosingredientes').hide();
        $("#mantenermenu").addClass("open");
    
				}
			});

}
function verDetalleMostrarFavCod(codigo){
		$.ajax({

				type: 'POST',
				data: 'codigo='+codigo,
				url: 'php/verDetalleMostrarFavCod.php',
				 success: function(datos){
      $('#agrega-registros4').html(datos);
      //	$('#agrega-registrosingredientes').hide();
        $("#mantenermenu").addClass("open");
    
				}
			});

}
//TERMINA CODIGO DE FAVORITOS
//CODIGO PARA MOSTRAR ESTADOS DE PEDIDOS COCINA 26/02/2025
function verDetalleMostrarEstFin(codigo){
				$.ajax({

				type: 'POST',
				data: 'codigo='+codigo,
				url: 'php/verDetalleMostrarEstFin.php',
				 success: function(datos){
 //window.location.reload(true);
//location.assign("menu.php?view="+view+"");
				 	
      //$('#agrega-registros4').html(datos);
      //	$('#agrega-registrosingredientes').hide();
       $("#mantenermenu").addClass("open");
    
				}
			});

}
function verDetalleMostrarEstPrepa(codigo){
				$.ajax({

				type: 'POST',
				data: 'codigo='+codigo,
				url: 'php/verDetalleMostrarEstPrepa.php',
				 success: function(datos){
 //window.location.reload(true);
//location.assign("menu.php?view="+view+"");
				 	
      //$('#agrega-registros4').html(datos);
      //	$('#agrega-registrosingredientes').hide();
     $("#mantenermenu").addClass("open");
    
				}
			});

}
function verDetalleMostrarEstPend(codigo){
				$.ajax({

				type: 'POST',
				data: 'codigo='+codigo,
				url: 'php/verDetalleMostrarEstPend.php',
				 success: function(datos){
// window.location.reload(true);
//location.assign("menu.php?view="+view+"");
				 	
      //$('#agrega-registros4').html(datos);
      //	$('#agrega-registrosingredientes').hide();
       $("#mantenermenu").addClass("open");
    
				}
			});

}
//CODIGO PARA MOSTRAR ESTADOS DE PEDIDOS COCINA 26/02/2025
function verDetalleMostrarEstFinA(codigo){
				$.ajax({

				type: 'POST',
				data: 'codigo='+codigo,
				url: 'php/verDetalleMostrarEstFin.php',
				 success: function(datos){
 //window.location.reload(true);
//location.assign("menu.php?view="+view+"");
				//$('#nulo').hide(); 	
      //$('#agrega-registros4').html(datos);
      //	$('#agrega-registrosingredientes').hide();
       //$("#mantenermenu").addClass("open");
    
				}
			});

}
function verDetalleMostrarEstPrepaA(codigo){
				$.ajax({

				type: 'POST',
				data: 'codigo='+codigo,
				url: 'php/verDetalleMostrarEstPrepa.php',
				 success: function(datos){
 //window.location.reload(true);
//location.assign("menu.php?view="+view+"");
				 	//$('#nulo').hide(); 
      //$('#agrega-registros4').html(datos);
      //	$('#agrega-registrosingredientes').hide();
    // $("#mantenermenu").addClass("open");
    
				}
			});

}
function verDetalleMostrarEstPendA(codigo){
				$.ajax({

				type: 'POST',
				data: 'codigo='+codigo,
				url: 'php/verDetalleMostrarEstPend.php',
				 success: function(datos){
// window.location.reload(true);
//location.assign("menu.php?view="+view+"");
				 	//$('#nulo').hide(); 
      //$('#agrega-registros4').html(datos);
      //	$('#agrega-registrosingredientes').hide();
     //  $("#mantenermenu").addClass("open");
    
				}
			});

}

function verDetalleMostrarPantallaCompleta(codigo){
				$.ajax({

				type: 'POST',
				data: 'codigo='+codigo,
				url: 'php/verDetalleMostrarPantallaCompleta.php',
				 success: function(datos){
// window.location.reload(true);
//location.assign("menu.php?view="+view+"");
				 	
      //$('#agrega-registros4').html(datos);
      //	$('#agrega-registrosingredientes').hide();
       $("#mantenermenuconf").addClass("open");
    
				}
			});

}
//TERMINA CODIGO PARA MOSTRAR ESTADOS DE PEDIDOS COCINA 26/02/2025

function verDetalleEliminar(codigo){
	   // var ord_codigo = $( "input[name*='ord_codigo']" ).val();
	    // var usu_codigo = $( "input[name*='usu_codigo']" ).val();
		$.ajax({
				type: 'POST',
				data: 'codigo='+codigo,
			//	data: 'codigo='+codigo+'&ord_codigo='+ord_codigo+'&usu_codigo='+usu_codigo,
				url: 'php/verDetalleEliminar.php',
				 success: function(datos){
     $('#div-resultseliminar').html(datos);
       $( "a[data-confirmdelete]" ).click();
    //$('#div_resultcarro').hide(); //oculto mediante id
				}
			});
		
		return false;

}

function verDetalleEliminarp(codigo){
	   // var ord_codigo = $( "input[name*='ord_codigo']" ).val();
	    // var usu_codigo = $( "input[name*='usu_codigo']" ).val();
		$.ajax({
				type: 'POST',
				data: 'codigo='+codigo,
			//	data: 'codigo='+codigo+'&ord_codigo='+ord_codigo+'&usu_codigo='+usu_codigo,
				url: 'php/verDetalleEliminarp.php',
				 success: function(datos){
     $('#div-resultseliminarp').html(datos);
       $( "a[data-confirmdeletep]" ).click();
    //$('#div_resultcarro').hide(); //oculto mediante id
				}
			});
		
		return false;

}

//EMPIEZA AGREGAR INGREDIENTES PRODUCTOS

function verDetalleAgregarIngrediente(codigo){
	   // var ord_codigo = $( "input[name*='ord_codigo']" ).val();
	    // var usu_codigo = $( "input[name*='usu_codigo']" ).val();
		$.ajax({
				type: 'POST',
				data: 'codigo='+codigo,
			//	data: 'codigo='+codigo+'&ord_codigo='+ord_codigo+'&usu_codigo='+usu_codigo,
				url: 'php/verDetalleAgregarIngrediente.php',
				 success: function(datos){
     $('#div-resultsagregaringrediente').html(datos);
       $( "a[data-confirmdelete]" ).click();
    //$('#div_resultcarro').hide(); //oculto mediante id
				}
			});
		
		return false;

}

function verDetalleAgregarIngredientep(codigo){
	   // var ord_codigo = $( "input[name*='ord_codigo']" ).val();
	    // var usu_codigo = $( "input[name*='usu_codigo']" ).val();
		$.ajax({
				type: 'POST',
				data: 'codigo='+codigo,
			//	data: 'codigo='+codigo+'&ord_codigo='+ord_codigo+'&usu_codigo='+usu_codigo,
				url: 'php/verDetalleAgregarIngredientep.php',
				 success: function(datos){
     $('#div-resultsagregaringredientep').html(datos);
       $( "a[data-confirmdeletepadic]" ).click();
    //$('#div_resultcarro').hide(); //oculto mediante id
				}
			});
		
		return false;

}

 //TERMINA INGREDIENTES PRODUCTOS

//empiexza modal para delivery
function verDetalleClientes(codigo){
	   // var ord_codigo = $( "input[name*='ord_codigo']" ).val();
	    // var usu_codigo = $( "input[name*='usu_codigo']" ).val();
		$.ajax({
				type: 'POST',
				data: 'codigo='+codigo,
			//	data: 'codigo='+codigo+'&ord_codigo='+ord_codigo+'&usu_codigo='+usu_codigo,
				url: 'php/verDetalleClientes.php',
				 success: function(datos){
     $('#div-resultsclientes').html(datos);
       $( "a[data-confirmclientes]" ).click();
    //$('#div_resultcarro').hide(); //oculto mediante id
				}
			});
		
		return false;

}
//termina modal para delivery
function verDetalleEditOrdenMoverMesa(codigo){
	    var ord_codigo = $( "input[name*='ord_codigo']" ).val();
	   
		$.ajax({
				type: 'POST',
				data: 'codigo='+codigo+'&ord_codigo='+ord_codigo,
				url: 'php/verDetalleEditOrdenMoverMesa.php',
				 success: function(datos){
      $('#div-resultseditaordenmovermesa').html(datos);
    $('#div_resultcarro').hide(); //oculto mediante id
     $("#myButtonedit").removeClass("loading");
				}
			});
		
		return false;

}

//comienza validacion de separacion de mesas 12-01-2024
function verDetalleEditOrdenSepararMesa(codigo){
	    var ord_codigo = $( "input[name*='ord_codigo']" ).val();
	    var usu_codigo = $( "input[name*='usu_codigo']" ).val();
	   var mes_personas = $( "input[name*='mes_personas']" ).val();
		$.ajax({
				type: 'POST',
				data: 'codigo='+codigo+'&ord_codigo='+ord_codigo+'&usu_codigo='+usu_codigo+'&mes_personas='+mes_personas,
				url: 'php/verDetalleEditOrdenSepararMesa.php',
				 success: function(datos){
				 	    $('#div_resultcarro').hide(); //oculto mediante id
      $('#div-resultseditaordensepararmesa').html(datos);

     $("#myButtonedit").removeClass("loading");
				}
			});
		
		return false;

}
//termina validacion de separacion de mesas


function verDetalleImpresion(codigo){
	      // var ord_codigo = $( "input[name*='ord_codigo']" ).val();
	    // var usu_codigo = $( "input[name*='usu_codigo']" ).val();
		$.ajax({
				type: 'POST',
				data: 'codigo='+codigo,
			//	data: 'codigo='+codigo+'&ord_codigo='+ord_codigo+'&usu_codigo='+usu_codigo,
				url: 'php/verDetalleImpresion.php',
				 success: function(datos){
   //$('#div-resultseliminarp').html(datos);
     //$( "a[data-confirmdeletep]" ).click();
  //$('#div_resultcarro').hide(); //oculto mediante id
     window.location.reload(true);
				}
			});
		
		
		return false;

}
function verDetalleCocinakds(codigo){
	      // var ord_codigo = $( "input[name*='ord_codigo']" ).val();
	    // var usu_codigo = $( "input[name*='usu_codigo']" ).val();
		$.ajax({
				type: 'POST',
				data: 'codigo='+codigo,
			//	data: 'codigo='+codigo+'&ord_codigo='+ord_codigo+'&usu_codigo='+usu_codigo,
				url: 'php/verDetalleCocinakds.php',
				 success: function(datos){
   //$('#div-resultseliminarp').html(datos);
     //$( "a[data-confirmdeletep]" ).click();
  //$('#div_resultcarro').hide(); //oculto mediante id
     window.location.reload(true);
				}
			});
		
		
		return false;

}
function verDetalleCambiarVistaProductos(codigo){
	      // var ord_codigo = $( "input[name*='ord_codigo']" ).val();
	    // var usu_codigo = $( "input[name*='usu_codigo']" ).val();
		$.ajax({
				type: 'POST',
				data: 'codigo='+codigo,
			//	data: 'codigo='+codigo+'&ord_codigo='+ord_codigo+'&usu_codigo='+usu_codigo,
				url: 'php/verDetalleCambiarVistaProductos.php',
				 success: function(datos){
				 	     $('#div-resultslistarprod').html(datos);
   //$('#div-resultseliminarp').html(datos);
     //$( "a[data-confirmdeletep]" ).click();
  //$('#div_resultcarro').hide(); //oculto mediante id
				}
			});
		
		
		return false;

}
function verDetalleAddFavoritop(codigo){
	      // var ord_codigo = $( "input[name*='ord_codigo']" ).val();
	    // var usu_codigo = $( "input[name*='usu_codigo']" ).val();
		$.ajax({
				type: 'POST',
				data: 'codigo='+codigo,
			//	data: 'codigo='+codigo+'&ord_codigo='+ord_codigo+'&usu_codigo='+usu_codigo,
				url: 'php/verDetalleAddFavoritop.php',
				 success: function(datos){
				 	     $('#div-resultslistarfavp').html(datos);
   //$('#div-resultseliminarp').html(datos);
     //$( "a[data-confirmdeletep]" ).click();
  //$('#div_resultcarro').hide(); //oculto mediante id
				}
			});
		
		
		return false;

}
function verDetalleAddFavoritob(codigo){
	      // var ord_codigo = $( "input[name*='ord_codigo']" ).val();
	    // var usu_codigo = $( "input[name*='usu_codigo']" ).val();
		$.ajax({
				type: 'POST',
				data: 'codigo='+codigo,
			//	data: 'codigo='+codigo+'&ord_codigo='+ord_codigo+'&usu_codigo='+usu_codigo,
				url: 'php/verDetalleAddFavoritob.php',
				 success: function(datos){
				 	     $('#div-resultslistarfavb').html(datos);
   //$('#div-resultseliminarp').html(datos);
     //$( "a[data-confirmdeletep]" ).click();
  //$('#div_resultcarro').hide(); //oculto mediante id
				}
			});
		
		
		return false;

}
function verDetalleAllProd(codigo){
		$.ajax({

				type: 'POST',
				data: 'codigo='+codigo,
				url: 'php/verDetalleAllProd.php',
				 success: function(datos){
 window.location.reload(true);
//location.assign("menu.php?view="+view+"");
				 	
      //$('#agrega-registros4').html(datos);
      //	$('#agrega-registrosingredientes').hide();
       // $("#mantenermenu").addClass("open");
    
				}
			});

}

//ELIMINAR PIN DE USUARIOS 02/03/2025
function verDetalleEliminarpin(codigo){
	   // var ord_codigo = $( "input[name*='ord_codigo']" ).val();
	    // var usu_codigo = $( "input[name*='usu_codigo']" ).val();
		$.ajax({
				type: 'POST',
				data: 'codigo='+codigo,
			//	data: 'codigo='+codigo+'&ord_codigo='+ord_codigo+'&usu_codigo='+usu_codigo,
				url: 'php/verDetalleEliminarpin.php',
				 success: function(datos){
     $('#div-resultseliminarpin').html(datos);
       $( "a[data-confirmdelete]" ).click();
    //$('#div_resultcarro').hide(); //oculto mediante id
				}
			});
		
		return false;

}
function verDetalleCrearPin(codigo){
	   // var ord_codigo = $( "input[name*='ord_codigo']" ).val();
	    // var usu_codigo = $( "input[name*='usu_codigo']" ).val();
		$.ajax({
				type: 'POST',
				data: 'codigo='+codigo,
			//	data: 'codigo='+codigo+'&ord_codigo='+ord_codigo+'&usu_codigo='+usu_codigo,
				url: 'php/verDetalleCrearPin.php',
				 success: function(datos){
     $('#div-resultscrearpin').html(datos);
       $( "a[data-confirmdeletep]" ).click();
    //$('#div_resultcarro').hide(); //oculto mediante id
				}
			});
		
		return false;

}
//ELIMINAR PIN DE USUARIOS 02/03/2025

function agregaRegistro(){
	var url = 'php/agrega_producto.php';
	$.ajax({
		type:'POST',
		url:url,
		data:$('#formulario').serialize(),
		success: function(registro){
			if ($('#pro').val() == 'Registro'){
			$('#formulario')[0].reset();
			$('#mensaje').addClass('bien').html('Registro completado con exito').show(200).delay(2500).hide(200);
			$('#agrega-registros2').html(registro);
			return false;
			}else{
			$('#mensaje').addClass('bien').html('Edicion completada con exito').show(200).delay(2500).hide(200);
			$('#agrega-registros2').html(registro);
			return false;
			}
		}
	});
	return false;
}

function eliminarProducto(id){
	var url = 'php/elimina_producto.php';
	var pregunta = confirm('¿Esta seguro de eliminar este Producto?');
	if(pregunta==true){
		$.ajax({
		type:'POST',
		url:url,
		data:'id='+id,
		success: function(registro){
			$('#agrega-registros').html(registro);
			return false;
		}
	});
	return false;
	}else{
		return false;
	}
}

//para modal de productos
function verDetalleProdPlatos(codigo){

		$.ajax({
				type: 'POST',
				data: 'codigo='+codigo,
				url: 'php/busca_productos-modal.php',
				 success: function(datos){
      $('#div-resultspproductosmodal').html(datos);
   // $('#div_resultcarro').hide(); //oculto mediante id
     $("#grillaprod").removeClass("loading");

				}
			});
		
		return false;

}
function verDetalleProdBebidas(codigo){

		$.ajax({
				type: 'POST',
				data: 'codigo='+codigo,
				url: 'php/busca_productosbeb-modal.php',
				 success: function(datos){
      $('#div-resultspproductosmodal').html(datos);
   // $('#div_resultcarro').hide(); //oculto mediante id
    $("#grillaprod").removeClass("loading");

				}
			});
		
		return false;

}
//para modal de iconos
function verDetalleIconPlatos(codigo){

		$.ajax({
				type: 'POST',
				data: 'codigo='+codigo,
				url: 'php/busca_iconos-modal.php',
				 success: function(datos){
				 	$( "#columnaicon" ).remove();
      $('#div-resultsiconosmodal').html(datos);
  $("#colcodigo").val(codigo).val();

  $('#colcodigo').keyup();
    $("#icocodigo").val('').val();
   // $('#div_resultcarro').hide(); //oculto mediante id
     //$("#myButtonedit").removeClass("loading");

				}
			});
		
		return false;

}
//para modal de iconos ONLINE
function verDetalleIconOnline(codigo){

		$.ajax({
				type: 'POST',
				data: 'codigo='+codigo,
				url: 'php/busca_iconos-modal-online.php',
				 success: function(datos){
				 	$( "#columnaicon" ).remove();
      $('#div-resultsiconosmodal').html(datos);
  $("#colcodigo").val(codigo).val();

  $('#colcodigo').keyup();
    $("#icocodigo").val('').val();
   // $('#div_resultcarro').hide(); //oculto mediante id
     //$("#myButtonedit").removeClass("loading");

				}
			});
		
		return false;

}

function verDetalleCuponEst(codigo){
	      // var ord_codigo = $( "input[name*='ord_codigo']" ).val();
	    // var usu_codigo = $( "input[name*='usu_codigo']" ).val();
		$.ajax({
				type: 'POST',
				data: 'codigo='+codigo,
			//	data: 'codigo='+codigo+'&ord_codigo='+ord_codigo+'&usu_codigo='+usu_codigo,
				url: 'php/verDetalleCuponEst.php',
				 success: function(datos){
   //$('#div-resultseliminarp').html(datos);
     //$( "a[data-confirmdeletep]" ).click();
  //$('#div_resultcarro').hide(); //oculto mediante id
     window.location.reload(true);
				}
			});
		
		
		return false;

}

function verDetalleMPagoEst(codigo){
	      // var ord_codigo = $( "input[name*='ord_codigo']" ).val();
	    // var usu_codigo = $( "input[name*='usu_codigo']" ).val();
		$.ajax({
				type: 'POST',
				data: 'codigo='+codigo,
			//	data: 'codigo='+codigo+'&ord_codigo='+ord_codigo+'&usu_codigo='+usu_codigo,
				url: 'php/verDetalleMPagoEst.php',
				 success: function(datos){
   //$('#div-resultseliminarp').html(datos);
     //$( "a[data-confirmdeletep]" ).click();
  //$('#div_resultcarro').hide(); //oculto mediante id
     window.location.reload(true);
				}
			});
		
		
		return false;

}

function verDetalleMPagoEstMostra(codigo){
	      // var ord_codigo = $( "input[name*='ord_codigo']" ).val();
	    // var usu_codigo = $( "input[name*='usu_codigo']" ).val();
		$.ajax({
				type: 'POST',
				data: 'codigo='+codigo,
			//	data: 'codigo='+codigo+'&ord_codigo='+ord_codigo+'&usu_codigo='+usu_codigo,
				url: 'php/verDetalleMPagoEstMostra.php',
				 success: function(datos){
   //$('#div-resultseliminarp').html(datos);
     //$( "a[data-confirmdeletep]" ).click();
  //$('#div_resultcarro').hide(); //oculto mediante id
     window.location.reload(true);
				}
			});
		
		
		return false;

}

function editarProducto(id){
	$('#formulario')[0].reset();
	var url = '../php/edita_producto.php';
		$.ajax({
		type:'POST',
		url:url,
		data:'id='+id,
		success: function(valores){
				var datos = eval(valores);
				$('#reg').hide();
				$('#edi').show();
				$('#pro').val('Edicion');
				$('#id-prod').val(id);
				$('#nombre').val(datos[0]);
				$('#tipo').val(datos[1]);
				$('#precio-uni').val(datos[2]);
				$('#precio-dis').val(datos[3]);
				$('#registra-producto').modal({
					show:true,
					backdrop:'static'
				});
			return false;
		}
	});
	return false;
}

function reportePDF(){
	var desde = $('#bd-desde').val();
	var hasta = $('#bd-hasta').val();
	var turnos = $('#turnos').val();
	var usuario = $('#bs-prod').val();
	window.open('php/productos.php?desde='+desde+'&hasta='+hasta+'&usuario='+usuario+'&turnos='+turnos);
}


function reporteProductosmasvendidosPDF(){
	var desde = $('#bd-desde').val();
	var hasta = $('#bd-hasta').val();
		var turnos = $('#turnos').val();
		var producto = $('#bs-prodsproductosmasvendidos').val();
				var categorias = $('#bs-prodscat').val();
	window.open('php/productosvendidos.php?desde='+desde+'&hasta='+hasta+'&turnos='+turnos+'&categorias='+categorias+'&producto='+producto);
}
