
<ert-admin-sidebar class="sidebar">
  <ul>
    <li class="<?php if (strpos($fullUrl, 'mesas') !== false || strpos($fullUrl, 'salon') !== false) echo 'active'; ?>">
      <a href="mesas.php">
        <span class="nav-icon-admin icon-linecons-shop"></span> <span>Salas y Mesas</span>
      </a>
    </li>

    <li class="<?php if (strpos($fullUrl, 'cocinas') !== false) echo 'active'; ?>">
      <a href="cocinas.php">
        <span class="nav-icon icon-admin-kitchens"></span> <span>Cocinas</span>
      </a>
    </li>

    <li class="<?php if (strpos($fullUrl, 'impresoras') !== false) echo 'active'; ?>">
      <a href="impresoras.php">
        <span class="nav-icon icon-admin-printer-orders"></span> <span>Impresoras</span>
      </a>
    </li>

    <li class="<?php if (strpos($fullUrl, 'instalador') !== false) echo 'active'; ?>">
      <a href="instalador.php">
        <span class="nav-icon icon-admin-printer-config"></span> <span>Instalador Impresora</span>
      </a>
    </li>

    <li class="<?php if (strpos($fullUrl, 'categorias') !== false || strpos($fullUrl, 'categoriasbebidas') !== false) echo 'active'; ?>">
      <a href="categorias.php">
        <span class="nav-icon-admin icon-linecons-attach"></span> <span>Categorias</span>
      </a>
    </li>

    <li class="<?php if (strpos($fullUrl, 'usuario') !== false) echo 'active'; ?>">
      <a href="usuario.php">
        <span class="nav-icon icon-admin-users"></span> <span>Usuarios</span>
      </a>
    </li>

    <li class="<?php if (strpos($fullUrl, 'roles') !== false) echo 'active'; ?>">
      <a href="roles.php">
        <span class="nav-icon icon-admin-profiles"></span> <span>Roles de usuario</span>
      </a>
    </li>

    <li class="<?php if (strpos($fullUrl, 'turnos') !== false) echo 'active'; ?>">
      <a href="turnos.php">
        <span class="nav-icon icon-admin-shifts"></span> <span>Turnos</span>
      </a>
    </li>

    <li class="<?php if (strpos($fullUrl, 'qr-menu') !== false) echo 'active'; ?>">
      <a href="qr-menu.php">
        <span class="nav-icon icon-admin-qr-menu"></span> <span>Carta QR</span>
      </a>
    </li>

    <li class="<?php if (strpos($fullUrl, 'medios-pago') !== false) echo 'active'; ?>">
      <a href="medios-pago.php">
        <span class="nav-icon icon-admin-payment-types"></span> <span>Medios de Pago</span>
      </a>
    </li>
<li  class="ng-isolate-scope  <?php if (strpos($fullUrl, 'cocina-kds.php') !== false) echo 'active'; ?> ">
<a  href="cocina-kds.php">
<span class="nav-icon icon-section-kds">
</span> <span class="ng-binding ">Monitor de Cocina</span></a></li>



    <li class="<?php if (strpos($fullUrl, 'configuracion') !== false) echo 'active'; ?>">
      <a href="configuracion.php">
        <span class="nav-icon icon-admin-settings"></span> <span>Preferencias</span>
      </a>
    </li>
  </ul>
</ert-admin-sidebar>
