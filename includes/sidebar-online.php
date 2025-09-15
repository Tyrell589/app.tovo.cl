<ert-online-menu-sidebar class="sidebar sidebar--lg ng-scope  ng-isolate-scope ">
   <div class="ert-online-menu" ng-class="{'disabled': isOnlineMenuBlocked }">
    <ul>
  <li class="<?php if ($currentPage == 'online-menu.php' || strpos($fullUrl, 'online-menu.php?') === 0) echo 'active'; ?>">
    <a href="online-menu.php">
      <span class="nav-icon icon-menu-online-settings"></span>
      <span class="ng-binding">Configuración general</span>
    </a>
  </li>

  <li class="<?php if ($currentPage == 'online-diseno.php' || strpos($fullUrl, 'online-diseno.php?') === 0) echo 'active'; ?>">
    <a href="online-diseno.php">
      <span class="nav-icon icon-menu-online-ilustration"></span>
      <span class="ng-binding">Diseño</span>
    </a>
  </li>

  <li class="<?php if ($currentPage == 'online-apariencia.php' || strpos($fullUrl, 'online-apariencia.php?') === 0) echo 'active'; ?>">
    <a href="online-apariencia.php">
      <div class="ert-online-menu menu-entry">
        <span class="nav-icon icon-menu-online-design"></span>
        <span class="ng-binding">Colores y tipografías</span>
        <ert-icon-plus><img alt="Plus" loading="lazy" src="imagenes/plus-51589ba4c4.svg"></ert-icon-plus>
      </div>
    </a>
  </li>

  <li class="<?php if ($currentPage == 'online-horarios.php' || strpos($fullUrl, 'online-horarios.php?') === 0) echo 'active'; ?>">
    <a href="online-horarios.php">
      <span class="nav-icon icon-menu-online-shedule"></span>
      <span class="ng-binding">Horarios</span>
    </a>
  </li>

  <li class="<?php if ($currentPage == 'online-costo-envio.php' || strpos($fullUrl, 'online-costo-envio.php?') === 0) echo 'active'; ?>">
    <a href="online-costo-envio.php">
      <span class="nav-icon icon-menu-online-delivery"></span>
      <span class="ng-binding">Costos de envío</span>
    </a>
  </li>

  <li class="<?php if ($currentPage == 'online-ordenes.php' || strpos($fullUrl, 'online-ordenes.php?') === 0) echo 'active'; ?>">
    <a href="online-ordenes.php">
      <span class="nav-icon icon-menu-online-orders"></span>
      <span class="ng-binding">Gestión de pedidos</span>
    </a>
  </li>

  <li class="<?php if ($currentPage == 'online-seguimiento.php' || strpos($fullUrl, 'online-seguimiento.php?') === 0) echo 'active'; ?>">
    <a ui-sref="onlineMenu.onlineMenuTracking" href="online-seguimiento.php">
      <div class="ert-online-menu menu-entry">
        <span class="nav-icon icon-menu-online-orders-tracking"></span>
        <span class="ng-binding">Seguimiento de pedidos</span>
        <ert-icon-plus><img alt="Plus" loading="lazy" src="imagenes/plus-51589ba4c4.svg"></ert-icon-plus>
      </div>
    </a>
  </li>

  <li class="<?php if ($currentPage == 'online-cupones.php' || strpos($fullUrl, 'online-cupones.php?') === 0) echo 'active'; ?>">
    <a href="online-cupones.php">
      <div class="ert-online-menu menu-entry">
        <span class="nav-icon icon-menu-online-discount"></span>
        <span class="ng-binding">Cupones de descuento</span>
        <ert-icon-plus><img alt="Plus" loading="lazy" src="imagenes/plus-51589ba4c4.svg"></ert-icon-plus>
      </div>
    </a>
  </li>

  <li class="<?php if ($currentPage == 'online-medio-pago.php' || strpos($fullUrl, 'online-medio-pago.php?') === 0) echo 'active'; ?>">
    <a href="online-medio-pago.php">
      <span class="nav-icon icon-menu-online-payment-method"></span>
      <span class="ng-binding">Medios de Pago</span>
    </a>
  </li>

  <li class="<?php if ($currentPage == 'online-registro-cliente.php' || strpos($fullUrl, 'online-registro-cliente.php?') === 0) echo 'active'; ?>">
    <a href="online-registro-cliente.php">
      <div class="ert-online-menu menu-entry">
        <span class="nav-icon icon-system-user"></span>
        <span class="ng-binding">Registro de clientes</span>
        <ert-icon-plus><img alt="Plus" loading="lazy" src="imagenes/plus-51589ba4c4.svg"></ert-icon-plus>
      </div>
    </a>
  </li>
</ul>

   </div>
</ert-online-menu-sidebar>