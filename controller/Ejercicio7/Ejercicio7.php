<?php

include_once __DIR__ . '/../encapsulador/encapsulador.php';
include_once '../../model/auto.php';
include_once(__DIR__ . '/../Ejercicio5/Ejercicio5.php');


class Ejercicio7
{

    public function agregarAutito()
    {
        $datos = encapsuladorMetodos();
        $obj = new Auto();
    
        $bandera = 0;
        $i = 0;
        if($arrayAutos = $obj->listar("")){
            //El auto ya está registrado
            while ($bandera == 0 && $i < count($arrayAutos) ){

                if ($arrayAutos[$i]->getPatente() == $datos['patente']){
                    
                    $bandera = 1;
                }
                $i++;
            }
        }

        $obj2 = new Ejercicio5();
        if ($obj2->buscarPersona() == null){
            //La persona no está registrada
            $bandera = 2;
        }

        $bandera2 = false;
        if ($bandera == 0){
            //error al insertar
            $obj->cargar($datos['patente'], $datos['marca'], $datos['modelo'], $datos['dni']);

            if(!$obj->insertar()){
                $bandera = 3;
            }
        }

        return $bandera;

    }
}