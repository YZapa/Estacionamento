<?php session_start(); ?>
<!DOCTYPE html>
<html lang="PT-BR">
<head>
  <meta charset="UTF-8">
  <title>Cadastro de Cliente</title>
  <link rel="stylesheet" href="../css/cadcliente.css">
  <script>
    function validarFormulario() {
      const entrada = new Date(document.getElementById('entrada').value);
      const saida = new Date(document.getElementById('saida').value);
      if (saida <= entrada) {
        alert("A data de saída deve ser maior que a data de entrada.");
        return false;
      }
      return true;
    }
  </script>
</head>
<body>
  <div class="container">
    <h2>Cadastro de Cliente</h2>
    <form action="../model/inserircliente.php" method="POST" onsubmit="return validarFormulario();">
      <label for="nome"><h3>Nome do Cliente:</h3></label>
      <input type="text" name="nome" required>

      <label for="placa"><h3>Placa do Veículo:</h3></label>
      <input type="text" name="placa" required>

      <label for="carro"><h3>Modelo do Carro:</h3></label>
      <input type="text" name="carro" required>

      <label for="preco_hora"><h3>Valor por Hora R$:</h3></label>
      <input type="number" step="0.01" name="preco_hora" required>

      <?php
      date_default_timezone_set('America/Sao_Paulo');
        $hoje = date('Y-m-d\TH:i');
      ?>

      <label for="entrada"><h3>Horário de Entrada:</h3></label>
      <input type="datetime-local" id="entrada" name="entrada" value="<?php echo $hoje; ?>" required disabled>

      <label for="saida"><h3>Horário de Saída:</h3></label>
      <input type="datetime-local" id="saida" name="saida" required>

      <label for="cupom"><h3>Cupom de Desconto:</h3></label>
      <input type="text" name="cupom">

      <button type="submit" style="background-color: green;">Cadastrar</button>
    </form>

    <a href="../index.php"><button>Voltar</button></a>
  </div>
</body>
</html>
