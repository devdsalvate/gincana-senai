<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <title>Gincana SENAI</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, darkred, red, orange);
            color: white;
        }

        h1 {
            margin: 0;
            padding: 25px;
            text-align: center;
            font-size: 38px;
            font-weight: bold;
            color: white;
            background: rgba(0, 0, 0, 0.25);
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        form {
            max-width: 520px;
            margin: 40px auto;
            padding: 25px;
            background: rgba(0, 0, 0, 0.35);
            border-radius: 12px;
            backdrop-filter: blur(6px);
        }

        p {
            margin: 12px 0 6px;
            font-weight: bold;
            font-size: 16px;
        }

        select {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: none;
            margin-bottom: 15px;
            font-size: 14px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: white;
            color: darkred;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            background: linear-gradient(45deg, yellow, orange);
            transition: 0.6s;
        }

        button:hover {
            transform: scale(1.05);
        }

        h2 {
            text-align: center;
            margin-top: 40px;
            font-size: 28px;
            font-weight: bold;
        }

        hr {
            max-width: 520px;
            margin: 30px auto;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        p {
            max-width: 520px;
            margin: 6px auto;
            text-align: center;
            font-weight: bold;
        }

        .top-actions {
            max-width: 570px;
            margin: 15px auto 0;
            display: flex;
            justify-content: flex-start;
        }

        .btn-voltar {
            text-decoration: none;
            color: white;
            font-weight: bold;
            padding: 10px 14px;
            border: 2px solid darkred;
            border-radius: 8px;
            background: rgba(0, 0, 0, 0.25);
            transition: 0.3s;
        }

        .btn-voltar:hover {
            background: darkred;
            transform: scale(1.05);
        }

        h2 {
            text-align: center;
            margin-top: 40px;
            font-size: 32px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        hr {
            max-width: 520px;
            margin: 25px auto;
            border: none;
            height: 2px;
            background: linear-gradient(to right, transparent, rgba(255, 255, 255, 0.5), transparent);
        }

        h2~p {
            max-width: 520px;
            margin: 10px auto;
            padding: 14px 18px;
            border-radius: 12px;

            display: flex;
            justify-content: space-between;
            align-items: center;

            font-size: 18px;
            font-weight: 700;

            background: rgba(0, 0, 0, 0.35);
            backdrop-filter: blur(6px);

            border-left: 6px solid white;
            transition: 0.3s;
        }

        h2~p:hover {
            transform: scale(1.02);
            background: rgba(0, 0, 0, 0.5);
        }

        h2~p:nth-of-type(1) {
            border-left-color: gold;
        }

        h2~p:nth-of-type(2) {
            border-left-color: silver;
        }

        h2~p:nth-of-type(3) {
            border-left-color: #cd7f32;
        }
    </style>

</head>

<body>

    <header>
        <h1>Gincana SENAI</h1>
    </header>

    <form method="POST" action="salvar.php">

        <p>Equipe 1:</p>
        <select name="equipe1">
            <option selected disabled>Selecionar</option>
            <option>9 ANO</option>
            <option>1 EM</option>
            <option>2 EM</option>
            <option>3 EM</option>
        </select>

        <p>Equipe 2:</p>
        <select name="equipe2">
            <option selected disabled>Selecionar</option>
            <option>9 ANO</option>
            <option>1 EM</option>
            <option>2 EM</option>
            <option>3 EM</option>
        </select>

        <p>Modalidade:</p>
        <select name="modalidade">
            <option selected disabled>Selecionar</option>
            <option>Ping Pong</option>
            <option>Pênaltis</option>
            <option>Vôlei</option>
            <option>Pebolim</option>
            <option>Cabo de Guerra</option>
            <option>Lance Livre (Basquete)</option>
            <option>Campo Minado</option>
            <option>Embaixadinha</option>
        </select>

        <p>Vencedor:</p>
        <select name="vencedor">
            <option>Equipe 1</option>
            <option>Equipe 2</option>
        </select>

        <br><br>
        <button type="submit">Salvar</button>

    </form>

    <div class="top-actions">
        <a href="index.php" class="btn-voltar">← Voltar</a>
    </div>

    <hr>

    <h2>Classificação</h2>v>

    <?php

    $times = [
        "9 ANO" => 0,
        "1 EM" => 0,
        "2 EM" => 0,
        "3 EM" => 0
    ];

    if (file_exists("dados.json")) {

        $dados = json_decode(file_get_contents("dados.json"), true);

        foreach ($dados as $jogo) {
            if ($jogo["vencedor"] == "Equipe 1") {
                $times[$jogo["equipe1"]]++;
            } else {
                $times[$jogo["equipe2"]]++;
            }

        }
    }

    arsort($times);

    foreach ($times as $time => $pontos) {
        echo "<p>$time - $pontos pontos</p>";
    }

    ?>

</body>

</html>