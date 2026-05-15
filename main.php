<?php

include "Carrinho.php";
include "CarrinhoProduto.php";
include "Produto.php";
include "EnumPagamento.php";
include "EstoqueException.php";

$produto1 = new Produto("Mouse", 10, 10);
$produto2 = new Produto("Teclado", 15, 10);

$itens = [ ];

//$itensCart1 = new CarrinhoProduto($produto1, 2);
//$itensCart2 = new CarrinhoProduto($produto2, 3);

$cart = new Carrinho($itens);


$cart->adicionarProduto($produto2, 1); //30

try {
    $cart->adicionarProduto($produto1, 1); //10
} catch (EstoqueException $e){
    echo $e->getMessage();
}


echo $cart;
echo "Valor Total : R$ " . $cart->totalPreco(Pagamento::Pix);

