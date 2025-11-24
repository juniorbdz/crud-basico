<?php
// Inclui o arquivo de conexão com o banco de dados, onde a variável $con é criada
include 'conexao.php';

// Recebe o valor enviado pelo formulário no campo "nome" via método POST
$nome = $_POST['nome'];

// Recebe o valor enviado pelo formulário no campo "descricao" via método POST
$descricao = $_POST['descricao'];

// Recebe o valor enviado pelo formulário no campo "responsavel" via método POST
$responsavel = $_POST['responsavel'];

// Recebe o valor enviado pelo formulário no campo "data_inicio" via método POST
$data_inicio = $_POST['data_inicio'];

// Monta a instrução SQL para inserir um novo registro na tabela "projetos"
$sql = "INSERT INTO projetos (nome, descricao, responsavel, data_inicio)
        VALUES ('$nome', '$descricao', '$responsavel', '$data_inicio')";
?>

<!DOCTYPE html>
<!-- Define o tipo de documento como HTML5 -->
<html>
<head>
    <!-- Define o conjunto de caracteres usado na página como UTF-8 (suporta acentos) -->
    <meta charset="UTF-8">

    <!-- Importa o CSS do Bootstrap 5 a partir de uma CDN para estilizar a página -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Define o título que aparecerá na aba do navegador -->
    <title>Salvar</title>
</head>

<!-- Define o corpo da página e aplica o fundo claro usando a classe bg-light do Bootstrap -->
<body class="bg-light">
    <!-- Cria um container centralizado com margem superior (mt-5) -->
    <div class="container mt-5">

        <?php
        // Executa a instrução SQL no banco de dados usando o objeto de conexão $con
        if ($con->query($sql) === TRUE) {
            // Se a query for executada com sucesso, exibe uma mensagem de sucesso estilizada com Bootstrap
            echo '<div class="alert alert-success">Projeto cadastrado com sucesso!</div>';
        } else {
            // Se ocorrer erro na execução da query, exibe uma mensagem de erro com a descrição do erro do banco
            echo '<div class="alert alert-danger">Erro: ' . $con->error . '</div>';
        }
        ?>

        <!-- Cria um botão (link) para ir até a página que lista os projetos cadastrados -->
        <a href="listar.php" class="btn btn-primary">Ver Projetos</a>
    </div>
</body>
</html>
