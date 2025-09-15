 <?php require_once('Connections/conexion_restaurant.php'); ?>
<?php
if (!function_exists("GetSQLValueString")) {
function GetSQLValueString($theValue, $theType, $theDefinedValue = "", $theNotDefinedValue = "") 
{
  if (PHP_VERSION < 6) {
    $theValue = get_magic_quotes_gpc() ? stripslashes($theValue) : $theValue;
  }

  $theValue = function_exists("mysql_real_escape_string") ? mysql_real_escape_string($theValue) : mysql_escape_string($theValue);

  switch ($theType) {
    case "text":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;    
    case "long":
    case "int":
      $theValue = ($theValue != "") ? intval($theValue) : "NULL";
      break;
    case "double":
      $theValue = ($theValue != "") ? doubleval($theValue) : "NULL";
      break;
    case "date":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;
    case "defined":
      $theValue = ($theValue != "") ? $theDefinedValue : $theNotDefinedValue;
      break;
  }
  return $theValue;
}
}

//MOSTRAR LA VARIABLE DE PEDIDOS delayedS 07/01/2024
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosvariabless = sprintf("SELECT * FROM variable WHERE var_codigo = 1");
$datosvariabless = mysql_query($query_datosvariabless, $conexion_restaurant) or die(mysql_error());
$row_datosvariabless = mysql_fetch_assoc($datosvariabless);
$totalRows_datosvariabless = mysql_num_rows($datosvariabless);
///MOSTRAR LA VARIABLE DE PEDIDOS delayedS 07/01/2024

?>
<?php 
// Conexión a base de datos
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);

$usuarioId = $_SESSION['MM_IdUsuario'];

// Obtener filtros de bd
$queryFiltros = "SELECT * FROM kdscocina WHERE kds_codigo = $usuarioId";
$resultFiltros = mysql_query($queryFiltros, $conexion_restaurant);
$filtros = mysql_fetch_assoc($resultFiltros);

// Variables iniciales
$retrasoPermitido = $row_datosvariabless['var_retrasapedidos'];

// Captura de filtros enviados por GET
// Asignar variables
$pending = (int)$filtros['pending'];
$inProgress = (int)$filtros['in_progress'];
$done = (int)$filtros['done'];

$eat_in = (int)$filtros['eat_in'];
$delivery = (int)$filtros['delivery'];
$takeaway = (int)$filtros['takeaway'];

$cocina = (int)$filtros['cocina'];
$barra = (int)$filtros['barra'];

$closed_sells = (int)$filtros['closed_sells'];
$show_all = (int)$filtros['show_all'];

$on_time = (int)$filtros['on_time'];
$delayed = (int)$filtros['delayed'];
$very_delayed = (int)$filtros['very_delayed'];

$mostrarTodos = false;
$opcionesTiempo = [];
$opcionesPreparacion = [];


// Debug: Verificar filtros capturados
// echo '<pre>';
// echo "Filtros: ";
// print_r([
//     'pending' => $pending,
//     'inProgress' => $inProgress,
//     'done' => $done,
//     'eat_in' => $eat_in,
//     'delivery' => $delivery,
//     'takeaway' => $takeaway,
//     'cocina' => $cocina,
//     'barra' => $barra
// ]);
// echo '</pre>';

// Filtros de tiempo

$fechaActualPrepa = new DateTime("now");
$fechaActualFormattePrepa = $fechaActualPrepa->format('Y-m-d H:i:s');

// Filtros de tiempo
if (isset($filtros['on_time'], $filtros['delayed'], $filtros['very_delayed']) 
    && $filtros['on_time'] == 1 && $filtros['delayed'] == 1 && $filtros['very_delayed'] == 1) {
    $mostrarTodos = true;
} else {
    if (isset($filtros['on_time']) && $filtros['on_time'] == 1) {
        $opcionesTiempo[] = "TIMESTAMPDIFF(MINUTE, mesa.mes_fechamodificacion, '$fechaActualFormattePrepa') < $retrasoPermitido";
    }
    if (isset($filtros['delayed']) && $filtros['delayed'] == 1) {
        $opcionesTiempo[] = "(TIMESTAMPDIFF(MINUTE, mesa.mes_fechamodificacion, '$fechaActualFormattePrepa') >= $retrasoPermitido AND TIMESTAMPDIFF(MINUTE, mesa.mes_fechamodificacion, '$fechaActualFormattePrepa') <= ($retrasoPermitido + $retrasoPermitido))";
    }
    if (isset($filtros['very_delayed']) && $filtros['very_delayed'] == 1) {
        $opcionesTiempo[] = "TIMESTAMPDIFF(MINUTE, mesa.mes_fechamodificacion, '$fechaActualFormattePrepa') > ($retrasoPermitido + $retrasoPermitido)";
    }
}

// Filtros de estado de preparación (solo usar orp_preparacion)
if ($pending == 1) {
    $opcionesPreparacion[] = "ordenproducto.orp_preparacion = 0";
}
if ($inProgress == 1) {
    $opcionesPreparacion[] = "ordenproducto.orp_preparacion = 1";
}
if ($done == 1) {
    $opcionesPreparacion[] = "ordenproducto.orp_preparacion = 2";
}

// Filtrar por categorías de mesa (delivery, takeaway, eat_in)
$categoriaMesaFiltro = [];
if ($delivery == 1) {
    $categoriaMesaFiltro[] = "mesa.cme_codigo = 99";
}
if ($takeaway == 1) {
    $categoriaMesaFiltro[] = "mesa.cme_codigo = 120";
}
if ($eat_in == 1) {
    $categoriaMesaFiltro[] = "mesa.cme_codigo NOT IN (99, 120)";
}

// Filtrar por cocina o barra
$cocinaFiltro = [];
if ($cocina == 1) {
    $cocinaFiltro[] = "plato.pla_cocina = 1"; // Filtro cocina
}
if ($barra == 1) {
    $cocinaFiltro[] = "bebida.beb_cocina = 1"; // Filtro barra
}

// Validación para evitar consulta vacía salvo que show_all o closed_sells estén activos
if (!$mostrarTodos && !$show_all && !$closed_sells && empty($opcionesTiempo) && empty($opcionesPreparacion) && empty($categoriaMesaFiltro) && empty($cocinaFiltro)) {
    return;
}


// Crear combinaciones correctas
$filtrosCombinados = [];

if ($mostrarTodos) {
    // Si mostrarTodos, no filtrar por tiempos, preparación, categoría ni cocina/barra
} else {
    if (!empty($opcionesTiempo) && !empty($opcionesPreparacion)) {
        foreach ($opcionesPreparacion as $prep) {
            foreach ($opcionesTiempo as $tiempo) {
                $filtrosCombinados[] = "($prep AND $tiempo)";
            }
        }
    } elseif (!empty($opcionesPreparacion)) {
        $filtrosCombinados[] = "(" . implode(" OR ", $opcionesPreparacion) . ")";
    } elseif (!empty($opcionesTiempo)) {
        $filtrosCombinados[] = "(" . implode(" OR ", $opcionesTiempo) . ")";
    }
}


/// Armar la consulta principal
$query_datosmesas = "
SELECT 
    mesa.*, 
    ordenproducto.ord_codigo,
    ordenproducto.orp_estado,
    SUM(ordenproducto.flg_del) AS flg,
    MAX(ordenproducto.orp_fechaagregado) AS orp_fechaagregado
FROM 
    mesa 
INNER JOIN 
    ordenproducto ON mesa.mes_codigo = ordenproducto.mes_codigo 
LEFT JOIN 
    plato ON ordenproducto.pla_codigo = plato.pla_codigo  
LEFT JOIN 
    bebida ON ordenproducto.beb_codigo = bebida.beb_codigo  
