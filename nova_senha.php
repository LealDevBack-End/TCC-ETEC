<?php
require "db.php";

$email = $_GET["email"] ?? "";
$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"];
    $senha = password_hash($_POST["senha"], PASSWORD_DEFAULT);

    $sql = $conn->prepare("UPDATE usuarios SET senha = ? WHERE email = ?");
    $sql->bind_param("ss", $senha, $email);

    if ($sql->execute()) {
        $mensagem = "Senha alterada com sucesso! <br><a href='login.php'>Fazer login</a>";
    } else {
        $mensagem = "Erro ao alterar a senha.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Nova Senha • Passe Já</title>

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
    margin-bottom: 10px;
    color: #1e40af;
}
p {
    font-size: 14px;
    color: #475569;
}
input {
    width: 100%;
    padding: 12px;
    border: 1px solid #c7d2fe;
    border-radius: 10px;
    font-size: 15px;
    margin-top: 12px;
}
button {
    width: 100%;
    padding: 12px;
    margin-top: 18px;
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
.msg {
    margin-top: 15px;
    background: #dcfce7;
    color: #166534;
    padding: 12px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: bold;
}
a {
    color: #2563eb;
}
</style>
</head>
<body>

<div class="card">
    <h2>Nova Senha</h2>
    <p>Escolha uma nova senha para sua conta Passe Já.</p>

    <?php if ($email === ""): ?>
        <div class="msg" style="background:#fee2e2;color:#b91c1c;">
            Erro: e-mail inválido.
        </div>
    <?php else: ?>

    <form method="POST">
        <input type="hidden" name="email" value="<?= $email ?>">
        <input type="password" name="senha" placeholder="Nova senha" required>
        <button type="submit">Salvar nova senha</button>
    </form>

    <?php endif; ?>

    <?php if ($mensagem): ?>
        <div class="msg"><?= $mensagem ?></div>
    <?php endif; ?>
</div>

</body>
</html>
