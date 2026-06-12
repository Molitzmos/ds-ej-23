<?php
require_once 'modelos/empleado.php';
require_once 'modelos/empresa.php';

$empleado1 = new Empleado();
$empleado1->Nombre = "Juan";
$empleado1->Apellido = "Salvo";
$empleado1->Puesto = "Eternauta";

$empleado2 = new Empleado();
$empleado2->Nombre = "Alfredo";
$empleado2->Apellido = "Favalli";
$empleado2->Puesto = "Profesor";

$empleado3 = new Empleado();
$empleado3->Nombre = "Pablo";
$empleado3->Apellido = "Meno";
$empleado3->Puesto = "Ferretero";

$empleado4 = new Empleado();
$empleado4->Nombre = "Alberto";
$empleado4->Apellido = "Franco";
$empleado4->Puesto = "Fundidor";

$empleado5 = new Empleado();
$empleado5->Nombre = "Carlos";
$empleado5->Apellido = "Mosca";
$empleado5->Puesto = "Historiador";

$empresa = new Empresa();
$empresa->RazonSocial = "El Eternauta";
$empresa->Direccion = "Buenos Aires 1963";
$empresa->Empleados[] = $empleado1;
$empresa->Empleados[] = $empleado2;
$empresa->Empleados[] = $empleado3;
$empresa->Empleados[] = $empleado4;
$empresa->Empleados[] = $empleado5;
$empresa->MostrarEmpresa();
