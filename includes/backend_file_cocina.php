<?php
include('../Connections/conexion.php');

if (!isset($_SESSION)) {
    session_start();
}
$usuario_id = isset($_SESSION['MM_IdUsuario']) ? intval($_SESSION['MM_IdUsuario']) : 0;
if ($usuario_id <= 0) exit; // Usuario no válido
// Obtener la zona horaria desde la tabla 'variable'
// Obtener la zona horaria desde la tabla 'variable'
$query_datoszonahoraria = "SELECT var_timezone FROM variable WHERE var_codigo = 1";
$resultado = mysqli_query($con, $query_datoszonahoraria) or die(mysqli_error($con));

// Verificar si se obtuvo el resultado
if ($row_datoszonahoraria = mysqli_fetch_assoc($resultado)) {
    // Establecer la zona horaria directamente en PHP
    date_default_timezone_set($row_datoszonahoraria['var_timezone']);

    // Debug: Mostrar la zona horaria configurada
   
} else {
    // Si no se encontró la zona horaria, establecer una por defecto
   
}


// 1. Obtener configuración activa desde kdscocina del usuario
$query_conf = "SELECT * FROM kdscocina WHERE kds_codigo = $usuario_id";
$res_conf = mysqli_query($con, $query_conf) or die(mysqli_error($con));

if ($row_conf = mysqli_fetch_assoc($res_conf)) {
    $cocina = intval($row_conf['cocina']);
    $barra = intval($row_conf['barra']);
} else {
    exit;
}

// 2. Armar consulta de productos con sonido pendiente
$query = "
SELECT o.orp_codigo, o.mes_codigo, m.mes_numero
FROM ordenproducto o
INNER JOIN mesa m ON o.mes_codigo = m.mes_codigo
LEFT JOIN plato p ON o.pla_codigo = p.pla_codigo
LEFT JOIN bebida b ON o.beb_codigo = b.beb_codigo
WHERE o.orp_sonido = 1
  AND o.orp_estado = 0
  AND o.orp_eliminadoporusuario = 0
  AND m.mes_estado != 1
";

if ($cocina == 1 && $barra == 0) {
    $query .= " AND o.pla_codigo IS NOT NULL AND p.pla_cocina = 1";
} elseif ($cocina == 0 && $barra == 1) {
    $query .= " AND o.beb_codigo IS NOT NULL AND b.beb_cocina = 1";
} elseif ($cocina == 1 && $barra == 1) {
    $query .= " AND (
        (o.pla_codigo IS NOT NULL AND p.pla_cocina = 1)
        OR
        (o.beb_codigo IS NOT NULL AND b.beb_cocina = 1)
    )";
} else {
    exit;
}

$res = mysqli_query($con, $query) or die(mysqli_error($con));

$mesa_con_productos = false; // Variable para saber si la mesa tiene productos
$num_productos = 0; // Contador de productos
$mesa_codigo = null; // Para almacenar el código de la mesa
$mes_numero = null; // Para almacenar el número de la mesa
$mesas_procesadas = []; // Array para almacenar las mesas ya procesadas

