<?php 

namespace modelos;

require_once($_SERVER['DOCUMENT_ROOT'] . '/UD5/MVC_exemplo_exame/interfaces/interfaces_proxecto.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/UD5/MVC_exemplo_exame/database/acceso_datos.php'); 
require_once($_SERVER['DOCUMENT_ROOT'] . '/UD5/MVC_exemplo_exame/modelos/Persona.php');

use database\AccesoDatos;
use interfaces\Revisar;

class Profesor extends Persona implements Revisar{

    private $nrp;
    private $anos_experiencia;

    function __construct(string $nome,string $email,string $nrp,int $anos){
        parent::__construct($nome,$email);
        $this->anos_experiencia = $anos;
        $this->nrp = $nrp;
    }

    function revisarDatos(): bool {
        if(($this->nrp==null) || ($this->anos_experiencia==null)|| ($this->nome_completo==null) 
           ||($this->email==null)) return false;

        return true;
    }

    function getNrp(): string{
        return $this->nrp;
    }
    function getAnos(): int{
        return $this->anos_experiencia;
    }
}
