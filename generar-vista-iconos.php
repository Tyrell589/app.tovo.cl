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
$query_datosiconos = "SELECT * FROM iconos where ica_codigo=1 ORDER BY ico_codigo ASC";
$datosiconos = mysql_query($query_datosiconos, $conexion_restaurant) or die(mysql_error());
$row_datosiconos = mysql_fetch_assoc($datosiconos);
$totalRows_datosiconos = mysql_num_rows($datosiconos);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosiconosb = "SELECT * FROM iconos where ica_codigo=2 ORDER BY ico_codigo ASC";
$datosiconosb = mysql_query($query_datosiconosb, $conexion_restaurant) or die(mysql_error());
$row_datosiconosb = mysql_fetch_assoc($datosiconosb);
$totalRows_datosiconosb = mysql_num_rows($datosiconosb);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosiconosc = "SELECT * FROM iconos where ica_codigo=3 ORDER BY ico_codigo ASC";
$datosiconosc = mysql_query($query_datosiconosc, $conexion_restaurant) or die(mysql_error());
$row_datosiconosc = mysql_fetch_assoc($datosiconosc);
$totalRows_datosiconosc = mysql_num_rows($datosiconosc);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosiconosd = "SELECT * FROM iconos where ica_codigo=4 ORDER BY ico_codigo ASC";
$datosiconosd = mysql_query($query_datosiconosd, $conexion_restaurant) or die(mysql_error());
$row_datosiconosd = mysql_fetch_assoc($datosiconosd);
$totalRows_datosiconosd = mysql_num_rows($datosiconosd);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosiconose = "SELECT * FROM iconos where ica_codigo=5 ORDER BY ico_codigo ASC";
$datosiconose = mysql_query($query_datosiconose, $conexion_restaurant) or die(mysql_error());
$row_datosiconose = mysql_fetch_assoc($datosiconose);
$totalRows_datosiconose = mysql_num_rows($datosiconose);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosiconosf = "SELECT * FROM iconos where ica_codigo=6 ORDER BY ico_codigo ASC";
$datosiconosf = mysql_query($query_datosiconosf, $conexion_restaurant) or die(mysql_error());
$row_datosiconosf = mysql_fetch_assoc($datosiconosf);
$totalRows_datosiconosf = mysql_num_rows($datosiconosf);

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
            <div class="dialog-title"><strong>Ícono</strong></div>
            <div class="dialog-content-wrapper">
               <ul class="selector-icon">
                  <?php do { ?>
                  <li>
                   <a onclick="verDetalleIconPlatos(<?php echo $row_datosiconos["ico_codigo"]; ?>)" id="myButtonvericonplatos">  <div class="product-icon" ng-click="setPosition(&quot;01-00&quot;)">
                     <?php echo $row_datosiconos['ico_text']; ?>
                     </div></a>

                  </li>
                   <?php } while ($row_datosiconos = mysql_fetch_assoc($datosiconos)); ?>
               </ul>
               <ul class="selector-icon">
                  <?php do { ?>
                  <li>
                   <a onclick="verDetalleIconPlatos(<?php echo $row_datosiconosb["ico_codigo"]; ?>)" id="myButtonvericonplatos"> 
                     <div class="product-icon" ng-click="setPosition(&quot;01-00&quot;)">
                     <?php echo $row_datosiconosb['ico_text']; ?>
                     </div></a>
                  </li>
                   <?php } while ($row_datosiconosb = mysql_fetch_assoc($datosiconosb)); ?>
               </ul>
               <ul class="selector-icon">
                  <li>
                     <?php do { ?>
                  <li>
                   <a onclick="verDetalleIconPlatos(<?php echo $row_datosiconosc["ico_codigo"]; ?>)" id="myButtonvericonplatos"> 
                     <div class="product-icon" ng-click="setPosition(&quot;01-00&quot;)">
                     <?php echo $row_datosiconosc['ico_text']; ?>
                     </div></a>
                  </li>
                   <?php } while ($row_datosiconosc = mysql_fetch_assoc($datosiconosc)); ?>
               </ul>
               <ul class="selector-icon">
                    <?php do { ?>
                  <li>
                   <a onclick="verDetalleIconPlatos(<?php echo $row_datosiconosd["ico_codigo"]; ?>)" id="myButtonvericonplatos"> 
                     <div class="product-icon" ng-click="setPosition(&quot;01-00&quot;)">
                     <?php echo $row_datosiconosd['ico_text']; ?>
                     </div></a>
                  </li>
                   <?php } while ($row_datosiconosd = mysql_fetch_assoc($datosiconosd)); ?>
               </ul>
               <ul class="selector-icon">
                   <?php do { ?>
                  <li>
                   <a onclick="verDetalleIconPlatos(<?php echo $row_datosiconose["ico_codigo"]; ?>)" id="myButtonvericonplatos"> 
                     <div class="product-icon" ng-click="setPosition(&quot;01-00&quot;)">
                     <?php echo $row_datosiconose['ico_text']; ?>
                     </div></a>
                  </li>
                   <?php } while ($row_datosiconose = mysql_fetch_assoc($datosiconose)); ?>
               </ul>
               <ul class="selector-icon">
                    <?php do { ?>
                  <li>
                   <a onclick="verDetalleIconPlatos(<?php echo $row_datosiconosf["ico_codigo"]; ?>)" id="myButtonvericonplatos"> 
                     <div class="product-icon" ng-click="setPosition(&quot;01-00&quot;)">
                     <?php echo $row_datosiconosf['ico_text']; ?>
                     </div></a>
                  </li>
                   <?php } while ($row_datosiconosf = mysql_fetch_assoc($datosiconosf)); ?>
               </ul>
            </div>
         </div>
         <div class="dialog-content aside">
            <div class="dialog-title">  <button class="button-icon button-simple" data-dismiss="modal" onclick="CerrarModal(/cancel/)"><span class="icon icon-x"></span></button></div>
            <div class="dialog-content-wrapper">
               <p>Fondo</p>
               <ul class="selector-color">
                 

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
                  <ert-product-icon icon-name="product.iconName" class="ng-isolate-scope ">
                    <span class="product-icon product-color-<?php if (isset($row_datosproductosdetalle['col_codigo']) ){?><?php echo ObtenertextColor($row_datosproductosdetalle['col_codigo']); ?><?php } else { ?><?php echo "0"; ?><?php }?>"  id="columnaicon">
                        <?php
