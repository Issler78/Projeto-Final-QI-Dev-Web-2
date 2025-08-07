<?php

// inclui "no mesmo arquivo" os seguintes arquivos
require_once __DIR__ . "/../src/Controller/UserController.php";
require_once __DIR__ . "/../src/Controller/ProductsController.php";
require_once __DIR__ . "/../src/Controller/PurchaseController.php";
require_once __DIR__ . "/../src/View/index.php";

use App\Controllers\UserController;
use App\Controllers\ProductsController;
use App\Controllers\PurchaseController;



// começa a sessão
session_start();

// cria o user controller
$UserController = new UserController();
$ProductsController = new ProductsController();
$PurchaseController = new PurchaseController();

// obtem a action, se não houver, define como index
$action = $_GET["action"] ?? "index";

// verifica qual action é e redireciona o usuario para a função desejada (MUDAR PARA ROTAS FUTURAMENTE)
switch ($action) {
    // "rotas" de usuario
    case "store":
        $UserController->store($_POST);
        break;
    case "login_page":
        $UserController->render_login_page();
        break;
    case "login":
        $UserController->login($_POST);
        break;
    case "logout":
        $UserController->logout();
        break;



    // "rotas" de produtos    
    case "home":
        if (!empty($_SESSION["user"])){
            index_render();
            break;
        }
        
        die("Usuário não está logado!");
    case "menu":
        if (!empty($_SESSION["user"])){
            if (isset($_GET["add_on_cart"]) && $_SERVER["REQUEST_METHOD"] == "POST"){
                $ProductsController->add_product_on_cart($_POST, $_GET["menu"]);
                break;
            }

            $ProductsController->index($_GET["menu"]);
            break;
        }

        die("Usuário não está logado!");
    case "createproduct":
        if (!empty($_SESSION["user"]) && $_SESSION["user"]["is_admin"] == true){
            $ProductsController->create();
            break;
        }

        die("Usuário não está logado ou não é o ADM!");

    case "store_product":
        if (!empty($_SESSION["user"]) && $_SESSION["user"]["is_admin"] == true){
            $ProductsController->store($_POST);
            break;
        }

        die("Usuário não está logado ou não é o ADM!");

    case "delete_products":
        if (!empty($_SESSION["user"]) && $_SESSION["user"]["is_admin"] == true){

            $ProductsController->delete($_POST);
            break;
        }

        die("Usuário não está logado ou não é o ADM!");



    // "rota" carrinho
    case "cart":
        if (!empty($_SESSION["user"])){
            $ProductsController->cart_page();
            break;
        }

        die("Usuário não está logado!");
    
    case "delete_item":
        if (!empty($_SESSION["user"])){
            $ProductsController->delete_item_from_cart($_POST);
            break;
        }

        die("Usuário não está logado!");

    case "update_quant":
        if (!empty($_SESSION["user"])){
            $ProductsController->update_quant($_POST);
            break;
        }

        die("Usuário não está logado!");



    // "rota" endereço
    case "address_page":
        if (!empty($_SESSION["user"])){
            $UserController->address_render_page();
            break;
        }

        die("Usuário não está logado!");

    case "save_address":
        if (!empty($_SESSION["user"])){
            $UserController->save_address($_POST);
            break;
        }

        die("Usuário não está logado!");

    
    
    // "rota" compra
    case "purchase_page":
        if (!empty($_SESSION["user"]) && !empty($_SESSION["user"]["cart"])){
            $PurchaseController->index();
            break;
        }

        die("Usuário não está logado ou não possui um carrinho!");

    case "store_purchase":
        if (!empty($_SESSION["user"]) && !empty($_SESSION["user"]["cart"])){
            $PurchaseController->store($_POST);
            break;
        }

        die("Usuário não está logado ou não possui um carrinho!");



    // "rota" padrão - tela de cadastrar
    default:
        if (empty($_SESSION["user"])){
            $UserController->index(); // rota para a tela de cadastro
            break;
        }

        header("Location: /home?action=home");
}

?>