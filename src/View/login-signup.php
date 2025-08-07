<?php function render_login(){ ?>

<!Doctype html>
<html>
	<head>
        <title>Brisa do Sul - Entrar</title>
        <meta charset="UTF-8">
        <link rel="stylesheet" type="text/css" href="assets/css/loginSignupstyle.css">
        <link rel="icon" href="img/logo.png" type="image/x-icon">
	</head>
	<body>
        <img id="logo" src="img/logo.png" alt="Logo Brisa do Sul">
        <main>
            <h1 id="titulo">Entrar</h1>
    
            <?php if (isset($_SESSION["error"])) { ?>
                <div class="error">
                    <?= $_SESSION["error"]; ?>
                </div>
                <?php unset($_SESSION["error"]); ?>
            <?php } ?>

            <form action="?action=login" method="POST">
                <div class="campos">
                    <label for="input-email" class="label-inputs">E-mail:</label>
                    <input type="email" id="input-email" name="email" class="text-inputs" required>
                </div>
                <div class="campos">
                    <label for="input-senha" class="label-inputs">Senha:</label>
                    <input type="password" id="input-senha" name="password" class="text-inputs" required>
                </div>

                <div class="campo-botao">
                    <p id="link-form">Não tem uma conta? <a href="?action=index">Cadastra-se</a></p>
                    <button type="submit" id="botao-form">Entrar</button>
                </div>
            </form>
        </main>
	</body>
</html>

<?php }



function render_signup(){ ?>

<!Doctype html>
<html>
	<head>
        <title>Brisa do Sul - Cadastro</title>
        <meta charset="UTF-8">
        <link rel="stylesheet" type="text/css" href="assets/css/loginSignupstyle.css">
        <link rel="icon" href="/public/img/logo.png" type="image/x-icon">
	</head>
	<body>
        <img id="logo" src="img/logo.png" alt="Logo Brisa do Sul">
        <main id="signup-tela">
            <h1 id="titulo">Cadastrar</h1>

            <form action="?action=store" method="POST">
                <div class="campos">
                    <label for="input-nome" class="label-inputs">Nome:</label>
                    <input type="text" id="input-nome" name="name" class="text-inputs" placeholder="Nome Completo" required>
                </div>
                <div class="campos">
                    <label for="input-tel" class="label-inputs">Telefone:</label>
                    <input type="text" id="input-tel" name="number_phone" class="text-inputs" placeholder="54999999999" required>
                </div>
                <div class="campos">
                    <label for="input-email" class="label-inputs">E-mail:</label>
                    <input type="email" id="input-email" name="email" class="text-inputs" placeholder="example@example.com" required>
                </div>
                <div class="campos">
                    <label for="input-senha" class="label-inputs">Senha:</label>
                    <input type="password" id="input-senha" name="password" class="text-inputs" placeholder="Mínimo 6 caracteres" required>
                </div>

                <div class="campo-botao">
                    <p id="link-form">Já tem uma conta? <a href="?action=login_page">Entrar</a></p> 
                    <button type="submit" id="botao-form">Cadastrar</button>
                </div>
            </form>
        </main>
	</body>
</html>

<?php } ?>