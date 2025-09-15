function recargar(){    
       /// Aqui podemos enviarle alguna variable a nuestro script PHP
    var variable_post="Mi texto recargado";
       /// Invocamos a nuestro script PHP
    $.post("reload-mesas.php", { variable: variable_post }, function(data){

       /// Ponemos la respuesta de nuestro script en el DIV recargado
    $("#recargado").html(data);
    
    });         
}
function recargardev(){    

    var variable_post="Mi texto recargado";
       /// Invocamos a nuestro script PHP
    $.post("delivery-main.php", { variable: variable_post }, function(data){

       /// Ponemos la respuesta de nuestro script en el DIV recargado

 

$("#recargadodev").html(data);
//$('#recargadodev').find('main').remove();
//$("#div-resultsdelivery").html();
//$('#recargadodev').remove(); //oculto mediante id

//$('tr').removeClass('active');
//document.getElementById("div-resultsdelivery").remove();
//document.querySelector('div').removeAttribute('id');
    });         
}
function recargardevpre(){    

    var variable_post="Mi texto recargado";
       /// Invocamos a nuestro script PHP
    $.post("delivery-main.php", { variable: variable_post }, function(data){

       /// Ponemos la respuesta de nuestro script en el DIV recargado

 

$("#recargadodev").html(data);
document.getElementById("idpreparados").disabled = true;
//$('#recargadodev').find('main').remove();
//$("#div-resultsdelivery").html();
//$('#recargadodev').remove(); //oculto mediante id

//$('tr').removeClass('active');
//document.getElementById("div-resultsdelivery").remove();
//document.querySelector('div').removeAttribute('id');
    });         
}
function recargardevmenuon(){    

    var variable_post="Mi texto recargado";
       /// Invocamos a nuestro script PHP
    $.post("delivery-main.php", { variable: variable_post }, function(data){

       /// Ponemos la respuesta de nuestro script en el DIV recargado

 

$("#recargadodev").html(data);
document.getElementById("idmenuonline").disabled = true;
//$('#recargadodev').find('main').remove();
//$("#div-resultsdelivery").html();
//$('#recargadodev').remove(); //oculto mediante id

//$('tr').removeClass('active');
//document.getElementById("div-resultsdelivery").remove();
//document.querySelector('div').removeAttribute('id');
    });         
}
function recargardevenv(){    

    var variable_post="Mi texto recargado";
       /// Invocamos a nuestro script PHP
    $.post("delivery-main.php", { variable: variable_post }, function(data){

       /// Ponemos la respuesta de nuestro script en el DIV recargado

 

$("#recargadodev").html(data);
document.getElementById("idenviados").disabled = true;
//$('#recargadodev').find('main').remove();
//$("#div-resultsdelivery").html();
//$('#recargadodev').remove(); //oculto mediante id

//$('tr').removeClass('active');
//document.getElementById("div-resultsdelivery").remove();
//document.querySelector('div').removeAttribute('id');
    });         
}
function recargardevent(){    

    var variable_post="Mi texto recargado";
       /// Invocamos a nuestro script PHP
    $.post("delivery-main.php", { variable: variable_post }, function(data){

       /// Ponemos la respuesta de nuestro script en el DIV recargado

 

$("#recargadodev").html(data);
document.getElementById("identregados").disabled = true;
//$('#recargadodev').find('main').remove();
//$("#div-resultsdelivery").html();
//$('#recargadodev').remove(); //oculto mediante id

//$('tr').removeClass('active');
//document.getElementById("div-resultsdelivery").remove();
//document.querySelector('div').removeAttribute('id');
    });         
}

function recargardevmostrador(){    

    var variable_post="Mi texto recargado";
       /// Invocamos a nuestro script PHP
    $.post("mostrador-main.php", { variable: variable_post }, function(data){

       /// Ponemos la respuesta de nuestro script en el DIV recargado

 

$("#recargadodev").html(data);
//$('#recargadodev').find('main').remove();
//$("#div-resultsdelivery").html();
//$('#recargadodev').remove(); //oculto mediante id

//$('tr').removeClass('active');
//document.getElementById("div-resultsdelivery").remove();
//document.querySelector('div').removeAttribute('id');
    });         
}

function recargardevcoc(){    

    var variable_post="Mi texto recargado";
       /// Invocamos a nuestro script PHP
    $.post("cocina-main.php", { variable: variable_post }, function(data){

       /// Ponemos la respuesta de nuestro script en el DIV recargado

 

$("#recargadodev").html(data);
//$('#recargadodev').find('main').remove();
//$("#div-resultsdelivery").html();
//$('#recargadodev').remove(); //oculto mediante id

//$('tr').removeClass('active');
//document.getElementById("div-resultsdelivery").remove();
//document.querySelector('div').removeAttribute('id');
    });         
}

function recargardevbar(){    

    var variable_post="Mi texto recargado";
       /// Invocamos a nuestro script PHP
    $.post("barra-main.php", { variable: variable_post }, function(data){

       /// Ponemos la respuesta de nuestro script en el DIV recargado

 

$("#recargadodev").html(data);
//$('#recargadodev').find('main').remove();
//$("#div-resultsdelivery").html();
//$('#recargadodev').remove(); //oculto mediante id

//$('tr').removeClass('active');
//document.getElementById("div-resultsdelivery").remove();
//document.querySelector('div').removeAttribute('id');
    });         
}