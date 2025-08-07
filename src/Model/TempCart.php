<?php
namespace App\Model;

// inclui "no mesmo arquivo" os seguintes arquivos
require_once __DIR__ . "/../../config/database.php";

class TempCart{
    public static function save($user_id, $cart){
        global $pdo;

        // se houver um user id já, mudará apenas o carrinho, se não houver, adicionará uma nova linha
        $cmd = $pdo->prepare("REPLACE INTO tempCarts (user_id, cart) VALUES (:user_id, :cart);");
        $cmd->execute(["user_id" => $user_id, "cart" => $cart]);
    }

    public static function getByUserId($user_id){
        global $pdo;

        // query para retornar o carrinho do usuario se houver
        $cmd = $pdo->prepare("SELECT * FROM tempCarts WHERE user_id = :user_id;");
        $cmd->execute(["user_id" => $user_id]);

        return $cmd->fetch($pdo::FETCH_ASSOC);
    }

    public static function destroy($user_id){
        global $pdo;

        // excluir carrinho temporario
        $cmd = $pdo->prepare("DELETE FROM tempCarts WHERE user_id = :user_id");
        $cmd->execute(["user_id" => $user_id]);
    }
}

?>