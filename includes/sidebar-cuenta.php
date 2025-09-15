<ert-account-sidebar class="sidebar"><h1>Mi Cuenta</h1>
<ul>
<li  class="<?php


if( $url=="http://$host/mi-cuenta.php?$query" || $url=="http://$host/mi-cuenta.php?$query" || $url=="http://$host/mi-cuenta.php")
{
  echo "active"; 
}else{
  echo ""; 
}
?> ">
<a  href="mi-cuenta.php"><span class="nav-icon-admin icon-linecons-desktop"></span> <span>Información de Cuenta</span></a></li>
<li  class="<?php


if( $url=="http://$host/mis-pagos.php?$query" || $url=="http://$host/mis-pagos.php?$query" || $url=="http://$host/mis-pagos.php")
{
  echo "active"; 
}else{
  echo ""; 
}
?>"><a  href="mis-pagos.php"><span class="nav-icon icon-admin-payments"></span> <span>Pagos</span></a>
</li>

<li  class="<?php


if( $url=="http://$host/mi-perfil.php?$query" || $url=="http://$host/mi-perfil.php?$query" || $url=="http://$host/mi-perfil.php")
{
  echo "active"; 
}else{
  echo ""; 
}
?>"><a  href="mi-perfil.php"><span class="nav-icon-admin icon-linecons-t-shirt"></span> <span>Perfil</span></a>
</li>
   <?php if($_SESSION['MM_IdRol'] == "1"){ 
?>
<li  class="<?php


if( $url=="http://$host/reset.php?$query" || $url=="http://$host/reset.php?$query" || $url=="http://$host/reset.php")
{
  echo "active"; 
}else{
  echo ""; 
}
?>"><a  href="reset.php"><span class="nav-icon-admin icon-linecons-database"></span> <span>Borrado de Datos</span></a>
</li>
<?php
} 
?>  
</ul></ert-account-sidebar>