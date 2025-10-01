<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Cadastros Realizados</title>
  <link rel="stylesheet" href="../css/cadcliente.css">

  <?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['limpar'])) {
    $_SESSION['cadastros'] = [];
    header("Location: dados.php");
    exit;
}

$cadastros = $_SESSION['cadastros'] ?? [];
?>

<body>
  <div class="container">
    <h2>Cadastros Realizados</h2>

    <?php if (empty($cadastros)): ?>
      <p>Nenhum cadastro realizado.</p>
    <?php else: ?>
      <?php foreach ($cadastros as $i => $c): ?>
        <div class="cadastro-caixa">
          <h6>#<?= $i + 1 ?></h6>
          <h6>Nome: <?= htmlspecialchars($c['nome']) ?></h6>
          <h6>Placa: <?= htmlspecialchars($c['placa']) ?></h6>
          <h6>Modelo: <?= htmlspecialchars($c['carro']) ?></h6>
          <h6>Preço por Hora: R$ <?= number_format($c['preco_hora'], 2, ',', '.') ?></h6>
          <h6>Entrada: <?= $c['entrada'] ?></h6>
          <h6>Saída: <?= $c['saida'] ?></h6>
          <h6>Valor Total: R$ <?= $c['total'] ?></h6>
          <?php if ($c['desconto_aplicado']): ?>
            <p style="color: green;"><h6>Cupom IFSPGRU aplicado (25% de desconto)</h6></p>
          <?php elseif (!empty($c['cupom'])): ?>
            <p style="color: red;"><h6>Cupom inválido</h6></p>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>

    <form method="post" style="margin-top: 20px;">
      <button type="submit" name="limpar" style="background-color: red; color: white;">Limpar Cadastros</button>
    </form>

    <a href="../view/cadcliente.php"><button style="background-color: green;">Novo Cliente</button></a>
    <a href="../index.php"><button>Voltar</button></a>
  </div>
</body>
</html>
