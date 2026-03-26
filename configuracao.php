<?php
session_start();
require __DIR__ . '/includes/auth_check.php';
require __DIR__ . '/db.php';

// Proteção CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
}

$usuario_id = (int) ($_SESSION['usuario_id'] ?? 0);
if ($usuario_id <= 0) {
    header('Location: login.php');
    exit;
}

// Carregar dados do usuário
$sql_user = "SELECT nome, saldo, senha, tipo_passe FROM usuarios WHERE id = ? LIMIT 1";
$stmt_user = $conn->prepare($sql_user);
$stmt_user->bind_param('i', $usuario_id);
$stmt_user->execute();
$result_user = $stmt_user->get_result();
$dados_user = $result_user->fetch_assoc();
$stmt_user->close();

if (!empty($dados_user)) {
    $_SESSION['usuario_nome'] = $dados_user['nome'];
    $_SESSION['saldo'] = $dados_user['saldo'];
}

// Carregar configurações
$sql_check = "SELECT * FROM configuracoes WHERE id_usuario = ? LIMIT 1";
$stmt = $conn->prepare($sql_check);
$stmt->bind_param('i', $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$existing = $result->fetch_assoc();
$stmt->close();

// Se não existir, cria padrão
if (!$existing) {
    $sql_insert = "INSERT INTO configuracoes (id_usuario, notificacoes_push, notificacoes_email, tema) VALUES (?, 1, 0, 'claro')";
    $stmt = $conn->prepare($sql_insert);
    $stmt->bind_param('i', $usuario_id);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare($sql_check);
    $stmt->bind_param('i', $usuario_id);
    $stmt->execute();
    $existing = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

$errors = [];
$success = '';

function check_csrf() {
    return !empty($_POST['csrf_token']) && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}

// POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!check_csrf()) {
        $errors[] = 'Token de segurança inválido. Atualize a página e tente novamente.';
    } else {
        $action = $_POST['action'] ?? 'save_settings';

        // Configurações gerais
        if ($action === 'save_settings') {
            $push  = isset($_POST['notificacoes_push']) && $_POST['notificacoes_push'] == '1' ? 1 : 0;
            $email = isset($_POST['notificacoes_email']) && $_POST['notificacoes_email'] == '1' ? 1 : 0;
            $tema  = in_array($_POST['tema'] ?? 'claro', ['claro','escuro']) ? $_POST['tema'] : 'claro';

            $stmt = $conn->prepare("UPDATE configuracoes SET notificacoes_push=?, notificacoes_email=?, tema=? WHERE id_usuario=?");
            $stmt->bind_param('iisi', $push, $email, $tema, $usuario_id);
            if ($stmt->execute()) {
                $success = 'Configurações salvas com sucesso.';
                $existing['notificacoes_push'] = $push;
                $existing['notificacoes_email'] = $email;
                $existing['tema'] = $tema;
                $_SESSION['tema'] = $tema;
            } else {
                $errors[] = 'Falha ao salvar as configurações. Tente novamente.';
            }
            $stmt->close();
        }

        // Alterar senha
        if ($action === 'change_password') {
            $senha_atual = $_POST['senha_atual'] ?? '';
            $nova_senha  = $_POST['nova_senha'] ?? '';
            $conf_senha  = $_POST['conf_senha'] ?? '';

            if (empty($senha_atual) || empty($nova_senha) || empty($conf_senha)) {
                $errors[] = 'Preencha todos os campos de senha.';
            } elseif ($nova_senha !== $conf_senha) {
                $errors[] = 'A nova senha e a confirmação não batem.';
            } elseif (strlen($nova_senha) < 8) {
                $errors[] = 'A nova senha deve ter ao menos 8 caracteres.';
            } else {
                $hash_atual = $dados_user['senha'] ?? '';
                if (!password_verify($senha_atual, $hash_atual)) {
                    $errors[] = 'Senha atual incorreta.';
                } else {
                    $novo_hash = password_hash($nova_senha, PASSWORD_DEFAULT);
                    $stmt = $conn->prepare("UPDATE usuarios SET senha=? WHERE id=?");
                    $stmt->bind_param('si', $novo_hash, $usuario_id);
                    if ($stmt->execute()) {
                        $success = 'Senha alterada com sucesso.';
                    } else {
                        $errors[] = 'Erro ao atualizar a senha. Tente novamente.';
                    }
                    $stmt->close();
                }
            }
        }

        if ($action === 'edit_user') {
    $nome_novo     = trim($_POST['nome'] ?? '');
    $cpf           = trim($_POST['cpf'] ?? '');
    $telefone      = trim($_POST['telefone'] ?? '');
    $tipo_passe    = trim($_POST['tipo_passe'] ?? '');
    $email         = trim($_POST['email'] ?? '');
    $senha_confirm = $_POST['senha_confirm'] ?? '';

    if (empty($nome_novo) || empty($cpf) || empty($telefone) || empty($tipo_passe) || empty($email) || empty($senha_confirm)) {
        $errors[] = 'Preencha todos os campos.';
    } elseif (!password_verify($senha_confirm, $dados_user['senha'])) {
        $errors[] = 'Senha incorreta.';
    } else {
        $stmt = $conn->prepare("UPDATE usuarios SET nome=?, cpf=?, telefone=?, tipo_passe=?, email=? WHERE id=?");
        $stmt->bind_param('sssssi', $nome_novo, $cpf, $telefone, $tipo_passe, $email, $usuario_id);
        if ($stmt->execute()) {
            $success = 'Dados do usuário atualizados com sucesso.';
            $_SESSION['usuario_nome'] = $nome_novo;
        } else {
            $errors[] = 'Falha ao atualizar os dados. Tente novamente.';
        }
        $stmt->close();
            }
        }
    }
}

