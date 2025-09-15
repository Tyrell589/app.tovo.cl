<?php
// Es imprtante cambiar estos datos ya que con ello se busca la orden de cada usuario en ventas.php

//CAMBIAR A LOS DATOS DE TU CONEXION
$conexion = mysql_connect('localhost', 'tovocl_appu', '22018924jpcn');
mysql_select_db('tovocl_app', $conexion);
////---ESTOS DATOS SON TOMADOS PARA LA VARIABLE global $conexion-----//////
//CAMBIAR A LOS DATOS DE TU CONEXION
// Configuración de la codificación a utf8mb4
mysql_query("SET NAMES 'utf8mb4'", $conexion);
mysql_query("SET CHARACTER SET 'utf8mb4'", $conexion);

function fechaNormal($fecha){
		$nfecha = date('d/m/Y',strtotime($fecha));
		return $nfecha;
}


function ObtenerNombreUsuario($identificador)
{
    global $conexion;
    $query = sprintf("SELECT usu_login FROM usuario WHERE usu_codigo = %s", mysql_real_escape_string($identificador));
    $resultado = mysql_query($query, $conexion) or die(mysql_error());
    $fila = mysql_fetch_assoc($resultado);
    mysql_free_result($resultado);
    return $fila['usu_login'];
}


function ObtenerNumeritoMesa($identificador)
{
    global $conexion;
    $query = sprintf("SELECT mes_numero FROM mesa WHERE mes_codigo = %s", mysql_real_escape_string($identificador));
    $resultado = mysql_query($query, $conexion) or die(mysql_error());
    $fila = mysql_fetch_assoc($resultado);
    mysql_free_result($resultado);
    return $fila['mes_numero'];
}


function ObtenerNombresClient($identificador)
{
    global $conexion;
    $query = sprintf("SELECT cli_nombre FROM cliente WHERE cli_codigo = %s", mysql_real_escape_string($identificador));
    $resultado = mysql_query($query, $conexion) or die(mysql_error());
    $fila = mysql_fetch_assoc($resultado);
    mysql_free_result($resultado);
    return $fila['cli_nombre'];
}


function Obtenermonedas()
{
    global $conexion;
    $query = "SELECT var_moneda FROM variable";
    $resultado = mysql_query($query, $conexion) or die(mysql_error());
    $fila = mysql_fetch_assoc($resultado);
    mysql_free_result($resultado);
    return $fila['var_moneda'];
}


function Obtenernombrevar()
{
    global $conexion;
    $query = "SELECT var_nombre FROM variable";
    $resultado = mysql_query($query, $conexion) or die(mysql_error());
    $fila = mysql_fetch_assoc($resultado);
    mysql_free_result($resultado);
    return $fila['var_nombre'];
}


function ObtenerNombreProducto($identificador)
{
    global $conexion;
    $query = sprintf("SELECT pla_nombre FROM plato WHERE pla_codigo = %s", mysql_real_escape_string($identificador));
    $resultado = mysql_query($query, $conexion) or die(mysql_error());
    $fila = mysql_fetch_assoc($resultado);
    mysql_free_result($resultado);
    return $fila['pla_nombre'];
}


function ObtenerNombreBebida($identificador)
{
    global $conexion;
    $query = sprintf("SELECT beb_nombre FROM bebida WHERE beb_codigo = %s", mysql_real_escape_string($identificador));
    $resultado = mysql_query($query, $conexion) or die(mysql_error());
    $fila = mysql_fetch_assoc($resultado);
    mysql_free_result($resultado);
    return $fila['beb_nombre'];
}


function ObtenerNombreUnidad($identificador)
{
    global $conexion;
    $query = sprintf("SELECT uni_nombre FROM unidad WHERE uni_codigo = %s", mysql_real_escape_string($identificador));
    $resultado = mysql_query($query, $conexion) or die(mysql_error());
    $fila = mysql_fetch_assoc($resultado);
    mysql_free_result($resultado);
    return $fila['uni_nombre'];
}


function ObtenerNombreRol($identificador)
{
    global $conexion;
    $query = sprintf("SELECT rol_codigo FROM usuario WHERE usu_codigo = %s", mysql_real_escape_string($identificador));
    $resultado = mysql_query($query, $conexion) or die(mysql_error());
    $fila = mysql_fetch_assoc($resultado);
    mysql_free_result($resultado);
    return $fila['rol_codigo'];
}