WHERE 
    ordenproducto.orp_eliminadoporusuario = 0
";

// Mostrar solo ventas cerradas del día
if ($closed_sells == 1) {
    $query_datosmesas .= " 
        AND ordenproducto.orp_estado = 1
        AND DATE(ordenproducto.orp_fechaagregado) = CURDATE()
    ";
} else {
    // Condición original de mesas abiertas
    $query_datosmesas .= " 
        AND mesa.mes_estado != 1 
        AND ordenproducto.orp_estado = 0
    ";
}

// Si no es show_all, aplicar filtros
if ($show_all != 1) {

    // Filtro por categoría
    if (!empty($categoriaMesaFiltro)) {
        $query_datosmesas .= " AND (" . implode(" OR ", $categoriaMesaFiltro) . ")";
    }

    // Filtro cocina/barra
    if (!empty($cocinaFiltro)) {
        $query_datosmesas .= " AND (" . implode(" OR ", $cocinaFiltro) . ")";
    }

    // Filtros combinados de preparación + tiempo
    if (!empty($filtrosCombinados)) {
        $query_datosmesas .= " AND (" . implode(" OR ", $filtrosCombinados) . ")";
    }
}

// Agrupación
$query_datosmesas .= "
GROUP BY 
    ordenproducto.ord_codigo
ORDER BY 
    CASE 
        WHEN MAX(ordenproducto.orp_fechaagregado) > mesa.mes_fechamodificacion THEN 1
        ELSE 0
    END ASC,
    IFNULL(MAX(ordenproducto.orp_fechaagregado), '9999-12-31') ASC,
    mesa.mes_fechamodificacion ASC
";



// Ejecutar consulta
$datosmesas = mysql_query($query_datosmesas, $conexion_restaurant) or die(mysql_error());
$row_datosmesas = mysql_fetch_assoc($datosmesas);
$totalRows_datosmesas = mysql_num_rows($datosmesas);


?>
  

         <div class="kds-page__commands-container" id="kds-container">

<?php do  { ?>
   <?php if ($totalRows_datosmesas > 0) { // Show if recordset not empty and ordenproducto.flg_del=1

// Obtener el total de productos para la mesa actual
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);

$closed_sells = isset($filtros['closed_sells']) ? (int)$filtros['closed_sells'] : 0;
$show_all = isset($filtros['show_all']) ? (int)$filtros['show_all'] : 0;

$query_total_productos = sprintf(
    "SELECT COUNT(*) as total 
     FROM ordenproducto 
     LEFT JOIN plato ON ordenproducto.pla_codigo = plato.pla_codigo  
     LEFT JOIN bebida ON ordenproducto.beb_codigo = bebida.beb_codigo  
     WHERE mes_codigo = %s 
       AND (plato.pla_codigo IS NOT NULL OR bebida.beb_codigo IS NOT NULL)", 
    GetSQLValueString($row_datosmesas['mes_codigo'], "int")
);

// Condición según estado del producto
if ($show_all == 1) {
    // No se filtra por orp_estado
} elseif ($closed_sells == 1) {
    $query_total_productos .= " AND ordenproducto.orp_estado = 1 AND DATE(ordenproducto.orp_fechaagregado) = CURDATE()";
} else {
    $query_total_productos .= " AND ordenproducto.orp_estado = 0";
}

// Aplicar filtros según combinación de cocina y barra
if ($cocina == 1 && $barra == 0) {
    $query_total_productos .= " AND plato.pla_cocina = 1";
} elseif ($cocina == 0 && $barra == 1) {
    $query_total_productos .= " AND bebida.beb_cocina = 1";
} elseif ($cocina == 1 && $barra == 1) {
    $query_total_productos .= " AND ( (plato.pla_codigo IS NOT NULL AND plato.pla_cocina = 1) OR (bebida.beb_codigo IS NOT NULL AND bebida.beb_cocina = 1) )";
} elseif ($cocina == 0 && $barra == 0) {
    $query_total_productos .= " AND (plato.pla_cocina = 1 OR bebida.beb_cocina = 1)";
}

$total_productos_result = mysql_query($query_total_productos, $conexion_restaurant) or die(mysql_error());
$total_productos = mysql_fetch_assoc($total_productos_result)['total'];





  $current_index = 0;  // Inicializamos el índice para contar los producto

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);

$closed_sells = isset($filtros['closed_sells']) ? (int)$filtros['closed_sells'] : 0;
$show_all = isset($filtros['show_all']) ? (int)$filtros['show_all'] : 0;

$query_datosorden = sprintf(
    "SELECT DISTINCT orden.* 
     FROM orden 
     INNER JOIN ordenproducto ON orden.ord_codigo = ordenproducto.ord_codigo 
     LEFT JOIN plato ON ordenproducto.pla_codigo = plato.pla_codigo 
     LEFT JOIN bebida ON ordenproducto.beb_codigo = bebida.beb_codigo 
     WHERE orden.ord_estado != 1 
       AND orden.mes_codigo = %s 
       AND ordenproducto.orp_eliminadoporusuario = 0 
       AND (ordenproducto.pla_codigo != '' OR ordenproducto.beb_codigo != '')",
    GetSQLValueString($row_datosmesas['mes_codigo'], "int")
);

// Condición por estado del producto
if ($show_all == 1) {
    // No aplicar filtro adicional
} elseif ($closed_sells == 1) {
    $query_datosorden .= " AND ordenproducto.orp_estado = 1 AND DATE(ordenproducto.orp_fechaagregado) = CURDATE()";
} else {
    $query_datosorden .= " AND ordenproducto.orp_estado = 0";
}

// Filtros cocina/barra si no es show_all
if ($show_all != 1) {
    if ($cocina == 1 && $barra == 0) {
        $query_datosorden .= " AND plato.pla_cocina = 1";
    } elseif ($cocina == 0 && $barra == 1) {
        $query_datosorden .= " AND bebida.beb_cocina = 1";
    } elseif ($cocina == 1 && $barra == 1) {
        $query_datosorden .= " AND (
            (ordenproducto.pla_codigo != '' AND plato.pla_cocina = 1)
            OR 
            (ordenproducto.beb_codigo != '' AND bebida.beb_cocina = 1)
        )";
    } elseif ($cocina == 0 && $barra == 0) {
        $query_datosorden .= " AND (plato.pla_cocina = 1 OR bebida.beb_cocina = 1)";
    }
}

$datosorden = mysql_query($query_datosorden, $conexion_restaurant) or die(mysql_error());
$row_datosorden = mysql_fetch_assoc($datosorden);
$totalRows_datosorden = mysql_num_rows($datosorden);



mysql_select_db($database_conexion_restaurant, $conexion_restaurant);

$closed_sells = isset($filtros['closed_sells']) ? (int)$filtros['closed_sells'] : 0;
$show_all = isset($filtros['show_all']) ? (int)$filtros['show_all'] : 0;

$query_datoscarrito = sprintf(
    "SELECT *, ordenproducto.flg_del as flg 
     FROM ordenproducto 
     LEFT JOIN plato ON ordenproducto.pla_codigo = plato.pla_codigo  
     LEFT JOIN bebida ON ordenproducto.beb_codigo = bebida.beb_codigo  
     INNER JOIN mesa ON ordenproducto.mes_codigo = mesa.mes_codigo
     WHERE (plato.pla_codigo != '' OR bebida.beb_codigo != '') 
       AND ordenproducto.mes_codigo = %s 
       AND ordenproducto.ord_codigo = %s 
       AND ordenproducto.orp_eliminadoporusuario = 0",
    GetSQLValueString($row_datosmesas['mes_codigo'], "int"),
    GetSQLValueString($row_datosmesas['ord_codigo'], "int")
);

