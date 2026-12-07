<?php

namespace View;

class VistaPlataforma
{
    public function mostrarTitulo(string $titulo): void
    {
        echo "<br>=== {$titulo} ===<br><br>";
    }

    public function mostrarDocentes(array $docentes): void
    {
        $this->mostrarTitulo("DOCENTES REGISTRADOS");
        foreach ($docentes as $docente) {
            echo "- " . $docente->mostrarInfo() . "<br>";
        }
    }

    public function mostrarAdministrativos(array $administrativos): void
    {
        $this->mostrarTitulo("PERSONAL ADMINISTRATIVO");
        foreach ($administrativos as $admin) {
            echo "- " . $admin->mostrarInfo() . "<br>";
            echo "  - " . $admin->gestionarProcesos() . "<br>";
        }
        echo "<br>";
    }

    public function mostrarEstudiantesConNotas(array $estudiantes): void
    {
        $this->mostrarTitulo("ESTUDIANTES, NOTAS Y PROMEDIOS");
        foreach ($estudiantes as $estudiante) {
            echo "- " . $estudiante->mostrarInfo() . "<br><br>";
            
            // Recorrer cursos inscritos y sus notas/promedios
            $calificaciones = $estudiante->getCalificaciones();
            foreach ($estudiante->getCursosInscritos() as $curso) {
                $notasCurso = isset($calificaciones[$curso]) ? implode(' , ', $calificaciones[$curso]) : "Sin notas";
                $promedio = $estudiante->calcularPromedio($curso);
                
                echo "-- Curso: {$curso}<br>";
                echo "Notas registradas: [ {$notasCurso} ]<br>";
                echo "Promedio final: " . number_format($promedio, 2) . "<br>";
            }
            echo "<br>";
        }
    }

    public function mostrarCursos(array $cursos): void
    {
        $this->mostrarTitulo("INFORMACIÓN DE CURSOS");
        foreach ($cursos as $curso) {
            echo "- " . $curso->mostrarInfo() . "<br>";
        }
        echo "<br>";
    }

    public function mostrarTotalPersonas(int $total): void
    {
        echo "Total general de personas en la institución: {$total}<br>";
    }
}