<?php

namespace Model;

class Persona
{
    private string $nombre;
    private string $documento;
    private string $correoElectronico;
    private static int $totalPersonas = 0;

    public function __construct(string $nombre, string $documento, string $correoElectronico)
    {
        $this->nombre = $nombre;
        $this->documento = $documento;
        $this->correoElectronico = $correoElectronico;
        self::$totalPersonas++;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function getDocumento()
    {
        return $this->documento;
    }

    public function getCorreoElectronico()
    {
        return $this->correoElectronico;
    }

        public function setNombre(string $nombre): void
    {
        $this->nombre = $nombre;
    }

    public function setDocumento(string $documento): void
    {
        $this->documento = $documento;
    }

    public function setCorreoElectronico(string $correoElectronico): void
    {
        $this->correoElectronico = $correoElectronico;
    }

    public static function validarDocumento(string $documento): bool
    {
        return ctype_digit($documento);
    }

    public function validarCorreo(): bool
    {
        return filter_var($this->correoElectronico, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function getTotalPersonas(): int
    {
        return self::$totalPersonas;
    }

    public function mostrarInfo(): string {
        return "Nombre: {$this->nombre} | Documento: {$this->documento} | Correo: {$this->correoElectronico}";
    }
} 