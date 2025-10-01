<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>🎉 Cadastro Concluído</title>
  <link rel="stylesheet" href="css/cadcliente.css">

  <?php
session_start();
$cadastro = $_SESSION['ultimo_cadastro'] ?? null;
?>
 
</head>
<body>
  <div class="container">
    <h1>🎉 Cliente cadastrado com sucesso! 🎉</h1>
    <?php if ($cadastro): ?>
      <h6>Nome: <?= htmlspecialchars($cadastro['nome']) ?></h6>
      <h6>Placa: <?= htmlspecialchars($cadastro['placa']) ?></h6>
      <h6>Modelo: <?= htmlspecialchars($cadastro['carro']) ?></h6>
      <h6>Entrada: <?= htmlspecialchars($cadastro['entrada']) ?></h6>
      <h6>Saída: <?= htmlspecialchars($cadastro['saida']) ?></h6>
      <h6>Valor Total: R$ <?= htmlspecialchars($cadastro['total']) ?></h6>
      <h6>Desconto: <?= $cadastro['desconto_aplicado'] ? 'Sim (25%)' : 'Não' ?></h6>
    <?php else: ?>
      <p>Não há dados para exibir.</p>
    <?php endif; ?>
    <div>
      <a href="view/cadcliente.php"><button type="submit" style="background-color: green;">Novo Cliente</button></a>
      <a href="index.php"><button type="submit" style="background-color: red;">Voltar</button></a>
    </div>
  </div>
</body>
</html>
