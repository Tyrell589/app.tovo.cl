 <!--    <meta name="theme-color" content="#EE6604"> -->
    <meta content="TuRestobar" name="application-name">
    <meta name="theme-color" content="#005dab"><!-- Windows Phone --><meta name="msapplication-navbutton-color" content="#005dab">
     <meta content="width=device-width,minimum-scale=1,maximum-scale=1" name="viewport">
    <link href="imagenes/favicon.ico" rel="shortcut icon" type="image/x-icon">
    <meta name="description" content="Sistema de Getión de Restaurantes" />
<meta name="keywords" content="Sistema de gestion de restaurantes, plan, software, peru, Perú"/>
<meta name="author" content="TuRestobar" />
<script type="text/javascript" src="js/jquery-1.4.2.min.js"></script>
<link rel="stylesheet" type="text/css" href="fonts/linecons.css">
<link rel="stylesheet" type="text/css" href="css/font-awesome.css">
<link href="assets/icon-fonts/styles.css" rel="stylesheet">

<script type="text/javascript">
$(document).ready(function() {
   $('#div-btn1').click(function(){
      $.ajax({
	    type: "POST",
	    url: "registrar-usuario.php",
	    success: function(a) {
                $('#div-results').html(a);
	    }
       });
   });
});

$(document).ready(function() {
   $('#div-btn2').click(function(){
      $.ajax({
      type: "POST",
      url: "registrar-cupones.php",
      success: function(a) {
                $('#div-results2').html(a);
      }
       });
   });
});


$(document).ready(function() {
   $('#div-btnroles').click(function(){
      $.ajax({
	    type: "POST",
	    url: "registrar-roles.php",
	    success: function(a) {
                $('#div-resultsroles').html(a);
	    }
       });
   });
});



$(document).ready(function() {
   $('#div-btncategorias').click(function(){
      $.ajax({
	    type: "POST",
	    url: "registrar-categorias.php",
	    success: function(a) {
                $('#div-resultscategorias').html(a);
	    }
       });
   });
});


$(document).ready(function() {
   $('#div-btncategoriasbebidas').click(function(){
      $.ajax({
	    type: "POST",
	    url: "registrar-categoriasbebidas.php",
	    success: function(a) {
                $('#div-resultscategoriasbebidas').html(a);
	    }
       });
   });
});


$(document).ready(function() {
   $('#div-btnmesas').click(function(){
      $.ajax({
	    type: "POST",
	    url: "registrar-mesas.php",
	    success: function(a) {
                $('#div-resultsmesas').html(a);
	    }
       });
   });
});

$(document).ready(function() {
   $('#div-btnplatos').click(function(){
      $.ajax({
      type: "POST",
      url: "registrar-platos.php",
      success: function(a) {
                $('#div-resultsplatos').html(a);
      }
       });
   });
});

$(document).ready(function() {
   $('#div-btnbebidas').click(function(){
      $.ajax({
      type: "POST",
      url: "registrar-bebidas.php",
      success: function(a) {
                $('#div-resultsbebidas').html(a);
      }
       });
   });
});

$(document).ready(function() {
   $('#div-btnclientes').click(function(){
      $.ajax({
      type: "POST",
      url: "registrar-clientes.php",
      success: function(a) {
                $('#div-resultsclientes').html(a);
      }
       });
   });
});

// QUERY PARA DELIVERY CLIENTES
$(document).ready(function() {
   $('#div-btndelivery').click(function(){
      $.ajax({
      type: "POST",
      url: "registrar-delivery.php",
      success: function(a) {
                $('#div-resultsdelivery').html(a);
                 $("#div-btndelivery").removeClass("loading");
      }
       });
   });
});
// FIN QUERY PARA DELIVERY CLIENTES
// QUERY PARA DELIVERY MOSTRAR CUANDO SE TIENE SELECCIONADO UN  PEDIDO
$(document).ready(function() {
   $('#div-btndeliveryMostrar').click(function(){
      $.ajax({
      type: "POST",
      url: "registrar-delivery.php",
      success: function(a) {
            document.getElementById( 'ocultaventanaventas' ).style.display = 'none';
                        $('#ocultaventanaventas').hide(); //oculto mediante id
                      document.getElementById('ocultaventanaventas').innerHTML = '';
                $('#div-resultsdeliveryMostrar').html(a);
                $('tr').removeClass('active');
                $("#div-btndeliveryMostrar").removeClass("loading");

      }
       });
   });
});
// QUERY PARA DELIVERY MOSTRAR CUANDO SE TIENE SELECCIONADO UN  PEDIDO


