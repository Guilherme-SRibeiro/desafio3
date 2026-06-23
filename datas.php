<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funções de Data</title>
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
    <h1>📅 Funções de Data e Hora</h1>
    
    <?php

    // 1. new DateTime()
    // Cria um objeto DateTime com a data e hora atuais ou uma data específica.
    $agora = new DateTime();
    $aniversario = new DateTime('2006-07-07'); // Uma data específica

    // 2. format() (Método de DateTime)
    // Formata o objeto DateTime em uma string legível.
    // Caracteres de formatação:
    //   Y = Ano com 4 dígitos | m = Mês | d = Dia
    //   H = Hora (24h) | i = Minutos | s = Segundos
    echo "<b>format (Brasileiro):</b> " . $agora->format('d/m/Y H:i:s') . "<br>";
    echo "<b>format (ISO 8601):</b> " . $agora->format('Y-m-d H:i:s') . "<br>";

    // 3. modify() (Método de DateTime)
    // Altera a data do objeto adicionando ou subtraindo tempo.
    $hoje = new DateTime();
    echo "<b>Hoje é:</b> " . $hoje->format('d/m/Y') . "<br>";

    $hoje->modify('+10 days');
    echo "<b>Daqui a 10 dias será:</b> " . $hoje->format('d/m/Y') . "<br>";

    $hoje->modify('-1 month');
    echo "<b>1 mês atrás era:</b> " . $hoje->format('d/m/Y') . "<br>";

    // 4. diff() (Método de DateTime)
    // Calcula a diferença (intervalo) entre duas datas.
    // Retorna um objeto DateInterval.
    $data_nascimento = new DateTime('2006-07-07');
    $hoje = new DateTime();
    $intervalo = $hoje->diff($data_nascimento);
    echo "<b>diff (idade):</b> Você tem " . $intervalo->y . " anos.<br>";
    echo "<b>diff (dias):</b> Diferença total de dias: " . $intervalo->days . "<br>";

    // 5. DateTime::createFromFormat()
    // Cria um objeto DateTime a partir de uma string em formato não padrão,
    // como uma data em formato brasileiro (dd/mm/YYYY).
    $data_string = '07/07/2026';
    $formato = 'd/m/Y'; // Informa ao PHP como a string está formatada
    $data_obj = DateTime::createFromFormat($formato, $data_string);
    // CORREÇÃO: faltava o ponto e vírgula ';' no final da linha acima
    echo "<b>createFromFormat:</b> O ano é: " . $data_obj->format('Y') . "<br>"; // Saída: 2026

    ?>
</body>
</html>