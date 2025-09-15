<?php
session_start();
class sistema{
		public function conexion(){
			$host        = 'localhost';
			$usuario    = 'root';
			$password = '';
			$dataBase  = 'sicopa';
			
			$conexion = mysql_connect($host, $usuario, $password);
			$seleccion = mysql_select_db($dataBase, $conexion);
		
		}
		function mostrarAsistencias(){
			$sql = mysql_query("SELECT * FROM plato");
			$item = 0;
			if(mysql_num_rows($sql)>0){
				while($mostrar = mysql_fetch_array($sql)){
					$estudiantes = mysql_num_rows(mysql_query("SELECT * FROM plato WHERE pla_codigo = '".$mostrar['pla_codigo']."' "));
					$item = $item+1;
					echo '<tr>
								<td>'.$item.'</td>
								<td>'.$mostrar['pla_codigo'].'</td>
								<td>'.$mostrar['pla_nombre'].'</td>
								
								<td><input type="button" value="Detalle" class="btn btn-success" onClick="verDetalle(/'.$mostrar['cod_asistencia'].'/)"></td>
							</tr>';
				}
			}else{
				echo '<tr><td colspan="5">No se encontraron registros...</td></tr>';
			}
		}
}