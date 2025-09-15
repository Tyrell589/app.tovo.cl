<?php require_once('Connections/conexion_restaurant.php');?>
<?php 
 //require_once("Connections/conexion.php");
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

$varDato_datosplatoscat = "0";
if (isset($_GET["categoriaproducto"])) {
  $varDato_datosplatoscat = $_GET["categoriaproducto"];
}
$varDato_datosbebidascat = "0";
if (isset($_GET["categoriaproducto"])) {
  $varDato_datosdebidascat = $_GET["categoriaproducto"];
}


//require_once("import/connect.php");

?>
<script type="text/javascript" language="javascript">
$(document).ready(function(){

function activarBoton() {
    if(verificar()) {
        myButton.disabled=false;
             //  $('#input-error').find('span').remove(); 
              // $("#cli_nombre").removeClass("ng-dirty ng-valid-parse ng-not-empty ng-valid ng-valid-required");
             
    }
    else {
        myButton.disabled=true;
       //  $( "#input-error" ).append( "<span ng-message='required' class='ng-scope'>Este campo es obligatorio</span>" );
       //     $("#cli_nombre").addClass("ng-dirty ng-valid-parse ng-empty ng-invalid ng-invalid-required");
          
               
    }
}

function verificar() {
    if( excel.value==="" )
        return false;
        
    return true;
}

var myButton = document.getElementById("myButton");
myButton.disabled = true;
var excel = document.importa.excel;

fileimport.onkeyup = activarBoton;

});

$(document).ready(function(){
   $('#fileimport').click(function(){
          var button = document.getElementById("myButton");
$("#myButton").removeAttr("disabled");

$("#tamanoArchivoe").css("display", "none");
$("#tamanoArchivook").css("display", "none");
      });
   
});


</script>



<!-- MUESTRA EL MODAL PARA EL CAMBIO DE LISTAR PRODUCTOS -->
  <div id="div-resultslistarprod"></div>
<div class="dialog" ng-class="{ &quot;dialog-wrapper&quot;: wrapper }">
   <div class="dialog-title"><strong class="ng-binding ">Importar menú </strong><button class="button-icon button-simple" data-dismiss="modal" onclick="CerrarModalimport(/cancel/)"><span class="icon icon-x"></span></button></div>
   <form  novalidate="" class="ng-pristine  ng-valid " name="importa" method="post" action="" enctype="multipart/form-data">
      <div class="dialog-content">
         <div class="ng-transclude">
            <p class="ng-binding  ng-scope ">Para importar productos nuevos o modificar los existentes,  sigue estos pasos:</p>
            <ol class="dialog-import-products ng-scope ">
               <li class="ng-binding ">1. Descarga tu lista de productos: <a ert-download-file="downloadImportFile()" filename="productos.xls" href="export/export-bebidas.php" title="Descargar" class="ng-binding  ng-isolate-scope ">DESCARGAR </a></li>
               <li class="ng-binding ">2. Agrega productos nuevos o realiza las  modificaciones deseadas</li>
               <li class="ng-binding ">3. Guarda el archivo .xlsx modificado</li>
               <li class="ng-binding ">4. Selecciona el archivo a continuación y haz click en "Aceptar"</li>
            </ol>
            <p class="ng-scope "><input  type="file" class="filestyle" data-buttonText="Seleccione archivo" name="excel" required="required" id="fileimport" accept=".xlsx"></p>
           <!--  <p class="muted ng-binding  ng-scope  ng-isolate-scope  ng-hide " ert-account-can-not="stock_control">Aviso: el control de stock y proveedor solo están   disponibles en el Plan Avanzado y Plan Pro</p> -->
            <!-- ngIf: importFile.sizeError -->
          
            <p id="tamanoArchivoe"  class="error ng-binding  ng-scope "></p>
            <p id="tamanoArchivook"  class="status-ok ng-binding  ng-scope "></p>
         </div>
      </div>
      <div class="button-container" ng-show="!wrapper"><button class="button button-action ng-binding  ng-isolate-scope         " type='submit' name='enviar'  value="Importar" id="myButton" >Aceptar</button> <button class="button button-light ng-binding  ng-isolate-scope " data-dismiss="modal" onclick="CerrarModalimport(/cancel/)">Cancelar</button></div>
        <input type="hidden" value="upload" name="action" />
  <input type="hidden" value="usuarios" name="mod">
  <input type="hidden" value="masiva" name="acc">
   </form>
</div>



<!-- PROCESO DE CARGA Y PROCESAMIENTO DEL EXCEL-->
<?php 
extract($_POST);
if (isset($_POST['action'])) {
$action=$_POST['action'];
}

