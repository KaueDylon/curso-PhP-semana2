<?php

enum Pagamento: string {
    case Pix = '0.5';
    case Cartao = '0.1';

    Case Boleto = '0.2';
}