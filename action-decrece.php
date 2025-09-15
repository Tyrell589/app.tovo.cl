<?php  
 //action.php  
 session_start();  
 
 if(isset($_POST["product_id"]))  
 {  
      $order_table = '';  
      $message = '';  
      if($_POST["action"] == "decrece")  
      {  
           if(isset($_SESSION["shopping_cart"]))  
           {  
                $is_available = 0;  
                foreach($_SESSION["shopping_cart"] as $keys => $values)  
                {  
                     if($_SESSION["shopping_cart"][$keys]['product_id'] == $_POST["product_id"] && $_SESSION["shopping_cart"][$keys]['product_name'] == $_POST["product_name"])  
                     {  
                          $is_available++;  
                          $_SESSION["shopping_cart"][$keys]['product_quantity'] = $_SESSION["shopping_cart"][$keys]['product_quantity'] - $_POST["product_quantity"];  
                     }  
                }  
                if($is_available < 1)  
                {  
                     $item_array = array(  
                          'product_id'               =>     $_POST["product_id"],  
                          'product_name'               =>     $_POST["product_name"],  
                          'product_price'               =>     $_POST["product_price"],  
                          'product_quantity'          =>     $_POST["product_quantity"], 
                           'pla_codigo'          =>     $_POST["pla_codigo"], 
                          'beb_codigo'          =>     $_POST["beb_codigo"], 
                          'beb_vender'          =>     $_POST["beb_vender"], 
                          'beb_stocktotal'          =>     $_POST["beb_stocktotal"], 
                          'beb_control'          =>     $_POST["beb_control"], 
                          'pla_vender'          =>     $_POST["pla_vender"], 
                          'pla_stocktotal'          =>     $_POST["pla_stocktotal"], 
                          'pla_control'          =>     $_POST["pla_control"]     
                     );  
                     $_SESSION["shopping_cart"][] = $item_array;  
                }  
           }  
           else  
           {  
                $item_array = array(  
                     'product_id'               =>     $_POST["product_id"],  
                     'product_name'               =>     $_POST["product_name"],  
                     'product_price'               =>     $_POST["product_price"],  
                     'product_quantity'          =>     $_POST["product_quantity"], 
                      'pla_codigo'          =>     $_POST["pla_codigo"], 
                          'beb_codigo'          =>     $_POST["beb_codigo"], 
                          'beb_vender'          =>     $_POST["beb_vender"], 
                          'beb_stocktotal'          =>     $_POST["beb_stocktotal"], 
                          'beb_control'          =>     $_POST["beb_control"], 
                          'pla_vender'          =>     $_POST["pla_vender"], 
                          'pla_stocktotal'          =>     $_POST["pla_stocktotal"], 
                          'pla_control'          =>     $_POST["pla_control"]    
                );  
                $_SESSION["shopping_cart"][] = $item_array;  
           }  
      }  
      if($_POST["action"] == "remove")  
      {  
           foreach($_SESSION["shopping_cart"] as $keys => $values)  
           {  
                if($values["product_id"] == $_POST["product_id"] && $values["product_name"] == $_POST["product_name"])  
                {  
                     unset($_SESSION["shopping_cart"][$keys]);  
                     $message = '<label class="text-success">Product Removed</label>';  
                }  
           }  
      }  

      if($_POST["action"] == "quantity_change")  
      {  
           foreach($_SESSION["shopping_cart"] as $keys => $values)  
           {  
                if($_SESSION["shopping_cart"][$keys]['product_id'] == $_POST["product_id"] && $_SESSION["shopping_cart"][$keys]['product_name'] == $_POST["product_name"])  
                {  
                     $_SESSION["shopping_cart"][$keys]['product_quantity'] = $_POST["quantity"];  
                }  
           }  
      }  
            if($_POST["action"] == "price_change")  
      {  
           foreach($_SESSION["shopping_cart"] as $keys => $values)  
           {  
                if($_SESSION["shopping_cart"][$keys]['product_id'] == $_POST["product_id"] && $_SESSION["shopping_cart"][$keys]['product_name'] == $_POST["product_name"])  
                {  
                     $_SESSION["shopping_cart"][$keys]['product_quantity'] = $_POST["price"];  
                }  
           }  
      } 
      
  

      $output = array(  
           'order_table'     =>     $order_table,  
           'cart_item'          =>     count($_SESSION["shopping_cart"])  
      );  
  echo json_encode($output);  

 }  	
 if($_POST["action"] == 'empty')
	{
		unset($_SESSION["shopping_cart"]);
	}
 ?>