function Obtenerlistarproductos()
{
    global $conexion;
    $query = "SELECT var_listarproductos FROM variable";
    $resultado = mysql_query($query, $conexion) or die(mysql_error());
    $fila = mysql_fetch_assoc($resultado);
    mysql_free_result($resultado);
    return $fila['var_listarproductos'];
}


function ObtenertextColor2($identificador)
{
    global $conexion;
    $query = sprintf("SELECT col_text FROM colores WHERE col_codigo = %s", mysql_real_escape_string($identificador));
    $resultado = mysql_query($query, $conexion) or die(mysql_error());
    $fila = mysql_fetch_assoc($resultado);
    mysql_free_result($resultado);
    return $fila['col_text'];
}


function ObtenertextIcono2($identificador)
{
    global $conexion;
    $query = sprintf("SELECT ico_text FROM iconos WHERE ico_codigo = %s", mysql_real_escape_string($identificador));
    $resultado = mysql_query($query, $conexion) or die(mysql_error());
    $fila = mysql_fetch_assoc($resultado);
    mysql_free_result($resultado);
    return $fila['ico_text'];
}


function Obtenericonfav()
{
    global $conexion;
    $query = "SELECT var_mostraiconfav FROM variable";
    $resultado = mysql_query($query, $conexion) or die(mysql_error());
    $fila = mysql_fetch_assoc($resultado);
    mysql_free_result($resultado);
    return $fila['var_mostraiconfav'];
}


function Obtenercodfav()
{
    global $conexion;
    $query = "SELECT var_mostrarcodfav FROM variable";
    $resultado = mysql_query($query, $conexion) or die(mysql_error());
    $fila = mysql_fetch_assoc($resultado);
    mysql_free_result($resultado);
    return $fila['var_mostrarcodfav'];
}


function Obtenercodigoplato($identificador)
{
    global $conexion;
    $query = sprintf("SELECT pla_codigo FROM ordenproductomenu WHERE opm_codigo = %s", mysql_real_escape_string($identificador));
    $resultado = mysql_query($query, $conexion) or die(mysql_error());
    $fila = mysql_fetch_assoc($resultado);
    mysql_free_result($resultado);
    return $fila['pla_codigo'];
}


function Obtenercodigobebida($identificador)
{
    global $conexion;
    $query = sprintf("SELECT beb_codigo FROM ordenproductomenu WHERE opm_codigo = %s", mysql_real_escape_string($identificador));
    $resultado = mysql_query($query, $conexion) or die(mysql_error());
    $fila = mysql_fetch_assoc($resultado);
    mysql_free_result($resultado);
    return $fila['beb_codigo'];
}


function Obtenercodigompago($identificador)
{
    global $conexion;
    $query = sprintf("SELECT tpa_nombre FROM tipopago WHERE tpa_codigo = %s", mysql_real_escape_string($identificador));
    $resultado = mysql_query($query, $conexion) or die(mysql_error());
    $fila = mysql_fetch_assoc($resultado);
    mysql_free_result($resultado);
    return $fila['tpa_nombre'];
}


function Obtenerprecioplato($identificador)
{
    global $conexion;
    $query = sprintf("SELECT pla_precio FROM plato WHERE pla_codigo = %s", mysql_real_escape_string($identificador));
    $resultado = mysql_query($query, $conexion) or die(mysql_error());
    $fila = mysql_fetch_assoc($resultado);
    mysql_free_result($resultado);
    return $fila['pla_precio'];
}


function Obtenerpreciobebida($identificador)
{
    global $conexion;
    $query = sprintf("SELECT beb_precio FROM bebida WHERE beb_codigo = %s", mysql_real_escape_string($identificador));
    $resultado = mysql_query($query, $conexion) or die(mysql_error());
    $fila = mysql_fetch_assoc($resultado);
    mysql_free_result($resultado);
    return $fila['beb_precio'];
}


function ObtenerNombreIngrediente($identificador)
{
    global $conexion;
    $query = sprintf("SELECT ing_nombre FROM ingrediente WHERE ing_codigo = %s", mysql_real_escape_string($identificador));
    $resultado = mysql_query($query, $conexion) or die(mysql_error());
    $fila = mysql_fetch_assoc($resultado);
    mysql_free_result($resultado);
    return $fila['ing_nombre'];
}


function ObtenerMesCod($identificador)
{
    global $conexion;
    $query = sprintf("SELECT mes_codigo FROM ordenproducto WHERE orp_codigo = %s", mysql_real_escape_string($identificador));
    $resultado = mysql_query($query, $conexion) or die(mysql_error());
    $fila = mysql_fetch_assoc($resultado);
    mysql_free_result($resultado);
    return $fila['mes_codigo'];
}


