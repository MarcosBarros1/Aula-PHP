<?php
$agenda = [];
$mensagem = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Coleta de Dados
    $nome = trim($_POST['nome'] ?? '');
    $compromisso = trim($_POST['compromisso'] ?? '');
    $hora = trim($_POST['hora'] ?? '');

   
    if (!empty($compromisso) && !empty($hora) && !empty($nome)) {
        $novo_compromisso = [
            'aluno' => htmlspecialchars($nome),
            'compromisso' => htmlspecialchars($compromisso),
            'hora' => htmlspecialchars($hora)
        ];

        // Adiciona o compromisso atual ao array temporário
        $agenda[] = $novo_compromisso;

        $mensagem = '
            <p>
                <b>[SUCESSO]</b> Compromisso de "' . $nome . '" agendado com sucesso!
            </p>';
    } else {
        $mensagem = '
            <p>
                <b>[ERRO]</b> Por favor, preencha o Nome, o Compromisso e a Hora.
            </p>';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda Estudantil Simples</title>
    
</head>
<body>

    <div>
        <h1>Agenda Estudantil</h1>
        
        <?= $mensagem; // Exibe a mensagem de status ?>

        <h2>Novo Compromisso</h2>
        
        <form method="POST" action="">
            
            <div>
                <label for="nome">Nome do Aluno:</label><br>
                <input type="text" id="nome" name="nome" required><br><br>
            </div>
            
            <div>
                <label for="compromisso">Compromisso/Tarefa:</label><br>
                <input type="text" id="compromisso" name="compromisso" required><br><br>
            </div>
            
            <div>
                <label for="hora">Hora (HH:MM):</label><br>
                <input type="time" id="hora" name="hora" required><br><br>
            </div>
            
            <button type="submit">Agendar</button>
        </form>

        <hr>

        <div>
            <h2>Compromissos Adicionados (Sessão Atual)</h2>
            
            <?php if (empty($agenda)): ?>
                <p>Nenhum compromisso foi adicionado no último envio do formulário.</p>
            <?php else: ?>
                <?php foreach ($agenda as $item): ?>
                    <p>
                        <b>Hora:</b> <?= $item['hora']; ?><br>
                        <b>Aluno:</b> <?= $item['aluno']; ?><br>
                        <b>Compromisso:</b> <?= $item['compromisso']; ?>
                    </p>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>