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
  if (isset($_SERVER['QUERY_STRING']) && strlen($_SERVER['QUERY_STRING']) > 0) 
  $MM_referrer .= "?" . $_SERVER['QUERY_STRING'];
  $MM_restrictGoTo = $MM_restrictGoTo. $MM_qsChar . "accesscheck=" . urlencode($MM_referrer);
  header("Location: ". $MM_restrictGoTo); 
  exit;
}
?>
<?php require_once('Connections/conexion_restaurant.php'); ?>
<?php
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

$usuarioId = $_SESSION['MM_IdUsuario'];
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscocinaskds = "SELECT * FROM kdscocina where kds_codigo=$usuarioId";
$datoscocinaskds = mysql_query($query_datoscocinaskds, $conexion_restaurant) or die(mysql_error());
$row_datoscocinaskds = mysql_fetch_assoc($datoscocinaskds);
$totalRows_datoscocinaskds = mysql_num_rows($datoscocinaskds);


//$usuarioId = $_SESSION['MM_IdUsuario'];

// Obtener filtros de bd


  function dias_transcurridos($fecha_i,$fecha_f)
{
  $dias = (strtotime($fecha_i)-strtotime($fecha_f))/86400;
  $dias   = abs($dias); $dias = floor($dias);   
  return $dias;
}



function get_format($df) {

    $str = '';
    $str .= ($df->invert == 1) ? ' - ' : '';
    if ($df->y > 0) {
        // years
        $str .= ($df->y > 1) ? $df->y . ' Años ' : $df->y . ' Año ';
    } if ($df->m > 0) {
        // month
        $str .= ($df->m > 1) ? $df->m . ' Meses ' : $df->m . ' Mes ';
    } if ($df->d > 0) {
        // days
        $str .= ($df->d > 1) ? $df->d . ' Dias ' : $df->d . ' Dia ';
    } if ($df->h > 0) {
        // hours
        $str .= ($df->h > 1) ? $df->h . ' Horas ' : $df->h . ' Hora ';
    } if ($df->i > 0) {
        // minutes
        $str .= ($df->i > 1) ? $df->i . ' Minutos ' : $df->i . ' Minuto ';
    } if ($df->s > 0) {
        // seconds
        // $str .= ($df->s > 1) ? $df->s . ' Seconds ' : $df->s . ' Second ';
    }

    echo $str;
}
?>
<html lang="en"><head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/svg+xml" href="/fudo.svg">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fudo</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Barlow:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;family=BioRhyme:wght@200..800&amp;family=Commissioner:wght@100..900&amp;family=Montserrat:ital,wght@0,100..900;1,100..900&amp;family=Nunito:ital,wght@0,200..1000;1,200..1000&amp;family=Open+Sans:ital,wght@0,300..800;1,300..800&amp;display=swap" rel="stylesheet">

    <link rel="stylesheet" crossorigin="" href="css/index-cocina.css">
    <script src="js/jquery-3.6.0.min.js"></script>
         <link
    rel="stylesheet"
    href="css/animate.min.css"
  />
  <link rel="stylesheet" crossorigin="" href="css/HomePage-cocina.css"></head>
  <body>
   <div id="root">
  
   <div class="homepage">
      <div class="flex flex--direction--column kds-page" id="kds-page">
         <div class="flex flex--align-center flex--direction--row flex--justify-between flex--pr-7 flex--pl-7 kds-page__top-bar">
            <button class="fudo-button fudo-button--secondary">
               <div class="fudo-icon fudo-icon--filtersLines unset">
                  <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" id="filtersLines">
                     <g id="filter">
                        <path id="Icon" d="M5.38466 10.0002H14.6154M3.33337 5.8335H16.6667M8.46158 14.1668H11.5385" stroke="#AE3617" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                     </g>
                  </svg>
               </div>
               Filtros
               <div class="flex flex--direction--row flex--ml-3">
                  <div class="flex flex--justify-center flex--align-center flex--direction--row flex--pr-3 flex--pl-3 fudo-badge"><span>13</span></div>
               </div>
            </button>
            <button type="button" class="fudo-button fudo-button--tertiary" id="btn-fullscreen" >
               <div class="fudo-icon fudo-icon--expand unset">
                  <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" id="expand">
                     <g id="expand-02">
                        <path id="Icon" d="M11.667 8.33299L17.5 2.50002M17.5 2.50002L13.2143 2.5M17.5 2.50002L17.4999 6.78552M8.33368 11.6667L2.50037 17.5M2.50037 17.5L6.78605 17.5M2.50037 17.5L2.50042 13.2145M11.667 11.6667L17.5 17.4996M17.5 17.4996L17.5 13.2141M17.5 17.4996L13.2144 17.4996M8.33368 8.33368L2.50002 2.50002M2.50002 2.50002L2.5 6.7856M2.50002 2.50002L6.78562 2.50008" stroke="#1D1D5C" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                     </g>
                  </svg>
               </div>
               Pantalla completa
            </button>
         </div>
