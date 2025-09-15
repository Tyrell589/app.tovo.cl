<?php
$con=mysqli_connect("localhost","root","","tovocl_appu");
if (mysqli_connect_errno())
{
	echo "Error en la conexión: " . mysqli_connect_error();
}
mysqli_set_charset($con,"utf8mb4");
mysqli_query($con, "SET NAMES 'utf8mb4'");
mysqli_query($con, "SET CHARACTER SET 'utf8mb4'");

//mysqli_set_charset($con,"utf8");
?>