<?php

// Clase simple para los peleadores
class Peleador {
    public $nombre;
    public $vida;
    public $saltarse_turno;
    
    function __construct($n, $v) {
        $this->nombre = $n;
        $this->vida = $v;
        $this->saltarse_turno = false;
    }
}

// Pedir datos
echo "Vida para Deadpool: ";
$vida1 = trim(fgets(STDIN));

echo "Vida para Wolverine: ";
$vida2 = trim(fgets(STDIN));

// Crear peleadores
$dp = new Peleador("Deadpool", $vida1);
$wv = new Peleador("Wolverine", $vida2);

echo "\nEMPIEZA LA PELEA!\n";
echo $dp->nombre . ": " . $dp->vida . "\n";
echo $wv->nombre . ": " . $wv->vida . "\n\n";

$contador_turnos = 1;

// Pelea hasta que uno muera
while($dp->vida > 0 && $wv->vida > 0) {
    
    echo "--- Turno $contador_turnos ---\n";
    
    // Turno de Deadpool
    if($dp->saltarse_turno) {
        echo $dp->nombre . " se esta curando, no ataca\n";
        $dp->saltarse_turno = false;
    } else {
        $golpe = rand(10, 100);
        echo $dp->nombre . " golpea por $golpe puntos\n";
        
        // Ver si Wolverine esquiva
        $esquiva = rand(1, 100);
        if($esquiva <= 20) {
            echo $wv->nombre . " esquiva el golpe!\n";
        } else {
            $wv->vida = $wv->vida - $golpe;
            echo $wv->nombre . " recibe el daño\n";
            
            // Si fue golpe maximo
            if($golpe == 100) {
                $wv->saltarse_turno = true;
                echo "Golpe critico! " . $wv->nombre . " debe curarse\n";
            }
        }
    }
    
    // Revisar si Wolverine sigue vivo
    if($wv->vida <= 0) {
        $wv->vida = 0;
        break;
    }
    
    // Turno de Wolverine
    if($wv->saltarse_turno) {
        echo $wv->nombre . " se esta curando, no ataca\n";
        $wv->saltarse_turno = false;
    } else {
        $golpe = rand(10, 120);
        echo $wv->nombre . " golpea por $golpe puntos\n";
        
        // Ver si Deadpool esquiva
        $esquiva = rand(1, 100);
        if($esquiva <= 25) {
            echo $dp->nombre . " esquiva el golpe!\n";
        } else {
            $dp->vida = $dp->vida - $golpe;
            echo $dp->nombre . " recibe el daño\n";
            
            // Si fue golpe maximo
            if($golpe == 120) {
                $dp->saltarse_turno = true;
                echo "Golpe critico! " . $dp->nombre . " debe curarse\n";
            }
        }
    }
    
    // Mostrar vidas
    echo "Vidas: " . $dp->nombre . "=" . $dp->vida . " " . $wv->nombre . "=" . $wv->vida . "\n\n";
    
    $contador_turnos++;
    sleep(1);
}

// Ver quien gano
echo "*** FINAL ***\n";
if($dp->vida > 0) {
    echo "GANADOR: " . $dp->nombre . " con " . $dp->vida . " puntos de vida\n";
} else {
    echo "GANADOR: " . $wv->nombre . " con " . $wv->vida . " puntos de vida\n";
}

