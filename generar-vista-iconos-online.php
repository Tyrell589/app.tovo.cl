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
$query_datosiconosb = "SELECT * FROM  iconocategoriaonline INNER JOIN iconosonline  ON iconocategoriaonline.icm_codigo=iconosonline.imo_codigo where iconocategoriaonline.icm_codigo=1 GROUP BY iconosonline.imo_codigo  ORDER BY icm_nombre ASC ";
$datosiconosb = mysql_query($query_datosiconosb, $conexion_restaurant) or die(mysql_error());
$row_datosiconosb = mysql_fetch_assoc($datosiconosb);
$totalRows_datosiconosb = mysql_num_rows($datosiconosb);



mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosiconoscol = "SELECT * FROM colores where col_estado=1 ORDER BY col_codigo ASC";
$datosiconoscol = mysql_query($query_datosiconoscol, $conexion_restaurant) or die(mysql_error());
$row_datosiconoscol = mysql_fetch_assoc($datosiconoscol);
$totalRows_datosiconoscol = mysql_num_rows($datosiconoscol);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosiconoscol2 = "SELECT * FROM colores where col_estado=1 ORDER BY col_codigo ASC";
$datosiconoscol2 = mysql_query($query_datosiconoscol2, $conexion_restaurant) or die(mysql_error());
$row_datosiconoscol2 = mysql_fetch_assoc($datosiconoscol2);
$totalRows_datosiconoscol2 = mysql_num_rows($datosiconoscol2);

?>

<!-- MUESTRA EL MODAL PARA EL CAMBIO DE LISTAR PRODUCTOS -->
  <div id="div-resultslistarprod"></div>
<div class="dialog dialog-full dialog-edit-icon">
   <form name="form" novalidate="" class="ng-pristine  ng-valid ">
      <div class="dialog-flex">
         <div class="dialog-content main">
            <div class="dialog-title"><strong>Iconos de categorías</strong></div>
            <div class="dialog-content-wrapper">

   <div>
      <p class="ng-binding "><?php echo $row_datosiconosb['icm_nombre']; ?></p>
      <ul class="selector-icon">
         <li>
            <a onclick="verDetalleIconOnline(<?php echo $row_datosiconosb["imo_codigo"]; ?>)" id="myButtonvericonplatos">  <div class="category-icon">
            
                <?php echo $row_datosiconosb['imo_text']; ?>
              
            </div></a>
         </li>
      </ul>
   </div>

<?php 
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosiconoscat = "SELECT * FROM iconocategoriaonline WHERE icm_codigo != 1 ORDER BY icm_codigo ASC";
$datosiconoscat = mysql_query($query_datosiconoscat, $conexion_restaurant);
while ($row_datosiconoscat = mysql_fetch_assoc($datosiconoscat)) {
?>
    <div class="ng-scope">
        <p class="ng-binding"><?php echo $row_datosiconoscat["icm_nombre"]; ?></p>
        <ul class="selector-icon">
            <?php
            $query_datosiconos = "SELECT * FROM iconosonline WHERE icm_codigo = '".$row_datosiconoscat['icm_codigo']."' ORDER BY imo_codigo ASC";
            $datosiconos = mysql_query($query_datosiconos, $conexion_restaurant);
            while ($row_datosiconos = mysql_fetch_assoc($datosiconos)) {
            ?>
                <li>
                    <a onclick="verDetalleIconOnline(<?php echo $row_datosiconos["imo_codigo"]; ?>)" id="myButtonvericonplatos">
                        <div class="category-icon">
                            <?php echo $row_datosiconos['imo_text']; ?>
                        </div>
                    </a>
                </li>
            <?php } ?>
        </ul>
    </div>
<?php } ?>



            </div>
         </div>
         <div class="dialog-content aside">
            <div class="dialog-title">  <button class="button-icon button-simple" data-dismiss="modal" onclick="CerrarModal(/cancel/)"><span class="icon icon-x"></span></button></div>
            <div class="dialog-content-wrapper">
               <p style="display:none!important">Fondo</p>
               <ul class="selector-color" style="display:none!important">
                 

                    <?php do { ?>
                
                     <li class="product-color-<?php echo $row_datosiconoscol['col_text']; ?>" value="<?php echo $row_datosiconoscol['col_text']; ?>" id="icocolor<?php echo $row_datosiconoscol['col_text']; ?>"></li>
                    

                   <?php } while ($row_datosiconoscol = mysql_fetch_assoc($datosiconoscol)); ?>
                   <?php do { ?>
                
                    
                 <script type="text/javascript">
$(document).ready(function()
  {

  $("#icocolor<?php echo $row_datosiconoscol2['col_text']?>").click(function () {

  $("#icocodigo").val($("#icocolor<?php echo $row_datosiconoscol2['col_text']?>").val());

  $('#icocodigo').keyup();
    $('#columnaicon').removeClass('product-icon product-color-0');
$("#columnaicon").removeClass();
  $('#columnaicon').addClass('product-icon product-color-<?php echo $row_datosiconoscol2['col_text']?>');

  });   
});
</script>
                   <?php } while ($row_datosiconoscol2 = mysql_fetch_assoc($datosiconoscol2)); ?>
               </ul>
               <p>Vista previa</p>
               <p>
                  <ert-category-icon icon-name="product.iconName" class="ng-isolate-scope " ">
                    <span   class="category-icon product-color-<?php if (isset($row_datosproductosdetalle['col_codigo']) ){?><?php echo ObtenertextColor($row_datosproductosdetalle['col_codigo']); ?><?php } else { ?><?php echo "0"; ?><?php }?>" id="div-resultsiconosmodal">
                        <?php
if (isset($row_datosproductosdetalle['imo_codigo']) )
{
?>
 
<?php echo ObtenertextoOnlineSVG2($row_datosproductosdetalle['imo_codigo']); ?>
<?php
  }
  else 
 { ?>
<?php echo $row_datosiconosb['imo_text']; ?>

<?php }?>


                     </span></p>
   

                  </ert-category-icon>
               
            </div>
         </div>
      </div>
      <div class="button-container bordered">
         <ert-button class="button-action ng-isolate-scope " on-click="onAccept()">
            <button class="button ng-isolate-scope " id="buttoneliimag">
               <ng-transclude>Guardar</ng-transclude>
            </button>
         </ert-button>
         <ert-button class="button-light ng-isolate-scope " on-click="onCancel()">
          <button class="button ng-isolate-scope " data-dismiss="modal" onclick="CerrarModal(/cancel/)">
                    <ng-transclude>Cancelar</ng-transclude>
                </button>
         </ert-button>
      </div>
    
   </form>
</div>


<script type="text/javascript">



//para modal de productos
function CerrarModal(codigo){

   verDetalle(/cancel/);
  verDetalle2(/cancel/);
  $('ul li').removeClass('has-items');

}
</script>
