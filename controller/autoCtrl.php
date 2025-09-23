<?php
include_once __DIR__ . '/encapsulador/encapsulador.php';
include_once __DIR__ . '/personaCtrl.php';
include_once __DIR__ . '/../model/auto.php';
include_once __DIR__ . '/../model/persona.php';

class AutoCtrl
{

    //Usado en el ejercicio 3
    public function mostrarTodosAutos()
    {

        $auto = new Auto();

        $arrayAutos = $auto->listar(condicion: "");

        return $arrayAutos;
    }

    //Usado en el ejercicio 4
    public function buscarAuto()
    {

        $action = encapsuladorMetodos();

        $obj = new Auto();
        if (!$obj->buscar($action['patente'])) {
            $obj = null;
        }
        return $obj;

    }

    public function agregarAutito()
    {
        $datos = encapsuladorMetodos();
        $obj = new Auto();

        $bandera = 0;
        $i = 0;
        if ($arrayAutos = $obj->listar("")) {
            //El auto ya está registrado
            while ($bandera == 0 && $i < count($arrayAutos)) {

                if ($arrayAutos[$i]->getPatente() == $datos['patente']) {

                    $bandera = 1;
                }
                $i++;
            }
        }

        $obj2 = new PersonaCtrl();
        if ($obj2->buscarPersona() == null) {
            //La persona no está registrada
            $bandera = 2;
        }

        $bandera2 = false;
        if ($bandera == 0) {
            //error al insertar
            $obj->cargar($datos['patente'], $datos['marca'], $datos['modelo'], $datos['dni']);

            if (!$obj->insertar()) {
                $bandera = 3;
            }
        }

        return $bandera;

    }

    public function cambiarDatosAuto()
    {

        $auto = new Auto();
        $action = encapsuladorMetodos();
        $auto->buscar($action['patente']);
        $obj3 = new Persona();
        $verificador = 0;

        if (!$obj3->buscar($action['dniNuevo'])) {
            $verificador = 1;
        }

        if ($verificador == 0) {
            $auto->setDniDuenio($action['dniNuevo']);
            if (!$auto->modificar()) {
                $verificador = 2;
            }
        }

        return $verificador;


    }
}