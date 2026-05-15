<?php

declare(strict_types=1);
//class DomainException extends RuntimeException {}
class EstoqueException extends DomainException
{
    public function __construct(string $erro)
    {
        parent::__construct(" Erro: {$erro} \n");
    }

}