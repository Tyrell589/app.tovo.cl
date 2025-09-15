<?php
include('conexion.php');

$dato = $_POST['dato'];
$categorias = $_POST['categorias'];
//$datos = $_POST['datos'];


//EJECUTAMOS LA CONSULTA DE BUSQUEDA or  bebida.beb_nombre LIKE '%$dato%'  and ordenproducto.orp_eliminadoporusuario=0 and orden.flg_del=1  
$moneda = mysql_query("SELECT * FROM variable WHERE  var_listarproinactivos=1 and var_codigo = 1");
$datolist=Obtenerlistarproductos($moneda['var_listarproinactivos']);




if(mysql_num_rows($moneda)>0){
    while($registro22 = mysql_fetch_array($moneda)){
 $registro = mysql_query("SELECT *  FROM variable  INNER JOIN categoriabebida  INNER JOIN bebida  ON bebida.cbe_codigo=categoriabebida.cbe_codigo  where   bebida.beb_nombre LIKE '%$dato%'  and '$dato'!=''  and categoriabebida.cbe_nombre LIKE '%$categorias%'   or  bebida.beb_nombre LIKE '%$dato%' and '$dato'!='' and categoriabebida.cbe_nombre LIKE '%$categorias%' and '$categorias'!=''  GROUP BY bebida.beb_nombre,  bebida.cbe_codigo ORDER BY bebida.beb_nombre DESC");
$num_rows = mysql_num_rows($registro);
  }
}else{
  $registro = mysql_query("SELECT *  FROM variable  INNER JOIN categoriabebida  INNER JOIN bebida  ON bebida.cbe_codigo=categoriabebida.cbe_codigo  where   bebida.beb_nombre LIKE '%$dato%'  and '$dato'!=''  and categoriabebida.cbe_nombre LIKE '%$categorias%'  and beb_estado=1   or  bebida.beb_nombre LIKE '%$dato%' and '$dato'!='' and categoriabebida.cbe_nombre LIKE '%$categorias%' and '$categorias'!=''   and beb_estado=1   GROUP BY bebida.beb_nombre,  bebida.cbe_codigo ORDER BY bebida.beb_nombre DESC");
$num_rows = mysql_num_rows($registro);
    
}

//include('verBotonesActDesac.php');
?>

<script>

  //$( "#ocultarBotonProductos" ).load(window.location.href + " #ocultarBotonProductos" );

</script>
<?php


//CREAMOS NUESTRA VISTA Y LA DEVOLVEMOS AL AJAX

echo '<form method="post"><div class="button-container"><button class="button button-light ng-binding "  type="submit" name="updateoff" disabled id="divbtnproductoslistaoffcheck"><span class="icon icon-x"></span> <span>Desactivar Productos</span></button> <button class="button button-action ng-binding " type="submit" name="update"  disabled id="divbtnproductoslistaoncheck" ><span class="icon icon-check"></span> <span>Activar Productos</span></button> </div>
<table class="data    " ng-show="showTable()"><thead><tr><th>Cód.</th><th>Bebidas</th><th class="col-numeric ng-isolate-scope " ert-can="view_products_cost">Costo</th><th class="col-numeric ng-isolate-scope " ert-can="view_products_cost">Margen</th><th class="col-numeric">Precio</th><th class="col-numeric">Fav.</th><th class="col-icon"><ert-table-options-menu class="ng-isolate-scope "><div class="data-menu    " ng-class="{ open: active }"><button class="button-icon button-simple dropdown-toggle" data-toggle="dropdown" aria-expanded="true"><span class="icon icon-menu"></span></button><ng-transclude><dl class="ng-scope "><dt>Opciones</dt><dd><label class="checkbox"><input onclick="verDetalleAllProd(/1/)"  '.((Obtenerlistarproductos($moneda['var_listarproinactivos'])==1)?('checked'):('')).' type="checkbox" class="ng-untouched  ng-valid   ng-dirty ng-valid-parse   ng-empty  "> <span>Mostrar productos inactivos</span></label></dd><dd><label class="checkbox"><input   type="checkbox" class="check ng-untouched  ng-valid   ng-dirty ng-valid-parse   ng-empty  "> <span>Seleccionar todos</span></label></dd></dl></ng-transclude></div></ert-table-options-menu></th></tr></thead>';
     
