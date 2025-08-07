# Aplicação do Projeto Final | Desenvolvimento de Sistemas Web II

Nessa aplicação, desenvolvemos a Brisa do Sul, uma loja online de uma sorveteria. E aqui, explicaremos algumas funcionalidades.

## Passos para rodar

Antes de tudo, execute os seguintes passos para rodar a aplicação em sua máquina.

1. Abra o XAMPP, e rode o Apache com o Mysql;
2. Copie o código do arquivo data.sql e, em seguida, cole-o na aba Sql do phpmyadmin (certifique-se que o Apache esta rodando);
3. Digite no terminal a seguinte linha:
```
php -S localhost:3000 -t public
```
4. Acesse o localhost na porta 3000

## Funcionalidades e Fluxo

A primeira view que o usuário interage é a tela de login/cadastro. O usuário pode criar sua conta na tela de cadastro (mesmo ele criando o usuário, o usuário deve fazer o login em sua conta em seguida), onde após isso, todo usuário é salvo no banco de dados.

Após o fluxo de criação de usuário e de login, o usuário conhece a tela principal da aplicação (home/index), onde nela, podemos acessar os menus (categorias) dos produtos, além disso, o usuário pode acessar o seu carrinho de compras, como também pode fazer o logout de sua conta. Nos produtos, podemos selecionar o/os produtos e salvá-los no carrinho, todo esse processo é feito com variáveis salvas na SESSÃO do usuário. Decidimos escolher a sessão para salvar pela sua facilidade de manuseio e de recuperação, mesmo assim, após o usuário fazer o logout, o sistema guarda o carrinho em um banco de dados temporário (sempre que o usuário faz o login novamente, os dados são removidos) para podermos recuperar o carrinho do usuário mesmo após ele fazer o logout.

No carrinho, o usuário tem funcionalidades como exluir um produto do carrinho ou aumentar sua quantidade - relembrando, tudo feito a base das sessões - além disso, todo esse processo atualiza na pagina o subtotal da compra, com o JavaScript. Após isso, o usuário pode concluir sua compra, ele é redirecionado para a tela onde ele precisa adicionar seu endereço se ele não estiver salvo (no banco de dados). Após essa tela, o usuário tem acesso ao carrinho e seus itens, junto com o frete e o subtotal da compra e, abaixo disso, um formulário para a forma de pagamento que o usuário preferir. No final de tudo, uma simples tela de agradecimento para o pedido

Vale lembrar que, o admin (usuário que possui o email admin@admin.com) tem funções próprias. Elas incluem: adicionar ou remover produtos. Para adicionar um novo produto, basta o admin clicar no botão de adicionar produto na tela inicial (botão visível apenas para ele) e preencher o formulário do produto.

Temos também algumas funcionalidades simples mas que valem a pena serem explicadas, como: mensagens de erro como "email ou senha incorretos" ou mensagens de sucesso como "produto criado com sucesso" que foram feitas com a sessão, onde, antes de redirecionar o usuário para a próxima página, criamos a mensagem e salvamos na sessão para recuperá-las na próxima tela, e, logo após serem exibidas, são excluídas da sessão, isso para que ela suma após ser exibida (por exemplo, se o usuário recarregar a página que a mensagem estiver sendo exibida, ela não aparecerá mais). Outra funcionalidade é a dos Items das Compras. Cada compra possui seus itens, que, em outra tabela, estão referenciando à sua compra. Nele são salvos os ids dos produtos e algumas outras informações como complementos - vale ressaltar que, nos produtos, possui dois açaís de modelo base, onde, com os complementos, o usuário "personaliza" o pedido, e é aí que entra os complementos da tabela de ItemsCompra/PurchaseItems.

Nossa aplicação é simples, mas com suas próprias funcionalidades e que, tenho certeza que no futuro seu código pode ser melhorado.

## Referências

Tivemos algumas ajudas externas, principalmente em questão dos códigos JavaScript onde não possuíamos tanto conhecimento, entre elas está principalmente o Stack Overflow, site de artigos de milhões de pessoas que se ajudam para compartilhar seus conhecimentos.