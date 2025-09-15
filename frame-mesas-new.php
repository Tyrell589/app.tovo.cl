<?php
require_once('Connections/conexion_restaurant.php');

// Obtener categorías y guardarlas en un array
$catres = mysql_query("SELECT * FROM categoriamesa WHERE cme_codigo NOT IN (99,120)", $conexion_restaurant);
$categorias = [];
while ($cat = mysql_fetch_assoc($catres)) {
    $categorias[] = $cat;
}
?>

<html lang="en"><head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/svg+xml" href="imagenes/favicon.ico">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TuRestobar</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Barlow:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;family=BioRhyme:wght@200..800&amp;family=Commissioner:wght@100..900&amp;family=Montserrat:ital,wght@0,100..900;1,100..900&amp;family=Nunito:ital,wght@0,200..1000;1,200..1000&amp;family=Open+Sans:ital,wght@0,300..800;1,300..800&amp;display=swap" rel="stylesheet">

     <link rel="stylesheet" crossorigin="" href="css/bootstrap.min.css">
  <script src="js/bootstrap.bundle.min.js"></script>
  <style>
    body {
      background-color: #fff;
      font-family: 'Inter', sans-serif;
    }
    .wrapper { padding: 18px; }
.table-grid-wrapper {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(95px, 1fr));  /* Configura columnas automáticas con un mínimo de 200px */
  gap: 10px;  /* Espacio entre las celdas */
  justify-items: center;  /* Centra los elementos dentro de cada celda */
     border-left: 1px solid #dee2e6;
    border-right: 1px solid #dee2e6;
    border-bottom: 1px solid #dee2e6;
    padding: 20px 20px 20px 20px;
  box-sizing: border-box;
}

    .table-placeholder {
width: 90px;
    height: 80px;
 /*   background-color: #79df9d;
    color: white;
    border: 2px solid #38AE93;*/
        border-style: solid;
    color: #666;
    background: #999;
    border-radius: 4px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    display: flex
;
    align-items: center;
    justify-content: center;
    position: relative;
    /* cursor: pointer; */
    transition: all 0.3s ease-in-out;
    text-align: center;
    font-weight: bold;
    font-size: 20px;
    border-style: solid;
    border-width: 0.015em;
    /* margin: 12%; */
    text-decoration: none;
    /* cursor: pointer; */
    /* border-radius: 4px; */
    box-shadow: 0 5px 5px rgba(0, 0, 0, 0.1), 0 -3px 0 rgba(0, 0, 0, 0.1) inset;
    box-sizing: border-box;
    transition: background 0.1s, margin 0.2s, border-radius 0.2s;
    }
    .table-placeholder.table-round { border-radius: 50%; }
    .table-placeholder.inactive {
/* background-color: #EF464D;
    border-color: #c33;
    color: #c33;*/
    border-style: solid;
    color: #666;
    background: #999;
    }
    .nombre-mesa {
      display: inline-block;
      width: 100%;
      text-align: center;
      color: white;
     font-size: calc(1.3em + 5px);
      font-weight: bold;
    }
    .table-modifiers {
      position: absolute;
      bottom: -12px;
      right: -12px;
      display: flex;
      gap: 5px;
    }
    .button-icon {
      width: 28px;
      height: 28px;
      background-color: #f1f1f1;
      border-radius: 50%;
      border: 1px solid #ced4da;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      color: #495057;
      transition: background 0.2s;
    }
    .button-icon:hover {
      background-color: #e2e6ea;
    }
    .button-add {
      padding: 10px 25px;
      background-color: #0d6efd;
      color: white;
      border: none;
      border-radius: 6px;
      font-weight: 500;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }
    .button-add:hover {
      background-color: #0b5ed7;
    }
    .form-select, .form-control {
      border-radius: 8px;
    }
    .nav-tabs .nav-link.active {
      background-color: #fff;
      border-color: #dee2e6 #dee2e6 #fff;
    }
     .editar-nombre {
/*      width: 60%;*/
      margin-top: 5px;
      font-size: 16px;
      text-align: center;
      border-radius: 1px;
      border: 1px solid #ced4da;
      padding: 4px 8px;
    }

    .form-control:focus{
   color: #333;
    border-color: #e96;
    box-shadow: 0 0 5px #fb6
    }


    .fade-in { animation: fadeIn 0.5s ease-in-out; }
    @keyframes fadeIn {
      from { opacity: 0; transform: scale(0.95); }
      to { opacity: 1; transform: scale(1); }
    }


.table-placeholder .table-modifiers {
    position: absolute;
    right: -0.19rem;
    bottom: 0rem;
    opacity: 0;
    font-size: 1.3rem;
    white-space: nowrap;
    transition: 0.2s
}

.table-placeholder .table-modifiers .button-icon {
    border: none;
    vertical-align: top;
    box-shadow: none
}

.table-placeholder .table-modifiers .button-icon:active {
    padding-top: 0
}

.table-placeholder .table-modifiers .button-icon span {
    display: block;
    position: relative
}

.table-placeholder .table-modifiers .button-icon.table-modifier-shape span:after {
    content: "";
    display: block;
    border: 2px solid #fff;
    box-sizing: border-box;
    transition: 0.2s;
    height: 1rem;
    width: 1rem;
    border-radius: 50%
}

.table-placeholder .table-modifiers .button-icon.table-modifier-size span:before {
    content: "";
    display: block;
    border: 2px solid #fff;
    box-sizing: border-box;
    transition: 0.2s;
    height: 1.35rem;
    width: 1.35rem
}

.table-placeholder .table-modifiers .button-icon.table-modifier-size span:after {
    content: "";
    display: block;
    border: 2px solid #fff;
    box-sizing: border-box;
    transition: 0.2s;
    position: absolute;
    top: 0;
    left: 0;
    height: 0.85rem;
    width: 0.85rem
}

.table-placeholder.table-round .table-modifiers .button-icon.table-modifier-shape span:after {
    border-radius: 0
}

.table-placeholder.table-large .table-modifiers .button-icon.table-modifier-size span:after {
    height: 0.65rem;
    width: 0.65rem
}

.table-placeholder:hover .table-modifiers {
    opacity: 1
}

@font-face {
    font-family: 'Nav Icons';
    src: url("../fonts/nav-icons/nav-icons.woff2") format("woff2"),url("../fonts/nav-icons/nav-icons.woff") format("woff"),url("../fonts/nav-icons/nav-icons.ttf") format("truetype");
    font-style: normal;
    font-weight: normal
}

@font-face {
    font-family: 'Icons';
    src: url("../fonts/icons/icons.woff2") format("woff2"),url("../fonts/icons/icons.woff") format("woff"),url("../fonts/icons/icons.ttf") format("truetype");
    font-style: normal;
    font-weight: normal
}


.button,.button-icon {
    position: relative;
  
    min-width: 10rem;
    color: #fff;
    background-color: #444;
    border: 1px solid #222;
    padding: 0 0.85rem;
    margin: 0;
    font-family: sans-serif;
    font-size: 1.1rem;
    line-height: 1.75rem;
    text-transform: none;
    white-space: nowrap;
    cursor: pointer;
    border-radius: 3px;
    box-shadow: 0 1px 5px rgba(0,0,0,0.2);
    box-sizing: border-box;
    outline: none;
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none
}

.button:hover,.button-icon:hover {
    background-color: #555
}

.button:focus,.button-icon:focus {
    box-shadow: 0 0 5px 2px #f92
}

.button:active,.button-icon:active {
    background-color: #666;
    padding-top: 0.25rem;
    box-shadow: 0 2px 5px #222 inset
}

.button.active,.active.button-icon {
    border: 2px solid #fa4;
    box-shadow: 0 0 5px #f83
}

.button.small,.small.button-icon {
    min-width: 0
}

.button.bold,.bold.button-icon {
    font-weight: bold
}

.button.button-action,.button.button-success,.button-success.button-icon,ert-button.button-action .button,ert-button.button-action .button-icon,ert-icon-button.button-action .button,ert-icon-button.button-action .button-icon,.button-action.button-icon {
    background-color: #ff8101;
    border-color: #cd6700;
    font-weight: bold;
    box-shadow: 0 1px 5px rgba(130,80,50,0.2)
}

.button.button-action:hover,.button.button-success:hover,.button-success.button-icon:hover,ert-button.button-action .button:hover,ert-button.button-action .button-icon:hover,ert-icon-button.button-action .button:hover,ert-icon-button.button-action .button-icon:hover,.button-action.button-icon:hover {
    background-color: #ff9a34
}

.button.button-action:focus,.button.button-success:focus,.button-success.button-icon:focus,ert-button.button-action .button:focus,ert-button.button-action .button-icon:focus,ert-icon-button.button-action .button:focus,ert-icon-button.button-action .button-icon:focus,.button-action.button-icon:focus {
    box-shadow: 0 0 5px 2px #ff9a34
}

.button.button-action:active,.button.button-success:active,.button-success.button-icon:active,ert-button.button-action .button:active,ert-button.button-action .button-icon:active,ert-icon-button.button-action .button:active,ert-icon-button.button-action .button-icon:active,.button-action.button-icon:active {
    background-color: #ff9a34;
    box-shadow: 0 2px 5px #ff9a34 inset
}

.button.button-action:disabled,.button.button-success:disabled,a.button-success.button.disabled,a.button-success.disabled.button-icon,.button-success.button-icon:disabled,ert-button.button-action .button:disabled,ert-button.button-action a.button.disabled,ert-button.button-action a.disabled.button-icon,ert-button.button-action .button-icon:disabled,ert-icon-button.button-action .button:disabled,ert-icon-button.button-action a.button.disabled,ert-icon-button.button-action a.disabled.button-icon,ert-icon-button.button-action .button-icon:disabled,a.button-action.button.disabled,a.button-action.disabled.button-icon,.button-action.button-icon:disabled,.button.button-action:disabled:hover,.button.button-success:disabled:hover,a.button-success.button.disabled:hover,a.button-success.disabled.button-icon:hover,.button-success.button-icon:disabled:hover,ert-button.button-action .button:disabled:hover,ert-button.button-action a.button.disabled:hover,ert-button.button-action a.disabled.button-icon:hover,ert-button.button-action .button-icon:disabled:hover,ert-icon-button.button-action .button:disabled:hover,ert-icon-button.button-action a.button.disabled:hover,ert-icon-button.button-action a.disabled.button-icon:hover,ert-icon-button.button-action .button-icon:disabled:hover,a.button-action.button.disabled:hover,a.button-action.disabled.button-icon:hover,.button-action.button-icon:disabled:hover,.button.button-action:disabled:active,.button.button-success:disabled:active,a.button-success.button.disabled:active,a.button-success.disabled.button-icon:active,.button-success.button-icon:disabled:active,ert-button.button-action .button:disabled:active,ert-button.button-action a.button.disabled:active,ert-button.button-action a.disabled.button-icon:active,ert-button.button-action .button-icon:disabled:active,ert-icon-button.button-action .button:disabled:active,ert-icon-button.button-action a.button.disabled:active,ert-icon-button.button-action a.disabled.button-icon:active,ert-icon-button.button-action .button-icon:disabled:active,a.button-action.button.disabled:active,a.button-action.disabled.button-icon:active,.button-action.button-icon:disabled:active {
    background-color: #ff8101;
    border-color: #ff8101
}

