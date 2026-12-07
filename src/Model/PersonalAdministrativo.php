<?php

namespace Model;

class PersonalAdministrativo extends Persona 
    {
    private string $areaGestion;

    public function __construct(string $nombre, string $documento, string $correoElectronico, string $areaGestion)
    {
        parent::__construct($nombre, $documento, $correoElectronico);
        $this->areaGestion = $areaGestion;
    }

    public function gestionarProcesos(): string
    {
        return "Gestionando procesos del área de: " . $this->areaGestion;
    }

    public function mostrarInfo(): string
    {
        return parent::mostrarInfo() . " | Rol: Administrativo | Área: {$this->areaGestion}";
    }
}