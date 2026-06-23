<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funções Numéricas</title>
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
        .badge { display: inline-block; padding: 2px 10px; border-radius: 20px; font-size: 0.85em; font-weight: bold; }
        .true  { background: #d4edda; color: #155724; }
        .false { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <div class="nav"><a href="index.php">← Menu</a></div>
    <h1>🔢 Funções Numéricas</h1>

    <?php

    // 1. number_format()
    // Formata um número com milhares separados e casas decimais.
    // Parâmetros: (numero, [casas_decimais], [separador_decimal], [separador_milhar])
    $preco = 1250.75;
    echo "<b>number_format (BR):</b> " . number_format($preco, 2, ',', '.') . "<br>"; // Saída: 1.250,75
    echo "<b>number_format (simples):</b> " . number_format($preco) . "<br>"; // Saída: 1,251

    // 2. round()
    // Arredonda um número de ponto flutuante para o inteiro mais próximo.
    echo "<b>round(3.2):</b> " . round(3.2) . "<br>"; // Saída: 3
    echo "<b>round(3.8):</b> " . round(3.8) . "<br>"; // Saída: 4
    echo "<b>round(5.4256, 2):</b> " . round(5.4256, 2) . "<br>"; // Saída: 5.43

    // 3. ceil()
    // Arredonda um número para cima (teto), para o próximo inteiro.
    echo "<b>ceil(3.2):</b> " . ceil(3.2) . "<br>"; // Saída: 4
    echo "<b>ceil(2.3):</b> " . ceil(2.3) . "<br>"; // Saída: 3

    // 4. floor()
    // Arredonda um número para baixo (piso), para o inteiro anterior.
    echo "<b>floor(7.7):</b> " . floor(7.7) . "<br>"; // Saída: 7
    echo "<b>floor(6.7):</b> " . floor(6.7) . "<br>"; // Saída: 6

    // 5. abs()
    // Retorna o valor absoluto (módulo) de um número. Remove o sinal negativo.
    $diferenca = 5 - 10; // resultado: -5
    echo "<b>abs(-5):</b> " . abs($diferenca) . "<br>"; // Saída: 5

    // 6. rand() ou mt_rand()
    // Gera um número inteiro aleatório.
    // mt_rand() é mais rápido e mais aleatório, sendo geralmente preferido.
    // Parâmetros: (min, max)
    echo "<b>mt_rand(1, 7):</b> " . mt_rand(1, 7) . "<br>"; // Saída: número aleatório entre 1 e 7

    // 7. max()
    // Retorna o maior valor de uma lista de argumentos ou de um array.
    echo "<b>max(75656, 15, 1, 56):</b> " . max(75656, 15, 1, 56) . "<br>"; // Saída: 75656
    $notas = [1.4, 7.0, 7.7];
    echo "<b>max(\$notas):</b> " . max($notas) . "<br>"; // Saída: 7.7

    // 8. min()
    // Retorna o menor valor de uma lista de argumentos ou de um array.
    echo "<b>min(7, 9, 1, 987):</b> " . min(7, 9, 1, 987) . "<br>"; // Saída: 1
    $precos = [5.99, 43.79, 1.99];
    echo "<b>min(\$precos):</b> " . min($precos) . "<br>"; // Saída: 1.99

    // 9. pow()
    // Calcula uma potência (exponenciação). Retorna a base elevada ao expoente.
    // Parâmetros: (base, expoente)
    echo "<b>pow(7, 3):</b> " . pow(7, 3) . "<br>"; // 7 * 7 * 7 = 343

    // 10. sqrt()
    // Calcula a raiz quadrada de um número.
    echo "<b>sqrt(4):</b> " . sqrt(4) . "<br>";  // Saída: 2
    echo "<b>sqrt(81):</b> " . sqrt(81) . "<br>"; // Saída: 9

    // 11. is_numeric()
    // Verifica se uma variável é um número ou uma string numérica.
    echo "<b>is_numeric(123):</b> ";
    var_dump(is_numeric(123));        // bool(true)
    echo "<b>is_numeric('123456790'):</b> ";
    var_dump(is_numeric("123456790")); // bool(true)
    echo "<b>is_numeric('meia'):</b> ";
    var_dump(is_numeric("meia"));     // bool(false)

    // 12. is_int()
    // Verifica se uma variável é um número inteiro.
    echo "<b>is_int(675):</b> ";
    var_dump(is_int(675));     // bool(true)
    echo "<b>is_int(675.23):</b> ";
    var_dump(is_int(675.23)); // bool(false)
    echo "<b>is_int('77'):</b> ";
    var_dump(is_int("77"));   // bool(false) - É uma string!

    // 13. is_float()
    // Verifica se uma variável é um número de ponto flutuante (decimal).
    echo "<b>is_float(675.23):</b> ";
    var_dump(is_float(675.23)); // bool(true)
    echo "<b>is_float(675):</b> ";
    var_dump(is_float(675));   // bool(false)

    ?>
</body>
</html>