.button.button-success,.button-success.button-icon {
    display: block;
    background: #5ca;
    border-color: #5ca
}

.button.button-success:hover,.button-success.button-icon:hover {
    background-color: #5ca
}

.button.button-light,ert-button.button-light .button,ert-button.button-light .button-icon,ert-icon-button.button-light .button,ert-icon-button.button-light .button-icon,.button-light.button-icon {
    color: #333;
    background: transparent;
    border-color: rgba(90,90,90,0.3);
    box-shadow: 0 1px 5px rgba(0,0,0,0.05)
}

.button.button-light:hover,ert-button.button-light .button:hover,ert-button.button-light .button-icon:hover,ert-icon-button.button-light .button:hover,ert-icon-button.button-light .button-icon:hover,.button-light.button-icon:hover {
    background-color: rgba(255,255,255,0.4)
}

.button.button-light:focus,ert-button.button-light .button:focus,ert-button.button-light .button-icon:focus,ert-icon-button.button-light .button:focus,ert-icon-button.button-light .button-icon:focus,.button-light.button-icon:focus {
    border-color: #bbb;
    box-shadow: 0 0 5px 2px #fb6
}

.button.button-light:active,ert-button.button-light .button:active,ert-button.button-light .button-icon:active,ert-icon-button.button-light .button:active,ert-icon-button.button-light .button-icon:active,.button-light.button-icon:active {
    background-color: rgba(255,255,255,0.6);
    box-shadow: 0 2px 5px rgba(0,0,0,0.2) inset
}

.button.button-light:disabled,ert-button.button-light .button:disabled,ert-button.button-light a.button.disabled,ert-button.button-light a.disabled.button-icon,ert-button.button-light .button-icon:disabled,ert-icon-button.button-light .button:disabled,ert-icon-button.button-light a.button.disabled,ert-icon-button.button-light a.disabled.button-icon,ert-icon-button.button-light .button-icon:disabled,a.button-light.button.disabled,a.button-light.disabled.button-icon,.button-light.button-icon:disabled,.button.button-light:disabled:hover,ert-button.button-light .button:disabled:hover,ert-button.button-light a.button.disabled:hover,ert-button.button-light a.disabled.button-icon:hover,ert-button.button-light .button-icon:disabled:hover,ert-icon-button.button-light .button:disabled:hover,ert-icon-button.button-light a.button.disabled:hover,ert-icon-button.button-light a.disabled.button-icon:hover,ert-icon-button.button-light .button-icon:disabled:hover,a.button-light.button.disabled:hover,a.button-light.disabled.button-icon:hover,.button-light.button-icon:disabled:hover,.button.button-light:disabled:active,ert-button.button-light .button:disabled:active,ert-button.button-light a.button.disabled:active,ert-button.button-light a.disabled.button-icon:active,ert-button.button-light .button-icon:disabled:active,ert-icon-button.button-light .button:disabled:active,ert-icon-button.button-light a.button.disabled:active,ert-icon-button.button-light a.disabled.button-icon:active,ert-icon-button.button-light .button-icon:disabled:active,a.button-light.button.disabled:active,a.button-light.disabled.button-icon:active,.button-light.button-icon:disabled:active {
    color: rgba(90,90,90,0.3);
    background: transparent;
    border-color: rgba(90,90,90,0.3)
}

.button.button-blue,ert-button.button-blue .button,ert-button.button-blue .button-icon,ert-icon-button.button-blue .button,ert-icon-button.button-blue .button-icon,.button-blue.button-icon {
    background-color: #428df1;
    border-color: #1370ed;
    font-weight: bold;
    box-shadow: 0 1px 5px rgba(130,80,50,0.2)
}

.button.button-blue:hover,ert-button.button-blue .button:hover,ert-button.button-blue .button-icon:hover,ert-icon-button.button-blue .button:hover,ert-icon-button.button-blue .button-icon:hover,.button-blue.button-icon:hover {
    background-color: #71aaf5
}

.button.button-blue:focus,ert-button.button-blue .button:focus,ert-button.button-blue .button-icon:focus,ert-icon-button.button-blue .button:focus,ert-icon-button.button-blue .button-icon:focus,.button-blue.button-icon:focus {
    box-shadow: 0 0 5px 2px #71aaf5
}

.button.button-blue:active,ert-button.button-blue .button:active,ert-button.button-blue .button-icon:active,ert-icon-button.button-blue .button:active,ert-icon-button.button-blue .button-icon:active,.button-blue.button-icon:active {
    background-color: #71aaf5;
    box-shadow: 0 2px 5px #71aaf5 inset
}

.button.button-blue:disabled,ert-button.button-blue .button:disabled,ert-button.button-blue a.button.disabled,ert-button.button-blue a.disabled.button-icon,ert-button.button-blue .button-icon:disabled,ert-icon-button.button-blue .button:disabled,ert-icon-button.button-blue a.button.disabled,ert-icon-button.button-blue a.disabled.button-icon,ert-icon-button.button-blue .button-icon:disabled,a.button-blue.button.disabled,a.button-blue.disabled.button-icon,.button-blue.button-icon:disabled,.button.button-blue:disabled:hover,ert-button.button-blue .button:disabled:hover,ert-button.button-blue a.button.disabled:hover,ert-button.button-blue a.disabled.button-icon:hover,ert-button.button-blue .button-icon:disabled:hover,ert-icon-button.button-blue .button:disabled:hover,ert-icon-button.button-blue a.button.disabled:hover,ert-icon-button.button-blue a.disabled.button-icon:hover,ert-icon-button.button-blue .button-icon:disabled:hover,a.button-blue.button.disabled:hover,a.button-blue.disabled.button-icon:hover,.button-blue.button-icon:disabled:hover,.button.button-blue:disabled:active,ert-button.button-blue .button:disabled:active,ert-button.button-blue a.button.disabled:active,ert-button.button-blue a.disabled.button-icon:active,ert-button.button-blue .button-icon:disabled:active,ert-icon-button.button-blue .button:disabled:active,ert-icon-button.button-blue a.button.disabled:active,ert-icon-button.button-blue a.disabled.button-icon:active,ert-icon-button.button-blue .button-icon:disabled:active,a.button-blue.button.disabled:active,a.button-blue.disabled.button-icon:active,.button-blue.button-icon:disabled:active {
    background-color: #428df1;
    border-color: #428df1
}

.button.button-green,ert-button.button-green .button,ert-button.button-green .button-icon,ert-icon-button.button-green .button,ert-icon-button.button-green .button-icon,.button-green.button-icon {
    background-color: #38ae93;
    border-color: #2c8772;
    font-weight: bold;
    box-shadow: 0 1px 5px rgba(130,80,50,0.2)
}

.button.button-green:hover,ert-button.button-green .button:hover,ert-button.button-green .button-icon:hover,ert-icon-button.button-green .button:hover,ert-icon-button.button-green .button-icon:hover,.button-green.button-icon:hover {
    background-color: #52c7ac
}

.button.button-green:focus,ert-button.button-green .button:focus,ert-button.button-green .button-icon:focus,ert-icon-button.button-green .button:focus,ert-icon-button.button-green .button-icon:focus,.button-green.button-icon:focus {
    box-shadow: 0 0 5px 2px #52c7ac
}

.button.button-green:active,ert-button.button-green .button:active,ert-button.button-green .button-icon:active,ert-icon-button.button-green .button:active,ert-icon-button.button-green .button-icon:active,.button-green.button-icon:active {
    background-color: #52c7ac;
    box-shadow: 0 2px 5px #52c7ac inset
}

.button.button-green:disabled,ert-button.button-green .button:disabled,ert-button.button-green a.button.disabled,ert-button.button-green a.disabled.button-icon,ert-button.button-green .button-icon:disabled,ert-icon-button.button-green .button:disabled,ert-icon-button.button-green a.button.disabled,ert-icon-button.button-green a.disabled.button-icon,ert-icon-button.button-green .button-icon:disabled,a.button-green.button.disabled,a.button-green.disabled.button-icon,.button-green.button-icon:disabled,.button.button-green:disabled:hover,ert-button.button-green .button:disabled:hover,ert-button.button-green a.button.disabled:hover,ert-button.button-green a.disabled.button-icon:hover,ert-button.button-green .button-icon:disabled:hover,ert-icon-button.button-green .button:disabled:hover,ert-icon-button.button-green a.button.disabled:hover,ert-icon-button.button-green a.disabled.button-icon:hover,ert-icon-button.button-green .button-icon:disabled:hover,a.button-green.button.disabled:hover,a.button-green.disabled.button-icon:hover,.button-green.button-icon:disabled:hover,.button.button-green:disabled:active,ert-button.button-green .button:disabled:active,ert-button.button-green a.button.disabled:active,ert-button.button-green a.disabled.button-icon:active,ert-button.button-green .button-icon:disabled:active,ert-icon-button.button-green .button:disabled:active,ert-icon-button.button-green a.button.disabled:active,ert-icon-button.button-green a.disabled.button-icon:active,ert-icon-button.button-green .button-icon:disabled:active,a.button-green.button.disabled:active,a.button-green.disabled.button-icon:active,.button-green.button-icon:disabled:active {
    background-color: #38ae93;
    border-color: #38ae93
}

.button.button-green--dark,ert-button.button-green--dark .button,ert-button.button-green--dark .button-icon,ert-icon-button.button-green--dark .button,ert-icon-button.button-green--dark .button-icon,.button-green--dark.button-icon {
    color: #222;
    background-color: #52BC79;
    border-color: #3d9e61
}

.button.button-green--dark:hover,ert-button.button-green--dark .button:hover,ert-button.button-green--dark .button-icon:hover,ert-icon-button.button-green--dark .button:hover,ert-icon-button.button-green--dark .button-icon:hover,.button-green--dark.button-icon:hover {
    background-color: #77ca95
}

.button.button-green--light,ert-button.button-green--light .button,ert-button.button-green--light .button-icon,ert-icon-button.button-green--light .button,ert-icon-button.button-green--light .button-icon,.button-green--light.button-icon {
    color: #222;
    background-color: #A1E9BB;
    border-color: #78df9d
}

.button.button-green--light:hover,ert-button.button-green--light .button:hover,ert-button.button-green--light .button-icon:hover,ert-icon-button.button-green--light .button:hover,ert-icon-button.button-green--light .button-icon:hover,.button-green--light.button-icon:hover {
    background-color: #caf3d9
}

.button.button-orange,ert-button.button-orange .button,ert-button.button-orange .button-icon,ert-icon-button.button-orange .button,ert-icon-button.button-orange .button-icon,.button-orange.button-icon {
    color: #222;
    background-color: #FF9A34;
    border-color: #ff8101;
    font-weight: bold;
    box-shadow: 0 1px 5px rgba(130,80,50,0.2)
}

.button.button-orange:hover,ert-button.button-orange .button:hover,ert-button.button-orange .button-icon:hover,ert-icon-button.button-orange .button:hover,ert-icon-button.button-orange .button-icon:hover,.button-orange.button-icon:hover {
    background-color: #ffb367
}

.button.button-orange:focus,ert-button.button-orange .button:focus,ert-button.button-orange .button-icon:focus,ert-icon-button.button-orange .button:focus,ert-icon-button.button-orange .button-icon:focus,.button-orange.button-icon:focus {
    box-shadow: 0 0 5px 2px #ffb367
}