$tema_atual = $_SESSION['tema'] ?? ($existing['tema'] ?? 'claro');
if (!isset($existing) || !$existing) {
    $existing = ['notificacoes_push'=>1,'notificacoes_email'=>0,'tema'=>'claro'];
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Configurações • PasseJá</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<style>
* { font-family: "Inter", sans-serif; }

body.dark { background: #0f0f0f !important; color: #fff !important; }

.sidebar, .card, .box { transition: all 0.3s; }
.sidebar.dark { background: #1b1b1b !important; border-color: #333 !important; }
.card.dark, .box.dark, .modal.dark { background: #1c1c1c !important; }

.card, .box, .modal { background: #fff; border-radius: 1rem; padding: 1.5rem; box-shadow: 0 4px 8px rgba(0,0,0,0.05); }

.card h3, .box h2 { margin-bottom: 0.5rem; }

.grid > .card:hover { transform: translateY(-4px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
</style>
</head>
<body class="flex bg-gray-100 transition">

<!-- SIDEBAR -->
<aside class="sidebar w-64 bg-white border-r border-gray-200 h-screen p-6 flex flex-col transition">
    <h1 class="text-2xl font-bold text-blue-600 mb-6">PasseJá</h1>
    <nav class="flex flex-col gap-2 text-[15px]">
        <a href="index.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50"><i class="ri-home-5-line text-lg"></i> Início</a>
        <a href="qrcode.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50"><i class="ri-qr-code-line text-lg"></i> QR Code</a>
        <a href="extrato.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50"><i class="ri-file-list-3-line text-lg"></i> Extrato</a>
        <a href="recarga.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50"><i class="ri-bank-card-line text-lg"></i> Recarga</a>
        <a href="linhas.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50"><i class="ri-bus-line text-lg"></i> Linhas</a>
        <a href="perfil.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50"><i class="ri-user-3-line text-lg"></i> Perfil</a>
        <a href="notificacoes.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50"><i class="ri-notification-3-line text-lg"></i> Notificações</a>
        <a href="configuracao.php" class="flex items-center gap-3 px-4 py-2 bg-blue-100 text-blue-700 rounded font-semibold"><i class="ri-settings-3-line text-lg"></i> Configurações</a>
    </nav>
    <div class="mt-auto bg-blue-50 rounded-xl p-4 text-blue-700 text-sm font-medium">
        <?= htmlspecialchars($_SESSION['usuario_nome'] ?? 'Usuário') ?><br>
        <strong>Saldo: R$ <?= number_format($_SESSION['saldo'] ?? 0, 2, ',', '.') ?></strong>
    </div>
</aside>

<main class="flex-1 p-10 overflow-y-auto">
    <h1 class="text-3xl font-bold mb-6">⚙️ Configurações</h1>

    <?php if (!empty($success)): ?>
        <div class="bg-green-100 text-green-700 p-4 rounded mb-4"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if (!empty($errors)): ?>
        <?php foreach ($errors as $e): ?>
            <div class="bg-red-100 text-red-700 p-4 rounded mb-4"><?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>
    <?php endif; ?>

    <form method="POST" novalidate>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Editar dados do usuário -->
<div class="card p-6 rounded-xl shadow transition md:col-span-2">
    <h2 class="text-lg font-semibold mb-4">👤 Editar Dados</h2>
    <input type="hidden" name="action" value="edit_user">

    <div class="mb-4">
        <label class="font-medium text-sm">Nome</label>
        <input type="text" name="nome" value="<?= htmlspecialchars($dados_user['nome'] ?? '') ?>" required class="w-full border rounded px-2 py-1">
    </div>

    <div class="mb-4">
        <label class="font-medium text-sm">CPF</label>
        <input type="text" name="cpf" value="<?= htmlspecialchars($dados_user['cpf'] ?? '') ?>" required class="w-full border rounded px-2 py-1">
    </div>

    <div class="mb-4">
        <label class="font-medium text-sm">Telefone</label>
        <input type="text" name="telefone" value="<?= htmlspecialchars($dados_user['telefone'] ?? '') ?>" required class="w-full border rounded px-2 py-1">
    </div>

    <div class="mb-4">
        <label class="font-medium text-sm">Tipo de Passe</label>
        <input type="text" name="tipo_passe" value="<?= htmlspecialchars($dados_user['tipo_passe'] ?? '') ?>" required class="w-full border rounded px-2 py-1">
    </div>

    <div class="mb-4">
        <label class="font-medium text-sm">E-mail</label>
        <input type="email" name="email" value="<?= htmlspecialchars($dados_user['email'] ?? '') ?>" required class="w-full border rounded px-2 py-1">
    </div>

    <div>
        <label class="font-medium text-sm">Senha Atual</label>
        <input type="password" name="senha_confirm" required class="w-full border rounded px-2 py-1" placeholder="Digite sua senha para confirmar">
    </div>

    <button type="submit" class="mt-4 bg-blue-600 text-white px-6 py-2 rounded">💾 Salvar Dados</button>
</div>


            <!-- Notificações -->
            <div class="card p-8 rounded-xl shadow transition">
                <h2 class="text-lg font-semibold mb-4">🔔 Notificações</h2>
                <div class="flex justify-between items-center mb-4">
                    <div>
                        <div class="font-medium">Notificações Push</div>
                        <div class="text-gray-500 text-sm leading-relaxed">Receba avisos em tempo real.</div>
                    </div>
                    <input type="checkbox" name="notificacoes_push" value="1" <?= $existing['notificacoes_push'] ? 'checked' : '' ?> class="h-5 w-5">
                </div>
                <div class="flex justify-between items-center">
                    <div>
                        <div class="font-medium">Notificações por E-mail</div>
                        <div class="text-gray-500 text-sm leading-relaxed">Receba alertas por e-mail.</div>
                    </div>
                    <input type="checkbox" name="notificacoes_email" value="1" <?= $existing['notificacoes_email'] ? 'checked' : '' ?> class="h-5 w-5">
                </div>
            </div>

            <!-- Aparência -->
            <!-- Aparência -->
<div class="card p-8 rounded-xl shadow transition">
    <h2 class="text-lg font-semibold mb-4">🎨 Aparência</h2>
    <div class="flex justify-between items-center mb-4">
        <div>
            <div class="font-medium">Tema</div>
            <div class="text-gray-500 text-sm leading-relaxed">Escolha o tema do app.</div>
        </div>
        <select name="tema" class="border rounded px-2 py-1">
            <option value="claro" <?= ($existing['tema'] ?? 'claro') === 'claro' ? 'selected' : '' ?>>Claro</option>
            <option value="escuro" <?= ($existing['tema'] ?? '') === 'escuro' ? 'selected' : '' ?>>Escuro</option>
        </select>
    </div>
    <button type="submit" name="action" value="save_settings" class="mt-4 bg-blue-600 text-white px-6 py-2 rounded">
        💾 Salvar Aparência
    </button>
</div>


            <!-- Segurança -->
            <div class="card p-8 rounded-xl shadow transition md:col-span-2">
                <h2 class="text-lg font-semibold mb-4">🛡️ Segurança</h2>
                <div class="flex justify-between items-center mb-4">
                    <div class="font-medium">Alterar Senha</div>
                    <button type="button" id="open-password" class="bg-blue-100 text-blue-700 px-4 py-3 rounded">Alterar</button>
                </div>
                <div class="flex justify-between items-center">
                    <div class="font-medium">Autenticação em Dois Fatores</div>
                    <div class="text-gray-500 text-sm leading-relaxed">Disponível em breve.</div>
                </div>
            </div>

        </div>
    </form>

    <!-- Modal de senha -->
    <div id="modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4">
        <div class="modal bg-white p-6 rounded-xl max-w-md w-full relative">
            <h3 class="text-lg font-semibold mb-4">🔒 Alterar Senha</h3>
            <form method="POST" id="senhaForm">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="action" value="change_password">
                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label class="text-sm font-medium">Senha atual</label>
                        <input type="password" name="senha_atual" required class="w-full border rounded px-2 py-1">
                    </div>
                    <div>
                        <label class="text-sm font-medium">Nova senha</label>
                        <input type="password" name="nova_senha" required class="w-full border rounded px-2 py-1">
                    </div>
                    <div>
                        <label class="text-sm font-medium">Confirmar nova senha</label>
                        <input type="password" name="conf_senha" required class="w-full border rounded px-2 py-1">
                    </div>
                </div>
                <div class="mt-4 flex justify-end gap-2">
                    <button type="button" id="close-password" class="bg-gray-100 text-gray-700 px-4 py-1 rounded">Cancelar</button>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-1 rounded">Salvar senha</button>
                </div>
            </form>
        </div>
    </div>

</main>

<script>
// Modal de senha
const modal = document.getElementById('modal');
document.getElementById('open-password').addEventListener('click', ()=> modal.classList.remove('hidden'));
document.getElementById('close-password').addEventListener('click', ()=> modal.classList.add('hidden'));

// Envia formulário de senha via fetch
document.getElementById('senhaForm').addEventListener('submit', function(e){
    e.preventDefault();
    const form = new FormData(this);
    fetch(location.href, {method:'POST', body:form, credentials:'same-origin'})
        .then(()=> location.reload())
        .catch(()=> location.reload());
});

// Aplica tema escuro
if ("<?= $_SESSION['tema'] ?? 'claro' ?>" === "escuro") {
    document.body.classList.add("dark");
    document.querySelector(".sidebar").classList.add("dark");
    document.querySelectorAll(".card, .modal").forEach(c=>c.classList.add("dark"));
}
</script>
</body>
</html>
