<?php
namespace App\Model;

// inclui "no mesmo arquivo" os seguintes arquivos
require_once __DIR__ . "/../../config/database.php";

class Product{
    public static function getAll($category){
        global $pdo;

        // faz uma query para procurar todos os produtos com base em sua categoria e NÃO retornar os açaís bases
        $cmd = $pdo->prepare("SELECT * FROM products WHERE category = :category AND name NOT IN ('Açaí 330ml', 'Açaí 500ml');");
        // executa o comando com as variaveis dos valores
        $cmd->execute(["category" => $category]);

        return $cmd->fetchAll();
    }

    public static function store($name, $category, $price){
        global $pdo;

        // prepara o seguinte comando sql
        $cmd = $pdo->prepare("INSERT INTO products (name, category, price) VALUES (:name, :category, :price);");
        // executa o comando com as variaveis dos valores
        $cmd->execute(["name" => $name, "category" => $category, "price" => $price]);
    }

    public static function destroy($ids){
        global $pdo;

        // prepara o seguinte comando: deletar todos os produtos que os ids estão em - str_repeat retornara uma string (?,?,?) com base em quantos ids existem no array de ids
        $cmd = $pdo->prepare("DELETE FROM products WHERE id IN (" . str_repeat('?,', count($ids) - 1) . "?)");

        // execute() mapeia automaticamente os valores ? - com isso, executará com todos os ids
        $cmd->execute($ids);
    }

    public static function getAllByIds($ids){
        global $pdo;

        // prepara o seguinte comando: selecionar todos os produtos que os ids estão em - str_repeat retornara uma string (?,?,?) com base em quantos ids existem no array de ids
        $cmd = $pdo->prepare("SELECT * FROM products WHERE id IN (" . str_repeat('?,', count($ids) - 1) . "?)");

        // execute() mapeia automaticamente os valores ? - com isso, executará com todos os ids
        $cmd->execute($ids);

        // retornará todos os produtos encontrados
        return $cmd->fetchAll();
    }
}

?>