<?php require_once('Connections/conexion_restaurant.php'); ?>   
<html>

<head>
<meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta content="TuRestobar" name="application-name">
    <meta name="theme-color" content="#005dab">
    <meta name="msapplication-navbutton-color" content="#005dab">
    <link href="imagenes/favicon.ico" rel="shortcut icon" type="image/x-icon">
    <title>Iniciar Sesión</title>
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <link rel="stylesheet" type="text/css" href="materialize/materialize.min.css">
  <link href="css/animate.css" rel="stylesheet">
 <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body {
      display: flex;
      min-height: 100vh;
      flex-direction: column;
    }

    main {
      flex: 1 0 auto;
    }

    body {
      background: #e9e9e9;
    }

  </style>
</head>

<body>

  <main>
    <center>
     
  <div class="section"></div>
      <div class="container">
      <div class="row">
          <div class="input-field col s12 center">
            <img src="imagenes/turestobaroscuro.png" alt="TuRestobar" style="width: 250px;" class="responsive-img valign profile-image-login animated fadeInDown">
            <p class="center login-form-text">Sistema de Gestión de Restaurantes</p>
          </div>
        </div>
        <div class="z-depth-1 grey lighten-4 row" style="display: inline-block; padding: 32px 32px 0px 32px;">
<div id="divquesemuestra"  class="message ng-binding  ng-scope" ng-class="LoginCtrl.messageClass" ng-if="LoginCtrl.message"><div class="chip">
El email ya está registrado!
   
  </div></div>
          <form class="col s12" action="usuario.php" id="loginForm"  method="post" name="form">
            <div class='row'>
              <div class='col s12'>
              </div>
            </div>

     

           

            <br />
            <center>
              <div class='row'>
                <button type="submit"  class='col s12 btn btn-large waves-effect'>Volver</button>
              </div>
            </center>
          </form>
        </div>
      </div>
      <a href="http://www.turestobar.com/">Desarrollado por TuRestobar</a>
    </center>

  
    <div class="section"></div>
  </main>

  <script type="text/javascript" src="materialize/jquery.min.js"></script>
  <script type="text/javascript" src="materialize/materialize.min.js"></script>

</body>

</html>