<div id="responsecontainer"><?php include("frame-cocina-main.php"); ?></div>
         <div class="side-sheet">
            <div class="side-sheet__backdrop"></div>
            <div class="flex flex--direction--column flex--pt-8 flex--pb-8 side-sheet__container side-sheet__container--fullScreen">
               <div class="flex flex--direction--row flex--mb-4 flex--pr-8 flex--pl-8">
                  <span class="fudo-text fudo-text-font-weight--semi-bold fudo-text-font-size--md">Filtros</span>
                  <div class="flex flex--justify-center flex--align-center flex--direction--row side-sheet__container__close-button">
                     <div class="fudo-icon fudo-icon--close md" id="close">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" >
                           <path d="M10 11.278l-4.471 4.471a.865.865 0 01-.64.251.865.865 0 01-.638-.251A.865.865 0 014 15.11c0-.258.084-.471.25-.638L8.723 10 4.251 5.529A.865.865 0 014 4.889c0-.258.084-.47.25-.638A.865.865 0 014.89 4c.258 0 .471.084.639.25L10 8.723l4.472-4.471A.865.865 0 0115.11 4c.259 0 .472.084.639.25.167.168.251.381.251.64a.865.865 0 01-.251.639L11.278 10l4.471 4.472c.167.167.251.38.251.638a.865.865 0 01-.251.639.865.865 0 01-.639.251.865.865 0 01-.638-.251L10 11.278z"></path>
                        </svg>
                     </div>
                  </div>
               </div>
               <div class="flex flex--grow flex--direction--column side-sheet__container__body">
                  <div class="flex flex--grow flex--direction--column flex--pr-8 flex--pl-8">
                     <div class="flex flex--grow flex--direction--column kds__filter">
                        <div class="flex flex--direction--column flex--gap-4">
                           <div class="flex flex--direction--column flex--p-7 fudo-accordion">
                              <div class="flex flex--align-center flex--direction--row flex--justify-between flex--mb-4 flex--gap-3 fudo-accordion__control">
                                 <div class="flex flex--align-center flex--direction--row flex--justify-between flex--pt-1 flex--pb-1 flex--gap-4 flex--full-width">
                                    <div class="fudo-icon fudo-icon--clock lg">
                                       <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" id="clock">
                                          <path d="M13.0081 12.5391C13.3749 12.6613 13.7713 12.4631 13.8936 12.0964C14.0158 11.7296 13.8176 11.3332 13.4509 11.2109L13.0081 12.5391ZM10.417 10.9375H9.71699C9.71699 11.2388 9.90979 11.5063 10.1956 11.6016L10.417 10.9375ZM11.117 7.01739C11.117 6.63079 10.8036 6.31739 10.417 6.31739C10.0304 6.31739 9.71699 6.63079 9.71699 7.01739H11.117ZM13.4509 11.2109L10.6384 10.2734L10.1956 11.6016L13.0081 12.5391L13.4509 11.2109ZM11.117 10.9375V7.01739H9.71699V10.9375H11.117ZM17.217 10C17.217 13.7555 14.1725 16.8 10.417 16.8V18.2C14.9457 18.2 18.617 14.5287 18.617 10H17.217ZM10.417 16.8C6.66146 16.8 3.61699 13.7555 3.61699 10H2.21699C2.21699 14.5287 5.88826 18.2 10.417 18.2V16.8ZM3.61699 10C3.61699 6.24446 6.66146 3.2 10.417 3.2V1.8C5.88826 1.8 2.21699 5.47126 2.21699 10H3.61699ZM10.417 3.2C14.1725 3.2 17.217 6.24446 17.217 10H18.617C18.617 5.47126 14.9457 1.8 10.417 1.8V3.2Z" fill="#3B3B3B"></path>
                                       </svg>
                                    </div>
                                    <span class="fudo-text fudo-text-font-weight--semi-bold fudo-text-font-size--xs fudo-text-color--color-neutral--700">Estados de la comanda</span>
                                    <div class="flex flex--direction--row fudo-accordion__control__badge-container">
                                       <div class="flex flex--justify-center flex--align-center flex--direction--row flex--pr-3 flex--pl-3 fudo-badge fudo-badge--secondary"><span>3</span></div>
                                    </div>
                                 </div>
                                 <div class="fudo-icon fudo-icon--chevronDown unset">
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" id="chevronDown">
                                       <path d="M4 6.45801L8.00065 10.122L12 6.45801" stroke="#3B3B3B" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                 </div>
                              </div>
                             <div class="fudo-accordion__content">
    <div class="flex flex--direction--column">
        <div class="flex flex--align-center flex--direction--row-reverse flex--justify-between flex--gap-7 fudo-checkbox undefined fudo-checkbox--align-right">
            <input tabindex="0" id="on_time" name="on_time" type="checkbox" value="<?php echo $row_datoscocinaskds['on_time']; ?>" <?php echo (isset($row_datoscocinaskds['on_time']) && $row_datoscocinaskds['on_time'] == 1) || !isset($row_datoscocinaskds['delayed']) && !isset($row_datoscocinaskds['very_delayed']) ? 'checked' : ''; ?>>
            <div><label for="on_time"><span class="fudo-text fudo-text-font-weight--regular fudo-text-font-size--xs">A tiempo</span></label></div>
        </div>
        <div class="flex flex--align-center flex--direction--row-reverse flex--justify-between flex--gap-7 fudo-checkbox undefined fudo-checkbox--align-right">
            <input tabindex="0" id="delayed" name="delayed" type="checkbox" value="<?php echo $row_datoscocinaskds['delayed']; ?>" <?php echo (isset($row_datoscocinaskds['delayed']) && $row_datoscocinaskds['delayed'] == 1) || !isset($row_datoscocinaskds['on_time']) && !isset($row_datoscocinaskds['very_delayed']) ? 'checked' : ''; ?>>
            <div><label for="delayed"><span class="fudo-text fudo-text-font-weight--regular fudo-text-font-size--xs">Demorado</span></label></div>
        </div>
        <div class="flex flex--align-center flex--direction--row-reverse flex--justify-between flex--gap-7 fudo-checkbox undefined fudo-checkbox--align-right">
            <input tabindex="0" id="very_delayed" name="very_delayed" type="checkbox" value="<?php echo $row_datoscocinaskds['very_delayed']; ?>" <?php echo (isset($row_datoscocinaskds['very_delayed']) && $row_datoscocinaskds['very_delayed'] == 1) || !isset($row_datoscocinaskds['on_time']) && !isset($row_datoscocinaskds['delayed']) ? 'checked' : ''; ?>>
            <div><label for="very_delayed"><span class="fudo-text fudo-text-font-weight--regular fudo-text-font-size--xs">Muy demorado</span></label></div>
        </div>
    </div>
