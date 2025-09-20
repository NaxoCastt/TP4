<?php

include_once 'conector/BaseDeDatos.php';

class Auto
{

    private $patente;
    private $marca;
    private $modelo;
    private $dniDuenio;
    private static $mensajeoperacion;

    public function __construct()
    {
        $this->patente = "";
        $this->marca = "";
        $this->modelo = "";
        $this->dniDuenio = "";
        self::$mensajeoperacion = "";
    }

    public function cargar($patente, $marca, $modelo, $dniDuenio)
    {

        $this->setPatente($patente);
        $this->setDniDuenio($dniDuenio);
        $this->setMarca($marca);
        $this->setModelo($modelo);
    }

    public function getPatente()
    {
        return $this->patente;
    }

    public function getMarca()
    {
        return $this->marca;
    }

    public function getModelo()
    {
        return $this->modelo;
    }

    public function getDniDuenio()
    {
        return $this->dniDuenio;
    }

    public static function getMensajeoperacion()
    {
        return self::$mensajeoperacion;
    }


    public function setPatente($patente): void
    {
        $this->patente = $patente;
    }

    public function setMarca($marca): void
    {
        $this->marca = $marca;
    }

    public function setModelo($modelo): void
    {
        $this->modelo = $modelo;
    }

    public function setDniDuenio($dniDuenio): void
    {
        $this->dniDuenio = $dniDuenio;
    }

    public static function setMensajeoperacion($mensajeoperacion): void
    {
        static::$mensajeoperacion = $mensajeoperacion;
    }

    public function buscar($patente)
    {

        $bd = new BaseDatos();
        $consulta = "SELECT * FROM auto WHERE Patente = '" . $patente . "'";
        $bandera = false;

        if ($bd->Iniciar()) {

            if ($bd->Ejecutar($consulta) > 0) {

                $bandera = true;
                $resultado = $bd->Registro();
                $this->cargar($resultado['Patente'], $resultado['Marca'], $resultado['Modelo'], $resultado['DniDuenio']);
            } else {
                self::setMensajeoperacion($bd->getError());

            }
        } else {
            self::setMensajeoperacion($bd->getError());
        }
        return $bandera;
    }

    public static function listar($condicion)
    {

        $bd = new BaseDatos();
        $arrayAutos = [];
        $query = "SELECT * FROM auto";
        if ($condicion != "") {
            $query .= " WHERE " . $condicion;
        }

        if ($bd->Iniciar()) {

            if ($bd->Ejecutar($query) > 0) {

                while ($fila = $bd->Registro()) {
                    $obj = new Auto();
                    $obj->cargar($fila['Patente'], $fila['Marca'], $fila['Modelo'], $fila['DniDuenio']);
                    array_push($arrayAutos, $obj);
                }
            } else {
                self::setMensajeoperacion($bd->getError());

            }
        } else {
            self::setMensajeoperacion($bd->getError());

        }

        return $arrayAutos;

    }

    public function insertar()
    {

        $bandera = false;
        $bd = new BaseDatos();
        $query = "INSERT INTO auto (Patente, Marca, Modelo, DniDuenio) VALUES ('" . $this->getPatente() . "', '" .
            $this->getMarca() . "', '" . $this->getModelo() . "', '" . $this->getDniDuenio() . "');";

        if ($bd->Iniciar()) {

            if ($bd->Ejecutar($query)) {

                $bandera = true;
            } else {

                self::setMensajeoperacion($bd->getError());

            }
        } else {
            self::setMensajeoperacion($bd->getError());

        }
        return $bandera;
    }

    public function modificar()
    {

        $bandera = false;
        $bd = new BaseDatos();
        $query = "UPDATE auto SET Marca = '" . $this->getMarca() . "', Modelo = '" . $this->getModelo() . "', DniDuenio = '" . $this->getDniDuenio()
            . "' WHERE Patente = '" . $this->getPatente() . "'";

        if ($bd->Iniciar()) {

            if ($bd->Ejecutar($query) != -1) {

                $bandera = true;
            } else {
                self::setMensajeoperacion($bd->getError());

            }
        } else {

            self::setMensajeoperacion($bd->getError());
        }
        return $bandera;
    }

    public function eliminar()
    {

        $bandera = false;
        $bd = new BaseDatos;
        $query = "DELETE FROM auto WHERE Patente = '" . $this->getPatente() . "'";
        if ($bd->Iniciar()) {

            if ($bd->Ejecutar($query) != -1) {

                $bandera = true;
            } else {
                self::setMensajeoperacion($bd->getError());

            }
        } else {

            self::setMensajeoperacion($bd->getError());

        }
        return $bandera;
    }

    public function __toString()
    {
        return "Patente: " . $this->getPatente() .
            " | Marca: " . $this->getMarca() .
            " | Modelo: " . $this->getModelo() .
            " | Dni Dueño: " . $this->getDniDuenio();
    }
}
?>