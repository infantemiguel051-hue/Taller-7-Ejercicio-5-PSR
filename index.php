<?php

require_once __DIR__ ."/vendor/autoload.php";

use Controller\ControllerPlataforma;
use View\VistaPlataforma; 

$vista = new VistaPlataforma();
$controller = new ControllerPlataforma($vista);

$controller->inicializarDatos(); 