</div>

                              </div>
                           </div>
                           <div class="flex flex--direction--column flex--p-7 fudo-accordion">
                              <div class="flex flex--align-center flex--direction--row flex--justify-between flex--mb-4 flex--gap-3 fudo-accordion__control">
                                 <div class="flex flex--align-center flex--direction--row flex--justify-between flex--pt-1 flex--pb-1 flex--gap-4 flex--full-width">
                                    <div class="fudo-icon fudo-icon--status lg">
                                       <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" id="status">
                                          <g id="Status">
                                             <path id="Vector" d="M5.67033 12.4998C5.55981 12.3084 5.3778 12.1688 5.16432 12.1116C4.95085 12.0544 4.72339 12.0843 4.53199 12.1948L3.08866 13.0282C2.89882 13.1395 2.76071 13.3213 2.70446 13.5341C2.64821 13.7468 2.6784 13.9732 2.78843 14.1637C2.89846 14.3543 3.0794 14.4936 3.29177 14.5513C3.50414 14.609 3.73069 14.5803 3.92199 14.4715L5.36533 13.6382C5.55672 13.5277 5.69638 13.3456 5.75357 13.1322C5.81077 12.9187 5.78083 12.6912 5.67033 12.4998ZM3.08866 6.9715L4.53199 7.80484C4.6268 7.86042 4.73167 7.8967 4.84055 7.91159C4.94944 7.92647 5.0602 7.91968 5.16645 7.89159C5.2727 7.8635 5.37234 7.81467 5.45964 7.74791C5.54694 7.68115 5.62018 7.59779 5.67513 7.50261C5.73008 7.40743 5.76566 7.30233 5.77983 7.19335C5.79399 7.08436 5.78646 6.97365 5.75767 6.86759C5.72887 6.76153 5.67938 6.66222 5.61205 6.57536C5.54471 6.4885 5.46086 6.41582 5.36533 6.3615L3.92199 5.52817C3.73069 5.41941 3.50414 5.39072 3.29177 5.44838C3.0794 5.50604 2.89846 5.64535 2.78843 5.83593C2.6784 6.0265 2.64821 6.25286 2.70446 6.4656C2.76071 6.67835 2.89882 6.86021 3.08866 6.9715ZM5.00033 9.99984C5.00033 9.77882 4.91253 9.56686 4.75625 9.41058C4.59997 9.2543 4.38801 9.1665 4.16699 9.1665H2.50033C2.27931 9.1665 2.06735 9.2543 1.91107 9.41058C1.75479 9.56686 1.66699 9.77882 1.66699 9.99984C1.66699 10.2209 1.75479 10.4328 1.91107 10.5891C2.06735 10.7454 2.27931 10.8332 2.50033 10.8332H4.16699C4.38801 10.8332 4.59997 10.7454 4.75625 10.5891C4.91253 10.4328 5.00033 10.2209 5.00033 9.99984ZM14.3303 7.49984C14.4408 7.69123 14.6228 7.83089 14.8363 7.88809C15.0498 7.94528 15.2773 7.91534 15.4687 7.80484L16.912 6.9715C17.0075 6.91719 17.0914 6.84451 17.1587 6.75765C17.226 6.67079 17.2755 6.57147 17.3043 6.46541C17.3331 6.35935 17.3407 6.24864 17.3265 6.13966C17.3123 6.03068 17.2767 5.92557 17.2218 5.8304C17.1668 5.73522 17.0936 5.65186 17.0063 5.5851C16.919 5.51834 16.8194 5.46951 16.7131 5.44142C16.6069 5.41333 16.4961 5.40653 16.3872 5.42142C16.2783 5.43631 16.1735 5.47259 16.0787 5.52817L14.6353 6.3615C14.4439 6.47201 14.3043 6.65403 14.2471 6.86751C14.1899 7.08098 14.2198 7.30844 14.3303 7.49984ZM12.5003 5.66984C12.6917 5.78034 12.9192 5.81028 13.1327 5.75309C13.3461 5.69589 13.5281 5.55623 13.6387 5.36484L14.472 3.9215C14.5276 3.82669 14.5639 3.72183 14.5787 3.61294C14.5936 3.50405 14.5868 3.3933 14.5587 3.28705C14.5307 3.1808 14.4818 3.08116 14.4151 2.99385C14.3483 2.90655 14.2649 2.83332 14.1698 2.77837C14.0746 2.72342 13.9695 2.68783 13.8605 2.67367C13.7515 2.6595 13.6408 2.66703 13.5347 2.69583C13.4287 2.72462 13.3294 2.77411 13.2425 2.84145C13.1557 2.90878 13.083 2.99263 13.0287 3.08817L12.1953 4.5315C12.0848 4.7229 12.0549 4.95036 12.1121 5.16384C12.1693 5.37731 12.3089 5.55933 12.5003 5.66984ZM16.912 13.0282L15.4687 12.1948C15.3738 12.1393 15.269 12.103 15.1601 12.0881C15.0512 12.0732 14.9405 12.08 14.8342 12.1081C14.728 12.1362 14.6283 12.185 14.541 12.2518C14.4537 12.3185 14.3805 12.4019 14.3255 12.4971C14.2706 12.5922 14.235 12.6973 14.2208 12.8063C14.2067 12.9153 14.2142 13.026 14.243 13.1321C14.2718 13.2381 14.3213 13.3375 14.3886 13.4243C14.4559 13.5112 14.5398 13.5839 14.6353 13.6382L16.0787 14.4715C16.27 14.5803 16.4965 14.609 16.7089 14.5513C16.9212 14.4936 17.1022 14.3543 17.2122 14.1637C17.3223 13.9732 17.3524 13.7468 17.2962 13.5341C17.2399 13.3213 17.1018 13.1395 16.912 13.0282ZM13.6387 14.6348C13.5843 14.5393 13.5117 14.4554 13.4248 14.3881C13.3379 14.3208 13.2386 14.2713 13.1326 14.2425C13.0265 14.2137 12.9158 14.2062 12.8068 14.2203C12.6978 14.2345 12.5927 14.2701 12.4976 14.325C12.4024 14.38 12.319 14.4532 12.2523 14.5405C12.1855 14.6278 12.1367 14.7275 12.1086 14.8337C12.0805 14.94 12.0737 15.0507 12.0886 15.1596C12.1035 15.2685 12.1397 15.3734 12.1953 15.4682L13.0287 16.9115C13.083 17.007 13.1557 17.0909 13.2425 17.1582C13.3294 17.2256 13.4287 17.2751 13.5347 17.3038C13.6408 17.3326 13.7515 17.3402 13.8605 17.326C13.9695 17.3118 14.0746 17.2763 14.1698 17.2213C14.2649 17.1664 14.3483 17.0931 14.4151 17.0058C14.4818 16.9185 14.5307 16.8189 14.5587 16.7126C14.5868 16.6064 14.5936 16.4956 14.5787 16.3867C14.5639 16.2778 14.5276 16.173 14.472 16.0782L13.6387 14.6348ZM17.5003 9.1665H15.8337C15.6126 9.1665 15.4007 9.2543 15.2444 9.41058C15.0881 9.56686 15.0003 9.77882 15.0003 9.99984C15.0003 10.2209 15.0881 10.4328 15.2444 10.5891C15.4007 10.7454 15.6126 10.8332 15.8337 10.8332H17.5003C17.7213 10.8332 17.9333 10.7454 18.0896 10.5891C18.2459 10.4328 18.3337 10.2209 18.3337 9.99984C18.3337 9.77882 18.2459 9.56686 18.0896 9.41058C17.9333 9.2543 17.7213 9.1665 17.5003 9.1665ZM10.0003 14.9998C9.77931 14.9998 9.56735 15.0876 9.41107 15.2439C9.25479 15.4002 9.16699 15.6122 9.16699 15.8332V17.4998C9.16699 17.7208 9.25479 17.9328 9.41107 18.0891C9.56735 18.2454 9.77931 18.3332 10.0003 18.3332C10.2213 18.3332 10.4333 18.2454 10.5896 18.0891C10.7459 17.9328 10.8337 17.7208 10.8337 17.4998V15.8332C10.8337 15.6122 10.7459 15.4002 10.5896 15.2439C10.4333 15.0876 10.2213 14.9998 10.0003 14.9998ZM7.50033 14.3298C7.30893 14.2193 7.08147 14.1894 6.86799 14.2466C6.65452 14.3038 6.4725 14.4434 6.36199 14.6348L5.52866 16.0782C5.41989 16.2695 5.39121 16.496 5.44887 16.7084C5.50653 16.9208 5.64584 17.1017 5.83641 17.2117C6.02699 17.3218 6.25334 17.3519 6.46609 17.2957C6.67884 17.2395 6.8607 17.1013 6.97199 16.9115L7.80533 15.4682C7.91583 15.2768 7.94577 15.0493 7.88858 14.8358C7.83138 14.6224 7.69172 14.4403 7.50033 14.3298ZM10.0003 1.6665C9.77931 1.6665 9.56735 1.7543 9.41107 1.91058C9.25479 2.06686 9.16699 2.27882 9.16699 2.49984V4.1665C9.16699 4.38752 9.25479 4.59948 9.41107 4.75576C9.56735 4.91204 9.77931 4.99984 10.0003 4.99984C10.2213 4.99984 10.4333 4.91204 10.5896 4.75576C10.7459 4.59948 10.8337 4.38752 10.8337 4.1665V2.49984C10.8337 2.27882 10.7459 2.06686 10.5896 1.91058C10.4333 1.7543 10.2213 1.6665 10.0003 1.6665Z" fill="#3B3B3B"></path>
                                          </g>
                                       </svg>
                                    </div>
                                    <span class="fudo-text fudo-text-font-weight--semi-bold fudo-text-font-size--xs fudo-text-color--color-neutral--700">Estados de preparación </span>
                                    <div class="flex flex--direction--row fudo-accordion__control__badge-container">
                                       <div class="flex flex--justify-center flex--align-center flex--direction--row flex--pr-3 flex--pl-3 fudo-badge fudo-badge--secondary"><span>3</span></div>
                                    </div>
                                 </div>
                                 <div class="fudo-icon fudo-icon--chevronDown unset">
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" id="chevronDown">
                                       <path d="M4 6.45801L8.00065 10.122L12 6.45801" stroke="#3B3B3B" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                 </div>
                              </div>
                              <div class="fudo-accordion__content">
                                 <div class="flex flex--direction--column">
                                    <div class="flex flex--align-center flex--direction--row-reverse flex--justify-between flex--gap-7 fudo-checkbox undefined fudo-checkbox--align-right">
                                       <input tabindex="0" id="pending" name="pending" type="checkbox" value="<?php echo $row_datoscocinaskds['pending']; ?>" <?php echo (isset($row_datoscocinaskds['pending']) && $row_datoscocinaskds['pending'] == 1) || !isset($row_datoscocinaskds['in_progress']) && !isset($row_datoscocinaskds['done']) ? 'checked' : ''; ?>>
                                       <div><label for="pending" class=""><span class="fudo-text fudo-text-font-weight--regular fudo-text-font-size--xs">Pendiente</span></label></div>
                                    </div>
                                    <div class="flex flex--align-center flex--direction--row-reverse flex--justify-between flex--gap-7 fudo-checkbox undefined fudo-checkbox--align-right">
                                       <input tabindex="0" id="in_progress" name="in_progress" type="checkbox" value="<?php echo $row_datoscocinaskds['in_progress']; ?>" <?php echo (isset($row_datoscocinaskds['in_progress']) && $row_datoscocinaskds['in_progress'] == 1) || !isset($row_datoscocinaskds['pending']) && !isset($row_datoscocinaskds['done']) ? 'checked' : ''; ?>>
                                       <div><label for="in_progress" class=""><span class="fudo-text fudo-text-font-weight--regular fudo-text-font-size--xs">En preparación</span></label></div>
                                    </div>
                                    <div class="flex flex--align-center flex--direction--row-reverse flex--justify-between flex--gap-7 fudo-checkbox undefined fudo-checkbox--align-right">
                                       <input tabindex="0" id="done" name="done" type="checkbox"  value="<?php echo $row_datoscocinaskds['done']; ?>" <?php echo (isset($row_datoscocinaskds['done']) && $row_datoscocinaskds['done'] == 1) || !isset($row_datoscocinaskds['pending']) && !isset($row_datoscocinaskds['in_progress']) ? 'checked' : ''; ?>>
                                       <div><label for="done" class=""><span class="fudo-text fudo-text-font-weight--regular fudo-text-font-size--xs">Terminado</span></label></div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div class="flex flex--direction--column flex--p-7 fudo-accordion">
                              <div class="flex flex--align-center flex--direction--row flex--justify-between flex--mb-4 flex--gap-3 fudo-accordion__control">
                                 <div class="flex flex--align-center flex--direction--row flex--justify-between flex--pt-1 flex--pb-1 flex--gap-4 flex--full-width">
                                    <div class="fudo-icon fudo-icon--table lg">
                                       <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" id="table">
                                          <g id="Mesa">
                                             <path id="Vector" d="M9.92969 8.88428L9.92969 17.1196" stroke="#3B3B3B" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"></path>
                                             <ellipse id="Ellipse 16" cx="10.0517" cy="5.13349" rx="8.80167" ry="3.25849" stroke="#3B3B3B" stroke-width="1.25"></ellipse>
                                          </g>
                                       </svg>
                                    </div>
                                    <span class="fudo-text fudo-text-font-weight--semi-bold fudo-text-font-size--xs fudo-text-color--color-neutral--700">Origen de venta</span>
                                    <div class="flex flex--direction--row fudo-accordion__control__badge-container">
                                       <div class="flex flex--justify-center flex--align-center flex--direction--row flex--pr-3 flex--pl-3 fudo-badge fudo-badge--secondary"><span>3</span></div>
                                    </div>
                                 </div>
                                 <div class="fudo-icon fudo-icon--chevronDown unset">
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" id="chevronDown">
                                       <path d="M4 6.45801L8.00065 10.122L12 6.45801" stroke="#3B3B3B" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                 </div>
                              </div>
                              <div class="fudo-accordion__content">
                                 <div class="flex flex--direction--column">
                                    <div class="flex flex--align-center flex--direction--row-reverse flex--justify-between flex--gap-7 fudo-checkbox undefined fudo-checkbox--align-right">
                                       <input tabindex="0" id="eat_in" name="eat_in" type="checkbox" value="<?php echo $row_datoscocinaskds['eat_in']; ?>" <?php echo (isset($row_datoscocinaskds['eat_in']) && $row_datoscocinaskds['eat_in'] == 1) || !isset($row_datoscocinaskds['delivery']) && !isset($row_datoscocinaskds['takeaway']) ? 'checked' : ''; ?>>
                                       <div><label for="eat_in" class=""><span class="fudo-text fudo-text-font-weight--regular fudo-text-font-size--xs">Mesas</span></label></div>
                                    </div>
                                    <div class="flex flex--align-center flex--direction--row-reverse flex--justify-between flex--gap-7 fudo-checkbox undefined fudo-checkbox--align-right">
                                       <input tabindex="0" id="delivery" name="delivery" type="checkbox" value="<?php echo $row_datoscocinaskds['delivery']; ?>" <?php echo (isset($row_datoscocinaskds['delivery']) && $row_datoscocinaskds['delivery'] == 1) || !isset($row_datoscocinaskds['eat_in']) && !isset($row_datoscocinaskds['takeaway']) ? 'checked' : ''; ?>>
                                       <div><label for="delivery" class="" ><span class="fudo-text fudo-text-font-weight--regular fudo-text-font-size--xs">Delivery </span></label></div>
                                    </div>
                                    <div class="flex flex--align-center flex--direction--row-reverse flex--justify-between flex--gap-7 fudo-checkbox undefined fudo-checkbox--align-right">
                                       <input tabindex="0" id="takeaway" name="takeaway" type="checkbox" value="<?php echo $row_datoscocinaskds['takeaway']; ?>" <?php echo (isset($row_datoscocinaskds['takeaway']) && $row_datoscocinaskds['takeaway'] == 1) || !isset($row_datoscocinaskds['eat_in']) && !isset($row_datoscocinaskds['delivery']) ? 'checked' : ''; ?>>
                                       <div><label for="takeaway" class=""><span class="fudo-text fudo-text-font-weight--regular fudo-text-font-size--xs">Mostrador</span></label></div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div class="flex flex--direction--column flex--p-7 fudo-accordion">
                              <div class="flex flex--align-center flex--direction--row flex--justify-between flex--mb-4 flex--gap-3 fudo-accordion__control">
                                 <div class="flex flex--align-center flex--direction--row flex--justify-between flex--pt-1 flex--pb-1 flex--gap-4 flex--full-width">
                                    <div class="fudo-icon fudo-icon--pot lg">
                                       <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" id="pot">
                                          <g id="maceta" clip-path="url(#clip0_3100_1997)">
                                             <path id="Vector" d="M8.56667 2.66667V2.76667H8.66667H15.9V3.9H14.6667H14.5667V4V14C14.5667 14.5039 14.3665 14.9872 14.0102 15.3435C13.6539 15.6998 13.1706 15.9 12.6667 15.9H3.33333C2.82942 15.9 2.34615 15.6998 1.98983 15.3435C1.63351 14.9872 1.43333 14.5039 1.43333 14V4V3.9H1.33333H0.1V2.76667H7.33333H7.43333V2.66667V1.33333V1.23333H7.33333H5.43333V0.1H10.5667V1.23333H8.66667H8.56667V1.33333V2.66667ZM2.66667 3.9H2.56667V4V14C2.56667 14.2033 2.64744 14.3983 2.79122 14.5421C2.935 14.6859 3.13 14.7667 3.33333 14.7667H12.6667C12.87 14.7667 13.065 14.6859 13.2088 14.5421C13.3526 14.3983 13.4333 14.2033 13.4333 14V4V3.9H13.3333H2.66667Z" fill="#3B3B3B" stroke="#3B3B3B" stroke-width="0.2"></path>
                                          </g>
                                          <defs>
                                             <clipPath id="clip0_3100_1997">
                                                <rect width="16" height="16" fill="white"></rect>
                                             </clipPath>
                                          </defs>
                                       </svg>
                                    </div>
                                    <span class="fudo-text fudo-text-font-weight--semi-bold fudo-text-font-size--xs fudo-text-color--color-neutral--700">Cocinas</span>
                                    <div class="flex flex--direction--row fudo-accordion__control__badge-container">
                                       <div class="flex flex--justify-center flex--align-center flex--direction--row flex--pr-3 flex--pl-3 fudo-badge fudo-badge--secondary"><span>2</span></div>
                                    </div>
                                 </div>
                                 <div class="fudo-icon fudo-icon--chevronDown unset">
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" id="chevronDown">
                                       <path d="M4 6.45801L8.00065 10.122L12 6.45801" stroke="#3B3B3B" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                 </div>
                              </div>
                              <div class="fudo-accordion__content">
                                 <div class="flex flex--direction--column">
                                    <div class="flex flex--align-center flex--direction--row-reverse flex--justify-between flex--gap-7 fudo-checkbox undefined fudo-checkbox--align-right">
                                       <input tabindex="0" id="barra" name="barra" type="checkbox"  value="<?php echo $row_datoscocinaskds['barra']; ?>" <?php echo (isset($row_datoscocinaskds['barra']) && $row_datoscocinaskds['barra'] == 1) || !isset($row_datoscocinaskds['cocina']) && !isset($row_datoscocinaskds['cocina']) ? 'checked' : ''; ?>>
                                       <div><label for="barra" class=""><span class="fudo-text fudo-text-font-weight--regular fudo-text-font-size--xs">Barra</span></label></div>
                                    </div>
                                    <div class="flex flex--align-center flex--direction--row-reverse flex--justify-between flex--gap-7 fudo-checkbox undefined fudo-checkbox--align-right">
                                       <input tabindex="0" id="cocina" name="cocina" type="checkbox"  value="<?php echo $row_datoscocinaskds['cocina']; ?>" <?php echo (isset($row_datoscocinaskds['cocina']) && $row_datoscocinaskds['cocina'] == 1) || !isset($row_datoscocinaskds['barra']) && !isset($row_datoscocinaskds['barra']) ? 'checked' : ''; ?>>
                                       <div><label for="cocina" class=""><span class="fudo-text fudo-text-font-weight--regular fudo-text-font-size--xs">Cocina</span></label></div>
                                    </div>
                                    
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="flex flex--direction--column flex--justify-end kds__filter__footer">
                           <div class="flex flex--direction--row">
                              <div class="flex flex--direction--column"><span class="fudo-text fudo-text-font-weight--semi-bold fudo-text-font-size--xs fudo-text-color--color-neutral--700">Ventas cerradas</span><span class="fudo-text fudo-text-font-weight--regular fudo-text-font-size--xs fudo-text-color--color-neutral--600">Visualiza las comandas de las ventas que ya fueron cobradas.</span></div>
                              <div class="fudo-switch small  before"><label for="closed_sells"><input id="closed_sells" name="closed_sells" label="" type="checkbox" class="" value="<?php echo $row_datoscocinaskds['closed_sells']; ?>" <?php echo (isset($row_datoscocinaskds['closed_sells']) && $row_datoscocinaskds['closed_sells'] == 1) || !isset($row_datoscocinaskds['show_all']) && !isset($row_datoscocinaskds['show_all']) ? 'checked' : ''; ?>><span></span></label><label for="closed_sells"></label></div>
                           </div>
                           <hr>
                           <div class="flex flex--direction--row">
                              <div class="flex flex--direction--column"><span class="fudo-text fudo-text-font-weight--semi-bold fudo-text-font-size--xs fudo-text-color--color-neutral--700">Comandas enteras</span><span class="fudo-text fudo-text-font-weight--regular fudo-text-font-size--xs fudo-text-color--color-neutral--600">Visualiza todos los productos de las ventas, sin importar los filtros aplicados.</span></div>
                              <div class="fudo-switch small  before"><label for="show_all"><input id="show_all" name="show_all" label="" type="checkbox" class="" value="<?php echo $row_datoscocinaskds['show_all']; ?>" <?php echo (isset($row_datoscocinaskds['show_all']) && $row_datoscocinaskds['show_all'] == 1) || !isset($row_datoscocinaskds['closed_sells']) && !isset($row_datoscocinaskds['closed_sells']) ? 'checked' : ''; ?>><span></span></label><label for="show_all"></label></div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>

