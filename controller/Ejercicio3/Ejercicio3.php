<?php

include_once '../../model/auto.php';

class verAuto
{

    private $auto;
    private $arrayAutos;

    public function __construct()
    {
        $this->auto = null;
        $this->arrayAutos = [];
    }

    public function mostrarTodosAutos()
    {

        $auto = new Auto();

        $arrayAutos = $auto->listar(condicion: "");

        return $arrayAutos;
    }
}


?>