.button.button-orange:active,ert-button.button-orange .button:active,ert-button.button-orange .button-icon:active,ert-icon-button.button-orange .button:active,ert-icon-button.button-orange .button-icon:active,.button-orange.button-icon:active {
    background-color: #ffb367;
    box-shadow: 0 2px 5px #ffb367 inset
}

.button.button-orange:disabled,ert-button.button-orange .button:disabled,ert-button.button-orange a.button.disabled,ert-button.button-orange a.disabled.button-icon,ert-button.button-orange .button-icon:disabled,ert-icon-button.button-orange .button:disabled,ert-icon-button.button-orange a.button.disabled,ert-icon-button.button-orange a.disabled.button-icon,ert-icon-button.button-orange .button-icon:disabled,a.button-orange.button.disabled,a.button-orange.disabled.button-icon,.button-orange.button-icon:disabled,.button.button-orange:disabled:hover,ert-button.button-orange .button:disabled:hover,ert-button.button-orange a.button.disabled:hover,ert-button.button-orange a.disabled.button-icon:hover,ert-button.button-orange .button-icon:disabled:hover,ert-icon-button.button-orange .button:disabled:hover,ert-icon-button.button-orange a.button.disabled:hover,ert-icon-button.button-orange a.disabled.button-icon:hover,ert-icon-button.button-orange .button-icon:disabled:hover,a.button-orange.button.disabled:hover,a.button-orange.disabled.button-icon:hover,.button-orange.button-icon:disabled:hover,.button.button-orange:disabled:active,ert-button.button-orange .button:disabled:active,ert-button.button-orange a.button.disabled:active,ert-button.button-orange a.disabled.button-icon:active,ert-button.button-orange .button-icon:disabled:active,ert-icon-button.button-orange .button:disabled:active,ert-icon-button.button-orange a.button.disabled:active,ert-icon-button.button-orange a.disabled.button-icon:active,ert-icon-button.button-orange .button-icon:disabled:active,a.button-orange.button.disabled:active,a.button-orange.disabled.button-icon:active,.button-orange.button-icon:disabled:active {
    background-color: #FF9A34;
    border-color: #FF9A34
}

.button.button-stated,ert-button.button-stated .button,ert-button.button-stated .button-icon,ert-icon-button.button-stated .button,ert-icon-button.button-stated .button-icon,.button-stated.button-icon {
    color: rgba(0,0,0,0.9);
    background: rgba(0,0,0,0.05);
    border: 1px solid rgba(0,0,0,0.3);
    padding: 4px 8px;
    font-weight: bold
}

.button.button-stated:hover,ert-button.button-stated .button:hover,ert-button.button-stated .button-icon:hover,ert-icon-button.button-stated .button:hover,ert-icon-button.button-stated .button-icon:hover,.button-stated.button-icon:hover {
    opacity: 1;
    color: rgba(0,0,0,0.7);
    background: rgba(0,0,0,0.1)
}

.button.button-stated:hover .icon,ert-button.button-stated .button:hover .icon,ert-button.button-stated .button-icon:hover .icon,ert-icon-button.button-stated .button:hover .icon,ert-icon-button.button-stated .button-icon:hover .icon,.button-stated.button-icon:hover .icon {
    opacity: 1
}

.button.button-stated:active,ert-button.button-stated .button:active,ert-button.button-stated .button-icon:active,ert-icon-button.button-stated .button:active,ert-icon-button.button-stated .button-icon:active,.button-stated.button-icon:active {
    box-shadow: 0 2px 5px rgba(0,0,0,0.1) inset
}

.button.button-stated:disabled,ert-button.button-stated .button:disabled,ert-button.button-stated a.button.disabled,ert-button.button-stated a.disabled.button-icon,ert-button.button-stated .button-icon:disabled,ert-icon-button.button-stated .button:disabled,ert-icon-button.button-stated a.button.disabled,ert-icon-button.button-stated a.disabled.button-icon,ert-icon-button.button-stated .button-icon:disabled,a.button-stated.button.disabled,a.button-stated.disabled.button-icon,.button-stated.button-icon:disabled,.button.button-stated:disabled:hover,ert-button.button-stated .button:disabled:hover,ert-button.button-stated a.button.disabled:hover,ert-button.button-stated a.disabled.button-icon:hover,ert-button.button-stated .button-icon:disabled:hover,ert-icon-button.button-stated .button:disabled:hover,ert-icon-button.button-stated a.button.disabled:hover,ert-icon-button.button-stated a.disabled.button-icon:hover,ert-icon-button.button-stated .button-icon:disabled:hover,a.button-stated.button.disabled:hover,a.button-stated.disabled.button-icon:hover,.button-stated.button-icon:disabled:hover,.button.button-stated:disabled:active,ert-button.button-stated .button:disabled:active,ert-button.button-stated a.button.disabled:active,ert-button.button-stated a.disabled.button-icon:active,ert-button.button-stated .button-icon:disabled:active,ert-icon-button.button-stated .button:disabled:active,ert-icon-button.button-stated a.button.disabled:active,ert-icon-button.button-stated a.disabled.button-icon:active,ert-icon-button.button-stated .button-icon:disabled:active,a.button-stated.button.disabled:active,a.button-stated.disabled.button-icon:active,.button-stated.button-icon:disabled:active {
    border: none;
    color: rgba(0,0,0,0.3);
    opacity: 0.2 !important
}

.button.button-stated .icon,ert-button.button-stated .button .icon,ert-button.button-stated .button-icon .icon,ert-icon-button.button-stated .button .icon,ert-icon-button.button-stated .button-icon .icon,.button-stated.button-icon .icon {
    font-size: 2rem;
    color: rgba(0,0,0,0.5)
}


.button.button-simple .icon,ert-button.button-simple .button .icon,ert-button.button-simple .button-icon .icon,ert-icon-button.button-simple .button .icon,ert-icon-button.button-simple .button-icon .icon,.button-simple.button-icon .icon {
    font-size: 2rem
}

.button:disabled,a.button.disabled,a.disabled.button-icon,.button-icon:disabled,.button:disabled:hover,a.button.disabled:hover,a.disabled.button-icon:hover,.button-icon:disabled:hover,.button:disabled:active,a.button.disabled:active,a.disabled.button-icon:active,.button-icon:disabled:active {
    color: rgba(255,255,255,0.7);
    background-color: #444;
    border-color: #444;
    padding-top: 0;
    opacity: 0.3 !important;
    cursor: default;
    box-shadow: none !important
}

.button.loading,.loading.button-icon,.button.loading:hover,.loading.button-icon:hover,.button.loading:active,.loading.button-icon:active {
    color: transparent !important;
    cursor: progress;
    opacity: 0.3
}

.button.loading:after,.loading.button-icon:after,.button.loading:hover:after,.loading.button-icon:hover:after,.button.loading:active:after,.loading.button-icon:active:after {
    content: "";
    display: block;
    position: absolute;
    top: 50%;
    left: 50%;
    height: 1.6rem;
    width: 1.6rem;
    border-width: 3px;
    border-style: solid;
    border-color: #fff transparent;
    margin: -0.8rem 0 0 -0.8rem;
    border-radius: 50%;
    box-sizing: border-box;
    animation: 1s linear 0s infinite rotate;
    -webkit-animation: 1s 0s linear infinite rotate
}

.button.button-light.loading:after,ert-button.button-light .button.loading:after,ert-button.button-light .loading.button-icon:after,ert-icon-button.button-light .button.loading:after,ert-icon-button.button-light .loading.button-icon:after,.button-light.loading.button-icon:after {
    border-color: #666 transparent
}

.button>span,.button-icon>span {
    vertical-align: top
}

.button .icon,.button-icon .icon {
    font-size: 1.75rem
}

.button .icon:first-child,.button-icon .icon:first-child {
    margin-left: -3px
}

.button .icon+span,.button-icon .icon+span {
    margin-right: 3px
}

.button.collapsible-desktop span.icon,.collapsible-desktop.button-icon span.icon {
    display: none
}

a.button,a.button-icon {
    display: inline-block;
    line-height: 2.7rem;
    text-align: center;
    vertical-align: top
}

.button-dropdown-wrapper {
    position: relative;
    height: 2.75rem
}

.button-dropdown-wrapper>.button,.button-dropdown-wrapper>.button-icon {
    vertical-align: top
}

.button-dropdown-wrapper>.button span.icon.icon-caret-down,.button-dropdown-wrapper>.button-icon span.icon.icon-caret-down {
    position: relative;
    top: 0.05rem;
    float: right;
    color: #aaa;
    font-size: 1.3rem
}

.button-dropdown-wrapper>ul {
    display: none;
    position: absolute;
    top: 100%;
    left: 8px;
    background: #444;
    padding: 4px 0;
    margin: 4px 0 0;
    font-size: 1.1rem;
    font-weight: normal;
    line-height: 1.4rem;
    list-style: none;
    text-align: left;
    text-transform: none;
    border-radius: 3px;
    box-shadow: 0 3px 5px rgba(68,68,68,0.5)
}

.button-dropdown-wrapper>ul.opposite {
    left: auto;
    right: 0
}

.button-dropdown-wrapper>ul li a,.button-dropdown-wrapper>ul li button,.button-dropdown-wrapper>ul li label {
    display: block;
    min-width: 6rem;
    max-width: 18rem;
    color: #fff;
    padding: 0.8rem 1.6rem;
    text-align: left;
    box-sizing: content-box;
    text-overflow: ellipsis;
    white-space: nowrap;
    overflow: hidden
}

.button-dropdown-wrapper>ul li a:hover,.button-dropdown-wrapper>ul li button:hover,.button-dropdown-wrapper>ul li label:hover {
    background: #333
}

.button-dropdown-wrapper>ul li a:disabled,.button-dropdown-wrapper>ul li button:disabled,.button-dropdown-wrapper>ul li label:disabled {
    cursor: default;
    opacity: 0.3
}

.button-dropdown-wrapper>ul li a:disabled:hover,.button-dropdown-wrapper>ul li button:disabled:hover,.button-dropdown-wrapper>ul li label:disabled:hover {
    background: none
}

.button-dropdown-wrapper>ul li a.checkbox,.button-dropdown-wrapper>ul li button.checkbox,.button-dropdown-wrapper>ul li label.checkbox {
    padding-left: 1.4rem;
    max-width: none
}

.button-dropdown-wrapper>ul li a.checkbox input,.button-dropdown-wrapper>ul li button.checkbox input,.button-dropdown-wrapper>ul li label.checkbox input {
    float: none
}

.button-dropdown-wrapper>ul li a.disabled {
    cursor: default;
    opacity: 0.3;
    pointer-events: none
}

.button-dropdown-wrapper>ul li a.disabled:hover {
    background: none
}

.button-dropdown-wrapper.open {
    z-index: 5
}

.button-dropdown-wrapper.open>.button .icon-caret-down,.button-dropdown-wrapper.open>.button-icon .icon-caret-down {
    -webkit-transform: rotate(180deg);
    transform: rotate(180deg)
}

.button-dropdown-wrapper.open>ul {
    display: block
}

.button-dropdown-wrapper.light>ul,aside .button-dropdown-wrapper>ul {
    background: #fff;
    box-shadow: 0 3px 5px rgba(68,68,68,0.3)
}

