<?php

abstract class Persona2
{
    protected string $nome;
    protected string $email;

    protected static int $total_personas = 0;

    public function __construct(string $nome, string $email)
    {

        $this->nome = $nome;
        $this->email = $email;
        self::$total_personas++;
    }


    
}


