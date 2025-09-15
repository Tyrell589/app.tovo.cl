<?php
if (!isset($_SESSION)) {
  session_start();
}
$MM_authorizedUsers = "1";
$MM_donotCheckaccess = "true";
function isAuthorized($strUsers, $strGroups, $UserName, $UserGroup) { 
  $isValid = False; 
  if (!empty($UserName)) { 
    $arrUsers = Explode(",", $strUsers); 
    $arrGroups = Explode(",", $strGroups); 
    if (in_array($UserName, $arrUsers)) { $isValid = true; } 
    if (in_array($UserGroup, $arrGroups)) { $isValid = true; } 
    if (($strUsers == "") && true) { $isValid = true; } 
  } 
  return $isValid; 
}
$MM_restrictGoTo = "login.php";
if (!((isset($_SESSION['MM_Username'])) && 
     (isAuthorized("",$MM_authorizedUsers, $_SESSION['MM_Username'], $_SESSION['MM_UserGroup'])))) {   
  header("Location: ". $MM_restrictGoTo); 
  exit;
}
?>

<?php require_once('Connections/conexion_restaurant.php'); ?>
<?php
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);

// Ventas diarias
$qVentas = "SELECT DATE(ord_fecha) AS fecha, SUM(ord_total) AS total
            FROM orden
            GROUP BY DATE(ord_fecha)
            ORDER BY fecha DESC LIMIT 30";
$rVentas = mysql_query($qVentas, $conexion_restaurant) or die(mysql_error());
$ventasLabels = [];
$ventasData = [];
while($row = mysql_fetch_assoc($rVentas)){
    $ventasLabels[] = $row['fecha'];
    $ventasData[] = $row['total'];
}

// Productos más vendidos
$qProductos = "SELECT COALESCE(p.pla_nombre, b.beb_nombre) AS producto, 
                      SUM(op.orp_cantidad) AS cantidad
               FROM ordenproducto op
               LEFT JOIN plato p ON op.pla_codigo = p.pla_codigo
               LEFT JOIN bebida b ON op.beb_codigo = b.beb_codigo
               GROUP BY producto
               ORDER BY cantidad DESC
               LIMIT 10";
$rProductos = mysql_query($qProductos, $conexion_restaurant) or die(mysql_error());
$prodLabels = [];
$prodData = [];
while($row = mysql_fetch_assoc($rProductos)){
    $prodLabels[] = $row['producto'];
    $prodData[] = $row['cantidad'];
}

// Mesas más usadas
$qMesas = "SELECT m.mes_numero, COUNT(o.ord_codigo) AS usos
           FROM orden o
           JOIN mesa m ON o.mes_codigo = m.mes_codigo
           GROUP BY m.mes_numero
           ORDER BY usos DESC";
$rMesas = mysql_query($qMesas, $conexion_restaurant) or die(mysql_error());
$mesaLabels = [];
$mesaData = [];
while($row = mysql_fetch_assoc($rMesas)){
    $mesaLabels[] = "Mesa ".$row['mes_numero'];
    $mesaData[] = $row['usos'];
}

// Arqueo de caja
$qCaja = "SELECT arq_fechaapertura, arq_montoinicial, arq_monto, arq_real, arq_diferencia
          FROM arqueodinero
          ORDER BY arq_fechaapertura DESC
          LIMIT 10";
$rCaja = mysql_query($qCaja, $conexion_restaurant) or die(mysql_error());
$cajaRows = [];
while($row = mysql_fetch_assoc($rCaja)){
    $cajaRows[] = $row;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Dashboard - Restaurant</title>
  <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <script src="js/jquery.js"></script>
  <script src="js/chartJS/Chart.min.js"></script>
</head>
<body>
<div class="container">
  <h1 class="text-center">📊 Dashboard del Restaurante</h1>
  <ul class="nav nav-tabs">
    <li class="active"><a data-toggle="tab" href="#ventas">Ventas</a></li>
    <li><a data-toggle="tab" href="#productos">Productos</a></li>
    <li><a data-toggle="tab" href="#mesas">Mesas</a></li>
    <li><a data-toggle="tab" href="#caja">Arqueo de Caja</a></li>
  </ul>

  <div class="tab-content">
    <!-- Ventas -->
    <div id="ventas" class="tab-pane fade in active">
      <h3>Ventas diarias</h3>
      <canvas id="chartVentas"></canvas>
    </div>
    <!-- Productos -->
    <div id="productos" class="tab-pane fade">
      <h3>Productos más vendidos</h3>
      <canvas id="chartProductos"></canvas>
    </div>
    <!-- Mesas -->
    <div id="mesas" class="tab-pane fade">
      <h3>Mesas más usadas</h3>
      <canvas id="chartMesas"></canvas>
    </div>
    <!-- Caja -->
    <div id="caja" class="tab-pane fade">
      <h3>Últimos arqueos de caja</h3>
      <table class="table table-striped">
        <tr>
          <th>Fecha</th><th>Monto Inicial</th><th>Monto</th><th>Real</th><th>Diferencia</th>
        </tr>
        <?php foreach($cajaRows as $c){ ?>
          <tr>
            <td><?php echo $c['arq_fechaapertura']; ?></td>
            <td><?php echo $c['arq_montoinicial']; ?></td>
            <td><?php echo $c['arq_monto']; ?></td>
            <td><?php echo $c['arq_real']; ?></td>
            <td><?php echo $c['arq_diferencia']; ?></td>
          </tr>
        <?php } ?>
      </table>
    </div>
  </div>
</div>

<script>
var ventasChart = new Chart(document.getElementById('chartVentas').getContext('2d'), {
  type: 'bar',
  data: {
    labels: <?php echo json_encode($ventasLabels); ?>,
    datasets: [{
      label: 'Total Ventas',
      data: <?php echo json_encode($ventasData); ?>,
      backgroundColor: '#38AE93'
    }]
  }
});

var prodChart = new Chart(document.getElementById('chartProductos').getContext('2d'), {
  type: 'bar',
  data: {
    labels: <?php echo json_encode($prodLabels); ?>,
    datasets: [{
      label: 'Cantidad vendida',
      data: <?php echo json_encode($prodData); ?>,
      backgroundColor: '#FF6384'
    }]
  }
});

var mesaChart = new Chart(document.getElementById('chartMesas').getContext('2d'), {
  type: 'bar',
  data: {
    labels: <?php echo json_encode($mesaLabels); ?>,
    datasets: [{
      label: 'Veces utilizadas',
      data: <?php echo json_encode($mesaData); ?>,
      backgroundColor: '#36A2EB'
    }]
  }
});
</script>

<script src="bootstrap/js/bootstrap.min.js"></script>
</body>
</html>
