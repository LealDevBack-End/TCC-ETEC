<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    header("Location: nova_senha.php?email=" . urlencode($email));
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Recuperar Senha • Passe Já</title>

<style>
body {
    margin: 0;
    background: #eef2ff;
    font-family: Arial, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.card {
    background: #ffffff;
    width: 380px;
    padding: 32px;
    border-radius: 16px;
    box-shadow: 0px 8px 20px rgba(0,0,0,0.12);
    text-align: center;
}
h2 {
    margin: 0 0 10px;
    color: #1e40af;
    font-size: 22px;
}
p {
    color: #475569;
    font-size: 14px;
    margin-bottom: 20px;
}
input {
    width: 100%;
    padding: 12px;
    border: 1px solid #c7d2fe;
    border-radius: 10px;
    font-size: 15px;
    margin-bottom: 16px;
}
button {
    width: 100%;
    padding: 12px;
    background: #1e40af;
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 16px;
    cursor: pointer;
}
button:hover {
    background: #1e3a8a;
}
a {
    text-decoration: none;
    color: #2563eb;
    font-size: 14px;
}
</style>

</head>
<body>

<div class="card">
    <h2>Recuperar Senha</h2>
    <p>Digite o e-mail da sua conta Passe Já para continuar.</p>

    <form method="POST">
        <input type="email" name="email" placeholder="Seu e-mail" required>
        <button type="submit">Continuar</button>
    </form>

    <br>
    <a href="login.php">← Voltar ao login</a>
</div>

</body>
</html>
