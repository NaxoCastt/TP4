<?php

include_once '../../model/persona.php';
include_once '../../model/auto.php';
include_once __DIR__ . '/../encapsulador/encapsulador.php';

class Ejercicio5
{


    public function __construct()
    {
    }

    public function mostrarTodasPersonas()
    {
        $arrayPersonas = [];

        $persona = new Persona();

        $arrayPersonas = $persona->listar(condicion: "");

        return $arrayPersonas;
    }

    public function buscarPersona()
    {
        $envio = encapsuladorMetodos();

        $obj = new Persona();

        $persona = null;

        if ($obj->buscar($envio['dni'])) {

            $persona = $obj;
        }

        return $persona;

    }

    public function AutosDePersona()
    {

        $arrayAutos = [];
        $persona = $this->buscarPersona();
        $objAuto= new Auto();
        if ($persona != null){
            
            $arrayAutos = $objAuto->listar("DniDuenio = " . $persona->getNroDni());
        }

        return $arrayAutos;


    }
}


?>