// Condición por estado del producto
if ($show_all == 1) {
    // No filtrar por orp_estado
} elseif ($closed_sells == 1) {
    $query_datoscarrito .= " AND ordenproducto.orp_estado = 1 AND DATE(ordenproducto.orp_fechaagregado) = CURDATE()";
} else {
    $query_datoscarrito .= " AND ordenproducto.orp_estado = 0";
}

// Filtros cocina/barra si no es show_all
if ($show_all != 1) {
    if ($cocina == 1 && $barra == 0) {
        $query_datoscarrito .= " AND plato.pla_cocina = 1";
    } elseif ($cocina == 0 && $barra == 1) {
        $query_datoscarrito .= " AND bebida.beb_cocina = 1";
    } elseif ($cocina == 1 && $barra == 1) {
        $query_datoscarrito .= " AND (
            (ordenproducto.pla_codigo != '' AND plato.pla_cocina = 1) 
            OR 
            (ordenproducto.beb_codigo != '' AND bebida.beb_cocina = 1)
        )";
    } elseif ($cocina == 0 && $barra == 0) {
        $query_datoscarrito .= " AND (plato.pla_cocina = 1 OR bebida.beb_cocina = 1)";
    }
}

$datoscarrito = mysql_query($query_datoscarrito, $conexion_restaurant) or die(mysql_error());
$row_datoscarrito = mysql_fetch_assoc($datoscarrito);
$totalRows_datoscarrito = mysql_num_rows($datoscarrito);






mysql_select_db($database_conexion_restaurant, $conexion_restaurant);

$closed_sells = isset($filtros['closed_sells']) ? (int)$filtros['closed_sells'] : 0;
$show_all = isset($filtros['show_all']) ? (int)$filtros['show_all'] : 0;

$query_datoscarritoy = sprintf(
    "SELECT *, ordenproducto.flg_del as flg 
     FROM ordenproducto 
     LEFT JOIN plato ON ordenproducto.pla_codigo = plato.pla_codigo  
     LEFT JOIN bebida ON ordenproducto.beb_codigo = bebida.beb_codigo  
     INNER JOIN mesa ON ordenproducto.mes_codigo = mesa.mes_codigo
     WHERE ordenproducto.mes_codigo = %s 
       AND ordenproducto.ord_codigo = %s 
       AND ordenproducto.flg_del = 1 
       AND ordenproducto.orp_eliminadoporusuario = 0",
    GetSQLValueString($row_datosmesas['mes_codigo'], "int"),
    GetSQLValueString($row_datosmesas['ord_codigo'], "int")
);

if ($show_all == 1) {
    // Sin filtro por orp_estado
} elseif ($closed_sells == 1) {
    $query_datoscarritoy .= " AND ordenproducto.orp_estado = 1 AND DATE(ordenproducto.orp_fechaagregado) = CURDATE()";
} else {
    $query_datoscarritoy .= " AND ordenproducto.orp_estado = 0";
}

if ($show_all != 1) {
    if ($cocina == 1 && $barra == 0) {
        $query_datoscarritoy .= " AND (ordenproducto.pla_codigo != '' AND plato.pla_cocina = 1)";
    } elseif ($cocina == 0 && $barra == 1) {
        $query_datoscarritoy .= " AND (ordenproducto.beb_codigo != '' AND bebida.beb_cocina = 1)";
    } elseif ($cocina == 1 && $barra == 1) {
        $query_datoscarritoy .= " AND (
            (ordenproducto.pla_codigo != '' AND plato.pla_cocina = 1) 
            OR 
            (ordenproducto.beb_codigo != '' AND bebida.beb_cocina = 1)
        )";
    } elseif ($cocina == 0 && $barra == 0) {
        $query_datoscarritoy .= " AND (plato.pla_cocina = 1 OR bebida.beb_cocina = 1)";
    }
}

$datoscarritoy = mysql_query($query_datoscarritoy, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoy = mysql_fetch_assoc($datoscarritoy);
$totalRows_datoscarritoy = mysql_num_rows($datoscarritoy);



// mysql_select_db($database_conexion_restaurant, $conexion_restaurant);

// $query_datoscarritoyx = sprintf(
//     "SELECT *, ordenproducto.flg_del as flg 
//      FROM ordenproducto 
//      LEFT JOIN plato ON ordenproducto.pla_codigo = plato.pla_codigo  
//      LEFT JOIN bebida ON ordenproducto.beb_codigo = bebida.beb_codigo  
//      WHERE ordenproducto.mes_codigo = %s 
//        AND ordenproducto.ord_codigo = %s 
//        AND (plato.pla_codigo != '' OR bebida.beb_codigo != '') 
//        AND ordenproducto.flg_del = 1 
//        AND ordenproducto.orp_eliminadoporusuario = 0",
//     GetSQLValueString($row_datosmesas['mes_codigo'], "int"),
//     GetSQLValueString($row_datosmesas['ord_codigo'], "int")
// );

// if ($show_all == 1) {
//     // Sin filtro por orp_estado
// } elseif ($closed_sells == 1) {
//     $query_datoscarritoyx .= " AND ordenproducto.orp_estado = 1 AND DATE(ordenproducto.orp_fechaagregado) = CURDATE()";
// } else {
//     $query_datoscarritoyx .= " AND ordenproducto.orp_estado = 0";
// }

// if ($show_all != 1) {
//     if ($cocina == 1 && $barra == 0) {
//         $query_datoscarritoyx .= " AND (ordenproducto.pla_codigo != '' AND plato.pla_cocina = 1)";
//     } elseif ($cocina == 0 && $barra == 1) {
//         $query_datoscarritoyx .= " AND (ordenproducto.beb_codigo != '' AND bebida.beb_cocina = 1)";
//     } elseif ($cocina == 1 && $barra == 1) {
//         $query_datoscarritoyx .= " AND (
//             (ordenproducto.pla_codigo != '' AND plato.pla_cocina = 1) 
//             OR 
//             (ordenproducto.beb_codigo != '' AND bebida.beb_cocina = 1)
//         )";
//     } elseif ($cocina == 0 && $barra == 0) {
//         $query_datoscarritoyx .= " AND (plato.pla_cocina = 1 OR bebida.beb_cocina = 1)";
//     }
// }

// $datoscarritoyx = mysql_query($query_datoscarritoyx, $conexion_restaurant) or die(mysql_error());
// $row_datoscarritoyx = mysql_fetch_assoc($datoscarritoyx);
// $totalRows_datoscarritoyx = mysql_num_rows($datoscarritoyx);








//OBTENER CLIENTES DE MESAS
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritoclientes = sprintf("SELECT * FROM cliente WHERE cli_codigo = '".$row_datosorden['cli_codigo']."'");
$datoscarritoclientes = mysql_query($query_datoscarritoclientes, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoclientes = mysql_fetch_assoc($datoscarritoclientes);
$totalRows_datoscarritoclientes = mysql_num_rows($datoscarritoclientes);
//OBTENER CLIENTES DE MESAS

//OBTENER CATEGORIAS DE MESAS
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritocatmesas = sprintf("SELECT * FROM categoriamesa WHERE cme_codigo = '".$row_datosmesas['cme_codigo']."'");
$datoscarritocatmesas = mysql_query($query_datoscarritocatmesas, $conexion_restaurant) or die(mysql_error());
$row_datoscarritocatmesas = mysql_fetch_assoc($datoscarritocatmesas);
$totalRows_datoscarritocatmesas = mysql_num_rows($datoscarritocatmesas);
//OBTENER CATEGORIAS DE MESAS

    ?>


      <?php

$newDate2 = "";
$originalDate = $row_datoscarrito['mes_fechamodificacion'];
$originalDate2 = $row_datoscarrito['orp_fechadespachado'];
$newDate = date("d/m/y H:i", strtotime($originalDate));
$newDate2 = date("d/m/y H:i", strtotime($originalDate2));

$originalDates =  $row_datoscarrito["mes_fechamodificacion"];


$date1 = new DateTime($originalDates);

$date2 = new DateTime("now");
$diffe = $date1->diff($date2);



?>


            <div class="flex flex--direction--column flex--pb-7 kds-command <?php 
  if ((($diffe->days * 24 ) * 60 ) + ($diffe->h  * 60 ) + ( $diffe->i )>=$row_datosvariabless['var_retrasapedidos'] && $row_datosvariabless['var_retrasapedidos']>0 && $totalRows_datoscarritoy!=0){ 
// 38 minutes to go [number is variable]
echo 'animate__animated animate__headShake';


}
else {}?>">
               <div class="flex flex--direction--column flex--p-7 flex--gap-4 kds-command__header kds-command__header--<?php
$estado = 'pending'; // Valor por defecto

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);

$closed_sells = isset($filtros['closed_sells']) ? (int)$filtros['closed_sells'] : 0;
$show_all = isset($filtros['show_all']) ? (int)$filtros['show_all'] : 0;

$query_check_all_in_preparation = sprintf(
    "SELECT COUNT(*) AS total, 
            SUM(CASE WHEN orp_preparacion = 1 THEN 1 ELSE 0 END) AS preparados
     FROM ordenproducto 
     LEFT JOIN plato ON ordenproducto.pla_codigo = plato.pla_codigo  
     LEFT JOIN bebida ON ordenproducto.beb_codigo = bebida.beb_codigo  
     INNER JOIN mesa ON ordenproducto.mes_codigo = mesa.mes_codigo
     WHERE ordenproducto.mes_codigo = %s 
       AND ordenproducto.orp_eliminadoporusuario = 0 
       AND (plato.pla_codigo != '' OR bebida.beb_codigo != '') 
       AND ordenproducto.ord_codigo = %s",
    GetSQLValueString($row_datosmesas['mes_codigo'], "int"),
    GetSQLValueString($row_datosmesas['ord_codigo'], "int")
);

// Filtro por estado del producto
if ($show_all == 1) {
    // No se filtra por orp_estado
} elseif ($closed_sells == 1) {
    $query_check_all_in_preparation .= " AND ordenproducto.orp_estado = 1 AND DATE(ordenproducto.orp_fechaagregado) = CURDATE()";
} else {
    $query_check_all_in_preparation .= " AND ordenproducto.orp_estado = 0";
}

// Filtro cocina/barra si no es show_all
if ($show_all != 1) {
    if ($cocina == 1 && $barra == 0) {
        $query_check_all_in_preparation .= " AND (ordenproducto.pla_codigo != '' AND plato.pla_cocina = 1)";
    } elseif ($cocina == 0 && $barra == 1) {
        $query_check_all_in_preparation .= " AND (ordenproducto.beb_codigo != '' AND bebida.beb_cocina = 1)";
    } elseif ($cocina == 1 && $barra == 1) {
        $query_check_all_in_preparation .= " AND (
            (ordenproducto.pla_codigo != '' AND plato.pla_cocina = 1) 
            OR 
            (ordenproducto.beb_codigo != '' AND bebida.beb_cocina = 1)
        )";
    } elseif ($cocina == 0 && $barra == 0) {
        $query_check_all_in_preparation .= " AND (plato.pla_cocina = 1 OR bebida.beb_cocina = 1)";
    }
}

