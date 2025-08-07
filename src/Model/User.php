<?php
namespace App\Model;

use Exception;
use PDOException;

// inclui "no mesmo arquivo" os seguintes arquivos
require_once __DIR__ . "/../../config/database.php";

class User{
    public static function store($name, $number_phone, $email, $password){
        // obtem a variavel criada no arquivo de config - variavel de conexao com o banco de dados
        global $pdo;

        // prepara o comando de criar um usuario
        $cmd = $pdo->prepare("INSERT INTO users (name, phone_number, email, password, is_admin) VALUES (:name, :phone_number, :email, :password, :is_admin);"); 
        // executa o comando com as variaveis dos valores
        $cmd->execute(["name" => $name, "phone_number" => $number_phone, "email" => $email, "password" => $password, "is_admin" => ($email == "admin@admin.com") ? true : false]);
    }

    public static function findOne($user_id){
        // obtem a variavel criada no arquivo de config - variavel de conexao com o banco de dados
        global $pdo;

        // tenta rodar o seguinte codigo
        try {
            // prepara o comando para achar um usuario com base em seu id
            $cmd = $pdo->prepare("SELECT * FROM users WHERE id = :user_id");
            // executa o comando com a variavel do email
            $cmd->execute(["user_id" => $user_id]);

            // retorna o usuario encontrado
            return $cmd->fetch($pdo::FETCH_ASSOC);
        }
        catch (PDOException $e){
            // Mudar para mensagem na tela dps
            echo("Erro ao tentar achar um usuário: " . $e->getMessage());
        }
    }

    public static function findByEmail($email){
        // obtem a variavel criada no arquivo de config - variavel de conexao com o banco de dados
        global $pdo;

        // tenta rodar o seguinte codigo
        try {
            // prepara o comando para achar um usuario com base em seu email
            $cmd = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            // executa o comando com a variavel do email
            $cmd->execute([$email]);

            // retorna o usuario encontrado
            return $cmd->fetch($pdo::FETCH_ASSOC);
        }
        catch (PDOException $e){
            return new Exception();
        }

    }

    public static function saveAddress($address, $user_id){
        // obtem a variavel criada no arquivo de config - variavel de conexao com o banco de dados
        global $pdo;

        // tenta rodar o seguinte codigo
        try{
            // prepara um comando para atualizar a coluna de endereço do usuario com base em seu id e depois executa
            $cmd = $pdo->prepare("UPDATE users SET address = :address WHERE id = :user_id");
            $cmd->execute(["address" => $address, "user_id" => $user_id]);
        }
        catch (PDOException $e){
            echo("Erro ao tentar salvar um endereço: " . $e->getMessage());
        }
    }
}

?>