function ObtenerNombreTurno($identificador)
{
    global $conexion;
    $query = sprintf("SELECT tur_nombre FROM turno WHERE tur_codigo = %s", mysql_real_escape_string($identificador));
    $resultado = mysql_query($query, $conexion) or die(mysql_error());
    $fila = mysql_fetch_assoc($resultado);
    mysql_free_result($resultado);
    return $fila['tur_nombre'];
}


function ObtenerZonah()
{
    global $conexion;
    $query = "SELECT var_timezone FROM variable";
    $resultado = mysql_query($query, $conexion) or die(mysql_error());
    $fila = mysql_fetch_assoc($resultado);
    mysql_free_result($resultado);
    return $fila['var_timezone'];
}


function ObtenerNombreCatPlato($identificador)
{
    global $conexion;
    $query = sprintf("SELECT cat_nombre FROM categoriaplato WHERE cat_codigo = %s", mysql_real_escape_string($identificador));
    $resultado = mysql_query($query, $conexion) or die(mysql_error());
    $fila = mysql_fetch_assoc($resultado);
    mysql_free_result($resultado);
    return $fila['cat_nombre'];
}


function ObtenerNombreCatBebida($identificador)
{
    global $conexion;
    $query = sprintf("SELECT cbe_nombre FROM categoriabebida WHERE cbe_codigo = %s", mysql_real_escape_string($identificador));
    $resultado = mysql_query($query, $conexion) or die(mysql_error());
    $fila = mysql_fetch_assoc($resultado);
    mysql_free_result($resultado);
    return $fila['cbe_nombre'];
}


function ObtenerRolEditarPrecios($identificador)
{
    global $conexion;
    $query = sprintf("SELECT rol_editarprecios FROM rol WHERE rol_codigo = %s", mysql_real_escape_string($identificador));
    $resultado = mysql_query($query, $conexion) or die(mysql_error());
    $fila = mysql_fetch_assoc($resultado);
    mysql_free_result($resultado);
    return $fila['rol_editarprecios'];
}


function ObtenerRolEditarCostos($identificador)
{
    global $conexion;
    $query = sprintf("SELECT rol_editarcostos FROM rol WHERE rol_codigo = %s", mysql_real_escape_string($identificador));
    $resultado = mysql_query($query, $conexion) or die(mysql_error());
    $fila = mysql_fetch_assoc($resultado);
    mysql_free_result($resultado);
    return $fila['rol_editarcostos'];
}


function Obtenerlistarproductosonline()
{
    global $conexion;
    $query = "SELECT var_listarproductosmenuonline FROM variable";
    $resultado = mysql_query($query, $conexion) or die(mysql_error());
    $fila = mysql_fetch_assoc($resultado);
    mysql_free_result($resultado);
    return $fila['var_listarproductosmenuonline'];
}


function ObtenertextoOnlineSVG($identificador)
{
    global $conexion;
    $query = sprintf("SELECT imo_text FROM iconosonline WHERE imo_codigo = %s", mysql_real_escape_string($identificador));
    $resultado = mysql_query($query, $conexion) or die(mysql_error());
    $fila = mysql_fetch_assoc($resultado);
    mysql_free_result($resultado);
    return $fila['imo_text'];
}

// function ObtenertextoOnlineSVG($identificador)
// {
//     // Crear una conexión usando mysqli
//     $conexion = mysqli_connect('localhost', 'tovocl_appu', '', 'tovocl_app');
    
//     // Verificar si la conexión es exitosa
//     if (mysqli_connect_errno()) {
//         die("Conexión fallida: " . mysqli_connect_error());
//     }

//     // Usar una consulta preparada para evitar inyecciones SQL
//     $query_ConsultaFuncion = "SELECT imo_text FROM iconosonline WHERE imo_codigo = ?";
//     $stmt = mysqli_prepare($conexion, $query_ConsultaFuncion);

//     // Vincular el parámetro
//     mysqli_stmt_bind_param($stmt, 'i', $identificador);

//     // Ejecutar la consulta
//     mysqli_stmt_execute($stmt);

//     // Obtener el resultado
//     mysqli_stmt_bind_result($stmt, $imo_text);
    
//     // Recuperar los datos si existen
//     if (mysqli_stmt_fetch($stmt)) {
//         return $imo_text;
//     } else {
//         return null; // Si no se encuentra el texto
//     }

//     // Liberar los recursos y cerrar la conexión
//     mysqli_stmt_close($stmt);
//     mysqli_close($conexion);
// }
// se agrega 13042025
?>