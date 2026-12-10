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
        $numero = $_GET["din"] ?? 0;   // troque "num" pelo name do input do seu index

        $inteiro = (int) $numero;          // corta as casas decimais: 7469.254 vira 7469
        $fracao  = $numero - $inteiro;     // sobra só o que vem depois da vírgula: 0.254

        echo "<p>Analisando o número <strong>" . number_format($numero, 3, ",", ".") . "</strong> informado pelo usuário:</p>";
        echo "<ul>";
        echo "<li>A parte inteira do número é <strong>" . number_format($inteiro, 0, ",", ".") . "</strong></li>";
        echo "<li>A parte fracionária do número é <strong>" . number_format($fracao, 3, ",", ".") . "</strong></li>";
        echo "</ul>";
    ?>
    <p><a href="javascript:history.go(-1)">Menu</a></p>
    </main>
</body>
</html>