<?php

namespace Model;

class Docente extends Persona{
    private array $cursosDictados = [];

    public function __construct(string $nombre, string $documento, string $correoElectronico)
    {
        parent::__construct($nombre, $documento, $correoElectronico);
    }

    public function dictarCurso(string $curso): void
    {
        if (!in_array($curso, $this->cursosDictados)) {
            $this->cursosDictados[] = $curso;
        }
    }

    public function getCursosDictados(): array 
    { 
        return $this->cursosDictados; 
    }

    public function mostrarInfo(): string
    {
        return parent::mostrarInfo() . " | Rol: Docente | Cursos dictados: " . implode(', ', $this->cursosDictados);
    }
}