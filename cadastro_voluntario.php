<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $database = new Database();
    $db = $database->getConnection();
    
    $nome_completo = $_POST['nome_completo'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    $sobre = $_POST['sobre'];
    $disponibilidade = $_POST['disponibilidade'];
    
    // 
    // habilidade
    $habilidades = isset($_POST['habilidades']) ? implode(', ', $_POST['habilidades']) : '';
    
    // Processar áreas de interesse (agora vem como array)
    $areas_interesse = isset($_POST['areas_interesse']) ? implode(', ', $_POST['areas_interesse']) : '';
    
    $query = "INSERT INTO voluntarios (nome_completo, email, senha, sobre, disponibilidade, habilidades, areas_interesse) 
              VALUES (:nome_completo, :email, :senha, :sobre, :disponibilidade, :habilidades, :areas_interesse)";
    
    $stmt = $db->prepare($query);
    
    $stmt->bindParam(':nome_completo', $nome_completo);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':senha', $senha);
    $stmt->bindParam(':sobre', $sobre);
    $stmt->bindParam(':disponibilidade', $disponibilidade);
    $stmt->bindParam(':habilidades', $habilidades);
    $stmt->bindParam(':areas_interesse', $areas_interesse);
    
    if($stmt->execute()) {
        echo "<script>alert('Voluntário cadastrado com sucesso!'); window.location.href='login.html';</script>";
    } else {
        echo "<script>alert('Erro ao cadastrar. Tente novamente.');</script>";
    }
}
?>