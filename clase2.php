<?php
$dia = readline ("ingrese un numero del 1 al 7:");
switch ($dia) {
    case  1:
        echo"el numero 1 corresponde al dia lunes";
        break;
        case 2:
        echo"el numero 2 corresponde al dia martes";
        break;
        case 3:
        echo"el numero 3 corresponde al dia miercoles";
        break;
        case 4:
        echo"el numero 4 corresponde al dia jueves";
        break;
        case 5:
        echo"el numero 5 corresponde al dia viernes";
        break;
        case 6:
        echo"el numero 6 corresponde al dia sabado";
        break;
        case 7:
        echo"el numero 7 corresponde al dia domingo";
        break;
        default:
       echo" ingrese un numero valido que corresponda a un ia de la semana";
}
