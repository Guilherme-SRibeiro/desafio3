<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funções de String</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; color: #333; padding: 30px; }
        h1 { color: #4a90d9; margin-bottom: 20px; border-bottom: 2px solid #4a90d9; padding-bottom: 8px; }
        .card { background: #fff; border-radius: 8px; padding: 20px; margin-bottom: 16px; box-shadow: 0 2px 6px rgba(0,0,0,0.08); }
        .card h3 { color: #4a90d9; margin-bottom: 12px; border-bottom: 1px solid #eee; padding-bottom: 6px; }
        .linha { display: flex; justify-content: space-between; padding: 6px 0; border-bottom: 1px solid #f0f0f0; }
        .linha:last-child { border-bottom: none; }
        .label { color: #888; }
        .valor { font-weight: bold; }
        .nav a { display: inline-block; background: #4a90d9; color: #fff; padding: 8px 16px; border-radius: 6px; text-decoration: none; margin-bottom: 24px; }
        .nav a:hover { background: #357abd; }
    </style>
</head>
<body>
    <div class="nav"><a href="index.php">← Menu</a></div>
    <h1>📝 Funções de String</h1>
 
    <?php

    $texto = "Olá, mundo!";
    echo "mb_strlen(\"Olá, mundo!\") = " . mb_strlen($texto) . "<br>"; 

    $frase = "Eu gosto de bergamota.";
    $nova_frase = str_replace("bergamota", "laranjas", $frase);
    echo "<b>str_replace:</b> " . $nova_frase . "<br>";

    $email = "henrique@example.com";
    $dominio = substr($email, 9); // Pega tudo a partir do índice 9
    echo "<b>substr (domínio):</b> " . $dominio . "<br>"; // Saída: example.com
    $usuario = substr($email, 0, 8); // Pega os primeiros 8 caracteres
    echo "<b>substr (usuário):</b> " . $usuario . "<br>"; // Saída: henrique

    $texto = "TESTANDO TESTANDO TESTANDO";
    echo "<b>strtolower:</b> " . strtolower($texto) . "<br>"; // Saída: testando testando testando

    $texto = "teste teste teste";
    echo "<b>strtoupper:</b> " . strtoupper($texto) . "<br>"; // Saída: TESTE TESTE TESTE

    $nome = "henrique";
    echo "<b>ucfirst:</b> " . ucfirst($nome) . "<br>"; // Saída: Henrique

    $entrada = "    BOM DIA NIGHT CITY        ";
    $limpo = trim($entrada);
    echo "<b>trim:</b> '" . $limpo . "'<br>"; // Saída: 'BOM DIA NIGHT CITY

    $data = "07-07-2006";
    $partes = explode("-", $data);
    echo "<b>explode (dia):</b> " . $partes[0] . "<br>"; // Saída: 0

    $array = ["bergamota", "abacaxi", "uva"];
    $lista_compras = implode(", ", $array);
    echo "<b>implode:</b> " . $lista_compras . "<br>"; // Saída: bergamota, abacaxi, uva

    $frase = "O ladrao subiu a torre";
    $posicao = strpos($frase, "ladrao");
    if ($posicao !== false) {
        echo "<b>strpos:</b> A palavra 'ladrao' foi encontrada na posição: " . $posicao . "<br>";
    } else {
        echo "<b>strpos:</b> A palavra 'ladrao' não foi encontrada.<br>";
    }
 
    $nome = "Henrique";
    $idade = 19;
    $texto = sprintf("Meu nome é %s e tenho %d anos.", $nome, $idade);
    echo "<b>sprintf:</b> " . $texto . "<br>"; // Saída: Meu nome é Henrique e tenho 19 anos.

    ?>
</body>
</html>