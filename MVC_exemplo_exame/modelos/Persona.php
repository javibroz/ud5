<?php

namespace modelos;


abstract class Persona{
    private static int $num_participantes=0;

    protected string $nome_completo;
    protected string $email;
    function __construct(string $nome,string $email){
        $this->nome_completo = $nome;
        $this->email = $email;

        Persona::$num_participantes++;
    }


    function __destruct(){
        Persona::$num_participantes--;
    }

    static function getNumParticipantes(): int{
        return Persona::$num_participantes;
    }

    function comprobarDatos(): bool{
        if(($this->email==null) ||($this->nome_completo==null)){
            return false;
        }
        return true;    
    }
    function getNome(): string{
        return $this->nome_completo;
    }
    function getEmail(): string{
        return $this->email;
    }

}

