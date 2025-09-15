<?php require_once('Connections/conexion_restaurant.php'); ?>
<?php require_once('funciones.php'); ?>
<?php include('csv.php') ?>
<?php 
$csv = new csv(); 
 ?>

<?php if (isset($_POST['sub']))
{


$status = 0;
$status = $csv->import($_FILES['archivo']['tmp_name'], 'plato');


if ($status == 1) {
  echo '<br>';
	echo '<div class="ten columns" >';
	alert_box("succes","Los datos fueron cargados exitosamente", $table);
	echo '</div> ';
}else 
{

  echo '<br>';
  echo '<div class="ten columns" >';
	alert_box("alert","Error en la fuente de datos, no es posible realizar la carga", $table);
  echo '</div> ';
}
} 
?>
<div class="row">
  <div class="twelve columns" >

    <div class="five columns">
      <fieldset>
    <legend>Cargar Fuente </legend>
    <form method="post" enctype="multipart/form-data">    
    <input class = "form-control" type="file" id="archivo" name="archivo">
    <br><br>
    <input class = "button" type="submit" name="sub" value="Importar">
    <input class = "button" type="submit" name="eliminar" value="Eliminar">
   
</form>
</fieldset>

    </div>
   
    
  </div>
</div>
