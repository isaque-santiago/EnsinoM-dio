<?php
include 'conexão.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ../html/cliente.html'); exit(); }
$nome = trim($_POST['nome'] ?? ''); $dataR = $_POST['dataR'] ?? ''; $horaI = $_POST['horaI'] ?? ''; $horaT = $_POST['horaT'] ?? '';
if ($nome === '' || $dataR === '' || $horaI === '' || $horaT === '' || $horaI >= $horaT) exit('Preencha todos os campos e informe um horário de término posterior ao início.');
$stmt = $conn->prepare('INSERT INTO reserva(nome, dataR, horaI, horaT) VALUES (?, ?, ?, ?)');
$stmt->bind_param('ssss', $nome, $dataR, $horaI, $horaT);
if (!$stmt->execute()) exit('Não foi possível registrar a reserva. Tente novamente.');
if (isset($_FILES['arquivo']) && $_FILES['arquivo']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = __DIR__ . '/uploads/'; if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
    $ext = strtolower(pathinfo($_FILES['arquivo']['name'], PATHINFO_EXTENSION)); $permitidas = ['jpg', 'jpeg', 'png', 'webp', 'pdf'];
    if (in_array($ext, $permitidas, true) && $_FILES['arquivo']['size'] <= 5 * 1024 * 1024) move_uploaded_file($_FILES['arquivo']['tmp_name'], $uploadDir . bin2hex(random_bytes(12)) . '.' . $ext);
}
$stmt->close(); $conn->close();
?>
<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Reserva confirmada</title><link rel="stylesheet" href="../css/theme.css"></head>
<body style="display:grid;place-items:center;padding:20px"><main class="form-box" style="text-align:center"><h2>Reserva enviada!</h2><p>Recebemos seu pedido e ele já está disponível para análise.</p><a class="button-link" href="../html/pgdet.html">Voltar para a arena</a></main></body></html>
