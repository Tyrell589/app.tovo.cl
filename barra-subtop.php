<div class="content">
      <h1>
         <span>Pedidos</span>
<ert-icon-button class="icon-reload ng-isolate-scope " on-click="reload()" title="Refrescar Datos"><button class="button-icon" onclick="javascript:recargardevbar();" id="automaticreaload"><span class="icon"></span></button></ert-icon-button>
  <ert-additions-options-config ert-can="create_additions" class="ng-isolate-scope ">
   <ert-icon-menu class="config ng-isolate-scope ">
      <div class="button-dropdown-wrapper  " id="mantenermenu">
         <button class="button-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false" id="myButtonfav"><svg width="20" height="20" viewBox="0 -5 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" id="filtersLines"><g id="filter"><path id="Icon" d="M5.38466 10.0002H14.6154M3.33337 5.8335H16.6667M8.46158 14.1668H11.5385" stroke="#FFF" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></g></svg> Filtros</button>
         <ul class="opposite">
            <ng-transclude>
               <li class="ng-scope " onclick="javascript:recargardevbar();"><label class="checkbox"><input onclick="verDetalleMostrarEstPend(/1/)" <?php 
  if ($row_datosvariabless['var_listarestadococpend']==1 )
  echo "checked"; 
else 
  echo ""; ?> type="checkbox" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty " id="opcionfav"> <span>Pendiente</span></label></li>
               <li class="ng-scope " onclick="javascript:recargardevbar();" id="opcioniconfav"><label class="checkbox"><input onclick="verDetalleMostrarEstPrepa(/1/)" <?php 
  if ($row_datosvariabless['var_listarestadococprepa']==1 )
  echo "checked"; 
else 
  echo ""; ?> type="checkbox" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty "> <span>En Preparación</span></label></li>
               <li class="ng-scope " onclick="javascript:recargardevbar();" id="opcioncodfav"><label class="checkbox"><input onclick="verDetalleMostrarEstFin(/1/)" <?php 
  if ($row_datosvariabless['var_listarestadococfin']==1 )
  echo "checked"; 
else 
  echo ""; ?> type="checkbox" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty "> <span>Terminado</span></label></li>
            </ng-transclude>
         </ul>
      </div>
   </ert-icon-menu>
</ert-additions-options-config>    




  <ert-additions-options-config ert-can="create_additions" class="ng-isolate-scope ">
   <ert-icon-menu class="config ng-isolate-scope ">
      <div class="button-dropdown-wrapper  " id="mantenermenuconf">
         <button class="button-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false" id="myButtonfav"><span class="icon"></span></button>
         <ul class="opposite">
            <ng-transclude>
               <li class="ng-scope " onclick="javascript:recargardevbar();"><label class="checkbox"><input onclick="verDetalleMostrarPantallaCompleta(/1/)" <?php 
  if ($row_datosvariabless['var_listatablaprodcocina']==1 )
  echo "checked"; 
else 
  echo ""; ?> type="checkbox" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty " id="opcionfav"> <span>Visualiza tabla de productos</span></label></li>

            </ng-transclude>
         </ul>
      </div>
   </ert-icon-menu>
</ert-additions-options-config>   

      </h1> 

