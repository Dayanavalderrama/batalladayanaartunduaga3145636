<?php
class peliador {
    public $nombre;
    public $vida;
    public $saltarse_turno;
    
    function __construct($nombre, $vida) {
        $this->nombre = $nombre;
        $this->vida = $vida;
        $this->saltarse_turno = false;
    }
    
    function recibir_golpe($daño) {
        $esquiva = rand(1, 100);
        
        if($saltarse_turno <= $this->saltarse_turno) {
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

function inicializar_juego() {
    echo "Vida de Deadpool: ";
    $vida1 = trim(fgets(STDIN));
    
    echo "Vida de Wolverine: ";
    $vida2 = trim(fgets(STDIN));
    
    $deadpool = new Peleador("Deadpool", $vida1, 10, 100, 25);
    $wolverine = new Peleador("Wolverine", $vida2, 10, 120, 20);
    
    return [$deadpool, $wolverine];
}

function mostrar_estado_inicial($deadpool, $wolverine) {
    echo "\n  Deadpool vs Wolverine \n";
    echo $deadpool->nombre . ": " . $deadpool->vida . "\n";
    echo $wolverine->nombre . ": " . $wolverine->vida . "\n";
}

function turno_deadpool($deadpool, $wolverine) {
    if($deadpool->saltarse_turno) {
        echo $deadpool->nombre . " se esta curando \n";
        $deadpool->saltarse_turno = false;
    } else {
        $golpe = rand(10, 100);
        echo $deadpool->nombre . " golpea por $golpe \n";
        
        $esquiva = rand(1, 100);
        if($esquiva <= 20) {
            echo $wolverine->nombre . " esquiva  golpe!\n";
        } else {
            $wolverine->vida = $wolverine->vida - $golpe;
            echo $wolverine->nombre . " recibe un daño\n";
            
            if($golpe == 100) {
                $wolverine->saltarse_turno = true;
                echo "Golpe critico! " . $wolverine->nombre . " debe curarse\n";
            }
        }
    }
}

function turno_wolverine($deadpool, $wolverine) {
    if($wolverine->saltarse_turno) {
        echo $wolverine->nombre . " se esta curando\n";
        $wolverine->saltarse_turno = false;
    } else {
        $golpe = rand(10, 120);
        echo $wolverine->nombre . " golpea por $golpe \n";
        
        $esquiva = rand(1, 100);
        if($esquiva <= 25) {
            echo $deadpool->nombre . " esquiva  golpe!\n";
        } else {
            $deadpool->vida = $deadpool->vida - $golpe;
            echo $deadpool->nombre . " recibe un daño\n";
            
            if($golpe == 120) {
                $deadpool->saltarse_turno = true;
                echo "Golpe grave! " . $deadpool->nombre . " debe curarse\n";
            }
        }
    }
}

function mostrar_ganador($deadpool, $wolverine) {
    echo "* FINAL * \n";
    if($deadpool->vida > 0) {
        echo "GANADOR: " . $deadpool->nombre . " con " . $deadpool->vida . "  vida\n";
    } else {
        echo "GANADOR: " . $wolverine->nombre . " con " . $wolverine->vida . " vida\n";
    }
}

list($deadpool, $wolverine) = inicializar_juego();
mostrar_estado_inicial($deadpool, $wolverine);


$contador_turnos = 1;
while($deadpool->vida > 0 && $wolverine->vida > 0) {
    echo "--- Turno $contador_turnos ---\n";
    

    turno_deadpool($deadpool, $wolverine);
    
    if($wolverine->vida <= 0) {
        $wolverine->vida = 0;
        break;
    }
    

    turno_wolverine($deadpool, $wolverine);
    
    echo "Vidas: " . $deadpool->nombre . "=" . $deadpool->vida . " " . $wolverine->nombre . "=" . $wolverine->vida . "\n\n";
    
    $contador_turnos++;
    sleep(1);
}

mostrar_ganador($deadpool, $wolverine);
?>