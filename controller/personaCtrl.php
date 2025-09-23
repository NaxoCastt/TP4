<?php
include_once __DIR__ . '/encapsulador/encapsulador.php';
include_once __DIR__ . '/personaCtrl.php';
include_once __DIR__ . '/../model/auto.php';
include_once __DIR__ . '/../model/persona.php';

class PersonaCtrl
{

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
        $objAuto = new Auto();
        if ($persona != null) {

            $arrayAutos = $objAuto->listar("DniDuenio = " . $persona->getNroDni());
        }

        return $arrayAutos;


    }

    public function agregarPersonita()
    {
        $datos = encapsuladorMetodos();
        $persona = new Persona();

        $bandera = 0;
        $i = 0;
        if ($arrayPersonas = $persona->listar()) {

            while ($bandera == 0 && $i < count($arrayPersonas)) {

                if ($arrayPersonas[$i]->getNroDni() == $datos['dni']) {

                    $bandera = 1;
                }
                $i++;
            }
        }
        if ($bandera == 0) {

            $persona->cargar($datos['dni'], $datos['apellido'], $datos['nombre'], $datos['fechaNac'], $datos['telefono'], $datos['domicilio']);

            if (!$persona->insertar()) {
                $bandera = 2;
            }
        }

        return $bandera;

    }

    public function encontrarPersona()
    {

        $envio = encapsuladorMetodos();
        $obj = new Persona();
        if (!$obj->buscar($envio['dni'])) {
            $obj = null;
        }

        return $obj;
    }

    public function modificarPersonita()
    {

        $persona = $this->encontrarPersona();
        $envio = encapsuladorMetodos();
        $persona->setApellido($envio['apellido']);
        $persona->setNombre($envio['nombre']);
        $persona->setFechaNac($envio['fechaNac']);
        $persona->setTelefono($envio['telefono']);
        $persona->setDomicilio($envio['domicilio']);
        $bandera = false;
        if ($persona->modificar()) {
            $bandera = true;
        }

        return $bandera;
    }
}