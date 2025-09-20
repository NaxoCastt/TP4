<?php

include_once 'conector/BaseDeDatos.php';
class Persona
{

    private $NroDni;
    private $Apellido;
    private $Nombre;
    private $FechaNac;
    private $Telefono;
    private $Domicilio;
    private static $mensajeoperacion;

    public function __construct()
    {
        $this->NroDni = "";
        $this->Apellido = "";
        $this->Nombre = "";
        $this->FechaNac = "";
        $this->Telefono = "";
        $this->Domicilio = "";
        self::$mensajeoperacion;
    }

    public function cargar($NroDni, $Apellido, $Nombre, $FechaNac, $Telefono, $Domicilio)
    {

        $this->setNroDni($NroDni);
        $this->setApellido($Apellido);
        $this->setNombre($Nombre);
        $this->setFechaNac($FechaNac);
        $this->setTelefono($Telefono);
        $this->setDomicilio($Domicilio);

    }
    public function getNroDni()
    {
        return $this->NroDni;
    }

    public function getApellido()
    {
        return $this->Apellido;
    }

    public function getNombre()
    {
        return $this->Nombre;
    }

    public function getFechaNac()
    {
        return $this->FechaNac;
    }

    public function getTelefono()
    {
        return $this->Telefono;
    }

    public function getDomicilio()
    {
        return $this->Domicilio;
    }

    public static function getMensajeoperacion(): static
    {
        return self::$mensajeoperacion;
    }

    public function setNroDni($NroDni): void
    {
        $this->NroDni = $NroDni;
    }

    public function setApellido($Apellido): void
    {
        $this->Apellido = $Apellido;
    }

    public function setNombre($Nombre): void
    {
        $this->Nombre = $Nombre;
    }

    public function setFechaNac($FechaNac): void
    {
        $this->FechaNac = $FechaNac;
    }

    public function setTelefono($Telefono): void
    {
        $this->Telefono = $Telefono;
    }

    public function setDomicilio($Domicilio): void
    {
        $this->Domicilio = $Domicilio;
    }

    public static function setMensajeoperacion($mensajeoperacion): void
    {
        self::$mensajeoperacion = $mensajeoperacion;
    }

    public function buscar($NroDni)
    {
        $baseDatos = new BaseDatos();
        $consulta = "SELECT * FROM persona WHERE NroDni = " . $NroDni;
        $bandera = false;
        if ($baseDatos->Iniciar()) {
            if ($baseDatos->Ejecutar($consulta)) {
                if ($resultado = $baseDatos->Registro()) {
                    $this->cargar($resultado['NroDni'], $resultado['Apellido'], $resultado['Nombre'], $resultado['fechaNac'], $resultado['Telefono'], $resultado['Domicilio']);
                    $bandera = true;
                } else {
                    self::setMensajeoperacion($baseDatos->getError());
                }
            } else {
                self::setMensajeoperacion($baseDatos->getError());
            }
        } else {
            self::setMensajeoperacion($baseDatos->getError());
        }
        return $bandera;
    }

    public static function listar($condicion = "")
    {
        $arreglo = array();
        $baseDatos = new BaseDatos();
        $consulta = "SELECT * FROM persona ";
        if ($condicion != "") {
            $consulta = $consulta . ' WHERE ' . $condicion;
        }
        if ($baseDatos->Iniciar()) {
            if ($baseDatos->Ejecutar($consulta)) {
                while ($resultado = $baseDatos->Registro()) {
                    $obj = new Persona();
                    $obj->cargar($resultado['NroDni'], $resultado['Apellido'], $resultado['Nombre'], $resultado['fechaNac'], $resultado['Telefono'], $resultado['Domicilio']);
                    array_push($arreglo, $obj);
                }
            } else {
                self::setMensajeoperacion($baseDatos->getError());
            }
        } else {
            self::setMensajeoperacion($baseDatos->getError());
        }
        return $arreglo;
    }

    public function insertar()
    {
        $baseDatos = new BaseDatos();
        $consulta = "INSERT INTO persona(NroDni, Apellido, Nombre, fechaNac, Telefono, Domicilio) VALUES (" . $this->getNroDni() . ",'" . $this->getApellido() . "','" . $this->getNombre() . "','" . $this->getFechaNac() . "','" . $this->getTelefono() . "','" . $this->getDomicilio() . "')";
        $bandera = false;
        if ($baseDatos->Iniciar()) {
            if ($baseDatos->Ejecutar($consulta)) {
                $bandera = true;
            } else {
                self::setMensajeoperacion($baseDatos->getError());
            }
        } else {
            self::setMensajeoperacion($baseDatos->getError());
        }
        return $bandera;
    }

    public function modificar()
    {
        $baseDatos = new BaseDatos();
        $consulta = "UPDATE persona SET Apellido='" . $this->getApellido() . "', Nombre='" . $this->getNombre() . "', FechaNac='" . $this->getFechaNac() . "', Telefono='" . $this->getTelefono() . "', Domicilio='" . $this->getDomicilio() . "' WHERE NroDni=" . $this->getNroDni();
        $bandera = false;
        if ($baseDatos->Iniciar()) {
            if ($baseDatos->Ejecutar($consulta) != -1) {
                $bandera = true;
            } else {
                self::setMensajeoperacion($baseDatos->getError());
            }
        } else {
            self::setMensajeoperacion($baseDatos->getError());
        }
        return $bandera;
    }

    public function eliminar()
    {
        $baseDatos = new BaseDatos();
        $consulta = "DELETE FROM persona WHERE NroDni=" . $this->getNroDni();
        $bandera = false;
        if ($baseDatos->Iniciar()) {
            if ($baseDatos->Ejecutar($consulta) != -1) {
                $bandera = true;
            } else {
                self::setMensajeoperacion($baseDatos->getError());
            }
        } else {
            self::setMensajeoperacion($baseDatos->getError());
        }
        return $bandera;

    }

    public function __toString()
    {
        return "Nro Documento: " . $this->getNroDni() .
            ", Apellido: " . $this->getApellido() .
            ", Nombre: " . $this->getNombre() .
            ", Fecha de Nacimiento: " . $this->getFechaNac() .
            ", Telefono: " . $this->getTelefono() .
            ", Domicilio: " . $this->getDomicilio();
    }

}
?>