<?php
class PessoaFisica extends Pessoa{

    private $cpf;

    function __construct($nome, $endereco, $cpf){
        parent::__construct($nome, $endereco);
        $this->cpf = $cpf;
    }

    function setCpf($cpf){
        $this->cpf = $cpf;
    }

    function getCpf(){
        return $this->cpf;
    }

    function imprimir()
    {
        $dados = parent::imprimir();
        return($dados . "CPF: " . $this->cpf . "<br>");
    }
}
?>