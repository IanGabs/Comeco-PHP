<?php
class Pessoa{

    private $nome;
    private $endereco;

    function __construct($nome, $endereco){
        $this->nome = $nome;
        $this->endereco = $endereco;
    }

    function setNome($nome){
        $this->nome = $nome;
    }

    function getNome(){
        return $this->nome;
    }

    function setEndereco($endereco){
        $this->endereco = $endereco;
    }

    function getEndereco(){
        return $this->endereco;
    }

    function imprimir(){
        return("Nome: " . $this->nome ." Endereço " . $this->endereco);
    }
}
?>