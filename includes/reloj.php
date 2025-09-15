<ul class="nav-system"> <li class="nav-time"><ert-nav-time class="ng-isolate-scope "><div class="nav-time-date"><small class="ng-binding ">

<script type="text/javascript">

zh = "<?php echo $row_datoszonahoraria['var_timezone'];?>";
    //Obtenemos el valor del campo nombre
    var zonahor = zh;

var d = new Date().toLocaleString("en-US", {timeZone: zonahor});
d = new Date(d);

var dia=new Array(7);
dia[0]="Domingo";
dia[1]="Lunes";
dia[2]="Martes";
dia[3]="Miercoles";
dia[4]="Jueves";
dia[5]="Viernes";
dia[6]="Sabado";
	  document.write("" + dia[d.getDay()]);</script></small> <strong class="ng-binding "><script type="text/javascript">

var hoy = new Date().toLocaleString("en-US", {timeZone: zonahor});
var hoy = new Date(hoy);
var m = hoy.getMonth() + 1;
var mes = (m < 10) ? '0' + m : m;
document.write(+d.getDate());
</script> <script type="text/javascript">
var mm = new Date().toLocaleString("en-US", {timeZone: zonahor});
mm = new Date(mm);
var m2 = mm.getMonth() + 1;
var mesok = (m2 < 10) ? '0' + m2 : m2;
var mesok=new Array(12);
mesok[0]="Enero";
mesok[1]="Febrero";
mesok[2]="Marzo";
mesok[3]="Abril";
mesok[4]="Mayo";
mesok[5]="Junio";
mesok[6]="Julio";
mesok[7]="Agosto";
mesok[8]="Septiembre";
mesok[9]="Octubre";
mesok[10]="Noviembre";
mesok[11]="Diciembre";
document.write("de " + mesok[mm.getMonth()]);
</script></strong></div><div class="nav-time-time"><span class="ng-binding "><script type="text/javascript">
function startTime(){
var today = new Date().toLocaleString("en-US", {timeZone: zonahor});
today=new Date(today);
h=today.getHours();
m=today.getMinutes();
s=today.getSeconds();
m=checkTime(m);
s=checkTime(s);
document.getElementById('reloj').innerHTML=h+":"+m<!--+":"+s-->;
t=setTimeout('startTime()',500);}
function checkTime(i)
{if (i<10) {i="0" + i;}return i;}
window.onload=function(){startTime();}
</script>
<div id="reloj"></div>
</span></div></ert-nav-time></li></ul>


