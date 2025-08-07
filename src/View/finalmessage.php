<?php function render_final_page(){ ?>

<!DOCTYPE html>
<html>
<head>
    <title>Finalizar Compra - Brisa do Sul</title>
    <meta charset="UTF-8">
    <link rel="icon" href="img/logo.png" type="image/x-icon">
    <link rel="stylesheet" type="text/css" href="assets/css/finalmessage.css">
</head>
<body>
    <a href="/home?action=home"><img id="logo" src="img/logo.png" alt="logo brisa do sul"></a>
    <header>
        <h1 id="titulo-loja">BRISA DO SUL</h1>
        <div id="campo-menu">
            <p>Obrigado!</p>
        </div>
        <div id="campo-botoes">
            <ul>
                <li><a href="/?action=logout" onclick="return confirm('Tem certeza que deseja sair da sua conta?')">Sair</a></li>
            </ul>
        </div>
        <a href="/home?action=home"><img id="voltar" src="img/seta.png" alt="seta voltar"></a>
    </header>
    <hr id="divisoria">
    <main>

        <h2 id="instrucao-titulo">Obrigado pelo pedido! Acompanhe pelo seu WhatsApp o andamento do pedido ou tire qualquer dúvida.</h2>

    </main>

</body>
</html>

<?php } ?>