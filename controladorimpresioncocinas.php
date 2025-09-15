<button  id="btnImprimircoc" class="button-icon"  data-orden="<?php echo $row_datosorden['ord_codigo']; ?>"><span class="icon"></span></button>
<script src="js/jquery-3.1.1.min.js"></script> 
<?php  do { ?><?php if ($row_datoscarritoS > 0) { // Show if recordset not empty
$varDato_datoscarritoIC = "0";
if (isset($row_datosorden["ord_codigo"])) {
  $varDato_datoscarritoIC = $row_datosorden["ord_codigo"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritoIC = sprintf("SELECT   *
    FROM ordenproducto INNER JOIN plato 
            ON ordenproducto.pla_codigo = plato.pla_codigo
            INNER JOIN cocinas 
            ON plato.coc_codigo = cocinas.coc_codigo
            INNER JOIN impresoras 
            ON impresoras.coc_codigo = cocinas.coc_codigo
    
 WHERE ordenproducto.ord_codigo = '".$row_datosorden["ord_codigo"]."' AND impresoras.imp_nombre='".$row_datoscarritoS['imp_nombre']."' and ordenproducto.orp_eliminadoporusuario=0 and ordenproducto.orp_impresion=0 and ordenproducto.orp_impresionall=0
union       
SELECT   *
    FROM ordenproducto INNER JOIN bebida 
            ON ordenproducto.beb_codigo = bebida.beb_codigo
            INNER JOIN cocinas 
            ON bebida.coc_codigo = cocinas.coc_codigo
            INNER JOIN impresoras 
            ON impresoras.coc_codigo = cocinas.coc_codigo
    
 WHERE ordenproducto.ord_codigo = '".$row_datosorden["ord_codigo"]."' AND impresoras.imp_nombre='".$row_datoscarritoS['imp_nombre']."' and ordenproducto.orp_eliminadoporusuario=0 and ordenproducto.orp_impresion=0  and ordenproducto.orp_impresionall=0",GetSQLValueString($varDato_datoscarritoIC, "int"));
$datoscarritoIC = mysql_query($query_datoscarritoIC, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoIC = mysql_fetch_assoc($datoscarritoIC);
$totalRows_datoscarritoIC = mysql_num_rows($datoscarritoIC);


 ?>
 <!-- <div id="response-container" style="display: none"></div> -->
        <input id="nombre<?php echo replace_specials_characters(str_replace(' ','',$row_datoscarritoS['imp_nombre'])); ?>" type="text" autocomplete="on" class="form-control"
                            placeholder="Nombre de impresora" value="<?php echo $row_datoscarritoS['imp_nombre']; ?>" style="display: none">
                            <input id="nombremesas<?php echo replace_specials_characters(str_replace(' ','',$row_datoscarritoS['imp_nombre'])); ?>" type="text" autocomplete="on" class="form-control"
                             value="<?php echo ObtenerNumeroMesa($row_datoscarritoS['mes_codigo']); ?>"  style="display: none">
                              <textarea placeholder="Mensaje" id="mensajecocinas<?php echo replace_specials_characters(str_replace(' ','',$row_datoscarritoS['imp_nombre'])); ?>" cols="30" style="display: none"
                            rows="5" class="form-control"><?php echo ("".quitar_tildes($row_datoscarritoS['coc_nombre'])."\n");?></textarea>
           <textarea placeholder="Mensaje" id="mensaje<?php echo replace_specials_characters(str_replace(' ','',$row_datoscarritoS['imp_nombre'])); ?>" cols="30" style="display: none"
                            rows="5" class="form-control"><?php

 $preciototal = 0.00;
 $preciocarro = 0;?>
<?php  do { ?>
<?php if ($row_datoscarritoIC > 0) { // Show if recordset not empty ?><?php 
 if ($row_datoscarritoIC['beb_codigo']!="") { echo ("\n".$row_datoscarritoIC['orp_cantidad']." ".quitar_tildes(ObtenerNombreBebida($row_datoscarritoIC['beb_codigo']))." ".$row_datoscarritoIC['orp_descripcion']."\n");} else  { echo ("\n".$row_datoscarritoIC['orp_cantidad']." ".quitar_tildes(ObtenerNombreProducto($row_datoscarritoIC['pla_codigo']))." ".$row_datoscarritoIC['orp_descripcion']."\n");
}?>
<?php 
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritoadicc = "SELECT * FROM adiciones WHERE adiciones.orp_codigo='".$row_datoscarritoIC['orp_codigo']."' and flg_del=1";
$datoscarritoadicc = mysql_query($query_datoscarritoadicc, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoadicc = mysql_fetch_assoc($datoscarritoadicc);
$totalRows_datoscarritoadicc = mysql_num_rows($datoscarritoadicc);
?>
<?php if ($row_datoscarritoadicc) {  do { ?>
<?php 
 echo (" -".$row_datoscarritoadicc['adi_cantidad']." ".quitar_tildes(ObtenerNombreIngrediente($row_datoscarritoadicc['ing_codigo']))."\n"); ?>
<?php } while ($row_datoscarritoadicc = mysql_fetch_assoc($datoscarritoadicc));}
    else  echo  "" ?>
<?php  if  ($row_datoscarritoIC['pla_codigo']!="") { $preciototal =  $preciototal +  $row_datoscarritoIC['orp_precio'];} else{$preciototal =  $preciototal +  $row_datoscarritoIC['orp_precio']; }?>
    <?php }
else{
?><?php

echo ("Ya se imprmieron los pedidos. Si desea reimprimir vuelva realizarlo con el boton Reimprimir.\n");?><?php }?>
    <?php } while ($row_datoscarritoIC = mysql_fetch_assoc($datoscarritoIC));?></textarea>
   <button class="btn btn-warning btn-sm" id="btnLimpiarLog<?php echo replace_specials_characters(str_replace(' ','',$row_datoscarritoS['imp_nombre'])); ?>" style="display: none">Limpiar
                        log</button>
                    <pre id="estado<?php echo replace_specials_characters(str_replace(' ','',$row_datoscarritoS['imp_nombre'])); ?>" style="display: none"></pre>

                    <?php }?><?php } while ($row_datoscarritoS = mysql_fetch_assoc($datoscarritoS));?>