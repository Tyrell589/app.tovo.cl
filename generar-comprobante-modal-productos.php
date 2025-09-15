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



mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscategoriaproductos = "SELECT * FROM categoriaplato ORDER BY cat_nombre ASC";
$datoscategoriaproductos = mysql_query($query_datoscategoriaproductos, $conexion_restaurant) or die(mysql_error());
$row_datoscategoriaproductos = mysql_fetch_assoc($datoscategoriaproductos);
$totalRows_datoscategoriaproductos = mysql_num_rows($datoscategoriaproductos);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscategoriaproductosb = "SELECT * FROM categoriabebida ORDER BY cbe_nombre ASC";
$datoscategoriaproductosb = mysql_query($query_datoscategoriaproductosb, $conexion_restaurant) or die(mysql_error());
$row_datoscategoriaproductosb = mysql_fetch_assoc($datoscategoriaproductosb);
$totalRows_datoscategoriaproductosb = mysql_num_rows($datoscategoriaproductosb);


?>
<!-- MUESTRA EL MODAL PARA EL CAMBIO DE LISTAR PRODUCTOS -->
  <div id="div-resultslistarprod"></div>
<script type="text/javascript">
$(function(){
    $('#cambiarcssgrilla').click(function() {
//CODIGO PARA DESACTIVAR BOTON CUANDO LA MESA A CAMBIAR ES IGUAL AL DE LA ORDEN
   codmes = <?php
$cod = 1;
$codigo = 1;
$resultados = mysql_query("SELECT * FROM variable where var_codigo = '$codigo'");
while($mostrare = mysql_fetch_array($resultados)){
    echo ''.$mostrare['var_listarproductos'].'';}?>//Obtenemos el valor de la mesa
    
    var mes_cod = codmes;

if( mes_cod===1 ){



  $('#botonlistarproductos2').removeClass('grid');
  document.getElementById( 'desapareceimagen' ).style.display = 'none';

}
else if( mes_cod===0 ){

        $('#botonlistarproductos2').addClass('grid');
         document.getElementById( 'desapareceimagen' ).style.display = 'block';
    }

});
       
});

</script>

