<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $database = new Database();
    $db = $database->getConnection();
    
    $nome_organizacao = $_POST['nome_organizacao'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    $sobre = $_POST['sobre'];
    $causa_principal = $_POST['causa_principal'];
    $localizacao = $_POST['localizacao'];
    $website = $_POST['website'];
    
    $query = "INSERT INTO ongs (nome_organizacao, email, senha, sobre, causa_principal, localizacao, website) 
              VALUES (:nome_organizacao, :email, :senha, :sobre, :causa_principal, :localizacao, :website)";
    
    $stmt = $db->prepare($query);
    
    $stmt->bindParam(':nome_organizacao', $nome_organizacao);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':senha', $senha);
    $stmt->bindParam(':sobre', $sobre);
    $stmt->bindParam(':causa_principal', $causa_principal);
    $stmt->bindParam(':localizacao', $localizacao);
    $stmt->bindParam(':website', $website);
    
    if($stmt->execute()) {
        echo "<script>alert('ONG cadastrada com sucesso!'); window.location.href='login.html';</script>";
    } else {
        echo "<script>alert('Erro ao cadastrar. Tente novamente.');</script>";
    }
}
?>