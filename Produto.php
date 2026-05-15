<?php
class Produto{
    public function __construct(

    private string $nome,
    private float $preco,
    private int $estoque = 0
    ){}

    public function getNome() : string{
        return $this->nome;
    }

    public function getPreco() : float{
        return $this->preco;
    }

    public function getEstoque() : int{
        return $this->estoque;
    }

    public function __toString(): string
    {
        return $this->getNome();
    }
}