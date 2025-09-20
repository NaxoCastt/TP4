<?php
include_once '../../model/auto.php';
include_once __DIR__ . '/../encapsulador/encapsulador.php';


class Ejercicio4
{



    public function buscarAuto()
    {

        $action = encapsuladorMetodos();

        $obj = new Auto();
        if (!$obj->buscar($action['patente'])) {
            $obj = null;
        }
        return $obj;

    }
}