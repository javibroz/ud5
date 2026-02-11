<?php

namespace controladores;

require_once($_SERVER['DOCUMENT_ROOT'] . '/UD5/MVC_exemplo_exame/modelos/Alumno.php');
use modelos\Alumno;

class ControladorAlumnos{


    public static function amosarAlumnos(): void {
        $listadoAlumnos = Alumno::getAlumnos(); // Esta variable a emprega a vista para obter os datos. Poderíamos enviala nunha variable de session
        $numAlumnos = Alumno::getNumParticipantes();
        
        include($_SERVER['DOCUMENT_ROOT'] . '/UD5/MVC_exemplo_exame/vistas/listado_alumnos.php');


    }
    /**
     * Engade un alumno á base de datos.
     *
     * Este método recibe os datos do formulario, crea un obxecto alumno 
     * e tenta inserilo na base de datos.
     *
     * @param array $form_datos Array asociativo cos datos do alumno.
     * 
     */
    public static function addAlumno(array $form_datos) {
        unset($_SESSION['erro']);  // Limpo erros anteriores
        unset($_SESSION['mensaxe']);  // Limpo mensaxes anteriores

        // Primeiro fariamos a validación dos datos do formulario
        if( ($form_datos['nome_completo']==null) || ($form_datos['email']==null)
         || ($form_datos['curso']==null) ){
            $_SESSION['erro'] = 'Faltan datos obrigatorios do formulario';
            header('location: index.php?paxina=alumno'); // Teria que ter un include para amosar os erros
        }
        // Logo creamos un obxecto da clase Alumnos con ditos datos 
        $alumno = new Alumno(
            $form_datos['nome_completo'],
            $form_datos['email'],
            $form_datos['curso']
        );
        // Mandamos crear o alumno na base de datos. 
        Alumno::addAlumno($alumno); // Non está posto como atributo o id do alumno, pero realmente a clase Alumno ten que correspondarse coa táboa Alumno da base de datos.
        // Rediriximos á páxia de listado de alumnos
        $_SESSION['mensaxe'] = 'Alumno engadido correctamente';
        header('location: index.php?paxina=alumno');    // Tería que ter un include para amosar as mensaxes
       
    }

    /**
     * O pido no exame, peron isto realmente xa o temos na clase Alumno. 
     * O controlado amosa vistas e procesa datos....
     */
    public static function getNumParticipantes(){
        return Alumno::getNumParticipantes();
    }


}
