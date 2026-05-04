<?php

$jogo = [
    "equipe1" => $_POST["equipe1"],
    "equipe2" => $_POST["equipe2"],
    "modalidade" => $_POST["modalidade"],
    "vencedor" => $_POST["vencedor"]
];

if($jogo["equipe1"] == $jogo["equipe2"]){
    die("Erro: equipes iguais");
}

$arquivo = "dados.json";

if(file_exists($arquivo)){
    $conteudo = json_decode(file_get_contents($arquivo), true);
} else {
    $conteudo = [];
}

$conteudo[] = $jogo;

$file = fopen($arquivo, "w");
fwrite($file, json_encode($conteudo));
fclose($file);

header("Location: index.php");

?>