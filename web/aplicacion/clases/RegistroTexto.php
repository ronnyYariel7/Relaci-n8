<?php

/**
 * Esta
* clase guardará una cadena y una fecha/hora (datetime). 
 */
class RegistroTexto{
    //Propiedades
    private string $_cadena;
    private DateTime $_fechaHora;


    public function __construct(string $cadena)
    {
        $this->_cadena=$cadena;
        $this->_fechaHora=new DateTime();
    }

    /**
     * Métodos Getters
     *
     */
    public function getCadena(){return $this->_cadena;}
    public function getFechaHora(){return $this->_fechaHora;}


    /**
     * Método toString
     */

    public function __toString()
    {
        return $this->getCadena()." | Registro:".$this->getFechaHora()->format("Y-m-d H:i:s");;
    }
}