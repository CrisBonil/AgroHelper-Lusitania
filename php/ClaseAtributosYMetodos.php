<?php
class Ganado {
    private ?int $id_animal = null;
    private string $nombre;
    private string $sexo;
    private int $id_raza;
    private float $peso_actual;
    private float $peso_inicial;
    private string $estado;
    private ?string $fecha_nacimiento;
    private ?string $fecha_ingreso;

    public function __construct(string $nombre, string $sexo, int $id_raza, float $peso_actual, float $peso_inicial) {
        $this->nombre = $nombre;
        $this->sexo = $sexo;
        $this->id_raza = $id_raza;
        $this->peso_actual = $peso_actual;
        $this->peso_inicial = $peso_inicial;
        $this->estado = 'activo';
        $this->id_animal = null;
        }

public function guardar() : bool {
    echo "Animal '{$this->nombre}' Guardado en base de Datos \n";
    echo " - Id Raza (FK): {$this->id_raza}\n";
    echo " - Peso Inicial: {$this->peso_inicial}kg\n";
    echo " - Peso Actual: {$this->peso_actual}kg\n";

    $this ->id_animal =1;
    return true;
}

public function actualizarPeso(float $nuevoPeso) : bool {
    if ($nuevoPeso > 0) {
        $this->peso_actual = $nuevoPeso;
        echo "Peso Actualizado: {$nuevoPeso} kg\n";
        return $this->guardar();
    }
    return false;
}

public function cambiarLote(int $id_lote_nuevo) : bool {
    echo " animal '{$this->nombre}' movido al lote {$id_lote_nuevo}\n";
    return true;
}

public function registrarControlSanitario(string $tipo_control, string $tratamiento): bool {
    echo "control sanitario registrado\n";
    echo "- Tipo: {$tipo_control}\n";
    echo "- Tratamiento: {$tratamiento}\n";

    if ($this->id_animal !== null) {
        echo " - FK id_animal: {$this->id_animal}\n";
        } else {
            echo " -fk id_animal : (pendiente de guardar en BD)\n";
        }
        return true;
}

public function getId() : ?int {
    return $this->id_animal;
}

public function getNombre() : string {
    return $this->nombre;
}

public function getSexo() : string {
    return $this->sexo;
}

public function getPesoActual() : float {
    return $this->peso_actual;
}

public function getIdRaza() : int {
    return $this->id_raza;
}

public function getEstado() : string {
    return$this->estado;
}

public function setEstado(string $estado) : void {
    $this->estado = $estado;
}

public function setIdAnimal(int $id) : void {
    $this->id_animal = $id;
    }

}


echo "AGROHELPER LUSITANIA  - Demo Clases\n";

echo " Creando Nuevo Animal.....";

$toro001 = new Ganado('toro001', 'macho', 1, 450.50, 320.00);

echo "\n   MOSTRANDO DATOS DEL OBJETO....\n\n";

echo "Nombre: " .$toro001->getNombre() . "\n";
echo "Sexo: " .$toro001->getSexo() . "\n";
echo "Id Raza (FK): " .$toro001->getIdRaza() . "Tabla: Razas\n";
echo " Peso Actual: " .$toro001->getPesoActual() . "kg\n";
echo "Estado: " .$toro001->getEstado() . "\n";

echo " EJECUTANDO METODOS...\n\n";

$toro001->guardar();
$toro001->actualizarPeso(475.00);
$toro001->cambiarLote(2);
$toro001->registrarControlSanitario('Vacunacion', 'Vacuna IBR+BVD 5ml');

echo " RELACIONES DE LLAVES FORANEAS... \n\n";

echo " La clase Ganado se relaciona con: \n";
echo " Tabla 'Razas' -> FK: id_raza\n";
echo " Tabla 'lotes' -> FK: id_lote (en ganado_lote)\n";
echo " Tabla 'Control_sanitario' -> FK: iud_animal\n";
echo " Tabla 'imprevisto_animal' -> FK: id_animal\n";

echo "\n DEMO FINALIZADO EXITOSAMENTE\n";