//
// QUERY PARA MOSTRADOR CLIENTES
$(document).ready(function() {
   $('#div-btnmostrador').click(function(){
      $.ajax({
      type: "POST",
      url: "registrar-mostrador.php",
      success: function(a) {
                $('#div-resultsmostrador').html(a);
                 $("#div-btnmostrador").removeClass("loading");
      }
       });
   });
});
// FIN QUERY PARA MOSTRADOR CLIENTES
// QUERY PARA MOSTRADOR MOSTRAR CUANDO SE TIENE SELECCIONADO UN  PEDIDO
$(document).ready(function() {
   $('#div-btnmostradorMostrar').click(function(){
      $.ajax({
      type: "POST",
      url: "registrar-mostrador.php",
      success: function(a) {
            document.getElementById( 'ocultaventanaventas' ).style.display = 'none';
                        $('#ocultaventanaventas').hide(); //oculto mediante id
                      document.getElementById('ocultaventanaventas').innerHTML = '';
                $('#div-resultsmostradorMostrar').html(a);
                $('tr').removeClass('active');
                $("#div-btnmostradorMostrar").removeClass("loading");

      }
       });
   });
});
// QUERY PARA MOSTRADOR MOSTRAR CUANDO SE TIENE SELECCIONADO UN  PEDIDO


$(document).ready(function() {
   $('#div-btnmovimientos').click(function(){
      $.ajax({
      type: "POST",
      url: "registrar-movimiento.php",
      success: function(a) {
                $('#div-resultsmovimientos').html(a);
      }
       });
   });
});

$(document).ready(function() {
   $('#div-btnarqueos').click(function(){
      $.ajax({
      type: "POST",
      url: "registrar-arqueo.php",
      success: function(a) {
                $('#div-resultsarqueos').html(a);
      }
       });
   });
});

$(document).ready(function() {
   $('#div-btncategoriaingredientes').click(function(){
  //  var myButton2 = document.getElementById("div-btncategoriaingredientes"); esto es para desactivar boton
//myButton2.disabled = true;

      $.ajax({
      type: "POST",
      url: "registrar-categoriaingredientes.php",
      success: function(a) {
                $('#div-resultscategoriaingredientes').html(a);
      }
       });
   });
});

$(document).ready(function() {
   $('#div-btningredientes').click(function(){
  //  var myButton2 = document.getElementById("div-btncategoriaingredientes"); esto es para desactivar boton
//myButton2.disabled = true;

      $.ajax({
      type: "POST",
      url: "registrar-ingredientes.php",
      success: function(a) {
                $('#div-resultsingredientes').html(a);
      }
       });
   });
});
$(document).ready(function() {
   $('#div-btnproductoslista').click(function(){
  //  var myButton2 = document.getElementById("div-btncategoriaingredientes"); esto es para desactivar boton
//myButton2.disabled = true;

      $.ajax({
      type: "POST",
      url: "registrar-productoslista.php",
      success: function(a) {
                $('#div-resultsproductoslista').html(a);
      }
       });
   });
});

$(document).ready(function() {
   $('#div-btnproductoslistabebidas').click(function(){
  //  var myButton2 = document.getElementById("div-btncategoriaingredientes"); esto es para desactivar boton
//myButton2.disabled = true;

      $.ajax({
      type: "POST",
      url: "registrar-productoslistabebidas.php",
      success: function(a) {
                $('#div-resultsproductoslistabebidas').html(a);
      }
       });
   });
});

$(document).ready(function() {
   $('#div-btnsalon').click(function(){
  //  var myButton2 = document.getElementById("div-btncategoriaingredientes"); esto es para desactivar boton
//myButton2.disabled = true;

      $.ajax({
      type: "POST",
      url: "registrar-salon.php",
      success: function(a) {
                $('#div-resultssalon').html(a);
      }
       });
   });
});

$(document).ready(function() {
   $('#div-btnmediospago').click(function(){
  //  var myButton2 = document.getElementById("div-btncategoriaingredientes"); esto es para desactivar boton
//myButton2.disabled = true;

      $.ajax({
      type: "POST",
      url: "registrar-medios-pago.php",
      success: function(a) {
                $('#div-resultmediospago').html(a);
      }
       });
   });
});

$(document).ready(function() {
   $('#div-btncocinas').click(function(){
  //  var myButton2 = document.getElementById("div-btncategoriaingredientes"); esto es para desactivar boton
//myButton2.disabled = true;

      $.ajax({
      type: "POST",
      url: "registrar-cocinas.php",
      success: function(a) {
                $('#div-resultcocinas').html(a);
      }
       });
   });
});

$(document).ready(function() {
   $('#div-btnimpresoras').click(function(){
  //  var myButton2 = document.getElementById("div-btncategoriaingredientes"); esto es para desactivar boton
//myButton2.disabled = true;

      $.ajax({
      type: "POST",
      url: "registrar-impresoras.php",
      success: function(a) {
                $('#div-resultimpresoras').html(a);
      }
       });
   });
});

$(document).ready(function() {
   $('#div-btnturno').click(function(){
  //  var myButton2 = document.getElementById("div-btncategoriaingredientes"); esto es para desactivar boton
//myButton2.disabled = true;

      $.ajax({
      type: "POST",
      url: "registrar-turno.php",
      success: function(a) {
                $('#div-resultturno').html(a);
      }
       });
   });
});
</script>

