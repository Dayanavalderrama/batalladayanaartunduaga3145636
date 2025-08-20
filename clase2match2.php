<?php
$edad= readline("ingrese su edad");
$action=match (true) {
   $edad > 0 && $edad <= 17  => 'niño' ,
 
    $edad > 18 && $edad <= 28 => 'adolecente' ,
   $edad > 28 && $edad <= 60  => 'adulto',
 $edad > 60 && $edad <= 90=> 'mayor de edad',
   default  =>   'muerto'
};
echo $action;