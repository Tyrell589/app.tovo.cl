  <ert-icon-button class="icon-print-control ng-isolate-scope " on-click="onIconPrintControlClick(table.sale)" title="Reimprimir Todo el Control de Mesa"><button  id="btnImprimircocall" class="button-icon"  data-orden="<?php echo $row_datosorden['ord_codigo']; ?>"><span class="icon"></span></button>
<script src="js/jquery-3.1.1.min.js"></script> 
<?php  do { ?><?php if ($row_datoscarritoSA > 0) { // Show if recordset not empty
$varDato_datoscarritoICA = "0";
if (isset($row_datosorden["ord_codigo"])) {
  $varDato_datoscarritoICA = $row_datosorden["ord_codigo"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritoICA = sprintf("SELECT   *
    FROM ordenproducto INNER JOIN plato 
            ON ordenproducto.pla_codigo = plato.pla_codigo
            INNER JOIN cocinas 
            ON plato.coc_codigo = cocinas.coc_codigo
            INNER JOIN impresoras 
            ON impresoras.coc_codigo = cocinas.coc_codigo
    
 WHERE ordenproducto.ord_codigo = '".$row_datosorden["ord_codigo"]."' AND impresoras.imp_nombre='".$row_datoscarritoSA['imp_nombre']."' and ordenproducto.orp_eliminadoporusuario=0 and ordenproducto.orp_impresion=0
union       
SELECT   *
    FROM ordenproducto INNER JOIN bebida 
            ON ordenproducto.beb_codigo = bebida.beb_codigo
            INNER JOIN cocinas 
            ON bebida.coc_codigo = cocinas.coc_codigo
            INNER JOIN impresoras 
            ON impresoras.coc_codigo = cocinas.coc_codigo
    
 WHERE ordenproducto.ord_codigo = '".$row_datosorden["ord_codigo"]."' AND impresoras.imp_nombre='".$row_datoscarritoSA['imp_nombre']."' and ordenproducto.orp_eliminadoporusuario=0 and ordenproducto.orp_impresion=0",GetSQLValueString($varDato_datoscarritoICA, "int"));
$datoscarritoICA = mysql_query($query_datoscarritoICA, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoICA = mysql_fetch_assoc($datoscarritoICA);
$totalRows_datoscarritoICA = mysql_num_rows($datoscarritoICA);


 ?>
 <!-- <div id="response-container" style="display: none"></div> -->
        <input id="nombreall<?php echo replace_specials_characters(str_replace(' ','',$row_datoscarritoSA['imp_nombre'])); ?>" type="text" autocomplete="on" class="form-control"
                            placeholder="Nombre de impresora" value="<?php echo $row_datoscarritoSA['imp_nombre']; ?>" style="display: none">
                            <input id="nombremesasall<?php echo replace_specials_characters(str_replace(' ','',$row_datoscarritoSA['imp_nombre'])); ?>" type="text" autocomplete="on" class="form-control"
                             value="<?php echo ObtenerNumeroMesa($row_datoscarritoSA['mes_codigo']); ?>"  style="display: none">
                              <textarea placeholder="Mensaje" id="mensajecocinasall<?php echo replace_specials_characters(str_replace(' ','',$row_datoscarritoSA['imp_nombre'])); ?>" cols="30" style="display: none"
                            rows="5" class="form-control"><?php echo ("".quitar_tildes($row_datoscarritoSA['coc_nombre'])."\n");?></textarea>
           <textarea placeholder="Mensaje" id="mensajeall<?php echo replace_specials_characters(str_replace(' ','',$row_datoscarritoSA['imp_nombre'])); ?>" cols="30" style="display: none"
                            rows="5" class="form-control"><?php

 $preciototal = 0.00;
 $preciocarro = 0;?>
<?php  do { ?>
<?php if ($row_datoscarritoICA > 0) { // Show if recordset not empty ?><?php 
 if ($row_datoscarritoICA['beb_codigo']!="") { echo ("\n".$row_datoscarritoICA['orp_cantidad']." ".quitar_tildes(ObtenerNombreBebida($row_datoscarritoICA['beb_codigo']))." ".$row_datoscarritoICA['orp_descripcion']."\n");} else  { echo ("\n".$row_datoscarritoICA['orp_cantidad']." ".quitar_tildes(ObtenerNombreProducto($row_datoscarritoICA['pla_codigo']))." ".$row_datoscarritoICA['orp_descripcion']."\n");
}?>
<?php 
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritoadicct = "SELECT * FROM adiciones WHERE adiciones.orp_codigo='".$row_datoscarritoICA['orp_codigo']."' and flg_del=1";
$datoscarritoadicct = mysql_query($query_datoscarritoadicct, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoadicct = mysql_fetch_assoc($datoscarritoadicct);
$totalRows_datoscarritoadicct = mysql_num_rows($datoscarritoadicct);
?>
<?php if ($row_datoscarritoadicct) {  do { ?>
<?php 
 echo (" -".$row_datoscarritoadicct['adi_cantidad']." ".quitar_tildes(ObtenerNombreIngrediente($row_datoscarritoadicct['ing_codigo']))."\n"); ?>
<?php } while ($row_datoscarritoadicct = mysql_fetch_assoc($datoscarritoadicct));}
    else  echo  "" ?>
<?php  if  ($row_datoscarritoICA['pla_codigo']!="") { $preciototal =  $preciototal +  $row_datoscarritoICA['orp_precio'];} else{$preciototal =  $preciototal +  $row_datoscarritoICA['orp_precio']; }?>
    <?php }
else{
?><?php

echo ("La mesa no contiene adiciones.\n");?><?php }?>
    <?php } while ($row_datoscarritoICA = mysql_fetch_assoc($datoscarritoICA));?></textarea>
   <button class="btn btn-warning btn-sm" id="btnLimpiarLogall<?php echo replace_specials_characters(str_replace(' ','',$row_datoscarritoSA['imp_nombre'])); ?>" style="display: none">Limpiar
                        log</button>
                    <pre id="estadoall<?php echo replace_specials_characters(str_replace(' ','',$row_datoscarritoSA['imp_nombre'])); ?>" style="display: none"></pre>

                    <?php }?><?php } while ($row_datoscarritoSA = mysql_fetch_assoc($datoscarritoSA));?></ert-icon-button>
        