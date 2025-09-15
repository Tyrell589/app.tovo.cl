<?php  
 //action.php  
 session_start();  
 
 if(isset($_POST["ingre_id"]))  
 {  
      $order_table = '';  
      $message = '';  
      if($_POST["action"] == "decrece")  
      {  
           if(isset($_SESSION["shopping_cartadic"]))  
           {  
                $is_available = 0;  
                foreach($_SESSION["shopping_cartadic"] as $keys => $values)  
                {  
                     if($_SESSION["shopping_cartadic"][$keys]['ingre_id'] == $_POST["ingre_id"] && $_SESSION["shopping_cartadic"][$keys]['ingre_name'] == $_POST["ingre_name"])  
                     {  
                          $is_available++;  
                          $_SESSION["shopping_cartadic"][$keys]['ingre_quantity'] = $_SESSION["shopping_cartadic"][$keys]['ingre_quantity'] - $_POST["ingre_quantity"];  
                     }  
                }  
                if($is_available < 1)  
                {  
                     $item_array = array(  
                          'ingre_id'               =>     $_POST["ingre_id"],  
                          'ingre_name'               =>     $_POST["ingre_name"],  
                          'ingre_quantity'          =>     $_POST["ingre_quantity"],  
                          'ingre_costo'          =>     $_POST["ingre_costo"],      
                          'orp_codigoadic'          =>     $_POST["orp_codigoadic"]     
                     );  
                     $_SESSION["shopping_cartadic"][] = $item_array;  
                }  
           }  
           else  
           {  
                $item_array = array(  
                     'ingre_id'               =>     $_POST["ingre_id"],  
                     'ingre_name'               =>     $_POST["ingre_name"],  
                     'ingre_quantity'          =>     $_POST["ingre_quantity"],  
                          'ingre_costo'          =>     $_POST["ingre_costo"],   
                          'orp_codigoadic'          =>     $_POST["orp_codigoadic"]      
                );  
                $_SESSION["shopping_cartadic"][] = $item_array;  
           }  
      }  
      if($_POST["action"] == "remove")  
      {  
           foreach($_SESSION["shopping_cartadic"] as $keys => $values)  
           {  
                if($values["ingre_id"] == $_POST["ingre_id"] && $values["ingre_name"] == $_POST["ingre_name"])  
                {  
                     unset($_SESSION["shopping_cartadic"][$keys]);  
                     $message = '<label class="text-success">Product Removed</label>';  
                }  
           }  
      }  

      if($_POST["action"] == "quantity_changeadic")  
      {  
           foreach($_SESSION["shopping_cartadic"] as $keys => $values)  
           {  
                if($_SESSION["shopping_cartadic"][$keys]['ingre_id'] == $_POST["ingre_id"] && $_SESSION["shopping_cartadic"][$keys]['ingre_name'] == $_POST["ingre_name"])  
                {  
                     $_SESSION["shopping_cartadic"][$keys]['ingre_quantity'] = $_POST["quantityadic"];  
                }  
           }  
      }  

      
  

      $output = array(  
           'order_table'     =>     $order_table,  
           'cart_item'          =>     count($_SESSION["shopping_cartadic"])  
      );  
  echo json_encode($output);  

 }  	
 if($_POST["action"] == 'empty')
	{
		unset($_SESSION["shopping_cartadic"]);
	}
 ?>