<script>
// Esta parte la hacemos GLOBAL para poder reutilizarla
function cerrarFiltros() {
    const backdrop = document.querySelector(".side-sheet__backdrop");
    const container = document.querySelector(".side-sheet__container--fullScreen");
    const kdsPage = document.getElementById("kds-page");

    backdrop?.classList.remove("side-sheet__backdrop--open");
    container?.classList.remove("side-sheet__container--open");
    kdsPage?.classList.remove("kds-page--filters-opened");
}
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const btn = document.getElementById("btn-fullscreen");
  const iframe = window.frameElement; // porque estás dentro del iframe

  const iconDiv = btn.querySelector("div");
  const originalIcon = iconDiv.innerHTML;
  const originalText = "Pantalla completa";

  const reduceIcon = `
    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
         xmlns="http://www.w3.org/2000/svg" id="reduce">
      <path d="M17.3684 2.63159L12.1052 7.89473M12.1052 7.89473L15.972 7.89475M12.1052 7.89473L12.1053 4.02811"
            stroke="#1D1D5C" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
      <path d="M17.3682 17.3684L12.105 12.1052M12.105 12.1052L12.105 15.972M12.105 12.1052L15.9716 12.1053"
            stroke="#1D1D5C" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
      <path d="M2.63113 17.3684L7.89429 12.1053M7.89429 12.1053L4.02749 12.1053M7.89429 12.1053L7.89424 15.9719"
            stroke="#1D1D5C" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
      <path d="M3.15769 3.15793L7.89456 7.89478M7.89456 7.89478L7.89458 4.02798M7.89456 7.89478L4.02794 7.89472"
            stroke="#1D1D5C" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>`;

  function isIOS() {
    return /iPhone|iPad|iPod/.test(navigator.userAgent);
  }

  function isFullscreen() {
    return document.fullscreenElement === document.documentElement;
  }

  function updateButton(fullscreen) {
    if (fullscreen) {
      iconDiv.className = "fudo-icon fudo-icon--reduce unset";
      iconDiv.innerHTML = reduceIcon;
      btn.lastChild.textContent = "Reducir pantalla";
    } else {
      iconDiv.className = "fudo-icon fudo-icon--expand unset";
      iconDiv.innerHTML = originalIcon;
      btn.lastChild.textContent = "Pantalla completa";
    }
  }

  btn.addEventListener("click", function () {
    if (isIOS()) {
      alert("Pantalla completa no disponible en este dispositivo o navegador.");
      return;
    }

    if (!isFullscreen()) {
      document.documentElement.requestFullscreen?.();
    } else {
      document.exitFullscreen?.();
    }
  });

  document.addEventListener("fullscreenchange", function () {
    updateButton(isFullscreen());
  });

  updateButton(false);
});

