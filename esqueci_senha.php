<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $database = new Database();
    $db = $database->getConnection();
    
    $email = $_POST['email'];
    
    // Ele vai verificar se o email existe no nosso banco de dados
    $query = "SELECT * FROM ongs WHERE email = :email 
              UNION 
              SELECT * FROM voluntarios WHERE email = :email";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        $token = bin2hex(random_bytes(50));
        
        // Envia um token para reset de senha
        $query_reset = "INSERT INTO password_resets (email, token) VALUES (:email, :token)";
        $stmt_reset = $db->prepare($query_reset);
        $stmt_reset->bindParam(':email', $email);
        $stmt_reset->bindParam(':token', $token);
        $stmt_reset->execute();
        
        // Implementação do envio de email para reset de senha
        $reset_link = "http://localhost/reset_senha.php?token=" . $token;
        
        echo "<script>
                alert('Instruções de recuperação enviadas para seu e-mail!');
                window.location.href = 'login.html';
              </script>";
    } else {
        echo "<script>
                alert('Se esse e-mail estiver cadastrado, você receberá instruções para recuperar a senha em instantes.');
                window.location.href = 'login.html';
              </script>";
    }
}
?>