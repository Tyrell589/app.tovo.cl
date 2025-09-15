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
  $currentPage = basename($_SERVER['PHP_SELF']);
  $query = isset($_SERVER['QUERY_STRING']) ? $_SERVER['QUERY_STRING'] : '';
  $fullUrl = $currentPage . ($query ? '?' . $query : '');

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_obtenervariable = "SELECT * FROM variable";
$obtenervariable = mysql_query($query_obtenervariable, $conexion_restaurant) or die(mysql_error());
$row_obtenervariable = mysql_fetch_assoc($obtenervariable);
$totalRows_obtenervariable = mysql_num_rows($obtenervariable);

//MUESTRA TODOS LOS MEDIOS DE PAGO PARA EL SELECTED
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultatipopagos = "SELECT * FROM tipopago where tipopago.tpa_estado=1 ORDER BY tipopago.tpa_codigo ASC";
$consultatipopagos = mysql_query($query_consultatipopagos, $conexion_restaurant) or die(mysql_error());
$row_consultatipopagos = mysql_fetch_assoc($consultatipopagos);
$totalRows_consultatipopagos = mysql_num_rows($consultatipopagos);




function ObtenerportadaUsuario($identificador)
{
global $database_hotel,$hotel;
mysql_select_db($database_hotel, $hotel);
$query_ConsultaFuncion = sprintf("SELECT usuario.usu_imagenportada FROM usuario WHERE usuario.usu_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$hotel) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['usu_imagenportada'];

mysql_free_result($row_ConsultaFuncion);



}

function ObtenerPrecioHab($identificador)
{
global $database_hotel,$hotel;
mysql_select_db($database_hotel, $hotel);
$query_ConsultaFuncion = sprintf("SELECT hab_costo FROM habitacion WHERE hab_codigo = %s", $identificador);
$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$hotel) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['hab_costo'];

mysql_free_result($row_ConsultaFuncion);


}
function ObtenerNombresUsuarios($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT usuario.usu_nombre FROM usuario WHERE usuario.usu_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['usu_nombre'];

mysql_free_result($row_ConsultaFuncion);



}
function ObtenerNombresClient($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT cliente.cli_nombre FROM cliente WHERE cliente.cli_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['cli_nombre'];

mysql_free_result($row_ConsultaFuncion);



}
function ObtenerNumeroTelefono($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT cliente.cli_telefono FROM cliente WHERE cliente.cli_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['cli_telefono'];

mysql_free_result($row_ConsultaFuncion);



}
function ObtenerDireccion($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT cliente.cli_direccion FROM cliente WHERE cliente.cli_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['cli_direccion'];

mysql_free_result($row_ConsultaFuncion);



}
function ObtenerComentarioCliente($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT cliente.cli_comentario FROM cliente WHERE cliente.cli_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['cli_comentario'];

mysql_free_result($row_ConsultaFuncion);



}

function ObtenerCorreoCliente($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT cliente.cli_email FROM cliente WHERE cliente.cli_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['cli_email'];

mysql_free_result($row_ConsultaFuncion);



}
function ObtenerNumero($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT cliente.cli_numero FROM cliente WHERE cliente.cli_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['cli_numero'];

mysql_free_result($row_ConsultaFuncion);



}
function ObtenerPiso($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT cliente.cli_piso FROM cliente WHERE cliente.cli_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['cli_piso'];

mysql_free_result($row_ConsultaFuncion);



}
function ObtenerBarrio($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT cliente.cli_barrio FROM cliente WHERE cliente.cli_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['cli_barrio'];

mysql_free_result($row_ConsultaFuncion);



}
function ObtenerApellidoPaternoClient($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT cliente.cli_apellidopat FROM cliente WHERE cliente.cli_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['cli_apellidopat'];

mysql_free_result($row_ConsultaFuncion);



}

function ObtenerApellidoMaternoClient($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT cliente.cli_apellidomat FROM cliente WHERE cliente.cli_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['cli_apellidomat'];

mysql_free_result($row_ConsultaFuncion);



}

function ObtenerDireccionClient($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT cliente.cli_direccion FROM cliente WHERE cliente.cli_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['cli_direccion'];

mysql_free_result($row_ConsultaFuncion);



}

