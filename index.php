<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $pagina = ucfirst(basename(__DIR__)); // nome da pasta onde o arquivo está ?>
    <title><?= htmlspecialchars($pagina) ?></title>
    <style>
        :root {
            --cor-primaria: #6c5ce7;
            --cor-primaria-escura: #4b3bc4;
            --cor-destaque: #00d2a8;
            --texto: #2d2a45;
            --texto-suave: #6b6890;
        }

        * {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, Verdana, sans-serif;
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 48px 16px;
            color: var(--texto);
            background-color: #0f0c29;
            background-image:
                radial-gradient(circle at 15% 20%, rgba(108, 92, 231, 0.35), transparent 40%),
                radial-gradient(circle at 85% 80%, rgba(0, 210, 168, 0.18), transparent 40%),
                linear-gradient(160deg, #0f0c29, #302b63 55%, #24243e);
            background-attachment: fixed;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        header {
            text-align: center;
            margin-bottom: 32px;
        }

        header h1 {
            color: #fff;
            font-size: 2.4em;
            margin: 0 0 8px;
            text-shadow: 0 4px 20px rgba(108, 92, 231, 0.6);
        }

        header p {
            color: rgba(255, 255, 255, 0.7);
            margin: 0;
        }

        .grade {
            width: 100%;
            max-width: 900px;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 18px;
        }

        .card {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 20px;
            background: #fff;
            border-radius: 16px;
            text-decoration: none;
            color: var(--texto);
            box-shadow: 0 20px 45px rgba(8, 6, 30, 0.45);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            animation: surgir 0.45s ease both;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 25px 50px rgba(108, 92, 231, 0.45);
        }

        .numero {
            flex-shrink: 0;
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            font-size: 1.3em;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, var(--cor-primaria), var(--cor-primaria-escura));
        }

        .titulo {
            font-weight: 600;
            line-height: 1.3;
        }

        .data {
            display: block;
            font-size: 0.8em;
            color: var(--texto-suave);
            margin-top: 4px;
        }

        @keyframes surgir {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <header>
        <h1><?= htmlspecialchars($pagina) ?></h1>
        <p>Curso de PHP · escolha uma pasta</p>
    </header>

    <main class="grade">
        <?php
            // 1. Pega todas as PASTAS que estão ao lado deste arquivo
            $pastas = glob(__DIR__ . "/*", GLOB_ONLYDIR);

            // 2. Ordena "natural": 2 vem antes de 10 (e não depois)
            natsort($pastas);

            foreach ($pastas as $caminho) {
                $nome = basename($caminho);                 // "3_conversor_dolar"

                // Se o nome começa com número ("3_conversor"), usa o número.
                // Se não ("desafios"), usa a primeira letra em maiúscula.
                if (preg_match("/^\d+/", $nome, $achou)) {
                    $selo = (int) $achou[0];
                } else {
                    $selo = strtoupper(substr($nome, 0, 1));
                }

                $titulo = preg_replace("/^\d+_/", "", $nome);       // tira o "3_" do começo
                $titulo = ucfirst(str_replace("_", " ", $titulo));  // "Conversor dolar"

                // Quantos itens tem dentro da pasta (tirando "." e "..")
                $itens = count(scandir($caminho)) - 2;

                $data = date("d/m/Y", filemtime($caminho));          // data da última alteração

                echo "<a class='card' href='" . rawurlencode($nome) . "/'>";
                echo "  <span class='numero'>" . htmlspecialchars($selo) . "</span>";
                echo "  <span class='titulo'>" . htmlspecialchars($titulo)
                   . "<span class='data'>$itens itens · atualizado em $data</span></span>";
                echo "</a>";
            }
        ?>
    </main>
</body>
</html>