if(mysql_num_rows($registro)>0){
    while($registro2 = mysql_fetch_array($registro)){
echo '<tr class="ng-scope  '.(($registro2['beb_estado']==1)?(''):('inactive')).' " >
  

 <th onclick="location.href=\'productoslista.php?categoriaproducto='.$registro2['cbe_codigo'].'&recordID='.$registro2['beb_codigo'].'\'" class="ng-binding ">'.$registro2['beb_codigo'].'</th>
<td onclick="location.href=\'productoslista.php?categoriaproducto='.$registro2['cbe_codigo'].'&recordID='.$registro2['beb_codigo'].'\'"><p class="ng-binding ">
'.((($registro2['beb_codigo']!="")?(''.ObtenerNombreBebida($registro2['beb_codigo']).''):(''))).'
</p></td>';

$datosingredientesproductos = mysql_query("SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE beb_codigo='".$registro2['beb_codigo']."'");
 $sumita = 0;
while($mostrardatosingredientesproductos = mysql_fetch_array($datosingredientesproductos)){
$sumita =  $sumita + $mostrardatosingredientesproductos['ipr_cantidad']*$mostrardatosingredientesproductos['ing_costo'];   
}


echo'<td onclick="location.href=\'productoslista.php?categoriaproducto='.$registro2['cbe_codigo'].'&recordID='.$registro2['beb_codigo'].'\'" class="col-numeric">'.((isset($registro2['beb_costo'])?(''.Obtenermonedas($moneda['var_moneda']).''.number_format($registro2['beb_costo'], 2, ',', '.').''):(''.(($sumita==0)?(''):(''.number_format($sumita, 2, ',', '.').'')).''))).'</td>';


echo '<td onclick="location.href=\'productoslista.php?categoriaproducto='.$registro2['cbe_codigo'].'&recordID='.$registro2['beb_codigo'].'\'" class="col-numeric">'.((isset($registro2['beb_costo'])?(''.Obtenermonedas($moneda['var_moneda']).''.number_format($registro2['beb_precio']-$registro2['beb_costo'], 2, ',', '.').''):(''.Obtenermonedas($moneda['var_moneda']).''.number_format($registro2['beb_precio']-$sumita, 2, ',', '.').''))).'</td>';


 echo '<td onclick="location.href=\'productoslista.php?categoriaproducto='.$registro2['cbe_codigo'].'&recordID='.$registro2['beb_codigo'].'\'" class="col-numeric"><strong class="ng-binding ">'.Obtenermonedas($moneda['var_moneda']).''.((($registro2['beb_codigo']!="")?(''.$registro2['beb_precio'].''):(''))).'</strong></td>
<td onclick="location.href=\'productoslista.php?categoriaproducto='.$registro2['cbe_codigo'].'&recordID='.$registro2['beb_codigo'].'\'" class="col-numeric"><button class="button-icon button-simple" data-toggle="tab" onclick="verDetalleAddFavoritop(/'.$registro2['beb_codigo'].'/)" id="cambiarcssgrillap" title="Agregar a Favoritos"><span class="icon icon-star '.(($registro2['beb_favorito']==1)?('full active'):('')).'"></span></button></td><td class="col-icon"><label class="checkbox"><input type="checkbox" value="'.$registro2['beb_codigo'].'" name="actualizar[]" id="selecionall" class="seleccion ng-pristine  ng-untouched  ng-valid  ng-not-empty selecta" > <span></span></label></td>
';


    }
     echo         '</tr></tbody></table>';
}else{
    // echo '<tr>
    //             <td colspan="6">No se encontraron resultados</td>
    //         </tr>';
}
 //echo         '</form>';
?>


<script>


$('.check:checkbox').click(function () {
    var checked = !$(this).data('checked');
    $('.seleccion:checkbox').prop('checked', checked);
   // $('.delete:button').prop('disabled', !checked)
    $(this).data('checked', checked);
    if (checked == true) {
        $(this).val('Uncheck All');
        $('#divbtnproductoslistaoncheck').prop('disabled', $('.seleccion:checkbox:checked').length == 0)
     $('#divbtnproductoslistaoffcheck').prop('disabled', $('.seleccion:checkbox:checked').length == 0)
    } else if (checked == false) {
        $(this).val('Check All');
        $('#divbtnproductoslistaoncheck').prop('disabled', $('.seleccion:checkbox:checked').length == 0)
     $('#divbtnproductoslistaoffcheck').prop('disabled', $('.seleccion:checkbox:checked').length == 0)
    }
});


$('.seleccion:checkbox').change(function () {
    $('#divbtnproductoslistaoncheck').prop('disabled', $('.seleccion:checkbox:checked').length == 0)
     $('#divbtnproductoslistaoffcheck').prop('disabled', $('.seleccion:checkbox:checked').length == 0)
})



</script>