.button-dropdown-wrapper.light>ul li a,aside .button-dropdown-wrapper>ul li a,.button-dropdown-wrapper.light>ul li button,aside .button-dropdown-wrapper>ul li button,.button-dropdown-wrapper.light>ul li label,aside .button-dropdown-wrapper>ul li label {
    color: #333
}

.button-dropdown-wrapper.light>ul li a:hover,aside .button-dropdown-wrapper>ul li a:hover,.button-dropdown-wrapper.light>ul li button:hover,aside .button-dropdown-wrapper>ul li button:hover,.button-dropdown-wrapper.light>ul li label:hover,aside .button-dropdown-wrapper>ul li label:hover {
    background: #fafafa
}

span.error {
    color: #ef464d
}

ert-icon-menu .button-icon>.icon:before {
    content: ""
}

ert-icon-menu.config .button-icon>.icon:before {
    content: ""
}

ert-icon-menu.edit .button-icon>.icon:before {
    content: ""
}

.button-icon {
    min-width: 0
}

.button-icon .icon:first-child {
    margin-left: 0
}

.link {
    display: inline-block;
    color: #444
}

.link:hover {
    color: #e5481f
}

.link:active {
    color: #ff8101
}

.link.pr-1 {
    padding-right: 1em
}

.link-accent {
    display: inline-block;
    color: #e5481f
}

.link-accent:hover {
    text-decoration: underline
}

.link-accent:active {
    color: #ff8101
}

.link-portal {
    display: inline-block;
    color: #444;
    text-decoration: underline
}

.link-portal:hover {
    color: #e5481f
}

.email {
    white-space: nowrap
}

.input,.list li input,.list li select,.list li textarea {
    height: 2.8rem;
    color: #444;
    background: #fff;
    border: 1px solid #bbb;
    padding: 0 8px;
    font-size: 1.1rem;
    line-height: 1.5rem;
    cursor: text;
    border-radius: 1px;
    box-shadow: 0 3px 0 #f6f6f6 inset;
    transition: opacity 0.2s;
    box-sizing: border-box
}

.input::-webkit-inner-spin-button,.list li input::-webkit-inner-spin-button,.list li select::-webkit-inner-spin-button,.list li textarea::-webkit-inner-spin-button {
    height: 100%;
    margin-right: -8px;
    z-index: 1
}

.input:hover,.list li input:hover,.list li select:hover,.list li textarea:hover {
    border-color: #aaa
}

.input:focus,.list li input:focus,.list li select:focus,.list li textarea:focus {
    color: #333;
    border-color: #e96;
    box-shadow: 0 0 5px #fb6
}

.input:disabled,.list li input:disabled,.list li select:disabled,.list li textarea:disabled {
    border-color: #ccc;
    opacity: 0.3;
    cursor: default
}

.input.secure-text,.list li input.secure-text,.list li select.secure-text,.list li textarea.secure-text {
    -webkit-text-security: disc
}

.input[type=date],.list li input[type=date],.list li select[type=date],.list li textarea[type=date] {
    -moz-appearance: textfield
}

.input[type=date]::-webkit-inner-spin-button,.list li input[type=date]::-webkit-inner-spin-button,.list li select[type=date]::-webkit-inner-spin-button,.list li textarea[type=date]::-webkit-inner-spin-button,.input[type=date]::-webkit-outer-spin-button,.list li input[type=date]::-webkit-outer-spin-button,.list li select[type=date]::-webkit-outer-spin-button,.list li textarea[type=date]::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin-right: 0 !important
}

.input[type=date]::-webkit-clear-button,.list li input[type=date]::-webkit-clear-button,.list li select[type=date]::-webkit-clear-button,.list li textarea[type=date]::-webkit-clear-button {
    display: none
}

.input[type=date]::-webkit-calendar-picker-indicator,.list li input[type=date]::-webkit-calendar-picker-indicator,.list li select[type=date]::-webkit-calendar-picker-indicator,.list li textarea[type=date]::-webkit-calendar-picker-indicator {
    cursor: default;
    padding: 0.7rem 0.5rem;
    margin-right: -0.5rem
}

.input[type=time]::-webkit-clear-button,.list li input[type=time]::-webkit-clear-button,.list li select[type=time]::-webkit-clear-button,.list li textarea[type=time]::-webkit-clear-button {
    display: none
}

.input[type=search],.list li input[type=search],.list li select[type=search],.list li textarea[type=search] {
    box-sizing: border-box
}

.input[type=file],.list li input[type=file],.list li select[type=file],.list li textarea[type=file] {
    border: none;
    box-shadow: none
}

.input[type=file]:focus,.list li input[type=file]:focus,.list li select[type=file]:focus,.list li textarea[type=file]:focus {
    box-shadow: none !important
}

.input.ng-dirty.ng-invalid,.list li input.ng-dirty.ng-invalid,.list li select.ng-dirty.ng-invalid,.list li textarea.ng-dirty.ng-invalid {
    border-color: #e33
}

.input.ng-dirty.ng-invalid:focus,.list li input.ng-dirty.ng-invalid:focus,.list li select.ng-dirty.ng-invalid:focus,.list li textarea.ng-dirty.ng-invalid:focus {
    background-color: #fff;
    box-shadow: 0 0 5px #f99
}

.input.ng-dirty.ng-valid:focus,.list li input.ng-dirty.ng-valid:focus,.list li select.ng-dirty.ng-valid:focus,.list li textarea.ng-dirty.ng-valid:focus {
    border-color: #9b8;
    box-shadow: 0 0 5px #9e8
}

.input.shy:not(:focus),.list li input.shy:not(:focus),.list li select.shy:not(:focus),.list li textarea.shy:not(:focus) {
    background: none;
    border-color: rgba(0,0,0,0.1);
    border-radius: 5px;
    box-shadow: none;
    cursor: pointer;
    -moz-appearance: textfield
}

.input.shy:not(:focus)::-webkit-inner-spin-button,.list li input.shy:not(:focus)::-webkit-inner-spin-button,.list li select.shy:not(:focus)::-webkit-inner-spin-button,.list li textarea.shy:not(:focus)::-webkit-inner-spin-button,.input.shy:not(:focus)::-webkit-outer-spin-button,.list li input.shy:not(:focus)::-webkit-outer-spin-button,.list li select.shy:not(:focus)::-webkit-outer-spin-button,.list li textarea.shy:not(:focus)::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin-right: 0 !important
}

.input.shy:not(:focus):hover,.list li input.shy:not(:focus):hover,.list li select.shy:not(:focus):hover,.list li textarea.shy:not(:focus):hover {
    background: rgba(255,255,255,0.3)
}

.input.shy:not(:focus).ng-dirty.ng-invalid,.list li input.shy:not(:focus).ng-dirty.ng-invalid,.list li select.shy:not(:focus).ng-dirty.ng-invalid,.list li textarea.shy:not(:focus).ng-dirty.ng-invalid {
    border-color: #f99
}

.pac-container {
    z-index: 10000
}

.input-error {
    color: #e44;
    margin: 0 0 0 10rem;
    font-size: 1rem;
    font-weight: bold;
    line-height: 1.4
}

.input-error span {
    display: block;
    padding: 5px 0;
    animation: .3s ease 0s 1 shake;
    -webkit-animation: .3s 0s ease 1 shake
}

.input-error a {
    color: inherit;
    text-decoration: underline;
    white-space: nowrap
}

.input-error a:hover {
    color: #e5481f
}

.input-error.end {
    text-align: right
}

select.input,.list li select {
    cursor: default
}

select.input:-moz-focusring,.list li select:-moz-focusring {
    color: transparent;
    text-shadow: 0 0 0 #444
}

select.input option:disabled,.list li select option:disabled {
    color: #ddd
}

select.input option.link,.list li select option.link {
    color: #3366CC;
    font-weight: bold
}

.list {
    list-style: none;
    margin: 0;
    padding: 0
}


@font-face {
    font-family: 'Icons';
    src: url("fonts/icons/icons.woff2") format("woff2"),url("fonts/icons/icons.woff") format("woff"),url("fonts/icons/icons.ttf") format("truetype");
    font-style: normal;
    font-weight: normal
}

.icon {
    display: inline-block;
    font-family: 'Icons';
    font-style: normal;
    font-weight: normal;
    transition: color 0.1s, opacity 0.1s
}


.icon-empty {
    width: 1em
}

.icon-check.icon:before,.icon-check .icon:before {
    content: ""
}

.icon-check.color {
    color: #38AE93
}

.icon-alert.icon:before,.icon-alert .icon:before {
    content: ""
}

.icon-direction-up.icon:before,.icon-direction-up .icon:before {
    content: ""
}

.icon-direction-down.icon:before,.icon-direction-down .icon:before {
    content: ""
}

.icon-menu.icon:before,.icon-menu .icon:before {
    content: ""
}

.icon-resize.icon:before,.icon-resize .icon:before {
    content: ""
}

.icon-minus.icon:before,.icon-minus .icon:before {
    content: ""
}

.icon-plus.icon:before,.icon-plus .icon:before {
    content: ""
}

.icon-edit.icon:before,.icon-edit .icon:before {
    content: ""
}

.icon-caret-down.icon:before,.icon-caret-down .icon:before {
    content: ""
}

.icon-caret-up.icon:before,.icon-caret-up .icon:before {
    content: ""
}

.icon-caret-left.icon:before,.icon-caret-left .icon:before {
    content: ""
}

.icon-caret-right.icon:before,.icon-caret-right .icon:before {
    content: ""
}

.icon-caret-first.icon:before,.icon-caret-first .icon:before {
    content: ""
}

.icon-caret-last.icon:before,.icon-caret-last .icon:before {
    content: ""
}

.icon-x.icon:before,.icon-x .icon:before {
    content: ""
}

.icon-comment.icon:before,.icon-comment .icon:before {
    content: ""
}

.icon-comment.full.icon:before,.icon-comment.full .icon:before {
    content: ""
}

.icon-search.icon:before,.icon-search .icon:before {
    content: ""
}

.icon-sheet.icon:before,.icon-sheet .icon:before {
    content: ""
}

.icon-print-order.icon:before,.icon-print-order .icon:before {
    content: ""
}

.icon-print-control.icon:before,.icon-print-control .icon:before {
    content: ""
}

.icon-print-ticket.icon:before,.icon-print-ticket .icon:before {
    content: ""
}

.icon-mobile.icon:before,.icon-mobile .icon:before {
    content: ""
}

.icon-gear.icon:before,.icon-gear .icon:before {
    content: ""
}

.icon-reload.icon:before,.icon-reload .icon:before {
    content: ""
}

.icon-clock.icon:before,.icon-clock .icon:before {
    content: ""
}

.icon-discount.icon:before,.icon-discount .icon:before {
    content: ""
}

.icon-postage.icon:before,.icon-postage .icon:before {
    content: ""
}

.icon-open-panel.icon:before,.icon-open-panel .icon:before {
    content: ""
}

.icon-close-panel.icon:before,.icon-close-panel .icon:before {
    content: ""
}

.icon-calendar.icon:before,.icon-calendar .icon:before {
    content: ""
}

.icon-filter.icon:before,.icon-filter .icon:before {
    content: ""
}

.icon-star.icon:before,.icon-star .icon:before {
    content: ""
}

