<?php
if (!isset($_SESSION)) {
  session_start();
}
$MM_authorizedUsers = "1";
$MM_donotCheckaccess = "true";

// *** Restrict Access To Page: Grant or deny access to this page
function isAuthorized($strUsers, $strGroups, $UserName, $UserGroup) { 
  // For security, start by assuming the visitor is NOT authorized. 
  $isValid = False; 

  // When a visitor has logged into this site, the Session variable MM_Username set equal to their username. 
  // Therefore, we know that a user is NOT logged in if that Session variable is blank. 
  if (!empty($UserName)) { 
    // Besides being logged in, you may restrict access to only certain users based on an ID established when they login. 
    // Parse the strings into arrays. 
    $arrUsers = Explode(",", $strUsers); 
    $arrGroups = Explode(",", $strGroups); 
    if (in_array($UserName, $arrUsers)) { 
      $isValid = true; 
    } 
    // Or, you may restrict access to only certain users based on their username. 
    if (in_array($UserGroup, $arrGroups)) { 
      $isValid = true; 
    } 
    if (($strUsers == "") && true) { 
      $isValid = true; 
    } 
  } 
  return $isValid; 
}

$MM_restrictGoTo = "login.php";
if (!((isset($_SESSION['MM_Username'])) && (isAuthorized("",$MM_authorizedUsers, $_SESSION['MM_Username'], $_SESSION['MM_UserGroup'])))) {   
  $MM_qsChar = "?";
  $MM_referrer = $_SERVER['PHP_SELF'];
  if (strpos($MM_restrictGoTo, "?")) $MM_qsChar = "&";
  if (isset($_SERVER['QUERY_STRING']) && strlen($_SERVER['QUERY_STRING']) >
0) $MM_referrer .= "?" . $_SERVER['QUERY_STRING']; $MM_restrictGoTo = $MM_restrictGoTo. $MM_qsChar . "accesscheck=" . urlencode($MM_referrer); header("Location: ". $MM_restrictGoTo); exit; } ?>
<?php require_once('Connections/conexion_restaurant.php'); ?>
<!DOCTYPE html>
<html lang="es">
    <!-- InstanceBegin template="/Templates/principal.dwt.php" codeOutsideHTMLIsLocked="false" -->
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
        <!-- InstanceBeginEditable name="doctitle" -->
        <title>Restaurant</title>
        <!-- InstanceEndEditable -->
        <!-- Bootstrap -->
        <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" />
        <link href="css/extra.css" rel="stylesheet" />
        <link href="css/app.css" rel="stylesheet" />
        <?php include("includes/findehead.php"); ?>
        <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
            <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
            <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
        <![endif]-->
        <!-- InstanceBeginEditable name="head" -->
        <!-- InstanceEndEditable -->
    </head>
    <body>
        <!-- InstanceBeginEditable name="Contenido" -->
        <?php include("includes/postbody.php"); ?>

        <div class="subtop"><div class="subtop-wrapper"></div></div>

        <div id="body">
            <main>
                <div class="wrapper">
                    <?php include("includes/sidebar-cuenta.php"); ?>

                    <div class="content">
                        <!-- uiView:  -->
                        <ui-view class="ng-scope">
                            <ert-account-payments class="ng-scope ng-isolate-scope">
                                <h1>Pagos</h1>
                                <!-- ngIf: paymentVerification() --><!-- ngIf: isActive() -->
                                <div class="settings-module ng-scope">
                                    <h4></h4>
                                    <div class="settings-wrapper">
                                        <div class="settings-box payment-countdown status-ok">
                                            <span class="icon icon-linecons-thumbs-up" style="border: none !important;"></span>
                                            <h5>¡Estás al día!</h5>
                                            <p>A principios del próximo mes te recordaremos el día de vencimiento del siguiente abono.</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- end ngIf: isActive() --><!-- ngIf: pendingPaymentWarning() --><!-- ngIf: pendingPaymentAlert() --><!-- ngIf: blockingAlert() -->
                                <hr />
                                <div class="settings-module">
                                    <h4>Realizar pago</h4>
                                    <div class="settings-wrapper">
                                        <div class="settings-box">
                                            <h5>Seleccionar modo de pago</h5>
                                            <p>Elige el modo de pago que te resulte más conveniente:</p>
                                            <div class="radio-group">
                                                <!-- ngRepeat: pm in selectablePaymentMethods -->
                                                <label class="radio ng-scope">
                                                    <input name="method" checked="checked" type="radio" value="mercado_pago" class="ng-pristine ng-untouched ng-valid ng-not-empty" /> <span class="ng-binding">Mercado Pago</span>
                                                </label>
                                                <!-- end ngRepeat: pm in selectablePaymentMethods -->
                                            </div>
                                            <hr />
                                            <ul class="list payment-options">
                                                <li class="active">
                                                    <label class="radio disabled">
                                                        <input name="option" type="radio" value="monthly" class="ng-pristine ng-untouched ng-valid ng-not-empty" /> <span>Pago mensual</span>
                                                        <span class="price ng-binding">$<?php echo number_format($row_obtenervariable['var_precio'], 0, ',', '.'); ?></span>
                                                    </label>
                                                </li>
                                            </ul>
                                            <!-- ngIf: paymentMethod === "mercado_pago" --><!-- ngIf: paymentMethod === "paypal" -->
                                            <div>
                                                <div class="button-container">
                                                    <ert-paypal-button plan="account.plan" class="ng-isolate-scope">
                                                        <?php
 if ($row_obtenervariable['var_tipoplan']==1)
{
?>
                                                       
                                                         <a>
<script src="https://www.mercadopago.cl/integrations/v1/web-payment-checkout.js"
data-preference-id="196580199-df4be48f-223c-40fa-9dff-3aa58a728d29" data-source="button">
</script>






</a>

                                           

                                                        <?php
  }
  else 
 { ?>
                                                        <form action="https://www.paypal.com/cgi-bin/webscr" data-skip-loading="" method="post" target="_blank" class="ng-pristine ng-valid">
                                                            <input id="cmd" name="cmd" type="hidden" value="_s-xclick" />
                                                            <input id="hosted_button_id" name="hosted_button_id" type="hidden" value="5ARYLN4PJUK9N" />
                                                            <button class="button button-action ng-binding" id="paypal_pay" name="submit" type="submit">
                                                                Pagar $<?php echo number_format($row_obtenervariable['var_precio'], 0, ',', '.'); ?>
                                                            </button>
                                                        </form>

                                                        <?php }?>
                                                    </ert-paypal-button>
                                                </div>
                                            </div>
                                            <!-- end ngIf: paymentMethod === "paypal" --><!-- ngIf: paymentMethod === "bank_transfer" -->
                                        </div>

                                        <div class="settings-help">
                                            <p><strong>¿Por qué estoy pagando esto?</strong></p>
                                            <p>Encuentra información sobre tu plan en la sección de Información de cuenta:</p>
                                            <p>
                                                <a href="mi-cuenta.php"><span>Información de cuenta</span></a>
                                            </p>
                                            <!-- ngIf: paymentMethod === "mercado_pago" || paymentMethod === "paypal" -->
                                            <div ng-if='paymentMethod === "mercado_pago" || paymentMethod === "paypal"' class="ng-scope">
                                                <hr />
                                                <p><strong>Suscripción</strong></p>
                                                <p>Suscríbete mediante tarjeta de crédito para realizar un pago automático cada mes, así no tienes que recordar pagar todos los meses.</p>
                                                <hr />
                                                <p><strong>Pago único</strong></p>
                                                <p>Paga el monto seleccionado por única vez. Tendrás que realizar un nuevo pago el próximo mes.</p>
                                            </div>
                                            <!-- end ngIf: paymentMethod === "mercado_pago" || paymentMethod === "paypal" -->
                                        </div>
                                    </div>
                                </div>
                                <div class="settings-module">
                                    <h4></h4>
                                    <div class="settings-wrapper">
                                        <div class="settings-box">
                                            <h5>Informe de pago</h5>
                                            <!-- ngIf: canReportPayment() -->
                                            <div ng-if="canReportPayment()" class="ng-scope">
                                                <p>
                                                    Si ya has realizado el pago correspondiente, por favor infórmanos, para que sepamos que el abono mensual ya fue cancelado, en caso de que haya demoras en la acreditación. Recuerda guardar
                                                    tu comprobante, es la única forma de acreditar el pago.
                                                </p>
                                                <div class="button-container">
                                                    <a class="button" target="_blank" href="#"><span>Informar Pago</span></a>
                                                </div>
                                            </div>
                                            <!-- end ngIf: canReportPayment() --><!-- ngIf: !canReportPayment() -->
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <div class="settings-module">
                                    <h4>Formas de pago</h4>
                                    <div class="settings-wrapper">
                                        <div class="settings-box">
                                            <!-- ngIf: canPayWith("bank_transfer") --><!-- ngIf: canPayWith("mercado_pago") --><!-- ngIf: canPayWith("paypal") -->
                                            <div ng-if='canPayWith("paypal")' class="ng-scope">
                                                <h5>Mercado Pago</h5>
                                                <p>Con este método, puedes elegir pagar con tarjeta de crédito o imprimir un cupón que luego podrás abonar en cualquier centro de pago habilitado por la plataforma. Esta forma de pago se procesa automáticamente y no requiere que se informe el abono..</p>
                                            </div>
                                            <!-- end ngIf: canPayWith("paypal") -->
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <div class="settings-module">
                                    <h4>Contacto</h4>
                                    <div class="settings-wrapper">
                                        <div class="settings-box">
                                            <p>Si tienes problemas con los medios mencionados u otros temas relacionados con el pago de tu abono, contáctanos por e-mail.</p>
                                            <ul class="list show">
                                                <li>
                                                    <label>
                                                        <span>E-mail</span> <strong><a class="link email ng-binding" href="mailto:#">contacto@tovo.cl</a></strong>
                                                    </label>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </ert-account-payments>
                        </ui-view>
                    </div>
                </div>
            </main>
        </div>

        <?php include("includes/prepie.php"); ?>

        <script src="bootstrap/js/jquery-1.11.3.min.js"></script>
        <script src="bootstrap/js/bootstrap.min.js"></script>
        <?php include("includes/pie.php"); ?>
        <!-- InstanceEndEditable -->
    </body>
    <!-- InstanceEnd -->
</html>
