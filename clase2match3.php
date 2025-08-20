<?php
$nota=readline("ingrese una nota del 0 al 100:");
$action=match (true){
    $nota>0 &&  $nota <= 20 => 'malo',
     $nota>21 &&  $nota <= 40 => 'nada mal',
      $nota>41 && $nota <= 60 => 'medio',
       $nota>61 && $nota <= 80 => 'mejorando',
        $nota>81 && $nota <= 100 => 'exlente',
};
echo $action;

