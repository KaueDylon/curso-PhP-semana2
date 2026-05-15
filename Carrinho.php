<?php
class Carrinho
{
    public function removerProduto(int $idProduto) : void{
        unset($this->itens[$idProduto]);

    }

    public function __construct(
        private array $itens = [],
        // private int $totalItens,
    ){}

    public function totalPreco(Pagamento $formaPagamento) : float{
        $total = 0;
        foreach ($this->itens as $produtos){
            $total += $produtos->getProduto()->getPreco() * $produtos->getQuantidade() ;      }

        $total = $total - ($total * (float)$formaPagamento->value);

       return  $total;
    }

    public function adicionarProduto(Produto $produto, int $quantidade) : void{

        if($produto->getEstoque() < $quantidade){
            throw new EstoqueException("Estoque do produto '> {$produto->getNome()} <' não é suficiente para o pedido.");
        }

        $this->itens[] = new CarrinhoProduto($produto, $quantidade) ;
//        $this->totalItens = count($this->itens);
    }

    public function listarCarrinho() : string{
        $concatenado = '';
        foreach ($this->itens as $produto){

            $concatenado .= $produto .PHP_EOL;
        }

        return $concatenado;

    }

    public function contarItens() : int{
        $totalItens = 0;
        $totalItens = count($this->itens);
        return $totalItens;
    }

    public function __toString() : string{

        return "Seu carrinho:". PHP_EOL ."{$this->listarCarrinho()}".
            PHP_EOL . "Total de Itens: ". $this->contarItens() . PHP_EOL ;

    }

}