$result_check_all_in_preparation = mysql_query($query_check_all_in_preparation, $conexion_restaurant) or die(mysql_error());
$row_check_all_in_preparation = mysql_fetch_assoc($result_check_all_in_preparation);






// Verificar si todos los productos están en preparación (orp_preparacion == 1)
if ($row_check_all_in_preparation['total'] > 0 && $row_check_all_in_preparation['total'] == $row_check_all_in_preparation['preparados']) {
    // Si todos los productos están en preparación (orp_preparacion == 1)
    $estado = 'in-progress';
}

// Lógica para el estado por retraso
$minutosDiferencia = ($diffe->days * 1440) + ($diffe->h * 60) + $diffe->i;
if (isset($totalRows_datoscarritoy) && $totalRows_datoscarritoy == 0) {
    // Si ya no hay platos pendientes, entonces es 'done'
    $estado = 'done';
} elseif (
    isset($row_datosvariabless['var_retrasapedidos']) &&
    $row_datosvariabless['var_retrasapedidos'] > 0 &&
    $minutosDiferencia >= $row_datosvariabless['var_retrasapedidos']
) {
    // Si hay retraso, se marca como 'in-progress'
    $estado = 'in-progress';
}

// Imprimir el estado final
echo $estado;
?>
">
                  <div class="flex flex--direction--row flex--justify-between">
                     <span class="fudo-text fudo-text-font-weight--bold fudo-text-font-size--md kds-command__header__id">#<?php  echo $row_datosmesas['ord_codigo']; ?></span>
                    <?php if ($closed_sells != 1): ?>
<div class="flex flex--justify-center flex--align-center flex--direction--row fudo-tag fudo-tag--<?php 
$totalMinutosPasados = ($diffe->days * 24 * 60) + ($diffe->h * 60) + $diffe->i;
$retrasoPermitido = $row_datosvariabless['var_retrasapedidos'];

if ($retrasoPermitido > 0 && $totalRows_datoscarritoy != 0) {
    if ($totalMinutosPasados > ($retrasoPermitido + $retrasoPermitido)) {
        echo 'error  animate__animated animate__flash animate__delay-2s'; // Doble retraso
    } elseif ($totalMinutosPasados >= $retrasoPermitido && $totalMinutosPasados <= ($retrasoPermitido + $retrasoPermitido)) {
        echo 'warning  animate__animated animate__flash animate__delay-2s'; // Solo retraso
    } else {
        echo 'contrast'; // A tiempo
    }
} else {
    echo 'contrast'; // Por defecto
}
?>"> 
    <span class="fudo-text fudo-text-font-weight--semi-bold fudo-text-font-size--xss">
        <?php 
        if ($retrasoPermitido > 0 && $totalRows_datoscarritoy != 0) {
            if ($totalMinutosPasados > ($retrasoPermitido + $retrasoPermitido)) {
                echo 'Muy demorado';
            } elseif ($totalMinutosPasados >= $retrasoPermitido && $totalMinutosPasados <= ($retrasoPermitido + $retrasoPermitido)) {
                echo 'Demorado';
            }
        }

        // Cronómetro
        $totalMinutos = ($diffe->days * 24 * 60) + ($diffe->h * 60) + ($diffe->i);
        $totalSegundos = ($totalMinutos * 60) + $diffe->s;

        $horas = str_pad(floor($totalSegundos / 3600), 2, '0', STR_PAD_LEFT);
        $minutos = str_pad(floor(($totalSegundos % 3600) / 60), 2, '0', STR_PAD_LEFT);
        $segundos = str_pad($totalSegundos % 60, 2, '0', STR_PAD_LEFT);

        echo ' <span class="tiempo-contador" data-segundos="' . $totalSegundos . '">' . $horas . ':' . $minutos . ':' . $segundos . '</span>';
        ?>
    </span>
