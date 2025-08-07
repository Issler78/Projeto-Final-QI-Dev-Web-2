<?php 

namespace App\Model;

require_once __DIR__ . "/../../config/database.php";

class Purchase{
    public static function store($user_id, $datetime, $payment_status, $subtotal, $payment_method){
        // obtem a variavel criada no arquivo de config - variavel de conexao com o banco de dados
        global $pdo;

        // prepara o seguinte comando
        $cmd = $pdo->prepare("INSERT INTO purchases (user_id, date_time, payment_status, subtotal, payment_method) VALUES (:user_id, :date_time, :payment_status, :subtotal, :payment_method);");

        // executa ele com as variaveis = cria a compra
        $cmd->execute(["user_id" => $user_id, "date_time" => $datetime, "payment_status" => $payment_status, "subtotal" => $subtotal, "payment_method" => $payment_method]);

        // retorna o id do objeto criado
        return $pdo->lastInsertId();
    }

    public static function storeItems($purchase_id, $product_id, $complements, $quantity, $unit_price){
        // obtem a variavel criada no arquivo de config - variavel de conexao com o banco de dados
        global $pdo;

        // prepara o seguinte comando
        $cmd = $pdo->prepare("INSERT INTO purchaseItems (purchase_id, product_id, complements, quantity, unit_price) VALUES (:purchase_id, :product_id, :complements, :quantity, :unit_price);");

        // executa ele com as variaveis = cria a compra
        $cmd->execute(["purchase_id" => $purchase_id, "product_id" => $product_id, "complements" => $complements, "quantity" => $quantity, "unit_price" => $unit_price]);
    }
}

?>