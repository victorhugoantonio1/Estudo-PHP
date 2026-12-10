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
    // 1. Datas e busca na API do BC
    $fim    = date("m-d-Y");
    $inicio = date("m-d-Y", strtotime("-7 days"));

    $url = 'https://olinda.bcb.gov.br/olinda/servico/PTAX/versao/v1/odata/CotacaoDolarPeriodo(dataInicial=@dataInicial,dataFinalCotacao=@dataFinalCotacao)?@dataInicial=%27' . $inicio . '%27&@dataFinalCotacao=%27' . $fim . '%27&$top=1&$orderby=dataHoraCotacao%20desc&$format=json&$select=cotacaoCompra,dataHoraCotacao';

    $dados = json_decode(file_get_contents($url), true);

    $cotacao     = $dados["value"][0]["cotacaoCompra"];
    $dataCotacao = $dados["value"][0]["dataHoraCotacao"];

    // 2. Cálculo
    $real  = $_GET["din"] ?? 0;
    $dolar = $real / $cotacao;

    // 3. NOVO: cria o formatador de moeda no padrão brasileiro
    $padrao = numfmt_create("pt_BR", NumberFormatter::CURRENCY);

    // 4. Usa o formatador: ele coloca o símbolo (R$ / US$) e a pontuação sozinho
    echo "<h1>Resultado da Conversão</h1>";
    echo "<p>Seus <strong>" . numfmt_format_currency($padrao, $real, "BRL") . "</strong> equivalem a <strong>"
       . numfmt_format_currency($padrao, $dolar, "USD") . "</strong></p>";

    echo "<p><em>*Cotação do Banco Central em " . date("d/m/Y H:i", strtotime($dataCotacao))
       . ": R$ " . number_format($cotacao, 4, ",", ".") . "</em></p>";
?>
    <p><a href="javascript:history.go(-1)">Menu</a></p>
    </main>
</body>
</html>