if (isset($action)== "upload"){
//cargamos el fichero
$archivo = $_FILES['excel']['name'];
$tipo = $_FILES['excel']['type'];
$destino = "import/cop_".$archivo;//Le agregamos un prefijo para identificarlo el archivo cargado
if (copy($_FILES['excel']['tmp_name'],$destino)) 
  if (copy($_FILES['excel']['tmp_name'],$destino)) echo "Archivo Cargado Con Éxito";
else echo "Error Al Cargar el Archivo";
//       echo("<script>location.href = 'productoslistabebidas.php?categoriaproducto=".$row_datosbebidascat['cbe_codigo']."?confirm-odask';</script>");

// else   echo("<script>location.href = 'productoslistabebidas.php?categoriaproducto=".$row_datosbebidascat['cbe_codigo']."?confirm-faidsal';</script>");
    
if (file_exists ("import/cop_".$archivo)){ 

/** Llamamos las clases necesarias PHPEcel */
require_once('Classes/PHPExcel.php');
require_once('Classes/PHPExcel/Reader/Excel2007.php');          
// Cargando la hoja de excel
$objReader = new PHPExcel_Reader_Excel2007();
$objPHPExcel = $objReader->load("import/cop_".$archivo);
$objFecha = new PHPExcel_Shared_Date();       
// Asignamon la hoja de excel activa
$objPHPExcel->setActiveSheetIndex(0);

// Importante - conexión con la base de datos 


// Rellenamos el arreglo con los datos  del archivo xlsx que ha sido subido

$columnas = $objPHPExcel->setActiveSheetIndex(0)->getHighestColumn();
$filas = $objPHPExcel->setActiveSheetIndex(0)->getHighestRow();

//Creamos un array con todos los datos del Excel importado
for ($i=2;$i<=$filas;$i++){
          //  $_DATOS_EXCEL[$i]['beb_codigo'] = $objPHPExcel->getActiveSheet()->getCell('A'.$i)->getCalculatedValue();
            $_DATOS_EXCEL[$i]['cbe_nombre'] = $objPHPExcel->getActiveSheet()->getCell('B'.$i)->getCalculatedValue();
            $_DATOS_EXCEL[$i]['beb_nombre'] = $objPHPExcel->getActiveSheet()->getCell('C'.$i)->getCalculatedValue();
            $_DATOS_EXCEL[$i]['beb_descripcion']= $objPHPExcel->getActiveSheet()->getCell('D'.$i)->getCalculatedValue();
            $_DATOS_EXCEL[$i]['beb_precio']= $objPHPExcel->getActiveSheet()->getCell('E'.$i)->getCalculatedValue();
            $_DATOS_EXCEL[$i]['beb_costo'] = $objPHPExcel->getActiveSheet()->getCell('F'.$i)->getCalculatedValue();
            $_DATOS_EXCEL[$i]['beb_estado'] = $objPHPExcel->getActiveSheet()->getCell('G'.$i)->getCalculatedValue();
            $_DATOS_EXCEL[$i]['beb_menu'] = $objPHPExcel->getActiveSheet()->getCell('H'.$i)->getCalculatedValue();
            $_DATOS_EXCEL[$i]['beb_favorito'] = $objPHPExcel->getActiveSheet()->getCell('I'.$i)->getCalculatedValue();
            $_DATOS_EXCEL[$i]['beb_control'] = $objPHPExcel->getActiveSheet()->getCell('J'.$i)->getCalculatedValue();
            $_DATOS_EXCEL[$i]['beb_vender'] = $objPHPExcel->getActiveSheet()->getCell('K'.$i)->getCalculatedValue();
            $_DATOS_EXCEL[$i]['flg_del'] = 0;
          }   
          $errores=0;



foreach($_DATOS_EXCEL as $campo => $valor){

/*  0 Inicio valiadaciones de contenido del excel*/
if ( !empty($valor['beb_nombre']) && !empty($valor['cbe_nombre'])) {

/* Obtengo los datos de categoria y bebidas*/
         $sqlicat = "SELECT * from categoriabebida  WHERE cbe_nombre = '".$valor['cbe_nombre']."'";
             $resultscat = mysqli_query($con, $sqlicat);

         $sqli = "SELECT * from bebida  WHERE beb_nombre = '".$valor['beb_nombre']."'";
             $results = mysqli_query($con, $sqli);
/* Obtengo los datos de categoria y bebidas*/


/* 1 INICIA VALIDACION UPDATE E INSERT A LA TABLA CATEGORIAbebidaS*/
  if(mysqli_num_rows($resultscat)) {  

      /* Recuperar y almacenar el ID de la categoria*/
  $fetchw = mysqli_query($con,"SELECT * FROM categoriabebida where cbe_nombre = '".$valor['cbe_nombre']."'"); 
  while ($roww = mysqli_fetch_array($fetchw)) {
    $id_cates=$roww['cbe_codigo'];
}
  $sql_updates = "UPDATE categoriabebida set  cbe_nombre='".$valor['cbe_nombre']."'  WHERE cbe_codigo = '".$id_cates."'";
          $sql_updates = mysqli_query($con, $sql_updates);

     

  } else{
//if ( $valor['beb_nombre']!='') {

  /* Recuperar y almacenar el ID de la categoria*/
  $fetchw = mysqli_query($con,"SELECT * FROM categoriabebida where cbe_nombre = '".$valor['cbe_nombre']."'"); 
  while ($roww = mysqli_fetch_array($fetchw)) {
    $id_cates=$roww['cbe_codigo'];
}
            // $sql = "INSERT INTO bebida  (cbe_codigo,beb_nombre,beb_descripcion,beb_precio,beb_costo,beb_estado,beb_menu,beb_favorito,beb_control,beb_vender,flg_del)  VALUES ('";
            // foreach ($valor as $campo2 => $valor2){
            //   $campo2 == "flg_del" ? $sql.= $valor2."');" : $sql.= $valor2."','";
            // }
   // $result = mysqli_query($con, $sql);
 $valoresa='("'.$valor['cbe_nombre'].'","'.$valor['flg_del'].'"),';

//////// YA QUE TERMINA CON COMA CADA FILA, SE RESTA CON LA FUNCIÓN SUBSTR EN LA ULTIMA FILA /////////////////////
$valoresQq= substr($valoresa, 0, -1);
            
///////// 1 QUERY DE INSERCIÓN ////////////////////////////
 $sqlc = "INSERT INTO categoriabebida  (cbe_nombre,flg_del) 
          VALUES $valoresQq";
$sqlResc=$con->query($sqlc) or mysql_error();

          
          }
/* 1 FINALIZA VALIDACION UPDATE E INSERT A LA TABLA CATEGORIAbebidaS*/
    
/* 2 INICIA VALIDACION UPDATE E INSERT A LA TABLA bebidaS*/       
    if(mysqli_num_rows($results)) {  

  /* Recuperar y almacenar el ID de la categoria*/
  $fetch = mysqli_query($con,"SELECT * FROM categoriabebida where cbe_nombre = '".$valor['cbe_nombre']."'"); 
  while ($row = mysqli_fetch_array($fetch)) {
    $id_cate=$row['cbe_codigo'];
}

      $sql_update = "UPDATE bebida set  cbe_codigo='".$id_cate."',beb_descripcion='".$valor['beb_descripcion']."', beb_precio='".$valor['beb_precio']."', beb_costo='".$valor['beb_costo']."' , beb_estado='".(($valor['beb_estado']=='Si' OR $valor['beb_estado']=='SI' OR $valor['beb_estado']=='si')?('1'):('0'))."' , beb_menu='".(($valor['beb_menu']=='Si' OR $valor['beb_menu']=='SI'  OR $valor['beb_menu']=='si')?('1'):('0'))."' , beb_favorito='".(($valor['beb_favorito']=='Si' OR $valor['beb_favorito']=='SI' OR $valor['beb_favorito']=='si')?('1'):('0'))."' , beb_control='".(($valor['beb_control']=='Si' OR $valor['beb_control']=='SI' OR $valor['beb_control']=='si')?('1'):('0'))."' , beb_vender='".(($valor['beb_vender']=='Si' OR $valor['beb_vender']=='SI'  OR $valor['beb_vender']=='si')?('1'):('0'))."' WHERE beb_nombre = '".$valor['beb_nombre']."'";
          $sql_update = mysqli_query($con, $sql_update);

     

//          echo "<hr> <div class='col-xs-12'>
//      <div class='form-group'>";
//        echo "<strong><center>Error al importar el archivo.</center></strong>";
// echo "</div>
// </div>  ";
  //  unlink($destino);
                } else{

  /* Recuperar y almacenar el ID de la categoria*/
  $fetch = mysqli_query($con,"SELECT * FROM categoriabebida where cbe_nombre = '".$valor['cbe_nombre']."'"); 
  while ($row = mysqli_fetch_array($fetch)) {
    $id_cate=$row['cbe_codigo'];
}
            // $sql = "INSERT INTO bebida  (cbe_codigo,beb_nombre,beb_descripcion,beb_precio,beb_costo,beb_estado,beb_menu,beb_favorito,beb_control,beb_vender,flg_del)  VALUES ('";
            // foreach ($valor as $campo2 => $valor2){
            //   $campo2 == "flg_del" ? $sql.= $valor2."');" : $sql.= $valor2."','";
            // }
   // $result = mysqli_query($con, $sql);
 $valores='("'.$id_cate.'","'.$valor['beb_nombre'].'","'.$valor['beb_descripcion'].'","'.$valor['beb_precio'].'","'.$valor['beb_costo'].'","'.(($valor['beb_estado']=='Si' OR $valor['beb_estado']=='SI'  OR $valor['beb_estado']=='si')?('1'):('0')).'","'.(($valor['beb_menu']=='Si' OR $valor['beb_menu']=='SI'  OR $valor['beb_menu']=='si')?('1'):('0')).'","'.(($valor['beb_favorito']=='Si' OR $valor['beb_favorito']=='SI'  OR $valor['beb_favorito']=='si')?('1'):('0')).'","'.(($valor['beb_control']=='Si' OR $valor['beb_control']=='SI'  OR $valor['beb_control']=='si')?('1'):('0')).'","'.(($valor['beb_vender']=='Si' OR $valor['beb_vender']=='SI'  OR $valor['beb_vender']=='si')?('1'):('0')).'","'.$valor['flg_del'].'"),';

//////// YA QUE TERMINA CON COMA CADA FILA, SE RESTA CON LA FUNCIÓN SUBSTR EN LA ULTIMA FILA /////////////////////
$valoresQ= substr($valores, 0, -1);
            
///////// 1 QUERY DE INSERCIÓN ////////////////////////////
 $sql = "INSERT INTO bebida  (cbe_codigo,beb_nombre,beb_descripcion,beb_precio,beb_costo,beb_estado,beb_menu,beb_favorito,beb_control,beb_vender,flg_del) 
          VALUES $valoresQ";
$sqlRes=$con->query($sql) or mysql_error();

          
    
            
            if (!$result){ echo "Error al insertar registro ".$campo;$errores+=1;
  echo("");} 

  
    }
  /* 2 FINALIZA VALIDACION UPDATE E INSERT A LA TABLA bebidaS*/  
   } else{
   echo("<script>location.href = 'productoslistabebidas.php?categoriaproducto=".$_GET["categoriaproducto"]."?confirm-fail';</script>");

     }   
// PUEDE IR EL ELSE DE CAMPOS VACIOS

        }
          ///////////////////////////////////////////////////////////////////////// 
// echo "<hr> <div class='col-xs-12'>
//       <div class='form-group'>";
//         echo "<strong><center>ARCHIVO IMPORTADO CON EXITO, EN TOTAL $campo REGISTROS Y $errores ERRORES</center></strong>";
// echo "</div>
// </div>  ";
       echo("<script>location.href = 'productoslistabebidas.php?categoriaproducto=".$_GET["categoriaproducto"]."?confirm-ok';</script>");
              //Borramos el archivo que esta en el servidor con el prefijo cop_
          unlink($destino);


        }else{
        //  echo "Primero debes cargar el archivo con extencion .xlsx";
          echo("<script>location.href = 'productoslistabebidas.php?categoriaproducto=".$_GET["categoriaproducto"]."?confirm-fail';</script>");
         
        }
/*  0 finalizo valiadaciones de contenido del excel*/
      }
      
    ?>