</script>


<script>
document.addEventListener("DOMContentLoaded", function () {
    const botonesFiltros = document.querySelectorAll(".fudo-button.fudo-button--secondary");
    const backdrop = document.querySelector(".side-sheet__backdrop");
    const container = document.querySelector(".side-sheet__container--fullScreen");
    const kdsPage = document.getElementById("kds-page");

    function abrirFiltros(e) {
        e.stopPropagation();
        backdrop?.classList.add("side-sheet__backdrop--open");
        container?.classList.add("side-sheet__container--open");
        kdsPage?.classList.add("kds-page--filters-opened");
    }

    botonesFiltros.forEach(btn => {
        btn.addEventListener("click", abrirFiltros);
    });

    document.addEventListener("click", function (e) {
        const dentroDelPanel = e.target.closest(".side-sheet__container--fullScreen, .fudo-button--secondary");
        if (!dentroDelPanel) {
            cerrarFiltros();
        }
    });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const closeBtn = document.getElementById('close');
    closeBtn?.addEventListener('click', function (e) {
        e.stopPropagation(); // Evita el cierre inmediato por el otro listener global
        cerrarFiltros();
    });
});
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  const controles = document.querySelectorAll(".fudo-accordion__control");

  controles.forEach(control => {
    control.addEventListener("click", function () {
      // Alternar clase en el control
      control.classList.toggle("fudo-accordion__control--open");

      // Buscar el siguiente hermano que sea el contenido
      const contenido = control.nextElementSibling;

      if (contenido && contenido.classList.contains("fudo-accordion__content")) {
        contenido.classList.toggle("fudo-accordion__content--open");
      }
    });
  });
});
</script>

