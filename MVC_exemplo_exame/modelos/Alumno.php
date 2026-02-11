<?php

namespace modelos;

require_once($_SERVER['DOCUMENT_ROOT'] . '/UD5/MVC_exemplo_exame/interfaces/interfaces_proxecto.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/UD5/MVC_exemplo_exame/database/acceso_datos.php'); 
require_once($_SERVER['DOCUMENT_ROOT'] . '/UD5/MVC_exemplo_exame/modelos/Persona.php');


use database\AccesoDatos;
use interfaces\Revisar;
use modelos\Persona;

/**
 * Clase que representa un alumno
 *  @package modelos
 */

class Alumno extends Persona implements Revisar{

    /**
     * Curso do alumno
    * @var string
     */
    private string $curso;

    /**
     * Constructor. Crea un novo obxecto alumno
     *  @param string $titulo, string $email, string $curso
     *  @return void
     */
    function __construct(string $nome,string $email,string $curso){
        parent::__construct($nome,$email);
        $this->curso = $curso;
    }

    /**
     * Veritica que os atributos teñan un valor
     *  @return bool  true/false os atributos teñen valor
     */
    function revisarDatos(): bool{
        if(($this->curso==null) || ($this->nome_completo==null) 
        ||($this->email==null)) return false;

        return true;
    }

    /**
     * ASigna un curso a un alumno sempre que sexa diferente ao actual
     *  @param string $valor Novo curso a asignar
     *  @return bool  true/false o curso foi cambiado
     */
    function setCurso($valor): bool{
        if($valor==$this->curso) return false;
        $this->curso = $valor;
        return true;
    }

    /**
     * Obten o curso do alumno
     *  @return string Nome do curso do alumno
     */
    function getCurso(): int{
        return $this->curso;
    }

    /**
     * Obtén a lista dos alumnos
     *  @return array coa lista de obxectos alumnos
     */
    public static function getAlumnos(): array {
        // ACCEDERÍAMOS Á BASE DE DATOS A BUSCAR A INFORMACION
        $conex = AccesoDatos::obterConexion();
        $ordeSQL = "SELECT * FROM ALUMNO ORDER BY nome";
        $datos = AccesoDatos::executarSQL($ordeSQL);
        //  Como non accedemos simulamos que a orde anterior devolve os datos. Teríamos que facer o fetch_assoc()
        $datos = [['nome' => 'angel','correo' => 'angel@gmail.com','curso' => '1 DAM'],
            ['nome' => 'ana','correo' => 'ana@gmail.com','curso' => '1 DAM'],
            ['nome' => 'luis','correo' => 'luis@gmail.com','curso' => '2 DAM']
         ];

        foreach($datos as $dato){
                $listaAlumnos[] = new Alumno($dato['nome'],$dato['correo'],$dato['curso']);            
        }         
        return $listaAlumnos;    // Devolvemos a lista de obxectos da clase Alumno
    }

    /**
     * Engade un novo alumno
     *  @param Alumno $alumno Os datos do alumno a engadir
     *  @return int id autoxerado ou -1
     */
    public static function addAlumno(Alumno $alumno): int{
        try{
            $conex = AccesoDatos::obterConexion();
            $ordeSQL = sprintf("INSERT INTO ALUMNO (nome,email,curso) VALUES (%s,%s,%d)",
                    $alumno->getNome(),$alumno->getEmail(),$alumno->getCurso());
            $resultado = AccesoDatos::executarSQL($ordeSQL);
            // AÑADIRIAMOS EL DATO A LA BASE DE DATOS
            // Si todo correcto poderíamos devolver o id autoxerado se fora o caso
            return 1;
        }
        catch(\Exception $e){
            return -1;
        }
       

    }


}