<script src="js/jquery.min.js"></script>

<script type="text/javascript">



//para modal de quitar el modal de subida de productos
function CerrarModalimport(codigo){

   verDetalle(/cancel/);
  verDetalle2(/cancel/);
  $('ul li').removeClass('has-items');

}

//controlar extension de archivos, solo debe permitir xlsx
$(document).on('change','input[type="file"]',function(){      
    //  document.getElementById( '#tamanoArchivoe' ).style.display = 'none'; 
         
      var fileName = this.files[0].name;
      var fileSize = this.files[0].size;

        var ext = fileName.split('.');
                // ahora obtenemos el ultimo valor despues el punto
                // obtenemos el length por si el archivo lleva nombre con mas de 2 puntos
                ext = ext[ext.length-1];

        switch (ext) {
          case 'xlsx':
            $('#tamanoArchivook').text(parseInt(fileSize / 1024)+" KB en "+ext);
            $("#tamanoArchivook").css("display", "block");
          break;  
          
          default:
          $("#tamanoArchivoe").css("display", "block");
           myButton.disabled=true;
           // alert('El archivo no tiene la extensión adecuada');
             $('#tamanoArchivoe').text("Error en el formato del archivo. Por favor, asegúrese de usar el archivo descargado.");
            this.value = ''; // reset del valor
            this.files[0].name = '';
          break;  
        }
    });
</script>