</div>
<?php endif; ?>

                  </div>
                  <div class="flex flex--direction--row flex--justify-between">
                     <div class="kds-command__room-tag"><span class="fudo-text fudo-text-font-weight--semi-bold fudo-text-font-size--sm"><?php  echo $row_datoscarritocatmesas['cme_nombre']; ?></span></div>
                     <div class="flex flex--direction--row flex--gap-3">
                        <div class="fudo-icon fudo-icon--clock unset">
                           <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" id="clock">
                              <path d="M13.0081 12.5391C13.3749 12.6613 13.7713 12.4631 13.8936 12.0964C14.0158 11.7296 13.8176 11.3332 13.4509 11.2109L13.0081 12.5391ZM10.417 10.9375H9.71699C9.71699 11.2388 9.90979 11.5063 10.1956 11.6016L10.417 10.9375ZM11.117 7.01739C11.117 6.63079 10.8036 6.31739 10.417 6.31739C10.0304 6.31739 9.71699 6.63079 9.71699 7.01739H11.117ZM13.4509 11.2109L10.6384 10.2734L10.1956 11.6016L13.0081 12.5391L13.4509 11.2109ZM11.117 10.9375V7.01739H9.71699V10.9375H11.117ZM17.217 10C17.217 13.7555 14.1725 16.8 10.417 16.8V18.2C14.9457 18.2 18.617 14.5287 18.617 10H17.217ZM10.417 16.8C6.66146 16.8 3.61699 13.7555 3.61699 10H2.21699C2.21699 14.5287 5.88826 18.2 10.417 18.2V16.8ZM3.61699 10C3.61699 6.24446 6.66146 3.2 10.417 3.2V1.8C5.88826 1.8 2.21699 5.47126 2.21699 10H3.61699ZM10.417 3.2C14.1725 3.2 17.217 6.24446 17.217 10H18.617C18.617 5.47126 14.9457 1.8 10.417 1.8V3.2Z" fill="#3B3B3B"></path>
                           </svg>
                        </div>
                        <span class="fudo-text fudo-text-font-weight--semi-bold fudo-text-font-size--sm"><?php if (isset($row_datoscarrito['mes_fechamodificacion']) ) { echo $newDate; }else {}?></span>
                     </div>
                  </div>
                  <div class="flex flex--direction--row flex--justify-between"><span class="fudo-text fudo-text-font-weight--semi-bold fudo-text-font-size--xs">Mesa <?php  echo $row_datosmesas['mes_numero']; ?></span><span class="fudo-text fudo-text-font-weight--semi-bold fudo-text-font-size--xs"><?php 
  if ($row_datosmesas['mes_estado']==0 || $row_datosmesas['mes_estado']==2)
echo $row_datosmesas['mes_personas']; 
  else 
  ?> Personas</span></div>
                  <div class="flex flex--direction--row flex--justify-between">

<?php if (isset($row_datoscarritoclientes['cli_codigo'])) { ?> 
<div class="flex flex--direction--column flex--gap-3">
  <span class="fudo-text fudo-text-font-weight--regular fudo-text-font-size--xs">Cliente</span>
  <span class="fudo-text fudo-text-font-weight--semi-bold fudo-text-font-size--sm"><?php  echo $row_datoscarritoclientes['cli_nombre']; ?></span>
</div>
<?php } else { ?>
  <div class="flex flex--direction--column flex--gap-3">
    <span class="fudo-text fudo-text-font-weight--regular fudo-text-font-size--xs">Cliente</span>
<span class="fudo-text fudo-text-font-weight--semi-bold fudo-text-font-size--sm">-</span>
</div>
<?php } ?>
      
                     
                     <div class="flex flex--direction--column flex--gap-3"><span class="fudo-text fudo-text-font-weight--regular fudo-text-font-size--xs fudo-text-align--right">Camar/Repar</span><span class="fudo-text fudo-text-font-weight--semi-bold fudo-text-font-size--xs"><?php 
  if ($row_datosmesas['mes_estado']==0 || $row_datosmesas['mes_estado']==2)
  echo ObtenerNombreUsuario( $row_datosmesas['usu_codigo']);
  else 
  ?></span></div>


                  </div>


<?php if (isset($row_datosorden['ord_comentario'])) { ?> 
      <div class="flex flex--direction--row">
                     <div class="flex flex--direction--row flex--justify-between flex--p-5 flex--gap-4 flex--full-width kds-command__comment"><span class="fudo-text fudo-text-font-weight--semi-bold fudo-text-font-size--xss fudo-text-color--color-neutral--700"><?php echo $row_datosorden['ord_comentario']; ?></span></div>
                  </div>

<?php } else { ?>
<!-- contenido si no existe cli_codigo -->
<?php } ?>
               </div>
               <div class="flex flex--direction--column flex--pr-7 flex--pl-7">

<?php if ($row_datoscarrito) {  do { ?>


<?php 
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);

$closed_sells = isset($filtros['closed_sells']) ? (int)$filtros['closed_sells'] : 0;
$show_all = isset($filtros['show_all']) ? (int)$filtros['show_all'] : 0;

// Iniciar la consulta base
$query_datoscarrito = "
    SELECT *, ordenproducto.flg_del as flg 
    FROM ordenproducto 
    LEFT JOIN plato ON ordenproducto.pla_codigo = plato.pla_codigo  
    LEFT JOIN bebida ON ordenproducto.beb_codigo = bebida.beb_codigo  
    WHERE (plato.pla_codigo != '' OR bebida.beb_codigo != '') 
      AND ordenproducto.mes_codigo = %s 
      AND ordenproducto.ord_codigo = %s 
      
";

// Condición por estado
if ($show_all == 1) {
    // No filtramos por orp_estado
} elseif ($closed_sells == 1) {
    $query_datoscarrito .= " AND ordenproducto.orp_estado = 1 AND DATE(ordenproducto.orp_fechaagregado) = CURDATE()";
} else {
    $query_datoscarrito .= " AND ordenproducto.orp_estado = 0";
}

// Filtro cocina/barra si no es show_all
if ($show_all != 1) {
    if ($cocina == 1 && $barra == 0) {
        $query_datoscarrito .= " AND (ordenproducto.pla_codigo != '' AND plato.pla_cocina = 1)";
    } elseif ($cocina == 0 && $barra == 1) {
        $query_datoscarrito .= " AND (ordenproducto.beb_codigo != '' AND bebida.beb_cocina = 1)";
    } elseif ($cocina == 1 && $barra == 1) {
        $query_datoscarrito .= " AND (
            (ordenproducto.pla_codigo != '' AND plato.pla_cocina = 1) 
            OR 
            (ordenproducto.beb_codigo != '' AND bebida.beb_cocina = 1)
        )";
    } elseif ($cocina == 0 && $barra == 0) {
        $query_datoscarrito .= " AND (plato.pla_cocina = 1 OR bebida.beb_cocina = 1)";
    }
}

// Ejecutar la consulta
$query_datoscarrito = sprintf($query_datoscarrito, 
    GetSQLValueString($row_datosmesas['mes_codigo'], "int"),
    GetSQLValueString($row_datosmesas['ord_codigo'], "int")
);

