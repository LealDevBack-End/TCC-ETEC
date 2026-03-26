<?php
include "auth.php";
include "db.php";

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

$id = (int) $_SESSION["usuario_id"];
$msg = "";
$err = "";

// PROCESSAR RECARGA
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $valor = floatval($_POST["valor"] ?? 0);

    if ($valor > 0) {
        $conn->begin_transaction();
        try {
            // Registrar recarga
            $stmt = $conn->prepare("INSERT INTO recargas (id_usuario, valor, metodo_pagamento, status) VALUES (?, ?, 'pix', 'confirmada')");
            $stmt->bind_param("id", $id, $valor);
            $stmt->execute();

            // Atualizar saldo
            $conn->query("UPDATE usuarios SET saldo = saldo + {$valor} WHERE id={$id}");

            // Registrar transação
            $tipo = "recarga";
            $desc = "Recarga via PIX";
            $stmt2 = $conn->prepare("INSERT INTO transacoes (id_usuario, tipo, valor, descricao) VALUES (?, ?, ?, ?)");
            $stmt2->bind_param("isds", $id, $tipo, $valor, $desc);
            $stmt2->execute();

            $conn->commit();

            $msg = "Recarga de R$ " . number_format($valor, 2, ',', '.') . " realizada com sucesso!";
        } catch (Exception $e) {
            $conn->rollback();
            $err = "Erro ao processar recarga.";
        }
    } else {
        $err = "Informe um valor válido.";
    }
}

// PEGAR USUÁRIO
$u = $conn->query("SELECT nome, saldo FROM usuarios WHERE id=$id")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Recarga - PasseJá</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>

<style>
    * { font-family: "Inter", sans-serif; }
    body.dark { background:#0f0f0f !important; color:#fff !important; }
    .sidebar.dark { background:#1b1b1b !important; border-color:#333 !important; }
    .card.dark, .box.dark { background:#1c1c1c !important; }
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
        <a href="qrcode.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50">
            <i class="ri-qr-code-line text-lg"></i> QR Code
        </a>
        <a href="extrato.php" class="flex items-center gap-3 px-4 py-2 rounded hover:bg-blue-50">
            <i class="ri-file-list-3-line text-lg"></i> Extrato
        </a>
        <a href="recarga.php" class="flex items-center gap-3 px-4 py-2 bg-blue-100 text-blue-700 rounded font-semibold">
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
        <?= htmlspecialchars($u["nome"]); ?><br>
        <strong>Saldo: R$ <?= number_format($u["saldo"], 2, ',', '.'); ?></strong>
    </div>
</aside>

<!-- MAIN -->
<main class="flex-1 p-10 overflow-y-auto">

    <h1 class="text-3xl font-bold mb-6">💳 Recarga</h1>

    <?php if ($msg): ?>
        <div class="bg-green-100 border border-green-300 text-green-700 p-4 rounded mb-6">
            <?= $msg ?>
        </div>
    <?php endif; ?>

    <?php if ($err): ?>
        <div class="bg-red-100 border border-red-300 text-red-700 p-4 rounded mb-6">
            <?= $err ?>
        </div>
    <?php endif; ?>

    <!-- CARD SALDO -->
    <div class="card bg-white p-6 rounded-xl shadow transition mb-10">
        <h3 class="text-gray-500 text-sm">Saldo Atual</h3>
        <p class="text-3xl text-blue-600 font-bold">R$ <?= number_format($u["saldo"], 2, ',', '.'); ?></p>
    </div>

    <!-- CARD DE RECARGA -->
    <div class="box bg-white p-6 rounded-xl shadow transition">

        <h2 class="text-xl font-semibold mb-4 flex items-center gap-2 text-blue-600">
            <i class="ri-money-dollar-circle-line text-2xl"></i> Fazer Recarga
        </h2>

        <form method="post">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-5">
                <button type="button" onclick="setValor(10)" class="card bg-white p-4 rounded-xl shadow hover:bg-gray-100 transition text-center font-semibold">
                    R$ 10
                </button>
                <button type="button" onclick="setValor(20)" class="card bg-white p-4 rounded-xl shadow hover:bg-gray-100 transition text-center font-semibold">
                    R$ 20
                </button>
                <button type="button" onclick="setValor(50)" class="card bg-white p-4 rounded-xl shadow hover:bg-gray-100 transition text-center font-semibold">
                    R$ 50
                </button>
                <button type="button" onclick="setValor(100)" class="card bg-white p-4 rounded-xl shadow hover:bg-gray-100 transition text-center font-semibold">
                    R$ 100
                </button>
            </div>

            <input id="valor" name="valor" type="number" step="0.01" placeholder="Digite o valor"
                class="w-full border rounded-lg px-3 py-3 mb-4 shadow-sm" />

            <button class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 flex justify-center items-center gap-2 font-semibold">
                <i class="ri-check-line text-xl"></i> Confirmar Recarga
            </button>
        </form>
    </div>

</main>

<script>
function setValor(v) {
    document.getElementById('valor').value = v;
}

// Tema escuro
const tema = "<?= $_SESSION['tema'] ?? 'claro' ?>";
if (tema === "escuro") {
    document.body.classList.add("dark");
    document.querySelector(".sidebar").classList.add("dark");
    document.querySelectorAll(".card").forEach(c => c.classList.add("dark"));
    document.querySelectorAll(".box").forEach(c => c.classList.add("dark"));
}
</script>

</body>
</html>
