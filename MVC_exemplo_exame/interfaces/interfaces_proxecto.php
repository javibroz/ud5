<?php 

namespace interfaces;

interface Revisar{
    /**
     *  Toda clase que implemente esta interace ten que implementar o método que comproba se ten datos 
     *      Devolve false se hai algún atributo que teña valor null
     *              true en caso contrario
     */
    
    public function revisarDatos(): bool;
}