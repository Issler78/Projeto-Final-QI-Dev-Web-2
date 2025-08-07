<?php

namespace App\Controllers;

// inclui "no mesmo arquivo" os seguintes arquivos
require_once __DIR__ . "/../Model/User.php";
require_once __DIR__ . "/../Model/TempCart.php";
require_once __DIR__ . "/../View/login-signup.php";
require_once __DIR__ . "/../View/formaddress.php";

use App\Model\User;
use App\Model\TempCart;
use Exception;
use PDOException;
use Throwable;

class UserController{
    public function index(){
        // retorna a view de cadastrar usuario
        return render_signup();
    }
    
    public function store($data){
        // verifica se nenhum campo esta vazio
        if (!empty($data["name"]) && !empty($data["email"]) && !empty($data["number_phone"]) && !empty($data["password"])){
            // tenta criar um novo usuario
            try{
                // manda os campos com um array associativo (chaves do array são passados como parametros para a outra função)
                User::store(...$data); // ["email" => "email@gmail.com"] - $data["email"], $data["number_phone"]
                
                // redireciona para a view de login
                $this->render_login_page();
            } 
            catch (PDOException $e){
                die("Erro ao tentar criar usuário: $e");
            }
        }
    }

    public function render_login_page(){
        // retorna a pagina de login
        return render_login();
    }

    public function login($data) {
        // obtem os campos digitados pelo usuario
        $email = $data["email"];
        $senha = $data["password"];

        // tenta rodar o seguinte codigo
        try{
            // tenta encontrar o usuario a partir do email
            $user = User::findByEmail($email);

            // se usuario nao foi encontrado
            if ($user == false){
                throw new Exception();
            }

            // tenta achar o carrinho do usuario se houver
            $cart = TempCart::getByUserId($user["id"]);

            // se achar o usuario e a senha (do campo digitado) estiver certa (que persiste no banco)
            if (!empty($user) && $senha == $user["password"]){
                // define o user da sessao com o id do usuario encontrado e se ele é adm, alem de recuperar o carrinho da sessao anterior (se nao houver, será um array vazio)
                $_SESSION["user"] = [
                    "user_id" => $user["id"],
                    "is_admin" => $user["is_admin"],
                    "cart" => (!empty($cart)) ? json_decode($cart["cart"], true) : []
                ];

                // excluir o carrinho temporario
                TempCart::destroy($user["id"]);

                // redireciona para a rota home com a action home
                header("Location: /home?action=home");
            }
            else{
                throw new Exception();
            }
        }
        catch (Throwable|Exception|PDOException $e){
            // Define a mensagem de erro que aparecerá
            $_SESSION["error"] = "Usuário ou senha estão incorretos.";

            // redireciona o usuário para de volta a tela de login
            header("Location: /?action=login_page");
        }
        
    }

    public function logout(){
        // começa a sessao
        session_start();


        // logica para salvar o carrinho temporario no banco de dados

        // se houver o carrinho na sessao, salvar na tabela temporariamente
        $cart = (!empty($_SESSION["user"]["cart"])) ? $_SESSION["user"]["cart"] : [];

        if (!empty($cart)){
            TempCart::save($_SESSION["user"]["user_id"], json_encode($cart, JSON_UNESCAPED_UNICODE));
        }



        // deleta a sessao atual
        unset($_SESSION["user"]);
        // redireciona o usuario para a pagina de login
        header("Location: /?action=login_page");
    }


    
    // funcoes para endereço
    public function address_render_page(){
        $user = User::findOne($_SESSION["user"]["user_id"]);
        $user_address = $user["address"];

        $address = null;
        // verifica se o usuario possui um endereco salvo
        if (!empty($user) && $user_address != null){
            $address = $user_address;
        }

        return render_address_page($address);
    }

    public function save_address($data){
        // recuperar o input de endereço
        $address = $data["address"];

        // salvar no banco de dados o endereço do usuario
        User::saveAddress($address, $_SESSION["user"]["user_id"]);

        header("Location: /?action=address_page");
    }
}

?>