if (isset($row_datosproductosdetalle['ico_codigo']) )
{
?>
<?php echo ObtenertextIcono($row_datosproductosdetalle['ico_codigo']); ?>
<?php
  }
  else 
 { ?>
<svg id="product-icon-00-00" viewBox="0 0 80 80"><g opacity="0.3"><path fill="#2F2F2F" d="M40,17.832c-12.224,0-22.168,9.946-22.168,22.17c0,12.222,9.945,22.166,22.168,22.166
          s22.168-9.943,22.168-22.166C62.168,27.778,52.224,17.832,40,17.832z M40,60.168c-11.121,0-20.168-9.046-20.168-20.166
          c0-11.122,9.047-20.17,20.168-20.17s20.168,9.048,20.168,20.17C60.168,51.122,51.121,60.168,40,60.168z"></path><path fill="#2F2F2F" d="M56.934,39.446c0-3.211-1.926-6.055-4.837-7.309c-0.525-3.899-3.866-6.918-7.907-6.918
          c-1.289,0-2.541,0.329-3.678,0.922c-1.347-1.035-3.025-1.657-4.851-1.657c-4.22,0-7.678,3.291-7.961,7.439
          c-1.58,2.4-2.415,5.193-2.415,8.079c0,1.185,0.141,2.362,0.418,3.5c0.014,0.058,0.045,0.105,0.068,0.158
          c-0.057,0.256-0.097,0.518-0.097,0.789c0,0.792,0.264,1.555,0.742,2.179c-0.143,0.392-0.216,0.805-0.216,1.223
          c0,1.163,0.56,2.238,1.475,2.911c-0.002,0.047-0.003,0.094-0.003,0.141c0,1.995,1.624,3.618,3.62,3.618
          c0.568,0,1.117-0.134,1.619-0.391c0.689,0.353,1.487,0.472,2.249,0.333c0.597,1.195,1.83,2.003,3.225,2.003
          c0.966,0,1.89-0.394,2.565-1.074c0.654-0.032,1.281-0.243,1.82-0.604c1.167,0.78,2.778,0.771,3.975-0.005
          c0.256,0.025,0.515,0.04,0.777,0.04c4.403,0,7.986-3.583,7.986-7.986c0-0.803-0.125-1.594-0.364-2.359
          C56.26,43.104,56.934,41.353,56.934,39.446z M54.934,39.446c0,3.301-2.687,5.986-5.988,5.986c-2.483,0-4.617-1.519-5.517-3.696
          c-0.021-0.076-0.049-0.146-0.088-0.215c-0.048-0.13-0.087-0.263-0.126-0.397c0.322,0.04,0.647,0.067,0.976,0.067
          c4.008,0,7.326-2.97,7.893-6.822C53.822,35.443,54.934,37.338,54.934,39.446z M50.161,32.895c0,0.002,0,0.005,0,0.007
          c0.005,0.102,0.015,0.202,0.015,0.304c0,3.301-2.686,5.986-5.987,5.986c-0.634,0-1.251-0.122-1.843-0.316
          c-0.019-0.007-0.039-0.011-0.058-0.017c-0.417-0.142-0.822-0.316-1.201-0.548c1.568-1.459,2.557-3.535,2.557-5.841
          c0-1.813-0.614-3.48-1.634-4.821c0.693-0.273,1.428-0.429,2.18-0.429C47.385,27.219,49.997,29.739,50.161,32.895z M35.66,26.484
          c3.299,0,5.983,2.685,5.983,5.985c0,3.301-2.684,5.987-5.983,5.987c-3.302,0-5.989-2.686-5.989-5.987
          C29.671,29.169,32.358,26.484,35.66,26.484z M27.367,41.392c-0.05-0.46-0.083-0.923-0.083-1.389c0-1.632,0.314-3.227,0.909-4.716
          c0.279,0.735,0.661,1.418,1.132,2.032c-0.064,0.271-0.105,0.548-0.105,0.833c0,0.222,0.021,0.442,0.063,0.66
          c-0.756,0.558-1.277,1.395-1.433,2.325C27.682,41.208,27.521,41.295,27.367,41.392z M42.002,52.814
          c-0.311,0.37-0.761,0.586-1.275,0.575c-0.01-0.001-0.108-0.013-0.118-0.014c-0.362-0.037-0.706,0.121-0.915,0.412
          c-0.31,0.432-0.788,0.68-1.312,0.68c-0.805,0-1.489-0.608-1.592-1.414c-0.042-0.33-0.245-0.617-0.542-0.767
          c-0.297-0.149-0.649-0.143-0.938,0.021c-0.69,0.384-1.453,0.114-1.781-0.145c-0.364-0.289-0.879-0.288-1.243,0.001
          c-0.206,0.164-0.545,0.358-0.996,0.358c-0.893,0-1.62-0.726-1.62-1.618c0-0.115,0.02-0.245,0.062-0.408
          c0.123-0.475-0.117-0.968-0.565-1.166C28.58,49.07,28.2,48.49,28.2,47.851c0-0.303,0.089-0.603,0.258-0.867
          c0.271-0.423,0.186-0.981-0.198-1.304c-0.372-0.313-0.585-0.762-0.585-1.23c0-0.778,0.557-1.445,1.325-1.586
          c0.491-0.09,0.841-0.529,0.818-1.028c-0.002-0.057-0.009-0.113-0.015-0.117c0-0.66,0.419-1.265,1.042-1.504
          c0.261-0.1,0.468-0.305,0.571-0.564c0.049-0.124,0.069-0.255,0.067-0.385c1.217,0.751,2.645,1.192,4.177,1.192
          c1.331,0,2.583-0.332,3.688-0.91c0.526,0.403,1.099,0.73,1.7,0.989c0.06,0.436,0.158,0.857,0.284,1.268
          c-1.162,1.423-1.799,3.185-1.799,5.033c0,2.327,1.006,4.417,2.6,5.878C42.09,52.751,42.039,52.772,42.002,52.814z M47.52,52.823
          c-3.301,0-5.987-2.685-5.987-5.986c0-1.044,0.291-2.044,0.798-2.936c1.436,2.134,3.864,3.531,6.614,3.531
          c1.662,0,3.206-0.511,4.485-1.382c0.035,0.261,0.075,0.521,0.075,0.787C53.506,50.138,50.821,52.823,47.52,52.823z"></path></g></svg>

<?php }?>
                     </span></p>
   <p id="div-resultsiconosmodal"></p>

                  </ert-product-icon>
               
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
