<?php

include_once __DIR__ . '/../encapsulador/encapsulador.php';
include_once '../../model/persona.php';

class Ejercicio6
{

    public function agregarPersonita()
    {
        $datos = encapsuladorMetodos();
        $persona = new Persona();
    
        $bandera = 0;
        $i = 0;
        if($arrayPersonas = $persona->listar()){

            while ($bandera == 0 && $i < count($arrayPersonas) ){

                if ($arrayPersonas[$i]->getNroDni() == $datos['dni']){
                    
                    $bandera = 1;
                }
                $i++;
            }
        }
        if ($bandera == 0){
            
            $persona->cargar($datos['dni'], $datos['apellido'], $datos['nombre'], $datos['fechaNac'], $datos['telefono'], $datos['domicilio']);

            if(!$persona->insertar()){
                $bandera = 2;
            }
        }

        return $bandera;

    }
}