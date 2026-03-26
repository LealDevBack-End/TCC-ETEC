<?php
session_start();
include "db.php";

$erro = "";
$ok = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $senha = $_POST["senha"] ?? "";
    $confirma = $_POST["confirma"] ?? "";
    $cpf = preg_replace('/\D/', '', $_POST["cpf"] ?? "");
    $nasc = $_POST["nascimento"] ?? "";
    $telefone = preg_replace('/\D/', '', $_POST["telefone"] ?? "");
    $endereco = trim($_POST["endereco"] ?? "");
    $tipo = $_POST["tipo_passe"] ?? "comum";

    if (strlen($nome) < 3) {
        $erro = "Nome inválido.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = "Email inválido.";
    } elseif (strlen($senha) < 8) {
        $erro = "A senha deve ter pelo menos 8 caracteres.";
    } elseif ($senha !== $confirma) {
        $erro = "As senhas não coincidem.";
    } elseif (strlen($cpf) != 11) {
        $erro = "CPF inválido.";
    } elseif (strlen($telefone) < 10) {
        $erro = "Telefone inválido.";
    } elseif (empty($endereco)) {
        $erro = "Informe o endereço.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email=? OR cpf=?");
        $stmt->bind_param("ss", $email, $cpf);
        $stmt->execute();
        $r = $stmt->get_result();

        if ($r->num_rows > 0) {
            $erro = "Já existe uma conta com este email ou CPF.";
        } else {
            $hash = password_hash($senha, PASSWORD_BCRYPT);
            $stmt = $conn->prepare("INSERT INTO usuarios 
            (nome,email,senha,cpf,tipo_passe,telefone,nascimento,endereco,saldo,data_cadastro)
            VALUES (?,?,?,?,?,?,?,?,0,NOW())");
            $stmt->bind_param("ssssssss", $nome, $email, $hash, $cpf, $tipo, $telefone, $nasc, $endereco);
            if ($stmt->execute()) {
                $ok = "Conta criada com sucesso!";
                header("refresh:2; url=login.php");
            } else $erro = "Erro ao criar conta.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Criar Conta • PasseJá</title>

<style>
    body {
        margin: 0;
        height: 100vh;
        display: flex;
        font-family: 'Inter', sans-serif;
        background: #f0f2f5;
    }

    /* LADO ESQUERDO */
    .left {
        width: 45%;
        background: linear-gradient(135deg, #2563EB, #1E3A8A);
        color: white;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 60px;
    }

    .left h1 {
        font-size: 42px;
        margin-bottom: 10px;
        font-weight: 700;
    }

    .left p {
        font-size: 17px;
        opacity: .9;
        line-height: 1.5;
    }

    /* LADO DIREITO FORM */
    .right {
        width: 55%;
        background: #fff;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 50px;
    }

    .form-box {
        width: 100%;
        max-width: 420px;
    }

    h2 {
        font-size: 28px;
        margin-bottom: 8px;
        color: #111;
        font-weight: bold;
    }

    .sub {
        color: #6b7280;
        margin-bottom: 25px;
    }

    /* CAMPOS */
    .field {
        margin-bottom: 15px;
    }

    .field label {
        display: block;
        font-weight: bold;
        margin-bottom: 6px;
        font-size: 14px;
    }

    .input {
        width: 100%;
        padding: 12px;
        border-radius: 10px;
        border: 1px solid #ccc;
        background: #f8f9fa;
        font-size: 14px;
        transition: .2s;
    }

    .input:focus {
        border-color: #2563EB;
        background: #fff;
        box-shadow: 0 0 0 2px rgba(37,99,235,.20);
        outline: none;
    }

    /* BOTÃO */
    .btn {
        margin-top: 15px;
        width: 100%;
        padding: 14px;
        font-size: 16px;
        border: none;
        background: #2563EB;
        color: #fff;
        border-radius: 12px;
        cursor: pointer;
        font-weight: bold;
        transition: .2s;
    }

    .btn:hover {
        background: #1e40af;
    }

    /* ALERTAS */
    .alert {
        padding: 12px;
        border-radius: 10px;
        margin-bottom: 15px;
        font-weight: bold;
        text-align: center;
    }
    .error { background: #FEE2E2; color: #B91C1C; }
    .success { background: #DCFCE7; color: #166534; }

    /* VOLTAR */
    .back {
        margin-bottom: 15px;
        display: inline-block;
        color: #2563EB;
        font-weight: bold;
        text-decoration: none;
    }

    .back:hover { text-decoration: underline; }

    @media(max-width: 900px){
        .left { display: none; }
        .right { width: 100%; }
    }
</style>

</head>
<body>

<div class="left">
    <h1>PasseJá</h1>
    <p>Crie sua conta e tenha acesso ao seu transporte digital,  
    recargas, QR Code de embarque, notificações, extratos e muito mais.</p>
</div>

<div class="right">

    <div class="form-box">

        <a href="login.php" class="back">← Voltar</a>

        <h2>Criar Conta</h2>
        <p class="sub">Preencha suas informações corretamente</p>

        <?php if($erro): ?><div class="alert error"><?= $erro ?></div><?php endif; ?>
        <?php if($ok): ?><div class="alert success"><?= $ok ?></div><?php endif; ?>

        <form method="post">

            <div class="field">
                <label>Nome completo</label>
                <input class="input" type="text" name="nome" required>
            </div>

            <div class="field">
                <label>Email</label>
                <input class="input" type="email" name="email" required>
            </div>

            <div class="field">
                <label>CPF</label>
                <input class="input" type="text" name="cpf" maxlength="14" required>
            </div>

            <div class="field">
                <label>Telefone</label>
                <input class="input" type="text" name="telefone" maxlength="15" required>
            </div>

            <div class="field">
                <label>Data de nascimento</label>
                <input class="input" type="date" name="nascimento" required>
            </div>

            <div class="field">
    <label>Tipo de Passe</label>
    <select name="tipo_passe" class="input" required>
        <option value="comum">Passe Comum</option>
        <option value="estudante">Passe Estudante</option>
        
    </select>
</div>


            <div class="field">
                <label>Endereço</label>
                <input class="input" type="text" name="endereco" required>
            </div>

            <div class="field">
                <label>Senha</label>
                <input class="input" type="password" name="senha" required>
            </div>

            <div class="field">
                <label>Confirmar senha</label>
                <input class="input" type="password" name="confirma" required>
            </div>

            <button class="btn">Criar Conta</button>

        </form>

    </div>

</div>

</body>
</html>
