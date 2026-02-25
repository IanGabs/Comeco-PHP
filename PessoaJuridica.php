<?php
class PessoaJuridica extends Pessoa{

    private $cnpj;

    function __construct($nome, $endereco, $cnpj)
    {
        parent::__construct($nome, $endereco);
        $this->cnpj = $cnpj;
    }

    function set_cnpj($cnpj)
    {
        $this->cnpj = $cnpj;
    }

    function get_cnpj()
    {
        return($this->cnpj);
    }

    function imprimir()
    {
        $dados = parent::imprimir();
        return($dados . " CPF: " . $this->cpf . "<br>");
    }
}
?>