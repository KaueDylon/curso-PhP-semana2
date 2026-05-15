<?php

enum Pagamento: string {
    case Pix = '0.5';
    case Cartao = '0.1';

    Case Boleto = '0.2';

    public function valor(): Float{

        return match($this){
            self::Pix => 0.05,
            self::Cartao => 0.1,
            self::Boleto => 0.12,

        };
    }
}