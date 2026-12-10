<?php
include 'conexão.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $telefone = $_POST["telefone"];
    $senha = password_hash($_POST["senha"], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO cadastroadmin(nome,email,telefone,senha) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nome, $email, $telefone, $senha);
    if ($stmt->execute()) {
        echo "<p id='form-box'>Usuário registrado com sucesso!<p>";
        echo "<a href='../html/pgdet.html' id='volt'>Voltar a página incial</a>";
    } else {
        echo "Não foi possível cadastrar o administrador. Verifique se o e-mail já está cadastrado.";
    }
    $stmt->close();
    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="icon" href="../imgs/icon.png" type="image/x-icon">
    <style>
        #form-box {
    background-color: white;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
    width: 100%;
    max-width: 350px;
    background: linear-gradient(135deg, green, lightgreen);
    height: 20px;
    position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);
    text-align: center;
  }
     #volt{
        background: linear-gradient(135deg,rgb(136, 255, 100), lightgreen);
        border-radius: 30px;
        padding: 5px;
        text-decoration: none;
        color: black;
     }
    </style>
</head>
<body>
    
</body>
</html>