.icon-star.full.icon:before,.icon-star.full .icon:before {
    content: ""
}

.icon-sort.icon:before,.icon-sort .icon:before {
    content: ""
}

.icon-price-list.icon:before,.icon-price-list .icon:before {
    content: ""
}

.icon-info.icon:before,.icon-info .icon:before {
    content: ""
}

.icon-info-outlined.icon:before,.icon-info-outlined .icon:before {
    content: ""
}

.icon-location.icon:before,.icon-location .icon:before {
    content: ""
}

.icon-currency.icon:before,.icon-currency .icon:before {
    content: ""
}

.icon-export.icon:before,.icon-export .icon:before {
    content: ""
}

.icon-trash.icon:before,.icon-trash .icon:before {
    content: ""
}

.icon-print.icon:before,.icon-print .icon:before {
    content: ""
}

.icon-pin.icon:before,.icon-pin .icon:before {
    content: ""
}

.icon-message.icon:before,.icon-message .icon:before {
    content: ""
}

.icon-stock.icon:before,.icon-stock .icon:before {
    content: ""
}

.icon-chart-column.icon:before,.icon-chart-column .icon:before {
    content: ""
}

.icon-chart-line.icon:before,.icon-chart-line .icon:before {
    content: ""
}

.icon-show-as-grid.icon:before,.icon-show-as-grid .icon:before {
    content: ""
}

.icon-show-as-list.icon:before,.icon-show-as-list .icon:before {
    content: ""
}

.icon-drawer.icon:before,.icon-drawer .icon:before {
    content: ""
}

.icon-child.icon:before,.icon-child .icon:before {
    content: ""
}

.icon-delivery-pending-accept.icon:before,.icon-delivery-pending-accept .icon:before {
    content: ""
}

.icon-delivery-preparing.icon:before,.icon-delivery-preparing .icon:before {
    content: ""
}

.icon-delivery-sent.icon:before,.icon-delivery-sent .icon:before {
    content: ""
}

.icon-delivery-returned.icon:before,.icon-delivery-returned .icon:before {
    content: ""
}

.icon-print-qr.icon:before,.icon-print-qr .icon:before {
    content: ""
}

.icon-closure-z.icon:before,.icon-closure-z .icon:before {
    content: ""
}

.icon-closure-x.icon:before,.icon-closure-x .icon:before {
    content: ""
}

.icon-view-document.icon:before,.icon-view-document .icon:before {
    content: ""
}

.icon-wpp.icon:before,.icon-wpp .icon:before {
    content: ""
}

.icon-clipboard.icon:before,.icon-clipboard .icon:before {
    content: ""
}

.icon-customer.icon:before,.icon-customer .icon:before {
    content: ""
}

.icon-download.icon:before,.icon-download .icon:before {
    content: ""
}

.icon-end-customer.icon:before,.icon-end-customer .icon:before {
    content: ""
}

.icon-online-menu-phone.icon:before,.icon-online-menu-phone .icon:before {
    content: ""
}

.icon-loading.icon:before,.icon-loading .icon:before {
    content: "";
    display: block;
    position: relative;
    top: 50%;
    left: 50%;
    height: 1.6rem;
    width: 1.6rem;
    border-width: 3px;
    border-style: solid;
    border-color: #000 transparent;
    margin: -0.8rem 0 0 -0.8rem;
    border-radius: 50%;
    box-sizing: border-box;
    animation: 1s linear 0s infinite rotate;
    -webkit-animation: 1s 0s linear infinite rotate
}

.fudo-button {
    display: inline-flex;
    gap: 6px;
    justify-content: center;
    align-items: center;
    height: -moz-fit-content;
   /* height: fit-content;*/
    padding: 7px;
    border-radius: 8px;
    cursor: pointer;
    text-align: center;
/*    font-size: 14px;*/
    font-weight: 600;
    line-height: 16px;
    outline: none
}

.fudo-button svg {
    max-width: 20px;
    height: 20px
}

.fudo-button:focus {
    outline: 2px solid #ff888b
}

.fudo-button:disabled {
    cursor: not-allowed
}

.fudo-button:disabled svg {
    fill: currentColor
}

.fudo-button.loading {
    position: relative;
    pointer-events: none;
    color: transparent
}

.fudo-button.loading svg {
    visibility: hidden
}

.fudo-button.loading:after {
    position: absolute;
    transform: translate(-50%,-50%);
    content: "";
    display: inline-block;
    width: 20px;
    height: 20px;
    border: 3px solid #fff;
    border-top-color: transparent;
    border-radius: 50%;
    animation: spin 1s linear infinite
}

.fudo-button--primary {
    color: #fff;
    background: #d03f00;
    border: 1px solid #d03f00
}

.fudo-button--primary svg {
    fill: #fff
}

.fudo-button--primary.success {
    background: #4f9524;
    border: 1px solid #4f9524
}

.fudo-button--primary.informative {
    background: #3684e6;
    border: 1px solid #3684e6
}

.fudo-button--primary.error {
    background: #d7001b;
    border: 1px solid #d7001b
}

.fudo-button--primary.warning {
    background: #f59e0b;
    border: 1px solid #f59e0b
}

.fudo-button--primary:hover {
    background: #ff5023;
    border-color: #ff5023
}

.fudo-button--primary:hover.success {
    background: #6fd233;
    border-color: #6fd233
}

.fudo-button--primary:hover.informative {
    background: #85abf5;
    border-color: #85abf5
}

.fudo-button--primary:hover.error {
    background: #ff888b;
    border-color: #ff888b
}

.fudo-button--primary:hover.warning {
    background: #fbbf24;
    border-color: #fbbf24
}

.fudo-button--primary:active {
    background: #ae3617;
    border-color: #ae3617
}

.fudo-button--primary:active.success {
    background: #3d741c;
    border-color: #3d741c
}

.fudo-button--primary:active.informative {
    background: #2b6bbb;
    border-color: #2b6bbb
}

.fudo-button--primary:active.error {
    background: #93000f;
    border-color: #93000f
}

.fudo-button--primary:active.warning {
    background: #d97706;
    border-color: #d97706
}

.fudo-button--primary:disabled,.fudo-button--primary:disabled.success,.fudo-button--primary:disabled.informative,.fudo-button--primary:disabled.error,.fudo-button--primary:disabled.warning {
    color: #848484;
    background: #e2e2e2;
    border-color: #e2e2e2
}

.fudo-button--primary.loading:after {
    border: 3px solid #fff;
    border-top-color: transparent
}

.fudo-button--secondary {
    color: #ae3617;
    background: #ffeee9;
    border: 1px solid #ffeee9
}

.fudo-button--secondary svg {
    fill: #ae3617
}

.fudo-button--secondary.success {
    color: #3d741c;
    background: #d2f1c0;
    border: 1px solid #d2f1c0
}

.fudo-button--secondary.success svg {
    fill: #3d741c
}

.fudo-button--secondary.informative {
    color: #113461;
    background: #d9e2fc;
    border: 1px solid #d9e2fc
}

.fudo-button--secondary.informative svg {
    fill: #113461
}

.fudo-button--secondary.error {
    color: #7d000b;
    background: #ffd9da;
    border: 1px solid #ffd9da
}

.fudo-button--secondary.error svg {
    fill: #7d000b
}

.fudo-button--secondary.warning {
    color: #b45309;
    background: #fef3c7;
    border: 1px solid #fef3c7
}

.fudo-button--secondary.warning svg {
    fill: #b45309
}

.fudo-button--secondary:hover {
    background: #ffc9bb;
    border-color: #ffc9bb
}

.fudo-button--secondary:hover.success {
    background: #f1fbeb;
    border-color: #f1fbeb
}

.fudo-button--secondary:hover.informative {
    background: #ecf1fd;
    border-color: #ecf1fd
}

.fudo-button--secondary:hover.error {
    background: #ffecec;
    border-color: #ffecec
}

.fudo-button--secondary:hover.warning {
    background: #ffefcc;
    border-color: #ffefcc
}

.fudo-button--secondary:active {
    background: #ffaf9a;
    border-color: #ffaf9a
}

.fudo-button--secondary:active.success {
    background: #9fe176;
    border-color: #9fe176
}

.fudo-button--secondary:active.informative {
    background: #b1c6f8;
    border-color: #b1c6f8
}

.fudo-button--secondary:active.error {
    background: #ffb3b5;
    border-color: #ffb3b5
}

.fudo-button--secondary:active.warning {
    background: #fde68a;
    border-color: #fde68a
}

.fudo-button--secondary:disabled,.fudo-button--secondary:disabled.success,.fudo-button--secondary:disabled.informative,.fudo-button--secondary:disabled.error,.fudo-button--secondary:disabled.warning {
    color: #ababab;
    background: #f1f1f1;
    border-color: #f1f1f1
}

.fudo-button--secondary.loading {
    color: transparent
}

.fudo-button--secondary.loading:after {
    border: 3px solid #ae3617;
    border-top-color: transparent
}

.fudo-button--secondary.loading.success:after {
    border: 3px solid #2f5815;
    border-top-color: transparent
}

.fudo-button--secondary.loading.informative:after {
    border: 3px solid #113461;
    border-top-color: transparent
}

.fudo-button--secondary.loading.error:after {
    border: 3px solid #7d000b;
    border-top-color: transparent
}

.fudo-button--secondary.loading.warning:after {
    border: 3px solid #b45309;
    border-top-color: transparent
}

.fudo-button--tertiary {
    color: #1d1d5c;
    background: #fff;
    border: 1px solid #1d1d5c
}

.fudo-button--tertiary svg {
    fill: #1d1d5c
}

.fudo-button--tertiary.success,.fudo-button--tertiary.informative,.fudo-button--tertiary.error,.fudo-button--tertiary.warning {
    text-decoration: underline;
    border: none
}

.fudo-button--tertiary.success {
    color: #2f5815
}

.fudo-button--tertiary.success svg {
    fill: #2f5815
}

.fudo-button--tertiary.informative {
    color: #113461
}

.fudo-button--tertiary.informative svg {
    fill: #113461
}

.fudo-button--tertiary.error {
    color: #7d000b
}

.fudo-button--tertiary.error svg {
    fill: #7d000b
}

.fudo-button--tertiary.warning {
    color: #b45309
}

.fudo-button--tertiary.warning svg {
    fill: #b45309
}

.fudo-button--tertiary:hover {
    background: #f0f0fa
}

.fudo-button--tertiary:hover.success {
    background: #fff;
    color: #4f9524
}

.fudo-button--tertiary:hover.informative {
    background: #fff;
    color: #2b6bbb
}

.fudo-button--tertiary:hover.error {
    background: #fff;
    color: #d7001b
}

.fudo-button--tertiary:hover.warning {
    background: #fff;
    color: #fbbf24
}

.fudo-button--tertiary:active {
    background: #e1e1f5
}

.fudo-button--tertiary:active.success {
    background: #f1fbeb
}

.fudo-button--tertiary:active.informative {
    background: #ecf1fd
}

.fudo-button--tertiary:active.error {
    background: #ffecec
}

.fudo-button--tertiary:active.warning {
    background: #ffefcc
}

.fudo-button--tertiary:disabled,.fudo-button--tertiary:disabled.success,.fudo-button--tertiary:disabled.informative,.fudo-button--tertiary:disabled.error,.fudo-button--tertiary:disabled.warning {
    border: 1px solid #ababab;
    color: #848484
}

