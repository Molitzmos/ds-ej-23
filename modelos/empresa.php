<?php

class Empresa {
    public $RazonSocial;
    public $Direccion;
    public $Empleados = [];

    public function MostrarEmpresa()
    {
        echo "Razon Social: " . $this->RazonSocial . "<br>";
        echo "Direccion: " . $this->Direccion . "<br>";
        foreach ($this->Empleados as $empleado) {
            echo "Nombre: " . $empleado->Nombre . "<br>";
            echo "Apellido: " . $empleado->Apellido . "<br>";
            echo "Puesto: " . $empleado->Puesto . "<br>";
        }
    }

}