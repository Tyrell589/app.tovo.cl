<?php
include('conexion.php');

$dato = $_POST['dato'];
$categorias = $_POST['categorias'];
//$datos = $_POST['datos'];


//EJECUTAMOS LA CONSULTA DE BUSQUEDA or  bebida.beb_nombre LIKE '%$dato%'  and ordenproducto.orp_eliminadoporusuario=0 and orden.flg_del=1  
$moneda = mysql_query("SELECT * FROM variable WHERE  var_listarproinactivos=1 and var_codigo = 1");
$datolist=Obtenerlistarproductos($moneda['var_listarproinactivos']);





 $registro = mysql_query("SELECT *  FROM variable  INNER JOIN categoriaingrediente  INNER JOIN ingrediente  ON ingrediente.cin_codigo=categoriaingrediente.cin_codigo  where   ingrediente.ing_nombre LIKE '%$dato%'  and '$dato'!=''  and categoriaingrediente.cin_nombre LIKE '%$categorias%'   or  ingrediente.ing_nombre LIKE '%$dato%' and '$dato'!=''  and categoriaingrediente.cin_nombre LIKE '%$categorias%' and '$categorias'!=''  GROUP BY ingrediente.ing_nombre,  ingrediente.cin_codigo ORDER BY ingrediente.ing_nombre DESC");
$num_rows = mysql_num_rows($registro);


//include('verBotonesActDesac.php');
?>

<script>

  //$( "#ocultarBotonProductos" ).load(window.location.href + " #ocultarBotonProductos" );

</script>
<?php


//CREAMOS NUESTRA VISTA Y LA DEVOLVEMOS AL AJAX

echo '<table class="data    " ><thead>
<tr><th>Nombre</th><th>Unidad</th><th class="col-numeric ng-isolate-scope " ert-can="view_ingredients_cost">Costo</th></tr></thead>';
     
if(mysql_num_rows($registro)>0){
    while($registro2 = mysql_fetch_array($registro)){
echo '<tr class="ng-scope   " >
  

 <th onclick="location.href=\'ingredientes.php?categoriaingrediente='.$registro2['cin_codigo'].'&recordID='.$registro2['ing_codigo'].'\'" class="ng-binding ">'.((($registro2['ing_codigo']!="")?(''.ObtenerNombreIngrediente($registro2['ing_codigo']).''):(''))).'</th>

<td onclick="location.href=\'ingredientes.php?categoriaingrediente='.$registro2['cin_codigo'].'&recordID='.$registro2['ing_codigo'].'\'"><p class="ng-binding ">
'.((($registro2['uni_codigo']!="")?(''.ObtenerNombreUnidad($registro2['uni_codigo']).''):(''))).'
</p></td>';



echo'<td onclick="location.href=\'ingredientes.php?categoriaingrediente='.$registro2['cin_codigo'].'&recordID='.$registro2['ing_codigo'].'\'" class="col-numeric">'.((($registro2['ing_costo']!="")?(''.Obtenermonedas($moneda['var_moneda']).''.number_format($registro2['ing_costo'], 2, ',', '.').''):(''))).'</td>';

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