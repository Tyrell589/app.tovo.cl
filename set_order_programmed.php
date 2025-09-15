<?php
require_once('Connections/conexion_restaurant.php');


// Verificar que se hayan enviado los valores
if (isset($_POST['fecha']) && isset($_POST['hora'])) {
    $_SESSION['ord_fechaprogramaonline'] = $_POST['fecha'];
    $_SESSION['ord_horaprogramaonline'] = $_POST['hora'];

    echo "Fecha y hora programada guardadas: " . $_SESSION['ord_fechaprogramaonline'] . " " . $_SESSION['ord_horaprogramaonline'];
} else {
    echo "Error: Fecha u hora no especificadas.";
}
