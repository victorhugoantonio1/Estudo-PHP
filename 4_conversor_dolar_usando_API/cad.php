<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversor de Moedas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Resultado</h1>
    </header>
    <main>
        <?php 
            // 1. Datas no formato que a API exige: mês-dia-ano
            $fim    = date("m-d-Y");                         // hoje
            $inicio = date("m-d-Y", strtotime("-7 days"));   // 7 dias atrás (cobre fim de semana/feriado)

            // 2. Monta a URL (aspas simples por fora; %27 = aspa simples em volta das datas)
            $url = 'https://olinda.bcb.gov.br/olinda/servico/PTAX/versao/v1/odata/CotacaoDolarPeriodo(dataInicial=@dataInicial,dataFinalCotacao=@dataFinalCotacao)?@dataInicial=%27' . $inicio . '%27&@dataFinalCotacao=%27' . $fim . '%27&$top=1&$orderby=dataHoraCotacao%20desc&$format=json&$select=cotacaoCompra,dataHoraCotacao';

            // 3. Busca a resposta e transforma o JSON em array
            $dados = json_decode(file_get_contents($url), true);

            // 4. Caminho no array: "value" → item 0 → "cotacaoCompra"
            $cotacao     = $dados["value"][0]["cotacaoCompra"];
            $dataCotacao = $dados["value"][0]["dataHoraCotacao"];

            // 5. Cálculo
            $real  = $_GET["din"] ?? 0;
            $dolar = $real / $cotacao;

            // 6. Formatador de moeda no padrão brasileiro (coloca símbolo e pontuação sozinho)
            $padrao = numfmt_create("pt_BR", NumberFormatter::CURRENCY);

            echo "<h1>Resultado da Conversão</h1>";
            echo "<p>Seus <strong>" . numfmt_format_currency($padrao, $real, "BRL") . "</strong>"
               . " equivalem a <strong>" . numfmt_format_currency($padrao, $dolar, "USD") . "</strong></p>";

            echo "<p><em>*Cotação do Banco Central em " . date("d/m/Y H:i", strtotime($dataCotacao))
               . ": R$ " . number_format($cotacao, 4, ",", ".") . "</em></p>";
        ?>
        <p><a href="javascript:history.go(-1)">Menu</a></p>
    </main>
</body>
</html>