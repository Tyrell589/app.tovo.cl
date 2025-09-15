<?php 

class csv
{
	
	public function import($file, $table)
	{
 
		$file = fopen($file, 'r');

		if ($table == 'plato') 
		{
		
		$query = "TRUNCATE $table";
        $result = mysql_query($query);	
		
			fgetcsv($file);
			while ($row = fgetcsv($file, 1000, ";") ) 
		{

		$value = "'". implode("','", $row) ."'";
		

			$query = "INSERT INTO $table (cat_codigo, pla_nombre, pla_precio, pla_vender, pla_estado, pla_menu) VALUES (". $value .")";
                echo $query;
				mysql_query("SET NAMES 'utf8'");								
				$result = mysql_query($query);
		}



		if (mysql_affected_rows() > 0) {

			header('Location: https://app.tovo.cl/');

		} else {

			return 0;
		}

		}


		
	}
}

 ?>