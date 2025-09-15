<?php
if (!isset($_SESSION)) {
  session_start();
}
$MM_authorizedUsers = "1";
$MM_donotCheckaccess = "false";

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
    if (($strUsers == "") && false) { 
      $isValid = true; 
    } 
  } 
  return $isValid; 
}

$MM_restrictGoTo = "acceso-prohibido.php";
if (!((isset($_SESSION['MM_Username'])) && (isAuthorized("",$MM_authorizedUsers, $_SESSION['MM_Username'], $_SESSION['MM_UserGroup'])))) {   
  $MM_qsChar = "?";
  $MM_referrer = $_SERVER['PHP_SELF'];
  if (strpos($MM_restrictGoTo, "?")) $MM_qsChar = "&";
  if (isset($_SERVER['QUERY_STRING']) && strlen($_SERVER['QUERY_STRING']) > 0) 
  $MM_referrer .= "?" . $_SERVER['QUERY_STRING'];
  $MM_restrictGoTo = $MM_restrictGoTo. $MM_qsChar . "accesscheck=" . urlencode($MM_referrer);
  header("Location: ". $MM_restrictGoTo); 
  exit;
}
?>
<?php require_once('Connections/conexion_restaurant.php'); 
if (!function_exists("GetSQLValueString")) {
function GetSQLValueString($theValue, $theType, $theDefinedValue = "", $theNotDefinedValue = "") 
{
  if (PHP_VERSION < 6) {
    $theValue = get_magic_quotes_gpc() ? stripslashes($theValue) : $theValue;
  }

  $theValue = function_exists("mysql_real_escape_string") ? mysql_real_escape_string($theValue) : mysql_escape_string($theValue);

  switch ($theType) {
    case "text":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;    
    case "long":
    case "int":
      $theValue = ($theValue != "") ? intval($theValue) : "NULL";
      break;
    case "double":
      $theValue = ($theValue != "") ? doubleval($theValue) : "NULL";
      break;
    case "date":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;
    case "defined":
      $theValue = ($theValue != "") ? $theDefinedValue : $theNotDefinedValue;
      break;
  }
  return $theValue;
}
}

$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}



if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form4")) {
  $updateSQL = sprintf("UPDATE variable SET var_coloronline=%s, var_tipografiaonline=%s WHERE var_codigo=1",
    GetSQLValueString($_POST['var_coloronline'], "text"),
    GetSQLValueString($_POST['var_tipografiaonline'], "text"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());

  $updateGoTo = "";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultavariable = "SELECT *  FROM variable where var_codigo=1";
$consultavariable = mysql_query($query_consultavariable, $conexion_restaurant) or die(mysql_error());
$row_consultavariable = mysql_fetch_assoc($consultavariable);
$totalRows_consultavariable = mysql_num_rows($consultavariable);

$colorSeleccionado = $row_consultavariable['var_coloronline']; // por ejemplo, 1
$tipografiaSeleccionada = $row_consultavariable['var_tipografiaonline']; // por ejemplo, 2
?>
<html lang="en"><head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TuRestobar</title>
<link href="css/appframe.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Barlow:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;family=BioRhyme:wght@200..800&amp;family=Commissioner:wght@100..900&amp;family=Montserrat:ital,wght@0,100..900;1,100..900&amp;family=Nunito:ital,wght@0,200..1000;1,200..1000&amp;family=Open+Sans:ital,wght@0,300..800;1,300..800&amp;display=swap" rel="stylesheet">

    <link rel="stylesheet" crossorigin="" href="css/appframe.css">
    <script type="module">import.meta.url;import("_").catch(()=>1);(async function*(){})().next();if(location.protocol!="file:"){window.__vite_is_modern_browser=true}</script>
    <script type="module">!function(){if(window.__vite_is_modern_browser)return;console.warn("vite: loading legacy chunks, syntax error above and the same error below should be ignored");var e=document.getElementById("vite-legacy-polyfill"),n=document.createElement("script");n.src=e.src,n.onload=function(){System.import(document.getElementById('vite-legacy-entry').getAttribute('data-src'))},document.body.appendChild(n)}();</script>

  </head>
  <body>
  <script>
document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll('.online-menu__config-grid').forEach(grid => {
    const tiles = grid.querySelectorAll('.fudo-tile-container');

    tiles.forEach(tile => {
      tile.addEventListener('click', () => {
        // Quitar la clase a todos
        tiles.forEach(t => t.classList.remove('fudo-tile-container--selected'));

        // Agregar la clase al clickeado
        tile.classList.add('fudo-tile-container--selected');

        // Activar input hidden si es que lo necesitas
        tiles.forEach(t => {
          const input = t.querySelector('input[type="hidden"]');
          if (input) input.disabled = true; // Deshabilita todos
        });

        const selectedInput = tile.querySelector('input[type="hidden"]');
        if (selectedInput) selectedInput.disabled = false; // Habilita el input seleccionado
      });
    });
  });
});
//ACTIVAR BOTON
document.addEventListener('DOMContentLoaded', function () {
  const button = document.getElementById('myButton');

  function checkSelection() {
    const colorSelected = document.querySelector('input[name="var_coloronline"]:not([disabled])');
    const tipoSelected = document.querySelector('input[name="var_tipografiaonline"]:not([disabled])');
    
    // Si hay al menos uno seleccionado, activamos el botón
    if (colorSelected || tipoSelected) {
      button.removeAttribute('disabled');
    } else {
      button.setAttribute('disabled', true);
    }
  }

  // Cada vez que se hace clic en un tile, revisamos si hay selección
  document.querySelectorAll('.fudo-tile-container').forEach(tile => {
    tile.addEventListener('click', function () {
      checkSelection();
    });
  });

  // Cuando se presiona el botón, agregamos clase y cambiamos el texto
  button.addEventListener('click', function () {
    this.classList.add('loading');

    const loadingText = this.getAttribute('data-loading-text');
    if (loadingText) {
      this.innerText = loadingText;
    }
  });
});

