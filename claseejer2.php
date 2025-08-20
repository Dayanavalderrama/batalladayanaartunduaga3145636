<?php
$edad = readline("ingrese su edad ");
 switch ($edad){
    case  ($edad > 0 && $edad <= 17):
    echo"niño";
    break;

    case  ($edad > 18 && $edad <= 28):
    echo"adolecente";
    break;
       case  ($edad > 28 && $edad <= 60):
    echo"adulto";
    break;
       case  ($edad > 60 && $edad <= 90):
    echo"mayor de edad";
    break;
       default: 
    echo"muerto";
}