<?php

namespace App\Controllers;

// inclui "no mesmo arquivo" os seguintes arquivos
require_once __DIR__ . "/../Model/Product.php";

// views
require_once __DIR__ . "/../View/products.php";
require_once __DIR__ . "/../View/opproducts.php";
require_once __DIR__ . "/../View/formproduct.php";
require_once __DIR__ . "/../View/carrinho.php";

use App\Model\Product;
use Exception;

class ProductsController{
    public function index($menu){
        // qual menu é
        switch ($menu){
            case "sorvetes":
                $products = Product::getAll("Sorvete");
                $img_path = "img/sorvete.jpeg";
                break;
            case "milkshakes":
                // nesse caso onde é preciso de alguma opção (copo), verifica se ela já foi selecionada
                if (empty($_GET["copo"])){
                    return render_op_products_page($menu);
                }

                $img_path = "img/milkshake.png";
                $products = Product::getAll("Milkshake");
                break;
            case "açaís":
                // nesse caso onde é preciso de alguma opção (copo), verifica se ela já foi selecionada
                if (empty($_GET["copo"])){
                    return render_op_products_page($menu);
                }

                $img_path = "img/acai.jpeg";
                $products = Product::getAll("Açaí");
                break;
            case "paletas":
                $img_path = "img/paleta.jpg";
                $products = Product::getAll("Paleta Mexicana");
                break;
        }

        render_page($products, $menu, $img_path);
    }

    public function create(){
        return render_form();
    }

    public function store($data){
        // verifica se os campos nao estao vazios
        if (!empty($data["name"]) && !empty($data["category"]) && !empty($data["price"])){
            // converte o valor price para um valor compativel com DECIMAL do SQL
            $data["price"] = $data["price"].str_replace(",", ".", "");
            $data["price"] = number_format((float) $data["price"], 2, ".", "");

            // salva o produto no banco de dados
            Product::store(...$data);

            // notifica o usuario de que o produto foi criado com sucesso
            $_SESSION["success"] = "Produto criado com sucesso!"; 
            header("Location: /?action=createproduct");
        }
    }

    public function delete($ids){
        // verifica se ids não é vazio
        if (!empty($ids)){
            // transforma a string em um array de strings - "3,4,5" = ["3", "4", "5"]
            $ids_arr = explode(",", $ids["produtos"]);
            // mapeia o array e transforma todos os valores do array em numeros inteiros
            $ids_arr = array_map("intval", $ids_arr);

            Product::destroy($ids_arr);

            // FAZER UM ALERTA AO USUARIO AQUI

            // http_referer = pagina que o usuario veio
            header("Location: " . $_SERVER["HTTP_REFERER"]);
        }
        else{
            // ? - tlvz mudar
            die("Nenhum produto selecionado");
        }
        
    }



