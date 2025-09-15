
<!DOCTYPE html>
<html>
  <head>
    <meta charset='utf-8'>
    <title>
      Centro de ayuda de E-sicopa
    </title>
    <meta content='width=device-width, minimum-scale=1.0, maximum-scale=1.0' name='viewport'>
    <link href='../css/all.css' media='screen' rel='stylesheet' type='text/css'>

    <!-- / LEGACY FAVICON -->
    <link href="../img/favicon.ico" rel="shortcut icon" type="image/x-icon">

    <!-- / IOS ICON -->
    <meta content='E-sicopa' name='apple-mobile-web-app-title'>
    <meta content='yes' name='apple-mobile-web-app-capable'>
    <!-- / WINDOWS ICON -->
    <meta content='E-sicopa' name='application-name'>
    <meta content='#ff8833' name='msapplication-TileColor'>
    <meta charset='utf-8'>
  </head>
  <body>
    <header>
      <a class='brand' href='../'></a>
      <h1>
        Centro de ayuda
      </h1>
    </header>
    <div class='page'>
       <nav>
        <h2>
          Manual de E-sicopa
        </h2>
        <ul>
          <li>
            <a href='intro.php'>
              Introducción
            </a>
          </li>
          <li>
            <a href='first_access.php'>
              Primer ingreso
            </a>
          </li>
          <li class='active'>
            <a href='restaurant.php'>
              Sección restaurante
            </a>
            <ul>
              <li>
                <a href='restaurant.php#new-sale'>
                  Generar una venta
                </a>
              </li>
              <li>
                <a href='restaurant.php#print-control'>
                  Imprimir control de mesa
                </a>
              </li>
              <li>
                <a href='restaurant.php#close-table'>
                  Cierre de mesa
                </a>
              </li>
            </ul>
          </li>
          <li>
            <a href='sales.php'>
              Sección ventas
            </a>
            <ul>
              <li>
                <a href='sales.php#sales'>
                  Ventas
                </a>
              </li>
              <li>
                <a href='sales.php#cash-movements'>
                  Movimientos de caja
                </a>
              </li>
              <li>
                <a href='sales.php#cash-counts'>
                  Arqueos de caja
                </a>
              </li>
              <li>
                <a href='sales.php#tips'>
                  Propinas
                </a>
              </li>
            </ul>
          </li>
          
          <li>
            <a href='products.php'>
              Sección productos
            </a>
            <ul>
              <li>
                <a href='products.php#products'>
                  Productos
                </a>
              </li>
             
              <li>
                <a href='products.php#product_categories'>
                  Categorías de productos
                </a>
              </li>
              <li>
                <a href='products.php#ingredient_categories'>
                  Categorías de ingredientes
                </a>
              </li>
              <li>
                <a href='products.php#stock_control'>
                  Control de stock
                </a>
              </li>
              <li>
                <a href='products.php#stock_movements'>
                  Movimientos de stock
                </a>
              </li>
            </ul>
          </li>
          <li>
            <a href='guests.php'>
              Sección clientes
            </a>
            <ul>
              <li>
                <a href='guests.php#guests'>
                  Clientes
                </a>
              </li>
            </ul>
          </li>
          <li>
            <a href='stats.php'>
              Sección indicadores
            </a>
            <ul>
              <li>
                <a href='stats.php#products'>
                  Productos
                </a>
              </li>
              <li>
                <a href='stats.php#sales'>
                  Ventas
                </a>
              </li>
            </ul>
          </li>
          <li>
            <a href='admin.php'>
              Administración
            </a>
            <ul>
              <li>
                <a href='admin.php#rooms'>
                  Salas y mesas
                </a>
              </li>
               <li>
                <a href='admin.php#rooms'>
                 Productos
                </a>
              </li>
         
              <li>
               <li>
                <a href='admin.php#rooms'>
                 Categorías
                </a>
              </li><li>
                <a href='admin.php#users'>
                  Usuarios
                </a>
              </li>
              <li>
                <a href='admin.php#roles'>
                  Roles de usuario
                </a>
              </li>
              
            </ul>
          </li>
        </ul>
      </nav>
      <article>
         <main>
          <a name='intro'></a>
          <h1>Sección restaurante</h1>
          
          <p>Desde esta sección se maneja la operación del negocio gastronómico.</p>
          
          <p>La pantalla se encuentra dividida en dos partes:</p>
          
          <ul>
          <li>Izquierda: Salones y plano de mesas</li>
          <li>Derecha (panel auxiliar): información de la mesa seleccionada (cant. de
          personas, mozo, consumos, etc.)</li>
          </ul>
          
          <ol>
          <li>Generar una venta</li>
          <li>Imprimir control de mesa</li>
          <li>Cierre de mesa</li>
          </ol>
          <a name='new-sale'></a>
          <hr>
          
          <h2>1. Generar una venta</h2>
          
          <ol>
          <li><p>Hacer click en una mesa o escribir el número de mesa en el cuadro de
          búsqueda (arriba a la derecha).</p></li>
          <li><p>Completar los datos sobre la derecha (el único obligatorio es la cantidad de
          personas) y presionar la tecla <strong>&quot;Enter&quot;</strong> o hacer click en el botón <strong>&quot;Abrir
          Mesa&quot;</strong>. La mesa cambia a color rojo, lo que significa que está abierta.</p>
          
          <blockquote>
          <p><strong>Tip</strong>: Es importante cargar correctamente la cantidad de personas que
          ocupan una mesa, este dato es importante para la obtención de reportes e
          indicadores de gestión.</p>
          
          <p>El campo comentario puede ser utilizado para realizar advertencias de la
          mesa, por ejemplo: cliente celíaco, vegetariano o sin sal.</p>
          </blockquote></li>
          <li><p>Para adicionar un producto, una vez abierta una mesa, existen 3 métodos
          posibles:</p>
          
          <ul>
          <li>Escribiendo el nombre del producto, o el código del mismo donde dice
          <em>&quot;Buscar plato&quot;</em></li>
          <li>Buscando el producto dependiendo la categoria (Parte derecha)</em></li>
          <li>Mediante el panel derecho. Para acceder al mismo, se debe hacer click en el
          botón con el nombre de la categoría.
         </li>
          </ul>
          
      </li>
          <li><p>Una vez seleccionado el producto, se pueden modificar las cantidades,
          agregar comentarios o borrar los productos. En caso de tener los permisos
          adecuados.</p></li>
          <li><p>Revisar la lista y apretar <strong>&quot;Confirmar&quot;</strong>. Esta acción se mostrará en la pantalla de la cocina correspondiente en caso de tenerla configurada.</p>
          
          <blockquote>
          <p><strong>Aclaración</strong>: La confirmación modificará el stock de los productos automáticamente.</p>
          </blockquote></li>
          <li><p>En caso de querer agregar más productos, como por ejemplo los postres,
          repetir los pasos del 3 al 5.</p></li>
          </ol>
          
          <blockquote>
          <p><strong>Teclas rápidas</strong>: es posible usar combinaciones de teclas para
          seleccionar mesas o cerrar mesas</p>
          
          <ul>
          <li><p>CTRL + F + nº de mesa: para seleccionar una mesa</p></li>
          <li><p>CTRL + C (sobre una mesa seleccionada): para abrir diálogo de cierre de mesa</p></li>
          </ul>
          </blockquote>
          
          <!-- <h4>Descuentos</h4>
          
          <p>En el detalle de la mesa, en la parte inferior se pueden agregar descuentos
          haciendo click en el ícono con el símbolo <strong>&quot;%&quot;</strong>. Eso permite agregar un
          descuento en valores absolutos o como porcentaje del total.</p> -->
          <a name='print-control'></a>
          <hr>
          
          <h2>2. Imprimir control de mesa</h2>
          
          <p>Para emitir un ticket de <em>&quot;Control de Mesa&quot;</em> o <em>&quot;Pre-cuenta&quot;</em> con los consumos
          de la mesa se debe hacer click en el ícono con la leyenda <em>&quot;Imprimir Control de
          Mesa&quot;</em> arriba a la derecha en el panel auxiliar. Esta acción, además de
          imprimir, cambia la mesa a estado <em>&quot;pagando&quot;</em> mostrándola de color celeste.</p>
          <a name='close-table'></a>
          <hr>
          
          <h2>3. Cierre de mesa</h2>
          
          <ol>
          <li><p>Para realizar el cobro y cierre de la mesa, se debe hacer click en el botón
          <strong>&quot;Cerrar Mesa&quot;</strong>, lo cual abrirá una ventana donde pueden verse los consumos en
          la izquierda y los pagos sobre la derecha.</p></li>
          <li><p>Elegir el tipo de docmuento, medio de pago y el importe abonado (el sistema calcula el vuelto).
         <strong>&quot;+&quot;</strong> y
          luego cerrar la mesa.</p>
          
          <blockquote>
          <p>Al cerrar la mesa, el importe cobrado actualizará los valores en el <em>&quot;Arqueo
          de Caja&quot;</em>, generando el correspondiente registro de venta en la base de datos.</p>
          </blockquote></li>
          <li><p>Dentro de la ventana de cierre de mesa, se encuentra abajo a la izquierda,
          un ícono para imprimir el ticket fiscal, y otro, para abrir el cajón de dinero.</p>
          
          <blockquote>
          <p>El manejo de impresoras fiscales está disponible solamente para Perú.</p>
          </blockquote></li>
          <!-- <li><p>Para los casos donde esté activado el <em>&quot;Control de Propinas&quot;</em>, al cerrar la
          mesa, se visualizará el porcentaje e importe de propina sugerida. Una vez
          recibida la propina, se deberá modificar el valor de la misma de acuerdo al
          importe recibido.</p></li> -->
          </ol>
          
          <!-- <h4>Cierre parcial</h4>
          
          <p>En caso de querer cobrar solamente algunos productos, se debe tildar el
          casillero <strong>&quot;Cierre parcial&quot;</strong>, y luego, elegir los productos que se desean cobrar.
          Una vez finalizada la selección, agregar el medio de pago.</p>
          
          <p>El cierre parcial se finaliza con el botón <strong>&quot;Confirmar&quot;</strong>. La mesa
          permanecerá abierta hasta que decida cerrarse.</p>
          
          <blockquote>
          <p><strong>Tip</strong>: Esta opción es útil para mesas grandes, donde cada persona paga su consumo.</p>
          </blockquote> -->
        </main>
      </article>
    </div>
  </body>
</html>
