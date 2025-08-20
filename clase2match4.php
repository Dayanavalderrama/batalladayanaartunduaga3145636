<?php
$cadena=readline("ecribe un texto:");
$longitud=strlen($cadena);

$action=match (true) {
 ($longitud > 0 && $longitud<= 5 )=> 'texto muy corto ' ,
  ($longitud > 6 && $longitud <= 16) => 'texto  corto' ,
   ($longitud > 17 && $longitud <= 25) => 'texto mediano' ,
    ($longitud >50 && $longitud > 100)=>'muy larga' ,
    default => "sin texto"
};
echo $action;
