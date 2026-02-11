<?php 

namespace modelos;




class Alumno extends Persona implements Revisar{

    private string $curso;

    public function __construct(string $nome, string $email)
    {
         parent::__construct($nome, $email);

         
    }


}


