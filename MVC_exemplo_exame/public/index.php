<?php
session_start();    // Empregado no controlador ao engadir alumnos

// LEMBRAR QUITAR ISTO CANDO FUNCIONE
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once($_SERVER['DOCUMENT_ROOT'] . '/UD5/MVC_exemplo_exame/controlador/controlador_alumnos.php');
// require_once __DIR__ . '/UD5/MVC_EXEMPLO_EXAME/controlador/controlador_alumnos.php';

use controladores\ControladorAlumnos;

if(!isset($_GET['paxina'])){
    die(('É necesario cargar unha páxina na url da forma paxina=alumno|profesor'));
}

switch($_GET['paxina']){
    case 'alumno':

        ControladorAlumnos::amosarAlumnos();
        break;
    case 'profesor':

        print("PAXINA PROFESOR NON PREPARADA");
        break;
    case 'alta_alumno':

        print("PAXINA ALTA ALUMNO NON PREPARADA");
        break;
    default:
        print("PAXINA NON PREPARADA");
}