.fudo-button--tertiary.loading {
    color: transparent
}

.fudo-button--tertiary.loading:after {
    border: 3px solid #1d1d5c;
    border-top-color: transparent
}

.fudo-button--tertiary.loading.success:after {
    border: 3px solid #2f5815;
    border-top-color: transparent
}

.fudo-button--tertiary.loading.informative:after {
    border: 3px solid #113461;
    border-top-color: transparent
}

.fudo-button--tertiary.loading.error:after {
    border: 3px solid #7d000b;
    border-top-color: transparent
}

.fudo-button--tertiary.loading.warning:after {
    border: 3px solid #b45309;
    border-top-color: transparent
}

.fudo-button--text {
    color: #1d1d5c;
    background: transparent;
    border: none
}

.fudo-button--text:hover {
    color: #3938a0
}

.fudo-button--text:active {
    color: #3938a0;
    border: none
}

.fudo-button--text:focus {
    outline: 2px solid #3938a0;
    outline-offset: 2px
}

.fudo-button--text:disabled {
    color: #848484
}

.fudo-button--transparent {
    background: transparent;
    border-color: transparent
}

.fudo-button--transparent svg {
    fill: #1d1d5c
}

.fudo-button--transparent:hover,.fudo-button--transparent:active {
    background: transparent
}

.fudo-button--transparent:focus {
    box-shadow: none
}

.fudo-button--full-width {
    width: 100%
}

@media (max-width: 1024px) {
    .fudo-button {
        padding:11px
    }
}

.fudo-checkbox {
    padding-top: 4px;
    padding-bottom: 4px
}

.fudo-checkbox input {
    grid-area: input;
    cursor: pointer;
    box-sizing: border-box;
    width: 24px;
    height: 24px;
    padding: 0;
    border-radius: 6px;
    border: 1.5px solid #6a6a6a;
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    background-color: transparent;
    outline: none
}

.fudo-checkbox input:focus {
    outline: 2px solid #7b7bd1;
    border: 0px
}

.fudo-checkbox input:checked {
    background-image: url("data:image/svg+xml,%3Csvg fill='none' xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Cpath d='M12.702 20.682L24.083 9.206c.269-.27.588-.406.957-.406.37 0 .689.135.957.406.269.271.403.593.403.965s-.134.694-.403.965L13.642 23.594c-.269.27-.582.406-.94.406s-.672-.135-.94-.406L5.987 17.77a1.266 1.266 0 01-.386-.965c.01-.372.15-.694.42-.965.268-.27.587-.406.956-.406.37 0 .688.136.957.406l4.768 4.841z' fill='white' /%3E%3C/svg%3E");
    background-color: #d03f00;
    background-size: cover;
    border: 1px solid transparent;
    background-position: center;
    background-repeat: no-repeat
}

.fudo-checkbox input:disabled {
    opacity: .5;
    background-color: #f1f1f1
}

.fudo-checkbox input.error {
    border-color: #d7001b
}

.fudo-checkbox label {
    width: 136px;
    display: inline-block;
    font-weight: 600;
    cursor: pointer
}

.fudo-checkbox--align-left {
    gap: 22px;
    width: 100%
}

.fudo-checkbox--align-left label {
    flex-shrink: 0;
    width: 100%;
    min-width: 100%
}

.fudo-checkbox--align-left input:before {
    transform: translateY(-50%)
}

.fudo-dialog {
    position: absolute;
    z-index: 2;
    top: 0%;
    left: 0%;
    width: 100%;
    height: 100%;
    display: none;
    background-color: rgba(0,0,0,.5);
    animation: fadeIn .5s
}

.fudo-dialog--open {
    display: block
}

.fudo-search-bar {
    display: flex;
    flex-direction: column;
    gap: 4px;
    width: 220px
}

.fudo-search-bar.disabled {
    opacity: .5;
    pointer-events: none
}

.fudo-search-bar__input-container {
    position: relative;
    padding: 1.5px
}

.fudo-search-bar svg {
    position: absolute;
    height: 20px;
    top: 12px;
    right: 12px;
    cursor: pointer
}

.fudo-search-bar svg:hover {
    fill: #3938a0
}

.fudo-search-bar input {
    background-repeat: no-repeat;
    width: 100%;
    background-position: left 10px center;
    border: 1px solid #c6c6c6;
    background-color: #f8f8f8;
    border-radius: 8px;
    padding: 8px 40px 8px 38px;
    outline: none;
    background-image: url('data:image/svg+xml,<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10 15.625C9.81944 15.625 9.67028 15.5661 9.5525 15.4483C9.43417 15.33 9.375 15.1806 9.375 15V10.625H5C4.81944 10.625 4.67028 10.5658 4.5525 10.4475C4.43417 10.3297 4.375 10.1806 4.375 10C4.375 9.81944 4.43417 9.67 4.5525 9.55167C4.67028 9.43389 4.81944 9.375 5 9.375H9.375V5C9.375 4.81944 9.43417 4.67028 9.5525 4.5525C9.67028 4.43417 9.81944 4.375 10 4.375C10.1806 4.375 10.33 4.43417 10.4483 4.5525C10.5661 4.67028 10.625 4.81944 10.625 5V9.375H15C15.1806 9.375 15.33 9.43389 15.4483 9.55167C15.5661 9.67 15.625 9.81944 15.625 10C15.625 10.1806 15.5661 10.3297 15.4483 10.4475C15.33 10.5658 15.1806 10.625 15 10.625H10.625V15C10.625 15.1806 10.5661 15.33 10.4483 15.4483C10.33 15.5661 10.1806 15.625 10 15.625Z" fill="black"></path></svg>');
    min-height: 36px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis
}

.fudo-search-bar input::-moz-placeholder {
    color: #6a6a6a
}

.fudo-search-bar input::placeholder {
    color: #6a6a6a
}

.fudo-search-bar input:active,.fudo-search-bar input:hover {
    background-image: url('data:image/svg+xml,<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10 15.625C9.81944 15.625 9.67028 15.5661 9.5525 15.4483C9.43417 15.33 9.375 15.1806 9.375 15V10.625H5C4.81944 10.625 4.67028 10.5658 4.5525 10.4475C4.43417 10.3297 4.375 10.1806 4.375 10C4.375 9.81944 4.43417 9.67 4.5525 9.55167C4.67028 9.43389 4.81944 9.375 5 9.375H9.375V5C9.375 4.81944 9.43417 4.67028 9.5525 4.5525C9.67028 4.43417 9.81944 4.375 10 4.375C10.1806 4.375 10.33 4.43417 10.4483 4.5525C10.5661 4.67028 10.625 4.81944 10.625 5V9.375H15C15.1806 9.375 15.33 9.43389 15.4483 9.55167C15.5661 9.67 15.625 9.81944 15.625 10C15.625 10.1806 15.5661 10.3297 15.4483 10.4475C15.33 10.5658 15.1806 10.625 15 10.625H10.625V15C10.625 15.1806 10.5661 15.33 10.4483 15.4483C10.33 15.5661 10.1806 15.625 10 15.625Z" fill="black"></path></svg>')
}

.fudo-search-bar input:active::-moz-placeholder,.fudo-search-bar input:hover::-moz-placeholder {
    color: #3b3b3b
}

.fudo-search-bar input:active::placeholder,.fudo-search-bar input:hover::placeholder {
    color: #3b3b3b
}

.fudo-search-bar input:focus {
    border: 1px solid transparent;
    outline: 1.5px solid #3938a0
}

.fudo-search-bar input:active {
    border: 1px solid transparent;
    outline: 2px solid #7b7bd1
}

.fudo-search-bar label {
    font-weight: 600;
    line-height: 16px;
    font-size: 12px
}

@media (max-width: 1024px) {
    .fudo-search-bar {
        width:100%
    }

    .fudo-search-bar input {
        min-height: 40px
    }
}

.fudo-sidebar {
    display: grid;
    grid-template-rows: auto 1fr auto;
    height: 100%;
    border: 1px solid #e5e5e5;
    border-radius: 8px;
    overflow: hidden
}

.fudo-sidebar__header {
    padding: 16px;
    overflow: hidden;
    height: 36px;
    display: flex;
    align-items: center;
    gap: 8px;
    overflow-x: hidden;
    background: #fde68a;
    box-shadow: 0 4px 4px rgba(0,0,0,.05);
    color: #3b3b3b
}

.fudo-sidebar__header h2 {
    font-size: 16px;
    font-weight: 600;
    line-height: 24px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis
}

.fudo-sidebar__header svg {
    height: 24px
}

.fudo-sidebar__content {
    padding: 16px;
    overflow-y: auto
}

.fudo-sidebar__content p {
    padding: .5rem 0
}

.fudo-sidebar__footer {
    padding: 16px;
    display: flex;
    flex: 1 1 0;
    justify-content: end;
    gap: 10px;
    border-radius: 0 0 8px 8px;
    background: #fff;
    box-shadow: 0 -4px 4px rgba(0,0,0,.05)
}

.fudo-list-item {
    padding: 10px 16px 10px 0;
    line-height: 20px
}

.fudo-list-item.horizontal {
    margin-bottom: 12px;
    height: 32px;
    padding: 0
}

.fudo-dropdown {
    width: 100%;
    font-size: 14px;
    display: grid;
    grid-template-columns: 136px 1fr;
    grid-template-areas: "label select" ". information-message";
    -moz-column-gap: 16px;
    column-gap: 16px;
    padding-top: 4px;
    padding-bottom: 4px;
    align-items: center
}

.fudo-dropdown--options {
    overflow-x: hidden;
    pointer-events: auto;
    display: none;
    width: 100%;
    max-height: 350px;
    min-width: 244px;
    box-sizing: border-box;
    position: absolute;
    padding: 12px;
    outline: none;
    border-radius: 8px;
    background: #fff;
    box-shadow: 0 4px 10px -2px rgba(10,10,10,.1),0 2px 5px -2px rgba(10,10,10,.05);
    margin: 0;
    z-index: 5
}

.fudo-dropdown--options:not(.small):not(.medium) {
    max-width: none
}

.fudo-dropdown--options ul {
    list-style: none;
    overflow-x: hidden;
    overflow-y: auto;
    padding-right: 6px;
    margin-right: -6px
}

.fudo-dropdown--options ul li {
    padding: 8px;
    border-radius: 4px;
    margin-bottom: 2px;
    cursor: pointer;
    color: #3b3b3b;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    position: relative;
    transition: all .2s ease-in-out;
    min-height: 36px
}

.fudo-dropdown--options ul li:hover,.fudo-dropdown--options ul li:focus,.fudo-dropdown--options ul li:active,.fudo-dropdown--options ul li.highlighted {
    background: #f1f1f1;
    white-space: normal;
    overflow: visible;
    word-wrap: break-word;
    z-index: 1
}

.fudo-dropdown--options ul li.selected {
    background-color: #e2e2e2
}

.fudo-dropdown--options ul li.highlighted {
    background-color: #f1f1f1
}

.fudo-dropdown--options ul li:hover {
    background: #f1f1f1
}

.fudo-dropdown--options ul li:active {
    background-color: #e2e2e2
}

.fudo-dropdown--options.small {
    max-width: 181px;
    min-width: unset
}

