<?php

namespace Model; 

class Curso {
    private string $nombreCurso; 
    private Docente $docente;
    private array $estudiantes = [];

    public function __construct(string $nombreCurso, Docente $docente)
    {
        $this->nombreCurso = $nombreCurso;
        $this->docente = $docente;

        $this->docente->dictarCurso($this->nombreCurso);
    }

    public function inscribirEstudiante(Estudiante $estudiante): void 
    {
        if (!in_array($estudiante, $this->estudiantes, true)) {
            $this->estudiantes[] = $estudiante;
            $estudiante->inscribirCurso($this->nombreCurso);
    }
    }

    public function getNombreCurso(): string 
    { 
        return $this->nombreCurso; 
    }

    public function getDocente(): Docente 
    { 
        return $this->docente; 
    }

    public function getEstudiantes(): array 
    { 
        return $this->estudiantes; 
    }

    public function mostrarInfo(): string
    {
        // 1. Extraemos los nombres de los estudiantes en una sola línea usando array_map
        $nombres = array_map(fn($estudiante) => $estudiante->getNombre(), $this->estudiantes);
        
        // 2. Unimos los nombres o ponemos "Ninguno" si está vacío
        $listaEstudiantes = !empty($nombres) ? implode(', ', $nombres) : "Ninguno";

        // 3. Retornamos todo interpolado de forma limpia
        return "Curso: {$this->nombreCurso} | Docente: {$this->docente->getNombre()} | Estudiantes: {$listaEstudiantes}";
    }
}