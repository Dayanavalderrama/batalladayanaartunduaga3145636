<?php
$numero = readline("ingrese un numero del 1 al 7:");

if ($numero==1){
    echo "lunes";
}elseif($numero==2){
    echo "martes";
}elseif($numero==3){
    echo "miercoles";
}elseif($numero==4){
    echo "jueves";
}elseif($numero==5){
    echo "viernes";
}elseif($numero==6){
    echo "sabado";
}elseif($numero==7){
    echo "domingo";
}else{
    echo"numero invalido";
}

