<?php
session_start();
require __DIR__ . '/includes/auth_check.php';
require __DIR__ . '/db.php';

$usuario_id = intval($_SESSION["usuario_id"] ?? 0);
if ($usuario_id <= 0) header("Location: login.php");

$stmt = $conn->prepare("SELECT nome, saldo FROM usuarios WHERE id=? LIMIT 1");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

$sql = $conn->prepare("
    SELECT id, titulo, mensagem, tipo, lida, data
    FROM feed_notificacoes
    WHERE id_usuario=? OR id_usuario IS NULL
    ORDER BY data DESC
");
$sql->bind_param("i", $usuario_id);
$sql->execute();
$notificacoes = $sql->get_result()->fetch_all(MYSQLI_ASSOC);
$sql->close();

if (isset($_GET["lidas"])) {
    $stmt = $conn->prepare("UPDATE feed_notificacoes SET lida=1 WHERE id_usuario=? OR id_usuario IS NULL");
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
    header("Location: notificacoes.php");
    exit;
}

function corTipo($t) {
    return [
        "recarga"  => "bg-green-100 text-green-700 border-green-300",
        "saldo"    => "bg-yellow-100 text-yellow-700 border-yellow-300",
        "sistema"  => "bg-blue-100 text-blue-700 border-blue-300",
        "promocao" => "bg-purple-100 text-purple-700 border-purple-300"
    ][$t] ?? "bg-gray-100 text-gray-700 border-gray-300";
}

function iconeTipo($t) {
    return [
        "recarga"  => "ri-bank-card-line",
        "saldo"    => "ri-wallet-3-line",
        "sistema"  => "ri-notification-3-line",
        "promocao" => "ri-gift-line"
    ][$t] ?? "ri-information-line";
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Notificações - PasseJá</title>
<link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<style>
body { font-family: Inter, sans-serif; transition: .3s; }
.card { transition: .2s; }
.card:hover { transform: translateY(-2px); }
.nao-lida { border-left: 5px solid #2563eb; background: #f0f7ff; }

/* Dark mode */
body.dark { background: #0f172a; color: #e6eef8; }
.sidebar.dark { background: #1b1b1b; border-color: #333; }
.card.dark { background: #1c1c1c; color: #e6eef8; }
.text-dark { color: #e6eef8; }
</style>
</head>

<body class="flex bg-gray-100 transition">

<!-- SIDEBAR ORIGINAL -->
<aside class="sidebar w-64 bg-white border-r border-gray-200 h-screen p-6 flex flex-col transition">
    <h1 class="text-2xl font-bold text-blue-600 mb-6">PasseJá</h1>
    <nav class="flex flex-col gap-2 text-[15px]">
        <a href="index.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50">
            <i class="ri-home-5-line text-lg"></i> Início
        </a>
        <a href="qrcode.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50">
            <i class="ri-qr-code-line text-lg"></i> QR Code
        </a>
        <a href="extrato.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50">
            <i class="ri-file-list-3-line text-lg"></i> Extrato
        </a>
        <a href="recarga.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50">
            <i class="ri-bank-card-line text-lg"></i> Recarga
        </a>
        <a href="linhas.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50">
            <i class="ri-bus-line text-lg"></i> Linhas
        </a>
        <a href="perfil.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50">
            <i class="ri-user-3-line text-lg"></i> Perfil
        </a>
        <a href="notificacoes.php" class="flex items-center gap-3 px-4 py-2 bg-blue-100 text-blue-700 rounded font-semibold">
            <i class="ri-notification-3-line text-lg"></i> Notificações
        </a>
        <a href="configuracao.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50">
            <i class="ri-settings-3-line text-lg"></i> Configurações
        </a>
    </nav>
    <div class="mt-auto bg-blue-50 rounded-xl p-4 text-blue-700 text-sm font-medium">
        <?= htmlspecialchars($user["nome"]) ?><br>
        <strong>Saldo: R$ <?= number_format($user["saldo"],2,',','.') ?></strong>
    </div>
</aside>

<!-- MAIN ORIGINAL -->
<main class="flex-1 p-10 overflow-y-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold flex items-center gap-2">
            <i class="ri-notification-badge-line text-blue-600"></i>
            Notificações
        </h1>
        <a href="?lidas=1" class="text-sm text-blue-600 hover:underline">Marcar todas como lidas</a>
    </div>

    <div class="flex flex-col gap-4">
        <?php if (empty($notificacoes)): ?>
            <div class="bg-white p-10 rounded-xl text-center shadow">
                <i class="ri-notification-off-line text-5xl text-gray-400"></i>
                <p class="text-gray-600 mt-4">Nenhuma notificação encontrada.</p>
            </div>
        <?php endif; ?>

        <?php foreach ($notificacoes as $n): ?>
        <div class="card bg-white p-6 rounded-xl shadow border <?= $n['lida'] ? '' : 'nao-lida' ?>">
            <div class="flex items-start gap-4">
                <div class="p-3 rounded-lg border <?= corTipo($n['tipo']) ?>">
                    <i class="<?= iconeTipo($n['tipo']) ?> text-xl"></i>
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-semibold"><?= htmlspecialchars($n["titulo"]) ?></h3>
                    <p class="text-gray-600 text-sm"><?= htmlspecialchars($n["mensagem"]) ?></p>
                    <span class="text-xs text-gray-400"><?= date("d/m/Y H:i", strtotime($n["data"])) ?></span>
                </div>
                <?php if (!$n['lida']): ?>
                    <span class="w-3 h-3 bg-blue-600 rounded-full mt-2"></span>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</main>

<script>
// Dark mode igual extrato
const tema = "<?= $_SESSION['tema'] ?? 'claro' ?>";
if (tema === "escuro") {
    document.body.classList.add("dark");
    document.querySelectorAll('.sidebar, .card').forEach(el => el.classList.add('dark'));
}
</script>
</body>
</html>
