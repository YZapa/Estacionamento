<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = $_POST['nome'];
    $placa = $_POST['placa'];
    $carro = $_POST['carro'];
    $preco_hora = (float)$_POST['preco_hora'];
    $entrada = new DateTime($_POST['entrada']);
    $saida = new DateTime($_POST['saida']);
    $cupom = trim($_POST['cupom']);

    $intervalo = $entrada->diff($saida);
    $horas = $intervalo->days * 24 + $intervalo->h + $intervalo->i / 60;
    $valor_total = $horas * $preco_hora;

    $desconto_aplicado = false;
    if (strcasecmp($cupom, "IFSPGRU") === 0) {
        $valor_total *= 0.75;
        $desconto_aplicado = true;
    }

    $cadastro = [
        'nome' => $nome,
        'placa' => $placa,
        'carro' => $carro,
        'preco_hora' => $preco_hora,
        'entrada' => $entrada->format('d/m/Y H:i'),
        'saida' => $saida->format('d/m/Y H:i'),
        'cupom' => $cupom,
        'desconto_aplicado' => $desconto_aplicado,
        'total' => number_format($valor_total, 2, ',', '.')
    ];

    $_SESSION['cadastros'][] = $cadastro;

    $_SESSION['ultimo_cadastro'] = $cadastro;

    header("Location: ../confirmacao.php");
    exit;
}
?>
