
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
          <li >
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
          
          <li class='active'>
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
          <h1>Productos con movimiento de stock</h1>
          
          <p>Desde este menú se puede manejar todo lo relacionado a productos e ingredientes,
          incluido el manejo de categorías y el control de stock.</p>
          
          <h4>Secciones (Incluiremos tambien la seccion de productos y categorias de la seccion de administración)</h4>
          
          <ol>
          <li>Productos (Platos y Bebidas)</li>
          <li>Categorías de Platos y Bebidas</li>
          <li>Control de Stock</li>
          <li>Movimientos de Stock</li>
          </ol>
          <a name='products'></a>
          <hr>
          
          <h2>1. Productos (Platos y Bebidas)</h2>
          
          <p>Desde esta sección se puede:</p>
          
          <ul>
          <li><strong>Listar</strong> productos</li>
          <li><strong>Actualizar</strong> productos</li>
          <li><strong>Crear</strong> productos</li>
          <li><strong>Eliminar</strong> productos</li>
          </ul>
          
          
          <h4>Listar productos</h4>
          
          <p>Al acceder a la sección de productos de la administración, a la izquierda se pueden encontrar las
          categorías de productos existentes en el sistema (Ver <strong>Categorías de
          productos</strong>).</p>
          
          
          <h4>Crear productos</h4>
          
          <p>A la creación de productos se accede a través del botón <strong>+ Nuevo producto</strong> en
          la barra superior.</p>
          
          <p>El panel de la derecha presenta los campos a indicar en la creación de un nuevo
          producto. Los campos con asterisco son obligatorios.</p>
          
          <ul>
          <li><strong>Nombre</strong>: Indica el nombre del producto. Se sugiere que sea un nombre corto,
          ya que se lista en diferentes partes de la aplicación y es más fácil de
          visualizar si el nombre no es muy extenso.</li>
          <li><strong>Categoría</strong>: Es la categoría a la que pertenece el producto. Las categorías
          se crean desde la sección de <strong>Categorías de Productos</strong>.</li>
          <li><strong>Precio</strong>: Es el precio final del producto, incluyendo impuestos.</li>

         
        
          <li><strong>Descripción</strong>: Es para guardar una descripción del producto, la cual se
          muestra luego en las aplicaciones móviles tanto para camarero como para
          clientes. En este campo se suele guardar información acerca de cómo está
          preparado este producto por ejemplo.</li>
          <li><strong>Activo</strong>: Este campo indica si el producto está activo en el sistema. Al
          marcar un producto como inactivo, el sistema deja de mostrarlo en la mayoría
          de los lugares, y ya no se puede utilizar hasta que se marque nuevamente como
          activo. Equivale a borrar el producto del sistema, pero sin embargo sigue
          existiendo como referencia, ya que muchas ventas pueden tener este producto
          asociado entonces no está permitido borrarlo.</li>
         
          </ul>
          
          <blockquote>
          <p><strong>Tip:</strong> cuanto más campos sean los que se completen, más eficiente va a ser
          la administración del restaurante.</p>
            </blockquote>
      
          
          <h4>Eliminar productos</h4>
          
          <p>Los productos que cuentan con registros de ventas asociados, es decir, que han
          sido vendidos en algún momento, ya no pueden ser eliminados. Esto es así para
          poder mantener registros históricos en la base de datos. Lo que se debe hacer
          en este caso de no querer que estos productos estén presentes en el sisteam, es
          ponerlos como &#39;inactivos&#39;, editando el mismo y desactivando la opción &#39;activo&#39;.
          De esta forma el producto ya no se mostrará en el sistema hasta que uno lo
          vuelva a activar. Para mostrar en el listado de productos los productos
          inactivos hay que hacer clic en el ícono de menú de la tabla de listado de
          productos y tildar la opción <strong>&#39;Mostrar productos inactivos&#39;</strong>.</p>
          
          <p>Los productos que no tienen ventas asociadas se pueden eliminar simplemente
          seleccionando el producto correspondiente y haciendo clic en el icono de
          <strong>&#39;papelera&#39;</strong> que se encuentra en el panel de la derecha, sobre la infomación
          general del producto.</p>
          
          
          
          <h4>Asignación de imagen a los productos</h4>
          
          <p>A cada producto se le puede asignar un imagen. Esto hace que
          el producto se pueda diferenciar rápidamente en los lugares en donde se muestra
          el ícono del producto. Estos lugares pueden ser:</p>
          
          <ul>
          <li>Panel de productos en sección de restaurante (Ver <strong>Panel de productos</strong>).</li>
          
          </ul>
          
          <a name='product_categories'></a>
          <hr>
          
          <h2>3. Categorías de Productos</h2>
          
          <p>Desde aquí se administran las categorías de productos. Las mismas son
          agrupadores para tener un mejor orden y control de los mismos.</p>
          
          <blockquote>
          <p>Sugerimos armar las categorías como se muestran en el menú impreso ya que
          las mismas sirven para la publicación en Facebook y el uso en las
          aplicaciones móviles</p>
          </blockquote>
          
          <h4>Crear nueva categoría</h4>
          
          <p>Hacer click en el botón &#39;Nueva Categoría&#39;. En el panel de la derecha escribir el
          nombre de la misma, asignarle una cocina y &#39;Guardar&#39;</p>
          

        
          <a name='stock_control'></a>
          <hr>
          
          <h2>4. Control de Stock</h2>
          
          <p><strong>Descripción de la sección:</strong> Esta sección se divide en tres partes, a la
          izquierda un listado de productos con la cantidad de unidades actuales en el
          stock, en el centro un listado de ingredientes y su stock correspondiente y a la
          derecha un panel de información en el cual se detalla la información del
          producto o ingrediente al que se le haya hecho click. También permite editar el
          stock de cada ítem.</p>
          <a name='stock_movements'></a>
          <hr>
          
          <h2>5. Movimientos de Stock</h2>
          
          <p>El listado de movimientos de stock se puede filtrar por Día, Mes y Año o elegir
          un rango específico de fecha y hora o Arqueo. Este último filtro muestra el
          stock del arqueo en curso.</p>
          
        </main>
       
      </article>
    </div>
  </body>
</html>
