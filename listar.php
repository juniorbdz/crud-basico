<?php
// Importa o arquivo de conexão com o banco de dados
include 'conexao.php';
?>
<!DOCTYPE html>
<html>
<head>
    <!-- Define o padrão de caracteres como UTF-8 -->
    <meta charset="UTF-8">

    <!-- Define o título da aba do navegador -->
    <title>Projetos</title>

    <!-- Importa o CSS do Bootstrap para estilização da página -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<!-- Corpo da página com fundo claro -->
<body class="bg-light">

    <!-- Container centralizado com espaçamento superior -->
    <div class="container mt-5">

        <!-- Cabeçalho com título e botão de novo projeto -->
        <div class="d-flex justify-content-between mb-3">
            <!-- Título da página -->
            <h2>Projetos Cadastrados</h2>

            <!-- Botão para acessar o formulário de cadastro -->
            <a href="cadastrar.php" class="btn btn-primary">Novo</a>
        </div>

        <!-- Card com sombra para destaque visual -->
        <div class="card shadow">
            <div class="card-body">

                <!-- Tabela estilizada do Bootstrap -->
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <!-- Cabeçalho da tabela -->
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Responsável</th>
                            <th>Data</th>
                            <th>PDF</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        // Executa consulta SQL buscando todos os projetos, ordenados do mais recente para o mais antigo
                        $res = $con->query("SELECT * FROM projetos ORDER BY id DESC");

                        // Loop para percorrer todos os registros retornados
                        while ($row = $res->fetch_assoc()) {

                            // Cada linha é gerada dinamicamente no HTML
                            // Usa interpolação de variáveis dentro das chaves {}
                            echo "
                            <tr>
                                <td>{$row['id']}</td>
                                <td>{$row['nome']}</td>
                                <td>{$row['responsavel']}</td>
                                <td>{$row['data_inicio']}</td>

                                <!-- Botão que chama o gerador de PDF, passando o ID como parâmetro -->
                                <td>
                                    <a class='btn btn-sm btn-danger'
                                       href='gerar_pdf.php?id={$row['id']}'
                                       target='_blank'>
                                       Gerar PDF
                                    </a>
                                </td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>

            </div>
        </div>

    </div>

</body>
</html>
