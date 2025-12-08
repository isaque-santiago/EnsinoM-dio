<?php
include 'conexao.php';

if (isset($_FILES['arquivo'])) {
    $nome = $_FILES['arquivo'] ['name'];
    $tmp = $_FILES['arquivo'] ['tmp_name'];
    $destino = 'uploads/' .$nome;

    if (move_uploaded_file($tmp, $destino)){
        $stmt = $con->prepare("INSERT INTO arquivos(nome, caminho) VALUES (?, ?)");
        $stmt->bind_param("ss", $nome, $destino);
        $stmt->execute();
        echo "Upload realizado com sucesso!<br>";
    } else {
        echo "Falha no upload.<br>";
    }
} 
echo '<a href="sis_up.php">Voltar</a>';

?>