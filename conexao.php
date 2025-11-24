<?php
// Define o nome do servidor onde está o banco de dados.
// "localhost" significa que o banco está na mesma máquina do servidor PHP.
$host = "localhost";

// Usuário do MySQL. Em instalações locais, normalmente é "root".
$user = "root";

// Senha do usuário do MySQL. Aqui está vazia porque é um ambiente local.
$pass = "";

// Nome do banco de dados que será utilizado pela aplicação.
$db = "sistema_projetos";

// Cria uma nova conexão com o MySQL utilizando o mysqli.
// Passa: host, usuário, senha e nome do banco.
$con = new mysqli($host, $user, $pass, $db);

// Verifica se houve algum erro ao tentar conectar.
// A propriedade connect_error contém a descrição do erro, caso exista.
if ($con->connect_error) {
    // Encerra o script imediatamente exibindo a mensagem de erro.
    die("Erro: " . $con->connect_error);
}
?>
