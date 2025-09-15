<?php require_once('Connections/conexion_restaurant.php'); ?>

<html ng-app="app" ng-class="$root.fontSize" class="ng-scope  s2 ">
<div class="container">


<ui-view class="ng-scope "><div id="login" class="ng-scope "><div class="box">


<h1><img alt="SICOPA" src="imagenes/los-usuarios-de-foro-de-la-familia-icono-4429-96.png"  style="width=;width: initial;"></h1><!-- ngIf: LoginCtrl.message --><div class="message ng-binding  ng-scope  error " ng-class="LoginCtrl.messageClass" ng-if="LoginCtrl.message">Ya Existe el DNI en la Base de Datos</div><!-- end ngIf: LoginCtrl.message --><form action="clientes.php" id="loginForm" method="post" name="form" novalidate  class="ng-dirty ng-valid-parse   ng-valid ng-valid-required   "> <button class="button-submit" ng-click="LoginCtrl.authenticate()" ng-disabled="LoginCtrl.acceptDisabled()">Volver</button></form><div class="recover">¿No puedes ingresar? <a href="https://app.e-resto.com/users/password/new">Recuperar contraseña</a></div></div>



</div></ui-view>
</html>
    
<link rel="stylesheet" type="text/css" href="css/login.css"><link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="css/app.css"><link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">