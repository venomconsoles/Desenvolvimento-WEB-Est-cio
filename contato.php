<?php
$nome = "";
$email = "";
$mensagem = "";
$status = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST["nome"]);
    $email = trim($_POST["email"]);
    $mensagem = trim($_POST["mensagem"]);

    if ($nome == "" || $email == "" || $mensagem == "") {
        $status = "Por favor, preencha todos os campos.";
    } else {
        $status = "Obrigado, " . $nome . "! Sua mensagem foi recebida.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Mensagem enviada - Noob Master</title>
    <link rel="stylesheet" href="estilo2.css">
</head>
<body>
    <header>
        <h1>Noob Master</h1>
        <p>Resultado do formulário</p>
    </header>

    <section>
        <h2><?php echo htmlspecialchars($status); ?></h2>

        <?php if ($nome != "" && $email != "" && $mensagem != "") { ?>
            <p><strong>Nome:</strong> <?php echo htmlspecialchars($nome); ?></p>
            <p><strong>E-mail:</strong> <?php echo htmlspecialchars($email); ?></p>
            <p><strong>Mensagem:</strong> <?php echo nl2br(htmlspecialchars($mensagem)); ?></p>
        <?php } ?>

        <p><a href="Index (2-1) (1).html">Voltar para o formulário</a></p>
    </section>
</body>
</html>