$datoscarrito = mysql_query($query_datoscarrito, $conexion_restaurant) or die(mysql_error());
$row_datoscarrito = mysql_fetch_assoc($datoscarrito);
$totalRows_datoscarrito = mysql_num_rows($datoscarrito);






  // Verificar si la mesa tiene productos
  if ($totalRows_datoscarrito > 0) {
    // Ciclo para recorrer los productos de la mesa
    do { 
      $current_index++;  // Aumentamos el índice por cada iteración
  ?>
                  <div class="<?php if ($row_datoscarrito['orp_preparacion']==2)  { echo 'kds-page__command-item--done'; }else {}?>">
                     <div class="flex flex--direction--column flex--mt-6 flex--mb-6">
                        <div class="flex flex--direction--row flex--gap-4">
                           <span class="fudo-text fudo-text-font-weight--semi-bold fudo-text-font-size--xs fudo-text-color--color-neutral--700"><?php echo $row_datoscarrito['orp_cantidad']; ?></span>
                           <div class="flex flex--direction--column flex--gap-4 flex--full-width">
                              <div class="flex flex--direction--column flex--gap-3 flex--full-width"><span class="fudo-text fudo-text-font-weight--semi-bold fudo-text-font-size--xs <?php 
  if ($row_datoscarrito['orp_eliminadoporusuario']==1 )
  echo "fudo-text-decoration--line-through fudo-text-color--color-error--600"; 
else 
  echo "fudo-text-decoration--none fudo-text-color--color-neutral--700"; ?>"><?php  if ($row_datoscarrito['pla_codigo']!="") { echo ObtenerNombreProducto ($row_datoscarrito['pla_codigo']);} else{  echo ObtenerNombreBebida ($row_datoscarrito['beb_codigo']); }?> 
<?php 
$timePreparacion = null;

if (!empty($row_datoscarrito['pla_timepreparacion'])) {
    $timePreparacion = intval($row_datoscarrito['pla_timepreparacion']);
} elseif (!empty($row_datoscarrito['beb_timepreparacion'])) {
    $timePreparacion = intval($row_datoscarrito['beb_timepreparacion']);
}

if ($timePreparacion !== null && $row_datoscarrito['flg'] != 0 && $row_datoscarrito['orp_eliminadoporusuario'] != 1) { 
?>
<span class="fudo-text fudo-text-font-weight--semi-bold fudo-text-font-size--xs fudo-text-color--color-error--500">
<?php
    $fechaAgregado = new DateTime($row_datoscarrito['orp_fechaagregado']);
    $fechaActual = new DateTime();
    $diferencia = $fechaAgregado->diff($fechaActual);
    $minutosPasados = ($diferencia->days * 24 * 60) + ($diferencia->h * 60) + $diferencia->i;
    $minutosRetraso = $minutosPasados - $timePreparacion;

    if ($minutosRetraso >= 1 && $timePreparacion > 0) {
        echo "(- " . $minutosRetraso . " min)";
    }
?>
</span>
<?php } ?>

</span>

<?php if ($row_datoscarrito['orp_eliminadoporusuario'] ==1) { ?>      
    <div class="flex flex--direction--row flex--justify-between flex--p-4 flex--gap-4 flex--full-width kds-command__comment kds-command__comment--item">
        <span class="fudo-text fudo-text-font-weight--regular fudo-text-font-size--xss fudo-text-color--color-neutral--500">
            <?php echo $row_datoscarrito['orp_textodelete']; ?>
        </span>
    </div>
<?php } ?>

<?php if (isset($row_datoscarrito['orp_descripcion']) && $row_datoscarrito['orp_descripcion'] != "") { ?>      
    <div class="flex flex--direction--row flex--justify-between flex--p-4 flex--gap-4 flex--full-width kds-command__comment kds-command__comment--item">
        <span class="fudo-text fudo-text-font-weight--regular fudo-text-font-size--xss fudo-text-color--color-neutral--500">
            <?php echo $row_datoscarrito['orp_descripcion']; ?>
        </span>
    </div>
<?php } ?>

<?php 
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritoadic2l = "SELECT * FROM adiciones WHERE adiciones.orp_codigo='".$row_datoscarrito['orp_codigo']."' and flg_del=1";
$datoscarritoadic2l = mysql_query($query_datoscarritoadic2l, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoadic2l = mysql_fetch_assoc($datoscarritoadic2l);
$totalRows_datoscarritoadic2l = mysql_num_rows($datoscarritoadic2l);

?>
 <?php if ($row_datoscarritoadic2l) {  do { ?>
<?php if (isset($row_datoscarritoadic2l['ing_codigo']) && $row_datoscarritoadic2l['ing_codigo'] != "") { ?>  
<div class="flex flex--direction--column flex--gap-4"><span class="fudo-text fudo-text-font-weight--semi-bold fudo-text-font-size--xss"><?php echo $row_datoscarritoadic2l['adi_cantidad']; ?> <?php echo ObtenerNombreIngrediente($row_datoscarritoadic2l['ing_codigo']); ?></span></div>
<?php } ?>
    <?php } while ($row_datoscarritoadic2l = mysql_fetch_assoc($datoscarritoadic2l));}
    else  echo  "" ?>


                              </div>
                           </div>
                        </div>

 <?php if ($row_datoscarrito['orp_eliminadoporusuario'] !=1) { ?>                            
                        <div class="flex flex--align-center flex--direction--row flex--justify-between flex--mt-4">
                           <div class="flex flex--align-center flex--direction--row flex--pr-3 flex--pl-3 flex--gap-3 kds-command__status-icon kds-command__status-icon--pending">
                              <div class="flex flex--justify-center flex--align-center flex--direction--row flex--pr-4 flex--pl-4">
                                 <?php
$estado = $row_datoscarrito['orp_preparacion'];

if ($estado == 0) {
    // Pendiente
    echo '<div class="fudo-icon fudo-icon--pendingDish unset">
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="20" viewBox="0 0 16 20" fill="none" id="pendingDish"><g id="Capa_1" clip-path="url(#clip0_3770_13317)"><path id="Vector" d="M7.99822 4.04272C3.72132 4.04272 0.261108 7.50293 0.261108 11.7798C0.261108 16.0567 3.72132 19.517 7.99822 19.517C12.2751 19.517 15.7353 16.0567 15.7353 11.7798C15.7353 7.50293 12.2751 4.04272 7.99822 4.04272ZM11.3295 14.5308C11.1146 14.7457 10.8352 14.8532 10.5558 14.8532C10.2764 14.8532 9.99698 14.7457 9.78206 14.5308L7.18153 11.9088C7.18153 11.9088 7.07407 11.8013 7.03108 11.7369C6.92362 11.5434 6.85915 11.307 6.85915 11.0921V7.39547C6.85915 6.7937 7.35346 6.32087 7.95524 6.32087C8.55701 6.32087 9.05133 6.7937 9.05133 7.39547V10.6623L11.3295 12.9619C11.7593 13.3917 11.7593 14.0795 11.3295 14.5308Z" fill="#848484"></path><path id="Vector_2" d="M9.80197 0.222412H6.17975C5.76247 0.222412 5.42419 0.560686 5.42419 0.977968V2.06686C5.42419 2.48414 5.76247 2.82241 6.17975 2.82241H9.80197C10.2193 2.82241 10.5575 2.48414 10.5575 2.06686V0.977968C10.5575 0.560686 10.2193 0.222412 9.80197 0.222412Z" fill="#848484"></path></g><defs><clipPath id="clip0_3770_13317"><rect width="16" height="19.5556" fill="white" transform="translate(0 0.222168)"></rect></clipPath></defs></svg>

    </div>';
} elseif ($estado == 1) {
    // En preparación
    echo '<div class="fudo-icon fudo-icon--inProgressDish unset">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="24" viewBox="0 0 20 24" fill="none" id="inProgressDish"><g id="Capa_1" clip-path="url(#clip0_3770_15404)"><g id="Group"><path id="Vector" d="M15.8786 14.018C15.8786 17.166 13.2957 19.7489 10.1477 19.7489C8.56025 19.7489 7.13424 19.1032 6.11182 18.0808L10.1477 14.0449V8.31396C13.2957 8.31396 15.8786 10.8969 15.8786 14.0449V14.018Z" fill="#F37C01"></path><path id="Vector_2" d="M10.0131 4.06286C7.67226 4.06286 5.51979 4.87003 3.82473 6.21532C1.53773 8.07182 0.0310059 10.87 0.0310059 14.018C0.0310059 14.1256 0.0310059 14.2333 0.0310059 14.314C0.192441 19.6951 4.57809 23.9732 9.98616 23.9732C15.3942 23.9732 19.9682 19.5068 19.9682 13.9911C19.9682 8.47541 15.5019 4.03595 9.98616 4.03595L10.0131 4.06286ZM10.0131 21.4709C7.3763 21.4709 5.0624 20.0987 3.74401 18.0001C2.99065 16.8431 2.56015 15.4709 2.56015 14.018C2.56015 10.4664 5.0893 7.4799 8.45253 6.78034C8.96374 6.64581 9.47495 6.592 10.0131 6.592C14.1028 6.592 17.466 9.92833 17.466 14.018C17.466 18.1077 14.1028 21.4709 10.0131 21.4709Z" fill="#F37C01"></path></g><path id="Vector_3" d="M12.1928 6.10352e-05H7.80713C7.3019 6.10352e-05 6.89233 0.40963 6.89233 0.914859V2.23324C6.89233 2.73847 7.3019 3.14804 7.80713 3.14804H12.1928C12.698 3.14804 13.1076 2.73847 13.1076 2.23324V0.914859C13.1076 0.40963 12.698 6.10352e-05 12.1928 6.10352e-05Z" fill="#F37C01"></path></g><defs><clipPath id="clip0_3770_15404"><rect width="19.9372" height="24" fill="white" transform="translate(0.0314941)"></rect></clipPath></defs></svg>

    </div>';
} elseif ($estado == 2) {
    // Terminado
    echo '<div class="fudo-icon fudo-icon--commanded unset">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="20" viewBox="0 0 16 20" fill="none" id="commanded"><g id="Capa_1" clip-path="url(#clip0_3770_15865)"><g id="Group"><path id="Vector" d="M8.01006 3.8008C6.13152 3.8008 4.40413 4.44857 3.0438 5.52819C1.20844 7.01807 -0.000732422 9.26369 -0.000732422 11.79C-0.000732422 11.8764 -0.000732422 11.9627 -0.000732422 12.0275C0.128822 16.346 3.64839 19.7792 7.98847 19.7792C12.3286 19.7792 15.9993 16.1949 15.9993 11.7684C15.9993 7.34196 12.4149 3.77921 7.98847 3.77921L8.01006 3.8008ZM8.01006 17.7711C5.894 17.7711 4.03705 16.6699 2.97902 14.9857C2.37444 14.0572 2.02896 12.956 2.02896 11.79C2.02896 8.9398 4.05865 6.54304 6.7577 5.98163C7.16796 5.87367 7.57822 5.83049 8.01006 5.83049C11.2921 5.83049 13.9912 8.50795 13.9912 11.79C13.9912 15.0721 11.2921 17.7711 8.01006 17.7711Z" fill="#4F9524"></path><path id="Vector_2" d="M8.01014 16.3029C10.5025 16.3029 12.523 14.2824 12.523 11.7901C12.523 9.29771 10.5025 7.27725 8.01014 7.27725C5.51777 7.27725 3.49731 9.29771 3.49731 11.7901C3.49731 14.2824 5.51777 16.3029 8.01014 16.3029Z" fill="#4F9524"></path></g><path id="Vector_3" d="M9.75957 0.196594H6.24C5.83455 0.196594 5.50586 0.525281 5.50586 0.930737V1.98877C5.50586 2.39422 5.83455 2.72291 6.24 2.72291H9.75957C10.165 2.72291 10.4937 2.39422 10.4937 1.98877V0.930737C10.4937 0.525281 10.165 0.196594 9.75957 0.196594Z" fill="#4F9524"></path></g><defs><clipPath id="clip0_3770_15865"><rect width="16" height="19.6059" fill="white" transform="translate(0 0.197021)"></rect></clipPath></defs></svg>
    </div>';
} else {
    echo 'Estado desconocido';
}
?>


                              </div>
<?php if ($row_datoscarrito['orp_eliminadoporusuario'] != 1) { ?>
    <span class="fudo-text fudo-text-font-weight--semi-bold fudo-text-font-size--xs"
        <?php if ($row_datoscarrito['orp_preparacion'] == 1) { ?>
            data-next-preparacion="2"
        <?php } else { ?>
            data-next-preparacion="1"
        <?php } ?>>
        <?php
        if ($row_datoscarrito['orp_preparacion'] == 0) {
            echo "Pendiente";
        } elseif ($row_datoscarrito['orp_preparacion'] == 1) {
            echo "En preparación";
        } elseif ($row_datoscarrito['orp_preparacion'] == 2) {
            echo "Terminado";
        } else {
            echo "Estado desconocido";
        }
        ?>
    </span>
<?php } ?>


                           </div>

  <?php if ($row_datoscarrito['orp_eliminadoporusuario'] != 1) { ?>                         
                        <div class="flex flex--justify-center flex--align-center flex--direction--row kds-command__dispatch-button" data-orp-codigo="<?php echo $row_datoscarrito['orp_codigo']; ?>" 
     data-estado-actual="<?php echo $row_datoscarrito['orp_preparacion']; ?>">

                                                     <?php 
$estadoPreparacion = $row_datoscarrito['orp_preparacion'];

if ($estadoPreparacion == 2) {
    // Si es 2 (terminado), mostramos el ícono de refresh
    echo '<div class="fudo-icon fudo-icon--refresh unset">
        <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg" id="refresh">
            <g id="arrow-refresh-01">
                <path id="Icon" d="M5.57787 7.75C6.96782 5.20934 9.56573 3.5 12.5412 3.5C15.9149 3.5 18.8031 5.69743 19.9957 8.8125M8.01939 8.8125H4V4.5625M19.4221 16.25C18.0322 18.7907 15.4343 20.5 12.4588 20.5C9.08513 20.5 6.19686 18.3026 5.00433 15.1875M16.9806 15.1875H21V19.4375" stroke="#6A6A6A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </g>
        </svg>
    </div>';
} else {
    // Si es distinto de 2 (pendiente o en preparación), mostramos el ícono de fastForward
    echo '<div class="fudo-icon fudo-icon--fastForward unset">
        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" id="fastForward">
            <g id="fast-forward">
                <g id="Icon">
                    <path d="M8.40091 9.599L2.9676 4.16569C2.61053 3.80862 2 4.06151 2 4.56648L2 15.4331C2 15.9381 2.61053 16.191 2.9676 15.8339L8.40091 10.4006C8.62227 10.1792 8.62227 9.82035 8.40091 9.599Z" fill="#6A6A6A"></path>
                    <path d="M17.834 9.599L12.4007 4.16569C12.0436 3.80862 11.4331 4.06151 11.4331 4.56648V15.4331C11.4331 15.9381 12.0436 16.191 12.4007 15.8339L17.834 10.4006C18.0553 10.1792 18.0553 9.82035 17.834 9.599Z" fill="#6A6A6A"></path>
                </g>
            </g>
        </svg>
    </div>';
}
?>
                           </div>
<?php } ?>


                        </div>
                        <?php } ?>
                     </div>


               
     <?php if ($current_index < $totalRows_datoscarrito) { ?>
      <div class="kds-command__line-separator"></div>
    <?php } ?>
           </div>
  <?php } while ($row_datoscarrito = mysql_fetch_assoc($datoscarrito)); ?>
  <?php } ?>



 <?php } while ($row_datoscarrito = mysql_fetch_assoc($datoscarrito));}
    else  echo  "  " ?>

