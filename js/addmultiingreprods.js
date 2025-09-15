$(document).ready(function(){
 ////////////////***********CODIGO CREADO POR JESUS GARCIA. jgarcia.88@hotmail.com************/////////////
 // load_product();

  load_cart_dataadic();

  // function load_product()
  // {

  //   $.ajax({

  //     url:"fetch_item.php",
  //     method:"POST",
  //     success:function(data)
  //     {
  //       $('#display_item').html(data);
  //     }
  //   });
  // }
//CARGO EL CARRITO DE PRODUCTOS POR AJAX/////
  function load_cart_dataadic()
  {
       var ord_codigo = $( "input[name*='ord_codigo']" ).val();
       var usu_codigo = $( "input[name*='usu_codigo']" ).val();
       var mes_codigo = $( "input[name*='mes_codigo']" ).val();
    $.ajax({
        data: 'ord_codigo='+ord_codigo+'&usu_codigo='+usu_codigo+'&mes_codigo='+mes_codigo,
      url:"fetch_cartadic.php",
      method:"POST",
      dataType:"json",
      success:function(data)
      {
        $('#cart_detailsadic').html(data.cart_detailsadic);
  //   $('.total_price').text(data.total_price);
     //   $('.badge').text(data.total_item);
      }
    });
  }

  $('#cart-popoveradic').popover({
    html : true,
        container: 'body',
        content:function(){
          return $('#popover_content_wrapperadic').html();
        }
  });


//EMPEZAMOS A VALIDAR SI ES DE TIPO BEBIDA
 $(document).on('click', '.add_to_cartadic', function(){
$('#agregaregistrosingredientes').hide();
$('input[name="ingredientes"]').focus();
$('input[name="ingredientes"]').val("");
    var ingre_id = $(this).attr("id");
    var ingre_name = $('#nameadic'+ingre_id+'').val();
    var ingre_quantity = $('#quantityadic'+ingre_id).val();
    var ingre_costo = $('#costoadic'+ingre_id+'').val();
        var orp_codigoadic = $('#orp_codigoadic'+ingre_id+'').val();
    var action = "add";
    if(ingre_quantity > 0)
    {
      $.ajax({
        url:"actionadic.php",
        method:"POST",
        data:{ingre_id:ingre_id, ingre_name:ingre_name, ingre_quantity:ingre_quantity, ingre_costo:ingre_costo, orp_codigoadic:orp_codigoadic, action:action},
        success:function(data)
        {

          load_cart_dataadic();
        //  alert("Item has been Added into Cart");
        //  $('#agregaregistrosingredientes').html('');
        }
      });
    }
    else
    {
      alert("Upss, hubo un error en el sistema. Cancele y vuela a agregar los ingredientes.");
    }
  });
  //decrece
    $(document).on('click', '.decrece_to_cartadic', function(){
      $('#agregaregistrosingredientes').hide();
$('input[name="ingredientes"]').focus();
$('input[name="ingredientes"]').val("");
      var ingre_id = $(this).attr("id");
    var ingre_name = $('#nameadic'+ingre_id+'').val();
    var ingre_quantity = $('#quantityadic'+ingre_id).val();
    var ingre_costo = $('#costoadic'+ingre_id+'').val();
var orp_codigoadic = $('#orp_codigoadic'+ingre_id+'').val();
    var action = "decrece";
           if ($('#adi_cantidad'+ingre_id+'').val() > 1)  {
    if(ingre_quantity > 0)
    {
      $.ajax({
        url:"action-decreceadic.php",
        method:"POST",
        data:{ingre_id:ingre_id, ingre_name:ingre_name, ingre_quantity:ingre_quantity, ingre_costo:ingre_costo, orp_codigoadic:orp_codigoadic, action:action},
       success:function(data)
        {
          load_cart_dataadic();
        //  alert("Item has been Added into Cart");
        }
      });
    }
    else
    {
      alert("Upss, hubo un error en el sistema. Cancele y vuela a agregar los ingredientes.");
   
}
}   else {

  
      
}

  });

$(document).on('click', '.deleteadic', function(){
    var ingre_id = $(this).attr("id");
    var ingre_name = $('#nameadic'+ingre_id+'').val();
    var action = 'remove';
    //if(confirm("Are you sure you want to remove this product?"))
    //{
      $.ajax({
        url:"actionadic.php",
        method:"POST",
        data:{ingre_id:ingre_id, ingre_name:ingre_name, action:action},
        success:function()
        {
          load_cart_dataadic();
          $('#cart-popoveradic').popover('hide');
          //alert("Item has been removed from Cart");
          $('input[name="ingredientes"]').focus();
$('input[name="ingredientes"]').val("");
        }
      })
  //  }
  //  else
   // {
   //   return false;
 //   }
  });


  $(document).on('click', '#clear_cartadic', function(){
    var action = 'empty';
    $.ajax({
      url:"actionadic.php",
      method:"POST",
      data:{action:action},
      success:function()
      {
        load_cart_dataadic();
        $('#cart-popoveradic').popover('hide');
      //  alert("Your Cart has been clear");
      $('input[name="ingredientes"]').focus();
$('input[name="ingredientes"]').val("");
      }
    });
  });


   $(document).on('keyup', '.quantityadic', function(){  
           var ingre_id = $(this).data("ingre_id");  
          var ingre_name = $('#nameadic'+ingre_id+'').val();
           var quantityadic = $(this).val();  
           var action = "quantity_changeadic";  
          if(quantityadic > 0)  
           {  
                $.ajax({  
                     url :"actionadic.php",  
                     method:"POST",  
                     dataType:"json",  
                     data:{ingre_id:ingre_id, ingre_name:ingre_name, quantityadic:quantityadic, action:action},  
                     success:function(data){  
                          load_cart_dataadic();
                     }  
                });  
           }  
           else  
           {  
                $( "#myButtoningre" ).prop( "disabled", true );
               // alert("Por favor Ingrese un número válido.");


           }  
      });  
      $(document).on('keyup', '.quantitysadic', function(){  
           var ingre_id = $(this).data("ingre_id");  
     var ingre_name = $('#nameadic'+ingre_id+'').val();
           var quantityadic = $(this).val();  
           var action = "quantity_changeadic";  
          if(quantityadic > 0)  
           {  
                $.ajax({  
                     url :"actionadic.php",  
                     method:"POST",  
                     dataType:"json",  
                     data:{ingre_id:ingre_id, ingre_name:ingre_name, quantityadic:quantityadic, action:action},  
                     success:function(data){  
                          load_cart_dataadic();
                     }  
                });  
           }  
           else  
           {  
          $( "#myButtoningre" ).prop( "disabled", true );
               // alert("Por favor Ingrese un número válido.");

           }  
      });  


   //cambiar precios
    /*  $(document).on('keyup', '.price', function(){  
           var ingre_id = $(this).data("ingre_id");  
           var price = $(this).val();  
           var action = "price_change";  
          if(price > 0)  
           {  
                $.ajax({  
                     url :"action.php",  
                     method:"POST",  
                     dataType:"json",  
                     data:{ingre_id:ingre_id, price:price, action:action},  
                     success:function(data){  
                      //    load_cart_dataadic();
       
   load_cart_dataadic();

                     }  
                });  
           }  
           else  
           {  
                alert("Por favor Ingrese un número válido.");
         
           }  
      });  */
       //cambiar precios
});