function ObtenerdniClient($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT cliente.cli_dni FROM cliente WHERE cliente.cli_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['cli_dni'];

mysql_free_result($row_ConsultaFuncion);



}
function ObtenerRUCClient($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT cliente.cli_ruc FROM cliente WHERE cliente.cli_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['cli_ruc'];

mysql_free_result($row_ConsultaFuncion);



}
function ObtenerApellidosUsuariospaterno($identificador)
{
global $database_hotel,$hotel;
mysql_select_db($database_hotel, $hotel);
$query_ConsultaFuncion = sprintf("SELECT usuario.usu_apepaterno FROM usuario WHERE usuario.usu_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$hotel) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['usu_apepaterno'];

mysql_free_result($row_ConsultaFuncion);



}
function ObtenerApellidosUsuariosmaterno($identificador)
{
global $database_hotel,$hotel;
mysql_select_db($database_hotel, $hotel);
$query_ConsultaFuncion = sprintf("SELECT usuario.usu_apematerno FROM usuario WHERE usuario.usu_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$hotel) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['usu_apematerno'];

mysql_free_result($row_ConsultaFuncion);



}

function ObtenerNombreUsuario($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT usuario.usu_login FROM usuario WHERE usuario.usu_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['usu_login'];

mysql_free_result($row_ConsultaFuncion);



}

function ObtenerNumeroMesa($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT mesa.mes_numero FROM mesa WHERE mesa.mes_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['mes_numero'];

mysql_free_result($row_ConsultaFuncion);



}

function ObtenerEstadoMesa($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT mesa.mes_estado FROM mesa WHERE mesa.mes_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['mes_estado'];

mysql_free_result($row_ConsultaFuncion);



}


function ObtenerfotoUsuario($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT usuario.usu_imagenperfil FROM usuario WHERE usuario.usu_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['usu_imagenperfil'];

mysql_free_result($row_ConsultaFuncion);



}

function ObtenerNombreCategoriaPlato($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT cat_nombre FROM categoriaplato WHERE cat_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['cat_nombre'];

mysql_free_result($row_ConsultaFuncion);


}

function ObtenerNombreCategoriaMesa($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT cme_nombre FROM categoriamesa WHERE cme_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['cme_nombre'];

mysql_free_result($row_ConsultaFuncion);


}
function ObtenerNombreCategoriaBebida($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT cbe_nombre FROM categoriabebida WHERE cbe_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['cbe_nombre'];

mysql_free_result($row_ConsultaFuncion);


}
function ObtenerNombreUnidad($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT uni_nombre FROM unidad WHERE uni_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['uni_nombre'];

mysql_free_result($row_ConsultaFuncion);


}

function ObtenerNombreCategoriaIngrediente($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT cin_nombre FROM categoriaingrediente WHERE cin_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['cin_nombre'];

mysql_free_result($row_ConsultaFuncion);


}

function ObtenerNombreIngrediente($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT ing_nombre FROM ingrediente WHERE ing_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['ing_nombre'];

mysql_free_result($row_ConsultaFuncion);


}
function ObtenerNombreRoles($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT rol_nombre FROM rol WHERE rol_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['rol_nombre'];

mysql_free_result($row_ConsultaFuncion);



function ObtenerimagenUsuario2($identificador)
{

if (is_file("images/usuarios/".$identificador.".jpg"))
{
	?>
    <img src="images/usuarios/<?php echo  $identificador; ?>.jpg" width="35" />
    <?php
	}
else{
?>
    <img src="images/default.jpg" width="35" />
    <?php
}

}
}


function ObtenerNombreCliente($identificador)
{
global $database_conexion_SICOPA,$conexion_SICOPA;
mysql_select_db($database_conexion_SICOPA, $conexion_SICOPA);
$query_ConsultaFuncion = sprintf("SELECT cli_nombre FROM cliente WHERE cli_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_SICOPA) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['cli_nombre'];

mysql_free_result($row_ConsultaFuncion);




}
function ObtenerApellidopat($identificador)
{
global $database_conexion_SICOPA,$conexion_SICOPA;
mysql_select_db($database_conexion_SICOPA, $conexion_SICOPA);
$query_ConsultaFuncion = sprintf("SELECT cli_apellidopat FROM cliente WHERE cli_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_SICOPA) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['cli_apellidopat'];

mysql_free_result($row_ConsultaFuncion);




}
function ObtenerApellidomat($identificador)
{
global $database_conexion_SICOPA,$conexion_SICOPA;
mysql_select_db($database_conexion_SICOPA, $conexion_SICOPA);
$query_ConsultaFuncion = sprintf("SELECT cli_apellidomat FROM cliente WHERE cli_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_SICOPA) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['cli_apellidomat'];

mysql_free_result($row_ConsultaFuncion);




}

 function ObtenerNombreProducto($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT pla_nombre FROM plato WHERE pla_codigo = %s", $identificador);
$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['pla_nombre'];

mysql_free_result($row_ConsultaFuncion);


}
 function ObtenerNombreBebida($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT beb_nombre FROM bebida WHERE beb_codigo = %s", $identificador);
$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['beb_nombre'];

mysql_free_result($row_ConsultaFuncion);


}
 function ObtenertextIcono($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT ico_text FROM iconos WHERE ico_codigo = %s", $identificador);
$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['ico_text'];

mysql_free_result($row_ConsultaFuncion);


}
 function ObtenertextColor($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT col_text FROM colores WHERE col_codigo = %s", $identificador);
$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['col_text'];

mysql_free_result($row_ConsultaFuncion);


}

function ObtenerNombreCocinas($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT coc_nombre FROM cocinas WHERE coc_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['coc_nombre'];

mysql_free_result($row_ConsultaFuncion);


}

function ObtenerRolCerrarMesa($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT rol_cerrarmesa FROM rol WHERE rol_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['rol_cerrarmesa'];

mysql_free_result($row_ConsultaFuncion);

}

function ObtenerRolCrearAdiciones($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT rol_crearadiciones FROM rol WHERE rol_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['rol_crearadiciones'];

mysql_free_result($row_ConsultaFuncion);

}

function ObtenerRolCancelarAdiciones($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT rol_cancelaradiciones FROM rol WHERE rol_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['rol_cancelaradiciones'];

mysql_free_result($row_ConsultaFuncion);

}

function ObtenerRolListarVentas($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT rol_listarventas FROM rol WHERE rol_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['rol_listarventas'];

mysql_free_result($row_ConsultaFuncion);

}

function ObtenerimagenUsuarioPortada($identificador)
{

if (is_file("images/usuarios/portada".$identificador.".jpg"))
{
	?>
    <img src="images/usuarios/portada/<?php echo  $identificador; ?>.jpg"  />
    <?php
	}
else{
?>
    <img src="images/usuarios/default_portada.jpg" />
    <?php
}

}
function ObtenerimagenUsuario($identificador)
{

if (is_file("images/usuarios/".$identificador.".jpg"))
{
	?>
    <img src="images/usuarios/<?php echo  $identificador; ?>.jpg" width="140" />
    <?php
	}
else{
?>
    <img src="images/default.jpg" width="140" />
    <?php
}

}
function ObtenerimagenUsuario2($identificador)
{

if (is_file("images/usuarios/".$identificador.".jpg"))
{
	?>
    <img src="images/usuarios/<?php echo  $identificador; ?>.jpg" width="35" />
    <?php
	}
else{
?>
    <img src="images/default.jpg" width="35" />
    <?php
}

}
function ObtenerNombrePrecio($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT pla_precio FROM plato WHERE pla_codigo = %s", $identificador);
$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['pla_precio'];

mysql_free_result($row_ConsultaFuncion);


}
function ObtenerNombrePrecioBebida($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT beb_precio FROM bebida WHERE beb_codigo = %s", $identificador);
$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['beb_precio'];

mysql_free_result($row_ConsultaFuncion);


}


function ObtenerNombreMpago($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT tipopago.tpa_nombre FROM tipopago WHERE tipopago.tpa_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['tpa_nombre'];

mysql_free_result($row_ConsultaFuncion);



}

function ObtenerDescuentoOnlineValor($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT cupon.cup_valor FROM cupon WHERE cupon.cup_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['cup_valor'];

mysql_free_result($row_ConsultaFuncion);
}

function ObtenerDescuentoOnlineTipo($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT cupon.cup_tipodescuento FROM cupon WHERE cupon.cup_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['cup_tipodescuento'];

mysql_free_result($row_ConsultaFuncion);
}
function ObtenerDescuentoOnlineNombre($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT cupon.cup_numcodigo FROM cupon WHERE cupon.cup_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['cup_numcodigo'];

mysql_free_result($row_ConsultaFuncion);
}

//COMO TEXTO RECIBE
function ObtenerPaisZona($identificador)
{
    global $database_conexion_restaurant, $conexion_restaurant;

    mysql_select_db($database_conexion_restaurant, $conexion_restaurant);

    // Forzar uso de UTF-8 en la conexión
    mysql_query("SET NAMES 'utf8'", $conexion_restaurant);

    $query_ConsultaFuncion = sprintf(
        "SELECT timezones.pais FROM timezones WHERE timezones.timezone = '%s'",
        mysql_real_escape_string($identificador)
    );

    $ConsultaFuncion = mysql_query($query_ConsultaFuncion, $conexion_restaurant) or die(mysql_error());
    $row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
    
    $resultado = isset($row_ConsultaFuncion['pais']) ? $row_ConsultaFuncion['pais'] : 'Desconocido';

    mysql_free_result($ConsultaFuncion);

    return $resultado;
}




function replace_specials_characters($s) {
    // $s = mb_convert_encoding($s, 'UTF-8','');
    $s = preg_replace("/á|à|â|ã|ª/","a",$s);
    $s = preg_replace("/Á|À|Â|Ã/","A",$s);
    $s = preg_replace("/é|è|ê/","e",$s);
    $s = preg_replace("/É|È|Ê/","E",$s);
    $s = preg_replace("/í|ì|î/","i",$s);
    $s = preg_replace("/Í|Ì|Î/","I",$s);
    $s = preg_replace("/ó|ò|ô|õ|º/","o",$s);
    $s = preg_replace("/Ó|Ò|Ô|Õ/","O",$s);
    $s = preg_replace("/ú|ù|û/","u",$s);
    $s = preg_replace("/Ú|Ù|Û/","U",$s);
    $s = str_replace(" ","_",$s);
    $s = str_replace("ñ","n",$s);
    $s = str_replace("Ñ","N",$s);
    
    $s = preg_replace('/[^a-zA-Z0-9_.-]/', '', $s);
    return $s;
  }

  function quitar_tildes($cadena) {
$no_permitidas= array ("á","é","í","ó","ú","Á","É","Í","Ó","Ú","ñ","À","Ã","Ì","Ò","Ù","Ã™","Ã ","Ã¨","Ã¬","Ã²","Ã¹","ç","Ç","Ã¢","ê","Ã®","Ã´","Ã»","Ã‚","ÃŠ","ÃŽ","Ã”","Ã›","ü","Ã¶","Ã–","Ã¯","Ã¤","«","Ò","Ã","Ã„","Ã‹");
$permitidas= array ("a","e","i","o","u","A","E","I","O","U","n","N","A","E","I","O","U","a","e","i","o","u","c","C","a","e","i","o","u","A","E","I","O","U","u","o","O","i","a","e","U","I","A","E");
$texto = str_replace($no_permitidas, $permitidas ,$cadena);
return $texto;
}

  function clean($string) {
   $string = str_replace(' ', '_', $string); // Replaces all spaces with hyphens.

  //$string = preg_replace('/[^A-Za-z0-9\-]/', '', $string); // Removes special chars.

   return preg_replace('/-+/', '_', $string); // Replaces multiple hyphens with single one.
}
//FORMATEO DE FECHAS
function DateToQuotedMySQLDate($Fecha) 
{ 
$Parte1 = substr($Fecha, 0, 10);
$Parte2 = substr($Fecha, 10, 18);

if ($Parte1<>""){ 
   $trozos=explode("/",$Parte1,3); 
   return $trozos[2]."-".$trozos[1]."-".$trozos[0].$Parte2; } 
else 
   {return "NULL";} 
} 

function MySQLDateToDateHORA($MySQLFecha) 
{ 
if (($MySQLFecha == "") or ($MySQLFecha == "0000-00-00") ) 
    {return "";} 
else 
    {return date("H:i",strtotime($MySQLFecha));} 
} 

function MySQLDateToDateDIA($MySQLFecha) 
{ 
if (($MySQLFecha == "") or ($MySQLFecha == "0000-00-00") ) 
    {return "";} 
else 
    {return date("d/m/Y",strtotime($MySQLFecha));} 
}
//Agregando query 11/03/2025
function ObtenerUsuarioMesa($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT mesa.usu_codigo FROM mesa WHERE mesa.mes_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);

return $row_ConsultaFuncion['usu_codigo'];

mysql_free_result($row_ConsultaFuncion);
}
//Agregando query 11/03/2025
//Agregando query 11/04/2025
function ObtenertextoOnlineSVG2($identificador)
{
global $database_conexion_restaurant,$conexion_restaurant;
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ConsultaFuncion = sprintf("SELECT iconosonline.imo_text FROM iconosonline WHERE iconosonline.imo_codigo = %s", $identificador);

$ConsultaFuncion = mysql_query($query_ConsultaFuncion,$conexion_restaurant) or die(mysql_error());
$row_ConsultaFuncion = mysql_fetch_assoc($ConsultaFuncion);
$totalRows_ConsultaFuncion =mysql_num_rows($ConsultaFuncion);


return $row_ConsultaFuncion['imo_text'];

mysql_free_result($row_ConsultaFuncion);
}
//Agregando query 11/04/2025


 ?>
