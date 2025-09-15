<button  id="btnImprimircomanda" class="button-icon"  data-orden="<?php echo $row_datosorden['ord_codigo']; ?>"><span class="icon"></span></button>
<script src="js/jquery-3.1.1.min.js"></script> 
<!--  <div id="response-container" style="display: none"></div> -->
        <input id="nombre" type="text" autocomplete="on" class="form-control"
                            placeholder="Nombre de impresora" value="<?php if (isset($row_datosimpisdefaults['imp_isdefault'])) {?><?php echo $row_datosimpisdefaults['imp_nombre']; ?> <?php } else { ?><?php echo $row_datoscarritoSC['imp_nombre']; ?><?php }?>"  style="display: none">
<input id="nombremesas" type="text" autocomplete="on" class="form-control"
                             value="<?php echo ObtenerNumeroMesa($row_datoscarritoSC['mes_codigo']); ?>"  style="display: none">
           <textarea placeholder="Mensaje" id="mensajeclientes" cols="30"  style="display: none"
                            rows="5" class="form-control"><?php
 /* Empieza descuento */
if (isset($row_datosventasclientest['cli_codigo']) )
{
?>Cliente: <?php echo quitar_tildes(ObtenerNombresClient($row_datosventasclientest['cli_codigo']));?>

Telefono: <?php echo ObtenerNumeroTelefono($row_datosventasclientest["cli_codigo"]); ?>

Direccion: <?php echo quitar_tildes(ObtenerDireccion($row_datosventasclientest["cli_codigo"])); ?> <?php echo ObtenerNumero($row_datosventasclientest["cli_codigo"]); ?> <?php
 /* Empieza descuento */
if (isset($row_datosventasclientest['cli_piso']) )
{
?>Piso:<?php }
else{
?><?php }?> <?php echo ObtenerPiso($row_datosventasclientest["cli_codigo"]); ?><?php
 /* Empieza descuento */
if (isset($row_datosventasclientest['cli_barrio']) )
{
?>

<?php echo quitar_tildes(ObtenerBarrio($row_datosventasclientest["cli_codigo"])); ?><?php }
else{
?><?php }?><?php
 /* Empieza descuento */
if (isset($row_datosventasclientest['cli_comentario']) )
{
?>

<?php echo quitar_tildes($row_datosventasclientest["cli_comentario"]); ?><?php }
else{
?><?php }?>

<?php }
else{
?><?php }?></textarea>




<textarea placeholder="Mensaje" id="mensajecomanda" cols="30" style="display: none" rows="5" class="form-control">
<?php
$nombreImpresora = isset($row_datosimpisdefaults['imp_nombre']) ? strtolower($row_datosimpisdefaults['imp_nombre']) : '';
$anchoCaracteres = 42;
if (strpos($nombreImpresora, '58') !== false) $anchoCaracteres = 32;

$maxNombre = $anchoCaracteres === 32 ? 24 : 30;

$preciototalE = 0.00;

do {
    if ($row_datoscarritoI > 0) {
        $esPlato = ($row_datoscarritoI['pla_codigo'] != "");
        $nombreProducto = $esPlato
            ? quitar_tildes(ObtenerNombreProducto($row_datoscarritoI['pla_codigo']))
            : quitar_tildes(ObtenerNombreBebida($row_datoscarritoI['beb_codigo']));
        $precioUnit = $esPlato
            ? ObtenerNombrePrecio($row_datoscarritoI['pla_codigo'])
            : ObtenerNombrePrecioBebida($row_datoscarritoI['beb_codigo']);

        $cantidad = $row_datoscarritoI['orp_cantidad'];
        $subtotal = $row_datoscarritoI['orp_precio'];

        // Línea 1: cantidad y producto
        printf("%-3sx %s\n", $cantidad, substr($nombreProducto, 0, $maxNombre));

        // Línea 2: precio unitario y total
        printf("%-10s %s\n",
            $row_obtenervariable['var_moneda'] . number_format($precioUnit, 2, ',', '.'),
            $row_obtenervariable['var_moneda'] . number_format($subtotal, 2, ',', '.')
        );

        // Consulta adiciones
        mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
        $query_datoscarritoadic = "SELECT * FROM adiciones WHERE orp_codigo='".$row_datoscarritoI['orp_codigo']."' AND flg_del=1";
        $datoscarritoadic = mysql_query($query_datoscarritoadic, $conexion_restaurant);
        $row_datoscarritoadic = mysql_fetch_assoc($datoscarritoadic);

        $query_datoscarritoadicsuma = "SELECT SUM(adi_costo * adi_cantidad) AS suma FROM adiciones WHERE orp_codigo='".$row_datoscarritoI['orp_codigo']."' AND flg_del=1";
        $datoscarritoadicsuma = mysql_query($query_datoscarritoadicsuma, $conexion_restaurant);
        $row_datoscarritoadicsuma = mysql_fetch_assoc($datoscarritoadicsuma);

        $precioadiciones = isset($row_datoscarritoadicsuma['suma']) ? $row_datoscarritoadicsuma['suma'] : 0;

        // Imprimir adiciones
        if ($row_datoscarritoadic) {
            do {
                $adi_nombre = quitar_tildes(ObtenerNombreIngrediente($row_datoscarritoadic['ing_codigo']));
                $adi_cantidad = $row_datoscarritoadic['adi_cantidad'];
                $adi_precio = $row_datoscarritoadic['adi_costo'];
                $adi_total = $adi_precio * $adi_cantidad;

                // Línea 1: nombre + cantidad
                printf(" + %sx %s\n", $adi_cantidad, substr($adi_nombre, 0, $maxNombre));

                // Línea 2: precio unitario y total
                if ($adi_precio > 0) {
                    printf("%-10s %s\n",
                        $row_obtenervariable['var_moneda'] . number_format($adi_precio, 2, ',', '.'),
                        $row_obtenervariable['var_moneda'] . number_format($adi_total, 2, ',', '.')
                    );
                }
            } while ($row_datoscarritoadic = mysql_fetch_assoc($datoscarritoadic));
        }

        echo str_repeat('-', $anchoCaracteres) . "\n";

        $preciototalE += $subtotal + $precioadiciones;
    } else {
        echo "La mesa no contiene adiciones.\n";
    }
} while ($row_datoscarritoI = mysql_fetch_assoc($datoscarritoI));
?>
</textarea>



 <textarea placeholder="Mensaje" id="mensajetotal" cols="30"  style="display: none"
                            rows="5" class="form-control"><?php  
