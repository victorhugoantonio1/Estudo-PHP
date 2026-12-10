<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sucessor e Antecessor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Resultado</h1>
    </header>
    <main>
        <?php 
            $n = $_GET["numero"];
            echo "<p>Seu número é <strong>$n</strong></p>";
            echo "<p>Seu sucessor é <strong>" . ($n + 1) . "</strong><p>";
            echo "<p>Seu antecessor é <strong>"  . ($n - 1) . "</strong><p>";
        ?>

    <p><a href="javascript:history.go(-1)">Voltar para a página anterior</a></p>
    </main>
</body>
</html>