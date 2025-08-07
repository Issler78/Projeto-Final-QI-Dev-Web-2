<?php

namespace App\Controllers;

require_once __DIR__ . "/../View/formpurchase.php";
require_once __DIR__ . "/../View/finalmessage.php";
require_once __DIR__ . "/../Model/Purchase.php";

use App\Model\Purchase;
use DateTimeZone;

class PurchaseController{
    public function index(){
        // recupera o carrinho da sessao do usuario
        $cart_items = $_SESSION["user"]["cart"];

        // array_reduce = reduz o array para um unico valor
        // para cada item do array (cart_items), faz uma função que, soma ao $soma_total com base no preço unitario * quantidade + valor frete
        $subtotal = array_reduce($cart_items, fn($soma_total, $item) => $soma_total + ($item['unit_price'] * $item['quant']), 0) + 5;

        return render_purchase_page($cart_items, $subtotal);
    }

    public function store($data){

        // definindo todas as variaveis para salvar a compra no banco de dados
        $values = [
            "user_id" => $_SESSION["user"]["user_id"],
            "datetime" => $this->get_datetime(),
            "payment_status" => "Não Pago",
            "subtotal" => $data["subtotal"],
            "payment_method" => $data["payment_method"],
        ];

        // funcao para salvar a compra
        $purchase_id = Purchase::store(...$values);

        // percorre todo o carrinho da sessao e salva cada item da compra
        $products = $_SESSION["user"]["cart"];
        foreach ($products as $product){
            $this->store_items($purchase_id, $product);
        }

        // reseta o carrinho da sessao
        $_SESSION["user"]["cart"] = [];

        return render_final_page();
    }
    

    
    private function store_items($purchase_id, $product){
        // definindo todas as variaveis para salvar o item da compra no banco de dados
        $values = [
            "purchase_id" => $purchase_id,
            "product_id" => $product["product_id"],
            "complements" => json_encode($product["complements"], JSON_UNESCAPED_UNICODE),
            "quantity" => $product["quant"],
            "unit_price" => $product["unit_price"]
        ];

        // funcao para salvar os items
        Purchase::storeItems(...$values);
    }

    private function get_datetime(){
        $timezone = new DateTimeZone("America/Sao_Paulo");
        $datetime = date_create("now", $timezone);

        return date_format($datetime, "Y-m-d H:i:s");
    }
}

?>