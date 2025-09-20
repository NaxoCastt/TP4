<?php

include_once __DIR__ . '/../encapsulador/encapsulador.php';
include_once '../../model/auto.php';
include_once '../../model/persona.php';

class Ejercicio8{


    public function cambiarDatosAuto(){

        $auto = new Auto();
        $action = encapsuladorMetodos();
        $auto->buscar($action['patente']);
        $obj3 = new Persona();
        $verificador = 0;

        if(!$obj3->buscar($action['dniNuevo'])){
            $verificador = 1;
        }

        if ($verificador == 0){
            $auto->setDniDuenio($action['dniNuevo']);
            if(!$auto->modificar()){
                $verificador = 2;
            }
        }

        return $verificador;


    }
}