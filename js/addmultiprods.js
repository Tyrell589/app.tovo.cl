$(document).ready(function(){
 ////////////////***********CODIGO CREADO POR JESUS GARCIA. jgarcia.88@hotmail.com************/////////////
 // load_product();

  load_cart_data();
    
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
  function load_cart_data()
  {
       var ord_codigo = $( "input[name*='ord_codigo']" ).val();
       var usu_codigo = $( "input[name*='usu_codigo']" ).val();
       var mes_codigo = $( "input[name*='mes_codigo']" ).val();
    $.ajax({
        data: 'ord_codigo='+ord_codigo+'&usu_codigo='+usu_codigo+'&mes_codigo='+mes_codigo,
      url:"fetch_cart.php",
      method:"POST",
      dataType:"json",
      success:function(data)
      {
        $('#cart_details').html(data.cart_details);
        $('.total_price').text(data.total_price);
        $('.badge').text(data.total_item);
      }
    });
  }

  $('#cart-popover').popover({
    html : true,
        container: 'body',
        content:function(){
          return $('#popover_content_wrapper').html();
        }
  });

  $(document).on('click', '.add_to_cart', function(){
    var product_id = $(this).attr("id");
    var product_name = $('#name'+product_id+'').val();
    var product_price = $('#price'+product_id+'').val();
    var product_quantity = $('#quantity'+product_id).val();
        var pla_codigo = $('#platos'+product_id).val();
       var pla_vender = $('#vender'+product_id).val();
    var pla_stocktotal = $('#stock'+product_id).val();
    var pla_control = $('#control'+product_id).val();
    var action = "add";
    if(product_quantity > 0)
    {
      $.ajax({
        url:"action.php",
        method:"POST",
        data:{product_id:product_id, product_name:product_name, product_price:product_price, product_quantity:product_quantity, pla_codigo:pla_codigo, pla_vender:pla_vender, pla_stocktotal:pla_stocktotal,pla_control:pla_control, action:action},
        success:function(data)
        {
          load_cart_data();
        //  alert("Item has been Added into Cart");
        }
      });
    }
    else
    {
      alert("Upss, hubo un error en el sistema. Cancele y vuela a agregar los productos.");
    }
  });

  //decrece
    $(document).on('click', '.decrece_to_cart', function(){
    var product_id = $(this).attr("id");
    var product_name = $('#name'+product_id+'').val();
    var product_price = $('#price'+product_id+'').val();
    var product_quantity = $('#quantity'+product_id).val();
        var pla_codigo = $('#platos'+product_id).val();
           var pla_vender = $('#vender'+product_id).val();
    var pla_stocktotal = $('#stock'+product_id).val();
    var pla_control = $('#control'+product_id).val();
    var action = "decrece";
      if ($('#orp_cantidad'+product_id+'').val() > 1)  {
    if(product_quantity > 0)
    {
      $.ajax({
        url:"action-decrece.php",
        method:"POST",
        data:{product_id:product_id, product_name:product_name, product_price:product_price, product_quantity:product_quantity, pla_codigo:pla_codigo, pla_vender:pla_vender, pla_stocktotal:pla_stocktotal,pla_control:pla_control, action:action},
        success:function(data)
        {
          load_cart_data();
        //  alert("Item has been Added into Cart");
        }
      });
    }
    else
    {
      alert("Upss, hubo un error en el sistema. Cancele y vuela a agregar los productos.");
   
} 
} else {

  
      
}

  });

//EMPEZAMOS A VALIDAR SI ES DE TIPO BEBIDA
 $(document).on('click', '.add_to_carts', function(){
   var product_id = $(this).attr("id");
    var product_name = $('#nameb'+product_id+'').val();
    var product_price = $('#priceb'+product_id+'').val();
    var product_quantity = $('#quantityb'+product_id).val();
    var beb_codigo = $('#bebidasb'+product_id).val();
    var beb_vender = $('#venderb'+product_id).val();
    var beb_stocktotal = $('#stockb'+product_id).val();
    var beb_control = $('#controlb'+product_id).val();
    var action = "add";
    if(product_quantity > 0)
    {
      $.ajax({
        url:"action.php",
        method:"POST",
        data:{product_id:product_id, product_name:product_name, product_price:product_price, product_quantity:product_quantity, beb_codigo:beb_codigo, beb_vender:beb_vender, beb_stocktotal:beb_stocktotal,beb_control:beb_control, action:action},
        success:function(data)
        {
          load_cart_data();
        //  alert("Item has been Added into Cart");
        }
      });
    }
    else
    {
      alert("Upss, hubo un error en el sistema. Cancele y vuela a agregar los productos.");
    }
  });
  //decrece
    $(document).on('click', '.decrece_to_carts', function(){
    var product_id = $(this).attr("id");
    var product_name = $('#nameb'+product_id+'').val();
    var product_price = $('#priceb'+product_id+'').val();
    var product_quantity = $('#quantityb'+product_id).val();
    var beb_codigo = $('#bebidasb'+product_id).val();
    var beb_vender = $('#venderb'+product_id).val();
    var beb_stocktotal = $('#stockb'+product_id).val();
    var beb_control = $('#controlb'+product_id).val();

    var action = "decrece";
           if ($('#orp_cantidadb'+product_id+'').val() > 1)  {
    if(product_quantity > 0)
    {
      $.ajax({
        url:"action-decrece.php",
        method:"POST",
        data:{product_id:product_id, product_name:product_name, product_price:product_price, product_quantity:product_quantity, beb_codigo:beb_codigo, beb_vender:beb_vender, beb_stocktotal:beb_stocktotal,beb_control:beb_control, action:action},
        success:function(data)
        {
          load_cart_data();
        //  alert("Item has been Added into Cart");
        }
      });
    }
    else
    {
      alert("Upss, hubo un error en el sistema. Cancele y vuela a agregar los productos.");
   
}
}   else {

  
      
}

  });

  $(document).on('click', '.delete', function(){
    var product_id = $(this).attr("id");
    var product_name = $('#name'+product_id+'').val();
    var action = 'remove';
    //if(confirm("Are you sure you want to remove this product?"))
    //{
      $.ajax({
        url:"action.php",
        method:"POST",
        data:{product_id:product_id, product_name:product_name, action:action},
        success:function()
        {
          load_cart_data();
          $('#cart-popover').popover('hide');
          //alert("Item has been removed from Cart");
        }
      })
  //  }
  //  else
   // {
   //   return false;
 //   }
  });
//BEBIDAS
    $(document).on('click', '.deletes', function(){
    var product_id = $(this).attr("id");
    var product_name = $('#nameb'+product_id+'').val();

    var action = 'remove';
    //if(confirm("Are you sure you want to remove this product?"))
    //{
      $.ajax({
        url:"action.php",
        method:"POST",
        data:{product_id:product_id, product_name:product_name, action:action},
        success:function()
        {
          load_cart_data();
          $('#cart-popover').popover('hide');
          //alert("Item has been removed from Cart");
        }
      })
  //  }
  //  else
   // {
   //   return false;
 //   }
  });

  $(document).on('click', '#clear_cart', function(){
    var action = 'empty';
    $.ajax({
      url:"action.php",
      method:"POST",
      data:{action:action},
      success:function()
      {
        load_cart_data();
        $('#cart-popover').popover('hide');
      //  alert("Your Cart has been clear");
      }
    });
  });


   $(document).on('keyup', '.quantity', function(){  
           var product_id = $(this).data("product_id");  
     var product_name = $('#nameb'+product_id+'').val();
    var product_name = $('#name'+product_id+'').val();
           var quantity = $(this).val();  
           var action = "quantity_change";  
          if(quantity > 0)  
           {  
                $.ajax({  
                     url :"action.php",  
                     method:"POST",  
                     dataType:"json",  
                     data:{product_id:product_id, product_name:product_name, quantity:quantity, action:action},  
                     success:function(data){  
                          load_cart_data();
                     }  
                });  
           }  
           else  
           {  
                $( "#myButton" ).prop( "disabled", true );
                   $( "#myButtonmesamostrarMo" ).prop( "disabled", true );
               // alert("Por favor Ingrese un número válido.");


           }  
      });  
    $(document).on('keyup', '.quantitys', function(){  
           var product_id = $(this).data("product_id");  
     var product_name = $('#nameb'+product_id+'').val();
           var quantity = $(this).val();  
           var action = "quantity_change";  
          if(quantity > 0)  
           {  
                $.ajax({  
                     url :"action.php",  
                     method:"POST",  
                     dataType:"json",  
                     data:{product_id:product_id, product_name:product_name, quantity:quantity, action:action},  
                     success:function(data){  
                          load_cart_data();
                     }  
                });  
           }  
           else  
           {  
            $( "#myButton" ).prop( "disabled", true );
               $( "#myButtonmesamostrarMo" ).prop( "disabled", true );
               // alert("Por favor Ingrese un número válido.");

           }  
      });  


   //cambiar precios
    /*  $(document).on('keyup', '.price', function(){  
           var product_id = $(this).data("product_id");  
           var price = $(this).val();  
           var action = "price_change";  
          if(price > 0)  
           {  
                $.ajax({  
                     url :"action.php",  
                     method:"POST",  
                     dataType:"json",  
                     data:{product_id:product_id, price:price, action:action},  
                     success:function(data){  
                      //    load_cart_data();
       
   load_cart_data();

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