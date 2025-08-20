<?php 
echo "hola mundo". "\n";

# ============================= Operadores ==============================
$num1 = 5;
$num2 = 7;
$num3 = 9;

$suma = 5+7+9;
echo "La suma es ".$suma, "\n";

$suma = $num1 + $num2 + $num3;
echo "La suma de los valores es " .$suma, "\n";

$resta = $num1 - $num2 - $num3;
echo "La resta de los valores es " .$resta, "\n";

$multiplicacion = $num1 * $num2 * $num3;
echo "La multiplicacion de los valores es " .$multiplicacion, "\n";

$division = $num1 / $num2 / $num3;
echo "La division de los valores es " .$division, "\n";


# Porcentajes =======================

$num = 50000;
$porcentaje = $num * 0.50;
$valor = $num - $porcentaje;
echo "El 50% del numero es: " . $porcentaje;



# =========================== Operadores de comparación ===============================
$num = 10;
$num1 = 10;

$igual = $num == $num1;
var_dump ($igual);

#igual
var_dump('1' == '01');

#identico
var_dump('1' === '01');

#mayor
var_dump('1' > '01');

#menor
var_dump('1' < '01');

#mayor igual
var_dump('1' >= '01');

#menor igual
var_dump('1' <= '01');

#no igual
var_dump('1' <> '01');
var_dump('1' != '01');



# =========================== Operadores Logicos ===============================

# Operador and
$numero = 2;

if ($numero >1 && $numero <3){
    echo "El numero es el dos";
}else{
    echo "El numero es diferente de dos";
}


# Operador or ||
$numero = 2;

if ($numero >1 != $numero <3){
    echo "El numero es el dos";
}else{
    echo "El numero es diferente de dos";
}


#operador not



?>