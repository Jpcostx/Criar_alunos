<?php
$mensagem_tela = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nome_aluno = $_POST["nome"];
    $num_matricula = $_POST["matricula"];
    $nome_curso = $_POST["curso"];

    $nome_arquivo = "alunos.txt";

    if (!file_exists($nome_arquivo)) {
        $arquivo = fopen($nome_arquivo, "w");
        fwrite($arquivo, "Nome do Aluno;Num Matricula;Curso\n");
        fclose($arquivo);
    }

    $arquivo = fopen($nome_arquivo, "a");

    $registro = "$nome_aluno;$num_matricula;$nome_curso\n";

    fwrite($arquivo, $registro);
    fclose($arquivo);

    $mensagem_tela = "Novo aluno registrado com sucesso!";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema FAETERJ - Novo Aluno</title>

    <link rel="stylesheet" href="estilo.css">
</head>
<body>

    <div class="container">
        <h2>Adicionar Novo Aluno</h2>
        <p class="subtitulo">Insira as informações do aluno</p>

        <form action="" method="POST">
            
            <label>Nome Completo:</label>
            <input type="text" name="nome" required>

            <label>Nº da Matrícula:</label>
            <input type="text" name="matricula" required>

            <label>Curso (ex: ADS):</label>
            <input type="text" name="curso" required>

            <button type="submit">Gravar Dados</button>
        </form>

        <?php

            if ($mensagem_tela != "") {
                echo "<p class='mensagem'><strong>$mensagem_tela</strong></p>";
            }
        ?>
    </div>

</body>
</html>