/*
  VALIDA LOS DESCUENTOS SI EXISTEN
*/

 $totalprop = (($preciototalE-$row_datosorden['ord_descuento']+$row_datosorden['ord_costoenvio'])*$row_obtenervariable['var_propina_porc']/100);?><?php   $IGVConstants = ($row_obtenervariable['var_igv']/100)+1;?><?php   $Subtotal = ($preciototalE-$row_datosorden['ord_descuento']+$row_datosorden['ord_costoenvio']+$totalprop)/$IGVConstants;?><?php   $IGV = ($preciototalE-$row_datosorden['ord_descuento']+$row_datosorden['ord_costoenvio']+$totalprop)-$Subtotal;?><?php 
echo ( "SUBTOTAL: ".$row_obtenervariable['var_moneda']."".number_format($preciototalE, 2, ',', '.')."\n");
?><?php
 /* Empieza descuento */
if (isset($row_datosorden['ord_descuento']) )
{
?>
<?php
if (isset($row_datosorden['ord_porcentaje']) )
{
?><?php echo ("DESCUENTO ".$row_datosorden['ord_porcentaje']."%: -");  ?><?php
}

?><?php echo ( "".$row_obtenervariable['var_moneda']."".number_format($row_datosorden['ord_descuento'], 2, ',', '.')."\n");  ?>
<?php
}
 /* Termina descuento */
?>
<?php
  /* Empieza costo envio  */
if (isset($row_datosorden['ord_costoenvio']) )
{
?>
<?php echo ( "COSTO ENVIO: ");  ?><?php echo ( "".$row_obtenervariable['var_moneda']."".number_format($row_datosorden['ord_costoenvio'], 2, ',', '.')."\n");  ?><?php
}
 /* Termina costo envio  */
?>
<?php
  /* Empieza propina */
if ($row_obtenervariable['var_propina']==1 && $row_datosorden['ord_delivery']==0 && $row_datosorden['ord_mostrador']==0)
{
?>
<?php echo ( "PROPINA SUGERIDA ".$row_obtenervariable['var_propina_porc']."%: ");  ?><?php echo ( "".$row_obtenervariable['var_moneda']."".number_format($totalprop, 2, ',', '.')."\n");  ?>
<?php
}
 /* Termina propina  */
?>
<?php
if ($row_obtenervariable['var_propina']==1 && $row_datosorden['ord_delivery']==0 && $row_datosorden['ord_mostrador']==0)
{
?><?php echo ("****TOTAL A PAGAR: ".$row_obtenervariable['var_moneda']."".number_format($preciototalE-$row_datosorden['ord_descuento']+$totalprop, 2, ',', '.')."\n"); ?><?php }
else{
?><?php echo ("****TOTAL A PAGAR: ".$row_obtenervariable['var_moneda']."".number_format($preciototalE-$row_datosorden['ord_descuento']+$row_datosorden['ord_costoenvio'], 2, ',', '.')."\n"); ?><?php }?></textarea>
   <button class="btn btn-warning btn-sm" id="btnLimpiarLog"  style="display: none">Limpiar
                        log</button>
                    <pre id="estado"  style="display: none"></pre>