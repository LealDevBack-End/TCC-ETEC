<?php
include "auth.php";
include "db.php";

if (empty($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

$usuario_id = (int) $_SESSION["usuario_id"];

$stmt = $conn->prepare("SELECT nome, cpf, saldo FROM usuarios WHERE id=?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$stmt->bind_result($usuario_nome, $usuario_cpf, $saldo);
$stmt->fetch();
$stmt->close();

function gerarNovoQR($conn, $id_usuario) {
    $codigo = bin2hex(random_bytes(6)) . "-" . time();
    $expiraEm = date('Y-m-d H:i:s', time() + 300);

    $stmt = $conn->prepare("INSERT INTO qrcodes (codigo, id_usuario, expira_em) VALUES (?,?,?)");
    $stmt->bind_param("sis", $codigo, $id_usuario, $expiraEm);
    $stmt->execute();
    $stmt->close();

    return [$codigo, $expiraEm];
}

if (isset($_GET['novo']) && $_GET['novo'] == 1) {
    list($codigo, $expiraEm) = gerarNovoQR($conn, $usuario_id);
} else {
    $codigo = null;
    $expiraEm = null;
    $now = date('Y-m-d H:i:s');

    $stmt = $conn->prepare("SELECT codigo, expira_em FROM qrcodes WHERE id_usuario=? AND expira_em > ? ORDER BY expira_em DESC LIMIT 1");
    $stmt->bind_param("is", $usuario_id, $now);
    $stmt->execute();
    $stmt->bind_result($codigoExistente, $expiraExistente);

    if ($stmt->fetch()) {
        $codigo = $codigoExistente;
        $expiraEm = $expiraExistente;
    }
    $stmt->close();

    if (!$codigo) {
        list($codigo, $expiraEm) = gerarNovoQR($conn, $usuario_id);
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>QR Code - PasseJá</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<style>
    * { font-family: "Inter", sans-serif; }
    body.dark { background: #0f0f0f !important; color: #fff !important; }

    .sidebar.dark { background: #1b1b1b !important; border-color: #333 !important; }
    .card.dark { background: #1c1c1c !important; }
    .box.dark { background: #1c1c1c !important; }

    #qrcode, canvas {
        background: #fff !important;
        padding: 10px;
        border-radius: 10px;
    }
</style>
</head>

<body class="flex bg-gray-100 transition">

<!-- SIDEBAR -->
<aside class="sidebar w-64 bg-white border-r border-gray-200 h-screen p-6 flex flex-col transition">
    <h1 class="text-2xl font-bold text-blue-600 mb-6">PasseJá</h1>

    <nav class="flex flex-col gap-2 text-[15px]">
        <a href="index.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50">
            <i class="ri-home-5-line text-lg"></i> Início
        </a>
        <a href="qrcode.php" class="flex items-center gap-3 px-4 py-2 bg-blue-100 text-blue-700 rounded font-semibold">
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
        <a href="notificacoes.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50">
            <i class="ri-notification-3-line text-lg"></i> Notificações
        </a>
        <a href="configuracao.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50">
            <i class="ri-settings-3-line text-lg"></i> Configurações
        </a>
    </nav>

    <div class="mt-auto bg-blue-50 rounded-xl p-4 text-blue-700 text-sm font-medium">
        <?= htmlspecialchars($usuario_nome); ?><br>
        <strong>Saldo: R$ <?= number_format($saldo, 2, ',', '.'); ?></strong>
    </div>
</aside>

<!-- MAIN -->
<main class="flex-1 p-10 overflow-y-auto">

    <h1 class="text-3xl font-bold mb-2">QR Code de Embarque</h1>
    <p class="text-gray-500 mb-6">Apresente este código na catraca do ônibus</p>

    <!-- CARD DO QR CODE -->
    <div class="box bg-white p-6 rounded-xl shadow max-w-xl">

        <h2 class="text-xl font-semibold mb-6 flex items-center gap-2">
            <i class="ri-qr-code-line text-blue-600 text-2xl"></i> Seu QR Code
        </h2>

        <div id="qrcode" class="flex justify-center mb-6"></div>

        <div class="grid grid-cols-1 gap-2 text-gray-700">
            <p><strong>Nome:</strong> <?= htmlspecialchars($usuario_nome) ?></p>
            <p><strong>CPF:</strong> <?= htmlspecialchars($usuario_cpf) ?></p>
            <p><strong>Código:</strong>
                <span class="text-blue-600 font-mono"><?= $codigo ?></span>
            </p>
            <p><strong>Válido até:</strong> <?= $expiraEm ?></p>
        </div>

        <a href="qrcode.php?novo=1"
           class="inline-block w-full bg-blue-600 text-white text-center px-4 py-2 rounded-lg mt-6 hover:bg-blue-700 transition">
           Gerar Novo QR Code
        </a>

    </div>

    <!-- ALERTA -->
    <div class="mt-6 p-4 bg-blue-50 text-blue-700 rounded-lg border border-blue-200 text-sm max-w-xl">
        <strong>Atenção:</strong><br>
        Este QR Code é único e temporário. Não compartilhe com outras pessoas.
    </div>

</main>

<script>
    // Gera QR Code
    new QRCode(document.getElementById("qrcode"), {
        text: "<?= $codigo ?>",
        width: 230,
        height: 230
    });

    // Tema escuro igual ao extrato
    const tema = "<?= $_SESSION['tema'] ?? 'claro' ?>";
    if (tema === "escuro") {
        document.body.classList.add("dark");
        document.querySelector(".sidebar").classList.add("dark");
        document.querySelector(".box").classList.add("dark");
    }
</script>

</body>
</html>