<div class="dialog dialog-full dialog-additions">
    <form name="form" novalidate="" class="ng-pristine  ng-valid  ng-submitted ">
        <div class="dialog-flex">
            <div class="dialog-content sidebar">
                <div class="dialog-title"><strong>Adicionar</strong></div>
                <div class="dialog-content-wrapper" >
                    <ul class="ope">
                          <?php do { ?>
                        <!-- ngRepeat: category in categories | filter: { parentId: null } | localizedOrderBy:"name" -->
                        <li ng-class="liCategoryCss(category)" ng-repeat="category in categories | filter: { parentId: null } | localizedOrderBy:&quot;name&quot;" class="ng-scope   "><a onclick="verDetalleProdPlatos(/<?php echo $row_datoscategoriaproductos["cat_codigo"]; ?>/)" id="myButtonverprodplatos"><span class="ng-binding "><?php echo $row_datoscategoriaproductos['cat_nombre']; ?></span></a>
                            <ul>
                                <!-- ngRepeat: subcategory in category.subcategories | orderBy: "name" -->
                            </ul>
                        </li>
             
  <?php } while ($row_datoscategoriaproductos = mysql_fetch_assoc($datoscategoriaproductos)); ?>


    <?php do { ?>
                        <!-- ngRepeat: category in categories | filter: { parentId: null } | localizedOrderBy:"name" -->
                        <li ng-class="liCategoryCss(category)" ng-repeat="category in categories | filter: { parentId: null } | localizedOrderBy:&quot;name&quot;" class="ng-scope   "><a onclick="verDetalleProdBebidas(/<?php echo $row_datoscategoriaproductosb["cbe_codigo"]; ?>/)" id="myButtonverprodbebidas"><span class="ng-binding "><?php echo $row_datoscategoriaproductosb['cbe_nombre']; ?></span></a>
                            <ul>
                                <!-- ngRepeat: subcategory in category.subcategories | orderBy: "name" -->
                            </ul>
                        </li>
                     
  <?php } while ($row_datoscategoriaproductosb = mysql_fetch_assoc($datoscategoriaproductosb)); ?>

                    </ul>
                </div>
            </div>
            <div class="dialog-content main">
                <div class="dialog-title">
                    <div class="button-group">
              
                        <button class="button-icon button-simple" data-toggle="tab" onclick="verDetalleCambiarVistaProductos(/<?php echo $row_obtenervariable['var_codigo']; ?>/)" id="cambiarcssgrilla"><span class="icon  <?php if ($row_obtenervariable['var_listarproductos']==0 )echo "icon-show-as-grid"; else  echo "icon-show-as-list"; ?>" id="botonlistarproductos"></span></button>
                        <button class="button-icon button-simple" data-dismiss="modal" onclick="CerrarModal(/cancel/)"><span class="icon icon-x"></span></button>
                    </div>
                </div>
                <div class="dialog-content-wrapper" id="grillaprod" >
                    <ul class="list items products   <?php if ($row_obtenervariable['var_listarproductos']==0 )echo ""; else  echo "grid"; ?> " ng-class="{ grid: showAsGrid }" id="botonlistarproductos2">
  <div class="registros" id="div-resultspproductosmodal"></div>



                    </ul>
                </div>
            </div>
        </div>
        <div class="button-container bordered">
            <ert-button focus="focus.onAcceptButton" on-click="onAccept()" class="ng-isolate-scope ">
                <button class="button ng-isolate-scope " id="boton02" data-dismiss="modal" >
                    <ng-transclude>Continuar</ng-transclude>
                </button>
            </ert-button>
            <ert-button class="button-light ng-isolate-scope " on-click="onCancel()">
                <button id="clear_cart" class="button ng-isolate-scope " data-dismiss="modal" onclick="CerrarModal(/cancel/)">
                    <ng-transclude>Cancelar</ng-transclude>
                </button>
            </ert-button>
        </div>
         <input type="hidden" name="orp_cantidad" id="cantidad" value="">
    </form>
</div>
<script type="text/javascript">
$(document).ready(function()
  {
  $("#boton02").click(function () {
  //saco el valor accediendo a un input de tipo text y name = nombre2 y lo asigno a uno con name = nombre3 
  $("#orp_cantidad").val($("#cantidad").val());

  $('#orp_cantidad').keyup();
  });   
});
</script>

<script type="text/javascript">


$(function(){
    
   $('ul.ope li a').click(function(){
      
      var item=$(this).parent();
   
  
       $('#grillaprod').addClass('loading'); 
$('ul.ope li').removeClass('has-items active');
       item.addClass("has-items active");
           // $("#plus").click();

    });
       
});


//para modal de productos
function CerrarModal(codigo){

   verDetalle(/cancel/);
  verDetalle2(/cancel/);
  $('ul li').removeClass('has-items');

}
</script>
<script type="text/javascript">
$(function(){
    $('#cambiarcssgrilla').click(function() {
//CODIGO PARA DESACTIVAR BOTON CUANDO LA MESA A CAMBIAR ES IGUAL AL DE LA ORDEN
   codmes = <?php
$cod = 1;
$codigo = 1;
$resultados = mysql_query("SELECT * FROM variable where var_codigo = '$codigo'");
while($mostrare = mysql_fetch_array($resultados)){
    echo ''.$mostrare['var_listarproductos'].'';}?>//Obtenemos el valor de la mesa
    
    var mes_cod = codmes;

if( mes_cod===1 ){

 $('#botonlistarproductos').addClass('icon-show-as-grid');
      $('#botonlistarproductos').removeClass('icon-show-as-list'); //oculto mediante id


}
else if( mes_cod===0 ){
        $('#botonlistarproductos').removeClass('icon-show-as-grid');
      $('#botonlistarproductos').addClass('icon-show-as-list'); //oculto mediante id
  
      
    }

});
           
});

</script>
<script type="text/javascript">

$('#cambiarcssgrilla').on('click', function(){
   $('#botonlistarproductos').removeClass(this.click ? 'icon-show-as-list' : 'icon-show-as-grid');
});

</script>