<?php function render_cart_page(){ ?>

<!Doctype html>
<html>
	<head>
        <title>Brisa do Sul - Carrinho</title>
        <meta charset="UTF-8">  
        <link rel="stylesheet" type="text/css" href="assets/css/cartstyle.css">
        <link rel="icon" href="img/logo.png" type="image/x-icon">
	</head>
	<body>
        <a href="/home?action=home"><img id="logo" src="img/logo.png" alt="logo brisa do sul"></a>
        <header>
            <h1 id="titulo-loja">BRISA DO SUL</h1>
            <h1 id="titulo-menu">CARRINHO</h1>
            <div id="campo-menu">
                <p>Conclua seu pedido</p>
            </div>

            <a href="/home?action=home" id="botao-voltar" title="Continuar comprando">
                <img src="img/seta.png">
                Continuar comprando
            </a>

            <div id="campo-botoes">
                <ul>
                    <li><a href="/?action=logout" onclick="return confirm('Tem certeza que deseja sair da sua conta?')">Sair</a></li>
                </ul>
            </div>
        </header>
        <hr id="divisoria">
        <a href="/?action=address_page" id="botao-concluir" title="Concluir pedido">
            Concluir pedido
            <img src="img/seta.png" alt="icone seta botao">
        </a>
        <main>

            <?php foreach($_SESSION["user"]["cart"] as $item){ ?>

                <?php 
                    switch ($item["category"]){
                        case "Sorvete":
                            $img_path = "img/sorvete.jpeg";
                            break;
                        case "Milkshake":
                            $img_path = "img/milkshake.png";
                            break;
                        case "Açaí":
                            $img_path = "img/acai.jpeg";
                            break;
                        case "Paleta Mexicana":
                            $img_path = "img/paleta.jpg";
                            break;
                    }    
                ?>

                <div class="item">
                    <div class="area-img-nome">
                        <img class="img-produto" src="<?= $img_path ?>">
                        <div class="nome-item"><?= $item["name"] ?></div>
                    </div>

                    <div class="area-botoes">
                        
                        <div class="botao-quant">
                            <form action="/?action=update_quant" method="POST">
                                <input type="hidden" name="item_name" value="<?= $item['name'] ?>">
                                <input type="hidden" name="op" value="increase">
                                <button type="submit" class="botao-item botao-quant">
                                    <img class="img-seta cima" src="img/seta2up.png" title="Aumentar quantidade">
                                </button>
                            </form>
    
                            <span><?= $item['quant'] ?></span>
    
                            <form action="/?action=update_quant" method="POST">
                                <input type="hidden" name="item_name" value="<?= $item['name'] ?>">
                                <input type="hidden" name="op" value="decrease">
                                <button type="submit" class="botao-item botao-quant">
                                    <img class="img-seta baixo" src="img/seta2down.png" title="Diminuir quantidade">
                                </button>
                            </form>
                        </div>
    
                        <!-- transforma numero com 2 casas decimais, além de trocar o ponto por virgula -->
                        <span class="preco">Preço: R$ <?= str_replace(".", ",", number_format($item['unit_price'] * $item['quant'], 2, '.', '')) ?></span>
    
                        <form action="/?action=delete_item" method="POST">
                            <input type="hidden" name="item_name" value="<?= $item['name'] ?>">
                            <button type="submit" class="botao-item botao-excluir" title="Excluir pedido">
                                <img src="img/lixeira.png">
                            </button>
                        </form>
                        

                    </div>
                    
                </div>

            <?php } ?>

            <div id="subtotal">SUBTOTAL: </div>

        </main>

        <script>
            function subtotal(){
                const subtotal = document.getElementById("subtotal");
                // todos os itens no carrinho
                const items = [...document.getElementsByClassName("item")];

                let soma = 0;
                // para cada item, pegar seu preço (total com a quantidade) e somar com let soma
                items.forEach(item => {
                    let preco = item.querySelector(".area-botoes .preco").innerText.split("R$ ")[1].replace(",", ".");
                    let valor = parseFloat(preco);

                    soma += valor;
                });

                let novoValor = soma.toFixed(2);

                // transformar o texto de SUBTOTAL com o novo preço
                subtotal.innerHTML = "SUBTOTAL: &nbsp;R$ ".concat(novoValor.replace(".", ","));
            }

            // chama a função ao carregar a pagina
            document.addEventListener('DOMContentLoaded', subtotal);
        </script>
            
    </body>
</html>

<?php } ?>