<?php

namespace Controller;

use View\VistaPlataforma;
use Model\Persona;
use Model\Docente;
use Model\Estudiante;
use Model\PersonalAdministrativo;
use Model\Curso;

class ControllerPlataforma
{
    private VistaPlataforma $vista;
    private array $estudiantes = [];
    private array $docentes = [];
    private array $administrativos = [];
    private array $cursos = [];

    public function __construct(VistaPlataforma $vista)
    {
        $this->vista = $vista;
    }

    public function inicializarDatos()
    {
        $docente1 = new Docente("Carlos Pérez", "12345678", "carlos.perez@institucion.edu");
        $docente2 = new Docente("Ana Gómez", "87654321", "ana.gomez@institucion.edu");
        $this->docentes[] = $docente1;
        $this->docentes[] = $docente2;

        $admin1 = new PersonalAdministrativo("Lucía Torres", "11223344", "lucia.torres@institucion.edu", "Admisiones y Registro");
        $this->administrativos[] = $admin1;

        if (Persona::validarDocumento("10203040")) {
            $est1 = new Estudiante("Juan Rodríguez", "10203040", "juan.rodriguez@institucion.edu");
            if ($est1->validarCorreo()) {
                $this->estudiantes[] = $est1;
            }
        }

        if (Persona::validarDocumento("50607080")) {
            $est2 = new Estudiante("María López", "50607080", "maria.lopez@institucion.edu");
            if ($est2->validarCorreo()) {
                $this->estudiantes[] = $est2;
            }
        }

        $cursoPhp = new Curso("Programación PHP", $docente1);
        $cursoBd = new Curso("Bases de Datos", $docente2);
        $this->cursos[] = $cursoPhp;
        $this->cursos[] = $cursoBd;

        $cursoPhp->inscribirEstudiante($this->estudiantes[0]);
        $cursoPhp->inscribirEstudiante($this->estudiantes[1]);
        $cursoBd->inscribirEstudiante($this->estudiantes[0]);

        // 3 notas por estudiante y curso
        // Estudiante 1 - PHP
        $this->estudiantes[0]->registrarCalificacion("Programación PHP", 4.5);
        $this->estudiantes[0]->registrarCalificacion("Programación PHP", 4.0);
        $this->estudiantes[0]->registrarCalificacion("Programación PHP", 4.8);

        // Estudiante 1 - Bases de Datos
        $this->estudiantes[0]->registrarCalificacion("Bases de Datos", 3.8);
        $this->estudiantes[0]->registrarCalificacion("Bases de Datos", 4.2);
        $this->estudiantes[0]->registrarCalificacion("Bases de Datos", 4.0);

        // Estudiante 2 - PHP
        $this->estudiantes[1]->registrarCalificacion("Programación PHP", 3.5);
        $this->estudiantes[1]->registrarCalificacion("Programación PHP", 3.9);
        $this->estudiantes[1]->registrarCalificacion("Programación PHP", 4.1);

        $this->vista->mostrarDocentes($this->docentes);
        $this->vista->mostrarAdministrativos($this->administrativos);
        $this->vista->mostrarEstudiantesConNotas($this->estudiantes);
        $this->vista->mostrarCursos($this->cursos);

        $this->vista->mostrarTotalPersonas(Persona::getTotalPersonas());
    }
}
