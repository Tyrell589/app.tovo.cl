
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
          <li>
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
          <li class='active'>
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
              </li>  <li>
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
          <h1>Sección ventas</h1>
          
          <p>Desde este menú pueden ver las ventas en curso e históricas, y lo referente al
          manejo de caja, movimientos de caja y arqueo de caja.</p>
          
          <ol>
          <li>Ventas</li>
          <li>Movimientos de caja</li>
          <li>Arqueos de caja</li>

          </ol>
          <a name='sales'></a>
          <hr>
          
          <h2>1. Ventas</h2>
          
          <h4>Ver ventas</h4>
          
          <p>El listado de ventas se puede  elegir un rango
          específico de fecha y hora.</p>
          
          <p>Existen otros filtros disponibles dentro de la misma pantalla (Estado de venta,
          Camarero, Cliente, Medios de Pago).</p>
          
          <p>El resultado de la búsqueda puede verse en la ventana central y haciendo click
          sobre una venta se muestra el detalle en el panel de la derecha.</p>
          
         <!--  <h4>Exportar ventas</h4>
          
          <p>Las ventas también pueden exportarse haciendo click en el ícono
          correspondiente. (fig. 2)</p>
          
          <p>Las mismas se exportan en formato Excel y divididas en 5 solapas:</p> 
          
          <ol>
          <li>Se muestra el mismo listado que se visualiza en pantalla</li>
          <li>Muestra el detalle de productos de las ventas exportadas</li>
          <li>Muestra los descuentos otorgados para estas ventas</li>
          <li>Muestra las propinas asociadas a las ventas exportadas <em>(Sólo en caso de tener
          habilitado el control de propinas)</em></li>
          <li>Muestra las ventas para las cuales se emitió comprobante fiscal con el detalle
          correspondiente</li>
          </ol>-->
          
          <h4>Otras acciones</h4>
          
          <p>Al seleccionar una venta, se puede visualizar el detalle en el panel de la
          derecha, donde hay 4 iconos en la parte superior. (fig. 3)</p>
          
          <ul>
            <li>Ver documento: muestra el tipo de documento que tuvo esa orden</li>
          <li>Imprimir comanda: Imprime la comanda en la cocina correspondiente</li>
        
          <li>Eliminar: Elimina la venta</li>
          </ul>
          
          
          
          <blockquote>
          <p><strong>Aclaración</strong>: Las ventas eliminadas no se borran de la base de datos sino que
            se muestran <em>tachadas</em>.</p>
          </blockquote>
          <a name='cash-movements'></a>
          <hr>
          
          <h2>2. Movimientos de caja</h2>
          
          <h4>Ver movimientos de caja</h4>
          
          <p>El listado de movimientos se puede filtrar por Dia, Mes, Año o elegir un rango
          específico de fecha y hora. Haciendo click en el ícono de la caja registradora
          se filtran las ventas comprendidas en el arqueo en curso.</p>
          
          <p>Existen otros filtros disponibles dentro de la misma pantalla (Ingresos/Egresos).</p>
          
          <h4>Crear nuevo movimiento</h4>
          
          <p>Para crear un movimiento de <em>ingreso/egreso</em> de caja se debe hacer click en el
          botón <strong>&quot;Nuevo Movimiento&quot;</strong>.</p>
          
          <p>En el panel derecho se debe ingresar el <em>&quot;monto&quot;</em> y <em>&quot;tipo de movimiento&quot;</em>
          <em>(ingreso o egreso)</em> como campos obligatorios y un <em>&quot;comentario&quot;</em> en caso de
          necesitarlo.</p>
          
          <blockquote>
          <p><strong>Aclaración</strong>: Los movimientos se verán reflejados en el <em>Arqueo de Caja</em></p>
          </blockquote>
          <a name='cash-counts'></a>
          <hr>
          
          <h2>3. Arqueos de caja</h2>
          
          <p>Esta funcionalidad permite realizar el control del dinero en caja durante los
          distintos turnos de operación. La parte central de la pantalla muestra el
          historial de arqueos de caja y el arqueo en curso.</p>
          
          <h4>Crear nuevo arqueo de caja</h4>
          
          <p>Para crear un nuevo <em>&quot;Arqueo de Caja&quot;</em> se debe hacer click en botón <strong>&quot;Nuevo
          Arqueo&quot;</strong></p>
          
          <p>Para iniciar el arqueo, se debe ingresar la fecha, hora y el monto de
          dinero con el que se abre la caja.</p>
          
          <p>Es recomendable iniciar el Arqueo al comienzo del turno, antes de generar
          cualquier movimiento.</p>
          
          <p>El sistema tomará todos los movimientos (ventas, gastos o movimientos de caja)
          a partir de la fecha/hora indicada, que por defecto es la hora actual.</p>
          
          <blockquote>
          <p><strong>Tip</strong>: Es posible hacer la apertura del arqueo con una Fecha/Hora anterior
          si quisiéramos que se contemplen ventas realizadas con anterioridad.
          Por ejemplo, si por error u omisión no se hubiera iniciado el arqueo y se
          hubieran registrado ventas o gastos, igual es posible iniciar el arqueo
          cambiando la hora de inicio e indicando un horario previo al del primer
          movimiento registrado.</p>
          </blockquote>
          
          <h4>Cerrar arqueo de caja</h4>
          
          <p>Al final del día/turno se debe ingresar el importe real en caja para finalizar
          el arqueo.</p>
          
          <blockquote>
          <p><strong>Aclaración</strong>: El importe a ingresar debe contemplar tanto el dinero en efectivo, como
          cheques o cupones de tarjeta de crédito.</p>
          </blockquote>
          
          <p>Una vez ingresado el importe, se muestra la diferencia entre el teórico y el
          real. Rojo para faltante y verde para sobrante.</p>
          
          <blockquote>
          <p><strong>Tip</strong>: Se recomienda abrir el arqueo al comienzo de la jornada y siempre
          mantener un arqueo abierto mientra se hagan movimientos de ventas/gastos.</p>
          </blockquote>
          <a name='tips'></a>
          <hr>
          
         <!--  <h2>4. Propinas</h2>
          
          <p>El listado de propinas se puede filtrar por Día, Mes, Año o elegir un rango
          específico de fecha y hora o Arqueo. Este último filtro muestra las ventas
          comprendidas en el arqueo en curso.</p>
          
          <p>También es posible filtrar las <em>&quot;Propinas&quot;</em> por <em>&quot;Camarero&quot;</em> o por <em>&quot;Cliente&quot;</em>.</p>
          
          <p>El listado mostrará el total y detalle de las propinas recibidas según el
          filtro aplicado.</p> -->
        </main>
        <aside>
          <figure>
            <img src='../img/ventas.png'>
            <figcaption>
              fig. 1. Sección de Ventas
            </figcaption>
          </figure>
         
          <figure>
            <img src='../img/captura.png'>
            <figcaption>
              fig. 3. Acciones sobre una venta. De izquierda a derecha: Ver documento; Imprimir
              control de mesa; Imprimir comanda; Eliminar.
            </figcaption>
          </figure>
        </aside>
      </article>
    </div>
  </body>
</html>
