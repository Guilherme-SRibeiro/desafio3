<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório de Cliente</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; color: #333; padding: 30px; }
        h1 { color: #4a90d9; margin-bottom: 20px; border-bottom: 2px solid #4a90d9; padding-bottom: 8px; }
        h2 { color: #555; font-size: 1em; margin-bottom: 12px; margin-top: 4px; }
        .card { background: #fff; border-radius: 8px; padding: 20px; margin-bottom: 16px; box-shadow: 0 2px 6px rgba(0,0,0,0.08); }
        .card h3 { color: #4a90d9; margin-bottom: 12px; border-bottom: 1px solid #eee; padding-bottom: 6px; }
        .linha { display: flex; justify-content: space-between; padding: 6px 0; border-bottom: 1px solid #f0f0f0; }
        .linha:last-child { border-bottom: none; }
        .label { color: #888; }
        .valor { font-weight: bold; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-weight: bold; font-size: 0.9em; }
        .ouro   { background: #fff3cd; color: #856404; }
        .prata  { background: #e2e3e5; color: #383d41; }
        .bronze { background: #ffe5d0; color: #7d3c00; }
        .nav a { display: inline-block; background: #4a90d9; color: #fff; padding: 8px 16px; border-radius: 6px; text-decoration: none; margin-bottom: 24px; }
        .nav a:hover { background: #357abd; }
        .dados-brutos { background: #f8f8f8; padding: 12px; border-radius: 4px; border-left: 3px solid #ccc; font-family: monospace; font-size: 0.9em; white-space: pre; }
    </style>
</head>
<body>
    <div class="nav"><a href="index.php">← Menu</a></div>
    <h1>📊 Relatório de Cliente</h1>
    
<?php
/*
 * EXEMPLO REAL: Processamento e Relatório de Cliente
 *
 * Este script pega dados brutos de um usuário, limpa-os,
 * faz cálculos (idade, estatísticas de compras) e
 * exibe um relatório formatado.
 *
 * FUNCIONALIDADE EXTRA: Classificação do cliente por volume de gastos
 * e verificação de maioridade.
 */

// --- 1. DADOS BRUTOS (Simulando um formulário ou banco de dados) ---
$dados_brutos = [
    'nome'    => '   josé da silva   ',
    'email'   => 'JOSE.SILVA@EMAIL.COM',
    'nasc'    => '15/05/1990',
    'compras' => '120.50, 80.00, 15.75, 250.00, 99.90' // Compras como uma única string
];

echo "--- DADOS BRUTOS --- \n";
echo "<pre>";
print_r($dados_brutos);
echo "</pre>";
echo "\n--- INICIANDO PROCESSAMENTO --- \n\n";


// --- 2. PROCESSAMENTO COM FUNÇÕES DE STRING ---

// trim(): Remove espaços do início e fim
$nome_limpo = trim($dados_brutos['nome']);

// strtolower(): Converte tudo para minúsculo
$nome_lower = strtolower($nome_limpo);
$email_limpo = strtolower($dados_brutos['email']);

// ucwords(): Converte a primeira letra de cada palavra para maiúsculo
$nome_formatado = ucwords($nome_lower);

// explode(): "Explode" a string de compras em um ARRAY usando a vírgula como delimitador
$compras_array = explode(',', $dados_brutos['compras']);


// --- 3. PROCESSAMENTO COM FUNÇÕES DE DATA E HORA (DateTime) ---

// Pega a data e hora de agora
$hoje = new DateTime();

// DateTime::createFromFormat(): Converte a string no formato BR para um objeto DateTime
$data_nascimento = DateTime::createFromFormat('d/m/Y', $dados_brutos['nasc']);

// diff(): Calcula a diferença (intervalo) entre as duas datas
$intervalo = $hoje->diff($data_nascimento);

// Pega a propriedade 'y' (anos) do intervalo calculado
$idade = $intervalo->y;


// --- 4. PROCESSAMENTO COM FUNÇÕES DE ARRAY E MATEMÁTICA ---

// count(): Conta quantos itens (compras) existem no array
$total_de_compras = count($compras_array);

// array_sum(): Soma todos os valores do array
$valor_total_gasto = array_sum($compras_array);

// max() e min(): Encontram o maior e o menor valor no array
$maior_compra = max($compras_array);
$menor_compra = min($compras_array);

// round(): Arredonda o valor da média de gastos
$media_gasto = 0;
if ($total_de_compras > 0) {
    // Cálculo de média simples: soma total dividido pela quantidade
    $media_gasto = round($valor_total_gasto / $total_de_compras, 2);
}


// --- 5. FUNCIONALIDADE EXTRA: Classificação do cliente ---

// Classifica o cliente com base no total gasto usando condicionais
if ($valor_total_gasto >= 500) {
    $categoria = "OURO";
} elseif ($valor_total_gasto >= 200) {
    $categoria = "PRATA";
} else {
    $categoria = "BRONZE";
}

// Verifica maioridade usando a idade calculada pelo diff()
$maioridade = ($idade >= 18) ? "Maior de idade" : "Menor de idade";

// strpos(): Verifica se o e-mail contém um domínio específico
$dominio_verificado = (strpos($email_limpo, 'gmail.com') !== false) ? "Gmail" : "Outro provedor";

// substr(): Extrai somente o nome do usuário do e-mail (parte antes do @)
$posicao_arroba = strpos($email_limpo, '@');
$usuario_email  = substr($email_limpo, 0, $posicao_arroba);

// sprintf(): Monta a string de classificação formatada
$classificacao = sprintf(
    "Categoria: %s | Status: %s | Usuário no e-mail: %s",
    $categoria,
    $maioridade,
    $usuario_email
);


// --- 6. GERAÇÃO DO RELATÓRIO (Strings e Números) ---

echo "--- RELATÓRIO DO CLIENTE GERADO EM " . $hoje->format('d/m/Y H:i:s') . " ---\n<br>";

// sprintf(): Monta uma string formatada, substituindo os coringas (%s, %d)
$relatorio_pessoal = sprintf(
    "Nome: %s<br>E-mail: %s<br>Idade: %d anos<br>",
    $nome_formatado,
    $email_limpo,
    $idade
);
echo $relatorio_pessoal;

echo "<br>--- ESTATÍSTICAS DE COMPRAS ---<br>";

// number_format(): Formata os números para o padrão monetário brasileiro
echo "Total de pedidos: "       . $total_de_compras . "<br>";
echo "Valor total gasto: R$ "   . number_format($valor_total_gasto, 2, ',', '.') . "<br>";
echo "Média por pedido: R$ "    . number_format($media_gasto, 2, ',', '.') . "<br>";
echo "Maior compra: R$ "        . number_format($maior_compra, 2, ',', '.') . "<br>";
echo "Menor compra: R$ "        . number_format($menor_compra, 2, ',', '.') . "<br>";

echo "<br>--- CLASSIFICAÇÃO DO CLIENTE (Funcionalidade Extra) ---<br>";
echo $classificacao . "<br>";
echo "Provedor de e-mail: " . $dominio_verificado . "<br>";

?>
</body>
</html>