<script type="text/javascript">

// Definir la función ajax_call
// Definir la función ajax_call
function ajax_call(estado) {
  //  console.log("Enviando parámetros a AJAX:", estado);  // Ver los datos que estamos enviando

    $.ajax({
        type: "GET",
        url: "frame-cocina-main.php",  // URL para la solicitud
        data: estado,  // Pasamos el objeto estado como datos
        success: function (data) {
         //   console.log("Respuesta de AJAX:", data);  // Ver la respuesta del servidor
            $("#responsecontainer").html(data);  // Insertar los datos recibidos en el contenedor
            setTimeout(function() {
                inicializarContadores();
                inicializarBotonesPreparacion();
            });
        },
        error: function (xhr, status, error) {
            console.error("Error en AJAX:", error);  // Mostrar el error en la consola
            $("#responsecontainer").html("<p style='color:red;'>Error cargando contenido</p>");  // Mostrar mensaje de error
        }
    });
}

// Esta parte la hacemos GLOBAL para poder reutilizarla
document.addEventListener('DOMContentLoaded', function () {
    // Función para cargar los filtros
    function cargarFiltrosIniciales() {
        // Obtener el estado de los checkboxes
        var estado = {
            on_time: document.getElementById('on_time').checked ? 1 : 0,
            delayed: document.getElementById('delayed').checked ? 1 : 0,
            very_delayed: document.getElementById('very_delayed').checked ? 1 : 0,
        
        // Agregar las nuevas variables estados de la mesa
        pending: document.getElementById('pending').checked ? 1 : 0,
        in_progress: document.getElementById('in_progress').checked ? 1 : 0,
        done: document.getElementById('done').checked ? 1 : 0,

           // Agregar las nuevas variables origen de la venta
        eat_in: document.getElementById('eat_in').checked ? 1 : 0,
         delivery: document.getElementById('delivery').checked ? 1 : 0,
        takeaway: document.getElementById('takeaway').checked ? 1 : 0,

        // Agregar las nuevas variables cocinas
        barra: document.getElementById('barra').checked ? 1 : 0,
         cocina: document.getElementById('cocina').checked ? 1 : 0,

          // Agregar las nuevas variables ventas cerradas y comandas enteras
        closed_sells: document.getElementById('closed_sells').checked ? 1 : 0,
          show_all: document.getElementById('show_all').checked ? 1 : 0,
           'kds_codigo': <?= $_SESSION['MM_IdUsuario'] ?>  // agrega este valor
        };

     console.log("Estado de los checkboxes ajax cada : 10 s", estado);  // Asegúrate de que el estado esté correctamente definido

        // Llamar a la función que recarga el contenido con los filtros aplicados
        ajax_call(estado);  // Pasar el estado como argumento a la función ajax_call
    }

    // Añadir los eventos de cambio de checkbox
    const checkboxes = document.querySelectorAll('input[type="checkbox"][name="on_time"], input[type="checkbox"][name="delayed"], input[type="checkbox"][name="very_delayed"], input[type="checkbox"][name="pending"], input[type="checkbox"][name="in_progress"], input[type="checkbox"][name="done"], input[type="checkbox"][name="eat_in"], input[type="checkbox"][name="delivery"], input[type="checkbox"][name="takeaway"], input[type="checkbox"][name="barra"], input[type="checkbox"][name="cocina"], input[type="checkbox"][name="closed_sells"], input[type="checkbox"][name="show_all"]');

    checkboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', function () {
            // Mostrar en consola el estado del checkbox
        let estado = {
                        on_time: document.getElementById('on_time').checked ? 1 : 0,
                        delayed: document.getElementById('delayed').checked ? 1 : 0,
                        very_delayed: document.getElementById('very_delayed').checked ? 1 : 0,
             // Agregar las nuevas variables aquí
        pending: document.getElementById('pending').checked ? 1 : 0,
        in_progress: document.getElementById('in_progress').checked ? 1 : 0,
        done: document.getElementById('done').checked ? 1 : 0,

           // Agregar las nuevas variables origen de la venta
        eat_in: document.getElementById('eat_in').checked ? 1 : 0,
         delivery: document.getElementById('delivery').checked ? 1 : 0,
        takeaway: document.getElementById('takeaway').checked ? 1 : 0,

        // Agregar las nuevas variables cocinas
        barra: document.getElementById('barra').checked ? 1 : 0,
         cocina: document.getElementById('cocina').checked ? 1 : 0,

          // Agregar las nuevas variables ventas cerradas y comandas enteras
        closed_sells: document.getElementById('closed_sells').checked ? 1 : 0,
          show_all: document.getElementById('show_all').checked ? 1 : 0,

           'kds_codigo': <?= $_SESSION['MM_IdUsuario'] ?>  // agrega este valor

        };

       //console.log("Estado de los checkboxes ajax cada : 10 s", estado);  // Asegúrate de que el estado esté correctamente
       

        // Mostrar en consola el estado de los filtros
        console.log('Estado de los filtros:', estado);
            cargarFiltrosIniciales(); // Llamar a la función para actualizar los filtros al cambiar un checkbox
        });
    });

    // Ejecutar la función cargarFiltrosIniciales al cargar la página
    cargarFiltrosIniciales();

    // Ejecutar la función cada 10 segundos si hay cambios en los checkboxes
    setInterval(cargarFiltrosIniciales, 10000);  // Cada 10 segundos (ajustar según necesidad)
       // ajax_call(estado); // Pasar el estado actualizado a ajax_call
});


</script>

<script>
function inicializarContadores() {
    const contadores = document.querySelectorAll('.tiempo-contador');

    contadores.forEach(function(span) {
        let segundos = parseInt(span.getAttribute('data-segundos'));

        setInterval(function() {
            segundos++;
            let horas = Math.floor(segundos / 3600);
            let minutos = Math.floor((segundos % 3600) / 60);
            let segundosRestantes = segundos % 60;

            horas = horas.toString().padStart(2, '0');
            minutos = minutos.toString().padStart(2, '0');
            segundosRestantes = segundosRestantes.toString().padStart(2, '0');

            span.textContent = `${horas}:${minutos}:${segundosRestantes}`;
        }, 1000);
    });
}

// Función para inicializar los botones de preparación
function inicializarBotonesPreparacion() {
    $(".kds-command__dispatch-button").off('click').on('click', function() {
        var button = $(this);
        var orpCodigo = button.data('orp-codigo');
        var estadoActual = button.data('estado-actual');

        if (!orpCodigo || estadoActual === undefined) {
            alert('Faltan datos para actualizar');
            return;
        }

        button.addClass('kds-command__dispatch-button--loading');

        $.ajax({
            type: "POST",
            url: "actualizar-preparacion.php",
            data: {
                orp_codigo: orpCodigo,
                estado_actual: estadoActual
            },
            success: function(response) {
                console.log("RESPUESTA AJAX actualizar-preparacion:", response);
                button.removeClass('kds-command__dispatch-button--loading');

                if (response.trim() === "ok") {
                    // Aquí refrescamos la cocina llamando ajax_call
                    var estado = {
                        on_time: document.getElementById('on_time').checked ? 1 : 0,
                        delayed: document.getElementById('delayed').checked ? 1 : 0,
                        very_delayed: document.getElementById('very_delayed').checked ? 1 : 0,
                         // Agregar las nuevas variables aquí
        pending: document.getElementById('pending').checked ? 1 : 0,
      in_progress: document.getElementById('in_progress').checked ? 1 : 0,
        done: document.getElementById('done').checked ? 1 : 0,

           // Agregar las nuevas variables origen de la venta
        eat_in: document.getElementById('eat_in').checked ? 1 : 0,
         delivery: document.getElementById('delivery').checked ? 1 : 0,
        takeaway: document.getElementById('takeaway').checked ? 1 : 0,

        // Agregar las nuevas variables cocinas
        barra: document.getElementById('barra').checked ? 1 : 0,
         cocina: document.getElementById('cocina').checked ? 1 : 0,

          // Agregar las nuevas variables ventas cerradas y comandas enteras
        closed_sells: document.getElementById('closed_sells').checked ? 1 : 0,
          show_all: document.getElementById('show_all').checked ? 1 : 0,

           'kds_codigo': <?= $_SESSION['MM_IdUsuario'] ?>  // agrega este valor
        };

     //  console.log("Estado de los checkboxes ajax cada : 10 s", estado);  // Asegúrate de que el estado esté correctamente
                   
                    ajax_call(estado); // Pasar el estado actualizado a ajax_call
                } else {
                    alert('Error al actualizar: ' + response);
                }
            },
            error: function() {
                button.removeClass('kds-command__dispatch-button--loading');
                alert('Error de conexión al servidor');
            }
        });
    });
}