    // funções para o carrinho
    public function add_product_on_cart($ids, $menu){
        // verifica se ids não é vazio
        if (!empty($ids)){

            // transforma a string em um array de strings - "3,4,5" = ["3", "4", "5"]
            $ids_arr = explode(",", $ids["ids"]);
            // mapeia o array e transforma todos os valores do array em numeros inteiros
            $ids_arr = array_map("intval", $ids_arr);


            // procurar todos os produtos listados no array de ids (o array é pelo fato do açai ser possivel ter mais que um complemento)
            $products = Product::getAllByIds($ids_arr);
            try{
                if (!empty($products)){
                    $user = $_SESSION["user"];

                    // verifica se já não existe um carrinho na session, se não existe, cria um
                    if (!isset($user["cart"])){
                        $user["cart"] = [];
                    }

                    $product_id = 0;
                    $complements = [];

                    // DEFINIÇÃO DO NOME (e aproveitar para os complementos)
                    if ($menu == "açaís"){

                        // linha para verificar se o copo é de 330ml, se sim, o id = 1 (id do acai base de 330ml) se nao = 2 (id do acai base de 500ml)
                        $product_id = ($_GET["copo"] == "330ml") ? 1 : 2;

                        $final_name = "Açaí com: ";
                        $category = "Açaí";
                        $i = 0;
                        
                        // percorre todos os produtos (no caso do açaí, complementos e, cria um novo nome para ele com base nos complementos)
                        foreach ($products as $product){
                            $i++;
                            $complement = $product["name"];
                            array_push($complements, $complement);

                            $final_name .= $complement;
                            if ($i < count($products)){
                                $final_name .= " - ";
                            }
                        }
                    }
                    else{
                        $product_id = $products[0]["id"];
                        $final_name = $products[0]["name"];
                        $category = $products[0]["category"];
                    }



                    // DEFINIÇÃO DO PRECO
                    if ($menu == "sorvetes" || $menu == "paletas"){
                        $unit_price = $products[0]["price"];
                    }
                    else{
                        // PREÇO UNITARIO DOS COPOS
                        if (isset($_GET["copo"])){
                            if ($_GET["copo"] == "500ml"){
                                $final_name .= " | 500ml";
                                $unit_price = 17.99;
                            }
                            elseif($_GET["copo"] == "330ml"){
                                $final_name .= " | 330ml";
                                $unit_price = 12.99;
                            }
                        }
                    }



                    // DEFINIÇÃO FINAL DO PRODUTO QUE FICARA NO CARRINHO
                    $value = [
                        "product_id" => $product_id,
                        "name" => $final_name,
                        "category" => $category,
                        "complements" => $complements,
                        "quant" => 1,
                        "unit_price" => $unit_price,
                    ];



                    // verifica se já não existe o produto no carrinho, se existir, adiciona + 1 na quantidade
                    $index = null;
                    foreach ($user["cart"] as $key => $item){
                        if ($item["name"] == $final_name){
                            $index = $key;
                            break;
                        }
                    }

                    if ($index == null){
                        array_push($user["cart"], $value);
                    }
                    else{
                        $user["cart"][$index]["quant"]++;
                    }



                    // adiciona na sessao
                    $_SESSION["user"] = $user;
                }
            }
            catch (Exception $e){
                // ? - tlvz mudar
                die("Ocorreu um erro ao tentar salvar o produto no carrinho: $e");
            }
            
            // FAZER UM ALERTA AO USUARIO AQUI

            header("Location: /?action=cart");
        }
        else{
            // ? - tlvz mudar
            die("Nenhum produto selecionado");
        }
    }

    public function delete_item_from_cart($item){
        // recuperar o nome do item (input hidden)
        $name = $_POST["item_name"];

        // recuperar o carrinho da sessao
        $cart = (!empty($_SESSION["user"]["cart"])) ? $_SESSION["user"]["cart"] : [];

        if (!empty($cart)){
            // percorre o array do carrinho como chave => valor
            foreach ($cart as $index => $item){
                // verifica se o nome do input é o item atual
                if ($name == $item["name"]){
                    // deleta o item com base em seu index
                    unset($_SESSION["user"]["cart"][$index]);

                    // indexa o array novamente (reordena)
                    $_SESSION["user"]["cart"] = array_values($_SESSION["user"]["cart"]);
                }
            }

            // http_referer = pagina que o usuario veio
            header("Location: " . $_SERVER["HTTP_REFERER"]);
        }
    }

    public function update_quant($data){
        $itemName = $data["item_name"];
        $op = $data["op"];

        foreach ($_SESSION["user"]["cart"] as $index => $item){
            if ($itemName == $item["name"]){
                if ($op == "increase" && $item["quant"] < 99){
                    $_SESSION["user"]["cart"][$index]["quant"]++;
                }
                elseif ($op == "decrease" && $item["quant"] > 1){
                    $_SESSION["user"]["cart"][$index]["quant"]--;
                }
            }
        }

        header("Location: /?action=cart");
        exit();
    }

    public function cart_page(){
        return render_cart_page();
    }
} 