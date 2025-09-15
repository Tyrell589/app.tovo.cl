<?php require_once('Connections/conexion_restaurant.php'); ?>
<?php

if (($handle = @fopen("LPT2", "w")) === FALSE) {
    die('No se puedo Imprimir, Verifique su conexion con el Terminal');
}

$dato = "a  ";
fwrite($handle, chr(27) . chr(64)); //reinicio
fwrite($handle, chr(27) . chr(100) . chr(0)); //salto de linea VACIO
fwrite($handle, chr(27) . chr(33) . chr(8)); //negrita
fwrite($handle, chr(27) . chr(97) . chr(1)); //centrado
fwrite($handle, "--------------------------------");
fwrite($handle, " F A C T U R A");
fwrite($handle, chr(27) . chr(100) . chr(1)); //salto de linea
fwrite($handle, chr(27) . chr(32) . chr(3)); //ESTACIO ENTRE LETRAS
//fwrite($handle, "I. C. M. EL APOSENTO ALTO ");
fwrite($handle, chr(27) . chr(32) . chr(0)); //ESTACIO ENTRE LETRAS
fwrite($handle, chr(27) . chr(100) . chr(0)); //salto de linea VACIO
fwrite($handle, chr(27) . chr(33) . chr(8)); //negrita
fwrite($handle, chr(27) . chr(100) . chr(0)); //salto de linea VACIO
fwrite($handle, chr(27) . chr(100) . chr(1)); //salto de linea
fwrite($handle, chr(27) . chr(100) . chr(1)); //salto de linea
fwrite($handle, "-------------------------------");
fwrite($handle, chr(27) . chr(100) . chr(1)); //salto de linea
fwrite($handle, chr(27) . chr(100) . chr(1)); //salto de linea
fwrite($handle, "PALABRA A IMPRIMIT: " . $dato);
fwrite($handle, chr(27) . chr(100) . chr(1)); //salto de linea
fwrite($handle, "PALABRA A IMPRIMIT: " . $dato);
fwrite($handle, chr(27) . chr(100) . chr(1)); //salto de linea
fwrite($handle, "PALABRA A IMPRIMIT: " . $dato);
fwrite($handle, chr(27) . chr(100) . chr(1)); //salto de linea
fwrite($handle, "PALABRA A IMPRIMIT: " . $dato);
fwrite($handle, chr(27) . chr(100) . chr(1)); //salto de linea
fwrite($handle, "PALABRA A IMPRIMIT: " . $dato);
fwrite($handle, chr(27) . chr(100) . chr(1)); //salto de linea
fwrite($handle, "PALABRA A IMPRIMIT: " . $dato);
fwrite($handle, chr(27) . chr(100) . chr(1)); //salto de linea
fwrite($handle, chr(27) . chr(100) . chr(1)); //salto de linea
fwrite($handle, chr(27) . chr(100) . chr(1)); //salto de linea
fwrite($handle, chr(27) . chr(100) . chr(1)); //salto de linea
fwrite($handle, chr(10).chr(10).chr(10).chr(10).chr(10).chr(10).chr(29).chr(86).chr( 49).chr(12)); //Corte de papel
fwrite($handle, "NRO ticket: 220");
fwrite($handle, "NRO ticket: 220");
fwrite($handle, "NRO ticket: 220");
fwrite($handle, "NRO ticket: 220");
fwrite($handle, chr(10) . chr(10) . chr(10) . chr(10) . chr(29) . chr(86) . chr(49) . chr(12)); ////Corte de papel
fwrite($handle, "--------------------------------");
fwrite($handle, " F A C T U R A");
fwrite($handle, chr(10) . chr(10) . chr(10) . chr(10) . chr(10) . chr(29) . chr(86) . chr(49) . chr(12));

fclose($handle); // cierra el fichero PRN
$salida = shell_exec('lpr LPT2'); //lpr->puerto impresora, imprimir archivo PRN
 ?>