$(document).ready(function() {
    // Preparar todo
    $(document).off('click', '.preparar-todo').on('click', '.preparar-todo', function() {
        var mesa = $(this).data('mesa');

        if (!mesa) {
            alert('No se pudo identificar la mesa');
            return;
        }

        $.ajax({
            type: "POST",
            url: "preparar-todo-mesa.php",
            data: { mes_codigo: mesa },
            success: function(response) {
                console.log('RESPUESTA PREPARAR:', response);
                if (response.trim() === "ok") {
                    // Definir estado antes de llamar a ajax_call
                    var estado = {
                        on_time: document.getElementById('on_time').checked ? 1 : 0,
                        delayed: document.getElementById('delayed').checked ? 1 : 0,
                        very_delayed: document.getElementById('very_delayed').checked ? 1 : 0,
                         // Agregar las nuevas variables aquí
        pending: document.getElementById('pending').checked ? 1 : 0,
        in_progress: document.getElementById('in_progress').checked ? 1 : 0,
        done: document.getElementById('done').checked ? 1 : 0,

           // Agregar las nuevas variables origen de la venta
        eat_in: document.getElementById('eat_in').checked ? 1 : 0,
         delivery: document.getElementById('delivery').checked ? 1 : 0,
        takeaway: document.getElementById('takeaway').checked ? 1 : 0,

        // Agregar las nuevas variables cocinas
        barra: document.getElementById('barra').checked ? 1 : 0,
         cocina: document.getElementById('cocina').checked ? 1 : 0,

          // Agregar las nuevas variables ventas cerradas y comandas enteras
        closed_sells: document.getElementById('closed_sells').checked ? 1 : 0,
          show_all: document.getElementById('show_all').checked ? 1 : 0,

           'kds_codigo': <?= $_SESSION['MM_IdUsuario'] ?>  // agrega este valor
        };

     //  console.log("Estado de los checkboxes ajax cada : 10 s", estado);  // Asegúrate de que el estado esté correctamente
                   
                    // Llamada a ajax_call con el estado actualizado
                    ajax_call(estado);
                } else {
                    alert('Error al preparar: ' + response);
                }
            },
            error: function() {
                alert('Error de conexión al servidor');
            }
        });
    });

    // Terminar todo
    $(document).off('click', '.terminar-todo').on('click', '.terminar-todo', function() {
        var mesa = $(this).data('mesa');

        if (!mesa) {
            alert('No se pudo identificar la mesa');
            return;
        }

        $.ajax({
            type: "POST",
            url: "terminar-todo-mesa.php",
            data: { mes_codigo: mesa },
            success: function(response) {
                console.log('RESPUESTA TERMINAR:', response);
                if (response.trim() === "ok") {
                    // Definir estado antes de llamar a ajax_call
                    var estado = {
                        on_time: document.getElementById('on_time').checked ? 1 : 0,
                        delayed: document.getElementById('delayed').checked ? 1 : 0,
                        very_delayed: document.getElementById('very_delayed').checked ? 1 : 0,
                         // Agregar las nuevas variables aquí
        pending: document.getElementById('pending').checked ? 1 : 0,
        in_progress: document.getElementById('in_progress').checked ? 1 : 0,
        done: document.getElementById('done').checked ? 1 : 0,

           // Agregar las nuevas variables origen de la venta
        eat_in: document.getElementById('eat_in').checked ? 1 : 0,
         delivery: document.getElementById('delivery').checked ? 1 : 0,
        takeaway: document.getElementById('takeaway').checked ? 1 : 0,

        // Agregar las nuevas variables cocinas
        barra: document.getElementById('barra').checked ? 1 : 0,
         cocina: document.getElementById('cocina').checked ? 1 : 0,

          // Agregar las nuevas variables ventas cerradas y comandas enteras
        closed_sells: document.getElementById('closed_sells').checked ? 1 : 0,
          show_all: document.getElementById('show_all').checked ? 1 : 0,

           'kds_codigo': <?= $_SESSION['MM_IdUsuario'] ?>  // agrega este valor
        };

      // console.log("Estado de los checkboxes ajax cada : 10 s", estado);  // Asegúrate de que el estado esté correctamente
                   
                    // Llamada a ajax_call con el estado actualizado
                    ajax_call(estado);
                } else {
                    alert('Error al terminar: ' + response);
                }
            },
            error: function() {
                alert('Error de conexión al servidor');
            }
        });
    });

    // Inicializar funciones cuando cargue la página por primera vez
    inicializarContadores();
    inicializarBotonesPreparacion();  // Aquí está el llamado a la función que faltaba
});

