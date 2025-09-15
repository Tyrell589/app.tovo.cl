<?php
require_once('Connections/conexion_restaurant.php');

// Verificar que se haya enviado el tipo de pedido
if (isset($_POST['ord_mostrador'])) {
    $_SESSION['ord_mostrador'] = (int) $_POST['ord_mostrador'];

    // Debug de la sesión
    echo "Tipo de entrega actualizado: " . $_SESSION['ord_mostrador'] . "";
   // echo "Session ID: " . session_id() . "<br>";
    //print_r($_SESSION);
    exit;
} else {
    echo "Error: Tipo de entrega no especificado.";
}
?>
