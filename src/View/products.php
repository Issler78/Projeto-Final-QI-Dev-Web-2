<?php 

require_once __DIR__ . "/../View/opproducts.php";
function render_page($products, $menu, $img_path){ ?>
<!Doctype html>
<html>
	<head>
        <title>Brisa do Sul - Menu de <?= ucwords(($menu == "paletas") ? "paletas mexicanas" : $menu) ?></title>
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
                <p><?= ucwords(($menu == "paletas") ? "paletas mexicanas" : $menu) ?></p>
            </div>
            <div id="campo-botoes">
                <ul>
                    <li><a href="/?action=logout" onclick="return confirm('Tem certeza que deseja sair da sua conta?')">Sair</a></li>
                </ul>
            </div>

            <!-- Verifica se o usuario é adm para aparecer o botao de excluir -->
            <?php if ($_SESSION["user"]["is_admin"] == true){ ?>
                <form id="form-exclusao" method="POST" action="/?action=delete_products&menu=<?= $menu ?>">
                    <input type="hidden" name="produtos" id="input-produtos-excluir">
                    <button id="botao-deletar-produto" type="submit" onclick="return send_ids_delete()" title="Deletar produto(s)">
                        Excluir produto(s)
                    </button>
                </form>
            <?php } ?>

            <a href="javascript:history.back()"><img id="voltar" src="img/seta.png" alt="seta voltar"></a>
            <a href="/?action=cart"><img id="carrinho-icone" src="img/carrinhoicone.png" alt="icone carrinho de compras"></a>
        </header>
        <hr id="divisoria">
        <main>

            <h2 id="instrucao-titulo">Escolha <?= ($menu == "açaís") ? "até 3 complementos" : "1 sabor"?>:</h2>



            <form action="<?= $_SERVER["REQUEST_URI"] ?>&add_on_cart=1" method="POST">
                <input type="hidden" name="ids" id="input-ids-carrinho">
                <button id="botao-add-carrinho" type="submit" onclick="return add_cart()" title="Adicionar no carrinho">
                    Adicionar no carrinho
                    <img src="img/seta.png" alt="icone seta botao">
                </button>
            </form>
            


            <?php

            // contador de itens (produtos)
            $contador = 0;
            foreach ($products as $product) {

                // abrir uma nova linha (nova div) a cada 3 produtos (ou no primeiro)
                if ($contador % 3 === 0) {
                    echo "<div class='linha'>";
                }
                ?>

                <div class="opcao" title="Adicionar no pedido" onclick="mudar_status(this)" data-id="<?= $product['id'] ?>">
                    <img src="<?= $img_path ?>" alt="imagem de <?= htmlspecialchars($product["name"]) ?>">
                    <div class="produto"><?= htmlspecialchars($product["name"]) ?></div>
                    <!-- verifica se o menu é de sorvetes ou de paletas -->
                    <?php if ($menu == "sorvetes" || $menu == "paletas"){ ?>
                        <div class="preco"><?= "R$: " . number_format((float)$product['price'], 2, ',', '.') ?></div>
                    <?php } ?>
                </div>

                <?php
                $contador++;

                // fechar a linha (div) após 3 produtos
                if ($contador % 3 === 0) {
                    echo "</div>";
                }
            }

            // verifica se a ultima linha tem menos de 3 itens, se sim, fecha a div
            if ($contador % 3 !== 0) {
                echo "</div>";
            }

            ?>

        </main>

        <script>
            // função para verificar se o botao de deletar pode aparecer ou não
            function change_delele_btn_visibility(){
                // todos os itens selecionados
                const selecionados = document.querySelectorAll('.filtro');
                const botao = document.getElementById('botao-deletar-produto');

                // verifica se é maior que 0 o numero de selecionados
                if (selecionados.length > 0) {
                    // faz aparecer o botao
                    botao.style.display = "inline-block";
                } else {
                    // faz desaparecer o botao
                    botao.style.display = "none";
                }
            }

            // função para mudar o status da opção escolhida (escolhida ou não)
            function mudar_status(op){
                // seleciona todos os elementos que tenham a classe filtro
                const elementos_filtros = [...document.getElementsByClassName("filtro")];
                
                // verifica se o elemento já está selecionado, se sim, exclui a classe filtro dele
                if (op.classList.contains("filtro")){
                    op.classList.remove("filtro");
                }
                else{
                    // verifica se o usuario selecionou apenas 1 sabor
                    if (elementos_filtros.length <= <?= ($menu == "açaís") ? 2 : 0 ?>){
                        op.classList.add("filtro");
                    }
                    else{
                        // MUDAR DEPOIS PARA UMA MENSAGEM NA TELA A PARTIR DOS EVENTS DO LARAVEL
                        alert("Você pode escolher no máximo <?= ($menu == "açaís") ? "3 sabores" : "1 sabor" ?>.");
                    }
                }

                change_delele_btn_visibility();
            }

            // função para mandar os ids para o back end a partir de um input hidden
            function send_ids_delete() {
                const selecionados = [...document.getElementsByClassName("filtro")];
                
                if (selecionados.length === 0) {
                    // cancela o envio do form
                    alert("Selecione pelo menos um produto para excluir.");
                    return false;
                }

                // faz um alerta de confirmação (se o adm quer excluir realmente)
                const confirmacao = confirm("Tem certeza que deseja excluir os produtos selecionados?");
                if (!confirmacao) return false;

                // mapeia os elementos selecionados e guarda o elemento => seu id
                const ids = selecionados.map(el => el.dataset.id);

                // faz com que o input de ids tenha id,id...
                document.getElementById("input-produtos-excluir").value = ids.join(",");

                // permite o envio do form
                return true;
            }

            function add_cart(){
                const selecionados = [...document.getElementsByClassName("filtro")];
                
                if (selecionados.length === 0) {
                    // cancela o envio do form
                    alert("Selecione pelo menos um <?= ($menu == "açaís") ? "complemento" : "produto" ?> para adicionar no carrinho.");
                    return false;
                }

                // mapeia os elementos selecionados e guarda o elemento => seu id
                const ids = selecionados.map(el => el.dataset.id);

                // faz com que o input de ids tenha id,id...
                document.getElementById("input-ids-carrinho").value = ids.join(",");

                // permite o envio do form
                return true;
            }

            // chama a função ao carregar a pagina
            document.addEventListener('DOMContentLoaded', change_delele_btn_visibility);
        </script>
    </body>
</html>
<?php } ?>