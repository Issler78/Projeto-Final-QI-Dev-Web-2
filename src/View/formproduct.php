<?php function render_form(){ ?>

<!Doctype html>
<html>
	<head>
        <title>Brisa do Sul</title>
        <meta charset="UTF-8">
        <link rel="icon" href="img/logo.png" type="image/x-icon">
        <link rel="stylesheet" type="text/css" href="assets/css/formstyle.css">
	</head>
	<body>
        <a href="/home?action=home"><img id="logo" src="img/logo.png" alt="logo brisa do sul"></a>
        <header>
            <h1 id="titulo-loja">BRISA DO SUL</h1>
            <div id="campo-menu">
                <p>Criar Novo Produto</p>
            </div>
            <div id="campo-botoes">
                <ul>
                    <li><a href="/?action=logout" onclick="return confirm('Tem certeza que deseja sair da sua conta?')">Sair</a></li>
                </ul>
            </div>
            <a href="javascript:history.back()"><img id="voltar" src="img/seta.png" alt="seta voltar"></a>
        </header>
        <hr id="divisoria">
        <main>

            <!-- Mensagem de notificação -->
            <?php if (isset($_SESSION["success"])) { ?>
                <div class="alert success">
                    <?= $_SESSION["success"] ?>
                </div>
                <?php unset($_SESSION["success"]); // a mensagem desaparece da sessao após ser exibida, faz com que apareça apenas uma vez (ao recarregar a pagina por exemplo, não aparecerá) ?>
            <?php } ?>
            

            
            <form id="form" action="/?action=store_product" method="POST">
                <div class="campo-form">
                    <label for="nome">Nome do Produto:</label>
                    <input type="text" id="nome" name="name" required>
                </div>

                <div class="campo-form">
                    <label for="categoria">Categoria:</label>
                    <select id="categoria" name="category" required onchange="change_price_input()">
                        <option value="" disabled selected>Selecione uma categoria</option>
                        <option value="Sorvete">Sorvete</option>
                        <option value="Milkshake">Milkshake</option>
                        <option value="Açaí">Açaí | Complemento</option>
                        <option value="Paleta Mexicana">Paleta Mexicana</option>
                    </select>
                </div>

                <div class="campo-form">
                    <label for="preco">Preço (R$):</label>
                    <div class="preco-wrapper">
                        <span class="prefixo">R$</span>
                        <input type="text" id="preco" required pattern="^\d{1,5},\d{2}$" placeholder="0,00">
                        <input type="hidden" id="price_hidden" name="price">
                    </div>
                </div>

                <button type="submit" id="botao-enviar">Salvar Produto</button>
            </form>

        </main>

        <script>
            // função acionada toda vez que o input de preço mudar - faz com que o input invisivel de preço receba o seu valor
            document.getElementById("preco").addEventListener("input", function(){
                document.getElementById("price_hidden").value = this.value;
            });

            function change_price_input(){
                const input_cat = document.getElementById("categoria");
                const input_price_view = document.getElementById("preco");
                const input_price_hidden = document.getElementById("price_hidden");

                // verifica se a categoria selecionada é Milkshake ou Açaí
                if (input_cat.value === "Milkshake" || input_cat.value === "Açaí"){
                    // o input de preço - view - recebe os valores abaixo e é desabilitado
                    input_price_view.value = "12,99 ou 17,99";
                    input_price_view.disabled = true;

                    // o input invisivel recebe 0,00 como valor padrao para enviar ao back end (o preço dependerá do copo selecionado)
                    input_price_hidden.value = "0,00";
                } 
                else {
                    // ativa o input de preco - view - novamente e faz o input de preço - hidden - ficar com outro valor
                    input_price_view.disabled = false;
                    input_price_view.value = "";
                    input_price_hidden.value = "";
                }
            } 
        </script>
    </body>
</html>

<?php } ?>