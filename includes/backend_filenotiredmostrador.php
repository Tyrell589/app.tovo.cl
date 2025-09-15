<?php
include_once(__DIR__ . '/../Connections/conexion.php');

// Verifica si el sonido del menú está activo
$sqlis = "SELECT var_menusonido FROM variable WHERE var_codigo = 1 AND var_menusonido = 1 OR var_menusonido = 0";
$resultis = mysqli_query($con, $sqlis) or die(mysqli_error($con));
$num_rowsis = mysqli_num_rows($resultis);

// Verifica si hay pedidos delivery en estado 5 y abiertos
$sqli = "SELECT * FROM orden WHERE ord_mostrador = 1 AND ord_mostradormenuonline = 1 AND ord_estado = 0 AND ord_estadomostrador = 5";
$resulti = mysqli_query($con, $sqli) or die(mysqli_error($con));
$num_rowsi = mysqli_num_rows($resulti);

// Siempre mostrar "Delivery", agregar contador solo si hay condiciones activas
echo "<span>Mostrador </span>";

if ($num_rowsis > 0 && $num_rowsi > 0) {
    $num_rows = $num_rowsi; // Ya está calculado
    echo "<span class='room-count status-occupied ng-binding ng-scope'  > $num_rows </span>";
}
?>
