<?php

function get_ordenListaProductos( $id ) {
    
    //Cambia por los detalles de tu base datos

include('Connections/conexion.php');
    if($database->connect_errno) {
        die("No se pudo conectar a la base de datos");
    }

    //PRIMER QUERY PARA DATOS DEL ORDENPRODUCTO
    $jsondata = array();
    
    //Sanitize ipnut y preparar query
 
    
    if ( $result = $database->query( "SELECT * FROM ordenproducto WHERE ordenproducto.ord_codigo='".$id."' and ordenproducto.orp_eliminadoporusuario=0 and orp_impresion=0") ) {
                 
        if( $result->num_rows > 0 ) {
            
            $jsondata["success"] = true;
            $jsondata["data"]["message"] = sprintf("Se han encontrado %d productos", $result->num_rows);
            $jsondata["data"]["users"] = array();
            $jsondata["data"]["pla_codigo"] = array();
            $jsondata["total"] = $result->num_rows;
            while( $row = $result->fetch_object() ) {
                //$jsondata["data"]["users"][] es un array no asociativo. Tendremos que utilizar JSON_FORCE_OBJECT en json_enconde
                //si no queremos recibir un array en lugar de un objeto JSON en la respuesta
                //ver http://www.php.net/manual/es/function.json-encode.php para más info
                $jsondata["data"]["users"][] = $row;
                  $jsondata["data"]["pla_codigo"][] = $row;
            }
            
        } else {
            
            $jsondata["success"] = false;
            $jsondata["data"] = array(
            'message' => 'No se encontró ningún resultado.'
            );
            
        }




        
        $result->close();
        
    } else {
        
        $jsondata["success"] = false;
        $jsondata["data"] = array(
        'message' => $database->error
        );
        
    }



    
    header('Content-type: application/json; charset=utf-8');
    echo json_encode($jsondata, JSON_FORCE_OBJECT);
    
    $database->close();
 

}



    
exit();                      