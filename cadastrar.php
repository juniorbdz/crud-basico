<?php
// Inclui o arquivo de conexão com o banco de dados.
// Mesmo que esta página não execute SQL diretamente,
// a conexão pode ser necessária em futuras validações.
include 'conexao.php';
?>
<!DOCTYPE html>
<html>
<head>
    <!-- Define o conjunto de caracteres como UTF-8 (suporte a acentos) -->
    <meta charset="UTF-8">

    <!-- Título da página no navegador -->
    <title>Cadastrar Projeto</title>

    <!-- Importa o CSS do Bootstrap 5 para estilização -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<!-- Corpo da página, com fundo claro usando classe bg-light -->
<body class="bg-light">

    <!-- Container centralizado com margem superior -->
    <div class="container mt-5">

        <!-- Card com sombra para destacar o formulário -->
        <div class="card shadow">

            <!-- Cabeçalho azul com texto branco -->
            <div class="card-header bg-primary text-white">
                <!-- Título dentro do card -->
                <h4 class="m-0">Cadastrar Projeto</h4>
            </div>

            <!-- Corpo do card onde fica o formulário -->
            <div class="card-body">

                <!-- Formulário que envia os dados para salvar.php via método POST -->
                <form action="salvar.php" method="POST">

                    <!-- Campo: Nome do Projeto -->
                    <div class="mb-3">
                        <label class="form-label">Nome do Projeto</label>
                        <!-- Input de texto obrigatório -->
                        <input type="text" name="nome" class="form-control" required>
                    </div>

                    <!-- Campo: Descrição -->
                    <div class="mb-3">
                        <label class="form-label">Descrição</label>
                        <!-- Área de texto com 4 linhas -->
                        <textarea name="descricao" class="form-control" rows="4" required></textarea>
                    </div>

                    <!-- Campo: Responsável -->
                    <div class="mb-3">
                        <label class="form-label">Responsável</label>
                        <!-- Input para nome do responsável -->
                        <input type="text" name="responsavel" class="form-control" required>
                    </div>

                    <!-- Campo: Data de Início -->
                    <div class="mb-3">
                        <label class="form-label">Data de Início</label>
                        <!-- Input tipo "date" com calendário -->
                        <input type="date" name="data_inicio" class="form-control" required>
                    </div>

                    <!-- Botão que envia o formulário para salvar -->
                    <button type="submit" class="btn btn-success">Salvar Projeto</button>

                    <!-- Botão para voltar à lista de projetos -->
                    <a href="listar.php" class="btn btn-secondary">Voltar</a>

                </form>
            </div>
        </div>
    </div>
</body>
</html>
