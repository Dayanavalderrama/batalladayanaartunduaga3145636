<?php

class peleadores {
    public $nombre;
    public $vida;
    public $daño_minimo;
    public $daño_maximo;
    public $evadir;
    public $regeneran;
    
    function __construct($nom, $hp, $min_d, $max_d, $ev) {
        $this->nombre = $nom;
        $this->vida = $vid;
        $this->daño_min = $min;
        $this->daño_max = $max;
        $this->evasion = $ev;
        $this->regenerando = false;
    }
    
    function atacar() {
        if($this->regenerando) {
            $this->regenerando = false;
            return 0;
        }
        
        $golpe = rand($this->daño_min, $this->daño_max);
        return $golpe;
    }
    
    function recibir_golpe($daño) {
        $esquiva = rand(1, 100);
        
        if($esquiva <= $this->evasion) {
            return false;
        }
        
        $this->vida = $this->vida - $daño;
        if($this->vida < 0) {
            $this->vida = 0;
        }
        
        return true;
    }
    
    function esta_vivo() {
        return $this->vida > 0;
    }
}

// Crear personajes
echo "Ingresa vida de Deadpool: ";
$vida_dp = (int)fgets(STDIN);

echo "Ingresa vida de Wolverine: ";
$vida_wv = (int)fgets(STDIN);

$deadpool = new Luchador("Deadpool", $vida_dp, 10, 100, 25);
$wolverine = new Luchador("Wolverine", $vida_wv, 10, 120, 20);

echo "\n--- PELEA ---\n";
echo "Deadpool: " . $deadpool->vida . " HP\n";
echo "Wolverine: " . $wolverine->vida . " HP\n\n";

$turno = 1;

while($deadpool->esta_vivo() && $wolverine->esta_vivo()) {
    
    echo "Turno $turno\n";
    echo "--------\n";
    
    // Deadpool ataca
    if($deadpool->regenerando) {
        echo "Deadpool se regenera, no puede atacar\n";
        $deadpool->regenerando = false;
    } else {
        $ataque = $deadpool->atacar();
        if($ataque > 0) {
            echo "Deadpool ataca por $ataque";
            
            if($wolverine->recibir_golpe($ataque)) {
                echo " -> Hit!\n";
                if($ataque == 100) {
                    $wolverine->regenerando = true;
                    echo "Golpe maximo! Wolverine debe regenerarse\n";
                }
            } else {
                echo " -> Miss!\n";
            }
        }
    }
    
    if(!$wolverine->esta_vivo()) {
        break;
    }
    
    // Wolverine ataca
    if($wolverine->regenerando) {
        echo "Wolverine se regenera, no puede atacar\n";
        $wolverine->regenerando = false;
    } else {
        $ataque = $wolverine->atacar();
        if($ataque > 0) {
            echo "Wolverine ataca por $ataque";
            
            if($deadpool->recibir_golpe($ataque)) {
                echo " -> Hit!\n";
                if($ataque == 120) {
                    $deadpool->regenerando = true;
                    echo "Golpe maximo! Deadpool debe regenerarse\n";
                }
            } else {
                echo " -> Miss!\n";
            }
        }
    }
    
    echo "HP: Deadpool=" . $deadpool->vida . " Wolverine=" . $wolverine->vida . "\n\n";
    
    $turno++;
    sleep(1);
}

// Resultado
echo "=== FIN ===\n";
if($deadpool->esta_vivo()) {
    echo "GANA DEADPOOL con " . $deadpool->vida . " HP\n";
} else {
    echo "GANA WOLVERINE con " . $wolverine->vida . " HP\n";
}
echo "Turnos totales: " . ($turno-1) . "\n";

?>