<?php
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);

// Primero: obtener la cantidad total de productos activos
$closed_sells = isset($filtros['closed_sells']) ? (int)$filtros['closed_sells'] : 0;
$show_all = isset($filtros['show_all']) ? (int)$filtros['show_all'] : 0;

// Base del query
$query_total_productos = sprintf(
    "SELECT COUNT(*) as total 
     FROM ordenproducto 
     LEFT JOIN plato ON ordenproducto.pla_codigo = plato.pla_codigo 
     LEFT JOIN bebida ON ordenproducto.beb_codigo = bebida.beb_codigo 
     WHERE mes_codigo = %s 
       AND ord_codigo = %s 
       AND orp_eliminadoporusuario = 0 
       AND (plato.pla_codigo IS NOT NULL OR bebida.beb_codigo IS NOT NULL)",
    GetSQLValueString($row_datosmesas['mes_codigo'], "int"),
    GetSQLValueString($row_datosmesas['ord_codigo'], "int")
);


// Filtro de estado
if ($show_all == 1) {
    // Sin filtro por orp_estado
} elseif ($closed_sells == 1) {
    $query_total_productos .= " AND orp_estado = 1 AND DATE(orp_fechaagregado) = CURDATE()";
} else {
    $query_total_productos .= " AND orp_estado = 0";
}

