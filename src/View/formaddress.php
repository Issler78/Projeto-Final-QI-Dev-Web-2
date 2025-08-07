<?php function render_address_page($address){ ?>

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
                <p>Endereço</p>
            </div>
            <div id="campo-botoes">
                <ul>
                    <li><a href="/?action=logout" onclick="return confirm('Tem certeza que deseja sair da sua conta?')">Sair</a></li>
                </ul>
            </div>
            <a href="javascript:history.back()"><img id="voltar" src="img/seta.png" alt="seta voltar"></a>
            <a href="/?action=purchase_page" id="botao-continuar" title="Continuar pedido">
                Continuar pedido
            <img src="img/seta.png" alt="icone seta botao">
        </a>
        </header>
        <hr id="divisoria">
        <main>
            <h2 id="instrucao-titulo">Verifique o endereço salvo, se não houver ou estiver errado, salve-o com o formulário.</h2>

            <?php if (!empty($address)){ ?>
                <div id="endereco-salvo">
                    <strong>Endereço Salvo:</strong><br>
                    <?= $address ?>
                </div>
            <?php } ?>

            <form id="form" action="/?action=save_address" method="POST">
                <div class="campo-form">
                    <label for="rua">Rua:</label>
                    <input type="text" id="rua" required>
                </div>

                <div class="campo-form">
                    <label for="numero">Número:</label>
                    <input type="text" id="numero" required>
                </div>

                <div class="campo-form">
                    <label for="bairro">Bairro:</label>
                    <input type="text" id="bairro" required>
                </div>

                <div class="campo-form">
                    <label for="cidade">Cidade:</label>
                    <input type="text" id="cidade" value="Caxias do Sul" disabled>
                </div>

                <div class="campo-form">
                    <label for="estado">Estado:</label>
                    <input type="text" id="estado" value="RS" disabled>
                </div>

                <div class="campo-form">
                    <label for="cep">CEP:</label>
                    <input type="text" id="cep" required pattern="^\d{5}-\d{3}$" placeholder="00000-000">
                </div>

                <input type="hidden" name="address" id="address" value="" required>

                <button type="submit" id="botao-enviar">Salvar Endereço</button>
            </form>
        </main>

        <script>
            // funcao acionada toda vez que a pagina é carregada
            document.addEventListener("DOMContentLoaded", function () {
                // variaveis dos inputs
                const rua = document.getElementById("rua");
                const numero = document.getElementById("numero");
                const bairro = document.getElementById("bairro");
                const cidade = document.getElementById("cidade");
                const estado = document.getElementById("estado");
                const cep = document.getElementById("cep");
                const hiddenAddress = document.getElementById("address");

                // funcao para atualizar o input do endereço completo
                function atualizarEndereco() {
                    // formata uma string para respeitar a seguinte formatação: Rua, Numero, Bairro, Cidade, Estado, CEP
                    const enderecoFormatado = `${rua.value}, ${numero.value}, ${bairro.value}, ${cidade.value}, ${estado.value}, ${cep.value}`;

                    // adiciona a string formatada para o input do endereço completo
                    hiddenAddress.value = enderecoFormatado;
                }

                // array com os valores que o usuario pode mudar
                // foreach = para cada input, aciona um evento de input = é chamado toda vez que o usuario digita no input
                [rua, numero, bairro, cep].forEach(input => {
                    // adiciona o evento e chama a funcao para atualizar o endereço
                    input.addEventListener("input", atualizarEndereco);
                });

                // atualiza o campo antes de tudo
                atualizarEndereco();
            });
        </script>
    </body>
</html>

<?php } ?>
