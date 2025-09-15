<?php
if( isset($_GET['id']) ) {
    get_ordenProductos($_GET['id']);
  //   get_ordenOrden($_GET['id']);
    //  get_ordenImprimir($_GET['id']);
} else {
    die("Solicitud no válida.");
}


function get_ordenProductos( $id ) {
    
    //Cambia por los detalles de tu base datos
include('Connections/conexion.php');
    
    if($con->connect_errno) {
        die("No se pudo conectar a la base de datos");
    }
    
    //PRIMER QUERY PARA DATOS DEL ORDENPRODUCTO
    $jsondata = array();
    
    //Sanitize ipnut y preparar query

    if ( $result = $con->query( "SELECT   *
    FROM ordenproducto INNER JOIN plato 
            ON ordenproducto.pla_codigo = plato.pla_codigo
            INNER JOIN cocinas 
            ON plato.coc_codigo = cocinas.coc_codigo
            INNER JOIN impresoras 
            ON impresoras.coc_codigo = cocinas.coc_codigo
       INNER JOIN orden 
            ON ordenproducto.ord_codigo = orden.ord_codigo
            INNER JOIN usuario 
            ON (orden.usu_codigo = usuario.usu_codigo OR orden.usu_codigo = 0)
            INNER JOIN variable 
            ON variable.var_codigo = 1
 WHERE ordenproducto.ord_codigo = '".$id."'  and ordenproducto.orp_eliminadoporusuario=0 and ordenproducto.orp_impresion=0
         GROUP BY impresoras.imp_nombre
union 
         
SELECT   *
    FROM ordenproducto INNER JOIN bebida 
            ON ordenproducto.beb_codigo = bebida.beb_codigo
            INNER JOIN cocinas 
            ON bebida.coc_codigo = cocinas.coc_codigo
            INNER JOIN impresoras 
            ON impresoras.coc_codigo = cocinas.coc_codigo
       INNER JOIN orden 
            ON ordenproducto.ord_codigo = orden.ord_codigo
             INNER JOIN usuario 
            ON (orden.usu_codigo = usuario.usu_codigo OR orden.usu_codigo = 0)
            INNER JOIN variable 
            ON variable.var_codigo = 1
 WHERE ordenproducto.ord_codigo = '".$id."' and ordenproducto.orp_eliminadoporusuario=0 and ordenproducto.orp_impresion=0
         GROUP BY impresoras.imp_nombre  limit 1") ) {
        
        if( $result->num_rows > 0 ) {
           
            $jsondata["success"] = true;

            $jsondata["data"]["message"] = sprintf("Se han encontrado %d impresoras", $result->num_rows);
            $jsondata["data"]["users"] = array();
            $jsondata["data"]["pla_codigo"] = array();
            $jsondata["data"]["cli_codigo"] = array();
             $jsondata["total"] = $result->num_rows;
            while( $row = $result->fetch_object() ) {
                //$jsondata["data"]["users"][] es un array no asociativo. Tendremos que utilizar JSON_FORCE_OBJECT en json_enconde
                //si no queremos recibir un array en lugar de un objeto JSON en la respuesta
                //ver http://www.php.net/manual/es/function.json-encode.php para más info
                $jsondata["data"]["users"][] = $row;
                  $jsondata["data"]["pla_codigo"][] = $row;
                    $jsondata["data"]["cli_codigo"][] = $row;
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
        'message' => $con->error
        );
        
    }



    
    header('Content-type: application/json; charset=utf-8');
    echo json_encode($jsondata, JSON_FORCE_OBJECT);

    $con->close();
    
}

exit();   
