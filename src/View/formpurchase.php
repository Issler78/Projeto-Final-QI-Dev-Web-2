<?php function render_purchase_page($cart_items, $subtotal){ ?>

<!DOCTYPE html>
<html>
<head>
    <title>Finalizar Compra - Brisa do Sul</title>
    <meta charset="UTF-8">
    <link rel="icon" href="img/logo.png" type="image/x-icon">
    <link rel="stylesheet" type="text/css" href="assets/css/formstyle.css">
</head>
<body>
    <a href="/home?action=home"><img id="logo" src="img/logo.png" alt="logo brisa do sul"></a>
    <header>
        <h1 id="titulo-loja">BRISA DO SUL</h1>
        <div id="campo-menu">
            <p>Finalizar Compra</p>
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

        <h2 id="instrucao-titulo">Revise os produtos e finalize a compra.</h2>

        <div id="carrinho">
            <div id="produtos-carrinho">
                <?php foreach ($cart_items as $item) { ?>
                    <div class="produto">
                        <p><b><?= $item['name'] ?></b></p>
                        <p>Quantidade: <?= $item['quant'] ?></p>
                        <p>Preço unitário: R$ <?= number_format($item['unit_price'], 2, ',', '.') ?></p>
                        <hr>
                    </div>
                <?php } ?>
            </div>
            <div id="subtotal-compra">
                <p><b>Frete: &nbsp;R$ 5,00</b></p>
                <p><b>Subtotal: &nbsp;R$ <?= number_format($subtotal, 2, ',', '.') ?></b></p>
            </div>
        </div>

        
        
        <form id="form" action="/?action=store_purchase" method="POST">
            <h3>Forma de Pagamento</h3>
            <div class="campo-form">
                <label for="metodo">Método:</label>
                <select id="metodo" name="payment_method" required>
                    <option value="" disabled selected>Selecione</option>
                    <option value="Cartão de Crétido">Cartão de Crédito</option>
                    <option value="Cartão de Débito">Cartão de Débito</option>
                    <option value="PIX">PIX</option>
                </select>
            </div>

            <div id="campos-cartao" style="display: none;">
                <div class="campo-form">
                    <label for="nome_cartao">Nome no Cartão:</label>
                    <input type="text" id="nome_cartao">
                </div>

                <div class="campo-form">
                    <label for="numero_cartao">Número do Cartão:</label>
                    <input type="text" id="numero_cartao" pattern="\d{16}" maxlength="16" placeholder="0000111122223333">
                </div>

                <div class="campo-form">
                    <label for="validade">Validade (MM/AA):</label>
                    <input type="text" id="validade" pattern="\d{2}/\d{2}" placeholder="12/25">
                </div>

                <div class="campo-form">
                    <label for="cvv">CVV:</label>
                    <input type="text" id="cvv" pattern="\d{3}" maxlength="3">
                </div>
            </div>

            <input type="hidden" name="subtotal" value="<?= $subtotal ?>">

            <button type="submit" id="botao-enviar">Finalizar Pedido</button>
        </form>
    </main>

    <script>
        // adiciona um evento que, verifica o metodo de pagamento para mostrar o formulario ou não
        document.addEventListener("DOMContentLoaded", function () {
            const metodo = document.getElementById("metodo");
            const camposCartao = document.getElementById("campos-cartao");

            // inputs dos cartoes que sao requireds
            const inputsRequired = [
                document.getElementById("nome_cartao"),
                document.getElementById("numero_cartao"),
                document.getElementById("validade"),
                document.getElementById("cvv")
            ];

            // funcao acionada ao mudar de selecao do metodo de pagamento
            metodo.addEventListener("change", function () {
                if (metodo.value === "Cartão de Crétido" || metodo.value === "Cartão de Débito") {
                    // aparece os campos dos cartoes
                    camposCartao.style.display = "block";

                    // define para cada campo dos cartoes, que eles sao requireds
                    inputsRequired.forEach(input => input.setAttribute("required", "required"));
                } else {
                    // desaparece os campos dos cartoes
                    camposCartao.style.display = "none";

                    // define para cada campo dos cartoes, que eles nao sao requireds
                    inputsRequired.forEach(input => input.removeAttribute("required"));
                }
            });
        });
    </script>
</body>
</html>

<?php } ?>