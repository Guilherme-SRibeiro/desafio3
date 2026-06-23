<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funções de Array</title>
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
    <h1>📋 Funções de Array</h1>
    
    <?php

    // 1. count() (ou sizeof())
    // Retorna o número de elementos em um array.
    $frutas = ["bergamota", "banana", "laranja"];
    echo "<b>count:</b> " . count($frutas) . "<br>"; // Saída: 3

    // 2. array_push()
    // Adiciona um ou mais elementos ao final de um array.
    // Nota: a sintaxe $array[] = $valor é ligeiramente mais rápida.
    $lista = ["lasanha", "hamburguer"];
    array_push($lista, "feijoada", "massa com salsicha");
    // $lista agora é: ["lasanha", "hamburguer", "feijoada", "massa com salsicha"]
    echo "<b>array_push:</b><br>";
    echo "<pre>" . print_r($lista, true) . "</pre>";

    // 3. array_pop()
    // Remove e retorna o último elemento de um array.
    $lista = ["lasanha", "hamburguer", "bolo"];
    $ultimo_item = array_pop($lista);
    echo "<b>array_pop:</b> " . $ultimo_item . "<br>"; // Saída: bolo
    // $lista agora é: ["lasanha", "hamburguer"]

    // 4. array_shift()
    // Remove e retorna o primeiro elemento de um array.
    $lista = ["lasanha", "hamburguer", "bolo"];
    $primeiro_item = array_shift($lista);
    echo "<b>array_shift:</b> " . $primeiro_item . "<br>"; // Saída: lasanha
    // $lista agora é: ["hamburguer", "bolo"]

    // 5. array_key_exists()
    // Verifica se uma chave (índice ou chave associativa) existe em um array.
    // CORREÇÃO: era '>=' onde deveria ser '=>' (operador de array associativo)
    $config = [
        'usuario' => 'admin',
        'senha'   => '777'
    ];
    if (array_key_exists('usuario', $config)) {
        echo "<b>array_key_exists:</b> A chave 'usuario' existe.<br>";
    }

    // 6. in_array()
    // Verifica se um valor existe em um array.
    $permissoes = ['atacar', 'defender', 'poupar'];
    if (in_array('atacar', $permissoes)) {
        echo "<b>in_array:</b> O NPC pode atacar.<br>";
    }

    // 7. array_merge()
    // Mescla (junta) dois ou mais arrays em um só.
    $array1 = ["Determinação", "Coragem"];
    $array2 = ["Paciência", "Gentileza"];
    $resultado = array_merge($array1, $array2);
    // $resultado é: ["Determinação", "Coragem", "Paciência", "Gentileza"]
    echo "<b>array_merge:</b><br>";
    echo "<pre>" . print_r($resultado, true) . "</pre>";

    // 8. array_keys()
    // Retorna todas as chaves (índices) de um array.
    $inventario = [
        'Arma'    => 'Espada',
        'Armadura' => 'Botas'
    ];
    $equipamentos = array_keys($inventario);
    // $equipamentos é: ["Arma", "Armadura"]
    echo "<b>array_keys:</b><br>";
    echo "<pre>" . print_r($equipamentos, true) . "</pre>";

    // 9. array_values()
    // Retorna todos os valores de um array, reindexando as chaves numericamente.
    $inventario = [
        'Arma'    => 'Espada',
        'Armadura' => 'Botas'
    ];
    $itens = array_values($inventario);
    // $itens é: ["Espada", "Botas"]
    echo "<b>array_values:</b><br>";
    echo "<pre>" . print_r($itens, true) . "</pre>";

    ?>
</body>
</html>