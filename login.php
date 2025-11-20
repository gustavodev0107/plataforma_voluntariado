<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $database = new Database();
    $db = $database->getConnection();
    
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    
    // Aqui ele faz a verificação se é uma ong ou um voluntario (nesse caso ONG)
    $query_ong = "SELECT * FROM ongs WHERE email = :email AND ativo = TRUE";
    $stmt_ong = $db->prepare($query_ong);
    $stmt_ong->bindParam(':email', $email);
    $stmt_ong->execute();
    
    if ($stmt_ong->rowCount() == 1) {
        $ong = $stmt_ong->fetch(PDO::FETCH_ASSOC);
        if (password_verify($senha, $ong['senha'])) {
            $_SESSION['user_type'] = 'ong';
            $_SESSION['user_id'] = $ong['id_ong'];
            $_SESSION['user_name'] = $ong['nome_organizacao'];
            header("Location: dashboard_ong.php");
            exit();
        }
    }
    
    // Aqui ele faz a verificação se é uma ong ou um voluntario (nesse caso Voluntario)
    $query_voluntario = "SELECT * FROM voluntarios WHERE email = :email AND ativo = TRUE";
    $stmt_voluntario = $db->prepare($query_voluntario);
    $stmt_voluntario->bindParam(':email', $email);
    $stmt_voluntario->execute();
    
    if ($stmt_voluntario->rowCount() == 1) {
        $voluntario = $stmt_voluntario->fetch(PDO::FETCH_ASSOC);
        if (password_verify($senha, $voluntario['senha'])) {
            $_SESSION['user_type'] = 'voluntario';
            $_SESSION['user_id'] = $voluntario['id_voluntario'];
            $_SESSION['user_name'] = $voluntario['nome_completo'];
            header("Location: dashboard_voluntario.php");
            exit();
        }
    }
    
    echo "<script>alert('E-mail ou senha incorretos!'); window.location.href='login.html';</script>";
}
?>