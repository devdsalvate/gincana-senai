<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">    
    <title>Gincana Esportiva</title>
    <style>
        body {
            font-family: "Roboto", Arial, sans-serif;
            background-image: url('sesi.webp');
            background-repeat: no-repeat;
            background-size: cover;
            margin: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between; 
            min-height: 100vh;
            align-items: center;
        }
        h1 {
            color: #333;
        }

        .texto {
            background-color: rgba(255, 255, 255, 0.8);
            padding: 20px;
            border-radius: 10px;
            max-width: 600px;
            margin: auto;
        }

        .texto h1 {
            text-align: center;
            font-size: 48px;
            color: #000000;
        }

        .texto strong {
            color: #ff0000;
        }

        .participar {
            background-color: rgba(255, 255, 255, 0.8);
            padding: 20px;
            border-radius: 10px;
            max-width: 700px;
            margin: auto;
        }

        .participar a {
            text-decoration: none;
            color: #fff;
            background-color: red;
            padding: 10px 20px;
            border-radius: 8px; 
        
        }

    </style>
</head>
<body>
    <div class="texto">
        <h1>Gincana Esportiva <br><strong>SESI SENAI</strong></h1>
    </div>

    <div class="participar">
        <a href="jogos.php">Participar</a>
    </div>
    
</body>
</html>