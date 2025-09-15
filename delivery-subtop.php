<!-- ESTE SCRIPT RECARGARA LA TABLA DE PENDIENTES PARA EL MENU ONLINE
<script type="text/javascript">
$("document").ready(function() {

 setTimeout(function() {

    $('#automaticreaload')[0].dispatchEvent(new Event('click'))

   },5000);
 });</script>--> 
         <script>
$(document).ready(function(){
  $("#div-btndeliveryMostrar").click(function(){
    $("#div-btndeliveryMostrar").addClass("loading");
  });
  $("#div-btndelivery").click(function(){
    $("#div-btndelivery").addClass("loading");
  });

});
</script>
<div class="content">
      <h1>
         <span>Delivery</span>
<ert-icon-button class="icon-reload ng-isolate-scope " on-click="reload()" title="Refrescar Datos"><button class="button-icon" onclick="javascript:recargardev();" id="automaticreaload"><span class="icon"></span></button></ert-icon-button>
         <button class="button ng-isolate-scope " ert-can="create_ingredients"  id="<?php if (isset($_GET["recordID"]) ) { echo "div-btndeliveryMostrar";}else {echo "div-btndelivery";} ?>" ><span class="icon icon-plus"></span> <span>Nuevo pedido</span></button>
      </h1> 