<?php
    // Configuracoes basicas para a conexao com o banco de dados
    $host = "localhost";
    $db = "ProjetoFinal";
    $user = "root";
    $pass = "";
    $charset = "utf8mb4";

    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";

    // outras opcoes
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // define que todo erro sera lançado uma PDOException
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC // define que por padrão os dados serão retornados como assoc (array associativo)
    ];

    // tenta fazer a conexao com o banco de dados
    try{
        $pdo = new PDO($dsn, $user, $pass, $options);
    }
    catch (PDOException $e){
        die("Erro ao conectar no banco: " . $e->getMessage());
    }
?>