<?php

namespace Model;

class Estudiante extends Persona
{
    private array $cursosInscritos = [];
    private array $calificaciones = [];

    public function __construct(string $nombre, string $documento, string $correoElectronico)
    {
    parent::__construct($nombre, $documento, $correoElectronico);
    }

    public function inscribirCurso(string $nombreCurso): void
    {
        if (!in_array($nombreCurso, $this->cursosInscritos)) {
            $this->cursosInscritos[] = $nombreCurso;
        }
    }

        public function registrarCalificacion(string $curso, float $nota): void
    {
        $this->calificaciones[$curso][] = $nota;
    }

    public function calcularPromedio(string $curso): float
    {
        if (!isset($this->calificaciones[$curso]) || count($this->calificaciones[$curso]) === 0) {
            return 0.0;
        }
        $suma = array_sum($this->calificaciones[$curso]);
        $cantidad = count($this->calificaciones[$curso]);
        return $suma / $cantidad;
    }

    public function getCursosInscritos(): array
    {
        return $this->cursosInscritos;
    }
    public function getCalificaciones(): array
    {
        return $this->calificaciones;
    }

   public function mostrarInfo(): string
   {
    return parent::mostrarInfo() . " | Rol: Estudiante | Cursos: " . implode(', ', $this->cursosInscritos);
   }
}