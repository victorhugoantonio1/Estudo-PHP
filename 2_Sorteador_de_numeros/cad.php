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
$min = 0;
$max = 100;
$numero = random_int($min, $max); // Sorteia entre 0 e 100

echo "<p>Gerando um número aleatório entre $min e $max...</p>";
echo "<p>O valor gerado foi <strong>$numero</strong></p>";
?>
<button onclick="javascript:document.location.reload()">Gerar outro</button>


    <p><a href="javascript:history.go(-1)">Menu</a></p>
    </main>
</body>
</html>