.fudo-dropdown--options.medium {
    max-width: 330px;
    min-width: unset
}

.fudo-dropdown--options.show {
    display: flex;
    flex-direction: column;
    animation: fadeIn .4s
}

.fudo-dropdown--options.bottom-button__active {
    padding-bottom: 0
}

.fudo-dropdown--options .no-results {
    display: block;
    text-align: center;
    padding-top: 20px;
    color: #6a6a6a
}

.fudo-dropdown--options::-webkit-scrollbar {
    width: 4px
}

.fudo-dropdown--options::-webkit-scrollbar-thumb {
    background-color: #c6c6c6;
    border-radius: 99px
}

.fudo-dropdown--options::-webkit-scrollbar-thumb:hover {
    background-color: #848484
}

.fudo-dropdown--options::-webkit-scrollbar-track {
    background-color: #f1f1f1;
    border-radius: 99px
}

.fudo-dropdown:has(.information-message) {
    row-gap: 4px
}

.fudo-dropdown--disabled {
    opacity: .6;
    pointer-events: none
}

.fudo-dropdown--vertical {
    grid-template-columns: 1fr;
    grid-template-areas: "label" "select";
    row-gap: 4px
}

.fudo-dropdown--vertical--withError {
    grid-template-areas: "label" "select" "information-message"
}

.fudo-dropdown__close {
    height: 16px;
    width: 16px;
    min-width: 16px;
    min-height: 16px;
    max-width: -moz-fit-content;
    max-width: fit-content;
    display: flex;
    justify-content: flex-end
}

.fudo-dropdown__search {
    background: #fff;
    border: none;
    outline: none;
    cursor: pointer;
    width: 100%
}

.fudo-dropdown__search::-moz-placeholder {
    color: #474747;
    text-overflow: ellipsis;
    overflow: hidden;
    white-space: nowrap
}

.fudo-dropdown__search::placeholder {
    color: #474747;
    text-overflow: ellipsis;
    overflow: hidden;
    white-space: nowrap
}

.fudo-dropdown__select {
    grid-area: select;
    position: relative;
    grid-template-columns: 1fr auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #fff;
    box-shadow: none;
    border: 1px solid #c6c6c6;
    color: #474747;
    padding: 8px;
    width: 100%;
    outline: none;
    border-radius: 8px;
    margin: 0;
    cursor: pointer;
    -webkit-user-select: none;
    -moz-user-select: none;
    user-select: none;
  /*  height: 36px*/
}

.fudo-dropdown__select:not(:has(.fudo-dropdown__close)):after {
    content: "";
    width: 0;
    height: 0;
    border: .3em solid transparent;
    border-top: .3em solid #6a6a6a;
    margin-left: 8px;
    translate: 0 25%;
    flex-shrink: 0
}

.fudo-dropdown__select span {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    width: 100%;
    padding-right: 16px
}

.fudo-dropdown__select input.fudo-dropdown__search {
    width: 100%;
    padding-right: 16px
}

.fudo-dropdown__select.error {
    border-color: #d7001b;
    box-shadow: inset 0 0 0 1px #d7001b
}

.fudo-dropdown__select:focus,.fudo-dropdown__select:focus-within {
    border-color: #7b7bd1;
    box-shadow: inset 0 0 0 1px #7b7bd1
}

.fudo-dropdown__select:active {
    border-color: #7b7bd1;
    box-shadow: 0 0 0 1px #fff,0 0 0 2px #3938a0,inset 0 0 0 1px #7b7bd1
}

.fudo-dropdown__select::-moz-placeholder {
    color: #848484
}

.fudo-dropdown__select::placeholder {
    color: #848484
}

.fudo-dropdown__bottom-button {
    width: 100%;
    height: -moz-fit-content;
    height: fit-content;
    border-top: 1px solid #f1f1f1;
    position: sticky;
    bottom: 0;
    text-align: center;
    padding: 4px
}

.fudo-dropdown label {
    line-height: 20px;
    grid-area: label;
    font-weight: 600
}

.fudo-dropdown .required:after {
    content: "*";
    color: #d7001b;
    margin-left: 6px
}

.fudo-dropdown--reduced {
    grid-template-columns: 1fr;
    grid-template-areas: "select" "information-message";
    position: relative;
    min-width: 150px;
    margin-top: 4px
}

.fudo-dropdown--reduced .fudo-dropdown__select {
    position: relative;
    padding-top: 12px;
    border-radius: 4px;
    padding-left: 12px
}

.fudo-dropdown--reduced .fudo-dropdown__select:not(:has(.fudo-dropdown__close)):after {
    position: absolute;
    right: 12px
}

.fudo-dropdown--reduced label {
    position: absolute;
    left: 8px;
    top: -4px;
    padding-left: 6px;
    padding-right: 4px;
    font-size: 12px;
    color: #474747;
    background-color: #fff;
    pointer-events: none;
    z-index: 1
}

.fudo-dropdown--reduced--withError label {
    color: #d7001b
}

.fudo-dropdown--reduced .fudo-dropdown__select:focus-within~label {
    color: #3938a0
}

.fudo-dropdown--small .fudo-dropdown__select {
    max-width: 181px;
    width: 100%
}

.fudo-dropdown--medium .fudo-dropdown__select {
    min-width: 244px;
    max-width: 244px
}

@media (max-width: 768px) {
    .fudo-dropdown {
        grid-template-columns:1fr;
        grid-template-areas: "label" "select" "information-message";
        row-gap: 4px
    }
}

.toast {
    position: fixed;
    width: 100%;
    left: 0;
    bottom: 0;
    z-index: 100;
    text-align: center;
    overflow: hidden;
    display: flex;
    justify-content: center;
  background: none;  /* Eliminar el color de fondo */
  box-shadow: none;  /* Eliminar la sombra */
  border: none;  /* Eliminar el borde */
}

.toast.hidden {
    pointer-events: none
}

.toast.hidden .toast-content {
    -webkit-transform: translate(0, 8rem);
    transform: translate(0, 8rem);
    transition: transform 1s cubic-bezier(0.5, 0, 1, 0)
}

/*.toast.long .toast-content {
    max-width: 650px
}*/

.toast .toast-content {
    display: flex;
    justify-content: space-between;
    max-width: 500px;
    background: rgba(60,60,60,0.9);
    padding: 5px 16px;
    margin: 1rem 0 3rem;
    border-radius: 8px;
    box-sizing: border-box;
    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
    transition: transform 1s cubic-bezier(0, 1, 0, 1)
}

.toast .toast-content.success {
    background: rgba(118,201,172,0.9)
}

.toast .toast-content.success .toast-text {
    color: #222
}
.toast .toast-content.success .btn-closee {

     color: #222!important;
}
.toast .toast-content.error {
    background: rgba(226,82,65,0.9)
}

.toast .toast-content.error .toast-text {
    color: #fff;
  /*  font-weight: bold*/
}

.toast .toast-content .toast-text {
    display: inline-block;
    color: #fff;
    line-height: 3rem;
    text-overflow: ellipsis;
    white-space: nowrap;
    overflow: hidden;
    margin: 0
}

.toast .toast-content .toast-actions {
    display: flex;
    align-items: center
}

