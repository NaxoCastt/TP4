<?php

include_once __DIR__ . '/../encapsulador/encapsulador.php';
include_once '../../model/auto.php';
include_once '../../model/persona.php';

class Ejercicio9{

    public function encontrarPersona(){

        $envio = encapsuladorMetodos();
        $obj = new Persona();
        if (!$obj->buscar($envio['dni'])){
            $obj = null;
        }

        return $obj;
    }

    public function modificarPersonita(){

        $persona = $this->encontrarPersona();
        $envio = encapsuladorMetodos();
        $persona->setApellido($envio['apellido']);
        $persona->setNombre($envio['nombre']);
        $persona->setFechaNac($envio['fechaNac']);
        $persona->setTelefono($envio['telefono']);
        $persona->setDomicilio($envio['domicilio']);
        $bandera = false;
        if($persona->modificar()){
            $bandera = true;
        }

        return $bandera;
    }
}