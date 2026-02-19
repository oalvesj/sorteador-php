<?php
session_start(); // Essencial para o histórico funcionar

header('Content-Type: application/json'); // Avisa o navegador que o retorno é dados, não texto

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $min = (int)$_POST['min'];
    $max = (int)$_POST['max'];

    if ($min >= $max) {
        echo json_encode(["numero" => "Erro", "historico" => []]);
        exit;
    }

    $resultado = random_int($min, $max);

    // Salva na "memória" do servidor (Session)
    if (!isset($_SESSION['historico'])) { $_SESSION['historico'] = []; }
    
    array_unshift($_SESSION['historico'], $resultado); // Poe no início
    $_SESSION['historico'] = array_slice($_SESSION['historico'], 0, 5); // Mantém 5

    // Entrega o pacote completo para o JS
    echo json_encode([
        "numero" => $resultado,
    "historico" => $_SESSION['historico']
    ]);
}