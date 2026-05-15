<?php

class CarrinhoProduto
{
    public function __construct(
        private Produto $produto,
        private int $quantidade,
    )
    {}

    public function subtotal(): float
    {
        return $this->produto->getPreco(); // * $this->quantidade;
    }

    public function getQuantidade(): int{
        return $this->quantidade;
    }

    public function getProduto(): Produto{
        return $this->produto;
    }

    public function __toString(): string
    {
        return $this->produto .
        " | Quantidade:  {$this->quantidade} ".
        " | Preço: {$this->subtotal()} ";
    }
}