</script>

   <div id="root">
   <div class="fudo-bottom-sheet">
      <div class="fudo-bottom-sheet__backdrop "></div>
      <div class="fudo-bottom-sheet__sheet  fudo-bottom-sheet__sheet--fit-content">
         <div class="fudo-bottom-sheet__sheet__header">
            <div class="flex flex--justify-center flex--align-center flex--direction--row fudo-bottom-sheet__sheet__close-button">
               <div class="fudo-icon fudo-icon--close md">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" id="close">
                     <path d="M10 11.278l-4.471 4.471a.865.865 0 01-.64.251.865.865 0 01-.638-.251A.865.865 0 014 15.11c0-.258.084-.471.25-.638L8.723 10 4.251 5.529A.865.865 0 014 4.889c0-.258.084-.47.25-.638A.865.865 0 014.89 4c.258 0 .471.084.639.25L10 8.723l4.472-4.471A.865.865 0 0115.11 4c.259 0 .472.084.639.25.167.168.251.381.251.64a.865.865 0 01-.251.639L11.278 10l4.471 4.472c.167.167.251.38.251.638a.865.865 0 01-.251.639.865.865 0 01-.639.251.865.865 0 01-.638-.251L10 11.278z"></path>
                  </svg>
               </div>
            </div>
            <span></span>
         </div>
         <div class="flex flex--direction--row flex--p-7 flex--gap-6">
            <div class="flex flex--grow flex--direction--column"><button disabled="" type="button" class="fudo-button fudo-button--secondary"> Cancelar</button></div>
            <div class="flex flex--grow flex--direction--column"><button disabled="" type="button" class="fudo-button fudo-button--primary"> Aceptar</button></div>
         </div>
      </div>
   </div>
   <div class="modal">
      <div class="modal__backdrop "></div>
      <div class="flex flex--direction--column flex--pt-7 flex--pr-8 flex--pb-7 flex--pl-8 modal__content  modal__content--large">
         <div class="flex flex--direction--row flex--justify-between">
            <div class="flex flex--direction--row flex--pointer">
               <div class="fudo-icon fudo-icon--close lg">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" id="close">
                     <path d="M10 11.278l-4.471 4.471a.865.865 0 01-.64.251.865.865 0 01-.638-.251A.865.865 0 014 15.11c0-.258.084-.471.25-.638L8.723 10 4.251 5.529A.865.865 0 014 4.889c0-.258.084-.47.25-.638A.865.865 0 014.89 4c.258 0 .471.084.639.25L10 8.723l4.472-4.471A.865.865 0 0115.11 4c.259 0 .472.084.639.25.167.168.251.381.251.64a.865.865 0 01-.251.639L11.278 10l4.471 4.472c.167.167.251.38.251.638a.865.865 0 01-.251.639.865.865 0 01-.639.251.865.865 0 01-.638-.251L10 11.278z"></path>
                  </svg>
               </div>
            </div>
         </div>
      </div>
   </div>


           <form action="<?php echo $editFormAction; ?>" name="form4" class="form-horizontal" id="form4" method="post">
   <div class="homepage">
      <div class="flex flex--direction--row flex--pt-9 flex--pr-12 flex--pb-12 flex--pl-12">
         <div class="flex flex--grow flex--direction--column flex--gap-9 online-menu__header">
            <div class="flex flex--direction--row">
               <div class="fudo-banner fudo-banner--informative  fudo-banner--default" role="alert" aria-live="polite">
                  <div class="fudo-banner__content">
                     <div class="fudo-icon fudo-icon--informative md">
                        <svg fill="none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" id="informative">
                           <path d="M16 12.8c.453 0 .833.153 1.14.46.307.307.46.687.46 1.14v11.2c0 .453-.153.833-.46 1.14-.307.307-.687.46-1.14.46-.453 0-.833-.153-1.14-.46a1.548 1.548 0 01-.46-1.14V14.4c0-.453.153-.833.46-1.14.307-.307.687-.46 1.14-.46zm0-8c.453 0 .833.153 1.14.46.307.307.46.687.46 1.14 0 .453-.153.833-.46 1.14-.307.307-.687.46-1.14.46-.453 0-.833-.153-1.14-.46a1.548 1.548 0 01-.46-1.14c0-.453.153-.833.46-1.14.307-.307.687-.46 1.14-.46z"></path>
                        </svg>
                     </div>
                     <div class="flex flex--direction--column flex--ml-4 flex--gap-2"><span class="fudo-text fudo-text-font-weight--semi-bold fudo-text-font-size--xs">¡Prueba la Tienda Online Plus gratis!</span><span class="fudo-text fudo-text-font-weight--regular fudo-text-font-size--xs">Disfruta de funcionalidades exclusivas sin costo. Te avisaremos cuando esta versión pase a ser paga y podrás elegir si continuar o cambiar a la versión gratuita de Tienda Online.</span></div>
                  </div>
               </div>
            </div>
            <div class="flex flex--align-center flex--direction--row flex--justify-between online-menu__header">
               <div class="flex flex--direction--column flex--gap-6">
                  <div class="flex flex--align-center flex--direction--row flex--gap-6">
                     <span class="fudo-heading fudo-heading-font-size--xxs">Color y tipografía</span>
                     <svg width="56" height="23" viewBox="0 0 56 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="55.2505" height="22.2635" rx="11.1317" fill="#262626"></rect>
                        <path d="M8.67755 16.5174V6.00505H13.2151C13.9953 6.00505 14.678 6.15904 15.2632 6.46702C15.8483 6.775 16.3035 7.20788 16.6286 7.76567C16.9536 8.32345 17.1162 8.97534 17.1162 9.72134C17.1162 10.4742 16.9485 11.1261 16.6132 11.677C16.2812 12.2279 15.8141 12.6523 15.2119 12.95C14.613 13.2477 13.9132 13.3966 13.1125 13.3966H10.4022V11.1791H12.5376C12.8729 11.1791 13.1587 11.1209 13.3948 11.0046C13.6343 10.8848 13.8174 10.7154 13.944 10.4964C14.074 10.2774 14.1391 10.019 14.1391 9.72134C14.1391 9.4202 14.074 9.16355 13.944 8.95139C13.8174 8.7358 13.6343 8.57155 13.3948 8.45862C13.1587 8.34227 12.8729 8.2841 12.5376 8.2841H11.5315V16.5174H8.67755ZM21.4714 6.00505V16.5174H18.638V6.00505H21.4714ZM28.4612 13.068V8.63314H31.2946V16.5174H28.6049V15.0186H28.5228C28.3517 15.5216 28.0523 15.9151 27.6245 16.1992C27.1968 16.4798 26.6886 16.6201 26.1 16.6201C25.5491 16.6201 25.0666 16.4935 24.6525 16.2402C24.2419 15.987 23.9219 15.638 23.6926 15.1931C23.4668 14.7482 23.3521 14.2384 23.3487 13.6635V8.63314H26.1821V13.068C26.1856 13.4582 26.2848 13.7644 26.4798 13.9869C26.6783 14.2093 26.9555 14.3205 27.3114 14.3205C27.5475 14.3205 27.7511 14.2709 27.9222 14.1716C28.0967 14.069 28.2302 13.9253 28.3226 13.7405C28.4184 13.5523 28.4646 13.3281 28.4612 13.068ZM40.376 11.1996H37.7685C37.7548 11.0388 37.6983 10.9002 37.5991 10.7839C37.4999 10.6675 37.3715 10.5785 37.2141 10.517C37.0601 10.4519 36.889 10.4194 36.7008 10.4194C36.4579 10.4194 36.2491 10.4639 36.0746 10.5529C35.9001 10.6419 35.8145 10.7685 35.8179 10.9327C35.8145 11.0491 35.8641 11.1569 35.9668 11.2561C36.0729 11.3553 36.2765 11.4323 36.5776 11.4871L38.1791 11.7745C38.9867 11.9217 39.5873 12.1698 39.9808 12.5188C40.3777 12.8644 40.5779 13.3281 40.5814 13.9099C40.5779 14.4711 40.4103 14.9587 40.0783 15.3728C39.7498 15.7834 39.2998 16.1016 38.7283 16.3275C38.1603 16.5499 37.5118 16.6611 36.7829 16.6611C35.5784 16.6611 34.6356 16.4148 33.9547 15.922C33.2771 15.4292 32.899 14.779 32.8203 13.9715H35.6332C35.6708 14.2213 35.794 14.4146 36.0027 14.5515C36.2149 14.6849 36.4818 14.7517 36.8035 14.7517C37.0635 14.7517 37.2774 14.7072 37.4451 14.6182C37.6162 14.5292 37.7035 14.4026 37.7069 14.2384C37.7035 14.0878 37.6282 13.968 37.481 13.8791C37.3373 13.7901 37.1115 13.7182 36.8035 13.6635L35.4073 13.4171C34.6031 13.2768 34.0009 13.0099 33.6005 12.6163C33.2001 12.2228 33.0016 11.7164 33.0051 11.097C33.0016 10.5495 33.1454 10.0858 33.4362 9.70594C33.7305 9.32267 34.1497 9.0318 34.6938 8.83333C35.2413 8.63143 35.8898 8.53048 36.6392 8.53048C37.7787 8.53048 38.677 8.7666 39.334 9.23884C39.9945 9.71107 40.3418 10.3647 40.376 11.1996Z" fill="white"></path>
                        <g filter="url(#filter0_d_130_1562)">
                           <path d="M37.8068 4L38.254 5.33499L39.6136 5.77405L38.254 6.2131L37.8068 7.54809L37.3596 6.2131L36 5.77405L37.3596 5.33499L37.8068 4Z" fill="url(#paint0_linear_130_1562)"></path>
                        </g>
                        <g filter="url(#filter1_d_130_1562)">
                           <path d="M46.8415 11.0961L47.4377 12.8761L49.2505 13.4615L47.4377 14.0469L46.8415 15.8269L46.2452 14.0469L44.4324 13.4615L46.2452 12.8761L46.8415 11.0961Z" fill="url(#paint1_linear_130_1562)"></path>
                        </g>
                        <g filter="url(#filter2_d_130_1562)">
                           <path d="M43.8298 4L44.8732 7.11498L48.0457 8.13944L44.8732 9.1639L43.8298 12.2789L42.7865 9.1639L39.614 8.13944L42.7865 7.11498L43.8298 4Z" fill="url(#paint2_linear_130_1562)"></path>
                        </g>
                        <defs>
                           <filter id="filter0_d_130_1562" x="33.5909" y="1.59092" width="8.43182" height="8.36626" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                              <feFlood flood-opacity="0" result="BackgroundImageFix"></feFlood>
                              <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"></feColorMatrix>
                              <feOffset></feOffset>
                              <feGaussianBlur stdDeviation="1.20454"></feGaussianBlur>
                              <feComposite in2="hardAlpha" operator="out"></feComposite>
                              <feColorMatrix type="matrix" values="0 0 0 0 1 0 0 0 0 0.313726 0 0 0 0 0.137255 0 0 0 1 0"></feColorMatrix>
                              <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_130_1562"></feBlend>
                              <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_130_1562" result="shape"></feBlend>
                           </filter>
                           <filter id="filter1_d_130_1562" x="42.0233" y="8.68705" width="9.63634" height="9.54896" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                              <feFlood flood-opacity="0" result="BackgroundImageFix"></feFlood>
                              <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"></feColorMatrix>
                              <feOffset></feOffset>
                              <feGaussianBlur stdDeviation="1.20454"></feGaussianBlur>
                              <feComposite in2="hardAlpha" operator="out"></feComposite>
                              <feColorMatrix type="matrix" values="0 0 0 0 1 0 0 0 0 0.313726 0 0 0 0 0.137255 0 0 0 1 0"></feColorMatrix>
                              <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_130_1562"></feBlend>
                              <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_130_1562" result="shape"></feBlend>
                           </filter>
                           <filter id="filter2_d_130_1562" x="37.2049" y="1.59092" width="13.2499" height="13.0971" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                              <feFlood flood-opacity="0" result="BackgroundImageFix"></feFlood>
                              <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"></feColorMatrix>
                              <feOffset></feOffset>
                              <feGaussianBlur stdDeviation="1.20454"></feGaussianBlur>
                              <feComposite in2="hardAlpha" operator="out"></feComposite>
                              <feColorMatrix type="matrix" values="0 0 0 0 1 0 0 0 0 0.313726 0 0 0 0 0.137255 0 0 0 1 0"></feColorMatrix>
                              <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_130_1562"></feBlend>
                              <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_130_1562" result="shape"></feBlend>
                           </filter>
                           <linearGradient id="paint0_linear_130_1562" x1="38.7416" y1="4.30185" x2="36.6618" y2="6.62583" gradientUnits="userSpaceOnUse">
                              <stop stop-color="#FF5023"></stop>
                              <stop offset="1" stop-color="#FFAF9A"></stop>
                           </linearGradient>
                           <linearGradient id="paint1_linear_130_1562" x1="48.0878" y1="11.4986" x2="45.3148" y2="14.5972" gradientUnits="userSpaceOnUse">
                              <stop stop-color="#FF5023"></stop>
                              <stop offset="1" stop-color="#FFAF9A"></stop>
                           </linearGradient>
                           <linearGradient id="paint2_linear_130_1562" x1="46.011" y1="4.70432" x2="41.1582" y2="10.1269" gradientUnits="userSpaceOnUse">
                              <stop stop-color="#FF5023"></stop>
                              <stop offset="1" stop-color="#FFAF9A"></stop>
                           </linearGradient>
                        </defs>
                     </svg>
                  </div>
                  <span class="fudo-text fudo-text-font-weight--regular fudo-text-font-size--xs">Personaliza tu tienda para que refleje la personalidad de tu marca. ¡Haz que tu tienda sea única!</span>
               </div>
               <div class="flex flex--direction--row flex--justify-end flex--gap-6 online-menu__controls"><button type="button" class="fudo-button fudo-button--secondary" disabled=""> Cancelar</button><button class="fudo-button fudo-button--primary" id="myButton"   disabled> Guardar</button></div>
            </div>
            <div class="flex flex--direction--column flex--mb-8 online-menu__section-card">
               <div class="flex flex--direction--column flex--mb-8 flex--gap-4"><span class="fudo-text fudo-text-font-weight--bold fudo-text-font-size--sm">Color</span><span class="fudo-text fudo-text-font-weight--regular fudo-text-font-size--xs">Selecciona la paleta de colores que mejor armonice con la identidad de tu marca</span></div>
               <div class="online-menu__config-grid">
        
                  <div class="fudo-tile-container <?php if ($colorSeleccionado == "orange") echo 'fudo-tile-container--selected'; ?>">
                  <input type="hidden" name="var_coloronline"  value="<?php echo "orange"; ?>" <?php if ($colorSeleccionado != "orange") echo 'disabled'; ?>>
                     <span class="fudo-text fudo-text-font-weight--semi-bold fudo-text-font-size--xs fudo-text-color--color-neutral--700">Atardecer</span>
                     <div class="flex flex--direction--row flex--mt-6 flex--mb-6 fudo-divider"></div>
                     <div>
                        <div class="online-menu__config-grid__color-item online-menu__config-grid__color-item--orange">
                           <div></div>
                           <div></div>
                           <div></div>
                           <div></div>
                        </div>
                     </div>
                    
                  </div>
                  <div class="fudo-tile-container <?php if ($colorSeleccionado == "yellow") echo 'fudo-tile-container--selected'; ?>">
                      <input type="hidden" name="var_coloronline" value="<?php echo "yellow"; ?>" <?php if ($colorSeleccionado != "yellow") echo 'disabled'; ?>>
                     <span class="fudo-text fudo-text-font-weight--semi-bold fudo-text-font-size--xs fudo-text-color--color-neutral--700">Cítrico</span>
                     <div class="flex flex--direction--row flex--mt-6 flex--mb-6 fudo-divider"></div>
                     <div>
                        <div class="online-menu__config-grid__color-item online-menu__config-grid__color-item--yellow">
                           <div></div>
                           <div></div>
                           <div></div>
                           <div></div>
                        </div>
                     </div>
                  </div>
                  <div class="fudo-tile-container <?php if ($colorSeleccionado == "red") echo 'fudo-tile-container--selected'; ?>">
                      <input type="hidden" name="var_coloronline" value="<?php echo "red"; ?>" <?php if ($colorSeleccionado != "red") echo 'disabled'; ?>>
                     <span class="fudo-text fudo-text-font-weight--semi-bold fudo-text-font-size--xs fudo-text-color--color-neutral--700">Cherry</span>
                     <div class="flex flex--direction--row flex--mt-6 flex--mb-6 fudo-divider"></div>
                     <div>
                        <div class="online-menu__config-grid__color-item online-menu__config-grid__color-item--red">
                           <div></div>
                           <div></div>
                           <div></div>
                           <div></div>
                        </div>
                     </div>
                  </div>
                  <div class="fudo-tile-container <?php if ($colorSeleccionado == "grey") echo 'fudo-tile-container--selected'; ?>">
                  <input type="hidden" name="var_coloronline" value="<?php echo "grey"; ?>" <?php if ($colorSeleccionado != "grey") echo 'disabled'; ?>>
                     <span class="fudo-text fudo-text-font-weight--semi-bold fudo-text-font-size--xs fudo-text-color--color-neutral--700">Piedra</span>
                     <div class="flex flex--direction--row flex--mt-6 flex--mb-6 fudo-divider"></div>
                     <div>
                        <div class="online-menu__config-grid__color-item online-menu__config-grid__color-item--grey">
                           <div></div>
                           <div></div>
                           <div></div>
                           <div></div>
                        </div>
                     </div>
                  </div>
                  <div class="fudo-tile-container <?php if ($colorSeleccionado == "blue") echo 'fudo-tile-container--selected'; ?>">
                  <input type="hidden" name="var_coloronline" value="<?php echo "blue"; ?>" <?php if ($colorSeleccionado != "blue") echo 'disabled'; ?>>
                     <span class="fudo-text fudo-text-font-weight--semi-bold fudo-text-font-size--xs fudo-text-color--color-neutral--700">Cielo</span>
                     <div class="flex flex--direction--row flex--mt-6 flex--mb-6 fudo-divider"></div>
                     <div>
                        <div class="online-menu__config-grid__color-item online-menu__config-grid__color-item--blue">
                           <div></div>
                           <div></div>
                           <div></div>
                           <div></div>
                        </div>
                     </div>
                  </div>
                  <div class="fudo-tile-container <?php if ($colorSeleccionado == "violet") echo 'fudo-tile-container--selected'; ?>">
                  <input type="hidden" name="var_coloronline" value="<?php echo "violet"; ?>" <?php if ($colorSeleccionado != "violet") echo 'disabled'; ?>>
                     <span class="fudo-text fudo-text-font-weight--semi-bold fudo-text-font-size--xs fudo-text-color--color-neutral--700">Orquídea</span>
                     <div class="flex flex--direction--row flex--mt-6 flex--mb-6 fudo-divider"></div>
                     <div>
                        <div class="online-menu__config-grid__color-item online-menu__config-grid__color-item--violet">
                           <div></div>
                           <div></div>
                           <div></div>
                           <div></div>
                        </div>
                     </div>
                  </div>
                  <div class="fudo-tile-container <?php if ($colorSeleccionado == "green") echo 'fudo-tile-container--selected'; ?>">
                  <input type="hidden" name="var_coloronline" value="<?php echo "green"; ?>" <?php if ($colorSeleccionado != "green") echo 'disabled'; ?>>
                     <span class="fudo-text fudo-text-font-weight--semi-bold fudo-text-font-size--xs fudo-text-color--color-neutral--700">Bosque</span>
                     <div class="flex flex--direction--row flex--mt-6 flex--mb-6 fudo-divider"></div>
                     <div>
                        <div class="online-menu__config-grid__color-item online-menu__config-grid__color-item--green">
                           <div></div>
                           <div></div>
                           <div></div>
                           <div></div>
                        </div>
                     </div>
                  </div>
                  <div class="fudo-tile-container <?php if ($colorSeleccionado == "brown") echo 'fudo-tile-container--selected'; ?>">
                  <input type="hidden" name="var_coloronline" value="<?php echo "brown"; ?>" <?php if ($colorSeleccionado != "green") echo 'disabled'; ?>>
                     <span class="fudo-text fudo-text-font-weight--semi-bold fudo-text-font-size--xs fudo-text-color--color-neutral--700">Arena</span>
                     <div class="flex flex--direction--row flex--mt-6 flex--mb-6 fudo-divider"></div>
                     <div>
                        <div class="online-menu__config-grid__color-item online-menu__config-grid__color-item--brown">
                           <div></div>
                           <div></div>
                           <div></div>
                           <div></div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="flex flex--direction--column online-menu__section-card">
               <div class="flex flex--direction--column flex--mb-8 flex--gap-4"><span class="fudo-text fudo-text-font-weight--bold fudo-text-font-size--sm">Tipografía </span><span class="fudo-text fudo-text-font-weight--regular fudo-text-font-size--xs">Selecciona el conjunto de familias tipográficas que mejor conviva con tu marca.</span></div>
               <div class="online-menu__config-grid">
                  <div class="fudo-tile-container <?php if ($tipografiaSeleccionada == "Barlow") echo 'fudo-tile-container--selected'; ?>">
                  <input type="hidden" name="var_tipografiaonline" value="<?php echo "Barlow"; ?>" <?php if ($tipografiaSeleccionada != "Barlow") echo 'disabled'; ?>>
                     <span class="fudo-text fudo-text-font-weight--semi-bold fudo-text-font-size--xs fudo-text-color--color-neutral--700">Urbana</span>
                     <div class="flex flex--direction--row flex--mt-6 flex--mb-6 fudo-divider"></div>
                     <div>
                        <div class="flex flex--direction--column flex--gap-7 online-menu__config-grid__typography-option online-menu__config-grid__typography-option--Barlow">
                           <div class="flex flex--direction--column flex--gap-3"><span class="fudo-text fudo-text-font-weight--semi-regular fudo-text-font-size--sm online-menu__config-grid__typography-option__label">Títulos</span><span class="fudo-text fudo-text-font-weight--bold fudo-text-font-size--sm online-menu__config-grid__typography-option__title">Barlow | AaBbCc</span></div>
                           <div class="flex flex--direction--column flex--gap-3"><span class="fudo-text fudo-text-font-weight--semi-regular fudo-text-font-size--sm online-menu__config-grid__typography-option__label">Subtítulos</span><span class="fudo-text fudo-text-font-weight--regular fudo-text-font-size--sm online-menu__config-grid__typography-option__subtitle">Barlow | AaBbCc</span></div>
                           <div class="flex flex--direction--column flex--gap-3"><span class="fudo-text fudo-text-font-weight--semi-regular fudo-text-font-size--sm online-menu__config-grid__typography-option__label">Párrafos</span><span class="fudo-text fudo-text-font-weight--regular fudo-text-font-size--sm online-menu__config-grid__typography-option__paragraph">Barlow | AaBbCc</span></div>
                        </div>
                        <div></div>
                     </div>
                  </div>
                  <div class="fudo-tile-container <?php if ($tipografiaSeleccionada == "Montserrat") echo 'fudo-tile-container--selected'; ?>">
                  <input type="hidden" name="var_tipografiaonline" value="<?php echo "Montserrat"; ?>" <?php if ($tipografiaSeleccionada != "Montserrat") echo 'disabled'; ?>>
                     <span class="fudo-text fudo-text-font-weight--semi-bold fudo-text-font-size--xs fudo-text-color--color-neutral--700">Moderna</span>
                     <div class="flex flex--direction--row flex--mt-6 flex--mb-6 fudo-divider"></div>
                     <div>
                        <div class="flex flex--direction--column flex--gap-7 online-menu__config-grid__typography-option online-menu__config-grid__typography-option--Montserrat">
                           <div class="flex flex--direction--column flex--gap-3"><span class="fudo-text fudo-text-font-weight--semi-regular fudo-text-font-size--sm online-menu__config-grid__typography-option__label">Títulos</span><span class="fudo-text fudo-text-font-weight--bold fudo-text-font-size--sm online-menu__config-grid__typography-option__title">Montserrat | AaBbCc</span></div>
                           <div class="flex flex--direction--column flex--gap-3"><span class="fudo-text fudo-text-font-weight--semi-regular fudo-text-font-size--sm online-menu__config-grid__typography-option__label">Subtítulos</span><span class="fudo-text fudo-text-font-weight--regular fudo-text-font-size--sm online-menu__config-grid__typography-option__subtitle">Montserrat | AaBbCc</span></div>
                           <div class="flex flex--direction--column flex--gap-3"><span class="fudo-text fudo-text-font-weight--semi-regular fudo-text-font-size--sm online-menu__config-grid__typography-option__label">Párrafos</span><span class="fudo-text fudo-text-font-weight--regular fudo-text-font-size--sm online-menu__config-grid__typography-option__paragraph">Open Sans | AaBbCc</span></div>
                        </div>
                        <div></div>
                     </div>
                  </div>
                  <div class="fudo-tile-container <?php if ($tipografiaSeleccionada == "Commissioner") echo 'fudo-tile-container--selected'; ?>">
                  <input type="hidden" name="var_tipografiaonline" value="<?php echo "Commissioner"; ?>" <?php if ($tipografiaSeleccionada != "Commissioner") echo 'disabled'; ?>>
                     <span class="fudo-text fudo-text-font-weight--semi-bold fudo-text-font-size--xs fudo-text-color--color-neutral--700">Clásica</span>
                     <div class="flex flex--direction--row flex--mt-6 flex--mb-6 fudo-divider"></div>
                     <div>
                        <div class="flex flex--direction--column flex--gap-7 online-menu__config-grid__typography-option online-menu__config-grid__typography-option--Commissioner">
                           <div class="flex flex--direction--column flex--gap-3"><span class="fudo-text fudo-text-font-weight--semi-regular fudo-text-font-size--sm online-menu__config-grid__typography-option__label">Títulos</span><span class="fudo-text fudo-text-font-weight--bold fudo-text-font-size--sm online-menu__config-grid__typography-option__title">Commissioner | AaBbCc</span></div>
                           <div class="flex flex--direction--column flex--gap-3"><span class="fudo-text fudo-text-font-weight--semi-regular fudo-text-font-size--sm online-menu__config-grid__typography-option__label">Subtítulos</span><span class="fudo-text fudo-text-font-weight--regular fudo-text-font-size--sm online-menu__config-grid__typography-option__subtitle">Commissioner | AaBbCc</span></div>
                           <div class="flex flex--direction--column flex--gap-3"><span class="fudo-text fudo-text-font-weight--semi-regular fudo-text-font-size--sm online-menu__config-grid__typography-option__label">Párrafos</span><span class="fudo-text fudo-text-font-weight--regular fudo-text-font-size--sm online-menu__config-grid__typography-option__paragraph">Nunito | AaBbCc</span></div>
                        </div>
                        <div></div>
                     </div>
                  </div>
                  <div class="fudo-tile-container <?php if ($tipografiaSeleccionada == "BioRhyme") echo 'fudo-tile-container--selected'; ?>">
                  <input type="hidden" name="var_tipografiaonline" value="<?php echo "BioRhyme"; ?>" <?php if ($tipografiaSeleccionada != "BioRhyme") echo 'disabled'; ?>>
                     <span class="fudo-text fudo-text-font-weight--semi-bold fudo-text-font-size--xs fudo-text-color--color-neutral--700">Elegante</span>
                     <div class="flex flex--direction--row flex--mt-6 flex--mb-6 fudo-divider"></div>
                     <div>
                        <div class="flex flex--direction--column flex--gap-7 online-menu__config-grid__typography-option online-menu__config-grid__typography-option--BioRhyme">
                           <div class="flex flex--direction--column flex--gap-3"><span class="fudo-text fudo-text-font-weight--semi-regular fudo-text-font-size--sm online-menu__config-grid__typography-option__label">Títulos</span><span class="fudo-text fudo-text-font-weight--bold fudo-text-font-size--sm online-menu__config-grid__typography-option__title">BioRhyme | AaBbCc</span></div>
                           <div class="flex flex--direction--column flex--gap-3"><span class="fudo-text fudo-text-font-weight--semi-regular fudo-text-font-size--sm online-menu__config-grid__typography-option__label">Subtítulos</span><span class="fudo-text fudo-text-font-weight--regular fudo-text-font-size--sm online-menu__config-grid__typography-option__subtitle">BioRhyme | AaBbCc</span></div>
                           <div class="flex flex--direction--column flex--gap-3"><span class="fudo-text fudo-text-font-weight--semi-regular fudo-text-font-size--sm online-menu__config-grid__typography-option__label">Párrafos</span><span class="fudo-text fudo-text-font-weight--regular fudo-text-font-size--sm online-menu__config-grid__typography-option__paragraph">Open Sans | AaBbCc</span></div>
                        </div>
                        <div></div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>

         <input type="hidden" name="MM_update" value="form4">
</form>

</div>


  

</body></html>