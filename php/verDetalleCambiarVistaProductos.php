<?php
include('conexion.php');


$cod = $_POST['codigo'];
$codigo = substr($cod,1,-1);

$resultado = mysql_query("SELECT * FROM variable WHERE var_codigo = '$codigo' and var_listarproductos=1");



if(mysql_num_rows($resultado)>0){
    while($registro2 = mysql_fetch_array($resultado)){
  mysql_query("UPDATE variable set var_listarproductos=0 where  var_codigo = '$codigo'");
  }
}else{
    mysql_query("UPDATE variable set var_listarproductos=1 where  var_codigo = '$codigo'");
    
}
?>

<script type="text/javascript">
$(function(){
    $('#cambiarcssgrilla').click(function() {
//CODIGO PARA DESACTIVAR BOTON CUANDO LA MESA A CAMBIAR ES IGUAL AL DE LA ORDEN
   codmes = <?php
$cod = 1;
$codigo = 1;
$resultados = mysql_query("SELECT * FROM variable where var_codigo = '$codigo'");
while($mostrare = mysql_fetch_array($resultados)){
    echo ''.$mostrare['var_listarproductos'].'';}?>//Obtenemos el valor de la mesa
    
    var mes_cod = codmes;

if( mes_cod===1 ){

 $('#botonlistarproductos').addClass('icon-show-as-grid');
      $('#botonlistarproductos').removeClass('icon-show-as-list'); //oculto mediante id

  $('#botonlistarproductos2').removeClass('grid');
    document.getElementById( 'desapareceimagen' ).style.display = 'none';

}
else if( mes_cod===0 ){
        $('#botonlistarproductos').removeClass('icon-show-as-grid');
      $('#botonlistarproductos').addClass('icon-show-as-list'); //oculto mediante id
     
        $('#botonlistarproductos2').addClass('grid');
          document.getElementById( 'desapareceimagen' ).style.display = 'block';
    
    }

});
       
});

</script>