$(document).ready(function() {
    // Preparar todo
    $(document).off('click', '.preparar-todo').on('click', '.preparar-todo', function() {
        var mesa = $(this).data('mesa');

        if (!mesa) {
            alert('No se pudo identificar la mesa');
            return;
        }

        $.ajax({
            type: "POST",
            url: "preparar-todo-mesa.php",
            data: { mes_codigo: mesa },
            success: function(response) {
                console.log('RESPUESTA PREPARAR:', response);
                if (response.trim() === "ok") {
                    // Llamada a ajax_call con el estado actualizado
                    var estado = {
                        on_time: document.getElementById('on_time').checked ? 1 : 0,
                        delayed: document.getElementById('delayed').checked ? 1 : 0,
                        very_delayed: document.getElementById('very_delayed').checked ? 1 : 0,
                         // Agregar las nuevas variables aquí
        pending: document.getElementById('pending').checked ? 1 : 0,
       in_progress: document.getElementById('in_progress').checked ? 1 : 0,
        done: document.getElementById('done').checked ? 1 : 0,

           // Agregar las nuevas variables origen de la venta
        eat_in: document.getElementById('eat_in').checked ? 1 : 0,
         delivery: document.getElementById('delivery').checked ? 1 : 0,
        takeaway: document.getElementById('takeaway').checked ? 1 : 0,

        // Agregar las nuevas variables cocinas
        barra: document.getElementById('barra').checked ? 1 : 0,
         cocina: document.getElementById('cocina').checked ? 1 : 0,

          // Agregar las nuevas variables ventas cerradas y comandas enteras
        closed_sells: document.getElementById('closed_sells').checked ? 1 : 0,
          show_all: document.getElementById('show_all').checked ? 1 : 0,

           'kds_codigo': <?= $_SESSION['MM_IdUsuario'] ?>  // agrega este valor         
        };

      // console.log("Estado de los checkboxes ajax cada : 10 s", estado);  // Asegúrate de que el estado esté correctamente
                   
                    ajax_call(estado);
                } else {
                    alert('Error al preparar: ' + response);
                }
            },
            error: function() {
                alert('Error de conexión al servidor');
            }
        });
    });

    // Terminar todo
    $(document).off('click', '.terminar-todo').on('click', '.terminar-todo', function() {
        var mesa = $(this).data('mesa');

        if (!mesa) {
            alert('No se pudo identificar la mesa');
            return;
        }

        $.ajax({
            type: "POST",
            url: "terminar-todo-mesa.php",
            data: { mes_codigo: mesa },
            success: function(response) {
                console.log('RESPUESTA TERMINAR:', response);
                if (response.trim() === "ok") {
                    // Llamada a ajax_call con el estado actualizado
                    var estado = {
                        on_time: document.getElementById('on_time').checked ? 1 : 0,
                        delayed: document.getElementById('delayed').checked ? 1 : 0,
                        very_delayed: document.getElementById('very_delayed').checked ? 1 : 0,
                         // Agregar las nuevas variables aquí
        pending: document.getElementById('pending').checked ? 1 : 0,
        in_progress: document.getElementById('in_progress').checked ? 1 : 0,
        done: document.getElementById('done').checked ? 1 : 0,

           // Agregar las nuevas variables origen de la venta
        eat_in: document.getElementById('eat_in').checked ? 1 : 0,
         delivery: document.getElementById('delivery').checked ? 1 : 0,
        takeaway: document.getElementById('takeaway').checked ? 1 : 0,

        // Agregar las nuevas variables cocinas
        barra: document.getElementById('barra').checked ? 1 : 0,
         cocina: document.getElementById('cocina').checked ? 1 : 0,

          // Agregar las nuevas variables ventas cerradas y comandas enteras
        closed_sells: document.getElementById('closed_sells').checked ? 1 : 0,
          show_all: document.getElementById('show_all').checked ? 1 : 0,

           'kds_codigo': <?= $_SESSION['MM_IdUsuario'] ?>  // agrega este valor

        };

      // console.log("Estado de los checkboxes ajax cada : 10 s", estado);  // Asegúrate de que el estado esté correctamente
                    
                    ajax_call(estado);
                } else {
                    alert('Error al terminar: ' + response);
                }
            },
            error: function() {
                alert('Error de conexión al servidor');
            }
        });
    });

    // Inicializar funciones cuando cargue la página por primera vez
    inicializarContadores();
    inicializarBotonesPreparacion();
});

</script>



<script>
  document.addEventListener('DOMContentLoaded', function () {
    // Función para contar los checkboxes seleccionados en cada grupo
    function contarCheckboxesSeleccionados() {
        // Buscar todos los grupos de filtros (por ejemplo, Estados de la Comanda)
        const groups = document.querySelectorAll('.side-sheet__container .fudo-accordion'); 

        groups.forEach(function (group) {
            const checkboxes = group.querySelectorAll('input[type="checkbox"]');  // Encuentra los checkboxes dentro del grupo
            let count = 0;

            // Contar los checkboxes seleccionados
            checkboxes.forEach(function (checkbox) {
                if (checkbox.checked) {
                    count++;
                }
            });

            // Actualizar el contador en el span de cada grupo
            const badge = group.querySelector('.fudo-badge span');
            if (badge) {
                badge.textContent = count;  // Actualiza el número de checkboxes seleccionados
            }
        });
        
        // Actualizar el contador global (si es necesario)
        actualizarContadorGlobal();
    }

    // Función para actualizar el contador global en el div que contiene todos los filtros
    function actualizarContadorGlobal() {
        const totalCheckboxes = document.querySelectorAll('.side-sheet__container input[type="checkbox"]:checked').length;
        const globalBadge = document.querySelector('.fudo-badge span');  // Este es el badge que muestra el total de checkboxes seleccionados en todos los filtros

        if (globalBadge) {
            globalBadge.textContent = totalCheckboxes;  // Actualiza el contador total
        }
    }

    // Escuchar los cambios en los checkboxes dentro de los filtros
    const checkboxes = document.querySelectorAll('.side-sheet__container input[type="checkbox"]');
    checkboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', function () {
            contarCheckboxesSeleccionados();  // Llamar a la función para actualizar los contadores
        });
    });

    // Inicializar los contadores cuando la página cargue por primera vez
    contarCheckboxesSeleccionados();
});


  
</script>
<script>
$(document).ready(function () {
    function guardarFiltro(nombreCampo, valorCampo) {
        $.ajax({
            type: "POST",
            url: "guardar-filtros-kds.php",
            data: {
                campo: nombreCampo,
                valor: valorCampo,
                kds_codigo: <?= $_SESSION['MM_IdUsuario'] ?>
            },
            success: function (response) {
  var estado = {
                        on_time: document.getElementById('on_time').checked ? 1 : 0,
                        delayed: document.getElementById('delayed').checked ? 1 : 0,
                        very_delayed: document.getElementById('very_delayed').checked ? 1 : 0,
                         // Agregar las nuevas variables aquí
        pending: document.getElementById('pending').checked ? 1 : 0,
        in_progress: document.getElementById('in_progress').checked ? 1 : 0,
        done: document.getElementById('done').checked ? 1 : 0,

           // Agregar las nuevas variables origen de la venta
        eat_in: document.getElementById('eat_in').checked ? 1 : 0,
         delivery: document.getElementById('delivery').checked ? 1 : 0,
        takeaway: document.getElementById('takeaway').checked ? 1 : 0,

        // Agregar las nuevas variables cocinas
        barra: document.getElementById('barra').checked ? 1 : 0,
         cocina: document.getElementById('cocina').checked ? 1 : 0,

          // Agregar las nuevas variables ventas cerradas y comandas enteras
        closed_sells: document.getElementById('closed_sells').checked ? 1 : 0,
          show_all: document.getElementById('show_all').checked ? 1 : 0,

           'kds_codigo': <?= $_SESSION['MM_IdUsuario'] ?>  // agrega este valor
        };

     //  console.log("Estado de los checkboxes ajax cada : 10 s", estado);  // Asegúrate de que el estado esté correctamente
                   
                    // Llamada a ajax_call con el estado actualizado
                    ajax_call(estado);

              
                console.log("Guardado:", nombreCampo, "=", valorCampo, "→", response.trim());
            },
            error: function () {
                alert("Error al guardar el filtro " + nombreCampo);
            }
        });
    }

     // Tiempo (on_time, delayed, very_delayed)

       ['on_time', 'delayed', 'very_delayed'].forEach(function (nombre) {
        $('#' + nombre).on('change', function () {
            guardarFiltro(nombre, $(this).prop('checked') ? 1 : 0);
        });
    });

    // Estado de preparación
    ['pending', 'in_progress', 'done'].forEach(function (nombre) {
        $('#' + nombre).on('change', function () {
            guardarFiltro(nombre, $(this).prop('checked') ? 1 : 0);
        });
    });

    // Tipo de atención
    ['eat_in', 'delivery', 'takeaway'].forEach(function (nombre) {
        $('#' + nombre).on('change', function () {
            guardarFiltro(nombre, $(this).prop('checked') ? 1 : 0);
        });
    });

    // Zona de preparación
    ['barra', 'cocina'].forEach(function (nombre) {
        $('#' + nombre).on('change', function () {
            guardarFiltro(nombre, $(this).prop('checked') ? 1 : 0);
        });
    });

    // Mostrar todo / Ventas cerradas
    ['closed_sells', 'show_all'].forEach(function (nombre) {
        $('#' + nombre).on('change', function () {
            guardarFiltro(nombre, $(this).prop('checked') ? 1 : 0);
        });
    });

   
});
  

  
</script>
</body></html>