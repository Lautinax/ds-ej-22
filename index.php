<?php

require_once 'modelo/alumno.php';
require_once 'modelo/curso.php';

$Curso = new Curso();

$Curso->NombreCurso = "Programacion PHP";
$Curso->Horas = 40;

$Alumno1 = new Alumno("pepito", "jaurez", "444444444");
$Alumno2 = new Alumno("Lauty", "ferraro", "555555");
$Alumno3 = new Alumno("Dipy", "Piero", "66666666");

$Curso->AgregarAlumno($Alumno1);
$Curso->AgregarAlumno($Alumno2);
$Curso->AgregarAlumno($Alumno3);

$Curso->MostrarCurso();