// 3. Iterar sobre todas las mesas
while ($row = mysqli_fetch_assoc($res)) {
    $mesa_codigo = $row['mes_codigo'];
    $mes_numero = $row['mes_numero'];

    // Si la mesa ya ha sido procesada, continuar con la siguiente iteración
    if (in_array($mesa_codigo, $mesas_procesadas)) {
        continue;
    }

    // Verificamos cuántos productos tiene la mesa
    $check_mesa = "SELECT COUNT(*) as total_productos 
                   FROM ordenproducto o
                   WHERE o.mes_codigo = $mesa_codigo 
                   AND o.orp_sonido = 1";
    $res_check = mysqli_query($con, $check_mesa) or die(mysqli_error($con));

    $row_check = mysqli_fetch_assoc($res_check);
    $num_productos = $row_check['total_productos'];

    if ($num_productos > 0) {
        $mesa_con_productos = true; // La mesa tiene productos
    }

    // 4. Obtener la fecha de modificación de la mesa
    $query_fecha_modificacion = "SELECT mes_fechamodificacion FROM mesa WHERE mes_codigo = $mesa_codigo";
    $res_fecha_mod = mysqli_query($con, $query_fecha_modificacion) or die(mysqli_error($con));

    $row_fecha_mod = mysqli_fetch_assoc($res_fecha_mod);
    $fecha_modificacion = $row_fecha_mod['mes_fechamodificacion'];

    // 5. Verificar si han pasado más de un minuto desde la fecha de modificación
    // Verificar la zona horaria activa en PHP
    date_default_timezone_set($row_datoszonahoraria['var_timezone']);
    $fecha_actual = new DateTime(); // Fecha y hora actual
    $fecha_modificacion = new DateTime($fecha_modificacion); // Convertimos la fecha de modificación
    $intervalo = $fecha_actual->diff($fecha_modificacion); // Calculamos la diferencia
// Debug: Mostrar las fechas en consola
// echo "
// <script>
// console.log('🔎 DEBUG - Fecha actual: " . $fecha_actual->format('Y-m-d H:i:s') . "');
// console.log('🔎 DEBUG - Fecha de modificación: " . $fecha_modificacion->format('Y-m-d H:i:s') . "');
// console.log('🔎 DEBUG - Intervalo: " . $intervalo->i . " minutos, " . $intervalo->s . " segundos');
// </script>
// ";

    // Si la diferencia es mayor a 3 minuto, emitimos un sonido diferente
    if ($intervalo->i > 3) {
        // Si han pasado más de un minuto, suena 'alert_kds.mp3'
        $sonido = 'sounds/alert_kds.mp3';
    } else {
        // Si no, suena 'ding_dong.mp3'
        $sonido = 'sounds/ding_dong.mp3';
    }

    // 6. Resetear orp_sonido solo de los productos mostrados
    $update = "
    UPDATE ordenproducto o
    LEFT JOIN plato p ON o.pla_codigo = p.pla_codigo
    LEFT JOIN bebida b ON o.beb_codigo = b.beb_codigo
    INNER JOIN mesa m ON o.mes_codigo = m.mes_codigo
    INNER JOIN orden ord ON ord.ord_codigo = o.ord_codigo
    SET o.orp_sonido = 0
    WHERE o.orp_sonido = 1
      AND o.orp_estado = 0
      AND o.orp_eliminadoporusuario = 0
      AND m.mes_estado != 1
    ";

    if ($cocina == 1 && $barra == 0) {
        $update .= " AND o.pla_codigo IS NOT NULL AND p.pla_cocina = 1";
    } elseif ($cocina == 0 && $barra == 1) {
        $update .= " AND o.beb_codigo IS NOT NULL AND b.beb_cocina = 1";
    } elseif ($cocina == 1 && $barra == 1) {
        $update .= " AND (
            (o.pla_codigo IS NOT NULL AND p.pla_cocina = 1)
            OR
            (o.beb_codigo IS NOT NULL AND b.beb_cocina = 1)
        )";
    }

    mysqli_query($con, $update) or die(mysqli_error($con));

    // 7. Emitir el sonido y mostrar la mesa, solo una vez por mesa
    echo "
    <div class='toast-container'>
        <div class='toast' id='toast_$mesa_codigo'>
           <div class='toast-content success ' ><p class='toast-text ng-binding '>Se añadieron productos a la mesa</p><div class='toast-actions'><a class='link ng-binding ' ng-show='showUndoButton'>$mes_numero</a></div>
            <audio id='clicked_$mesa_codigo'  preload='auto'  autoplay hidden='true'>
                <source src='" . $sonido . "' type='audio/mpeg'>
            </audio>
        </div>
    </div>
    <script type='text/javascript'>
        window.onload = function() {
            var audio = document.getElementById('clicked_$mesa_codigo');
            var toast = document.getElementById('toast_$mesa_codigo');
         
            audio.play(); // Reproducir el sonido correspondiente
        }
    </script>";

    // Añadir la mesa a la lista de procesadas
    $mesas_procesadas[] = $mesa_codigo;
}
?>
