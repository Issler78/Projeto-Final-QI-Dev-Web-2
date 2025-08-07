<?php function render_op_products_page($menu){ ?>

<!Doctype html>
<html>
	<head>
        <title>Brisa do Sul - Menu de Copos</title> <!-- Mudar no PHP no futuro -->
        <meta charset="UTF-8">
        <link rel="stylesheet" type="text/css" href="assets/css/productsstyle.css">
        <link rel="icon" href="img/logo.png" type="image/x-icon">
	</head>
	<body>
        <a href="/home?action=home"><img id="logo" src="img/logo.png" alt="logo brisa do sul"></a>
        <header>
            <h1 id="titulo-loja">BRISA DO SUL</h1>
            <h1 id="titulo-menu">MENU</h1>
            <div id="campo-menu">
                <p><?= ucwords($menu) ?></p>
            </div>
            <div id="campo-botoes">
                <ul>
                    <li><a href="/?action=logout" onclick="return confirm('Tem certeza que deseja sair da sua conta?')">Sair</a></li>
                </ul>
            </div>
            <a href="javascript:history.back()"><img id="voltar" src="img/seta.png" alt="seta voltar"></a>
            <a href="/?action=cart"><img id="carrinho-icone" src="img/carrinhoicone.png" alt="icone carrinho de compras"></a>
        </header>
        <hr id="divisoria">
        <main>

            <h2 id="instrucao-titulo">Primeiro, selecione qual copo você deseja:</h2>

            <div class="linha">
                <div class="opcao" title="Escolher">
                    <a href="/?action=menu&menu=<?= $menu ?>&copo=330ml">
                        <img src="img/copo<?= ($menu == "milkshakes") ? "milk.png" : "acai.jpeg" ?>" alt="copo 330ml">
                        <div class="produto">Copo 330ml</div>
                    </a>
                    <div class="preco">R$ 12,99</div>
                </div>
                <div class="opcao" title="Escolher">
                    <a href="/?action=menu&menu=<?= $menu ?>&copo=500ml">
                        <img src="img/copo<?= ($menu == "milkshakes") ? "milk.png" : "acai.jpeg" ?>" alt="copo 330ml">
                        <div class="produto">Copo 500ml</div>
                    </a>
                    <div class="preco">R$ 17,99</div>
                </div> 
            </div>
            
        </main>
    </body>
</html>

<?php } ?>