// Filtros cocina/barra solo si no es show_all
if ($show_all != 1) {
    if ($cocina == 1 && $barra == 0) {
        $query_total_productos .= " AND (ordenproducto.pla_codigo IS NOT NULL AND plato.pla_cocina = 1)";
    } elseif ($cocina == 0 && $barra == 1) {
        $query_total_productos .= " AND (ordenproducto.beb_codigo IS NOT NULL AND bebida.beb_cocina = 1)";
    } elseif ($cocina == 1 && $barra == 1) {
        $query_total_productos .= " AND (
            (ordenproducto.pla_codigo IS NOT NULL AND plato.pla_cocina = 1) 
            OR 
            (ordenproducto.beb_codigo IS NOT NULL AND bebida.beb_cocina = 1)
        )";
    } elseif ($cocina == 0 && $barra == 0) {
        $query_total_productos .= " AND (plato.pla_cocina = 1 OR bebida.beb_cocina = 1)";
    }
}

$total_productos_result = mysql_query($query_total_productos, $conexion_restaurant) or die(mysql_error());
$total_productos = mysql_fetch_assoc($total_productos_result)['total'];


// Segundo: contar cuántos están en estado 2 (terminado)
$closed_sells = isset($filtros['closed_sells']) ? (int)$filtros['closed_sells'] : 0;
$show_all = isset($filtros['show_all']) ? (int)$filtros['show_all'] : 0;

$query_terminados = sprintf(
    "SELECT COUNT(*) as terminados 
     FROM ordenproducto 
     LEFT JOIN plato ON ordenproducto.pla_codigo = plato.pla_codigo 
     LEFT JOIN bebida ON ordenproducto.beb_codigo = bebida.beb_codigo 
     WHERE mes_codigo = %s 
       AND ord_codigo = %s 
       AND orp_eliminadoporusuario = 0 
       AND orp_preparacion = 2 
       AND (plato.pla_codigo IS NOT NULL OR bebida.beb_codigo IS NOT NULL)",
    GetSQLValueString($row_datosmesas['mes_codigo'], "int"),
    GetSQLValueString($row_datosmesas['ord_codigo'], "int")
);


// Condición por estado del producto
if ($show_all == 1) {
    // Mostrar todos los terminados, sin importar orp_estado
} elseif ($closed_sells == 1) {
    $query_terminados .= " AND orp_estado = 1 AND DATE(orp_fechaagregado) = CURDATE()";
} else {
    $query_terminados .= " AND orp_estado = 0";
}

// Filtros cocina/barra si no es show_all
if ($show_all != 1) {
    if ($cocina == 1 && $barra == 0) {
        $query_terminados .= " AND (ordenproducto.pla_codigo IS NOT NULL AND plato.pla_cocina = 1)";
    } elseif ($cocina == 0 && $barra == 1) {
        $query_terminados .= " AND (ordenproducto.beb_codigo IS NOT NULL AND bebida.beb_cocina = 1)";
    } elseif ($cocina == 1 && $barra == 1) {
        $query_terminados .= " AND (
            (ordenproducto.pla_codigo IS NOT NULL AND plato.pla_cocina = 1) 
            OR 
            (ordenproducto.beb_codigo IS NOT NULL AND bebida.beb_cocina = 1)
        )";
    } elseif ($cocina == 0 && $barra == 0) {
        $query_terminados .= " AND (plato.pla_cocina = 1 OR bebida.beb_cocina = 1)";
    }
}

$terminados_result = mysql_query($query_terminados, $conexion_restaurant) or die(mysql_error());
$terminados = mysql_fetch_assoc($terminados_result)['terminados'];

// Tercero: contar cuántos están en estado 1 (en preparación)
$closed_sells = isset($filtros['closed_sells']) ? (int)$filtros['closed_sells'] : 0;
$show_all = isset($filtros['show_all']) ? (int)$filtros['show_all'] : 0;

$query_en_preparacion = sprintf(
    "SELECT COUNT(*) as en_preparacion 
     FROM ordenproducto 
     LEFT JOIN plato ON ordenproducto.pla_codigo = plato.pla_codigo 
     LEFT JOIN bebida ON ordenproducto.beb_codigo = bebida.beb_codigo 
     WHERE mes_codigo = %s 
       AND ord_codigo = %s 
       AND orp_eliminadoporusuario = 0 
       AND orp_preparacion = 1 
       AND (plato.pla_codigo IS NOT NULL OR bebida.beb_codigo IS NOT NULL)",
    GetSQLValueString($row_datosmesas['mes_codigo'], "int"),
    GetSQLValueString($row_datosmesas['ord_codigo'], "int")
);


// Condición por estado
if ($show_all == 1) {
    // Mostrar todos los productos en preparación
} elseif ($closed_sells == 1) {
    $query_en_preparacion .= " AND orp_estado = 1 AND DATE(orp_fechaagregado) = CURDATE()";
} else {
    $query_en_preparacion .= " AND orp_estado = 0";
}

// Filtros cocina/barra si no es show_all
if ($show_all != 1) {
    if ($cocina == 1 && $barra == 0) {
        $query_en_preparacion .= " AND (ordenproducto.pla_codigo IS NOT NULL AND plato.pla_cocina = 1)";
    } elseif ($cocina == 0 && $barra == 1) {
        $query_en_preparacion .= " AND (ordenproducto.beb_codigo IS NOT NULL AND bebida.beb_cocina = 1)";
    } elseif ($cocina == 1 && $barra == 1) {
        $query_en_preparacion .= " AND (
            (ordenproducto.pla_codigo IS NOT NULL AND plato.pla_cocina = 1) 
            OR 
            (ordenproducto.beb_codigo IS NOT NULL AND bebida.beb_cocina = 1)
        )";
    } elseif ($cocina == 0 && $barra == 0) {
        $query_en_preparacion .= " AND (plato.pla_cocina = 1 OR bebida.beb_cocina = 1)";
    }
}

$en_preparacion_result = mysql_query($query_en_preparacion, $conexion_restaurant) or die(mysql_error());
$en_preparacion = mysql_fetch_assoc($en_preparacion_result)['en_preparacion'];





// Mostrar botones según reglas
if ($total_productos == $terminados) {
    // Todos terminados, no mostrar botón
} elseif ($total_productos == $en_preparacion) {
    // Todos en preparación -> mostrar "Terminar todo"
?>
    <button type="button" class="fudo-button fudo-button--primary fudo-button--primary success terminar-todo" data-mesa="<?php echo $row_datosmesas['mes_codigo']; ?>">
        Terminar todo
    </button>
<?php
} else {
    // Hay productos pendientes o mezclados -> mostrar "Preparar todo"
?>
    <button type="button" class="fudo-button fudo-button--primary preparar-todo" data-mesa="<?php echo $row_datosmesas['mes_codigo']; ?>">
        Preparar todo
    </button>
<?php
}
?>


      

     

        

<?php }
else{
?> 
<!--Los mozos atiendas -->
   <?php }?>
 </div> </div>

        
    <?php } while ($row_datosmesas = mysql_fetch_assoc($datosmesas)); ?>

<script type="text/javascript">
  

  
</script>

       </div> 