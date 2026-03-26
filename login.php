<?php
session_start();
include "db.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $senha = $_POST["senha"] ?? "";

    if ($email && $senha) {
        $stmt = $conn->prepare("SELECT id, nome, senha, role FROM usuarios WHERE email=? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows) {
            $u = $res->fetch_assoc();

            // Verifica senha: hash moderno ou MD5 legado
            $ok = password_verify($senha, $u["senha"]) || (strlen($u["senha"]) === 32 && md5($senha) === $u["senha"]);

            if ($ok) {
                // Define role padrão como 'usuario' caso não exista
                $role = $u["role"] ?? "usuario";

                // Inicia sessão
                $_SESSION["usuario_id"] = $u["id"];
                $_SESSION["nome"]       = $u["nome"];
                $_SESSION["role"]       = $role;

                // Redireciona conforme role
                if ($role === "admin") {
                    header("Location: admin/index.php");
                } else {
                    header("Location: index.php");
                }
                exit;
            } else {
                $erro = "Senha incorreta";
            }
        } else {
            $erro = "Usuário não encontrado";
        }
    } else {
        $erro = "Informe email e senha";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Login • PasseJá</title>
<style>
body{margin:0;padding:0;height:100vh;display:flex;justify-content:center;align-items:center;font-family:"Segoe UI",sans-serif;background:#f9fafb;}
.card{background:#fff;padding:40px;border-radius:16px;box-shadow:0 8px 24px rgba(0,0,0,.1);width:100%;max-width:400px;text-align:center;}
.logo{width:80px;height:80px;margin:0 auto 20px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:#f1f5f9;}
h2{margin-bottom:10px;color:#111827;}
p{color:#6b7280;margin-bottom:24px;font-size:14px;}
label{font-size:13px;color:#374151;display:block;text-align:left;}
input{width:100%;padding:10px;margin:6px 0 16px;border:1px solid #d1d5db;border-radius:8px;font-size:14px;}
button{width:100%;padding:12px;border:none;background:#111827;color:#fff;font-weight:600;border-radius:8px;cursor:pointer;transition:.2s;}
button:hover{background:#1f2937;}
.admin-btn{background:#2563eb;margin-top:12px;}
.admin-btn:hover{background:#1e40af;}
.links{margin-top:16px;font-size:13px;color:#6b7280;display:flex;justify-content:space-between;}
.links a{color:#2563eb;text-decoration:none;font-weight:500;}
.erro{color:#b91c1c;margin-bottom:12px;}
</style>
</head>
<body>
<div class="card">
    <div class="logo">🚌</div>
    <h2>PasseJá</h2>
    <p>Entre com sua conta</p>

    <?php if($erro): ?><div class="erro"><?= htmlspecialchars($erro) ?></div><?php endif; ?>

    <form method="post">
        <label>Email</label>
        <input type="email" name="email" placeholder="you@example.com" required>

        <label>Senha</label>
        <input type="password" name="senha" placeholder="••••••••" required>

        <button type="submit">Entrar</button>
    </form>

    <!-- Botão para login admin -->
    

    <div class="links">
        <a href="esqueceu.php">Esqueceu a senha?</a>
        <span>Não tem conta? <a href="register.php">Cadastre-se</a></span>
    </div>
</div>
</body>
</html>
