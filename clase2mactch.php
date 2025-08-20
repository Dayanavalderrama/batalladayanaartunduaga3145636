<?php
$color=readline ("ingrese un color del semaforo: ");
$color=ucwords($color);
//amarillo=alistese
//rojo= detengase
// verde=siga
$actio=match ($color) {
    'verde' => 'siga' ,
     'rojo'=> 'detengase' ,
      'amarillo'=> 'alistese' ,
      default  => 'ingrese un color'
};
echo $action;