.toast .toast-content .toast-actions .link {
    margin-left: 30px;
    margin-right: 10px;
    text-decoration: underline;
    cursor: pointer;
    font-weight: bold
}
.btn-closee {

     color: #fff;

}
.toast .toast-content .toast-actions .btn-closee {
    cursor: pointer;
    font-size: 16px;
    margin-left: 5px;
     color: #fff;
}
.table-grid.layout-editing {
    background-image: url(https://app-v2.fu.do/images/table-grid-bg-8df5b41426.png);
    box-shadow: 0 0 0 0.02em #ccc inset, 0 0 0 1px #ccc inset;
    transition: 0.2s
}
@keyframes blink {
    0% {
        opacity: 1
    }

    50% {
        opacity: 0
    }

    100% {
        opacity: 1
    }
}
.table-placeholder.table-round .table .table-ready-items-container {
    justify-content: center
}
.table-placeholder .table .table-ready-items-container {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    animation: blink 1s linear infinite
}

.table-placeholder .table .table-ready-items-container .table-ready-items {
    margin: 3px 4px;
    width: 5px;
    height: 5px;
    border-radius: 20px;
    background: #fff
}

  </style>
</head>
<body>
<div class="wrapper">
  <div class="mb-3 d-flex gap-3">
  <select class="fudo-dropdown__select w-auto" id="categoriaSelect">
    <option value="">-- Categoría --</option>
    <?php foreach ($categorias as $cat): ?>
      <option value="<?= $cat['cme_codigo'] ?>"><?= $cat['cme_nombre'] ?></option>
    <?php endforeach; ?>
  </select>

  
  <div class="fudo-search-bar "><div class="fudo-search-bar__input-container w-auto"><input id="nombreMesaInput" type="text" placeholder="N° Mesa"  maxlength="4" placeholder="N° Mesa" autocomplete="off" ></div></div>


  <label style="display:none"><input type="checkbox" id="estadoActivo" checked > Activa</label>
  <button class="fudo-button fudo-button--primary" onclick="crearMesa()">+ Nueva Mesa</button>
</div>

  <ul class="nav nav-tabs" id="tabCategorias" role="tablist">
    <?php foreach ($categorias as $i => $cat): ?>
      <li class="nav-item" role="presentation">
        <button class="nav-link <?= $i == 0 ? 'active' : '' ?>" id="tab-<?= $cat['cme_codigo'] ?>"
                data-bs-toggle="tab" data-bs-target="#cat-<?= $cat['cme_codigo'] ?>"
                type="button" role="tab" onclick="document.getElementById('categoriaSelect').value = '<?= $cat['cme_codigo'] ?>';">
          <?= $cat['cme_nombre'] ?>
        </button>
      </li>
    <?php endforeach; ?>
  </ul>

  <div class="tab-content " id="tabContentCategorias">
<?php foreach ($categorias as $i => $cat): ?>
  <div class="tab-pane fade <?= $i == 0 ? 'show active' : '' ?>" id="cat-<?= $cat['cme_codigo'] ?>" role="tabpanel">
    <div class="table-grid-wrapper" id="container-<?= $cat['cme_codigo'] ?>">
      <?php
      $resultado = mysql_query("SELECT * FROM mesa WHERE cme_codigo = {$cat['cme_codigo']}", $conexion_restaurant);
      while ($row = mysql_fetch_assoc($resultado)) {
        $clase = ($row['mes_diseno'] == 0) ? 'table-placeholder table-round' : 'table-placeholder';
        if ($row['mes_estado'] != 1) $clase .= ' inactive';
        
        // Mostrar el div solo si mes_estado es diferente de 1
        echo '<div class="' . $clase . '" data-id="' . $row['mes_codigo'] . '" onclick="seleccionarMesa(this)">
                <div class="table">
                  ';
        
        // Mostrar el bloque solo si mes_estado es diferente de 1
        if ($row['mes_estado'] != 1) {
          echo '<div class="table-ready-items-container ng-scope">
                  <div class="table-ready-items"></div>
                </div>';
        }

        echo '  <span class="nombre-mesa">' . $row['mes_numero'] . '</span>
                <input class="form-control form-control-sm editar-nombre d-none" maxlength="4" >
              </div>
              <div class="table-modifiers">
                <button class="button-icon table-modifier-shape" onclick="cambiarForma(event, this)" title="Cambiar diseño"><span></span></button>
                <button class="button-icon" onclick="confirmarEliminarMesa(event, this)" title="Eliminar"><span class="icon icon-trash"></span></button>
                <button class="button-icon" onclick="editarNombreMesa(event, this)" title="Editar"><span class="icon icon-edit"></span></button>
              </div>
            </div>';
      }
      ?>
    </div>
  </div>
<?php endforeach; ?>

  </div>
</div>

<!-- Modal de confirmación -->
<div class="modal fade" id="modalEliminarMesa" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Confirmar eliminación</h5></div>
      <div class="modal-body">¿Deseas eliminar esta mesa?</div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button class="btn btn-danger" id="btnEliminarConfirmado">Eliminar</button>
      </div>
    </div>
  </div>
</div>
<!-- Modal de alerta para errores o mensajes -->
<div class="modal fade" id="alertaModal" tabindex="-1" aria-labelledby="alertaModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="alertaModalLabel">Alerta</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body" id="alertaModalMensaje">
        <!-- Aquí se pondrá el mensaje de alerta -->
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
<!-- Modal de Mensaje -->
<div class="modal fade" id="modalMensaje" tabindex="-1" aria-labelledby="modalMensajeLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalMensajeLabel">Mensaje</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p id="mensajeModal">Aquí se mostrará el mensaje.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
<!-- Contenedor de Toasts -->
<!-- Contenedor de Toasts -->
<div id="toastContainer"></div>


<script>
  let contadorMesas = <?= mysql_num_rows(mysql_query("SELECT * FROM mesa", $conexion_restaurant)) ?>;
  let mesaAEliminar = null;

  document.getElementById("categoriaSelect").addEventListener("change", function () {
    const cme_codigo = this.value;
    if (!cme_codigo) return;
    const tabTrigger = document.querySelector(`#tabCategorias button[data-bs-target="#cat-${cme_codigo}"]`);
    if (tabTrigger) {
      const tab = new bootstrap.Tab(tabTrigger);
      tab.show();
    }
  });

function mostrarToast(mensaje, tipo) {
  // Verificar que el contenedor del toast exista
  const toastContainer = document.getElementById('toastContainer');
  if (!toastContainer) {
    console.error('Contenedor de toast no encontrado');
    return;
  }

  // Crear el elemento del Toast
  const toast = document.createElement('div');
  toast.classList.add('toast');
  
  // Crear el contenido del Toast
  toast.innerHTML = `
    <div class='toast-content ${tipo}'>
      <p class="toast-text ng-binding ">${mensaje}</p>
      <div class='toast-actions'>
        <span class='btn-closee icon icon-x' onclick="cerrarToast(this)"></span>
      </div>

      
  `;

  // Añadir el Toast al contenedor
  toastContainer.appendChild(toast);

  // Asegurarse de que el toast se muestre
  setTimeout(() => {
    toast.classList.add('show');
  }, 10); // Agregar con un pequeño retraso

  // Hacer desaparecer el Toast después de 5 segundos
  setTimeout(() => {
    toast.classList.add('hidden');
    // Eliminar el toast del contenedor después de que se haya escondido
    setTimeout(() => {
      toastContainer.removeChild(toast);
    }, 1000); // Esperar 1 segundo antes de eliminarlo completamente
  }, 5000); // El toast desaparece después de 5 segundos
}

function cerrarToast(btn) {
  const toast = btn.closest('.toast');
  toast.classList.add('hidden');
  setTimeout(() => {
    toast.remove();
  }, 1000); // Esperar 1 segundo antes de eliminarlo completamente
}

function crearMesa() {
  const cme_codigo = document.getElementById("categoriaSelect").value;
  const estado = document.getElementById("estadoActivo").checked ? 1 : 0;
  const nombreMesa = document.getElementById("nombreMesaInput").value.trim();

  if (!cme_codigo) {
    mostrarToast("Selecciona una categoría", "error");
    return;
  }
  if (!nombreMesa || nombreMesa.length > 4) {
    mostrarToast("Ingresa un número de mesa válido (máx 4 caracteres)", "error");
    return;
  }

  // Validar si el nombre de la mesa ya existe
  const xhrVerificar = new XMLHttpRequest();
  xhrVerificar.open("POST", "verificar-nombre-mesa.php", true);
  xhrVerificar.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
  xhrVerificar.onload = function () {
    if (xhrVerificar.status === 200) {
      const response = xhrVerificar.responseText.trim();
      
      if (response === "DUPLICADO") {
        mostrarToast("Este número de mesa ya está registrado.", "error");
        return;
      }

      // Si el nombre no está duplicado, procedemos a registrar la mesa
      const xhrRegistrar = new XMLHttpRequest();
      xhrRegistrar.open("POST", "registrar-mesa.php", true);
      xhrRegistrar.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

      xhrRegistrar.onload = function () {
        const idReal = xhrRegistrar.responseText.trim();

        if (!idReal || isNaN(idReal)) {
          mostrarToast("Error al registrar mesa", "error");
          return;
        }

        const contenedor = document.getElementById("container-" + cme_codigo);
        const div = document.createElement("div");
        div.className = 'table-placeholder';
        div.setAttribute("data-id", idReal);
        div.setAttribute("onclick", "seleccionarMesa(this)");
        div.innerHTML = `
          <div class="table">
            <span class="nombre-mesa">${nombreMesa}</span>
            <input class="form-control form-control-sm editar-nombre d-none" maxlength="4" >
          </div>
          <div class="table-modifiers">
            <button class="button-icon table-modifier-shape" onclick="cambiarForma(event, this)" title="Cambiar diseño"><span></span></button>
            <button class="button-icon " onclick="confirmarEliminarMesa(event, this)" title="Eliminar"><span class="icon icon-trash"></span></button>
            <button class="button-icon " onclick="editarNombreMesa(event, this)" title="Editar"><span class="icon icon-edit"></span></button>
          </div>`;
        contenedor.appendChild(div);
 // Limpiar el campo de texto del nombre de la mesa
        document.getElementById("nombreMesaInput").value = "";
        // Mostrar mensaje de éxito con Toast
        mostrarToast("Mesa creada con éxito", "success");
      };

      xhrRegistrar.send("mes_numero=" + encodeURIComponent(nombreMesa) +
                        "&mes_personas=4" +
                        "&mes_estado=" + estado +
                        "&mes_diseno=1" +
                        "&cme_codigo=" + cme_codigo);
    }
  };

  xhrVerificar.send("nombreMesa=" + encodeURIComponent(nombreMesa));
}




  function cambiarForma(e, btn) {
    e.stopPropagation();
    const mesa = btn.closest('.table-placeholder');
    const id = mesa.getAttribute('data-id');
    const esRedonda = mesa.classList.toggle('table-round');
    const nuevoValor = esRedonda ? 0 : 1;
    fetch("actualizar-diseno-mesa.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: `id=${id}&diseno=${nuevoValor}`
    });
  }

  function confirmarEliminarMesa(e, btn) {
    e.stopPropagation();
    mesaAEliminar = btn.closest('.table-placeholder');
    new bootstrap.Modal(document.getElementById('modalEliminarMesa')).show();
}

document.getElementById("btnEliminarConfirmado").onclick = function () {
    const id = mesaAEliminar.getAttribute("data-id");
    if (mesaAEliminar.classList.contains("inactive")) {
        // En lugar de un alert, mostramos un modal con el mensaje
        mostrarAlertaModal("La mesa no puede ser eliminada por que tiene una venta en curso.");
                   // En lugar de un alert, mostramos un toast con el mensaje de error
    //  mostrarToast("Error: No se pudo eliminar.", "error");
        return;
    }

    fetch("eliminar-mesa.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "id=" + id
    }).then(res => res.text()).then(data => {
        if (data.trim() === "OK") {
            mesaAEliminar.classList.add("fade-out");
            setTimeout(() => mesaAEliminar.remove(), 300);
                // Mostrar toast de éxito
      mostrarToast("Mesa eliminada correctamente.", "success");
            bootstrap.Modal.getInstance(document.getElementById('modalEliminarMesa')).hide();
        } else {
              // En lugar de un alert, mostramos un toast con el mensaje de error
      mostrarToast("Error: No se pudo eliminar.", "error");
        }
    });
};

// Función para mostrar el modal con el mensaje de alerta
function mostrarAlertaModal(mensaje) {
    // Cambiar el contenido del modal y mostrarlo
    document.getElementById('alertaModalMensaje').textContent = mensaje;
    const alertaModal = new bootstrap.Modal(document.getElementById('alertaModal'));
    alertaModal.show();
}

  function seleccionarMesa(elem) {
    console.log("Mesa seleccionada:", elem.getAttribute("data-id"));
  }

  function editarNombreMesa(e, boton) {
  e.stopPropagation();
  const mesa = boton.closest('.table-placeholder');
  const nombreSpan = mesa.querySelector('.nombre-mesa');
  const input = mesa.querySelector('.editar-nombre');

  input.value = nombreSpan.textContent.trim();
  nombreSpan.classList.add('d-none');
  input.classList.remove('d-none');
  input.focus();

  input.addEventListener('keydown', function (ev) {
    if (ev.key === 'Enter') {
      guardarNombreMesa(mesa, input.value.trim());
    } else if (ev.key === 'Escape') {
      cancelarEdicionNombre(mesa);
    }
  });

  input.addEventListener('blur', () => {
  const nuevoNombre = input.value.trim();
  if (nuevoNombre !== mesa.querySelector('.nombre-mesa').textContent.trim()) {
    guardarNombreMesa(mesa, nuevoNombre);
  } else {
    cancelarEdicionNombre(mesa);
  }
});
}

function mostrarAlertaModal(mensaje) {
  const modalElement = document.getElementById('modalMensaje');
  const modal = new bootstrap.Modal(modalElement);
  document.getElementById('mensajeModal').textContent = mensaje;

  // Muestra el modal
  modal.show();

  // Al cerrar el modal, aseguramos que el backdrop también se elimine correctamente
  modalElement.addEventListener('hidden.bs.modal', function () {
    // Esto asegura que el backdrop desaparezca después de cerrar el modal
    document.body.classList.remove('modal-open');
    document.querySelector('.modal-backdrop').remove();
  });
}

function guardarNombreMesa(mesa, nuevoNombre) {
  const id = mesa.getAttribute('data-id');
  if (!nuevoNombre || nuevoNombre.length > 4) {
    mostrarAlertaModal("Nombre inválido (máx 4 caracteres)");
    return;
  }

  fetch("editar-nombre-mesa.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: "id=" + encodeURIComponent(id) + "&nombre=" + encodeURIComponent(nuevoNombre)
  }).then(res => res.text()).then(resp => {
    if (resp.trim() === "OK") {
      mesa.querySelector('.nombre-mesa').textContent = nuevoNombre;
      mostrarAlertaModal("Nombre de mesa actualizado exitosamente.");
    } else {
      mostrarAlertaModal("Error al actualizar el nombre.");
    }
    cancelarEdicionNombre(mesa);
  });
}

function cancelarEdicionNombre(mesa) {
  mesa.querySelector('.nombre-mesa').classList.remove('d-none');
  mesa.querySelector('.editar-nombre').classList.add('d-none');
}

</script>
</body>
</html>
