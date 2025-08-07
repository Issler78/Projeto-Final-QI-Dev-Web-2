<?php function index_render() { ?>

<!Doctype html>
<html>
	<head>
        <title>Brisa do Sul</title>
        <meta charset="UTF-8">
        <meta name="Author" content="Gabi e Matheus">
        <meta name="description" content="Brisa do Sul é uma sorveteria que oferece sabores artesanais e refrescantes, perfeitos para todos os momentos. Um lugar leve, doce e cheio de sabor!">
        <meta name="keywords" content="Sorvete, Milk shake, Açaí, Paleta mexicana, Sorveteria, Sabores, Copo, Gelado, Delivery">
        <link rel="icon" href="img/logo.png" type="image/x-icon">
        <meta name="robots" content="noindex">
        <meta name="robots" content="nofollow">
        <meta name="robots" content="noindex,nofollow">
        <link rel="stylesheet" type="text/css" href="assets/css/style.css">
	</head>
	<body>
        <a href="/home?action=home"><img id="logo" src="img/logo.png" alt="logo brisa do sul"></a>
        <header>
            <h1 id="titulo-loja">BRISA DO SUL</h1>
            <h1 id="titulo-menu">MENU</h1>
            <div id="campo-menu">
                <p>Faça seu pedido</p>
            </div>
            <div id="campo-botoes">
                <ul>
                    <li><a href="/?action=logout" onclick="return confirm('Tem certeza que deseja sair da sua conta?')">Sair</a></li>
                </ul>
            </div>

            <?php if ($_SESSION["user"]["is_admin"] == true){ ?>
                <div id="botao-criar-produto" title="Adicionar novo produto">
                    <a href="/?action=createproduct">+ &nbsp;Produto</a>
                </div>
            <?php } ?>

            <a href="/?action=cart"><img id="carrinho-icone" src="img/carrinhoicone.png" alt="icone carrinho de compras"></a>
        </header>
        <hr id="divisoria">
        <main>
            <!-- Após o PHP, mudar o link das opções - com PHP, será necessário apenas uma tela de produtos e opproducts e, no back-end, é onde será mudado as opções com base em qual rota/link o usuário está -->
            <div class="linha">
                <div class="opcao">
                    <a href="/?action=menu&menu=sorvetes">
                        <img src="img/op1sorvete.jpg" alt="Imagem com sorvetes">
                        <div class="produto">SORVETES</div>
                    </a>
                </div>
                <div class="opcao">
                    <a href="/?action=menu&menu=açaís">
                        <img src="img/op2acai.jpg" alt="Imagem com açai">
                        <div class="produto">AÇAÍS</div>
                    </a>
                </div>     
            </div>
            <div class="linha">
                <div class="opcao">
                    <a href="/?action=menu&menu=milkshakes">
                        <img src="img/op3milk.jpg" alt="Imagem com milkshake">
                        <div class="produto">MILK SHAKES</div>
                    </a>
                </div>
                <div class="opcao">
                    <a href="/?action=menu&menu=paletas">
                        <img src="img/op4paletas.jpg" alt="Imagem com paletas mexicanas">
                        <div class="produto">PALETAS MEXICANAS</div>
                    </a>
                </div>     
            </div>
            
        </main>
    </body>
</html>

<?php } ?>